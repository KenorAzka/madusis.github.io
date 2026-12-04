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

                // Untuk order non-debt yang lunas, gunakan total_amount; untuk order debt, gunakan paid_amount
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

    public function reports(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $search = $request->input('search');

        $ordersQuery = Order::with(['user', 'cashier', 'orderItems.product']);

        if ($startDate && $endDate) {
            $ordersQuery->whereBetween('created_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay(),
            ]);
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

        $paymentsQuery = DebtPayment::with(['debt.customer']);

        if ($startDate && $endDate) {
            $paymentsQuery->whereBetween('created_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay(),
            ]);
        }

        if ($search) {
            $paymentsQuery->whereHas('debt.customer', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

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

        $debtsQuery = Debt::where('status', '!=', 'paid');
        if ($search) {
            $debtsQuery->whereHas('customer', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }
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
}