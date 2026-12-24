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

    .actlog-wrap {
        flex: 1;
        min-height: 0;
        height: 100%;
        width: 100%;
        padding: 18px 24px 20px;
        background: transparent;
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        gap: 14px;
        font-family: 'Poppins', sans-serif;
        color: var(--mds-text);
    }

    .actlog-dash-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        flex-shrink: 0;
        animation: mdsFadeUp 0.36s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .actlog-header-left { display: flex; align-items: center; gap: 12px; min-width: 0; }
    .actlog-header-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: linear-gradient(135deg, #1c2a3a 0%, var(--mds-blue) 100%);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        box-shadow: 0 8px 18px rgba(2, 132, 199, 0.22);
        flex-shrink: 0;
    }
    .actlog-title {
        font-size: 19px;
        font-weight: 800;
        color: var(--mds-navy);
        margin: 0;
        letter-spacing: -0.02em;
        line-height: 1.2;
    }
    .actlog-subtitle {
        font-size: 11.5px;
        color: var(--mds-muted);
        margin: 3px 0 0;
    }

    .actlog-header-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .actlog-kpi-toggle-btn,
    .actlog-kpi-collapsed-bar { display: none; }

    /* KPI Strip selaras desain Madusis */
    .actlog-kpi-wrapper { display: block; flex-shrink: 0; }
    .actlog-kpi-grid { display: grid; grid-template-columns: 1.25fr 1fr 1fr 1fr; gap: 12px; }
    @media (max-width: 1120px) {
        .actlog-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 600px) {
        .actlog-kpi-grid { grid-template-columns: minmax(0, 1fr); gap: 8px; }
    }

    .actlog-kpi {
        background: var(--mds-surface);
        border: 1px solid var(--mds-border);
        border-radius: 15px;
        padding: 14px 16px;
        box-shadow: var(--mds-card-shadow);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 94px;
        animation: mdsFadeUp 0.42s cubic-bezier(0.22, 1, 0.36, 1) both;
        transition: transform 0.22s ease, box-shadow 0.22s ease;
    }
    .actlog-kpi:hover { transform: translateY(-2px); box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08); }

    .actlog-kpi.is-hero {
        background: linear-gradient(135deg, #1c2a3a 0%, #0f4c75 58%, #0284c7 100%);
        border: none;
        color: #ffffff;
        box-shadow: 0 12px 26px rgba(2, 132, 199, 0.22);
    }
    .actlog-kpi-cyan    { border-top: 3px solid var(--mds-blue); }
    .actlog-kpi-amber   { border-top: 3px solid #f59e0b; }
    .actlog-kpi-emerald { border-top: 3px solid #10b981; }

    .actlog-kpi-top { display: flex; justify-content: space-between; align-items: center; gap: 8px; }
    .actlog-kpi-label { font-size: 11.5px; font-weight: 600; color: var(--mds-muted); }
    .actlog-kpi.is-hero .actlog-kpi-label { color: rgba(255, 255, 255, 0.85); }

    .actlog-kpi-icon {
        width: 28px; height: 28px; border-radius: 9px;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 12px; flex-shrink: 0;
    }
    .actlog-kpi.is-hero .actlog-kpi-icon { background: rgba(255, 255, 255, 0.16); color: #ffffff; }
    .icon-cyan    { background: rgba(2, 132, 199, 0.16); color: var(--mds-blue); }
    .icon-amber   { background: rgba(245, 158, 11, 0.16); color: #d97706; }
    .icon-emerald { background: rgba(16, 185, 129, 0.16); color: #10b981; }

    .actlog-kpi-value {
        font-size: 21px; font-weight: 800; line-height: 1.15;
        margin: 8px 0 3px; color: var(--mds-navy); letter-spacing: -0.02em;
        word-break: break-word;
    }
    .actlog-kpi.is-hero .actlog-kpi-value { color: #ffffff; }
    .actlog-kpi-sub { font-size: 10.5px; color: var(--mds-muted); }
    .actlog-kpi.is-hero .actlog-kpi-sub { color: rgba(255, 255, 255, 0.82); }

    /* Filter Card */
    .actlog-filter-card {
        background: var(--mds-surface);
        padding: 12px 16px;
        border-radius: 14px;
        border: 1px solid var(--mds-border);
        box-shadow: var(--mds-card-shadow);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        flex-shrink: 0;
        animation: mdsFadeUp 0.45s cubic-bezier(0.22, 1, 0.36, 1) 0.08s both;
    }
    .actlog-filter-controls {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        flex: 1 1 320px;
        min-width: 0;
    }
    .actlog-desktop-filters { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; }
    .actlog-mobile-dropdown-wrap { display: none; }

    .actlog-input,
    .actlog-select {
        height: 37px;
        padding: 0 12px;
        border-radius: 10px;
        border: 1px solid var(--mds-border);
        background: var(--mds-surface-2);
        font-size: 12px;
        color: var(--mds-text);
        font-family: inherit;
        outline: none;
        box-sizing: border-box;
        transition: border-color 0.16s ease, box-shadow 0.16s ease, background 0.16s ease;
    }
    .actlog-select { font-weight: 600; color: var(--mds-navy); cursor: pointer; }
    .actlog-input:focus,
    .actlog-select:focus {
        border-color: var(--mds-blue);
        background: var(--mds-surface);
        box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.16);
    }

    .actlog-btn-filter {
        height: 37px;
        padding: 0 15px;
        border-radius: 10px;
        border: none;
        background: linear-gradient(135deg, #1c2a3a 0%, var(--mds-blue) 100%);
        color: #ffffff;
        font-size: 11.5px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        white-space: nowrap;
        box-shadow: 0 6px 14px rgba(2, 132, 199, 0.2);
        transition: transform 0.16s ease;
    }
    .actlog-btn-filter:hover { transform: translateY(-1px); }

    .actlog-btn-reset {
        height: 37px;
        padding: 0 13px;
        border-radius: 10px;
        border: 1px solid var(--mds-border);
        background: var(--mds-surface-2);
        color: var(--mds-muted);
        text-decoration: none;
        font-size: 11.5px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        white-space: nowrap;
    }
    .actlog-btn-reset:hover { color: var(--mds-navy); }

    /* Table Card */
    .actlog-card {
        flex: 1;
        min-height: 0;
        min-width: 0;
        width: 100%;
        background: var(--mds-surface);
        border-radius: 16px;
        border: 1px solid var(--mds-border);
        padding: 14px 16px;
        box-shadow: var(--mds-panel-shadow);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        box-sizing: border-box;
        animation: mdsFadeUp 0.48s cubic-bezier(0.22, 1, 0.36, 1) 0.14s both;
    }

    /* Scrollbar abu polos */
    .actlog-table-scroll {
        flex: 1;
        min-height: 0;
        overflow: auto;
        border: 1px solid var(--mds-border);
        border-radius: 12px;
        background: var(--mds-surface);
        -webkit-overflow-scrolling: touch;
        scrollbar-width: thin;
        scrollbar-color: rgba(148, 163, 184, 0.55) transparent;
    }
    html[data-theme="dark"] .actlog-table-scroll,
    html.dark .actlog-table-scroll,
    body.dark .actlog-table-scroll,
    body.dark-mode .actlog-table-scroll {
        scrollbar-color: rgba(148, 163, 184, 0.36) transparent;
    }
    .actlog-table-scroll::-webkit-scrollbar { width: 7px; height: 7px; }
    .actlog-table-scroll::-webkit-scrollbar-track { background: transparent; }
    .actlog-table-scroll::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.55); border-radius: 999px; }
    .actlog-table-scroll::-webkit-scrollbar-thumb:hover { background: rgba(100, 116, 139, 0.75); }
    html[data-theme="dark"] .actlog-table-scroll::-webkit-scrollbar-thumb,
    html.dark .actlog-table-scroll::-webkit-scrollbar-thumb,
    body.dark .actlog-table-scroll::-webkit-scrollbar-thumb,
    body.dark-mode .actlog-table-scroll::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.36); }

    .actlog-table { width: 100%; min-width: 720px; border-collapse: collapse; font-size: 12px; }
    .actlog-table thead th {
        position: sticky; top: 0; z-index: 5;
        background: var(--mds-surface-2);
        padding: 11px 14px;
        font-weight: 700;
        font-size: 10.5px;
        text-transform: uppercase;
        letter-spacing: 0.35px;
        text-align: left;
        color: var(--mds-muted);
        white-space: nowrap;
        border-bottom: 1px solid var(--mds-border);
    }
    .actlog-table tbody td {
        padding: 11px 14px;
        vertical-align: top;
        border-bottom: 1px solid var(--mds-border);
        color: var(--mds-text);
    }
    .actlog-table tbody tr.log-row { transition: background 0.14s ease; }
    .actlog-table tbody tr.log-row:hover { background: var(--mds-surface-2); }

    /* Mobile Card View */
    .actlog-mobile-list { display: none; }
    .actlog-mobile-card {
        width: 100%; max-width: 100%; min-width: 0; box-sizing: border-box;
        background: var(--mds-surface); border: 1px solid var(--mds-border);
        border-left: 4px solid var(--mds-blue); border-radius: 12px; padding: 10px 12px;
        display: flex; flex-direction: column; gap: 7px; flex-shrink: 0;
    }
    .actlog-mobile-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; min-width: 0; }
    .actlog-mobile-meta {
        display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 6px;
        background: var(--mds-surface-2); border: 1px solid var(--mds-border);
        border-radius: 8px; padding: 7px 8px; min-width: 0;
    }
    .actlog-mobile-meta-item { display: flex; flex-direction: column; gap: 1px; min-width: 0; }
    .actlog-mobile-meta-label { font-size: 9px; font-weight: 600; color: var(--mds-muted); text-transform: uppercase; }
    .actlog-mobile-meta-val { font-size: 11px; font-weight: 700; color: var(--mds-navy); overflow-wrap: anywhere; }
    .actlog-mobile-desc {
        font-size: 11.5px; color: var(--mds-text); line-height: 1.5;
        background: var(--mds-surface-2); border: 1px solid var(--mds-border);
        border-radius: 8px; padding: 8px 10px; overflow-wrap: anywhere;
    }

    .badge-mod {
        font-size: 10px; font-weight: 700; padding: 3px 9px; border-radius: 999px;
        text-transform: uppercase; display: inline-block;
        background: var(--mds-blue-soft); color: var(--mds-blue-dark);
        white-space: nowrap; flex-shrink: 0;
    }
    .badge-mod-debt     { background: rgba(245, 158, 11, 0.16); color: #b45309; }
    .badge-mod-product  { background: rgba(16, 185, 129, 0.16); color: #15803d; }
    .badge-mod-employee { background: rgba(109, 40, 217, 0.14); color: #6d28d9; }
    .badge-mod-backup   { background: rgba(239, 68, 68, 0.14); color: #b91c1c; }
    .badge-mod-order    { background: var(--mds-blue-soft); color: var(--mds-blue-dark); }
    .badge-mod-auth     { background: var(--mds-surface-2); color: var(--mds-muted); border: 1px solid var(--mds-border); }

    html[data-theme="dark"] .badge-mod-debt, html.dark .badge-mod-debt, body.dark .badge-mod-debt, body.dark-mode .badge-mod-debt { color: #fcd34d; }
    html[data-theme="dark"] .badge-mod-product, html.dark .badge-mod-product, body.dark .badge-mod-product, body.dark-mode .badge-mod-product { color: #6ee7b7; }
    html[data-theme="dark"] .badge-mod-employee, html.dark .badge-mod-employee, body.dark .badge-mod-employee, body.dark-mode .badge-mod-employee { color: #c4b5fd; }
    html[data-theme="dark"] .badge-mod-backup, html.dark .badge-mod-backup, body.dark .badge-mod-backup, body.dark-mode .badge-mod-backup { color: #fca5a5; }

    @media (max-width: 768px) {
        .actlog-wrap { padding: 10px 10px 12px; gap: 8px; }
        .actlog-kpi-toggle-btn {
            background: var(--mds-surface); color: var(--mds-navy); border: 1px solid var(--mds-border);
            padding: 8px 12px; border-radius: 10px; font-size: 11px; font-weight: 700; cursor: pointer;
            display: inline-flex; align-items: center; justify-content: center; gap: 6px; white-space: nowrap;
        }
        .actlog-kpi-toggle-btn.is-active { background: #1c2a3a; color: #ffffff; border-color: #1c2a3a; }
        .actlog-kpi-collapsed-bar {
            display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 6px;
            background: var(--mds-surface); border: 1px dashed var(--mds-border);
            border-radius: 12px; padding: 7px 10px; flex-shrink: 0;
        }
        .actlog-kpi-collapsed-bar.is-hidden { display: none; }
        .actlog-quick-stats { display: flex; align-items: center; flex-wrap: wrap; gap: 5px; }
        .actlog-quick-chip {
            font-size: 10px; font-weight: 600; color: var(--mds-muted);
            background: var(--mds-surface-2); border: 1px solid var(--mds-border);
            padding: 2px 7px; border-radius: 999px; display: inline-flex; align-items: center; gap: 4px;
        }
        .actlog-quick-chip strong { color: var(--mds-navy); font-weight: 700; }
        .actlog-kpi-wrapper {
            display: grid; grid-template-rows: 0fr; opacity: 0; margin-top: -8px; pointer-events: none;
            transition: grid-template-rows 0.28s ease, opacity 0.22s ease, margin-top 0.28s ease;
        }
        .actlog-kpi-wrapper.is-open { grid-template-rows: 1fr; opacity: 1; margin-top: 0; pointer-events: auto; }
        .actlog-kpi-inner { overflow: hidden; }
        .actlog-filter-card { padding: 10px 12px; gap: 6px; }
        .actlog-card { padding: 10px 12px; border-radius: 14px; }
    }

    @media (max-width: 640px) {
        .actlog-desktop-filters { display: none; }
        .actlog-mobile-dropdown-wrap { position: relative; display: block; width: 100%; min-width: 0; }
        .actlog-mobile-dd-trigger {
            width: 100%; height: 38px; padding: 0 12px; border-radius: 10px;
            border: 1px solid var(--mds-border); background: var(--mds-surface-2);
            color: var(--mds-navy); font-size: 11.5px; font-weight: 600;
            display: flex; align-items: center; justify-content: space-between; gap: 8px; cursor: pointer;
        }
        .actlog-mobile-dd-menu {
            display: none; position: absolute; top: calc(100% + 4px); left: 0; right: 0; z-index: 90;
            background: var(--mds-surface); border: 1px solid var(--mds-border); border-radius: 12px;
            box-shadow: 0 14px 28px rgba(15, 23, 42, 0.22); max-height: 240px; overflow-y: auto; padding: 4px 0;
        }
        .actlog-mobile-dd-menu.is-open { display: block; }
        .actlog-mobile-dd-group {
            padding: 5px 12px 3px; font-size: 9.5px; font-weight: 700; text-transform: uppercase;
            color: var(--mds-muted); background: var(--mds-surface-2); border-top: 1px solid var(--mds-border);
        }
        .actlog-mobile-dd-group:first-child { border-top: none; }
        .actlog-mobile-dd-item {
            width: 100%; border: none; background: transparent; text-align: left;
            padding: 8px 12px; font-size: 11.5px; color: var(--mds-text); cursor: pointer;
        }
        .actlog-mobile-dd-item:hover, .actlog-mobile-dd-item.is-selected {
            background: var(--mds-blue-soft); color: var(--mds-blue-dark); font-weight: 700;
        }
        .actlog-mobile-dd-date {
            padding: 8px 12px 10px; border-top: 1px solid var(--mds-border);
            background: var(--mds-surface-2); display: flex; flex-direction: column; gap: 5px;
        }
        .actlog-table-scroll { display: none; }
        .actlog-mobile-list {
            display: flex; flex-direction: column; gap: 8px; flex: 1; min-height: 0;
            overflow-y: auto; overflow-x: hidden; padding-right: 2px; width: 100%;
            scrollbar-width: thin; scrollbar-color: rgba(148, 163, 184, 0.55) transparent;
            -webkit-overflow-scrolling: touch;
        }
    }

    @media (max-width: 600px) {
        .actlog-header-left, .actlog-header-actions { width: 100%; }
        .actlog-kpi-toggle-btn { flex: 1 1 100%; }
        .actlog-btn-filter, .actlog-btn-reset { flex: 1 1 120px; }
    }
</style>
@endsection

@section('content')
@php
    $rawLogs = $logs ?? [];
    if ($rawLogs instanceof \Illuminate\Pagination\AbstractPaginator || $rawLogs instanceof \Illuminate\Pagination\Paginator) {
        $rawLogs = $rawLogs->getCollection();
    }

    $logCollection = collect($rawLogs)
        ->map(fn ($item) => is_array($item) ? (object) $item : $item)
        ->filter(fn ($item) => is_object($item))
        ->values();

    $currentModule = (string) ($module ?? '');
    $moduleLabels = [
        ''         => 'Semua Kategori',
        'debt'     => 'Utang & Cicilan',
        'product'  => 'Produk',
        'employee' => 'Karyawan',
        'order'    => 'Transaksi & Void',
        'backup'   => 'Backup & Restore',
        'auth'     => 'Login & Logout',
    ];
    $activeModuleLabel = $moduleLabels[$currentModule] ?? 'Semua Kategori';
@endphp

<div class="actlog-wrap">
    <div class="actlog-dash-header">
        <div class="actlog-header-left">
            <div class="actlog-header-icon"><i class="fa-solid fa-clipboard-list"></i></div>
            <div>
                <h2 class="actlog-title">Log Aktivitas Sistem</h2>
                <p class="actlog-subtitle">
                    Jejak audit transparan untuk bayar/cicil utang, kelola produk &amp; karyawan, transaksi/void, backup/restore, serta login/logout
                </p>
            </div>
        </div>

        <div class="actlog-header-actions">
            <button type="button" class="actlog-kpi-toggle-btn" id="toggleActlogKpiBtn" onclick="toggleActlogKpiPanel()" aria-expanded="false" aria-controls="actlogKpiWrapper">
                <i class="fa-solid fa-chart-pie" id="toggleActlogKpiIcon"></i>
                <span id="toggleActlogKpiLabel">Tampilkan KPI</span>
            </button>
        </div>
    </div>

    <div class="actlog-kpi-collapsed-bar" id="actlogKpiCollapsedBar">
        <div class="actlog-quick-stats">
            <span class="actlog-quick-chip">
                <i class="fa-solid fa-clipboard-list"></i>
                Total: <strong class="num">{{ number_format((int) ($totalLogsCount ?? 0), 0, ',', '.') }}</strong>
            </span>
            <span class="actlog-quick-chip">
                <i class="fa-solid fa-bolt" style="color: var(--mds-blue);"></i>
                Hari Ini: <strong class="num">{{ number_format((int) ($todayLogsCount ?? 0), 0, ',', '.') }}</strong>
            </span>
            <span class="actlog-quick-chip">
                <i class="fa-solid fa-hand-holding-dollar" style="color: #f59e0b;"></i>
                Utang: <strong class="num">{{ number_format((int) ($debtLogsCount ?? 0), 0, ',', '.') }}</strong>
            </span>
        </div>
        <span style="font-size: 10px; color: var(--mds-muted);">
            KPI disembunyikan &bull; Klik <strong>Tampilkan KPI</strong>
        </span>
    </div>

    <div class="actlog-kpi-wrapper" id="actlogKpiWrapper">
        <div class="actlog-kpi-inner">
            <div class="actlog-kpi-grid">
                <div class="actlog-kpi is-hero">
                    <div class="actlog-kpi-top">
                        <span class="actlog-kpi-label">Total Log Tercatat</span>
                        <span class="actlog-kpi-icon"><i class="fa-solid fa-clipboard-list"></i></span>
                    </div>
                    <div class="actlog-kpi-value num">{{ number_format((int) ($totalLogsCount ?? 0), 0, ',', '.') }}</div>
                    <div class="actlog-kpi-sub">Seluruh jejak aktivitas sistem</div>
                </div>
                <div class="actlog-kpi actlog-kpi-cyan">
                    <div class="actlog-kpi-top">
                        <span class="actlog-kpi-label">Aktivitas Hari Ini</span>
                        <span class="actlog-kpi-icon icon-cyan"><i class="fa-solid fa-bolt"></i></span>
                    </div>
                    <div class="actlog-kpi-value num">{{ number_format((int) ($todayLogsCount ?? 0), 0, ',', '.') }}</div>
                    <div class="actlog-kpi-sub">{{ now()->translatedFormat('d M Y') }}</div>
                </div>
                <div class="actlog-kpi actlog-kpi-amber">
                    <div class="actlog-kpi-top">
                        <span class="actlog-kpi-label">Log Bayar &amp; Cicil Utang</span>
                        <span class="actlog-kpi-icon icon-amber"><i class="fa-solid fa-hand-holding-dollar"></i></span>
                    </div>
                    <div class="actlog-kpi-value num">{{ number_format((int) ($debtLogsCount ?? 0), 0, ',', '.') }}</div>
                    <div class="actlog-kpi-sub">Pelaku &amp; customer tercatat</div>
                </div>
                <div class="actlog-kpi actlog-kpi-emerald">
                    <div class="actlog-kpi-top">
                        <span class="actlog-kpi-label">Log Login &amp; Logout</span>
                        <span class="actlog-kpi-icon icon-emerald"><i class="fa-solid fa-right-to-bracket"></i></span>
                    </div>
                    <div class="actlog-kpi-value num">{{ number_format((int) ($authLogsCount ?? 0), 0, ',', '.') }}</div>
                    <div class="actlog-kpi-sub">Riwayat akses sesi pengguna</div>
                </div>
            </div>
        </div>
    </div>

    <form method="GET" action="{{ route('activity-logs.index') }}" id="actlogFilterForm" class="actlog-filter-card">
        <div class="actlog-filter-controls">
            <div style="position: relative; min-width: 190px; flex: 1; max-width: 320px;">
                <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: var(--mds-muted); font-size: 12px;"></i>
                <input type="text" name="search" id="actlogSearchInput" value="{{ $search ?? '' }}"
                    placeholder="Cari pelaku, customer, atau aktivitas..."
                    class="actlog-input" style="width: 100%; padding-left: 33px;">
            </div>

            <div class="actlog-desktop-filters">
                <select name="module" id="actlogModuleSelect" class="actlog-select">
                    @foreach($moduleLabels as $modKey => $modLabel)
                        <option value="{{ $modKey }}" {{ $currentModule === (string) $modKey ? 'selected' : '' }}>{{ $modLabel }}</option>
                    @endforeach
                </select>
                <input type="date" name="date" id="actlogDateDesktop" value="{{ $date ?? '' }}" class="actlog-select">
            </div>

            <div class="actlog-mobile-dropdown-wrap" id="actlogMobileDropdownWrap">
                <button type="button" class="actlog-mobile-dd-trigger" id="actlogMobileDdTrigger" onclick="toggleActlogMobileDropdown(event)" aria-expanded="false">
                    <span id="actlogMobileDdLabel">
                        {{ $activeModuleLabel }}{{ !empty($date) ? ' • ' . $date : '' }}
                    </span>
                    <i class="fa-solid fa-chevron-down" id="actlogMobileDdChevron" style="font-size: 10px; color: var(--mds-muted);"></i>
                </button>
                <div class="actlog-mobile-dd-menu" id="actlogMobileDdMenu" role="listbox">
                    <div class="actlog-mobile-dd-group">Kategori Aktivitas</div>
                    @foreach($moduleLabels as $modKey => $modLabel)
                        <button type="button"
                            class="actlog-mobile-dd-item {{ $currentModule === (string) $modKey ? 'is-selected' : '' }}"
                            data-module="{{ $modKey }}"
                            data-label="{{ $modLabel }}"
                            onclick="selectActlogMobileModule(this)">
                            <span>{{ $modLabel }}</span>
                        </button>
                    @endforeach

                    <div class="actlog-mobile-dd-date">
                        <label for="actlogDateMobile" style="font-size: 10px; font-weight: 700; color: var(--mds-muted); text-transform: uppercase;">
                            Filter Tanggal
                        </label>
                        <input type="date" id="actlogDateMobile" value="{{ $date ?? '' }}" class="actlog-input"
                            style="width: 100%; padding: 0 10px; font-size: 11.5px;"
                            onchange="syncActlogDateFromMobile(this.value)">
                    </div>
                </div>
            </div>

            <button type="submit" class="actlog-btn-filter">
                <i class="fa-solid fa-filter"></i> Filter
            </button>
            <a href="{{ route('activity-logs.index') }}" class="actlog-btn-reset">
                <i class="fa-solid fa-rotate-left"></i> Reset
            </a>
        </div>

        <span style="font-size: 11.5px; color: var(--mds-muted);" id="actlogCountInfo">
            Menampilkan <strong class="num" style="color: var(--mds-navy);">{{ $logCollection->count() }}</strong> log
        </span>
    </form>

    <div class="actlog-card">
        <div class="actlog-table-scroll">
            <table class="actlog-table" id="actlogTable">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Diproses Oleh</th>
                        <th>Customer</th>
                        <th>Kategori</th>
                        <th>Detail Aktivitas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logCollection as $log)
                    @php
                        $rawCreatedAt = data_get($log, 'created_at');
                        $formattedDate = '-';
                        if ($rawCreatedAt instanceof \DateTimeInterface) {
                            $formattedDate = $rawCreatedAt->format('d/m/Y H:i:s');
                        } elseif (!empty($rawCreatedAt)) {
                            try {
                                $formattedDate = \Illuminate\Support\Carbon::parse($rawCreatedAt)->format('d/m/Y H:i:s');
                            } catch (\Throwable $e) {
                                $formattedDate = (string) $rawCreatedAt;
                            }
                        }
                        $actorName = data_get($log, 'actor_name') ?: 'Sistem';
                        $actorRole = data_get($log, 'actor_role') ?: '-';
                        $customerName = data_get($log, 'customer_name') ?: '-';
                        $logModule = (string) (data_get($log, 'module') ?? 'system');
                        $logAction = (string) (data_get($log, 'action') ?? '-');
                        $logDesc = (string) (data_get($log, 'description') ?? '-');
                    @endphp
                    <tr class="log-row">
                        <td class="num" style="white-space: nowrap; color: var(--mds-muted); font-size: 11px;">
                            {{ $formattedDate }}
                        </td>
                        <td style="white-space: nowrap;">
                            <div style="font-weight: 700; color: var(--mds-navy);">{{ $actorName }}</div>
                            <div style="font-size: 10px; color: var(--mds-muted); text-transform: uppercase;">{{ $actorRole }}</div>
                        </td>
                        <td style="font-weight: 600; color: var(--mds-text); white-space: nowrap;">
                            {{ $customerName }}
                        </td>
                        <td style="white-space: nowrap;">
                            <span class="badge-mod badge-mod-{{ $logModule }}">{{ $logModule }} &bull; {{ $logAction }}</span>
                        </td>
                        <td style="color: var(--mds-text);">
                            {{ $logDesc }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 32px; color: var(--mds-muted);">
                            <i class="fa-solid fa-clipboard-list" style="font-size: 26px; display: block; margin-bottom: 8px; opacity: 0.65;"></i>
                            Belum ada log aktivitas yang tercatat.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="actlog-mobile-list" id="actlogMobileList">
            @forelse($logCollection as $log)
            @php
                $rawCreatedAt = data_get($log, 'created_at');
                $formattedDate = '-';
                if ($rawCreatedAt instanceof \DateTimeInterface) {
                    $formattedDate = $rawCreatedAt->format('d/m/Y H:i:s');
                } elseif (!empty($rawCreatedAt)) {
                    try {
                        $formattedDate = \Illuminate\Support\Carbon::parse($rawCreatedAt)->format('d/m/Y H:i:s');
                    } catch (\Throwable $e) {
                        $formattedDate = (string) $rawCreatedAt;
                    }
                }
                $actorName = data_get($log, 'actor_name') ?: 'Sistem';
                $actorRole = data_get($log, 'actor_role') ?: '-';
                $customerName = data_get($log, 'customer_name') ?: '-';
                $logModule = (string) (data_get($log, 'module') ?? 'system');
                $logAction = (string) (data_get($log, 'action') ?? '-');
                $logDesc = (string) (data_get($log, 'description') ?? '-');
            @endphp
            <div class="actlog-mobile-card">
                <div class="actlog-mobile-top">
                    <div style="min-width: 0;">
                        <div style="font-size: 12px; font-weight: 800; color: var(--mds-navy); overflow-wrap: anywhere;">
                            {{ $actorName }}
                        </div>
                        <div class="num" style="font-size: 10px; color: var(--mds-muted); text-transform: uppercase; font-weight: 600;">
                            {{ $actorRole }} &bull; {{ $formattedDate }}
                        </div>
                    </div>
                    <span class="badge-mod badge-mod-{{ $logModule }}">{{ $logModule }} &bull; {{ $logAction }}</span>
                </div>

                <div class="actlog-mobile-meta">
                    <div class="actlog-mobile-meta-item">
                        <span class="actlog-mobile-meta-label">Customer</span>
                        <span class="actlog-mobile-meta-val">{{ $customerName }}</span>
                    </div>
                    <div class="actlog-mobile-meta-item">
                        <span class="actlog-mobile-meta-label">Aksi</span>
                        <span class="actlog-mobile-meta-val" style="text-transform: uppercase;">{{ $logAction }}</span>
                    </div>
                </div>

                <div class="actlog-mobile-desc">
                    {{ $logDesc }}
                </div>
            </div>
            @empty
            <div style="text-align: center; padding: 24px; color: var(--mds-muted); font-size: 12px;">
                <i class="fa-solid fa-clipboard-list" style="font-size: 22px; display: block; margin-bottom: 6px; opacity: 0.65;"></i>
                Belum ada log aktivitas yang tercatat.
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let isMobileActlogKpiOpen = false;

    function isMobileActlogViewport() { return window.innerWidth <= 768; }

    function applyActlogKpiViewportState() {
        const wrapper = document.getElementById('actlogKpiWrapper');
        const btn = document.getElementById('toggleActlogKpiBtn');
        const label = document.getElementById('toggleActlogKpiLabel');
        const icon = document.getElementById('toggleActlogKpiIcon');
        const collapsedBar = document.getElementById('actlogKpiCollapsedBar');

        if (!isMobileActlogViewport()) {
            wrapper?.classList.remove('is-open');
            collapsedBar?.classList.add('is-hidden');
            btn?.classList.remove('is-active');
            btn?.setAttribute('aria-expanded', 'true');
            if (label) label.innerText = 'Hide KPI';
            if (icon) icon.className = 'fa-solid fa-eye-slash';
            return;
        }

        wrapper?.classList.toggle('is-open', isMobileActlogKpiOpen);
        collapsedBar?.classList.toggle('is-hidden', isMobileActlogKpiOpen);
        btn?.classList.toggle('is-active', isMobileActlogKpiOpen);
        btn?.setAttribute('aria-expanded', isMobileActlogKpiOpen ? 'true' : 'false');
        if (label) label.innerText = isMobileActlogKpiOpen ? 'Hide KPI' : 'Tampilkan KPI';
        if (icon) icon.className = isMobileActlogKpiOpen ? 'fa-solid fa-eye-slash' : 'fa-solid fa-chart-pie';
    }

    function toggleActlogKpiPanel() {
        if (!isMobileActlogViewport()) return;
        isMobileActlogKpiOpen = !isMobileActlogKpiOpen;
        applyActlogKpiViewportState();
    }

    function updateActlogMobileTriggerLabel() {
        const selectEl = document.getElementById('actlogModuleSelect');
        const dateDesktop = document.getElementById('actlogDateDesktop');
        const labelEl = document.getElementById('actlogMobileDdLabel');
        if (!selectEl || !labelEl) return;

        const modText = selectEl.options[selectEl.selectedIndex]?.text || 'Semua Kategori';
        const dateVal = dateDesktop?.value || '';
        labelEl.textContent = dateVal ? `${modText} • ${dateVal}` : modText;
    }

    function toggleActlogMobileDropdown(e) {
        if (e) e.stopPropagation();
        const menu = document.getElementById('actlogMobileDdMenu');
        const trigger = document.getElementById('actlogMobileDdTrigger');
        const chevron = document.getElementById('actlogMobileDdChevron');
        if (!menu) return;

        const willOpen = !menu.classList.contains('is-open');
        menu.classList.toggle('is-open', willOpen);
        trigger?.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        if (chevron) chevron.className = willOpen ? 'fa-solid fa-chevron-up' : 'fa-solid fa-chevron-down';
    }

    function closeActlogMobileDropdown() {
        const menu = document.getElementById('actlogMobileDdMenu');
        const trigger = document.getElementById('actlogMobileDdTrigger');
        const chevron = document.getElementById('actlogMobileDdChevron');
        menu?.classList.remove('is-open');
        trigger?.setAttribute('aria-expanded', 'false');
        if (chevron) chevron.className = 'fa-solid fa-chevron-down';
    }

    function selectActlogMobileModule(btn) {
        if (!btn) return;
        const modVal = btn.getAttribute('data-module') ?? '';
        const selectEl = document.getElementById('actlogModuleSelect');
        if (selectEl) selectEl.value = modVal;

        document.querySelectorAll('#actlogMobileDdMenu .actlog-mobile-dd-item').forEach(item => {
            item.classList.toggle('is-selected', item === btn);
        });

        updateActlogMobileTriggerLabel();
        closeActlogMobileDropdown();
        document.getElementById('actlogFilterForm')?.submit();
    }

    function syncActlogDateFromMobile(val) {
        const dateDesktop = document.getElementById('actlogDateDesktop');
        if (dateDesktop) dateDesktop.value = val || '';
        updateActlogMobileTriggerLabel();
    }

    document.addEventListener('click', function (e) {
        const ddWrap = document.getElementById('actlogMobileDropdownWrap');
        if (ddWrap && !ddWrap.contains(e.target)) closeActlogMobileDropdown();
    });

    window.addEventListener('resize', applyActlogKpiViewportState);

    document.addEventListener('DOMContentLoaded', function () {
        const dateDesktop = document.getElementById('actlogDateDesktop');
        const dateMobile = document.getElementById('actlogDateMobile');
        if (dateDesktop && dateMobile) dateMobile.value = dateDesktop.value;
        updateActlogMobileTriggerLabel();
        applyActlogKpiViewportState();
    });
</script>
@endsection