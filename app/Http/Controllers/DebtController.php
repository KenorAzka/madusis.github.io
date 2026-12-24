<?php

namespace App\Http\Controllers;

use App\Models\Debt;
use App\Models\DebtPayment;
use App\Models\Order;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DebtController extends Controller
{
    public function index()
    {
        $debts = Debt::with(['customer', 'order'])->latest()->get();
        return view('debts.index', compact('debts'));
    }

    public function show($id)
    {
        $debt = Debt::with(['customer', 'order.orderItems.product', 'payments'])->findOrFail($id);
        return view('debts.show', compact('debt'));
    }

    public function pay(Request $request, $id)
    {
        $debt = Debt::with(['customer', 'order.user'])->findOrFail($id);
        $maxDebt = (float) $debt->remaining_debt;

        $basisNominal = max(
            (float) ($debt->order->total_amount ?? $debt->total_debt ?? 0),
            $maxDebt
        );

        if ($basisNominal < 50000) {
            $allowedTenors = [1];
        } elseif ($basisNominal <= 100000) {
            $allowedTenors = [1, 2];
        } else {
            $allowedTenors = [1, 2, 3];
        }

        $request->validate([
            'amount_paid'  => ['required', 'numeric', 'min:1', 'max:' . $maxDebt],
            'tenor_months' => ['nullable', 'integer', Rule::in($allowedTenors)],
        ], [
            'amount_paid.max' => 'Jumlah bayar tidak boleh melebihi sisa utang yaitu Rp ' . number_format($maxDebt, 0, ',', '.'),
            'tenor_months.in' => 'Tempo yang dipilih tidak sesuai dengan batas nominal utang (maks. ' . max($allowedTenors) . ' bulan).',
        ]);

        DB::beginTransaction();
        try {
            $paidAmount = (float) $request->input('amount_paid');
            $tenorMonths = (int) ($request->input('tenor_months') ?: ($debt->tenor_months ?: 1));
            $customerName = $debt->customer->name
                ?? ($debt->order->user->name ?? 'Pelanggan');

            DebtPayment::create([
                'debt_id'     => $debt->id,
                'amount_paid' => $paidAmount,
            ]);

            $debt->remaining_debt = max(0, (float) $debt->remaining_debt - $paidAmount);
            $isPaidOff = $debt->remaining_debt <= 0;

            $debt->tenor_months = $tenorMonths;
            if ($isPaidOff) {
                $debt->due_date = null;
            } elseif ($request->filled('tenor_months')) {
                $debt->due_date = ($debt->due_date ? $debt->due_date->copy() : now())
                    ->addMonthsNoOverflow($tenorMonths)
                    ->toDateString();
            }

            if ($isPaidOff) {
                $debt->status = 'paid';
                $debt->remaining_debt = 0;
            } else {
                $debt->status = 'partial';
            }
            $debt->save();

            if ($debt->order_id) {
                $order = Order::find($debt->order_id);
                if ($order) {
                    $order->paid_amount = min((float) $order->total_amount, (float) $order->paid_amount + $paidAmount);
                    if ($isPaidOff) {
                        $order->status = 'paid';
                    }
                    $order->save();
                }
            }

            $dueDateMeta = null;
            if ($debt->due_date) {
                $dueDateMeta = is_object($debt->due_date)
                    ? $debt->due_date->toDateString()
                    : (string) $debt->due_date;
            }

            ActivityLogger::record(
                module: 'debt',
                action: $isPaidOff ? 'paid' : 'installment',
                description: ($isPaidOff ? 'Melunasi utang' : 'Mencatat cicilan utang')
                    . ' sebesar Rp ' . number_format($paidAmount, 0, ',', '.')
                    . ' untuk customer ' . $customerName
                    . ' (tempo ' . $tenorMonths . ' bln, sisa utang: Rp ' . number_format((float) $debt->remaining_debt, 0, ',', '.') . ')',
                customerName: $customerName,
                targetId: (string) $debt->id,
                meta: [
                    'debt_id'        => (string) $debt->id,
                    'order_id'       => $debt->order_id ? (string) $debt->order_id : null,
                    'amount_paid'    => $paidAmount,
                    'tenor_months'   => $tenorMonths,
                    'due_date'       => $dueDateMeta,
                    'remaining_debt' => (float) $debt->remaining_debt,
                    'status'         => $debt->status,
                ]
            );

            DB::commit();

            return redirect()->back()->with('success', 'Pembayaran cicilan berhasil dicatat dan laporan omzet diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors('Gagal mencatat pembayaran: ' . $e->getMessage());
        }
    }

    public function archivePaid()
    {
        $archivedCount = Debt::where('status', 'paid')->count();
        Debt::where('status', 'paid')->delete();

        if ($archivedCount > 0) {
            ActivityLogger::record(
                module: 'debt',
                action: 'archived',
                description: 'Mengarsipkan ' . $archivedCount . ' data utang yang sudah lunas',
                meta: ['archived_count' => $archivedCount]
            );
        }

        return redirect()->back()->with('success', 'Semua utang yang sudah lunas berhasil diarsipkan.');
    }
}