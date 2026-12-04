@extends('layouts.app')
@section('title', 'Madusis')

@section('styles')
<style>
    .actlog-wrap {
        flex: 1;
        min-height: 0;
        height: 100%;
        width: 100%;
        padding: 14px 24px 16px;
        background: #f8fafc;
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        gap: 14px;
        font-family: 'Poppins', sans-serif;
    }

    .actlog-dash-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        flex-shrink: 0;
    }

    .actlog-header-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    /* Tombol Toggle & Bar Ringkasan KPI: Disembunyikan di PC, Aktif di Mobile */
    .actlog-kpi-toggle-btn {
        display: none;
    }
    .actlog-kpi-collapsed-bar {
        display: none;
    }

    /* KPI Strip Bergaya Gradien */
    .actlog-kpi-wrapper {
        display: block;
        flex-shrink: 0;
    }
    .actlog-kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
    }
    @media (max-width: 1120px) {
        .actlog-kpi-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (max-width: 600px) {
        .actlog-kpi-grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 8px;
        }
    }
    .actlog-kpi {
        position: relative;
        overflow: hidden;
        border-radius: 14px;
        padding: 12px 16px;
        color: #ffffff;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.1);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 88px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .actlog-kpi:hover {
        transform: translateY(-1px);
        box-shadow: 0 12px 22px rgba(15, 23, 42, 0.14);
    }
    .actlog-kpi > div {
        position: relative;
        z-index: 2;
    }
    .actlog-kpi-indigo { background: linear-gradient(135deg, #5b6cf9 0%, #4338ca 100%); }
    .actlog-kpi-cyan { background: linear-gradient(135deg, #0694c7 0%, #0369a1 100%); }
    .actlog-kpi-amber { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }
    .actlog-kpi-emerald { background: linear-gradient(135deg, #0ea57e 0%, #047857 100%); }

    .actlog-kpi-top {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .actlog-kpi-icon {
        width: 24px;
        height: 24px;
        border-radius: 7px;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(4px);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        color: #ffffff;
        flex-shrink: 0;
    }
    .actlog-kpi-label {
        font-size: 11.5px;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.95);
    }
    .actlog-kpi-value {
        font-size: 20px;
        font-weight: 800;
        line-height: 1.15;
        margin: 6px 0 3px 0;
        letter-spacing: -0.3px;
        word-break: break-word;
    }
    .actlog-kpi-sub {
        font-size: 10.5px;
        color: rgba(255, 255, 255, 0.88);
    }
    .actlog-kpi-wm {
        position: absolute;
        right: -8px;
        bottom: -12px;
        font-size: 64px;
        color: rgba(255, 255, 255, 0.14);
        pointer-events: none;
        z-index: 1;
    }

    /* Filter Card */
    .actlog-filter-card {
        background: #ffffff;
        padding: 10px 14px;
        border-radius: 12px;
        border: 1px solid var(--border-color, #e2e8f0);
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        flex-shrink: 0;
    }
    .actlog-filter-controls {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        flex: 1 1 320px;
        min-width: 0;
    }
    .actlog-desktop-filters {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }
    .actlog-mobile-dropdown-wrap {
        display: none;
    }
    .actlog-input,
    .actlog-select {
        padding: 8px 12px;
        border-radius: 9px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        font-size: 12px;
        color: #1e293b;
        outline: none;
        box-sizing: border-box;
        transition: all 0.18s ease;
    }
    .actlog-input:focus,
    .actlog-select:focus {
        border-color: #1c2a3a;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(28, 42, 58, 0.08);
    }
    .actlog-btn-filter {
        padding: 8px 14px;
        border-radius: 9px;
        border: none;
        background: #0284c7;
        color: #ffffff;
        font-size: 11.5px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        white-space: nowrap;
    }
    .actlog-btn-filter:hover {
        background: #0369a1;
    }
    .actlog-btn-reset {
        padding: 8px 12px;
        border-radius: 9px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #475569;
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
    .actlog-btn-reset:hover {
        background: #f1f5f9;
        color: #1e293b;
    }

    /* Table Card */
    .actlog-card {
        flex: 1;
        min-height: 0;
        min-width: 0;
        width: 100%;
        max-width: 100%;
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid var(--border-color, #e2e8f0);
        padding: 12px 16px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        box-sizing: border-box;
    }

    .actlog-table-scroll {
        flex: 1;
        min-height: 0;
        overflow-y: auto;
        overflow-x: auto;
        border: 1px solid #f1f5f9;
        border-radius: 10px;
        -webkit-overflow-scrolling: touch;
    }

    .actlog-table-scroll::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }

    .actlog-table-scroll::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 999px;
    }

    .actlog-table-scroll::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 999px;
    }

    .actlog-table-scroll::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    .actlog-table {
        width: 100%;
        min-width: 720px;
        border-collapse: collapse;
        font-size: 12px;
    }

    .actlog-table thead th {
        position: sticky;
        top: 0;
        z-index: 5;
        background: #f1f5f9;
        padding: 10px 12px;
        font-weight: 700;
        text-align: left;
        color: #475569;
        white-space: nowrap;
        border-bottom: 1px solid #e2e8f0;
    }

    .actlog-table tbody td {
        padding: 10px 12px;
        vertical-align: top;
        border-bottom: 1px solid #f1f5f9;
    }

    .actlog-table tbody tr.log-row:hover {
        background: #f8fafc;
    }

    /* Mobile Card View (<= 640px) */
    .actlog-mobile-list {
        display: none;
    }
    .actlog-mobile-card {
        width: 100%;
        max-width: 100%;
        min-width: 0;
        box-sizing: border-box;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 12px;
        display: flex;
        flex-direction: column;
        gap: 7px;
        flex-shrink: 0;
    }
    .actlog-mobile-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 8px;
        min-width: 0;
    }
    .actlog-mobile-meta {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 6px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 7px 8px;
        min-width: 0;
    }
    .actlog-mobile-meta-item {
        display: flex;
        flex-direction: column;
        gap: 1px;
        min-width: 0;
    }
    .actlog-mobile-meta-label {
        font-size: 9px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
    }
    .actlog-mobile-meta-val {
        font-size: 11px;
        font-weight: 700;
        color: #0f172a;
        overflow-wrap: anywhere;
    }
    .actlog-mobile-desc {
        font-size: 11.5px;
        color: #1e293b;
        line-height: 1.5;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 8px 10px;
        overflow-wrap: anywhere;
    }

    .badge-mod {
        font-size: 10px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 999px;
        text-transform: uppercase;
        display: inline-block;
        background: #e0f2fe;
        color: #0369a1;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .badge-mod-debt { background: #fef3c7; color: #b45309; }
    .badge-mod-product { background: #dcfce7; color: #15803d; }
    .badge-mod-employee { background: #ede9fe; color: #6d28d9; }
    .badge-mod-backup { background: #fee2e2; color: #b91c1c; }
    .badge-mod-order { background: #cffafe; color: #0e7490; }
    .badge-mod-auth { background: #f1f5f9; color: #334155; }

    /* Mode Mobile (<= 768px): KPI disembunyikan default & tombol Hide/Show KPI muncul */
    @media (max-width: 768px) {
        .actlog-wrap {
            padding: 10px 10px 12px;
            gap: 8px;
        }
        .actlog-kpi-toggle-btn {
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
        .actlog-kpi-toggle-btn.is-active {
            background: #1c2a3a;
            color: #ffffff;
            border-color: #1c2a3a;
        }
        .actlog-kpi-collapsed-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 6px;
            background: #ffffff;
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
            padding: 7px 10px;
            flex-shrink: 0;
        }
        .actlog-kpi-collapsed-bar.is-hidden {
            display: none;
        }
        .actlog-quick-stats {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 5px;
        }
        .actlog-quick-chip {
            font-size: 10px;
            font-weight: 600;
            color: #334155;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 2px 7px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .actlog-quick-chip strong {
            color: #0f172a;
            font-weight: 700;
        }

        .actlog-kpi-wrapper {
            display: grid;
            grid-template-rows: 0fr;
            opacity: 0;
            margin-top: -8px;
            pointer-events: none;
            transition: grid-template-rows 0.3s cubic-bezier(0.16, 1, 0.3, 1),
                        opacity 0.22s ease,
                        margin-top 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .actlog-kpi-wrapper.is-open {
            grid-template-rows: 1fr;
            opacity: 1;
            margin-top: 0;
            pointer-events: auto;
        }
        .actlog-kpi-inner {
            overflow: hidden;
        }

        .actlog-filter-card {
            padding: 8px 10px;
            gap: 6px;
        }
        .actlog-card {
            padding: 10px 12px;
            border-radius: 12px;
        }
    }

    /* Khusus Mobile (<= 640px): Sembunyikan filter desktop, tampilkan dropdown scrollable mobile */
    @media (max-width: 640px) {
        .actlog-desktop-filters {
            display: none;
        }
        .actlog-mobile-dropdown-wrap {
            position: relative;
            display: block;
            width: 100%;
            min-width: 0;
        }
        .actlog-mobile-dd-trigger {
            width: 100%;
            padding: 8px 12px;
            border-radius: 9px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #1e293b;
            font-size: 11.5px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            cursor: pointer;
            box-sizing: border-box;
        }
        .actlog-mobile-dd-menu {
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
            max-height: 220px;
            overflow-y: auto;
            overflow-x: hidden;
            -webkit-overflow-scrolling: touch;
            padding: 4px 0;
        }
        .actlog-mobile-dd-menu.is-open {
            display: block;
        }
        .actlog-mobile-dd-group {
            padding: 5px 10px 3px;
            font-size: 9.5px;
            font-weight: 700;
            text-transform: uppercase;
            color: #64748b;
            background: #f8fafc;
            border-top: 1px solid #f1f5f9;
            border-bottom: 1px solid #f1f5f9;
        }
        .actlog-mobile-dd-group:first-child {
            border-top: none;
        }
        .actlog-mobile-dd-item {
            width: 100%;
            border: none;
            background: transparent;
            text-align: left;
            padding: 7px 12px;
            font-size: 11.5px;
            color: #1e293b;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .actlog-mobile-dd-item:hover,
        .actlog-mobile-dd-item.is-selected {
            background: #e0f2fe;
            color: #0369a1;
            font-weight: 700;
        }
        .actlog-mobile-dd-date {
            padding: 8px 10px 10px;
            border-top: 1px solid #f1f5f9;
            background: #f8fafc;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .actlog-table-scroll {
            display: none;
        }
        .actlog-mobile-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            padding-right: 2px;
            width: 100%;
            max-width: 100%;
            min-width: 0;
            -webkit-overflow-scrolling: touch;
        }
    }

    @media (max-width: 600px) {
        .actlog-dash-header > div:first-child {
            width: 100%;
        }
        .actlog-header-actions {
            width: 100%;
        }
        .actlog-kpi-toggle-btn {
            flex: 1 1 100%;
        }
        .actlog-btn-filter,
        .actlog-btn-reset {
            flex: 1 1 120px;
        }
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
    <!-- Header -->
    <div class="actlog-dash-header">
        <div>
            <h2 style="font-size: 20px; font-weight: 800; color: #1e293b; margin: 0;">Log Aktivitas Sistem</h2>
            <p style="font-size: 11.5px; color: #64748b; margin: 3px 0 0 0;">
                Jejak audit transparan untuk bayar/cicil utang, kelola produk &amp; karyawan, transaksi/void, backup/restore, serta login/logout
            </p>
        </div>

        <div class="actlog-header-actions">
            <button type="button" class="actlog-kpi-toggle-btn" id="toggleActlogKpiBtn" onclick="toggleActlogKpiPanel()" aria-expanded="false" aria-controls="actlogKpiWrapper">
                <i class="fa-solid fa-chart-pie" id="toggleActlogKpiIcon"></i>
                <span id="toggleActlogKpiLabel">Tampilkan KPI</span>
            </button>
        </div>
    </div>

    <!-- Bar Ringkasan Cepat Saat KPI Disembunyikan di Mobile -->
    <div class="actlog-kpi-collapsed-bar" id="actlogKpiCollapsedBar">
        <div class="actlog-quick-stats">
            <span class="actlog-quick-chip">
                <i class="fa-solid fa-clipboard-list" style="color: #4338ca;"></i>
                Total: <strong>{{ number_format((int) ($totalLogsCount ?? 0), 0, ',', '.') }}</strong>
            </span>
            <span class="actlog-quick-chip">
                <i class="fa-solid fa-bolt" style="color: #0369a1;"></i>
                Hari Ini: <strong>{{ number_format((int) ($todayLogsCount ?? 0), 0, ',', '.') }}</strong>
            </span>
            <span class="actlog-quick-chip">
                <i class="fa-solid fa-hand-holding-dollar" style="color: #d97706;"></i>
                Utang: <strong>{{ number_format((int) ($debtLogsCount ?? 0), 0, ',', '.') }}</strong>
            </span>
        </div>
        <span style="font-size: 10px; color: #64748b;">
            KPI disembunyikan &bull; Klik <strong>Tampilkan KPI</strong>
        </span>
    </div>

    <!-- Panel KPI: Selalu tampil di PC, bisa di-toggle di Mobile -->
    <div class="actlog-kpi-wrapper" id="actlogKpiWrapper">
        <div class="actlog-kpi-inner">
            <div class="actlog-kpi-grid">
                <div class="actlog-kpi actlog-kpi-indigo">
                    <div class="actlog-kpi-top">
                        <span class="actlog-kpi-icon"><i class="fa-solid fa-clipboard-list"></i></span>
                        <span class="actlog-kpi-label">Total Log Tercatat</span>
                    </div>
                    <div class="actlog-kpi-value">{{ number_format((int) ($totalLogsCount ?? 0), 0, ',', '.') }}</div>
                    <div class="actlog-kpi-sub">Seluruh jejak aktivitas sistem</div>
                    <i class="fa-solid fa-clipboard-list actlog-kpi-wm"></i>
                </div>
                <div class="actlog-kpi actlog-kpi-cyan">
                    <div class="actlog-kpi-top">
                        <span class="actlog-kpi-icon"><i class="fa-solid fa-bolt"></i></span>
                        <span class="actlog-kpi-label">Aktivitas Hari Ini</span>
                    </div>
                    <div class="actlog-kpi-value">{{ number_format((int) ($todayLogsCount ?? 0), 0, ',', '.') }}</div>
                    <div class="actlog-kpi-sub">{{ now()->translatedFormat('d M Y') }}</div>
                    <i class="fa-solid fa-bolt actlog-kpi-wm"></i>
                </div>
                <div class="actlog-kpi actlog-kpi-amber">
                    <div class="actlog-kpi-top">
                        <span class="actlog-kpi-icon"><i class="fa-solid fa-hand-holding-dollar"></i></span>
                        <span class="actlog-kpi-label">Log Bayar &amp; Cicil Utang</span>
                    </div>
                    <div class="actlog-kpi-value">{{ number_format((int) ($debtLogsCount ?? 0), 0, ',', '.') }}</div>
                    <div class="actlog-kpi-sub">Pelaku &amp; customer tercatat</div>
                    <i class="fa-solid fa-hand-holding-dollar actlog-kpi-wm"></i>
                </div>
                <div class="actlog-kpi actlog-kpi-emerald">
                    <div class="actlog-kpi-top">
                        <span class="actlog-kpi-icon"><i class="fa-solid fa-right-to-bracket"></i></span>
                        <span class="actlog-kpi-label">Log Login &amp; Logout</span>
                    </div>
                    <div class="actlog-kpi-value">{{ number_format((int) ($authLogsCount ?? 0), 0, ',', '.') }}</div>
                    <div class="actlog-kpi-sub">Riwayat akses sesi pengguna</div>
                    <i class="fa-solid fa-right-to-bracket actlog-kpi-wm"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Pencarian Bar -->
    <form method="GET" action="{{ route('activity-logs.index') }}" id="actlogFilterForm" class="actlog-filter-card">
        <div class="actlog-filter-controls">
            <div style="position: relative; min-width: 190px; flex: 1; max-width: 320px;">
                <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 12px;"></i>
                <input type="text" name="search" id="actlogSearchInput" value="{{ $search ?? '' }}"
                    placeholder="Cari pelaku, customer, atau aktivitas..."
                    class="actlog-input" style="width: 100%; padding-left: 33px;">
            </div>

            <!-- Filter Desktop -->
            <div class="actlog-desktop-filters">
                <select name="module" id="actlogModuleSelect" class="actlog-select">
                    @foreach($moduleLabels as $modKey => $modLabel)
                        <option value="{{ $modKey }}" {{ $currentModule === (string) $modKey ? 'selected' : '' }}>{{ $modLabel }}</option>
                    @endforeach
                </select>
                <input type="date" name="date" id="actlogDateDesktop" value="{{ $date ?? '' }}" class="actlog-select">
            </div>

            <!-- Dropdown Scrollable Khusus Mobile (<= 640px) -->
            <div class="actlog-mobile-dropdown-wrap" id="actlogMobileDropdownWrap">
                <button type="button" class="actlog-mobile-dd-trigger" id="actlogMobileDdTrigger" onclick="toggleActlogMobileDropdown(event)" aria-expanded="false">
                    <span id="actlogMobileDdLabel">
                        {{ $activeModuleLabel }}{{ !empty($date) ? ' • ' . $date : '' }}
                    </span>
                    <i class="fa-solid fa-chevron-down" id="actlogMobileDdChevron" style="font-size: 10px; color: #64748b;"></i>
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
                        <label for="actlogDateMobile" style="font-size: 10px; font-weight: 700; color: #475569; text-transform: uppercase;">
                            Filter Tanggal
                        </label>
                        <input type="date" id="actlogDateMobile" value="{{ $date ?? '' }}" class="actlog-input"
                            style="width: 100%; padding: 6px 10px; font-size: 11.5px;"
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

        <span style="font-size: 11.5px; color: #64748b;" id="actlogCountInfo">
            Menampilkan <strong>{{ $logCollection->count() }}</strong> log
        </span>
    </form>

    <!-- Table & Kartu Ringkasan Log -->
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
                        <td style="white-space: nowrap; color: #64748b; font-size: 11px;">
                            {{ $formattedDate }}
                        </td>
                        <td style="white-space: nowrap;">
                            <div style="font-weight: 700; color: #1e293b;">{{ $actorName }}</div>
                            <div style="font-size: 10px; color: #64748b; text-transform: uppercase;">{{ $actorRole }}</div>
                        </td>
                        <td style="font-weight: 600; color: #0f172a; white-space: nowrap;">
                            {{ $customerName }}
                        </td>
                        <td style="white-space: nowrap;">
                            <span class="badge-mod badge-mod-{{ $logModule }}">{{ $logModule }} &bull; {{ $logAction }}</span>
                        </td>
                        <td style="color: #334155;">
                            {{ $logDesc }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 32px; color: #94a3b8;">
                            <i class="fa-solid fa-clipboard-list" style="font-size: 26px; display: block; margin-bottom: 8px;"></i>
                            Belum ada log aktivitas yang tercatat.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Kartu Ringkas (HP <= 640px) -->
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
                        <div style="font-size: 12px; font-weight: 800; color: #0f172a; overflow-wrap: anywhere;">
                            {{ $actorName }}
                        </div>
                        <div style="font-size: 10px; color: #64748b; text-transform: uppercase; font-weight: 600;">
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
            <div style="text-align: center; padding: 24px; color: #94a3b8; font-size: 12px;">
                <i class="fa-solid fa-clipboard-list" style="font-size: 22px; display: block; margin-bottom: 6px;"></i>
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

    function isMobileActlogViewport() {
        return window.innerWidth <= 768;
    }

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
        if (chevron) {
            chevron.className = willOpen ? 'fa-solid fa-chevron-up' : 'fa-solid fa-chevron-down';
        }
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
        if (selectEl) {
            selectEl.value = modVal;
        }

        document.querySelectorAll('#actlogMobileDdMenu .actlog-mobile-dd-item').forEach(item => {
            item.classList.toggle('is-selected', item === btn);
        });

        updateActlogMobileTriggerLabel();
        closeActlogMobileDropdown();
        document.getElementById('actlogFilterForm')?.submit();
    }

    function syncActlogDateFromMobile(val) {
        const dateDesktop = document.getElementById('actlogDateDesktop');
        if (dateDesktop) {
            dateDesktop.value = val || '';
        }
        updateActlogMobileTriggerLabel();
    }

    document.addEventListener('click', function (e) {
        const ddWrap = document.getElementById('actlogMobileDropdownWrap');
        if (ddWrap && !ddWrap.contains(e.target)) {
            closeActlogMobileDropdown();
        }
    });

    window.addEventListener('resize', function () {
        applyActlogKpiViewportState();
    });

    document.addEventListener('DOMContentLoaded', function () {
        const dateDesktop = document.getElementById('actlogDateDesktop');
        const dateMobile = document.getElementById('actlogDateMobile');
        if (dateDesktop && dateMobile) {
            dateMobile.value = dateDesktop.value;
        }
        updateActlogMobileTriggerLabel();
        applyActlogKpiViewportState();
    });
</script>
@endsection