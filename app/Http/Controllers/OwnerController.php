<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\Debt;
use App\Models\DebtPayment;
use App\Models\Product;
use Carbon\Carbon;

class OwnerController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:owner']);
    }

    public function dashboard()
    {
        $now = Carbon::now();
        $monthStart = $now->copy()->startOfMonth();
        $monthEnd = $now->copy()->endOfMonth();

        // Omzet Bulanan: uang yang benar-benar sudah masuk pada bulan berjalan
        // (order cash/qris bulan ini + DP/bayar awal order debt bulan ini + cicilan utang bulan ini)
        $monthlyCashQrisOmzet = Order::whereBetween('created_at', [$monthStart, $monthEnd])
            ->where('status', '!=', 'cancelled')
            ->where('payment_method', '!=', 'debt')
            ->sum('total_amount');

        $monthlyDebtDpOmzet = Order::whereBetween('created_at', [$monthStart, $monthEnd])
            ->where('status', '!=', 'cancelled')
            ->where('payment_method', 'debt')
            ->sum('paid_amount');

        $monthlyDebtPaymentOmzet = DebtPayment::whereBetween('created_at', [$monthStart, $monthEnd])
            ->sum('amount_paid');

        $monthlyOmzet = (float) $monthlyCashQrisOmzet + (float) $monthlyDebtDpOmzet + (float) $monthlyDebtPaymentOmzet;

        // Total Omzet Lunas / Diterima Keseluruhan (Sepanjang Masa):
        // (order cash/qris + DP/bayar awal order debt + seluruh pembayaran cicilan utang)
        $totalCashQrisOmzet = Order::where('status', '!=', 'cancelled')
            ->where('payment_method', '!=', 'debt')
            ->sum('total_amount');

        $totalDebtDpOmzet = Order::where('status', '!=', 'cancelled')
            ->where('payment_method', 'debt')
            ->sum('paid_amount');

        $totalDebtPaymentOmzet = DebtPayment::sum('amount_paid');

        $totalOmzet = (float) $totalCashQrisOmzet + (float) $totalDebtDpOmzet + (float) $totalDebtPaymentOmzet;

        // Total Utang Aktif Sisa yang Belum Lunas
        $totalDebt = Debt::where('status', '!=', 'paid')->sum('remaining_debt');

        // Rekap penjualan per produk - SEPANJANG MASA
        $soldAllTimeByProduct = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', '!=', 'cancelled')
            ->select('order_items.product_id', DB::raw('SUM(order_items.quantity) as total_sold'))
            ->groupBy('order_items.product_id')
            ->pluck('total_sold', 'product_id');

        // Rekap penjualan per produk - BULANAN (bulan berjalan)
        $soldMonthlyByProduct = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', '!=', 'cancelled')
            ->whereBetween('orders.created_at', [$monthStart, $monthEnd])
            ->select('order_items.product_id', DB::raw('SUM(order_items.quantity) as total_sold'))
            ->groupBy('order_items.product_id')
            ->pluck('total_sold', 'product_id');

        $productsBase = Product::select('id', 'name', 'stock')->get();

        $allTimeProducts = $productsBase->map(function ($product) use ($soldAllTimeByProduct) {
            $item = clone $product;
            $item->total_sold = (int) ($soldAllTimeByProduct[$product->id] ?? 0);
            return $item;
        });

        $monthlyProducts = $productsBase->map(function ($product) use ($soldMonthlyByProduct) {
            $item = clone $product;
            $item->total_sold = (int) ($soldMonthlyByProduct[$product->id] ?? 0);
            return $item;
        });

        // Sepanjang Masa: Terlaris & Kurang/Tidak Laris
        $topProducts = $allTimeProducts
            ->sortByDesc('total_sold')
            ->take(5)
            ->values();

        $lowSellingProducts = $allTimeProducts
            ->sortBy([
                ['total_sold', 'asc'],
                ['name', 'asc'],
            ])
            ->take(5)
            ->values();

        // Bulanan: Terlaris & Kurang/Tidak Laris
        $monthlyTopProducts = $monthlyProducts
            ->sortByDesc('total_sold')
            ->take(5)
            ->values();

        $monthlyLowSellingProducts = $monthlyProducts
            ->sortBy([
                ['total_sold', 'asc'],
                ['name', 'asc'],
            ])
            ->take(5)
            ->values();

        // Stok Kritis <= 6
        $lowStockProducts = $allTimeProducts
            ->filter(function ($product) {
                return (int) $product->stock <= 6;
            })
            ->sortBy('stock')
            ->values();

        // Pelanggan Paling Sering Membeli (total_spent dihitung dari nominal yang sudah dibayarkan)
        $topCustomers = Order::with(['user', 'cashier'])
            ->where('status', '!=', 'cancelled')
            ->get()
            ->groupBy(function ($order) {
                $name = trim((string) ($order->user->name ?? 'Pelanggan Umum'));
                return strtolower($name !== '' ? $name : 'pelanggan umum');
            })
            ->map(function ($customerOrders) {
                $firstOrder = $customerOrders->first();
                $name = trim((string) ($firstOrder->user->name ?? 'Pelanggan Umum'));

                $totalPaidSpent = (float) $customerOrders->sum(function ($order) {
                    if (($order->payment_method ?? '') === 'debt') {
                        return (float) ($order->paid_amount ?? 0);
                    }
                    return (float) ($order->total_amount ?? 0);
                });

                return [
                    'name'        => $name !== '' ? $name : 'Pelanggan Umum',
                    'order_count' => $customerOrders->count(),
                    'total_spent' => $totalPaidSpent,
                ];
            })
            ->sortByDesc('total_spent')
            ->sortByDesc('order_count')
            ->take(5)
            ->values();

        $orders = Order::with(['user', 'cashier', 'orderItems.product'])
            ->latest()
            ->take(10)
            ->get()
            ->map(function ($order) {
                $order->activity_type = 'order';
                $order->activity_time = $order->created_at;
                return $order;
            });

        $payments = DebtPayment::with(['debt.customer'])
            ->latest()
            ->take(10)
            ->get()
            ->map(function ($payment) {
                $payment->activity_type = 'debt_payment';
                $payment->activity_time = $payment->created_at;
                return $payment;
            });

        $recentActivities = $orders->concat($payments)
            ->sortByDesc('activity_time')
            ->take(5)
            ->values();

        return view('owner.dashboard', compact(
            'monthlyOmzet',
            'totalOmzet',
            'totalDebt',
            'recentActivities',
            'topProducts',
            'lowSellingProducts',
            'monthlyTopProducts',
            'monthlyLowSellingProducts',
            'lowStockProducts',
            'topCustomers'
        ));
    }

    private function buildReportQueries(Request $request): array
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $search = $request->input('search');
        $paymentMethod = $request->input('payment_method');
        $status = $request->input('status');

        $ordersQuery = Order::with(['user', 'cashier', 'orderItems.product']);

        if ($startDate && $endDate) {
            $ordersQuery->whereBetween('created_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay(),
            ]);
        } elseif ($startDate) {
            $ordersQuery->where('created_at', '>=', Carbon::parse($startDate)->startOfDay());
        } elseif ($endDate) {
            $ordersQuery->where('created_at', '<=', Carbon::parse($endDate)->endOfDay());
        }

        if ($search) {
            $ordersQuery->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhere('payment_method', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('cashier', function ($cashierQuery) use ($search) {
                      $cashierQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($paymentMethod) {
            $ordersQuery->where('payment_method', $paymentMethod);
        }

        if ($status) {
            $ordersQuery->where('status', $status);
        }

        $paymentsQuery = DebtPayment::with(['debt.customer']);

        if ($startDate && $endDate) {
            $paymentsQuery->whereBetween('created_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay(),
            ]);
        } elseif ($startDate) {
            $paymentsQuery->where('created_at', '>=', Carbon::parse($startDate)->startOfDay());
        } elseif ($endDate) {
            $paymentsQuery->where('created_at', '<=', Carbon::parse($endDate)->endOfDay());
        }

        if ($search) {
            $paymentsQuery->whereHas('debt.customer', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        $debtsQuery = Debt::where('status', '!=', 'paid');
        if ($search) {
            $debtsQuery->whereHas('customer', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        return compact(
            'ordersQuery',
            'paymentsQuery',
            'debtsQuery',
            'startDate',
            'endDate',
            'search',
            'paymentMethod',
            'status'
        );
    }

    public function reports(Request $request)
    {
        $q = $this->buildReportQueries($request);
        $ordersQuery = $q['ordersQuery'];
        $paymentsQuery = $q['paymentsQuery'];
        $debtsQuery = $q['debtsQuery'];
        $startDate = $q['startDate'];
        $endDate = $q['endDate'];
        $search = $q['search'];

        // Omzet masuk riil: order cash/qris + DP/bayar awal order debt + cicilan utang
        $cashQrisOmzet = (clone $ordersQuery)
            ->where('status', '!=', 'cancelled')
            ->where('payment_method', '!=', 'debt')
            ->sum('total_amount');

        $debtDpOmzet = (clone $ordersQuery)
            ->where('status', '!=', 'cancelled')
            ->where('payment_method', 'debt')
            ->sum('paid_amount');

        $installmentOmzet = (clone $paymentsQuery)->sum('amount_paid');

        $totalReportOmzet = (float) $cashQrisOmzet + (float) $debtDpOmzet + (float) $installmentOmzet;
        $totalReportTransactions = (clone $ordersQuery)->count() + (clone $paymentsQuery)->count();
        $totalReportDebt = $debtsQuery->sum('remaining_debt');

        $allOrders = $ordersQuery->latest()->paginate(15)->withQueryString();
        $recentPayments = $paymentsQuery->latest()->get();

        return view('owner.reports', compact(
            'allOrders',
            'recentPayments',
            'totalReportOmzet',
            'totalReportTransactions',
            'totalReportDebt',
            'startDate',
            'endDate',
            'search'
        ));
    }

    public function exportReportsExcel(Request $request)
    {
        $q = $this->buildReportQueries($request);
        $ordersQuery = $q['ordersQuery'];
        $paymentsQuery = $q['paymentsQuery'];
        $debtsQuery = $q['debtsQuery'];

        $orders = (clone $ordersQuery)->latest()->get();
        $payments = (clone $paymentsQuery)->latest()->get();

        $activeOrders = $orders->filter(fn($o) => ($o->status ?? '') !== 'cancelled');
        $sumCash = (float) $activeOrders->where('payment_method', 'cash')->sum('total_amount');
        $sumQris = (float) $activeOrders->where('payment_method', 'qris')->sum('total_amount');
        $sumDebt = (float) $activeOrders->where('payment_method', 'debt')->sum('total_amount');
        $sumCicilan = (float) $payments->sum('amount_paid');

        $cashQrisOmzet = (float) $activeOrders->where('payment_method', '!=', 'debt')->sum('total_amount');
        $debtDpOmzet = (float) $activeOrders->where('payment_method', 'debt')->sum('paid_amount');
        $totalReportOmzet = $cashQrisOmzet + $debtDpOmzet + $sumCicilan;
        $totalReportTransactions = $orders->count() + $payments->count();
        $totalReportDebt = (float) $debtsQuery->sum('remaining_debt');

        $periodStart = $q['startDate'] ?: 'Semua Tanggal Awal';
        $periodEnd = $q['endDate'] ?: 'Tanggal Terkini';
        $methodLabel = $q['paymentMethod'] ? strtoupper((string) $q['paymentMethod']) : 'SEMUA';
        $statusLabel = $q['status'] ? strtoupper((string) $q['status']) : 'SEMUA';
        $printedAt = now()->format('d/m/Y H:i') . ' WIB';
        $printedBy = auth()->user()->name ?? 'Owner';

        $esc = fn($v) => htmlspecialchars((string) ($v ?? ''), ENT_QUOTES, 'UTF-8');

        $orderRowsHtml = '';
        foreach ($orders as $ord) {
            $timeStr = $ord->created_at ? Carbon::parse($ord->created_at)->format('d/m/Y H:i') : '-';
            $customer = $ord->user->name ?? 'Umum';
            $cashier = $ord->cashier->name ?? 'Kasir';
            $itemsText = collect($ord->orderItems ?? [])->map(function ($it) {
                $name = $it->product->name ?? 'Produk';
                $qty = $it->quantity ?? 0;
                $sub = !is_null($it->subtotal) ? ' - Rp ' . number_format((float) $it->subtotal, 0, ',', '.') : '';
                return "{$name} (x{$qty}){$sub}";
            })->implode('; ');

            $orderRowsHtml .= '<tr>'
                . '<td>' . $esc('#' . $ord->id) . '</td>'
                . '<td>' . $esc($timeStr) . '</td>'
                . '<td>' . $esc($customer) . '</td>'
                . '<td>' . $esc($cashier) . '</td>'
                . '<td>' . $esc($itemsText) . '</td>'
                . '<td>' . $esc(strtoupper((string) ($ord->payment_method ?? 'cash'))) . '</td>'
                . '<td align="right">' . (float) ($ord->paid_amount ?? 0) . '</td>'
                . '<td align="right">' . (float) ($ord->change_amount ?? 0) . '</td>'
                . '<td>' . $esc(strtoupper((string) ($ord->status ?? 'unpaid'))) . '</td>'
                . '<td align="right">' . (float) ($ord->total_amount ?? 0) . '</td>'
                . '</tr>';
        }
        if ($orderRowsHtml === '') {
            $orderRowsHtml = '<tr><td colspan="10" align="center">Tidak ada data transaksi sesuai filter.</td></tr>';
        }

        $paymentRowsHtml = '';
        foreach ($payments as $p) {
            $pTime = $p->created_at ? Carbon::parse($p->created_at)->format('d/m/Y H:i') : '-';
            $cust = $p->debt->customer->name ?? 'Pelanggan';
            $rem = (float) ($p->debt->remaining_debt ?? 0);
            $st = $rem <= 0 ? 'LUNAS' : 'DICICIL';

            $paymentRowsHtml .= '<tr>'
                . '<td>' . $esc($pTime) . '</td>'
                . '<td>' . $esc($cust) . '</td>'
                . '<td align="right">' . (float) ($p->amount_paid ?? 0) . '</td>'
                . '<td align="right">' . $rem . '</td>'
                . '<td>' . $esc($st) . '</td>'
                . '</tr>';
        }
        if ($paymentRowsHtml === '') {
            $paymentRowsHtml = '<tr><td colspan="5" align="center">Belum ada riwayat pembayaran cicilan utang.</td></tr>';
        }

        $html = '<!DOCTYPE html><html><head><meta charset="UTF-8"><style>'
            . 'body{font-family:Arial,sans-serif;font-size:11px;color:#0f172a;}'
            . 'table{border-collapse:collapse;width:100%;margin-bottom:16px;}'
            . 'th,td{border:1px solid #cbd5e1;padding:6px 8px;vertical-align:top;}'
            . 'th{background:#1c2a3a;color:#fff;font-weight:bold;}'
            . '.summary-th{background:#e2e8f0;color:#0f172a;text-align:left;}'
            . '</style></head><body>'
            . '<h2 style="margin:0 0 4px;color:#1c2a3a;">MADUSIS — LAPORAN KEUANGAN &amp; AUDIT UTANG</h2>'
            . '<div style="font-size:10px;color:#475569;margin-bottom:12px;">'
            . 'Periode: ' . $esc($periodStart) . ' s/d ' . $esc($periodEnd)
            . ' | Metode: ' . $esc($methodLabel)
            . ' | Status: ' . $esc($statusLabel)
            . ' | Dicetak: ' . $esc($printedAt)
            . ' | Oleh: ' . $esc($printedBy)
            . '</div>'
            . '<table><tr>'
            . '<th class="summary-th">Total Transaksi</th>'
            . '<th class="summary-th">Total Omzet Masuk</th>'
            . '<th class="summary-th">Sisa Utang Aktif</th>'
            . '<th class="summary-th">Cash</th>'
            . '<th class="summary-th">QRIS</th>'
            . '<th class="summary-th">Bon / Debt</th>'
            . '<th class="summary-th">Cicilan Utang</th>'
            . '</tr><tr>'
            . '<td align="right">' . $totalReportTransactions . '</td>'
            . '<td align="right">' . $totalReportOmzet . '</td>'
            . '<td align="right">' . $totalReportDebt . '</td>'
            . '<td align="right">' . $sumCash . '</td>'
            . '<td align="right">' . $sumQris . '</td>'
            . '<td align="right">' . $sumDebt . '</td>'
            . '<td align="right">' . $sumCicilan . '</td>'
            . '</tr></table>'
            . '<h3>1. Riwayat Penjualan POS (' . $orders->count() . ' data)</h3>'
            . '<table><thead><tr>'
            . '<th>ID</th><th>Waktu</th><th>Pelanggan</th><th>Kasir Bertugas</th><th>Item Dibeli</th>'
            . '<th>Metode</th><th>Dibayar</th><th>Kembalian</th><th>Status</th><th>Total Transaksi</th>'
            . '</tr></thead><tbody>' . $orderRowsHtml . '</tbody></table>'
            . '<h3>2. Log Pelunasan &amp; Pembayaran Cicilan Utang (' . $payments->count() . ' data)</h3>'
            . '<table><thead><tr>'
            . '<th>Waktu Pembayaran</th><th>Nama Pelanggan</th><th>Nominal Dibayar</th><th>Sisa Utang Terakhir</th><th>Status Bon</th>'
            . '</tr></thead><tbody>' . $paymentRowsHtml . '</tbody></table>'
            . '</body></html>';

        $filename = 'Laporan_Keuangan_Madusis_' . now()->format('Ymd_His') . '.xls';

        return response("\xEF\xBB\xBF" . $html, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'max-age=0',
        ]);
    }
}