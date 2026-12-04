@extends('layouts.app')
@section('title', 'Madusis')
@section('styles')
<style>
    .cust-page-wrap {
        flex: 1;
        min-height: 0;
        height: 100%;
        width: 100%;
        padding: 22px 28px;
        background:
            radial-gradient(circle at top right, rgba(2, 132, 199, 0.08), transparent 42%),
            radial-gradient(circle at bottom left, rgba(16, 185, 129, 0.07), transparent 45%),
            #f8fafc;
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        gap: 14px;
        font-family: 'Poppins', sans-serif;
    }

    /* Header Glassy */
    .cust-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        flex-shrink: 0;
    }
    .cust-header-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    /* Tombol Toggle & Bar Ringkasan KPI: Disembunyikan di PC, Aktif di Mobile */
    .cust-kpi-toggle-btn {
        display: none;
    }
    .cust-kpi-collapsed-bar {
        display: none;
    }

    .cust-btn-primary {
        background: linear-gradient(135deg, #1c2a3a 0%, #0284c7 100%);
        color: #ffffff;
        border: none;
        padding: 10px 18px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        white-space: nowrap;
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.22);
        transition: transform 0.16s ease, box-shadow 0.16s ease;
    }
    .cust-btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(2, 132, 199, 0.3);
    }

    /* KPI Grid */
    .cust-kpi-wrapper {
        display: block;
        flex-shrink: 0;
    }
    .cust-kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
    }
    @media (max-width: 1180px) {
        .cust-kpi-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (max-width: 600px) {
        .cust-kpi-grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 10px;
        }
    }
    .cust-kpi-card {
        position: relative;
        overflow: hidden;
        border-radius: 16px;
        padding: 15px 18px;
        color: #ffffff;
        box-shadow: 0 10px 22px rgba(15, 23, 42, 0.12);
        min-height: 108px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .cust-kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 26px rgba(15, 23, 42, 0.16);
    }
    .cust-kpi-indigo { background: linear-gradient(135deg, #5b6cf9 0%, #4338ca 100%); }
    .cust-kpi-emerald { background: linear-gradient(135deg, #0ea57e 0%, #047857 100%); }
    .cust-kpi-amber { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }
    .cust-kpi-cyan { background: linear-gradient(135deg, #0694c7 0%, #0369a1 100%); }
    .cust-kpi-top {
        display: flex;
        align-items: center;
        gap: 8px;
        position: relative;
        z-index: 2;
    }
    .cust-kpi-icon {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.22);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        flex-shrink: 0;
    }
    .cust-kpi-label {
        font-size: 12px;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.96);
    }
    .cust-kpi-val {
        font-size: 20px;
        font-weight: 800;
        margin: 8px 0 4px;
        position: relative;
        z-index: 2;
        letter-spacing: -0.3px;
        word-break: break-word;
    }
    .cust-kpi-sub {
        font-size: 11px;
        color: rgba(255, 255, 255, 0.88);
        position: relative;
        z-index: 2;
    }
    .cust-kpi-wm {
        position: absolute;
        right: -10px;
        bottom: -14px;
        font-size: 72px;
        color: rgba(255, 255, 255, 0.14);
        pointer-events: none;
        z-index: 1;
    }

    /* Card Utama: Tidak ikut di-scroll, scroll hanya di area data */
    .cust-card {
        flex: 1;
        min-height: 0;
        min-width: 0;
        width: 100%;
        max-width: 100%;
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid rgba(226, 232, 240, 0.95);
        padding: 18px 20px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        box-sizing: border-box;
    }
    .cust-filter-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
        flex-shrink: 0;
    }
    .cust-filter-inputs {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
        flex: 1 1 340px;
        min-width: 0;
    }
    .cust-filter-buttons {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .cust-input, .cust-select {
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 12px;
        background: #f8fafc;
        color: #1e293b;
        outline: none;
        box-sizing: border-box;
        transition: border-color 0.15s ease, background 0.15s ease, box-shadow 0.15s ease;
    }
    .cust-search-input {
        flex: 1 1 240px;
        min-width: 190px;
    }
    .cust-grouped-select {
        min-width: 215px;
        font-weight: 600;
        color: #1c2a3a;
        cursor: pointer;
    }
    .cust-input:focus, .cust-select:focus {
        border-color: #0284c7;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.1);
    }

    /* Area Scroll Khusus Data Tabel (PC & Tablet) */
    .cust-table-scroll {
        flex: 1;
        min-height: 0;
        overflow: auto;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #ffffff;
        -webkit-overflow-scrolling: touch;
    }
    .cust-table-scroll::-webkit-scrollbar {
        width: 7px;
        height: 7px;
    }
    .cust-table-scroll::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 999px;
    }
    .cust-table-scroll::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 999px;
    }
    .cust-table-scroll::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
    .cust-table {
        width: 100%;
        min-width: 860px;
        border-collapse: collapse;
        font-size: 12px;
    }
    .cust-table thead th {
        position: sticky;
        top: 0;
        z-index: 5;
        background: #f1f5f9;
        color: #334155;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        padding: 12px 14px;
        white-space: nowrap;
        border-bottom: 1px solid #e2e8f0;
    }
    .cust-table tbody td {
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .cust-table tbody tr {
        transition: background 0.14s ease;
    }
    .cust-table tbody tr:hover {
        background: #f8fafc;
    }

    /* Area Scroll Khusus Data Card (HP <= 640px) */
    .cust-mobile-list {
        display: none;
    }
    .cust-mobile-card {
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
    .cust-mobile-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        min-width: 0;
    }
    .cust-mobile-contact {
        font-size: 10.5px;
        color: #475569;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 4px 10px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 6px 8px;
        min-width: 0;
        overflow-wrap: anywhere;
    }
    .cust-mobile-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 6px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 7px 8px;
        min-width: 0;
    }
    .cust-mobile-stat-item {
        display: flex;
        flex-direction: column;
        gap: 1px;
        min-width: 0;
    }
    .cust-mobile-stat-label {
        font-size: 9px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
    }
    .cust-mobile-stat-val {
        font-size: 11px;
        font-weight: 700;
        color: #0f172a;
        overflow-wrap: anywhere;
    }
    .cust-mobile-actions {
        display: flex;
        gap: 6px;
        min-width: 0;
    }
    .cust-mobile-actions .btn-edit-cust,
    .cust-mobile-actions .btn-delete-cust {
        flex: 1;
        min-width: 0;
        justify-content: center;
        padding: 6px 8px;
        font-size: 10.5px;
    }

    .badge-lvl-2 {
        font-size: 10px;
        font-weight: 700;
        background: #dcfce7;
        color: #15803d;
        padding: 3px 8px;
        border-radius: 999px;
        display: inline-block;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .badge-lvl-1 {
        font-size: 10px;
        font-weight: 700;
        background: #f1f5f9;
        color: #475569;
        padding: 3px 8px;
        border-radius: 999px;
        display: inline-block;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .badge-debt-active {
        font-size: 10px;
        font-weight: 700;
        background: #fee2e2;
        color: #dc2626;
        padding: 2px 7px;
        border-radius: 999px;
        display: inline-block;
        white-space: nowrap;
        max-width: fit-content;
    }
    .badge-debt-clear {
        font-size: 10px;
        font-weight: 700;
        background: #e0f2fe;
        color: #0369a1;
        padding: 2px 7px;
        border-radius: 999px;
        display: inline-block;
        white-space: nowrap;
        max-width: fit-content;
    }
    .cust-action-group {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        flex-wrap: nowrap;
    }
    .btn-edit-cust {
        background: #f1f5f9;
        color: #1c2a3a;
        border: 1px solid #cbd5e1;
        padding: 6px 11px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
        transition: all 0.15s ease;
    }
    .btn-edit-cust:hover {
        background: #1c2a3a;
        color: #ffffff;
        border-color: #1c2a3a;
    }
    .btn-delete-cust {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
        padding: 6px 10px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
        transition: all 0.15s ease;
    }
    .btn-delete-cust:hover {
        background: #dc2626;
        color: #ffffff;
        border-color: #dc2626;
    }

    /* Modal */
    .cust-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(3px);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 99999;
        padding: 16px;
    }
    .cust-modal-card {
        width: 100%;
        max-width: 440px;
        background: #ffffff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 20px 45px rgba(15, 23, 42, 0.25);
        border: 1px solid #e2e8f0;
    }

    /* Mode Mobile (<= 768px): Halaman tetap terkunci, KPI bisa di-toggle */
    @media (max-width: 768px) {
        .cust-page-wrap {
            height: 100%;
            min-height: 0;
            overflow: hidden;
            padding: 12px 10px 14px;
            gap: 10px;
        }
        .cust-header {
            padding: 11px 12px;
            border-radius: 14px;
            gap: 10px;
        }
        .cust-kpi-toggle-btn {
            background: #ffffff;
            color: #1c2a3a;
            border: 1px solid #cbd5e1;
            padding: 9px 13px;
            border-radius: 10px;
            font-size: 11.5px;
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
        .cust-kpi-toggle-btn.is-active {
            background: #1c2a3a;
            color: #ffffff;
            border-color: #1c2a3a;
        }
        .cust-kpi-collapsed-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            background: #ffffff;
            border: 1px dashed #cbd5e1;
            border-radius: 14px;
            padding: 9px 12px;
            flex-shrink: 0;
        }
        .cust-kpi-collapsed-bar.is-hidden {
            display: none;
        }
        .cust-quick-stats {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
        }
        .cust-quick-chip {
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
        .cust-quick-chip strong {
            color: #0f172a;
            font-weight: 700;
        }

        .cust-kpi-wrapper {
            display: grid;
            grid-template-rows: 0fr;
            opacity: 0;
            margin-top: -10px;
            pointer-events: none;
            transition: grid-template-rows 0.3s cubic-bezier(0.16, 1, 0.3, 1),
                        opacity 0.22s ease,
                        margin-top 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .cust-kpi-wrapper.is-open {
            grid-template-rows: 1fr;
            opacity: 1;
            margin-top: 0;
            pointer-events: auto;
        }
        .cust-kpi-inner {
            overflow: hidden;
        }

        .cust-card {
            flex: 1;
            min-height: 0;
            overflow: hidden;
            padding: 12px;
            border-radius: 14px;
        }
    }

    @media (max-width: 640px) {
        .cust-table-scroll {
            display: none;
        }
        .cust-mobile-list {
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
        .cust-header > div:first-child {
            width: 100%;
        }
        .cust-header-actions {
            width: 100%;
        }
        .cust-kpi-toggle-btn,
        .cust-header-actions .cust-btn-primary {
            flex: 1 1 130px;
        }
        .cust-search-input,
        .cust-grouped-select {
            flex: 1 1 100%;
            min-width: 0;
        }
        .cust-filter-buttons {
            width: 100%;
        }
        .cust-filter-buttons button[type="submit"] {
            flex: 1;
        }
    }
</style>
@endsection

@section('content')
@php
    $currentLevelVal = (string) ($levelFilter ?? '');
    $currentDebtVal = (string) ($debtFilter ?? '');
    $selectedGroupedFilter = '';
    if ($currentLevelVal === '2') {
        $selectedGroupedFilter = 'level:2';
    } elseif ($currentLevelVal === '1') {
        $selectedGroupedFilter = 'level:1';
    } elseif ($currentDebtVal === 'has_debt') {
        $selectedGroupedFilter = 'debt:has_debt';
    } elseif ($currentDebtVal === 'no_debt') {
        $selectedGroupedFilter = 'debt:no_debt';
    }
@endphp

<div class="cust-page-wrap">
    <div class="cust-header">
        <div>
            <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0; letter-spacing: -0.3px;">Kelola Customer</h2>
            <p style="font-size: 12px; color: #64748b; margin: 3px 0 0 0;">
                Tambah dan perbarui profil pelanggan, pantau kelayakan bon (Level 2: &ge; 5 transaksi atau belanja &ge; Rp 200.000), serta sisa utang aktif
            </p>
        </div>
        <div class="cust-header-actions">
            <!-- Tombol ini hanya muncul di mode mobile (<= 768px) -->
            <button type="button" class="cust-kpi-toggle-btn" id="toggleCustKpiBtn" onclick="toggleCustKpiPanel()" aria-expanded="false" aria-controls="custKpiWrapper">
                <i class="fa-solid fa-chart-pie" id="toggleCustKpiIcon"></i>
                <span id="toggleCustKpiLabel">Tampilkan KPI</span>
            </button>
            <button type="button" onclick="openAddCustomerModal()" class="cust-btn-primary">
                <i class="fa-solid fa-user-plus"></i> Tambah Customer
            </button>
        </div>
    </div>

    <!-- Bar Ringkasan Cepat Saat KPI Disembunyikan di Mobile -->
    <div class="cust-kpi-collapsed-bar" id="custKpiCollapsedBar">
        <div class="cust-quick-stats">
            <span class="cust-quick-chip">
                <i class="fa-solid fa-users" style="color: #4338ca;"></i>
                Total: <strong>{{ number_format($totalCustomers ?? 0, 0, ',', '.') }}</strong>
            </span>
            <span class="cust-quick-chip">
                <i class="fa-solid fa-award" style="color: #059669;"></i>
                Lvl 2: <strong>{{ number_format($levelTwoCount ?? 0, 0, ',', '.') }}</strong>
            </span>
            <span class="cust-quick-chip">
                <i class="fa-solid fa-file-invoice-dollar" style="color: #d97706;"></i>
                Utang: <strong>Rp {{ number_format($totalActiveCustomerDebt ?? 0, 0, ',', '.') }}</strong>
            </span>
        </div>
        <span style="font-size: 10.5px; color: #64748b;">
            KPI disembunyikan &bull; Klik <strong>Tampilkan KPI</strong>
        </span>
    </div>

    <!-- Panel KPI: Selalu tampil di PC, bisa di-toggle di Mobile -->
    <div class="cust-kpi-wrapper" id="custKpiWrapper">
        <div class="cust-kpi-inner">
            <div class="cust-kpi-grid">
                <div class="cust-kpi-card cust-kpi-indigo">
                    <div class="cust-kpi-top">
                        <span class="cust-kpi-icon"><i class="fa-solid fa-users"></i></span>
                        <span class="cust-kpi-label">Total Customer Terdaftar</span>
                    </div>
                    <div class="cust-kpi-val">{{ number_format($totalCustomers ?? 0, 0, ',', '.') }} Akun</div>
                    <div class="cust-kpi-sub">Basis data pelanggan aktif</div>
                    <i class="fa-solid fa-users cust-kpi-wm"></i>
                </div>
                <div class="cust-kpi-card cust-kpi-emerald">
                    <div class="cust-kpi-top">
                        <span class="cust-kpi-icon"><i class="fa-solid fa-award"></i></span>
                        <span class="cust-kpi-label">Customer Level 2 (Bon)</span>
                    </div>
                    <div class="cust-kpi-val">{{ number_format($levelTwoCount ?? 0, 0, ',', '.') }} ({{ $levelTwoShare ?? 0 }}%)</div>
                    <div class="cust-kpi-sub">Memenuhi syarat metode utang</div>
                    <i class="fa-solid fa-award cust-kpi-wm"></i>
                </div>
                <div class="cust-kpi-card cust-kpi-amber">
                    <div class="cust-kpi-top">
                        <span class="cust-kpi-icon"><i class="fa-solid fa-file-invoice-dollar"></i></span>
                        <span class="cust-kpi-label">Sisa Utang Customer</span>
                    </div>
                    <div class="cust-kpi-val">Rp {{ number_format($totalActiveCustomerDebt ?? 0, 0, ',', '.') }}</div>
                    <div class="cust-kpi-sub">{{ $activeDebtCustomersCount ?? 0 }} pelanggan punya bon aktif</div>
                    <i class="fa-solid fa-file-invoice-dollar cust-kpi-wm"></i>
                </div>
                <div class="cust-kpi-card cust-kpi-cyan">
                    <div class="cust-kpi-top">
                        <span class="cust-kpi-icon"><i class="fa-solid fa-coins"></i></span>
                        <span class="cust-kpi-label">Belanja Masuk Customer</span>
                    </div>
                    <div class="cust-kpi-val">Rp {{ number_format($totalCustomerRevenue ?? 0, 0, ',', '.') }}</div>
                    <div class="cust-kpi-sub">Akumulasi pembayaran lunas &amp; DP</div>
                    <i class="fa-solid fa-coins cust-kpi-wm"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="cust-card">
        <form method="GET" action="{{ route('customer-management.index') }}" class="cust-filter-bar" onsubmit="syncGroupedFilterInputs()">
            <input type="hidden" name="level" id="hiddenLevelFilter" value="{{ $currentLevelVal }}">
            <input type="hidden" name="debt_status" id="hiddenDebtFilter" value="{{ $currentDebtVal }}">

            <div class="cust-filter-inputs">
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama, email, no. HP, atau ID..."
                    class="cust-input cust-search-input">

                <select id="groupedCustomerFilter" onchange="syncGroupedFilterInputs()" class="cust-select cust-grouped-select" aria-label="Filter Customer">
                    <option value="" {{ $selectedGroupedFilter === '' ? 'selected' : '' }}>Semua Filter (Level &amp; Bon)</option>
                    <optgroup label="Berdasarkan Level">
                        <option value="level:2" {{ $selectedGroupedFilter === 'level:2' ? 'selected' : '' }}>Level 2 (Bisa Bon)</option>
                        <option value="level:1" {{ $selectedGroupedFilter === 'level:1' ? 'selected' : '' }}>Level 1 (Reguler)</option>
                    </optgroup>
                    <optgroup label="Berdasarkan Status Bon">
                        <option value="debt:has_debt" {{ $selectedGroupedFilter === 'debt:has_debt' ? 'selected' : '' }}>Punya Utang Aktif</option>
                        <option value="debt:no_debt" {{ $selectedGroupedFilter === 'debt:no_debt' ? 'selected' : '' }}>Tidak Ada Utang</option>
                    </optgroup>
                </select>
            </div>

            <div class="cust-filter-buttons">
                <button type="submit" style="background: #0284c7; color: #fff; border: none; padding: 9px 16px; border-radius: 10px; font-size: 12px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 6px;">
                    <i class="fa-solid fa-magnifying-glass"></i> Terapkan
                </button>
                <a href="{{ route('customer-management.index') }}" style="background: #e2e8f0; color: #475569; text-decoration: none; padding: 9px 14px; border-radius: 10px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; justify-content: center;">
                    Reset
                </a>
            </div>
        </form>

        <!-- Area Data Tabel yang Di-Scroll (Desktop & Tablet) -->
        <div class="cust-table-scroll">
            <table class="cust-table">
                <thead>
                    <tr>
                        <th style="text-align: left;">Pelanggan</th>
                        <th style="text-align: left;">Kontak</th>
                        <th style="text-align: center;">Order</th>
                        <th style="text-align: right;">Belanja Masuk</th>
                        <th style="text-align: right;">Sisa Utang</th>
                        <th style="text-align: center;">Level &amp; Bon</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $cust)
                    <tr>
                        <td>
                            <div style="font-weight: 700; color: #0f172a; white-space: nowrap;">{{ $cust->name }}</div>
                            <div style="font-size: 10.5px; color: #64748b; white-space: nowrap;">ID: {{ $cust->id }}</div>
                        </td>
                        <td style="color: #475569;">
                            <div style="white-space: nowrap;">{{ $cust->email ?: '-' }}</div>
                            <div style="font-size: 11px; color: #64748b; white-space: nowrap;">{{ $cust->phone ?: 'No. HP belum diisi' }}</div>
                        </td>
                        <td style="text-align: center; font-weight: 700; color: #1e293b; white-space: nowrap;">
                            {{ $cust->computed_orders_count }}x
                        </td>
                        <td style="text-align: right; font-weight: 700; color: #15803d; white-space: nowrap;">
                            Rp {{ number_format($cust->computed_paid_spent, 0, ',', '.') }}
                        </td>
                        <td style="text-align: right; white-space: nowrap;">
                            @if($cust->computed_active_debt > 0)
                                <span class="badge-debt-active">Rp {{ number_format($cust->computed_active_debt, 0, ',', '.') }}</span>
                            @else
                                <span class="badge-debt-clear">Rp 0 (Aman)</span>
                            @endif
                        </td>
                        <td style="text-align: center; white-space: nowrap;">
                            @if($cust->computed_level >= 2)
                                <span class="badge-lvl-2">Level 2 &bull; Bisa Bon</span>
                            @else
                                <span class="badge-lvl-1">Level 1 &bull; Tunai/QRIS</span>
                            @endif
                        </td>
                        <td style="text-align: center; white-space: nowrap;">
                            <div class="cust-action-group">
                                <button type="button"
                                    class="btn-edit-cust"
                                    data-id="{{ $cust->id }}"
                                    data-name="{{ $cust->name }}"
                                    data-email="{{ $cust->email }}"
                                    data-phone="{{ $cust->phone }}"
                                    onclick="openEditCustomerModal(this)">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </button>
                                <form action="{{ route('customer-management.destroy', $cust->id) }}" method="POST"
                                    style="display: inline; margin: 0;"
                                    onsubmit="return confirm('Yakin ingin menghapus customer \'{{ addslashes($cust->name) }}\'?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete-cust" title="Hapus Customer">
                                        <i class="fa-solid fa-trash-can"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 32px; color: #94a3b8;">
                            Belum ada data customer yang cocok dengan filter.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Area Data Card yang Di-Scroll (HP <= 640px) -->
        <div class="cust-mobile-list">
            @forelse($customers as $cust)
            <div class="cust-mobile-card">
                <div class="cust-mobile-top">
                    <div style="min-width: 0;">
                        <div style="font-size: 12.5px; font-weight: 800; color: #0f172a; overflow-wrap: anywhere;">{{ $cust->name }}</div>
                        <div style="font-size: 10px; color: #64748b; overflow-wrap: anywhere;">ID: {{ $cust->id }}</div>
                    </div>
                    @if($cust->computed_level >= 2)
                        <span class="badge-lvl-2">Level 2</span>
                    @else
                        <span class="badge-lvl-1">Level 1</span>
                    @endif
                </div>

                <div class="cust-mobile-contact">
                    <span><i class="fa-regular fa-envelope" style="color: #64748b;"></i> {{ $cust->email ?: '-' }}</span>
                    <span>&bull;</span>
                    <span><i class="fa-solid fa-phone" style="color: #64748b;"></i> {{ $cust->phone ?: '-' }}</span>
                </div>

                <div class="cust-mobile-stats">
                    <div class="cust-mobile-stat-item">
                        <span class="cust-mobile-stat-label">Order</span>
                        <span class="cust-mobile-stat-val">{{ $cust->computed_orders_count }}x</span>
                    </div>
                    <div class="cust-mobile-stat-item">
                        <span class="cust-mobile-stat-label">Belanja</span>
                        <span class="cust-mobile-stat-val" style="color: #15803d;">Rp {{ number_format($cust->computed_paid_spent, 0, ',', '.') }}</span>
                    </div>
                    <div class="cust-mobile-stat-item">
                        <span class="cust-mobile-stat-label">Utang</span>
                        @if($cust->computed_active_debt > 0)
                            <span class="badge-debt-active">Rp {{ number_format($cust->computed_active_debt, 0, ',', '.') }}</span>
                        @else
                            <span class="badge-debt-clear">Rp 0</span>
                        @endif
                    </div>
                </div>

                <div class="cust-mobile-actions">
                    <button type="button"
                        class="btn-edit-cust"
                        data-id="{{ $cust->id }}"
                        data-name="{{ $cust->name }}"
                        data-email="{{ $cust->email }}"
                        data-phone="{{ $cust->phone }}"
                        onclick="openEditCustomerModal(this)">
                        <i class="fa-solid fa-pen-to-square"></i> Edit
                    </button>
                    <form action="{{ route('customer-management.destroy', $cust->id) }}" method="POST"
                        style="flex: 1; display: flex; min-width: 0; margin: 0;"
                        onsubmit="return confirm('Yakin ingin menghapus customer \'{{ addslashes($cust->name) }}\'?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete-cust" style="width: 100%;" title="Hapus Customer">
                            <i class="fa-solid fa-trash-can"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div style="text-align: center; padding: 24px; color: #94a3b8; font-size: 12px;">
                Belum ada data customer yang cocok dengan filter.
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@section('modals')
<div id="addCustomerModal" class="cust-modal-backdrop">
    <div class="cust-modal-card">
        <form action="{{ route('customer-management.store') }}" method="POST">
            @csrf
            <div style="background: #1c2a3a; color: #ffffff; padding: 14px 18px; display: flex; justify-content: space-between; align-items: center;">
                <span style="font-size: 13px; font-weight: 700;"><i class="fa-solid fa-user-plus"></i> Tambah Customer Baru</span>
                <button type="button" onclick="closeAddCustomerModal()" style="background: none; border: none; color: #cbd5e1; font-size: 16px; cursor: pointer;">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div style="padding: 18px 20px; display: flex; flex-direction: column; gap: 12px;">
                <div>
                    <label style="display: block; font-size: 11px; font-weight: 700; color: #334155; margin-bottom: 4px;">Nama Lengkap *</label>
                    <input type="text" name="name" required placeholder="Contoh: Budi Santoso" class="cust-input" style="width: 100%; box-sizing: border-box;">
                </div>
                <div>
                    <label style="display: block; font-size: 11px; font-weight: 700; color: #334155; margin-bottom: 4px;">Email (Opsional)</label>
                    <input type="email" name="email" placeholder="Kosongkan untuk generate otomatis" class="cust-input" style="width: 100%; box-sizing: border-box;">
                </div>
                <div>
                    <label style="display: block; font-size: 11px; font-weight: 700; color: #334155; margin-bottom: 4px;">No. HP / WhatsApp (Opsional)</label>
                    <input type="text" name="phone" placeholder="Contoh: 081234567890" class="cust-input" style="width: 100%; box-sizing: border-box;">
                </div>
                <div>
                    <label style="display: block; font-size: 11px; font-weight: 700; color: #334155; margin-bottom: 4px;">Password Akun (Opsional)</label>
                    <input type="password" name="password" placeholder="Min. 6 karakter (kosongkan jika otomatis)" class="cust-input" style="width: 100%; box-sizing: border-box;">
                </div>
            </div>
            <div style="padding: 12px 20px; background: #f8fafc; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 8px;">
                <button type="button" onclick="closeAddCustomerModal()" style="padding: 8px 14px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; color: #334155; font-size: 12px; font-weight: 600; cursor: pointer;">Batal</button>
                <button type="submit" class="cust-btn-primary" style="padding: 8px 16px;">Simpan Customer</button>
            </div>
        </form>
    </div>
</div>
<div id="editCustomerModal" class="cust-modal-backdrop">
    <div class="cust-modal-card">
        <form id="editCustomerForm" method="POST">
            @csrf
            @method('PUT')
            <div style="background: #0284c7; color: #ffffff; padding: 14px 18px; display: flex; justify-content: space-between; align-items: center;">
                <span style="font-size: 13px; font-weight: 700;"><i class="fa-solid fa-pen-to-square"></i> Edit Data Customer</span>
                <button type="button" onclick="closeEditCustomerModal()" style="background: none; border: none; color: #e0f2fe; font-size: 16px; cursor: pointer;">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div style="padding: 18px 20px; display: flex; flex-direction: column; gap: 12px;">
                <div>
                    <label style="display: block; font-size: 11px; font-weight: 700; color: #334155; margin-bottom: 4px;">Nama Lengkap *</label>
                    <input type="text" name="name" id="editCustName" required class="cust-input" style="width: 100%; box-sizing: border-box;">
                </div>
                <div>
                    <label style="display: block; font-size: 11px; font-weight: 700; color: #334155; margin-bottom: 4px;">Email *</label>
                    <input type="email" name="email" id="editCustEmail" required class="cust-input" style="width: 100%; box-sizing: border-box;">
                </div>
                <div>
                    <label style="display: block; font-size: 11px; font-weight: 700; color: #334155; margin-bottom: 4px;">No. HP / WhatsApp</label>
                    <input type="text" name="phone" id="editCustPhone" class="cust-input" style="width: 100%; box-sizing: border-box;">
                </div>
                <div>
                    <label style="display: block; font-size: 11px; font-weight: 700; color: #334155; margin-bottom: 4px;">Password Baru (Opsional)</label>
                    <input type="password" name="password" placeholder="Kosongkan jika tidak ingin mengganti password" class="cust-input" style="width: 100%; box-sizing: border-box;">
                </div>
            </div>
            <div style="padding: 12px 20px; background: #f8fafc; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 8px;">
                <button type="button" onclick="closeEditCustomerModal()" style="padding: 8px 14px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; color: #334155; font-size: 12px; font-weight: 600; cursor: pointer;">Batal</button>
                <button type="submit" style="background: #0284c7; color: #ffffff; border: none; padding: 8px 16px; border-radius: 9px; font-size: 12px; font-weight: 700; cursor: pointer;">Perbarui Data</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const addCustModal = document.getElementById('addCustomerModal');
    const editCustModal = document.getElementById('editCustomerModal');
    const editCustForm = document.getElementById('editCustomerForm');
    const updateUrlTemplate = "{{ route('customer-management.update', ['id' => '__ID__']) }}";

    let isMobileCustKpiOpen = false;

    function syncGroupedFilterInputs() {
        const groupedSelect = document.getElementById('groupedCustomerFilter');
        const levelInput = document.getElementById('hiddenLevelFilter');
        const debtInput = document.getElementById('hiddenDebtFilter');
        if (!groupedSelect || !levelInput || !debtInput) return;

        const val = groupedSelect.value || '';
        levelInput.value = '';
        debtInput.value = '';

        if (val.startsWith('level:')) {
            levelInput.value = val.replace('level:', '');
        } else if (val.startsWith('debt:')) {
            debtInput.value = val.replace('debt:', '');
        }
    }

    function isMobileCustViewport() {
        return window.innerWidth <= 768;
    }

    function applyCustKpiViewportState() {
        const wrapper = document.getElementById('custKpiWrapper');
        const btn = document.getElementById('toggleCustKpiBtn');
        const label = document.getElementById('toggleCustKpiLabel');
        const icon = document.getElementById('toggleCustKpiIcon');
        const collapsedBar = document.getElementById('custKpiCollapsedBar');

        if (!isMobileCustViewport()) {
            wrapper?.classList.remove('is-open');
            collapsedBar?.classList.add('is-hidden');
            btn?.classList.remove('is-active');
            btn?.setAttribute('aria-expanded', 'true');
            if (label) label.innerText = 'Sembunyikan KPI';
            if (icon) icon.className = 'fa-solid fa-eye-slash';
            return;
        }

        wrapper?.classList.toggle('is-open', isMobileCustKpiOpen);
        collapsedBar?.classList.toggle('is-hidden', isMobileCustKpiOpen);
        btn?.classList.toggle('is-active', isMobileCustKpiOpen);
        btn?.setAttribute('aria-expanded', isMobileCustKpiOpen ? 'true' : 'false');
        if (label) label.innerText = isMobileCustKpiOpen ? 'Sembunyikan KPI' : 'Tampilkan KPI';
        if (icon) icon.className = isMobileCustKpiOpen ? 'fa-solid fa-eye-slash' : 'fa-solid fa-chart-pie';
    }

    function toggleCustKpiPanel() {
        if (!isMobileCustViewport()) return;
        isMobileCustKpiOpen = !isMobileCustKpiOpen;
        applyCustKpiViewportState();
    }

    window.addEventListener('resize', applyCustKpiViewportState);
    document.addEventListener('DOMContentLoaded', function () {
        applyCustKpiViewportState();
        syncGroupedFilterInputs();
    });

    function openAddCustomerModal() {
        if (addCustModal) addCustModal.style.display = 'flex';
    }
    function closeAddCustomerModal() {
        if (addCustModal) addCustModal.style.display = 'none';
    }
    function openEditCustomerModal(btn) {
        if (!btn || !editCustModal || !editCustForm) return;
        const id = btn.getAttribute('data-id');
        editCustForm.action = updateUrlTemplate.replace('__ID__', encodeURIComponent(id));
        document.getElementById('editCustName').value = btn.getAttribute('data-name') || '';
        document.getElementById('editCustEmail').value = btn.getAttribute('data-email') || '';
        document.getElementById('editCustPhone').value = btn.getAttribute('data-phone') || '';
        editCustModal.style.display = 'flex';
    }
    function closeEditCustomerModal() {
        if (editCustModal) editCustModal.style.display = 'none';
    }
    document.addEventListener('click', function (e) {
        if (e.target === addCustModal) closeAddCustomerModal();
        if (e.target === editCustModal) closeEditCustomerModal();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeAddCustomerModal();
            closeEditCustomerModal();
        }
    });
</script>
@endsection