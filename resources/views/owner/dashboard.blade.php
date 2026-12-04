@extends('layouts.app')
@section('title', 'Madusis')

@section('styles')
<style>
    .owner-dash-container {
        flex: 1;
        min-height: 0;
        height: 100%;
        width: 100%;
        padding: 18px 24px 22px;
        overflow-y: auto;
        overflow-x: hidden;
        background: #f8fafc;
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
        gap: 14px;
        font-family: 'Poppins', sans-serif;
        -webkit-overflow-scrolling: touch;
    }
    .owner-dash-container::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    .owner-dash-container::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 999px;
    }
    .owner-dash-container::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 999px;
    }
    .owner-dash-container::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
    .owner-dash-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        flex-shrink: 0;
    }
    .owner-quick-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    /* Tombol Toggle & Bar Ringkasan KPI: Disembunyikan di PC, Aktif di Mobile */
    .own-kpi-toggle-btn {
        display: none;
    }
    .own-kpi-collapsed-bar {
        display: none;
    }

    .owner-btn-dark {
        background: linear-gradient(135deg, #1c2a3a 0%, #0284c7 100%);
        color: #ffffff;
        text-decoration: none;
        padding: 10px 16px;
        border-radius: 10px;
        font-size: 11.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        white-space: nowrap;
        box-shadow: 0 4px 12px rgba(28, 42, 58, 0.14);
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }
    .owner-btn-dark:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(28, 42, 58, 0.2);
    }
    .owner-btn-light {
        background: #ffffff;
        color: #1c2a3a;
        border: 1px solid #cbd5e1;
        text-decoration: none;
        padding: 10px 16px;
        border-radius: 10px;
        font-size: 11.5px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        white-space: nowrap;
        transition: all 0.18s ease;
    }
    .owner-btn-light:hover {
        border-color: #1c2a3a;
        background: #f1f5f9;
    }

    /* KPI Strip Bergaya Gradien */
    .own-kpi-wrapper {
        display: block;
        flex-shrink: 0;
    }
    .kpi-showcase-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
    }
    @media (max-width: 1024px) {
        .kpi-showcase-grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 8px;
        }
    }
    .kpi-gradient-card {
        position: relative;
        overflow: hidden;
        border-radius: 15px;
        padding: 15px 18px;
        color: #ffffff;
        box-shadow: 0 10px 22px rgba(15, 23, 42, 0.12);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 106px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .kpi-gradient-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 26px rgba(15, 23, 42, 0.16);
    }
    .kpi-grad-emerald {
        background: linear-gradient(135deg, #0ea57e 0%, #047857 100%);
    }
    .kpi-grad-cyan {
        background: linear-gradient(135deg, #0694c7 0%, #0369a1 100%);
    }
    .kpi-grad-amber {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    }
    .kpi-card-top {
        display: flex;
        align-items: center;
        gap: 9px;
        position: relative;
        z-index: 2;
    }
    .kpi-mini-icon {
        width: 26px;
        height: 26px;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(4px);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11.5px;
        color: #ffffff;
        flex-shrink: 0;
    }
    .kpi-card-label {
        font-size: 12px;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.95);
    }
    .kpi-card-value {
        font-size: 21px;
        font-weight: 800;
        line-height: 1.2;
        margin: 8px 0 4px 0;
        position: relative;
        z-index: 2;
        letter-spacing: -0.3px;
        word-break: break-word;
    }
    .kpi-card-sub {
        font-size: 11px;
        color: rgba(255, 255, 255, 0.9);
        position: relative;
        z-index: 2;
    }
    .kpi-watermark-icon {
        position: absolute;
        right: -10px;
        bottom: -14px;
        font-size: 74px;
        color: rgba(255, 255, 255, 0.14);
        pointer-events: none;
        z-index: 1;
    }

    /* Period Switcher Grafik */
    .owner-chart-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        background: #ffffff;
        padding: 10px 14px;
        border-radius: 12px;
        border: 1px solid var(--border-color, #e2e8f0);
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
        flex-shrink: 0;
    }
    .owner-desktop-periods {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .chart-period-group {
        display: inline-flex;
        background: #e2e8f0;
        padding: 3px;
        border-radius: 10px;
        gap: 3px;
    }
    .chart-period-btn {
        border: none;
        background: transparent;
        color: #475569;
        font-size: 11px;
        font-weight: 700;
        padding: 6px 12px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.16s ease;
        white-space: nowrap;
    }
    .chart-period-btn.is-active {
        background: #1c2a3a;
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(28, 42, 58, 0.18);
    }

    .own-mobile-dropdown-wrap {
        display: none;
    }

    /* Charts Grid */
    .owner-charts-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        flex-shrink: 0;
    }

    /* Bottom Grid: Pelanggan Sering Membeli, Stok Kritis & 5 Aktivitas Terakhir */
    .owner-bottom-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
        align-items: start;
        flex-shrink: 0;
    }
    @media (max-width: 1200px) {
        .owner-bottom-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (max-width: 1024px) {
        .owner-charts-grid,
        .owner-bottom-grid {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    .owner-panel {
        background: #ffffff;
        padding: 16px 18px;
        border-radius: 14px;
        border: 1px solid var(--border-color, #e2e8f0);
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        min-width: 0;
        box-sizing: border-box;
    }
    .owner-panel-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-bottom: 12px;
        padding-bottom: 10px;
        border-bottom: 1px solid #f1f5f9;
        flex-wrap: wrap;
    }
    .owner-panel-title {
        font-size: 13.5px;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 7px;
    }
    .owner-chart-canvas-wrap {
        position: relative;
        height: 235px;
        width: 100%;
    }
    .chart-empty-placeholder {
        height: 100%;
        display: none;
        align-items: center;
        justify-content: center;
        color: #64748b;
        font-size: 12px;
        text-align: center;
        padding: 12px;
    }

    /* Pelanggan Sering Membeli */
    .top-customer-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        font-size: 12px;
        min-width: 0;
    }
    .top-customer-rank {
        width: 24px;
        height: 24px;
        border-radius: 999px;
        background: #e0f2fe;
        color: #0369a1;
        font-size: 11px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .top-customer-rank.is-top1 {
        background: #fef3c7;
        color: #b45309;
    }
    .badge-customer-freq {
        font-size: 10px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 999px;
        background: #dcfce7;
        color: #15803d;
        white-space: nowrap;
        display: inline-block;
        flex-shrink: 0;
    }

    /* Stok Kritis List */
    .critical-stock-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        font-size: 12px;
        min-width: 0;
    }
    .critical-stock-item.is-empty {
        background: #fef2f2;
        border-color: #fecaca;
    }
    .badge-stock-habis {
        font-size: 10px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 999px;
        background: #fee2e2;
        color: #dc2626;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .badge-stock-kritis {
        font-size: 10px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 999px;
        background: #fef3c7;
        color: #b45309;
        white-space: nowrap;
        flex-shrink: 0;
    }

    /* Aktivitas List */
    .badge-order-debt {
        font-size: 10px;
        padding: 3px 8px;
        border-radius: 6px;
        font-weight: 700;
        background: #fee2e2;
        color: #dc2626;
        white-space: nowrap;
    }
    .badge-order-paid {
        font-size: 10px;
        padding: 3px 8px;
        border-radius: 6px;
        font-weight: 700;
        background: #dcfce7;
        color: #15803d;
        white-space: nowrap;
    }
    .badge-order-qris {
        font-size: 10px;
        padding: 3px 8px;
        border-radius: 6px;
        font-weight: 700;
        background: #e0f2fe;
        color: #0369a1;
        white-space: nowrap;
    }
    .badge-order-void {
        font-size: 10px;
        padding: 3px 8px;
        border-radius: 6px;
        font-weight: 700;
        background: #fef2f2;
        color: #991b1b;
        border: 1px solid #fecaca;
        white-space: nowrap;
    }
    .badge-cashier-inline {
        font-size: 10px;
        font-weight: 700;
        color: #334155;
        background: #e2e8f0;
        padding: 2px 7px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .owner-activity-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        background: #f8fafc;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        font-size: 12px;
        min-width: 0;
    }
    .owner-activity-row-cicilan {
        background: #f0fdf4;
        border-color: #bbf7d0;
    }

    /* Mode Mobile (<= 768px): KPI disembunyikan default & tombol Hide/Show KPI muncul */
    @media (max-width: 768px) {
        .owner-dash-container {
            padding: 10px 10px 16px;
            gap: 8px;
        }
        .own-kpi-toggle-btn {
            background: #ffffff;
            color: #1c2a3a;
            border: 1px solid #cbd5e1;
            padding: 8px 12px;
            border-radius: 9px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            white-space: nowrap;
            transition: all 0.16s ease;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        }
        .own-kpi-toggle-btn.is-active {
            background: #1c2a3a;
            color: #ffffff;
            border-color: #1c2a3a;
        }
        .own-kpi-collapsed-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 6px;
            background: #ffffff;
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
            padding: 8px 10px;
            flex-shrink: 0;
        }
        .own-kpi-collapsed-bar.is-hidden {
            display: none;
        }
        .own-quick-stats {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 5px;
        }
        .own-quick-chip {
            font-size: 10px;
            font-weight: 600;
            color: #334155;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 3px 8px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .own-quick-chip strong {
            color: #0f172a;
            font-weight: 700;
        }

        .own-kpi-wrapper {
            display: grid;
            grid-template-rows: 0fr;
            opacity: 0;
            margin-top: -8px;
            pointer-events: none;
            transition: grid-template-rows 0.3s cubic-bezier(0.16, 1, 0.3, 1),
                        opacity 0.22s ease,
                        margin-top 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .own-kpi-wrapper.is-open {
            grid-template-rows: 1fr;
            opacity: 1;
            margin-top: 0;
            pointer-events: auto;
        }
        .own-kpi-inner {
            overflow: hidden;
        }

        .owner-panel {
            padding: 12px 14px;
            border-radius: 12px;
        }
        .owner-chart-canvas-wrap {
            height: 205px;
        }
    }

    /* Khusus Mobile (<= 640px): Dropdown Scrollable untuk Pilihan Periode & Pintasan */
    @media (max-width: 640px) {
        .owner-dash-header > div:first-child {
            width: 100%;
        }
        .owner-quick-actions {
            width: 100%;
        }
        .own-kpi-toggle-btn,
        .owner-quick-actions .owner-btn-light,
        .owner-quick-actions .owner-btn-dark {
            flex: 1 1 130px;
        }

        .owner-desktop-periods {
            display: none;
        }
        .own-mobile-dropdown-wrap {
            position: relative;
            display: block;
            width: 100%;
            min-width: 0;
        }
        .own-mobile-dd-trigger {
            width: 100%;
            padding: 8px 12px;
            border-radius: 9px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #1e293b;
            font-size: 11.5px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            cursor: pointer;
            box-sizing: border-box;
        }
        .own-mobile-dd-menu {
            display: none;
            position: absolute;
            top: calc(100% + 4px);
            left: 0;
            right: 0;
            z-index: 90;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.14);
            max-height: 200px;
            overflow-y: auto;
            overflow-x: hidden;
            -webkit-overflow-scrolling: touch;
            padding: 4px 0;
        }
        .own-mobile-dd-menu.is-open {
            display: block;
        }
        .own-mobile-dd-group {
            padding: 5px 10px 3px;
            font-size: 9.5px;
            font-weight: 700;
            text-transform: uppercase;
            color: #64748b;
            background: #f8fafc;
            border-top: 1px solid #f1f5f9;
            border-bottom: 1px solid #f1f5f9;
        }
        .own-mobile-dd-group:first-child {
            border-top: none;
        }
        .own-mobile-dd-item {
            width: 100%;
            border: none;
            background: transparent;
            text-align: left;
            padding: 8px 12px;
            font-size: 11.5px;
            color: #1e293b;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .own-mobile-dd-item:hover,
        .own-mobile-dd-item.is-selected {
            background: #e0f2fe;
            color: #0369a1;
            font-weight: 700;
        }

        .owner-activity-row {
            flex-direction: column;
            align-items: flex-start;
            gap: 6px;
        }
    }
</style>
@endsection

@section('content')
@php
    $criticalLimit = 6;
    $currentMonthLabel = now()->translatedFormat('F Y');
    $activitiesCollection = collect($recentActivities ?? []);
    $fiveActivities = $activitiesCollection->take(5);

    // Fallback dari aktivitas jika variabel khusus tidak dikirim
    $salesMap = [];
    $productsMap = [];
    $customersMap = [];

    foreach ($activitiesCollection as $act) {
        if (!is_object($act) && !is_array($act)) {
            continue;
        }
        if ((data_get($act, 'activity_type') ?? '') === 'order' && (data_get($act, 'status') ?? '') !== 'cancelled') {
            $custName = trim((string) (data_get($act, 'customer.name') ?? data_get($act, 'user.name') ?? 'Pelanggan Umum'));
            if ($custName === '') {
                $custName = 'Pelanggan Umum';
            }
            $custKey = strtolower($custName);
            $orderTotal = (float) data_get($act, 'total_amount', 0);

            if (!isset($customersMap[$custKey])) {
                $customersMap[$custKey] = [
                    'name' => $custName,
                    'order_count' => 0,
                    'total_spent' => 0.0,
                ];
            }
            $customersMap[$custKey]['order_count'] += 1;
            $customersMap[$custKey]['total_spent'] += $orderTotal;

            foreach (data_get($act, 'orderItems', []) as $item) {
                $prod = data_get($item, 'product');
                $prodKey = (string) (data_get($prod, 'id') ?? data_get($item, 'product_id') ?? data_get($prod, 'name') ?? 'unknown');
                $prodName = data_get($prod, 'name') ?? 'Produk Dihapus';
                $qty = (int) data_get($item, 'quantity', 0);

                if (!isset($salesMap[$prodKey])) {
                    $salesMap[$prodKey] = [
                        'name' => $prodName,
                        'total_sold' => 0,
                    ];
                }
                $salesMap[$prodKey]['total_sold'] += $qty;

                if ($prod) {
                    $productsMap[$prodKey] = [
                        'name' => $prodName,
                        'stock' => (int) data_get($prod, 'stock', 0),
                    ];
                }
            }
        }
    }

    // Pelanggan sering membeli
    $topCustomersSource = collect($topCustomers ?? ($frequentCustomers ?? []));
    if ($topCustomersSource->isEmpty() && !empty($customersMap)) {
        $topCustomersSource = collect($customersMap)
            ->sortByDesc('order_count')
            ->sortByDesc('total_spent')
            ->take(5)
            ->values();
    }

    $topCustomersList = $topCustomersSource->map(function ($c) {
        return [
            'name' => (string) (data_get($c, 'name') ?? data_get($c, 'customer_name') ?? 'Pelanggan Umum'),
            'order_count' => (int) (data_get($c, 'order_count') ?? data_get($c, 'orders_count') ?? data_get($c, 'total_orders') ?? data_get($c, 'frequency') ?? 0),
            'total_spent' => (float) (data_get($c, 'total_spent') ?? data_get($c, 'total_amount') ?? data_get($c, 'spent') ?? 0),
        ];
    })->take(5)->values();

    // Sepanjang Masa (All Time)
    $allTimeTopSource = collect($topProducts ?? ($bestSellingProducts ?? []));
    $allTimeLowSource = collect($lowSellingProducts ?? ($leastSellingProducts ?? []));
    if ($allTimeTopSource->isEmpty() && !empty($salesMap)) {
        $allTimeTopSource = collect($salesMap)->sortByDesc('total_sold')->take(5)->values();
    }
    if ($allTimeLowSource->isEmpty() && !empty($salesMap)) {
        $allTimeLowSource = collect($salesMap)->sortBy('total_sold')->take(5)->values();
    }

    // Bulanan (Monthly)
    $monthlyTopSource = collect($monthlyTopProducts ?? []);
    $monthlyLowSource = collect($monthlyLowSellingProducts ?? []);
    if ($monthlyTopSource->isEmpty()) {
        $monthlyTopSource = $allTimeTopSource;
    }
    if ($monthlyLowSource->isEmpty()) {
        $monthlyLowSource = $allTimeLowSource;
    }

    $extractLabels = fn($col) => collect($col)->map(fn($p) => (string) (data_get($p, 'name') ?? 'Produk'))->values()->all();
    $extractValues = fn($col) => collect($col)->map(fn($p) => (int) (data_get($p, 'total_sold') ?? data_get($p, 'sold_qty') ?? data_get($p, 'quantity') ?? 0))->values()->all();

    $allTopLabels = $extractLabels($allTimeTopSource);
    $allTopValues = $extractValues($allTimeTopSource);
    $allLowLabels = $extractLabels($allTimeLowSource);
    $allLowValues = $extractValues($allTimeLowSource);

    $monTopLabels = $extractLabels($monthlyTopSource);
    $monTopValues = $extractValues($monthlyTopSource);
    $monLowLabels = $extractLabels($monthlyLowSource);
    $monLowValues = $extractValues($monthlyLowSource);

    // Stok kritis <= 6
    $lowStockSource = collect($lowStockProducts ?? ($criticalStockProducts ?? []));
    if ($lowStockSource->isEmpty() && !empty($productsMap)) {
        $lowStockSource = collect($productsMap)
            ->filter(fn($p) => (int) ($p['stock'] ?? 0) <= $criticalLimit)
            ->sortBy('stock')
            ->values();
    }

    $criticalStocks = $lowStockSource
        ->filter(fn($p) => (int) (data_get($p, 'stock') ?? 0) <= $criticalLimit)
        ->sortBy(fn($p) => (int) (data_get($p, 'stock') ?? 0))
        ->values();
@endphp

<div class="owner-dash-container"
    data-all-top-labels="{{ json_encode($allTopLabels) }}"
    data-all-top-values="{{ json_encode($allTopValues) }}"
    data-all-low-labels="{{ json_encode($allLowLabels) }}"
    data-all-low-values="{{ json_encode($allLowValues) }}"
    data-mon-top-labels="{{ json_encode($monTopLabels) }}"
    data-mon-top-values="{{ json_encode($monTopValues) }}"
    data-mon-low-labels="{{ json_encode($monLowLabels) }}"
    data-mon-low-values="{{ json_encode($monLowValues) }}">

    <!-- Header -->
    <div class="owner-dash-header">
        <div>
            <h2 style="font-size: 20px; font-weight: 800; color: #1e293b; margin: 0;">Executive Summary</h2>
            <p style="font-size: 11.5px; color: #64748b; margin: 3px 0 0 0;">
                Pantauan performa keuangan bulanan, performa produk bulanan &amp; sepanjang masa, pelanggan loyal, &amp; stok kritis (&le; {{ $criticalLimit }})
            </p>
        </div>
        <div class="owner-quick-actions">
            <!-- Tombol ini hanya muncul di mode mobile (<= 768px) -->
            <button type="button" class="own-kpi-toggle-btn" id="toggleOwnKpiBtn" onclick="toggleOwnKpiPanel()" aria-expanded="false" aria-controls="ownKpiWrapper">
                <i class="fa-solid fa-chart-pie" id="toggleOwnKpiIcon"></i>
                <span id="toggleOwnKpiLabel">Tampilkan KPI</span>
            </button>

            <a href="{{ route('owner.reports') }}" class="owner-btn-light">
                <i class="fa-solid fa-file-lines"></i> Laporan Detail
            </a>
            <a href="{{ route('owner.employees.index') }}" class="owner-btn-dark">
                <i class="fa-solid fa-users-gear"></i> Kelola Karyawan
            </a>
        </div>
    </div>

    <!-- Bar Ringkasan Cepat Saat KPI Disembunyikan di Mobile -->
    <div class="own-kpi-collapsed-bar" id="ownKpiCollapsedBar">
        <div class="own-quick-stats">
            <span class="own-quick-chip">
                <i class="fa-solid fa-calendar-check" style="color: #0369a1;"></i>
                Bulanan: <strong>Rp {{ number_format($monthlyOmzet ?? 0, 0, ',', '.') }}</strong>
            </span>
            <span class="own-quick-chip">
                <i class="fa-solid fa-circle-check" style="color: #047857;"></i>
                Lunas: <strong>Rp {{ number_format($totalOmzet ?? 0, 0, ',', '.') }}</strong>
            </span>
            <span class="own-quick-chip">
                <i class="fa-solid fa-book-bookmark" style="color: #d97706;"></i>
                Bon: <strong>Rp {{ number_format($totalDebt ?? 0, 0, ',', '.') }}</strong>
            </span>
        </div>
        <span style="font-size: 10px; color: #64748b;">
            KPI disembunyikan &bull; Klik <strong>Tampilkan KPI</strong>
        </span>
    </div>

    <!-- Panel KPI: Selalu tampil di PC, bisa di-toggle di Mobile -->
    <div class="own-kpi-wrapper" id="ownKpiWrapper">
        <div class="own-kpi-inner">
            <div class="kpi-showcase-grid">
                <div class="kpi-gradient-card kpi-grad-cyan">
                    <div class="kpi-card-top">
                        <span class="kpi-mini-icon"><i class="fa-solid fa-calendar-check"></i></span>
                        <span class="kpi-card-label">Omzet Bulanan ({{ $currentMonthLabel }})</span>
                    </div>
                    <div class="kpi-card-value">Rp {{ number_format($monthlyOmzet ?? 0, 0, ',', '.') }}</div>
                    <div class="kpi-card-sub">&#8599; Kas &amp; cicilan masuk bulan ini</div>
                    <i class="fa-solid fa-calendar-check kpi-watermark-icon"></i>
                </div>

                <div class="kpi-gradient-card kpi-grad-emerald">
                    <div class="kpi-card-top">
                        <span class="kpi-mini-icon"><i class="fa-solid fa-circle-check"></i></span>
                        <span class="kpi-card-label">Total Omzet Lunas</span>
                    </div>
                    <div class="kpi-card-value">Rp {{ number_format($totalOmzet ?? 0, 0, ',', '.') }}</div>
                    <div class="kpi-card-sub">Akumulasi kas &amp; pelunasan sepanjang masa</div>
                    <i class="fa-solid fa-sack-dollar kpi-watermark-icon"></i>
                </div>

                <div class="kpi-gradient-card kpi-grad-amber">
                    <div class="kpi-card-top">
                        <span class="kpi-mini-icon"><i class="fa-solid fa-book-bookmark"></i></span>
                        <span class="kpi-card-label">Total Bon / Utang Aktif</span>
                    </div>
                    <div class="kpi-card-value">Rp {{ number_format($totalDebt ?? 0, 0, ',', '.') }}</div>
                    <div class="kpi-card-sub">Sisa piutang pelanggan berjalan</div>
                    <i class="fa-solid fa-clock kpi-watermark-icon"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Toolbar Kategori Grafik: Bulanan vs Sepanjang Masa -->
    <div class="owner-chart-toolbar">
        <div style="font-size: 13px; font-weight: 700; color: #1e293b; display: flex; align-items: center; gap: 7px; flex-wrap: wrap;">
            <i class="fa-solid fa-chart-column" style="color: #0284c7;"></i>
            <span>Analitik Penjualan Produk</span>
            <span id="chartPeriodHint" style="font-size: 11px; font-weight: 600; color: #64748b;">
                — Periode {{ $currentMonthLabel }}
            </span>
        </div>

        <!-- Switcher Periode Desktop -->
        <div class="owner-desktop-periods">
            <div class="chart-period-group" role="group" aria-label="Kategori Periode Grafik">
                <button type="button" id="btnPeriodMonthly" class="chart-period-btn is-active" onclick="switchProductChartPeriod('monthly')">
                    Bulanan
                </button>
                <button type="button" id="btnPeriodAllTime" class="chart-period-btn" onclick="switchProductChartPeriod('all_time')">
                    Sepanjang Masa
                </button>
            </div>
        </div>

        <!-- Dropdown Scrollable Khusus Mobile (<= 640px) -->
        <div class="own-mobile-dropdown-wrap" id="ownMobileDropdownWrap">
            <button type="button" class="own-mobile-dd-trigger" id="ownMobileDdTrigger" onclick="toggleOwnMobileDropdown(event)" aria-expanded="false">
                <span id="ownMobileDdLabel">Periode: Bulanan ({{ $currentMonthLabel }})</span>
                <i class="fa-solid fa-chevron-down" id="ownMobileDdChevron" style="font-size: 10px; color: #64748b;"></i>
            </button>
            <div class="own-mobile-dd-menu" id="ownMobileDdMenu" role="listbox">
                <div class="own-mobile-dd-group">Periode Grafik</div>
                <button type="button" class="own-mobile-dd-item is-selected" data-period="monthly" data-label="Periode: Bulanan ({{ $currentMonthLabel }})" onclick="selectOwnMobilePeriod(this)">
                    <span>Bulanan ({{ $currentMonthLabel }})</span>
                </button>
                <button type="button" class="own-mobile-dd-item" data-period="all_time" data-label="Periode: Sepanjang Masa" onclick="selectOwnMobilePeriod(this)">
                    <span>Sepanjang Masa</span>
                </button>
                <div class="own-mobile-dd-group">Bagian Ringkasan</div>
                <button type="button" class="own-mobile-dd-item" data-scroll="#ownBottomSection" data-label="Ke Ringkasan Bawah (Pelanggan &amp; Stok)" onclick="selectOwnMobileScroll(this)">
                    <span>Pelanggan, Stok Kritis &amp; Aktivitas</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Grafik Barang Laris & Tidak Laris -->
    <div class="owner-charts-grid">
        <div class="owner-panel">
            <div class="owner-panel-head">
                <h4 class="owner-panel-title">
                    <i class="fa-solid fa-fire" style="color: #16a34a;"></i> Barang Paling Laris
                </h4>
                <span id="topChartBadge" style="font-size: 10px; font-weight: 700; color: #15803d; background: #dcfce7; padding: 3px 9px; border-radius: 999px;">
                    Terlaris &bull; Bulanan
                </span>
            </div>
            <div class="owner-chart-canvas-wrap">
                <canvas id="topProductsChart"></canvas>
                <div id="topProductsEmpty" class="chart-empty-placeholder">
                    Belum ada data penjualan barang untuk periode ini.
                </div>
            </div>
        </div>

        <div class="owner-panel">
            <div class="owner-panel-head">
                <h4 class="owner-panel-title">
                    <i class="fa-solid fa-arrow-trend-down" style="color: #d97706;"></i> Barang Kurang / Tidak Laris
                </h4>
                <span id="lowChartBadge" style="font-size: 10px; font-weight: 700; color: #b45309; background: #fef3c7; padding: 3px 9px; border-radius: 999px;">
                    Perlu Evaluasi &bull; Bulanan
                </span>
            </div>
            <div class="owner-chart-canvas-wrap">
                <canvas id="lowProductsChart"></canvas>
                <div id="lowProductsEmpty" class="chart-empty-placeholder">
                    Belum ada data penjualan barang untuk periode ini.
                </div>
            </div>
        </div>
    </div>

    <!-- Bagian Bawah: Pelanggan Sering Membeli, Stok Kritis (<= 6) & 5 Aktivitas Terakhir -->
    <div class="owner-bottom-grid" id="ownBottomSection">
        <!-- Pelanggan Paling Sering Membeli -->
        <div class="owner-panel">
            <div class="owner-panel-head">
                <h4 class="owner-panel-title">
                    <i class="fa-solid fa-crown" style="color: #d97706;"></i> Pelanggan Sering Membeli
                </h4>
                <span style="font-size: 10px; font-weight: 700; color: #0369a1; background: #e0f2fe; padding: 3px 9px; border-radius: 999px;">
                    Top {{ $topCustomersList->count() }}
                </span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 8px;">
                @forelse($topCustomersList as $idx => $cust)
                    <div class="top-customer-item">
                        <div style="display: flex; align-items: center; gap: 10px; min-width: 0;">
                            <span class="top-customer-rank {{ $idx === 0 ? 'is-top1' : '' }}">{{ $idx + 1 }}</span>
                            <div style="min-width: 0;">
                                <div style="font-weight: 700; color: #1e293b; overflow-wrap: anywhere;">
                                    {{ $cust['name'] }}
                                </div>
                                <div style="font-size: 10px; color: #64748b;">
                                    Total belanja: Rp {{ number_format($cust['total_spent'], 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                        <span class="badge-customer-freq">
                            {{ $cust['order_count'] }}x Belanja
                        </span>
                    </div>
                @empty
                    <div style="text-align: center; padding: 24px 10px; color: #64748b; font-size: 12px;">
                        <i class="fa-solid fa-users" style="font-size: 20px; display: block; margin-bottom: 6px; color: #94a3b8;"></i>
                        Belum ada data pelanggan bertransaksi.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Stok Kritis (Batas Angka 6) -->
        <div class="owner-panel">
            <div class="owner-panel-head">
                <h4 class="owner-panel-title">
                    <i class="fa-solid fa-triangle-exclamation" style="color: #dc2626;"></i> Stok Kritis (&le; {{ $criticalLimit }})
                </h4>
                <span style="font-size: 10px; font-weight: 700; color: #dc2626; background: #fee2e2; padding: 3px 9px; border-radius: 999px;">
                    {{ $criticalStocks->count() }} Item Kritis
                </span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 8px;">
                @forelse($criticalStocks as $item)
                    @php
                        $stokVal = (int) (data_get($item, 'stock') ?? 0);
                        $isEmpty = $stokVal <= 0;
                    @endphp
                    <div class="critical-stock-item {{ $isEmpty ? 'is-empty' : '' }}">
                        <div style="min-width: 0;">
                            <div style="font-weight: 700; color: #1e293b; overflow-wrap: anywhere;">
                                {{ data_get($item, 'name') ?? 'Produk' }}
                            </div>
                            <div style="font-size: 10px; color: #64748b;">
                                Batas kritis: {{ $criticalLimit }} unit
                            </div>
                        </div>
                        <span class="{{ $isEmpty ? 'badge-stock-habis' : 'badge-stock-kritis' }}">
                            {{ $isEmpty ? 'Habis (0)' : 'Sisa ' . $stokVal }}
                        </span>
                    </div>
                @empty
                    <div style="text-align: center; padding: 24px 10px; color: #64748b; font-size: 12px;">
                        <i class="fa-solid fa-shield-check" style="color: #16a34a; font-size: 20px; display: block; margin-bottom: 6px;"></i>
                        Tidak ada produk dengan stok &le; {{ $criticalLimit }}.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Aktivitas Terakhir (Hanya 5 Item) -->
        <div class="owner-panel">
            <div class="owner-panel-head">
                <h4 class="owner-panel-title">
                    <i class="fa-solid fa-clock-rotate-left" style="color: #0284c7;"></i> Aktivitas Terbaru
                </h4>
                <span style="font-size: 10px; font-weight: 700; color: #475569; background: #f1f5f9; padding: 3px 9px; border-radius: 999px;">
                    5 Terakhir
                </span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 10px;">
                @forelse($fiveActivities as $act)
                    @if((data_get($act, 'activity_type') ?? '') === 'order')
                        @php
                            $cashierName = data_get($act, 'cashier.name') ?? 'Kasir';
                            $customerName = data_get($act, 'user.name') ?? 'Umum';
                            $paymentMethod = data_get($act, 'payment_method') ?? 'cash';
                            $statusVal = data_get($act, 'status') ?? '';
                            $paidAmount = (float) data_get($act, 'paid_amount', 0);
                            $changeAmount = (float) data_get($act, 'change_amount', 0);
                            $totalAmount = (float) data_get($act, 'total_amount', 0);
                        @endphp
                        <div class="owner-activity-row">
                            <div style="min-width: 0;">
                                <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                                    <span style="font-weight: 700; color: #1e293b;">
                                        <i class="fa-solid fa-receipt" style="color: #0284c7; margin-right: 3px;"></i> #{{ data_get($act, 'id') }}
                                    </span>
                                    <span style="color: #64748b;">&bull; {{ $customerName }}</span>
                                    <span class="badge-cashier-inline">
                                        <i class="fa-solid fa-user-tie"></i> Kasir: {{ $cashierName }}
                                    </span>
                                </div>
                                @if($paymentMethod === 'cash')
                                    <div style="font-size: 10px; color: #475569; margin-top: 3px;">
                                        <span>Bayar: <strong>Rp {{ number_format($paidAmount, 0, ',', '.') }}</strong></span>
                                        @if($changeAmount > 0)
                                            <span style="margin-left: 6px; color: #15803d;">(Kembali: Rp {{ number_format($changeAmount, 0, ',', '.') }})</span>
                                        @endif
                                    </div>
                                @elseif($paymentMethod === 'debt' && $paidAmount > 0)
                                    <div style="font-size: 10px; color: #0284c7; margin-top: 3px;">
                                        <span>DP/Awal: <strong>Rp {{ number_format($paidAmount, 0, ',', '.') }}</strong></span>
                                    </div>
                                @endif
                            </div>
                            <div style="display: flex; gap: 8px; align-items: center; flex-shrink: 0;">
                                @if($statusVal === 'cancelled')
                                    <span class="badge-order-void">VOID</span>
                                @elseif($paymentMethod === 'debt')
                                    <span class="badge-order-debt">DEBT</span>
                                @elseif($paymentMethod === 'qris')
                                    <span class="badge-order-qris">QRIS</span>
                                @else
                                    <span class="badge-order-paid">CASH</span>
                                @endif
                                <span style="font-weight: 800; color: #1e293b;">
                                    Rp {{ number_format($totalAmount, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    @else
                        <div class="owner-activity-row owner-activity-row-cicilan">
                            <div style="min-width: 0;">
                                <span style="font-weight: 700; color: #15803d;">
                                    <i class="fa-solid fa-hand-holding-dollar" style="margin-right: 4px;"></i> Cicilan Utang
                                </span>
                                <span style="color: #475569; margin-left: 4px;">&bull; {{ data_get($act, 'debt.customer.name') ?? 'Pelanggan' }}</span>
                            </div>
                            <div style="display: flex; gap: 8px; align-items: center; flex-shrink: 0;">
                                <span style="font-size: 10px; padding: 3px 8px; border-radius: 6px; font-weight: 700; background: #e0f2fe; color: #0369a1;">
                                    CICILAN
                                </span>
                                <span style="font-weight: 800; color: #15803d;">
                                    + Rp {{ number_format((float) data_get($act, 'amount_paid', 0), 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    @endif
                @empty
                    <p style="font-size: 12px; color: #64748b; text-align: center; padding: 20px; margin: 0;">
                        Belum ada aktivitas tercatat.
                    </p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let isMobileOwnKpiOpen = false;

    function isMobileOwnViewport() {
        return window.innerWidth <= 768;
    }

    function applyOwnKpiViewportState() {
        const wrapper = document.getElementById('ownKpiWrapper');
        const btn = document.getElementById('toggleOwnKpiBtn');
        const label = document.getElementById('toggleOwnKpiLabel');
        const icon = document.getElementById('toggleOwnKpiIcon');
        const collapsedBar = document.getElementById('ownKpiCollapsedBar');

        if (!isMobileOwnViewport()) {
            wrapper?.classList.remove('is-open');
            collapsedBar?.classList.add('is-hidden');
            btn?.classList.remove('is-active');
            btn?.setAttribute('aria-expanded', 'true');
            if (label) label.innerText = 'Hide KPI';
            if (icon) icon.className = 'fa-solid fa-eye-slash';
            return;
        }

        wrapper?.classList.toggle('is-open', isMobileOwnKpiOpen);
        collapsedBar?.classList.toggle('is-hidden', isMobileOwnKpiOpen);
        btn?.classList.toggle('is-active', isMobileOwnKpiOpen);
        btn?.setAttribute('aria-expanded', isMobileOwnKpiOpen ? 'true' : 'false');
        if (label) label.innerText = isMobileOwnKpiOpen ? 'Hide KPI' : 'Tampilkan KPI';
        if (icon) icon.className = isMobileOwnKpiOpen ? 'fa-solid fa-eye-slash' : 'fa-solid fa-chart-pie';
    }

    function toggleOwnKpiPanel() {
        if (!isMobileOwnViewport()) return;
        isMobileOwnKpiOpen = !isMobileOwnKpiOpen;
        applyOwnKpiViewportState();
    }

    function toggleOwnMobileDropdown(e) {
        if (e) e.stopPropagation();
        const menu = document.getElementById('ownMobileDdMenu');
        const trigger = document.getElementById('ownMobileDdTrigger');
        const chevron = document.getElementById('ownMobileDdChevron');
        if (!menu) return;

        const willOpen = !menu.classList.contains('is-open');
        menu.classList.toggle('is-open', willOpen);
        trigger?.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        if (chevron) {
            chevron.className = willOpen ? 'fa-solid fa-chevron-up' : 'fa-solid fa-chevron-down';
        }
    }

    function closeOwnMobileDropdown() {
        const menu = document.getElementById('ownMobileDdMenu');
        const trigger = document.getElementById('ownMobileDdTrigger');
        const chevron = document.getElementById('ownMobileDdChevron');
        menu?.classList.remove('is-open');
        trigger?.setAttribute('aria-expanded', 'false');
        if (chevron) chevron.className = 'fa-solid fa-chevron-down';
    }

    function selectOwnMobilePeriod(btn) {
        if (!btn) return;
        const periodKey = btn.getAttribute('data-period') || 'monthly';
        const labelText = btn.getAttribute('data-label') || 'Periode: Bulanan';
        const ddLabel = document.getElementById('ownMobileDdLabel');
        if (ddLabel) ddLabel.innerHTML = labelText;

        document.querySelectorAll('#ownMobileDdMenu .own-mobile-dd-item[data-period]').forEach(item => {
            item.classList.toggle('is-selected', item === btn);
        });

        closeOwnMobileDropdown();
        if (typeof window.switchProductChartPeriod === 'function') {
            window.switchProductChartPeriod(periodKey);
        }
    }

    function selectOwnMobileScroll(btn) {
        const selector = btn?.getAttribute('data-scroll');
        closeOwnMobileDropdown();
        if (selector) {
            document.querySelector(selector)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    document.addEventListener('click', function (e) {
        const ddWrap = document.getElementById('ownMobileDropdownWrap');
        if (ddWrap && !ddWrap.contains(e.target)) {
            closeOwnMobileDropdown();
        }
    });

    window.addEventListener('resize', function () {
        applyOwnKpiViewportState();
    });

    document.addEventListener('DOMContentLoaded', function () {
        applyOwnKpiViewportState();

        const dashEl = document.querySelector('.owner-dash-container');
        const parseAttr = (attr) => {
            if (!dashEl) return [];
            try { return JSON.parse(dashEl.getAttribute(attr) || '[]'); }
            catch (e) { return []; }
        };
        const chartDatasetsByPeriod = {
            monthly: {
                topLabels: parseAttr('data-mon-top-labels'),
                topValues: parseAttr('data-mon-top-values'),
                lowLabels: parseAttr('data-mon-low-labels'),
                lowValues: parseAttr('data-mon-low-values'),
                hintText: '— Periode {{ $currentMonthLabel }}',
                topBadge: 'Terlaris • Bulanan',
                lowBadge: 'Perlu Evaluasi • Bulanan'
            },
            all_time: {
                topLabels: parseAttr('data-all-top-labels'),
                topValues: parseAttr('data-all-top-values'),
                lowLabels: parseAttr('data-all-low-labels'),
                lowValues: parseAttr('data-all-low-values'),
                hintText: '— Sepanjang Masa',
                topBadge: 'Terlaris • Sepanjang Masa',
                lowBadge: 'Perlu Evaluasi • Sepanjang Masa'
            }
        };
        const buildChartOptions = () => ({
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1c2a3a',
                    titleColor: '#ffffff',
                    bodyColor: '#f8fafc',
                    padding: 10,
                    cornerRadius: 8,
                    callbacks: {
                        label: (ctx) => ` Terjual: ${ctx.parsed.x} unit`
                    }
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0,
                        color: '#64748b',
                        font: { size: 11 }
                    },
                    grid: { color: '#f1f5f9' }
                },
                y: {
                    ticks: {
                        color: '#1e293b',
                        font: { size: 11, weight: '600' }
                    },
                    grid: { display: false }
                }
            }
        });
        const topCanvas = document.getElementById('topProductsChart');
        const lowCanvas = document.getElementById('lowProductsChart');
        const topEmptyEl = document.getElementById('topProductsEmpty');
        const lowEmptyEl = document.getElementById('lowProductsEmpty');
        let topChart = null;
        let lowChart = null;
        if (topCanvas) {
            topChart = new Chart(topCanvas, {
                type: 'bar',
                data: {
                    labels: [],
                    datasets: [{
                        label: 'Unit Terjual',
                        data: [],
                        backgroundColor: '#16a34a',
                        hoverBackgroundColor: '#15803d',
                        borderRadius: 7,
                        barThickness: 20
                    }]
                },
                options: buildChartOptions()
            });
        }
        if (lowCanvas) {
            lowChart = new Chart(lowCanvas, {
                type: 'bar',
                data: {
                    labels: [],
                    datasets: [{
                        label: 'Unit Terjual',
                        data: [],
                        backgroundColor: '#d97706',
                        hoverBackgroundColor: '#b45309',
                        borderRadius: 7,
                        barThickness: 20
                    }]
                },
                options: buildChartOptions()
            });
        }
        function renderChartsForPeriod(periodKey) {
            const cfg = chartDatasetsByPeriod[periodKey] || chartDatasetsByPeriod.monthly;
            const hintEl = document.getElementById('chartPeriodHint');
            const topBadgeEl = document.getElementById('topChartBadge');
            const lowBadgeEl = document.getElementById('lowChartBadge');
            if (hintEl) hintEl.textContent = cfg.hintText;
            if (topBadgeEl) topBadgeEl.textContent = cfg.topBadge;
            if (lowBadgeEl) lowBadgeEl.textContent = cfg.lowBadge;
            const hasTopData = Array.isArray(cfg.topLabels) && cfg.topLabels.length > 0;
            if (topCanvas) topCanvas.style.display = hasTopData ? 'block' : 'none';
            if (topEmptyEl) topEmptyEl.style.display = hasTopData ? 'none' : 'flex';
            if (topChart) {
                topChart.data.labels = cfg.topLabels;
                topChart.data.datasets[0].data = cfg.topValues;
                topChart.update();
            }
            const hasLowData = Array.isArray(cfg.lowLabels) && cfg.lowLabels.length > 0;
            if (lowCanvas) lowCanvas.style.display = hasLowData ? 'block' : 'none';
            if (lowEmptyEl) lowEmptyEl.style.display = hasLowData ? 'none' : 'flex';
            if (lowChart) {
                lowChart.data.labels = cfg.lowLabels;
                lowChart.data.datasets[0].data = cfg.lowValues;
                lowChart.update();
            }
        }
        window.switchProductChartPeriod = function (periodKey) {
            const btnMonthly = document.getElementById('btnPeriodMonthly');
            const btnAllTime = document.getElementById('btnPeriodAllTime');
            if (btnMonthly) btnMonthly.classList.toggle('is-active', periodKey === 'monthly');
            if (btnAllTime) btnAllTime.classList.toggle('is-active', periodKey === 'all_time');
            renderChartsForPeriod(periodKey);
        };
        renderChartsForPeriod('monthly');
    });
</script>
@endsection