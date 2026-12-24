@extends('layouts.app')
@section('title', 'Madusis')

@section('styles')
<style>
    :root {
        --mds-navy: #1c2a3a;
        --mds-navy-soft: #26394e;
        --mds-blue: #0284c7;
        --mds-blue-dark: #0369a1;
        --mds-blue-soft: #e0f2fe;
        --mds-bg: #f1f5f9;
        --mds-surface: #ffffff;
        --mds-surface-2: #f8fafc;
        --mds-border: #e2e8f0;
        --mds-text: #0f172a;
        --mds-muted: #64748b;
        --mds-card-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
        --mds-panel-shadow: 0 10px 28px rgba(15, 23, 42, 0.05);
    }

    html[data-theme="dark"],
    html.dark,
    body.dark,
    body.dark-mode,
    [data-bs-theme="dark"] {
        --mds-navy: #e6f0f8;
        --mds-navy-soft: #26394e;
        --mds-blue: #38bdf8;
        --mds-blue-dark: #7dd3fc;
        --mds-blue-soft: rgba(56, 189, 248, 0.16);
        --mds-bg: #101924;
        --mds-surface: #172433;
        --mds-surface-2: #1e2f42;
        --mds-border: rgba(125, 211, 252, 0.16);
        --mds-text: #e6f0f8;
        --mds-muted: #9ab0c6;
        --mds-card-shadow: 0 8px 22px rgba(7, 13, 21, 0.35);
        --mds-panel-shadow: 0 12px 30px rgba(7, 13, 21, 0.42);
    }

    @keyframes mdsFadeUp {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .num { font-variant-numeric: tabular-nums; }

    .owner-dash-container {
        flex: 1;
        min-height: 0;
        height: 100%;
        width: 100%;
        padding: 18px 24px 22px;
        overflow-y: auto;
        overflow-x: hidden;
        background: transparent;
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
        gap: 14px;
        font-family: 'Poppins', sans-serif;
        color: var(--mds-text);
        -webkit-overflow-scrolling: touch;
        scrollbar-width: thin;
        scrollbar-color: rgba(148, 163, 184, 0.55) transparent;
    }
    html[data-theme="dark"] .owner-dash-container,
    html.dark .owner-dash-container,
    body.dark .owner-dash-container,
    body.dark-mode .owner-dash-container {
        scrollbar-color: rgba(148, 163, 184, 0.36) transparent;
    }
    .owner-dash-container::-webkit-scrollbar { width: 7px; height: 7px; }
    .owner-dash-container::-webkit-scrollbar-track { background: transparent; }
    .owner-dash-container::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.55); border-radius: 999px; }
    .owner-dash-container::-webkit-scrollbar-thumb:hover { background: rgba(100, 116, 139, 0.75); }
    html[data-theme="dark"] .owner-dash-container::-webkit-scrollbar-thumb,
    html.dark .owner-dash-container::-webkit-scrollbar-thumb,
    body.dark .owner-dash-container::-webkit-scrollbar-thumb,
    body.dark-mode .owner-dash-container::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.36); }

    /* Header */
    .owner-dash-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        flex-shrink: 0;
        animation: mdsFadeUp 0.36s cubic-bezier(0.22, 1, 0.36, 1) both;
    }
    .owner-header-left { display: flex; align-items: center; gap: 12px; min-width: 0; }
    .owner-header-icon {
        width: 44px;
        height: 44px;
        border-radius: 13px;
        background: linear-gradient(135deg, #1c2a3a 0%, var(--mds-blue) 100%);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        box-shadow: 0 8px 20px rgba(2, 132, 199, 0.25);
        flex-shrink: 0;
    }
    .owner-title {
        font-size: 20px;
        font-weight: 800;
        color: var(--mds-navy);
        margin: 0;
        letter-spacing: -0.02em;
        line-height: 1.2;
    }
    .owner-subtitle {
        font-size: 11.5px;
        color: var(--mds-muted);
        margin: 3px 0 0;
    }
    .owner-quick-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }

    .own-kpi-toggle-btn,
    .own-kpi-collapsed-bar { display: none; }

    .owner-btn-dark {
        background: linear-gradient(135deg, #1c2a3a 0%, var(--mds-blue) 100%);
        color: #ffffff;
        text-decoration: none;
        padding: 10px 16px;
        border-radius: 11px;
        font-size: 11.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        white-space: nowrap;
        box-shadow: 0 8px 18px rgba(2, 132, 199, 0.24);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .owner-btn-dark:hover { transform: translateY(-1.5px); box-shadow: 0 12px 24px rgba(2, 132, 199, 0.32); }

    .owner-btn-light {
        background: var(--mds-surface);
        color: var(--mds-navy);
        border: 1px solid var(--mds-border);
        text-decoration: none;
        padding: 10px 16px;
        border-radius: 11px;
        font-size: 11.5px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        white-space: nowrap;
        transition: all 0.16s ease;
    }
    .owner-btn-light:hover { border-color: rgba(148, 163, 184, 0.6); background: var(--mds-surface-2); }

    /* KPI Strip selaras desain Madusis */
    .own-kpi-wrapper { display: block; flex-shrink: 0; }
    .kpi-showcase-grid { display: grid; grid-template-columns: 1.25fr 1fr 1fr; gap: 14px; }
    @media (max-width: 1024px) {
        .kpi-showcase-grid { grid-template-columns: minmax(0, 1fr); gap: 8px; }
    }

    .kpi-gradient-card {
        position: relative;
        overflow: hidden;
        background: var(--mds-surface);
        border: 1px solid var(--mds-border);
        border-radius: 16px;
        padding: 15px 18px;
        box-shadow: var(--mds-card-shadow);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 104px;
        animation: mdsFadeUp 0.42s cubic-bezier(0.22, 1, 0.36, 1) both;
        transition: transform 0.22s ease, box-shadow 0.22s ease;
    }
    .kpi-gradient-card:hover { transform: translateY(-2px); box-shadow: 0 14px 26px rgba(15, 23, 42, 0.08); }

    .kpi-gradient-card.is-hero {
        background: linear-gradient(135deg, #1c2a3a 0%, #0f4c75 58%, #0284c7 100%);
        border: none;
        color: #ffffff;
        box-shadow: 0 14px 28px rgba(2, 132, 199, 0.24);
    }
    .kpi-grad-emerald { border-top: 3px solid #10b981; }
    .kpi-grad-amber   { border-top: 3px solid #f59e0b; }

    .kpi-card-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 9px;
        position: relative;
        z-index: 2;
    }
    .kpi-card-label { font-size: 12px; font-weight: 600; color: var(--mds-muted); }
    .kpi-gradient-card.is-hero .kpi-card-label { color: rgba(255, 255, 255, 0.88); }

    .kpi-mini-icon {
        width: 28px; height: 28px; border-radius: 9px;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 12px; flex-shrink: 0;
    }
    .kpi-gradient-card.is-hero .kpi-mini-icon { background: rgba(255, 255, 255, 0.18); color: #ffffff; }
    .icon-emerald { background: rgba(16, 185, 129, 0.16); color: #10b981; }
    .icon-amber   { background: rgba(245, 158, 11, 0.16); color: #d97706; }

    .kpi-card-value {
        font-size: 22px; font-weight: 800; line-height: 1.2;
        margin: 8px 0 4px; position: relative; z-index: 2;
        color: var(--mds-navy); letter-spacing: -0.02em; word-break: break-word;
    }
    .kpi-gradient-card.is-hero .kpi-card-value { color: #ffffff; }
    .kpi-card-sub { font-size: 11px; color: var(--mds-muted); position: relative; z-index: 2; }
    .kpi-gradient-card.is-hero .kpi-card-sub { color: rgba(255, 255, 255, 0.84); }

    /* Toolbar Periode */
    .owner-chart-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        background: var(--mds-surface);
        padding: 12px 16px;
        border-radius: 14px;
        border: 1px solid var(--mds-border);
        box-shadow: var(--mds-card-shadow);
        flex-shrink: 0;
        animation: mdsFadeUp 0.45s cubic-bezier(0.22, 1, 0.36, 1) 0.08s both;
    }
    .owner-desktop-periods { display: flex; align-items: center; gap: 8px; }
    .chart-period-group {
        display: inline-flex;
        background: var(--mds-surface-2);
        border: 1px solid var(--mds-border);
        padding: 3px;
        border-radius: 10px;
        gap: 3px;
    }
    .chart-period-btn {
        border: none;
        background: transparent;
        color: var(--mds-muted);
        font-size: 11px;
        font-weight: 700;
        padding: 6px 13px;
        border-radius: 8px;
        cursor: pointer;
        font-family: inherit;
        transition: all 0.16s ease;
        white-space: nowrap;
    }
    .chart-period-btn.is-active {
        background: linear-gradient(135deg, #1c2a3a 0%, var(--mds-blue) 100%);
        color: #ffffff;
        box-shadow: 0 4px 10px rgba(2, 132, 199, 0.22);
    }
    .own-mobile-dropdown-wrap { display: none; }

    /* Charts & Bottom Grids */
    .owner-charts-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        flex-shrink: 0;
        animation: mdsFadeUp 0.48s cubic-bezier(0.22, 1, 0.36, 1) 0.12s both;
    }
    .owner-bottom-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
        align-items: start;
        flex-shrink: 0;
        animation: mdsFadeUp 0.52s cubic-bezier(0.22, 1, 0.36, 1) 0.16s both;
    }
    @media (max-width: 1200px) { .owner-bottom-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 1024px) { .owner-charts-grid, .owner-bottom-grid { grid-template-columns: minmax(0, 1fr); } }

    .owner-panel {
        background: var(--mds-surface);
        padding: 16px 18px;
        border-radius: 16px;
        border: 1px solid var(--mds-border);
        box-shadow: var(--mds-panel-shadow);
        min-width: 0;
        box-sizing: border-box;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .owner-panel:hover { transform: translateY(-1.5px); box-shadow: 0 14px 28px rgba(15, 23, 42, 0.08); }
    .owner-panel-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-bottom: 12px;
        padding-bottom: 10px;
        border-bottom: 1px solid var(--mds-border);
        flex-wrap: wrap;
    }
    .owner-panel-title {
        font-size: 13.5px;
        font-weight: 800;
        color: var(--mds-navy);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 7px;
    }
    .owner-chart-canvas-wrap { position: relative; height: 235px; width: 100%; }
    .chart-empty-placeholder {
        height: 100%;
        display: none;
        align-items: center;
        justify-content: center;
        color: var(--mds-muted);
        font-size: 12px;
        text-align: center;
        padding: 12px;
    }

    /* Items */
    .top-customer-item,
    .critical-stock-item,
    .owner-activity-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        background: var(--mds-surface-2);
        border: 1px solid var(--mds-border);
        border-radius: 11px;
        font-size: 12px;
        min-width: 0;
        transition: transform 0.16s ease, border-color 0.16s ease;
    }
    .top-customer-item:hover,
    .critical-stock-item:hover,
    .owner-activity-row:hover {
        transform: translateX(2px);
        border-color: rgba(56, 189, 248, 0.45);
    }

    .top-customer-rank {
        width: 24px; height: 24px; border-radius: 999px;
        background: var(--mds-blue-soft); color: var(--mds-blue-dark);
        font-size: 11px; font-weight: 800;
        display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .top-customer-rank.is-top1 { background: rgba(245, 158, 11, 0.2); color: #b45309; }
    .badge-customer-freq {
        font-size: 10px; font-weight: 700; padding: 3px 8px; border-radius: 999px;
        background: rgba(16, 185, 129, 0.16); color: #15803d; white-space: nowrap; flex-shrink: 0;
    }

    .critical-stock-item.is-empty { border-left: 3px solid #ef4444; }
    .badge-stock-habis {
        font-size: 10px; font-weight: 700; padding: 3px 9px; border-radius: 999px;
        background: rgba(239, 68, 68, 0.16); color: #dc2626; white-space: nowrap; flex-shrink: 0;
    }
    .badge-stock-kritis {
        font-size: 10px; font-weight: 700; padding: 3px 9px; border-radius: 999px;
        background: rgba(245, 158, 11, 0.16); color: #b45309; white-space: nowrap; flex-shrink: 0;
    }

    .badge-order-debt { font-size: 10px; padding: 3px 8px; border-radius: 6px; font-weight: 700; background: rgba(239, 68, 68, 0.16); color: #dc2626; white-space: nowrap; }
    .badge-order-paid { font-size: 10px; padding: 3px 8px; border-radius: 6px; font-weight: 700; background: rgba(16, 185, 129, 0.16); color: #15803d; white-space: nowrap; }
    .badge-order-qris { font-size: 10px; padding: 3px 8px; border-radius: 6px; font-weight: 700; background: var(--mds-blue-soft); color: var(--mds-blue-dark); white-space: nowrap; }
    .badge-order-void { font-size: 10px; padding: 3px 8px; border-radius: 6px; font-weight: 700; background: rgba(239, 68, 68, 0.12); color: #dc2626; border: 1px solid rgba(239, 68, 68, 0.28); white-space: nowrap; }
    .badge-cashier-inline {
        font-size: 10px; font-weight: 700; color: var(--mds-muted);
        background: var(--mds-surface); border: 1px solid var(--mds-border);
        padding: 2px 7px; border-radius: 999px; display: inline-flex; align-items: center; gap: 4px;
    }
    .owner-activity-row-cicilan { border-left: 3px solid #10b981; }

    html[data-theme="dark"] .badge-customer-freq, html.dark .badge-customer-freq, body.dark .badge-customer-freq, body.dark-mode .badge-customer-freq,
    html[data-theme="dark"] .badge-order-paid, html.dark .badge-order-paid, body.dark .badge-order-paid, body.dark-mode .badge-order-paid { color: #6ee7b7; }
    html[data-theme="dark"] .badge-stock-kritis, html.dark .badge-stock-kritis, body.dark .badge-stock-kritis, body.dark-mode .badge-stock-kritis,
    html[data-theme="dark"] .top-customer-rank.is-top1, html.dark .top-customer-rank.is-top1, body.dark .top-customer-rank.is-top1, body.dark-mode .top-customer-rank.is-top1 { color: #fcd34d; }
    html[data-theme="dark"] .badge-stock-habis, html.dark .badge-stock-habis, body.dark .badge-stock-habis, body.dark-mode .badge-stock-habis,
    html[data-theme="dark"] .badge-order-debt, html.dark .badge-order-debt, body.dark .badge-order-debt, body.dark-mode .badge-order-debt,
    html[data-theme="dark"] .badge-order-void, html.dark .badge-order-void, body.dark .badge-order-void, body.dark-mode .badge-order-void { color: #fca5a5; }

    @media (max-width: 768px) {
        .owner-dash-container { padding: 10px 10px 16px; gap: 8px; }
        .own-kpi-toggle-btn {
            background: var(--mds-surface); color: var(--mds-navy); border: 1px solid var(--mds-border);
            padding: 8px 12px; border-radius: 10px; font-size: 11px; font-weight: 700; cursor: pointer;
            display: inline-flex; align-items: center; justify-content: center; gap: 6px; white-space: nowrap;
        }
        .own-kpi-toggle-btn.is-active { background: #1c2a3a; color: #ffffff; border-color: #1c2a3a; }
        .own-kpi-collapsed-bar {
            display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 6px;
            background: var(--mds-surface); border: 1px dashed var(--mds-border);
            border-radius: 12px; padding: 8px 10px; flex-shrink: 0;
        }
        .own-kpi-collapsed-bar.is-hidden { display: none; }
        .own-quick-stats { display: flex; align-items: center; flex-wrap: wrap; gap: 5px; }
        .own-quick-chip {
            font-size: 10px; font-weight: 600; color: var(--mds-muted);
            background: var(--mds-surface-2); border: 1px solid var(--mds-border);
            padding: 3px 8px; border-radius: 999px; display: inline-flex; align-items: center; gap: 4px;
        }
        .own-quick-chip strong { color: var(--mds-navy); font-weight: 700; }
        .own-kpi-wrapper {
            display: grid; grid-template-rows: 0fr; opacity: 0; margin-top: -8px; pointer-events: none;
            transition: grid-template-rows 0.28s ease, opacity 0.22s ease, margin-top 0.28s ease;
        }
        .own-kpi-wrapper.is-open { grid-template-rows: 1fr; opacity: 1; margin-top: 0; pointer-events: auto; }
        .own-kpi-inner { overflow: hidden; }
        .owner-panel { padding: 12px 14px; border-radius: 14px; }
        .owner-chart-canvas-wrap { height: 205px; }
    }

    @media (max-width: 640px) {
        .owner-header-left, .owner-quick-actions { width: 100%; }
        .own-kpi-toggle-btn, .owner-quick-actions .owner-btn-light, .owner-quick-actions .owner-btn-dark { flex: 1 1 130px; }
        .owner-desktop-periods { display: none; }
        .own-mobile-dropdown-wrap { position: relative; display: block; width: 100%; min-width: 0; }
        .own-mobile-dd-trigger {
            width: 100%; padding: 8px 12px; border-radius: 10px;
            border: 1px solid var(--mds-border); background: var(--mds-surface-2);
            color: var(--mds-navy); font-size: 11.5px; font-weight: 700;
            display: flex; align-items: center; justify-content: space-between; gap: 8px; cursor: pointer;
        }
        .own-mobile-dd-menu {
            display: none; position: absolute; top: calc(100% + 4px); left: 0; right: 0; z-index: 90;
            background: var(--mds-surface); border: 1px solid var(--mds-border); border-radius: 12px;
            box-shadow: 0 14px 28px rgba(15, 23, 42, 0.22); max-height: 200px; overflow-y: auto; padding: 4px 0;
        }
        .own-mobile-dd-menu.is-open { display: block; }
        .own-mobile-dd-group {
            padding: 5px 12px 3px; font-size: 9.5px; font-weight: 700; text-transform: uppercase;
            color: var(--mds-muted); background: var(--mds-surface-2); border-top: 1px solid var(--mds-border);
        }
        .own-mobile-dd-group:first-child { border-top: none; }
        .own-mobile-dd-item {
            width: 100%; border: none; background: transparent; text-align: left;
            padding: 8px 12px; font-size: 11.5px; color: var(--mds-text); cursor: pointer;
        }
        .own-mobile-dd-item:hover, .own-mobile-dd-item.is-selected {
            background: var(--mds-blue-soft); color: var(--mds-blue-dark); font-weight: 700;
        }
        .owner-activity-row { flex-direction: column; align-items: flex-start; gap: 6px; }
    }
</style>
@endsection

@section('content')
@php
    $criticalLimit = 6;
    $currentMonthLabel = now()->translatedFormat('F Y');
    $activitiesCollection = collect($recentActivities ?? []);
    $fiveActivities = $activitiesCollection->take(5);

    $salesMap = [];
    $productsMap = [];
    $customersMap = [];

    foreach ($activitiesCollection as $act) {
        if (!is_object($act) && !is_array($act)) continue;
        if ((data_get($act, 'activity_type') ?? '') === 'order' && (data_get($act, 'status') ?? '') !== 'cancelled') {
            $custName = trim((string) (data_get($act, 'customer.name') ?? data_get($act, 'user.name') ?? 'Pelanggan Umum'));
            if ($custName === '') $custName = 'Pelanggan Umum';
            $custKey = strtolower($custName);
            $orderTotal = (float) data_get($act, 'total_amount', 0);

            if (!isset($customersMap[$custKey])) {
                $customersMap[$custKey] = ['name' => $custName, 'order_count' => 0, 'total_spent' => 0.0];
            }
            $customersMap[$custKey]['order_count'] += 1;
            $customersMap[$custKey]['total_spent'] += $orderTotal;

            foreach (data_get($act, 'orderItems', []) as $item) {
                $prod = data_get($item, 'product');
                $prodKey = (string) (data_get($prod, 'id') ?? data_get($item, 'product_id') ?? data_get($prod, 'name') ?? 'unknown');
                $prodName = data_get($prod, 'name') ?? 'Produk Dihapus';
                $qty = (int) data_get($item, 'quantity', 0);

                if (!isset($salesMap[$prodKey])) $salesMap[$prodKey] = ['name' => $prodName, 'total_sold' => 0];
                $salesMap[$prodKey]['total_sold'] += $qty;

                if ($prod) $productsMap[$prodKey] = ['name' => $prodName, 'stock' => (int) data_get($prod, 'stock', 0)];
            }
        }
    }

    $topCustomersSource = collect($topCustomers ?? ($frequentCustomers ?? []));
    if ($topCustomersSource->isEmpty() && !empty($customersMap)) {
        $topCustomersSource = collect($customersMap)->sortByDesc('order_count')->sortByDesc('total_spent')->take(5)->values();
    }
    $topCustomersList = $topCustomersSource->map(fn($c) => [
        'name' => (string) (data_get($c, 'name') ?? data_get($c, 'customer_name') ?? 'Pelanggan Umum'),
        'order_count' => (int) (data_get($c, 'order_count') ?? data_get($c, 'orders_count') ?? data_get($c, 'total_orders') ?? data_get($c, 'frequency') ?? 0),
        'total_spent' => (float) (data_get($c, 'total_spent') ?? data_get($c, 'total_amount') ?? data_get($c, 'spent') ?? 0),
    ])->take(5)->values();

    $allTimeTopSource = collect($topProducts ?? ($bestSellingProducts ?? []));
    $allTimeLowSource = collect($lowSellingProducts ?? ($leastSellingProducts ?? []));
    if ($allTimeTopSource->isEmpty() && !empty($salesMap)) $allTimeTopSource = collect($salesMap)->sortByDesc('total_sold')->take(5)->values();
    if ($allTimeLowSource->isEmpty() && !empty($salesMap)) $allTimeLowSource = collect($salesMap)->sortBy('total_sold')->take(5)->values();

    $monthlyTopSource = collect($monthlyTopProducts ?? []);
    $monthlyLowSource = collect($monthlyLowSellingProducts ?? []);
    if ($monthlyTopSource->isEmpty()) $monthlyTopSource = $allTimeTopSource;
    if ($monthlyLowSource->isEmpty()) $monthlyLowSource = $allTimeLowSource;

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

    $lowStockSource = collect($lowStockProducts ?? ($criticalStockProducts ?? []));
    if ($lowStockSource->isEmpty() && !empty($productsMap)) {
        $lowStockSource = collect($productsMap)->filter(fn($p) => (int) ($p['stock'] ?? 0) <= $criticalLimit)->sortBy('stock')->values();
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

    <div class="owner-dash-header">
        <div class="owner-header-left">
            <div class="owner-header-icon"><i class="fa-solid fa-chart-line"></i></div>
            <div>
                <h2 class="owner-title">Executive Summary</h2>
                <p class="owner-subtitle">
                    Pantauan performa keuangan bulanan, performa produk bulanan &amp; sepanjang masa, pelanggan loyal, &amp; stok kritis (&le; {{ $criticalLimit }})
                </p>
            </div>
        </div>
        <div class="owner-quick-actions">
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

    <div class="own-kpi-collapsed-bar" id="ownKpiCollapsedBar">
        <div class="own-quick-stats">
            <span class="own-quick-chip">
                <i class="fa-solid fa-calendar-check" style="color: var(--mds-blue);"></i>
                Bulanan: <strong class="num">Rp {{ number_format($monthlyOmzet ?? 0, 0, ',', '.') }}</strong>
            </span>
            <span class="own-quick-chip">
                <i class="fa-solid fa-circle-check" style="color: #10b981;"></i>
                Lunas: <strong class="num">Rp {{ number_format($totalOmzet ?? 0, 0, ',', '.') }}</strong>
            </span>
            <span class="own-quick-chip">
                <i class="fa-solid fa-book-bookmark" style="color: #f59e0b;"></i>
                Bon: <strong class="num">Rp {{ number_format($totalDebt ?? 0, 0, ',', '.') }}</strong>
            </span>
        </div>
        <span style="font-size: 10px; color: var(--mds-muted);">
            KPI disembunyikan &bull; Klik <strong>Tampilkan KPI</strong>
        </span>
    </div>

    <div class="own-kpi-wrapper" id="ownKpiWrapper">
        <div class="own-kpi-inner">
            <div class="kpi-showcase-grid">
                <div class="kpi-gradient-card is-hero">
                    <div class="kpi-card-top">
                        <span class="kpi-card-label">Omzet Bulanan ({{ $currentMonthLabel }})</span>
                        <span class="kpi-mini-icon"><i class="fa-solid fa-calendar-check"></i></span>
                    </div>
                    <div class="kpi-card-value num">Rp {{ number_format($monthlyOmzet ?? 0, 0, ',', '.') }}</div>
                    <div class="kpi-card-sub">&#8599; Kas &amp; cicilan masuk bulan ini</div>
                </div>

                <div class="kpi-gradient-card kpi-grad-emerald">
                    <div class="kpi-card-top">
                        <span class="kpi-card-label">Total Omzet Lunas</span>
                        <span class="kpi-mini-icon icon-emerald"><i class="fa-solid fa-circle-check"></i></span>
                    </div>
                    <div class="kpi-card-value num">Rp {{ number_format($totalOmzet ?? 0, 0, ',', '.') }}</div>
                    <div class="kpi-card-sub">Akumulasi kas &amp; pelunasan sepanjang masa</div>
                </div>

                <div class="kpi-gradient-card kpi-grad-amber">
                    <div class="kpi-card-top">
                        <span class="kpi-card-label">Total Bon / Utang Aktif</span>
                        <span class="kpi-mini-icon icon-amber"><i class="fa-solid fa-book-bookmark"></i></span>
                    </div>
                    <div class="kpi-card-value num">Rp {{ number_format($totalDebt ?? 0, 0, ',', '.') }}</div>
                    <div class="kpi-card-sub">Sisa piutang pelanggan berjalan</div>
                </div>
            </div>
        </div>
    </div>

    <div class="owner-chart-toolbar">
        <div style="font-size: 13px; font-weight: 700; color: var(--mds-navy); display: flex; align-items: center; gap: 7px; flex-wrap: wrap;">
            <i class="fa-solid fa-chart-column" style="color: var(--mds-blue);"></i>
            <span>Analitik Penjualan Produk</span>
            <span id="chartPeriodHint" style="font-size: 11px; font-weight: 600; color: var(--mds-muted);">
                — Periode {{ $currentMonthLabel }}
            </span>
        </div>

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

        <div class="own-mobile-dropdown-wrap" id="ownMobileDropdownWrap">
            <button type="button" class="own-mobile-dd-trigger" id="ownMobileDdTrigger" onclick="toggleOwnMobileDropdown(event)" aria-expanded="false">
                <span id="ownMobileDdLabel">Periode: Bulanan ({{ $currentMonthLabel }})</span>
                <i class="fa-solid fa-chevron-down" id="ownMobileDdChevron" style="font-size: 10px; color: var(--mds-muted);"></i>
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

    <div class="owner-charts-grid">
        <div class="owner-panel">
            <div class="owner-panel-head">
                <h4 class="owner-panel-title">
                    <i class="fa-solid fa-fire" style="color: #10b981;"></i> Barang Paling Laris
                </h4>
                <span id="topChartBadge" style="font-size: 10px; font-weight: 700; color: #15803d; background: rgba(16, 185, 129, 0.16); padding: 3px 9px; border-radius: 999px;">
                    Terlaris &bull; Bulanan
                </span>
            </div>
            <div class="owner-chart-canvas-wrap">
                <canvas id="topProductsChart"></canvas>
                <div id="topProductsEmpty" class="chart-empty-placeholder">Belum ada data penjualan barang untuk periode ini.</div>
            </div>
        </div>

        <div class="owner-panel">
            <div class="owner-panel-head">
                <h4 class="owner-panel-title">
                    <i class="fa-solid fa-arrow-trend-down" style="color: #f59e0b;"></i> Barang Kurang / Tidak Laris
                </h4>
                <span id="lowChartBadge" style="font-size: 10px; font-weight: 700; color: #b45309; background: rgba(245, 158, 11, 0.16); padding: 3px 9px; border-radius: 999px;">
                    Perlu Evaluasi &bull; Bulanan
                </span>
            </div>
            <div class="owner-chart-canvas-wrap">
                <canvas id="lowProductsChart"></canvas>
                <div id="lowProductsEmpty" class="chart-empty-placeholder">Belum ada data penjualan barang untuk periode ini.</div>
            </div>
        </div>
    </div>

    <div class="owner-bottom-grid" id="ownBottomSection">
        <div class="owner-panel">
            <div class="owner-panel-head">
                <h4 class="owner-panel-title">
                    <i class="fa-solid fa-crown" style="color: #f59e0b;"></i> Pelanggan Sering Membeli
                </h4>
                <span style="font-size: 10px; font-weight: 700; color: var(--mds-blue-dark); background: var(--mds-blue-soft); padding: 3px 9px; border-radius: 999px;">
                    Top {{ $topCustomersList->count() }}
                </span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 8px;">
                @forelse($topCustomersList as $idx => $cust)
                    <div class="top-customer-item">
                        <div style="display: flex; align-items: center; gap: 10px; min-width: 0;">
                            <span class="top-customer-rank {{ $idx === 0 ? 'is-top1' : '' }}">{{ $idx + 1 }}</span>
                            <div style="min-width: 0;">
                                <div style="font-weight: 700; color: var(--mds-navy); overflow-wrap: anywhere;">{{ $cust['name'] }}</div>
                                <div class="num" style="font-size: 10px; color: var(--mds-muted);">
                                    Total belanja: Rp {{ number_format($cust['total_spent'], 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                        <span class="badge-customer-freq num">{{ $cust['order_count'] }}x Belanja</span>
                    </div>
                @empty
                    <div style="text-align: center; padding: 24px 10px; color: var(--mds-muted); font-size: 12px;">
                        <i class="fa-solid fa-users" style="font-size: 20px; display: block; margin-bottom: 6px; opacity: 0.65;"></i>
                        Belum ada data pelanggan bertransaksi.
                    </div>
                @endforelse
            </div>
        </div>

        <div class="owner-panel">
            <div class="owner-panel-head">
                <h4 class="owner-panel-title">
                    <i class="fa-solid fa-triangle-exclamation" style="color: #ef4444;"></i> Stok Kritis (&le; {{ $criticalLimit }})
                </h4>
                <span style="font-size: 10px; font-weight: 700; color: #dc2626; background: rgba(239, 68, 68, 0.16); padding: 3px 9px; border-radius: 999px;">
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
                            <div style="font-weight: 700; color: var(--mds-navy); overflow-wrap: anywhere;">{{ data_get($item, 'name') ?? 'Produk' }}</div>
                            <div class="num" style="font-size: 10px; color: var(--mds-muted);">Batas kritis: {{ $criticalLimit }} unit</div>
                        </div>
                        <span class="{{ $isEmpty ? 'badge-stock-habis' : 'badge-stock-kritis' }} num">
                            {{ $isEmpty ? 'Habis (0)' : 'Sisa ' . $stokVal }}
                        </span>
                    </div>
                @empty
                    <div style="text-align: center; padding: 24px 10px; color: var(--mds-muted); font-size: 12px;">
                        <i class="fa-solid fa-shield-check" style="color: #10b981; font-size: 20px; display: block; margin-bottom: 6px;"></i>
                        Tidak ada produk dengan stok &le; {{ $criticalLimit }}.
                    </div>
                @endforelse
            </div>
        </div>

        <div class="owner-panel">
            <div class="owner-panel-head">
                <h4 class="owner-panel-title">
                    <i class="fa-solid fa-clock-rotate-left" style="color: var(--mds-blue);"></i> Aktivitas Terbaru
                </h4>
                <span style="font-size: 10px; font-weight: 700; color: var(--mds-muted); background: var(--mds-surface-2); border: 1px solid var(--mds-border); padding: 3px 9px; border-radius: 999px;">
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
                                    <span class="num" style="font-weight: 700; color: var(--mds-navy);">
                                        <i class="fa-solid fa-receipt" style="color: var(--mds-blue); margin-right: 3px;"></i> #{{ data_get($act, 'id') }}
                                    </span>
                                    <span style="color: var(--mds-muted);">&bull; {{ $customerName }}</span>
                                    <span class="badge-cashier-inline"><i class="fa-solid fa-user-tie"></i> Kasir: {{ $cashierName }}</span>
                                </div>
                                @if($paymentMethod === 'cash')
                                    <div class="num" style="font-size: 10px; color: var(--mds-muted); margin-top: 3px;">
                                        <span>Bayar: <strong style="color: var(--mds-text);">Rp {{ number_format($paidAmount, 0, ',', '.') }}</strong></span>
                                        @if($changeAmount > 0)
                                            <span style="margin-left: 6px; color: #10b981;">(Kembali: Rp {{ number_format($changeAmount, 0, ',', '.') }})</span>
                                        @endif
                                    </div>
                                @elseif($paymentMethod === 'debt' && $paidAmount > 0)
                                    <div class="num" style="font-size: 10px; color: var(--mds-blue); margin-top: 3px;">
                                        <span>DP/Awal: <strong>Rp {{ number_format($paidAmount, 0, ',', '.') }}</strong></span>
                                    </div>
                                @endif
                            </div>
                            <div style="display: flex; gap: 8px; align-items: center; flex-shrink: 0;">
                                @if($statusVal === 'cancelled') <span class="badge-order-void">VOID</span>
                                @elseif($paymentMethod === 'debt') <span class="badge-order-debt">DEBT</span>
                                @elseif($paymentMethod === 'qris') <span class="badge-order-qris">QRIS</span>
                                @else <span class="badge-order-paid">CASH</span>
                                @endif
                                <span class="num" style="font-weight: 800; color: var(--mds-navy);">Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @else
                        <div class="owner-activity-row owner-activity-row-cicilan">
                            <div style="min-width: 0;">
                                <span style="font-weight: 700; color: #10b981;"><i class="fa-solid fa-hand-holding-dollar" style="margin-right: 4px;"></i> Cicilan Utang</span>
                                <span style="color: var(--mds-muted); margin-left: 4px;">&bull; {{ data_get($act, 'debt.customer.name') ?? 'Pelanggan' }}</span>
                            </div>
                            <div style="display: flex; gap: 8px; align-items: center; flex-shrink: 0;">
                                <span style="font-size: 10px; padding: 3px 8px; border-radius: 6px; font-weight: 700; background: var(--mds-blue-soft); color: var(--mds-blue-dark);">CICILAN</span>
                                <span class="num" style="font-weight: 800; color: #10b981;">+ Rp {{ number_format((float) data_get($act, 'amount_paid', 0), 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @endif
                @empty
                    <p style="font-size: 12px; color: var(--mds-muted); text-align: center; padding: 20px; margin: 0;">Belum ada aktivitas tercatat.</p>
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
    function isMobileOwnViewport() { return window.innerWidth <= 768; }
    function isDarkThemeActive() {
        return document.documentElement.getAttribute('data-theme') === 'dark' ||
               document.documentElement.classList.contains('dark') ||
               document.body.classList.contains('dark') ||
               document.body.classList.contains('dark-mode') ||
               document.documentElement.getAttribute('data-bs-theme') === 'dark';
    }

    function applyOwnKpiViewportState() {
        const wrapper = document.getElementById('ownKpiWrapper');
        const btn = document.getElementById('toggleOwnKpiBtn');
        const label = document.getElementById('toggleOwnKpiLabel');
        const icon = document.getElementById('toggleOwnKpiIcon');
        const collapsedBar = document.getElementById('ownKpiCollapsedBar');

        if (!isMobileOwnViewport()) {
            wrapper?.classList.remove('is-open'); collapsedBar?.classList.add('is-hidden');
            btn?.classList.remove('is-active'); btn?.setAttribute('aria-expanded', 'true');
            if (label) label.innerText = 'Hide KPI'; if (icon) icon.className = 'fa-solid fa-eye-slash';
            return;
        }
        wrapper?.classList.toggle('is-open', isMobileOwnKpiOpen);
        collapsedBar?.classList.toggle('is-hidden', isMobileOwnKpiOpen);
        btn?.classList.toggle('is-active', isMobileOwnKpiOpen);
        btn?.setAttribute('aria-expanded', isMobileOwnKpiOpen ? 'true' : 'false');
        if (label) label.innerText = isMobileOwnKpiOpen ? 'Hide KPI' : 'Tampilkan KPI';
        if (icon) icon.className = isMobileOwnKpiOpen ? 'fa-solid fa-eye-slash' : 'fa-solid fa-chart-pie';
    }
    function toggleOwnKpiPanel() { if (isMobileOwnViewport()) { isMobileOwnKpiOpen = !isMobileOwnKpiOpen; applyOwnKpiViewportState(); } }

    function toggleOwnMobileDropdown(e) {
        if (e) e.stopPropagation();
        const menu = document.getElementById('ownMobileDdMenu');
        const trigger = document.getElementById('ownMobileDdTrigger');
        const chevron = document.getElementById('ownMobileDdChevron');
        if (!menu) return;
        const willOpen = !menu.classList.contains('is-open');
        menu.classList.toggle('is-open', willOpen);
        trigger?.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        if (chevron) chevron.className = willOpen ? 'fa-solid fa-chevron-up' : 'fa-solid fa-chevron-down';
    }
    function closeOwnMobileDropdown() {
        document.getElementById('ownMobileDdMenu')?.classList.remove('is-open');
        document.getElementById('ownMobileDdTrigger')?.setAttribute('aria-expanded', 'false');
        const chevron = document.getElementById('ownMobileDdChevron');
        if (chevron) chevron.className = 'fa-solid fa-chevron-down';
    }
    function selectOwnMobilePeriod(btn) {
        if (!btn) return;
        const periodKey = btn.getAttribute('data-period') || 'monthly';
        const ddLabel = document.getElementById('ownMobileDdLabel');
        if (ddLabel) ddLabel.innerHTML = btn.getAttribute('data-label') || 'Periode: Bulanan';
        document.querySelectorAll('#ownMobileDdMenu .own-mobile-dd-item[data-period]').forEach(item => item.classList.toggle('is-selected', item === btn));
        closeOwnMobileDropdown();
        window.switchProductChartPeriod?.(periodKey);
    }
    function selectOwnMobileScroll(btn) {
        const selector = btn?.getAttribute('data-scroll');
        closeOwnMobileDropdown();
        if (selector) document.querySelector(selector)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    document.addEventListener('click', e => {
        if (!document.getElementById('ownMobileDropdownWrap')?.contains(e.target)) closeOwnMobileDropdown();
    });
    window.addEventListener('resize', applyOwnKpiViewportState);

    document.addEventListener('DOMContentLoaded', function () {
        applyOwnKpiViewportState();
        const dashEl = document.querySelector('.owner-dash-container');
        const parseAttr = attr => {
            try { return JSON.parse(dashEl?.getAttribute(attr) || '[]'); } catch (e) { return []; }
        };
        const chartDatasetsByPeriod = {
            monthly: {
                topLabels: parseAttr('data-mon-top-labels'), topValues: parseAttr('data-mon-top-values'),
                lowLabels: parseAttr('data-mon-low-labels'), lowValues: parseAttr('data-mon-low-values'),
                hintText: '— Periode {{ $currentMonthLabel }}', topBadge: 'Terlaris • Bulanan', lowBadge: 'Perlu Evaluasi • Bulanan'
            },
            all_time: {
                topLabels: parseAttr('data-all-top-labels'), topValues: parseAttr('data-all-top-values'),
                lowLabels: parseAttr('data-all-low-labels'), lowValues: parseAttr('data-all-low-values'),
                hintText: '— Sepanjang Masa', topBadge: 'Terlaris • Sepanjang Masa', lowBadge: 'Perlu Evaluasi • Sepanjang Masa'
            }
        };
        const getChartPalette = () => isDarkThemeActive()
            ? { tickX: '#9ab0c6', tickY: '#e6f0f8', grid: 'rgba(125, 211, 252, 0.14)', tooltipBg: '#0f1b28' }
            : { tickX: '#64748b', tickY: '#1e293b', grid: '#f1f5f9', tooltipBg: '#1c2a3a' };

        const buildChartOptions = () => {
            const p = getChartPalette();
            return {
                indexAxis: 'y', responsive: true, maintainAspectRatio: false,
                animation: { duration: 480, easing: 'easeOutQuart' },
                plugins: {
                    legend: { display: false },
                    tooltip: { backgroundColor: p.tooltipBg, titleColor: '#ffffff', bodyColor: '#f8fafc', padding: 10, cornerRadius: 8, callbacks: { label: ctx => ` Terjual: ${ctx.parsed.x} unit` } }
                },
                scales: {
                    x: { beginAtZero: true, ticks: { precision: 0, color: p.tickX, font: { size: 11 } }, grid: { color: p.grid } },
                    y: { ticks: { color: p.tickY, font: { size: 11, weight: '600' } }, grid: { display: false } }
                }
            };
        };

        const topCanvas = document.getElementById('topProductsChart');
        const lowCanvas = document.getElementById('lowProductsChart');
        let activePeriod = 'monthly';
        const topChart = topCanvas ? new Chart(topCanvas, { type: 'bar', data: { labels: [], datasets: [{ label: 'Unit Terjual', data: [], backgroundColor: '#10b981', hoverBackgroundColor: '#059669', borderRadius: 7, barThickness: 20 }] }, options: buildChartOptions() }) : null;
        const lowChart = lowCanvas ? new Chart(lowCanvas, { type: 'bar', data: { labels: [], datasets: [{ label: 'Unit Terjual', data: [], backgroundColor: '#f59e0b', hoverBackgroundColor: '#d97706', borderRadius: 7, barThickness: 20 }] }, options: buildChartOptions() }) : null;

        function renderChartsForPeriod(periodKey) {
            activePeriod = periodKey;
            const cfg = chartDatasetsByPeriod[periodKey] || chartDatasetsByPeriod.monthly;
            document.getElementById('chartPeriodHint').textContent = cfg.hintText;
            document.getElementById('topChartBadge').textContent = cfg.topBadge;
            document.getElementById('lowChartBadge').textContent = cfg.lowBadge;

            const hasTop = Array.isArray(cfg.topLabels) && cfg.topLabels.length > 0;
            if (topCanvas) topCanvas.style.display = hasTop ? 'block' : 'none';
            document.getElementById('topProductsEmpty').style.display = hasTop ? 'none' : 'flex';
            if (topChart) { topChart.options = buildChartOptions(); topChart.data.labels = cfg.topLabels; topChart.data.datasets[0].data = cfg.topValues; topChart.update(); }

            const hasLow = Array.isArray(cfg.lowLabels) && cfg.lowLabels.length > 0;
            if (lowCanvas) lowCanvas.style.display = hasLow ? 'block' : 'none';
            document.getElementById('lowProductsEmpty').style.display = hasLow ? 'none' : 'flex';
            if (lowChart) { lowChart.options = buildChartOptions(); lowChart.data.labels = cfg.lowLabels; lowChart.data.datasets[0].data = cfg.lowValues; lowChart.update(); }
        }

        window.switchProductChartPeriod = function (periodKey) {
            document.getElementById('btnPeriodMonthly')?.classList.toggle('is-active', periodKey === 'monthly');
            document.getElementById('btnPeriodAllTime')?.classList.toggle('is-active', periodKey === 'all_time');
            renderChartsForPeriod(periodKey);
        };

        new MutationObserver(() => renderChartsForPeriod(activePeriod)).observe(document.documentElement, { attributes: true, attributeFilter: ['class', 'data-theme', 'data-bs-theme'] });
        renderChartsForPeriod('monthly');
    });
</script>
@endsection