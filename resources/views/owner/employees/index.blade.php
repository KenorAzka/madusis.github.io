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
    @keyframes mdsGenieIn {
        0%   { opacity: 0; transform: translateY(22px) scale(0.93); filter: blur(4px); }
        65%  { opacity: 1; transform: translateY(-3px) scale(1.01); filter: blur(0); }
        100% { opacity: 1; transform: translateY(0) scale(1); filter: blur(0); }
    }
    @keyframes mdsPulseRing {
        0%   { box-shadow: 0 0 0 0 rgba(56, 189, 248, 0.42); }
        70%  { box-shadow: 0 0 0 10px rgba(56, 189, 248, 0); }
        100% { box-shadow: 0 0 0 0 rgba(56, 189, 248, 0); }
    }

    .num { font-variant-numeric: tabular-nums; }

    .emp-index-wrap {
        flex: 1;
        min-height: 0;
        height: 100%;
        width: 100%;
        padding: 18px 24px 22px;
        background: transparent;
        display: flex;
        flex-direction: column;
        gap: 14px;
        box-sizing: border-box;
        overflow-y: auto;
        overflow-x: hidden;
        font-family: 'Poppins', sans-serif;
        color: var(--mds-text);
        -webkit-overflow-scrolling: touch;
        scrollbar-width: thin;
        scrollbar-color: rgba(148, 163, 184, 0.55) transparent;
    }
    html[data-theme="dark"] .emp-index-wrap,
    html.dark .emp-index-wrap,
    body.dark .emp-index-wrap,
    body.dark-mode .emp-index-wrap {
        scrollbar-color: rgba(148, 163, 184, 0.36) transparent;
    }
    .emp-index-wrap::-webkit-scrollbar,
    .emp-table-scroll::-webkit-scrollbar { width: 7px; height: 7px; }
    .emp-index-wrap::-webkit-scrollbar-track,
    .emp-table-scroll::-webkit-scrollbar-track { background: transparent; }
    .emp-index-wrap::-webkit-scrollbar-thumb,
    .emp-table-scroll::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.55); border-radius: 999px; }
    .emp-index-wrap::-webkit-scrollbar-thumb:hover,
    .emp-table-scroll::-webkit-scrollbar-thumb:hover { background: rgba(100, 116, 139, 0.75); }
    html[data-theme="dark"] .emp-index-wrap::-webkit-scrollbar-thumb,
    html[data-theme="dark"] .emp-table-scroll::-webkit-scrollbar-thumb,
    html.dark .emp-index-wrap::-webkit-scrollbar-thumb,
    body.dark .emp-index-wrap::-webkit-scrollbar-thumb,
    body.dark-mode .emp-index-wrap::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.36); }

    /* Header */
    .emp-index-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        flex-shrink: 0;
        animation: mdsFadeUp 0.36s cubic-bezier(0.22, 1, 0.36, 1) both;
    }
    .emp-header-left { display: flex; align-items: center; gap: 12px; min-width: 0; }
    .emp-header-icon {
        width: 44px; height: 44px; border-radius: 13px;
        background: linear-gradient(135deg, #1c2a3a 0%, var(--mds-blue) 100%);
        color: #ffffff; display: inline-flex; align-items: center; justify-content: center;
        font-size: 18px; box-shadow: 0 8px 20px rgba(2, 132, 199, 0.25); flex-shrink: 0;
    }
    .emp-title { font-size: 20px; font-weight: 800; color: var(--mds-navy); margin: 0; letter-spacing: -0.02em; line-height: 1.2; }
    .emp-subtitle { font-size: 11.5px; color: var(--mds-muted); margin: 3px 0 0; }
    .emp-header-actions { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; }

    .emp-kpi-toggle-btn,
    .emp-kpi-collapsed-bar { display: none; }

    .emp-btn-primary {
        background: linear-gradient(135deg, #1c2a3a 0%, var(--mds-blue) 100%);
        color: #ffffff; text-decoration: none; padding: 10px 16px; border-radius: 11px;
        font-size: 11.5px; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; gap: 7px;
        white-space: nowrap; box-shadow: 0 8px 18px rgba(2, 132, 199, 0.24);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .emp-btn-primary:hover { transform: translateY(-1.5px); box-shadow: 0 12px 24px rgba(2, 132, 199, 0.32); }

    /* KPI Strip selaras desain Madusis */
    .emp-kpi-wrapper { display: block; flex-shrink: 0; }
    .kpi-showcase-grid { display: grid; grid-template-columns: 1.25fr 1fr 1fr; gap: 14px; }
    @media (max-width: 820px) { .kpi-showcase-grid { grid-template-columns: minmax(0, 1fr); gap: 8px; } }

    .kpi-gradient-card {
        position: relative; overflow: hidden;
        background: var(--mds-surface); border: 1px solid var(--mds-border);
        border-radius: 16px; padding: 15px 18px;
        box-shadow: var(--mds-card-shadow);
        display: flex; flex-direction: column; justify-content: space-between; min-height: 104px;
        animation: mdsFadeUp 0.42s cubic-bezier(0.22, 1, 0.36, 1) both;
        transition: transform 0.22s ease, box-shadow 0.22s ease;
    }
    .kpi-gradient-card:hover { transform: translateY(-2px); box-shadow: 0 14px 26px rgba(15, 23, 42, 0.08); }
    .kpi-gradient-card.is-hero {
        background: linear-gradient(135deg, #1c2a3a 0%, #0f4c75 58%, #0284c7 100%);
        border: none; color: #ffffff;
        box-shadow: 0 14px 28px rgba(2, 132, 199, 0.24);
    }
    .kpi-grad-cyan    { border-top: 3px solid #0284c7; }
    .kpi-grad-emerald { border-top: 3px solid #10b981; }

    .kpi-card-top { display: flex; justify-content: space-between; align-items: center; gap: 9px; position: relative; z-index: 2; }
    .kpi-card-label { font-size: 12px; font-weight: 600; color: var(--mds-muted); }
    .kpi-gradient-card.is-hero .kpi-card-label { color: rgba(255, 255, 255, 0.88); }

    .kpi-mini-icon {
        width: 28px; height: 28px; border-radius: 9px;
        display: inline-flex; align-items: center; justify-content: center; font-size: 12px; flex-shrink: 0;
    }
    .kpi-gradient-card.is-hero .kpi-mini-icon { background: rgba(255, 255, 255, 0.18); color: #ffffff; }
    .icon-cyan    { background: var(--mds-blue-soft); color: var(--mds-blue); }
    .icon-emerald { background: rgba(16, 185, 129, 0.16); color: #10b981; }

    .kpi-card-value {
        font-size: 22px; font-weight: 800; line-height: 1.2; margin: 8px 0 4px;
        position: relative; z-index: 2; color: var(--mds-navy); letter-spacing: -0.02em; word-break: break-word;
    }
    .kpi-gradient-card.is-hero .kpi-card-value { color: #ffffff; }
    .kpi-card-sub { font-size: 11px; color: var(--mds-muted); position: relative; z-index: 2; }
    .kpi-gradient-card.is-hero .kpi-card-sub { color: rgba(255, 255, 255, 0.84); }

    /* Table Card */
    .emp-table-card {
        flex: 1; min-height: 300px; min-width: 0; width: 100%; max-width: 100%;
        background: var(--mds-surface); border-radius: 16px; border: 1px solid var(--mds-border);
        padding: 16px 18px; box-shadow: var(--mds-panel-shadow);
        display: flex; flex-direction: column; box-sizing: border-box;
        animation: mdsFadeUp 0.48s cubic-bezier(0.22, 1, 0.36, 1) 0.08s both;
    }
    .emp-table-head {
        display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;
        gap: 10px; margin-bottom: 12px; padding-bottom: 10px; border-bottom: 1px solid var(--mds-border); flex-shrink: 0;
    }
    .emp-filter-controls,
    .emp-desktop-filters { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; }
    .emp-mobile-dropdown-wrap { display: none; }

    .emp-email-text {
        color: #0f172a;
        font-weight: 600;
        font-size: 12px;
        letter-spacing: 0.005em;
    }
    html[data-theme="dark"] .emp-email-text,
    html.dark .emp-email-text,
    body.dark .emp-email-text,
    body.dark-mode .emp-email-text,
    [data-bs-theme="dark"] .emp-email-text {
        color: #f1f5f9;
    }

    .badge-admin {
        font-size: 10px; font-weight: 800; padding: 4px 11px; border-radius: 999px;
        background: #0284c7; color: #ffffff; border: none; letter-spacing: 0.04em;
        display: inline-block; white-space: nowrap;
    }
    .badge-cashier {
        font-size: 10px; font-weight: 800; padding: 4px 11px; border-radius: 999px;
        background: #059669; color: #ffffff; border: none; letter-spacing: 0.04em;
        display: inline-block; white-space: nowrap;
    }
    html[data-theme="dark"] .badge-admin,
    html.dark .badge-admin,
    body.dark .badge-admin,
    body.dark-mode .badge-admin { background: #38bdf8; color: #0f172a; }
    html[data-theme="dark"] .badge-cashier,
    html.dark .badge-cashier,
    body.dark .badge-cashier,
    body.dark-mode .badge-cashier { background: #10b981; color: #062e22; }

    .emp-control {
        padding: 8px 12px; border-radius: 10px; border: 1px solid var(--mds-border);
        font-size: 12px; background: var(--mds-surface-2); color: var(--mds-text);
        outline: none; box-sizing: border-box; font-family: inherit; transition: all 0.18s ease;
    }
    .emp-control:focus {
        border-color: var(--mds-blue); background: var(--mds-surface);
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
    }

    .emp-table-scroll {
        flex: 1; min-height: 0; overflow-y: auto; overflow-x: auto;
        border: 1px solid var(--mds-border); border-radius: 12px; -webkit-overflow-scrolling: touch;
    }
    .emp-table { width: 100%; min-width: 600px; border-collapse: collapse; font-size: 12px; }
    .emp-table thead tr { background: var(--mds-surface-2); text-align: left; color: var(--mds-muted); position: sticky; top: 0; z-index: 5; }
    .emp-table th, .emp-table td { padding: 11px 12px; border-bottom: 1px solid var(--mds-border); }
    .emp-table tbody tr { transition: background 0.15s ease; }
    .emp-table tbody tr:hover { background: var(--mds-surface-2); }

    .emp-btn-edit {
        background: linear-gradient(135deg, #1c2a3a 0%, var(--mds-blue) 100%);
        color: #ffffff; padding: 6px 14px; border: none; border-radius: 8px; cursor: pointer;
        font-size: 11px; font-weight: 600; display: inline-flex; align-items: center; gap: 5px;
        font-family: inherit; transition: transform 0.16s ease, box-shadow 0.16s ease;
    }
    .emp-btn-edit:hover { transform: translateY(-1px); box-shadow: 0 6px 14px rgba(2, 132, 199, 0.24); }

    .emp-btn-delete {
        background: #dc2626; color: #ffffff; border: none; outline: none; box-shadow: none;
        padding: 6px 12px; border-radius: 8px; cursor: pointer; font-size: 11px; font-weight: 700;
        display: inline-flex; align-items: center; gap: 5px; font-family: inherit; transition: background 0.16s ease, transform 0.16s ease;
    }
    .emp-btn-delete:hover { background: #b91c1c; transform: translateY(-1px); }
    html[data-theme="dark"] .emp-btn-delete,
    html.dark .emp-btn-delete,
    body.dark .emp-btn-delete,
    body.dark-mode .emp-btn-delete { background: #ef4444; color: #ffffff; border: none; }
    html[data-theme="dark"] .emp-btn-delete:hover,
    html.dark .emp-btn-delete:hover,
    body.dark .emp-btn-delete:hover,
    body.dark-mode .emp-btn-delete:hover { background: #dc2626; }

    /* Mobile Cards */
    .emp-mobile-list { display: none; }
    .emp-mobile-card {
        width: 100%; max-width: 100%; min-width: 0; box-sizing: border-box;
        background: var(--mds-surface-2); border: 1px solid var(--mds-border);
        border-radius: 12px; padding: 10px 12px; display: flex; flex-direction: column; gap: 8px; flex-shrink: 0;
    }
    .emp-mobile-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; min-width: 0; }
    .emp-mobile-actions { display: flex; gap: 6px; flex-wrap: wrap; padding-top: 6px; border-top: 1px solid var(--mds-border); }

    /* Modal Edit Akun & Password dengan animasi genie + pulse ring */
    .emp-modal-backdrop {
        position: fixed; inset: 0; background: rgba(15, 23, 42, 0.58); backdrop-filter: blur(6px);
        display: none; align-items: center; justify-content: center; z-index: 99999; padding: 16px;
        opacity: 0; transition: opacity 0.22s ease;
    }
    .emp-modal-backdrop.is-open { display: flex; opacity: 1; }
    .emp-modal-card {
        width: 100%; max-width: 460px; background: var(--mds-surface); color: var(--mds-text);
        border-radius: 18px; border: 1px solid var(--mds-border);
        box-shadow: 0 24px 54px rgba(15, 23, 42, 0.34); overflow: hidden;
    }
    .emp-modal-backdrop.is-open .emp-modal-card {
        animation: mdsGenieIn 0.36s cubic-bezier(0.2, 0.95, 0.25, 1) both, mdsPulseRing 1.3s ease-out 0.14s 1;
    }
    .emp-modal-label { display: block; font-size: 11px; font-weight: 700; color: var(--mds-muted); margin-bottom: 5px; }

    /* Konfirmasi Hapus selaras .mds-logout-backdrop / .mds-logout-dialog di layout */
    .mds-delete-dialog {
        width: 100%;
        max-width: 390px;
        background: var(--mds-surface);
        color: var(--mds-text);
        border: 1px solid var(--mds-border);
        border-radius: 18px;
        box-shadow: 0 24px 54px rgba(2, 6, 23, 0.42);
        overflow: hidden;
        transform: translateY(14px) scale(0.96);
        opacity: 0;
        transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.22s ease;
    }
    .mds-logout-backdrop.is-open .mds-delete-dialog {
        transform: translateY(0) scale(1);
        opacity: 1;
    }

    @media (max-width: 768px) {
        .emp-index-wrap { padding: 10px 10px 16px; gap: 8px; }
        .emp-kpi-toggle-btn {
            background: var(--mds-surface); color: var(--mds-navy); border: 1px solid var(--mds-border);
            padding: 8px 12px; border-radius: 10px; font-size: 11px; font-weight: 700; cursor: pointer;
            display: inline-flex; align-items: center; justify-content: center; gap: 6px; white-space: nowrap;
        }
        .emp-kpi-toggle-btn.is-active { background: #1c2a3a; color: #ffffff; border-color: #1c2a3a; }
        .emp-kpi-collapsed-bar {
            display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 6px;
            background: var(--mds-surface); border: 1px dashed var(--mds-border);
            border-radius: 12px; padding: 8px 10px; flex-shrink: 0;
        }
        .emp-kpi-collapsed-bar.is-hidden { display: none; }
        .emp-quick-stats { display: flex; align-items: center; flex-wrap: wrap; gap: 5px; }
        .emp-quick-chip {
            font-size: 10px; font-weight: 600; color: var(--mds-muted);
            background: var(--mds-surface-2); border: 1px solid var(--mds-border);
            padding: 3px 8px; border-radius: 999px; display: inline-flex; align-items: center; gap: 4px;
        }
        .emp-quick-chip strong { color: var(--mds-navy); font-weight: 700; }
        .emp-kpi-wrapper {
            display: grid; grid-template-rows: 0fr; opacity: 0; margin-top: -8px; pointer-events: none;
            transition: grid-template-rows 0.28s ease, opacity 0.22s ease, margin-top 0.28s ease;
        }
        .emp-kpi-wrapper.is-open { grid-template-rows: 1fr; opacity: 1; margin-top: 0; pointer-events: auto; }
        .emp-kpi-inner { overflow: hidden; }
        .emp-table-card { padding: 12px 14px; border-radius: 14px; }
    }

    @media (max-width: 640px) {
        .emp-header-left, .emp-header-actions, .emp-filter-controls, .emp-filter-controls > div:first-child { width: 100%; }
        .emp-kpi-toggle-btn, .emp-header-actions a { flex: 1 1 130px; }
        .emp-filter-controls > div:first-child .emp-control { width: 100% !important; }
        .emp-desktop-filters { display: none; }
        .emp-mobile-dropdown-wrap { position: relative; display: block; width: 100%; min-width: 0; }
        .emp-mobile-dd-trigger {
            width: 100%; padding: 8px 12px; border-radius: 10px;
            border: 1px solid var(--mds-border); background: var(--mds-surface-2);
            color: var(--mds-navy); font-size: 11.5px; font-weight: 600;
            display: flex; align-items: center; justify-content: space-between; gap: 8px; cursor: pointer;
        }
        .emp-mobile-dd-menu {
            display: none; position: absolute; top: calc(100% + 4px); left: 0; right: 0; z-index: 90;
            background: var(--mds-surface); border: 1px solid var(--mds-border); border-radius: 12px;
            box-shadow: 0 14px 28px rgba(15, 23, 42, 0.22); max-height: 190px; overflow-y: auto; padding: 4px 0;
        }
        .emp-mobile-dd-menu.is-open { display: block; }
        .emp-mobile-dd-group {
            padding: 5px 10px 3px; font-size: 9.5px; font-weight: 700; text-transform: uppercase;
            color: var(--mds-muted); background: var(--mds-surface-2); border-top: 1px solid var(--mds-border);
        }
        .emp-mobile-dd-group:first-child { border-top: none; }
        .emp-mobile-dd-item {
            width: 100%; border: none; background: transparent; text-align: left;
            padding: 8px 12px; font-size: 11.5px; color: var(--mds-text); cursor: pointer;
        }
        .emp-mobile-dd-item:hover, .emp-mobile-dd-item.is-selected {
            background: var(--mds-blue-soft); color: var(--mds-blue-dark); font-weight: 700;
        }
        .emp-table-scroll { display: none; }
        .emp-mobile-list {
            display: flex; flex-direction: column; gap: 8px; flex: 1; min-height: 0;
            overflow-y: auto; overflow-x: hidden; padding-right: 2px; width: 100%;
        }
    }
</style>
@endsection

@section('content')
@php
    $empCollection = collect($employees ?? [])->filter(fn($emp) => is_object($emp) || is_array($emp))->values();
    $totalStaff = $empCollection->count();
    $totalAdmin = $empCollection->filter(fn($emp) => strtolower((string) data_get($emp, 'role', '')) === 'admin')->count();
    $totalCashier = $empCollection->filter(fn($emp) => strtolower((string) data_get($emp, 'role', '')) === 'cashier')->count();

    $roleOptions = ['' => 'Semua Role', 'admin' => 'ADMIN', 'cashier' => 'CASHIER'];
    $empPayload = $empCollection->mapWithKeys(function ($emp) {
        $empId = data_get($emp, 'id');
        return [$empId => ['id' => $empId, 'name' => data_get($emp, 'name', ''), 'email' => data_get($emp, 'email', ''), 'role' => data_get($emp, 'role', 'cashier')]];
    })->all();
@endphp

<div class="emp-index-wrap" id="empIndexRoot" data-employees="{{ json_encode($empPayload) }}">
    <div class="emp-index-header">
        <div class="emp-header-left">
            <div class="emp-header-icon"><i class="fa-solid fa-users-gear"></i></div>
            <div>
                <h2 class="emp-title">Manajemen Karyawan</h2>
                <p class="emp-subtitle">Pantau, perbarui email &amp; kata sandi, serta kelola akun staf admin dan kasir toko.</p>
            </div>
        </div>
        <div class="emp-header-actions">
            <button type="button" class="emp-kpi-toggle-btn" id="toggleEmpKpiBtn" onclick="toggleEmpKpiPanel()" aria-expanded="false" aria-controls="empKpiWrapper">
                <i class="fa-solid fa-chart-pie" id="toggleEmpKpiIcon"></i>
                <span id="toggleEmpKpiLabel">Tampilkan KPI</span>
            </button>
            <a href="{{ route('owner.employees.create') }}" class="emp-btn-primary">
                <i class="fa-solid fa-user-plus"></i> Tambah Karyawan
            </a>
        </div>
    </div>

    <div class="emp-kpi-collapsed-bar" id="empKpiCollapsedBar">
        <div class="emp-quick-stats">
            <span class="emp-quick-chip"><i class="fa-solid fa-users" style="color: var(--mds-blue);"></i> Total: <strong class="num">{{ $totalStaff }}</strong></span>
            <span class="emp-quick-chip"><i class="fa-solid fa-user-shield" style="color: var(--mds-blue-dark);"></i> Admin: <strong class="num">{{ $totalAdmin }}</strong></span>
            <span class="emp-quick-chip"><i class="fa-solid fa-cash-register" style="color: #10b981;"></i> Cashier: <strong class="num">{{ $totalCashier }}</strong></span>
        </div>
        <span style="font-size: 10px; color: var(--mds-muted);">KPI disembunyikan &bull; Klik <strong>Tampilkan KPI</strong></span>
    </div>

    <div class="emp-kpi-wrapper" id="empKpiWrapper">
        <div class="emp-kpi-inner">
            <div class="kpi-showcase-grid">
                <div class="kpi-gradient-card is-hero">
                    <div class="kpi-card-top">
                        <span class="kpi-card-label">Total Staf</span>
                        <span class="kpi-mini-icon"><i class="fa-solid fa-users"></i></span>
                    </div>
                    <div class="kpi-card-value num">{{ $totalStaff }} Orang</div>
                    <div class="kpi-card-sub">Seluruh akun staf terdaftar</div>
                </div>

                <div class="kpi-gradient-card kpi-grad-cyan">
                    <div class="kpi-card-top">
                        <span class="kpi-card-label">Role Admin</span>
                        <span class="kpi-mini-icon icon-cyan"><i class="fa-solid fa-user-shield"></i></span>
                    </div>
                    <div class="kpi-card-value num">{{ $totalAdmin }} Akun</div>
                    <div class="kpi-card-sub">Pengelola stok &amp; katalog</div>
                </div>

                <div class="kpi-gradient-card kpi-grad-emerald">
                    <div class="kpi-card-top">
                        <span class="kpi-card-label">Role Cashier</span>
                        <span class="kpi-mini-icon icon-emerald"><i class="fa-solid fa-cash-register"></i></span>
                    </div>
                    <div class="kpi-card-value num">{{ $totalCashier }} Akun</div>
                    <div class="kpi-card-sub">&#8599; Operasional kasir &amp; POS</div>
                </div>
            </div>
        </div>
    </div>

    <div class="emp-table-card">
        <div class="emp-table-head">
            <div style="display: flex; align-items: center; gap: 9px;">
                <i class="fa-solid fa-id-badge" style="color: var(--mds-blue); font-size: 16px;"></i>
                <h3 style="font-size: 14px; font-weight: 800; color: var(--mds-navy); margin: 0;">Daftar Staf Aktif</h3>
            </div>

            <div class="emp-filter-controls">
                <div style="min-width: 190px;">
                    <input type="text" id="empSearchInput" onkeyup="filterEmpTable()" placeholder="Cari nama atau email..." class="emp-control" style="width: 210px; max-width: 100%;">
                </div>

                <div class="emp-desktop-filters">
                    <select id="empRoleFilter" onchange="filterEmpTable()" class="emp-control" style="width: 145px;">
                        @foreach($roleOptions as $rKey => $rLabel)
                            <option value="{{ $rKey }}">{{ $rLabel }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="emp-mobile-dropdown-wrap" id="empMobileDropdownWrap">
                    <button type="button" class="emp-mobile-dd-trigger" id="empMobileDdTrigger" onclick="toggleEmpMobileDropdown(event)" aria-expanded="false">
                        <span id="empMobileDdLabel">Semua Role</span>
                        <i class="fa-solid fa-chevron-down" id="empMobileDdChevron" style="font-size: 10px; color: var(--mds-muted);"></i>
                    </button>
                    <div class="emp-mobile-dd-menu" id="empMobileDdMenu" role="listbox">
                        <div class="emp-mobile-dd-group">Filter Jabatan / Role</div>
                        @foreach($roleOptions as $rKey => $rLabel)
                            <button type="button" class="emp-mobile-dd-item {{ $rKey === '' ? 'is-selected' : '' }}" data-role="{{ $rKey }}" data-label="{{ $rLabel }}" onclick="selectEmpMobileRole(this)">
                                <span>{{ $rLabel }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="emp-table-scroll">
            <table class="emp-table" id="empIndexTable">
                <thead>
                    <tr>
                        <th>Nama Lengkap</th>
                        <th>Email / Username</th>
                        <th>Jabatan / Role</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($empCollection as $emp)
                    @php
                        $empId = data_get($emp, 'id');
                        $empName = (string) data_get($emp, 'name', '');
                        $empEmail = (string) data_get($emp, 'email', '');
                        $empRole = strtolower((string) data_get($emp, 'role', 'cashier'));
                        $deleteUrl = route('owner.employees.destroy', $empId);
                    @endphp
                    <tr class="emp-index-row" data-name="{{ strtolower($empName) }}" data-email="{{ strtolower($empEmail) }}" data-role="{{ $empRole }}">
                        <td style="font-weight: 700; color: var(--mds-navy);">{{ $empName }}</td>
                        <td><span class="emp-email-text">{{ $empEmail }}</span></td>
                        <td style="white-space: nowrap;">
                            @if($empRole === 'admin') <span class="badge-admin">ADMIN</span>
                            @else <span class="badge-cashier">CASHIER</span>
                            @endif
                        </td>
                        <td style="text-align: center; white-space: nowrap;">
                            <div style="display: inline-flex; gap: 6px; align-items: center; justify-content: center; flex-wrap: wrap;">
                                <button type="button" onclick="openEmpEditModal('{{ $empId }}')" class="emp-btn-edit">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit / Password
                                </button>
                                <button type="button" onclick="openEmpDeleteModal('{{ $deleteUrl }}', @js($empName))" class="emp-btn-delete">
                                    <i class="fa-solid fa-trash-can"></i> Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 36px; color: var(--mds-muted);">
                            <i class="fa-solid fa-users-slash" style="font-size: 28px; margin-bottom: 8px; display: block; opacity: 0.65;"></i>
                            Belum ada data karyawan terdaftar.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="emp-mobile-list" id="empMobileList">
            @forelse($empCollection as $emp)
            @php
                $empId = data_get($emp, 'id');
                $empName = (string) data_get($emp, 'name', '');
                $empEmail = (string) data_get($emp, 'email', '');
                $empRole = strtolower((string) data_get($emp, 'role', 'cashier'));
                $deleteUrl = route('owner.employees.destroy', $empId);
            @endphp
            <div class="emp-mobile-card emp-index-mobile-row" data-name="{{ strtolower($empName) }}" data-email="{{ strtolower($empEmail) }}" data-role="{{ $empRole }}">
                <div class="emp-mobile-top">
                    <div style="min-width: 0;">
                        <div style="font-size: 12.5px; font-weight: 800; color: var(--mds-navy); overflow-wrap: anywhere;">{{ $empName }}</div>
                        <div class="emp-email-text" style="font-size: 11px; overflow-wrap: anywhere;">{{ $empEmail }}</div>
                    </div>
                    @if($empRole === 'admin') <span class="badge-admin">ADMIN</span>
                    @else <span class="badge-cashier">CASHIER</span>
                    @endif
                </div>
                <div class="emp-mobile-actions">
                    <button type="button" onclick="openEmpEditModal('{{ $empId }}')" class="emp-btn-edit" style="flex: 1; justify-content: center;">
                        <i class="fa-solid fa-pen-to-square"></i> Edit / Password
                    </button>
                    <button type="button" onclick="openEmpDeleteModal('{{ $deleteUrl }}', @js($empName))" class="emp-btn-delete">
                        <i class="fa-solid fa-trash-can"></i> Hapus
                    </button>
                </div>
            </div>
            @empty
            <div style="text-align: center; padding: 24px; color: var(--mds-muted); font-size: 12px;">
                <i class="fa-solid fa-users-slash" style="font-size: 22px; margin-bottom: 6px; display: block; opacity: 0.65;"></i>
                Belum ada data karyawan terdaftar.
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@section('modals')
<div id="empEditModal" class="emp-modal-backdrop">
    <div class="emp-modal-card">
        <div style="background: linear-gradient(135deg, #1c2a3a 0%, #0284c7 100%); color: #ffffff; padding: 14px 20px; display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-user-gear"></i>
                <h5 style="font-size: 13px; font-weight: 700; margin: 0;">Edit Email, Jabatan &amp; Password</h5>
            </div>
            <button type="button" onclick="closeEmpEditModal()" style="background: none; border: none; color: #e2e8f0; font-size: 16px; cursor: pointer;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form id="empEditForm" method="POST" action="">
            @csrf
            @method('PUT')
            <div style="padding: 20px; display: flex; flex-direction: column; gap: 14px;">
                <div>
                    <label class="emp-modal-label">Nama Lengkap</label>
                    <input type="text" name="name" id="empEditName" required class="emp-control" style="width: 100%;">
                </div>
                <div>
                    <label class="emp-modal-label">Email / Username</label>
                    <input type="email" name="email" id="empEditEmail" required class="emp-control" style="width: 100%;">
                </div>
                <div>
                    <label class="emp-modal-label">Jabatan / Role</label>
                    <select name="role" id="empEditRole" required class="emp-control" style="width: 100%;">
                        <option value="admin">Admin (Kelola Produk)</option>
                        <option value="cashier">Kasir (POS Transaksi)</option>
                    </select>
                </div>
                <div style="border-top: 1px dashed var(--mds-border); padding-top: 12px; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px;">
                    <div>
                        <label class="emp-modal-label">Password Baru</label>
                        <input type="password" name="password" id="empEditPassword" minlength="6" placeholder="Kosongkan jika tetap" class="emp-control" style="width: 100%;">
                    </div>
                    <div>
                        <label class="emp-modal-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" id="empEditPasswordConfirm" minlength="6" placeholder="Ulangi password baru" class="emp-control" style="width: 100%;">
                    </div>
                </div>
            </div>
            <div style="padding: 12px 20px; background: var(--mds-surface-2); border-top: 1px solid var(--mds-border); display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="closeEmpEditModal()" style="padding: 8px 14px; background: var(--mds-surface); color: var(--mds-navy); border: 1px solid var(--mds-border); border-radius: 9px; font-size: 12px; font-weight: 600; cursor: pointer;">Batal</button>
                <button type="submit" style="padding: 8px 16px; background: linear-gradient(135deg, #1c2a3a 0%, #0284c7 100%); color: #ffffff; border: none; border-radius: 9px; font-size: 12px; font-weight: 700; cursor: pointer;">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<div id="empDeleteModal" class="mds-logout-backdrop" role="dialog" aria-modal="true" aria-labelledby="empDeleteTitle">
    <div class="mds-delete-dialog">
        <div class="mds-logout-body">
            <div class="mds-logout-icon">
                <i class="fa-solid fa-trash-can"></i>
            </div>
            <div id="empDeleteTitle" class="mds-logout-title">Hapus Karyawan?</div>
            <p class="mds-logout-desc">
                Akun karyawan <strong id="empDeleteName" style="color: var(--mds-navy);"></strong> akan dihapus secara permanen dan tidak dapat dikembalikan.
            </p>
        </div>
        <form id="empDeleteForm" method="POST" action="">
            @csrf
            @method('DELETE')
            <div class="mds-logout-foot">
                <button type="button" class="mds-logout-btn mds-logout-cancel" onclick="closeEmpDeleteModal()">
                    Batal
                </button>
                <button type="submit" class="mds-logout-btn mds-logout-confirm">
                    <i class="fa-solid fa-trash-can"></i> Ya, Hapus
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let isMobileEmpKpiOpen = false;
    function isMobileEmpViewport() { return window.innerWidth <= 768; }

    function applyEmpKpiViewportState() {
        const wrapper = document.getElementById('empKpiWrapper');
        const btn = document.getElementById('toggleEmpKpiBtn');
        const label = document.getElementById('toggleEmpKpiLabel');
        const icon = document.getElementById('toggleEmpKpiIcon');
        const collapsedBar = document.getElementById('empKpiCollapsedBar');
        if (!isMobileEmpViewport()) {
            wrapper?.classList.remove('is-open'); collapsedBar?.classList.add('is-hidden');
            btn?.classList.remove('is-active'); btn?.setAttribute('aria-expanded', 'true');
            if (label) label.innerText = 'Hide KPI'; if (icon) icon.className = 'fa-solid fa-eye-slash';
            return;
        }
        wrapper?.classList.toggle('is-open', isMobileEmpKpiOpen);
        collapsedBar?.classList.toggle('is-hidden', isMobileEmpKpiOpen);
        btn?.classList.toggle('is-active', isMobileEmpKpiOpen);
        btn?.setAttribute('aria-expanded', isMobileEmpKpiOpen ? 'true' : 'false');
        if (label) label.innerText = isMobileEmpKpiOpen ? 'Hide KPI' : 'Tampilkan KPI';
        if (icon) icon.className = isMobileEmpKpiOpen ? 'fa-solid fa-eye-slash' : 'fa-solid fa-chart-pie';
    }
    function toggleEmpKpiPanel() { if (isMobileEmpViewport()) { isMobileEmpKpiOpen = !isMobileEmpKpiOpen; applyEmpKpiViewportState(); } }

    function toggleEmpMobileDropdown(e) {
        if (e) e.stopPropagation();
        const menu = document.getElementById('empMobileDdMenu');
        const trigger = document.getElementById('empMobileDdTrigger');
        const chevron = document.getElementById('empMobileDdChevron');
        if (!menu) return;
        const willOpen = !menu.classList.contains('is-open');
        menu.classList.toggle('is-open', willOpen);
        trigger?.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        if (chevron) chevron.className = willOpen ? 'fa-solid fa-chevron-up' : 'fa-solid fa-chevron-down';
    }
    function closeEmpMobileDropdown() {
        document.getElementById('empMobileDdMenu')?.classList.remove('is-open');
        document.getElementById('empMobileDdTrigger')?.setAttribute('aria-expanded', 'false');
        const chevron = document.getElementById('empMobileDdChevron');
        if (chevron) chevron.className = 'fa-solid fa-chevron-down';
    }
    function selectEmpMobileRole(btn) {
        if (!btn) return;
        const roleVal = btn.getAttribute('data-role') ?? '';
        const roleSelect = document.getElementById('empRoleFilter');
        const ddLabel = document.getElementById('empMobileDdLabel');
        if (roleSelect) roleSelect.value = roleVal;
        if (ddLabel) ddLabel.textContent = btn.getAttribute('data-label') || 'Semua Role';
        document.querySelectorAll('#empMobileDdMenu .emp-mobile-dd-item').forEach(item => item.classList.toggle('is-selected', item === btn));
        closeEmpMobileDropdown();
        filterEmpTable();
    }

    document.addEventListener('click', e => { if (!document.getElementById('empMobileDropdownWrap')?.contains(e.target)) closeEmpMobileDropdown(); });
    window.addEventListener('resize', applyEmpKpiViewportState);

    const empIndexRootEl = document.getElementById('empIndexRoot');
    const empIndexDataMap = empIndexRootEl ? JSON.parse(empIndexRootEl.getAttribute('data-employees') || '{}') : {};
    const empUpdateRouteTemplate = "{{ route('owner.employees.update', ['employee' => '__ID__']) }}";

    function openEmpEditModal(id) {
        const emp = empIndexDataMap[id];
        const modal = document.getElementById('empEditModal');
        const form = document.getElementById('empEditForm');
        if (!emp || !modal || !form) return;
        form.action = empUpdateRouteTemplate.replace('__ID__', encodeURIComponent(id));
        document.getElementById('empEditName').value = emp.name || '';
        document.getElementById('empEditEmail').value = emp.email || '';
        document.getElementById('empEditRole').value = emp.role || 'cashier';
        document.getElementById('empEditPassword').value = '';
        document.getElementById('empEditPasswordConfirm').value = '';
        modal.classList.add('is-open');
    }
    function closeEmpEditModal() { document.getElementById('empEditModal')?.classList.remove('is-open'); }

    function openEmpDeleteModal(actionUrl, name) {
        const modal = document.getElementById('empDeleteModal');
        const form = document.getElementById('empDeleteForm');
        const nameEl = document.getElementById('empDeleteName');
        if (!modal || !form) return;
        form.action = actionUrl;
        if (nameEl) nameEl.textContent = name || 'ini';
        modal.style.display = 'flex';
        requestAnimationFrame(() => modal.classList.add('is-open'));
    }
    function closeEmpDeleteModal() {
        const modal = document.getElementById('empDeleteModal');
        if (!modal) return;
        modal.classList.remove('is-open');
        setTimeout(() => {
            if (!modal.classList.contains('is-open')) modal.style.display = 'none';
        }, 220);
    }

    function filterEmpTable() {
        const keyword = (document.getElementById('empSearchInput')?.value || '').toLowerCase().trim();
        const roleVal = (document.getElementById('empRoleFilter')?.value || '').toLowerCase().trim();
        document.querySelectorAll('#empIndexTable tbody tr.emp-index-row, #empMobileList .emp-index-mobile-row').forEach(item => {
            const name = item.getAttribute('data-name') || '';
            const email = item.getAttribute('data-email') || '';
            const role = item.getAttribute('data-role') || '';
            item.style.display = ((!keyword || name.includes(keyword) || email.includes(keyword)) && (!roleVal || role === roleVal)) ? '' : 'none';
        });
    }

    document.addEventListener('click', e => {
        if (e.target === document.getElementById('empEditModal')) closeEmpEditModal();
        if (e.target === document.getElementById('empDeleteModal')) closeEmpDeleteModal();
    });
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') {
            closeEmpEditModal();
            closeEmpDeleteModal();
        }
    });
    document.addEventListener('DOMContentLoaded', applyEmpKpiViewportState);
</script>
@endsection