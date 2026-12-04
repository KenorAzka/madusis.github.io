@extends('layouts.app')
@section('title', 'Madusis')

@section('styles')
<style>
    .emp-index-wrap {
        flex: 1;
        min-height: 0;
        height: 100%;
        width: 100%;
        padding: 18px 24px 22px;
        background: #f8fafc;
        display: flex;
        flex-direction: column;
        gap: 14px;
        box-sizing: border-box;
        overflow-y: auto;
        overflow-x: hidden;
        font-family: 'Poppins', sans-serif;
        -webkit-overflow-scrolling: touch;
    }
    .emp-index-wrap::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    .emp-index-wrap::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 999px;
    }
    .emp-index-wrap::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 999px;
    }
    .emp-index-wrap::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    .emp-index-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        flex-shrink: 0;
    }
    .emp-header-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    /* Tombol Toggle & Bar Ringkasan KPI: Disembunyikan di PC, Aktif di Mobile */
    .emp-kpi-toggle-btn {
        display: none;
    }
    .emp-kpi-collapsed-bar {
        display: none;
    }

    /* KPI Strip Bergaya Gradien */
    .emp-kpi-wrapper {
        display: block;
        flex-shrink: 0;
    }
    .kpi-showcase-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
    }
    @media (max-width: 820px) {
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
    .kpi-grad-indigo {
        background: linear-gradient(135deg, #5b6cf9 0%, #4653e5 100%);
    }
    .kpi-grad-emerald {
        background: linear-gradient(135deg, #0ea57e 0%, #047857 100%);
    }
    .kpi-grad-cyan {
        background: linear-gradient(135deg, #0694c7 0%, #0369a1 100%);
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

    .emp-table-card {
        flex: 1;
        min-height: 300px;
        min-width: 0;
        width: 100%;
        max-width: 100%;
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid var(--border-color, #e2e8f0);
        padding: 16px 18px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        display: flex;
        flex-direction: column;
        box-sizing: border-box;
    }
    .emp-table-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 12px;
        padding-bottom: 10px;
        border-bottom: 1px solid #f1f5f9;
        flex-shrink: 0;
    }
    .emp-filter-controls {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }
    .emp-desktop-filters {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .emp-mobile-dropdown-wrap {
        display: none;
    }

    .badge-admin {
        font-size: 10px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 999px;
        background: #e0f2fe;
        color: #0369a1;
        display: inline-block;
        white-space: nowrap;
    }
    .badge-cashier {
        font-size: 10px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 999px;
        background: #dcfce7;
        color: #15803d;
        display: inline-block;
        white-space: nowrap;
    }
    .emp-control {
        padding: 8px 12px;
        border-radius: 9px;
        border: 1px solid #cbd5e1;
        font-size: 12px;
        background: #f8fafc;
        color: #1e293b;
        outline: none;
        box-sizing: border-box;
        transition: all 0.18s ease;
    }
    .emp-control:focus {
        border-color: #1c2a3a;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(28, 42, 58, 0.08);
    }

    .emp-table-scroll {
        flex: 1;
        min-height: 0;
        overflow-y: auto;
        overflow-x: auto;
        border: 1px solid #f1f5f9;
        border-radius: 10px;
        -webkit-overflow-scrolling: touch;
    }
    .emp-table-scroll::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    .emp-table-scroll::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 999px;
    }
    .emp-table-scroll::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 999px;
    }
    .emp-table-scroll::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    /* Mobile Card View (<= 640px) */
    .emp-mobile-list {
        display: none;
    }
    .emp-mobile-card {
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
        gap: 8px;
        flex-shrink: 0;
    }
    .emp-mobile-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 8px;
        min-width: 0;
    }
    .emp-mobile-actions {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        padding-top: 4px;
        border-top: 1px solid #e2e8f0;
    }

    /* Modal Edit Akun & Password */
    .emp-modal-backdrop {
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
    .emp-modal-card {
        width: 100%;
        max-width: 460px;
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 20px 45px rgba(28, 42, 58, 0.25);
        overflow: hidden;
    }

    /* Mode Mobile (<= 768px): KPI disembunyikan default & tombol Hide/Show KPI muncul */
    @media (max-width: 768px) {
        .emp-index-wrap {
            padding: 10px 10px 16px;
            gap: 8px;
        }
        .emp-kpi-toggle-btn {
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
        .emp-kpi-toggle-btn.is-active {
            background: #1c2a3a;
            color: #ffffff;
            border-color: #1c2a3a;
        }
        .emp-kpi-collapsed-bar {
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
        .emp-kpi-collapsed-bar.is-hidden {
            display: none;
        }
        .emp-quick-stats {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 5px;
        }
        .emp-quick-chip {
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
        .emp-quick-chip strong {
            color: #0f172a;
            font-weight: 700;
        }

        .emp-kpi-wrapper {
            display: grid;
            grid-template-rows: 0fr;
            opacity: 0;
            margin-top: -8px;
            pointer-events: none;
            transition: grid-template-rows 0.3s cubic-bezier(0.16, 1, 0.3, 1),
                        opacity 0.22s ease,
                        margin-top 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .emp-kpi-wrapper.is-open {
            grid-template-rows: 1fr;
            opacity: 1;
            margin-top: 0;
            pointer-events: auto;
        }
        .emp-kpi-inner {
            overflow: hidden;
        }

        .emp-table-card {
            padding: 12px 14px;
            border-radius: 12px;
        }
    }

    /* Khusus Mobile (<= 640px): Sembunyikan filter desktop, tampilkan dropdown scrollable mobile & kartu list */
    @media (max-width: 640px) {
        .emp-index-header > div:first-child {
            width: 100%;
        }
        .emp-header-actions {
            width: 100%;
        }
        .emp-kpi-toggle-btn,
        .emp-header-actions a {
            flex: 1 1 130px;
        }

        .emp-filter-controls {
            width: 100%;
        }
        .emp-filter-controls > div:first-child {
            width: 100%;
        }

        .emp-desktop-filters {
            display: none;
        }
        .emp-mobile-dropdown-wrap {
            position: relative;
            display: block;
            width: 100%;
            min-width: 0;
        }
        .emp-mobile-dd-trigger {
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
        .emp-mobile-dd-menu {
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
            max-height: 190px;
            overflow-y: auto;
            overflow-x: hidden;
            -webkit-overflow-scrolling: touch;
            padding: 4px 0;
        }
        .emp-mobile-dd-menu.is-open {
            display: block;
        }
        .emp-mobile-dd-group {
            padding: 5px 10px 3px;
            font-size: 9.5px;
            font-weight: 700;
            text-transform: uppercase;
            color: #64748b;
            background: #f8fafc;
            border-top: 1px solid #f1f5f9;
            border-bottom: 1px solid #f1f5f9;
        }
        .emp-mobile-dd-group:first-child {
            border-top: none;
        }
        .emp-mobile-dd-item {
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
        .emp-mobile-dd-item:hover,
        .emp-mobile-dd-item.is-selected {
            background: #e0f2fe;
            color: #0369a1;
            font-weight: 700;
        }

        .emp-table-scroll {
            display: none;
        }
        .emp-mobile-list {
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
</style>
@endsection

@section('content')
@php
    $empCollection = collect($employees ?? [])
        ->filter(fn($emp) => is_object($emp) || is_array($emp))
        ->values();
    $totalStaff = $empCollection->count();
    $totalAdmin = $empCollection->filter(fn($emp) => strtolower((string) data_get($emp, 'role', '')) === 'admin')->count();
    $totalCashier = $empCollection->filter(fn($emp) => strtolower((string) data_get($emp, 'role', '')) === 'cashier')->count();

    $roleOptions = [
        ''        => 'Semua Role',
        'admin'   => 'ADMIN',
        'cashier' => 'CASHIER',
    ];

    $empPayload = $empCollection->mapWithKeys(function ($emp) {
        $empId = data_get($emp, 'id');
        return [
            $empId => [
                'id'    => $empId,
                'name'  => data_get($emp, 'name', ''),
                'email' => data_get($emp, 'email', ''),
                'role'  => data_get($emp, 'role', 'cashier'),
            ],
        ];
    })->all();
@endphp

<div class="emp-index-wrap" id="empIndexRoot" data-employees="{{ json_encode($empPayload) }}">
    <!-- Header -->
    <div class="emp-index-header">
        <div>
            <h2 style="font-size: 20px; font-weight: 800; color: #1e293b; margin: 0;">Manajemen Karyawan</h2>
            <p style="font-size: 11.5px; color: #64748b; margin: 3px 0 0 0;">
                Pantau, perbarui email &amp; kata sandi, serta kelola akun staf admin dan kasir toko.
            </p>
        </div>
        <div class="emp-header-actions">
            <!-- Tombol ini hanya muncul di mode mobile (<= 768px) -->
            <button type="button" class="emp-kpi-toggle-btn" id="toggleEmpKpiBtn" onclick="toggleEmpKpiPanel()" aria-expanded="false" aria-controls="empKpiWrapper">
                <i class="fa-solid fa-chart-pie" id="toggleEmpKpiIcon"></i>
                <span id="toggleEmpKpiLabel">Tampilkan KPI</span>
            </button>

            <a href="{{ route('owner.employees.create') }}"
                style="background: linear-gradient(135deg, #1c2a3a 0%, #0284c7 100%); color: #fff; text-decoration: none; padding: 10px 16px; border-radius: 10px; font-size: 11.5px; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; gap: 7px; white-space: nowrap; box-shadow: 0 4px 12px rgba(28, 42, 58, 0.14);">
                <i class="fa-solid fa-user-plus"></i> Tambah Karyawan
            </a>
        </div>
    </div>

    <!-- Bar Ringkasan Cepat Saat KPI Disembunyikan di Mobile -->
    <div class="emp-kpi-collapsed-bar" id="empKpiCollapsedBar">
        <div class="emp-quick-stats">
            <span class="emp-quick-chip">
                <i class="fa-solid fa-users" style="color: #4653e5;"></i>
                Total: <strong>{{ $totalStaff }}</strong>
            </span>
            <span class="emp-quick-chip">
                <i class="fa-solid fa-user-shield" style="color: #0369a1;"></i>
                Admin: <strong>{{ $totalAdmin }}</strong>
            </span>
            <span class="emp-quick-chip">
                <i class="fa-solid fa-cash-register" style="color: #047857;"></i>
                Cashier: <strong>{{ $totalCashier }}</strong>
            </span>
        </div>
        <span style="font-size: 10px; color: #64748b;">
            KPI disembunyikan &bull; Klik <strong>Tampilkan KPI</strong>
        </span>
    </div>

    <!-- Panel KPI: Selalu tampil di PC, bisa di-toggle di Mobile -->
    <div class="emp-kpi-wrapper" id="empKpiWrapper">
        <div class="emp-kpi-inner">
            <div class="kpi-showcase-grid">
                <div class="kpi-gradient-card kpi-grad-indigo">
                    <div class="kpi-card-top">
                        <span class="kpi-mini-icon"><i class="fa-solid fa-users"></i></span>
                        <span class="kpi-card-label">Total Staf</span>
                    </div>
                    <div class="kpi-card-value">{{ $totalStaff }} Orang</div>
                    <div class="kpi-card-sub">Seluruh akun staf terdaftar</div>
                    <i class="fa-solid fa-users kpi-watermark-icon"></i>
                </div>

                <div class="kpi-gradient-card kpi-grad-cyan">
                    <div class="kpi-card-top">
                        <span class="kpi-mini-icon"><i class="fa-solid fa-user-shield"></i></span>
                        <span class="kpi-card-label">Role Admin</span>
                    </div>
                    <div class="kpi-card-value">{{ $totalAdmin }} Akun</div>
                    <div class="kpi-card-sub">Pengelola stok &amp; katalog</div>
                    <i class="fa-solid fa-user-shield kpi-watermark-icon"></i>
                </div>

                <div class="kpi-gradient-card kpi-grad-emerald">
                    <div class="kpi-card-top">
                        <span class="kpi-mini-icon"><i class="fa-solid fa-cash-register"></i></span>
                        <span class="kpi-card-label">Role Cashier</span>
                    </div>
                    <div class="kpi-card-value">{{ $totalCashier }} Akun</div>
                    <div class="kpi-card-sub">&#8599; Operasional kasir &amp; POS</div>
                    <i class="fa-solid fa-cash-register kpi-watermark-icon"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel & Kartu Daftar Karyawan -->
    <div class="emp-table-card">
        <div class="emp-table-head">
            <div style="display: flex; align-items: center; gap: 9px;">
                <i class="fa-solid fa-id-badge" style="color: #0284c7; font-size: 16px;"></i>
                <h3 style="font-size: 14px; font-weight: 700; color: #1e293b; margin: 0;">Daftar Staf Aktif</h3>
            </div>

            <div class="emp-filter-controls">
                <div style="min-width: 190px;">
                    <input type="text" id="empSearchInput" onkeyup="filterEmpTable()" placeholder="Cari nama atau email..."
                        class="emp-control" style="width: 210px; max-width: 100%;">
                </div>

                <!-- Filter Role Desktop -->
                <div class="emp-desktop-filters">
                    <select id="empRoleFilter" onchange="filterEmpTable()" class="emp-control" style="width: 145px;">
                        @foreach($roleOptions as $rKey => $rLabel)
                            <option value="{{ $rKey }}">{{ $rLabel }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Dropdown Scrollable Khusus Mobile (<= 640px) -->
                <div class="emp-mobile-dropdown-wrap" id="empMobileDropdownWrap">
                    <button type="button" class="emp-mobile-dd-trigger" id="empMobileDdTrigger" onclick="toggleEmpMobileDropdown(event)" aria-expanded="false">
                        <span id="empMobileDdLabel">Semua Role</span>
                        <i class="fa-solid fa-chevron-down" id="empMobileDdChevron" style="font-size: 10px; color: #64748b;"></i>
                    </button>
                    <div class="emp-mobile-dd-menu" id="empMobileDdMenu" role="listbox">
                        <div class="emp-mobile-dd-group">Filter Jabatan / Role</div>
                        @foreach($roleOptions as $rKey => $rLabel)
                            <button type="button"
                                class="emp-mobile-dd-item {{ $rKey === '' ? 'is-selected' : '' }}"
                                data-role="{{ $rKey }}"
                                data-label="{{ $rLabel }}"
                                onclick="selectEmpMobileRole(this)">
                                <span>{{ $rLabel }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="emp-table-scroll">
            <table style="width: 100%; min-width: 600px; border-collapse: collapse; font-size: 12px;" id="empIndexTable">
                <thead>
                    <tr style="background: #f1f5f9; text-align: left; color: #475569; position: sticky; top: 0; z-index: 5;">
                        <th style="padding: 11px 12px;">Nama Lengkap</th>
                        <th style="padding: 11px 12px;">Email / Username</th>
                        <th style="padding: 11px 12px;">Jabatan / Role</th>
                        <th style="padding: 11px 12px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($empCollection as $emp)
                    @php
                        $empId = data_get($emp, 'id');
                        $empName = (string) data_get($emp, 'name', '');
                        $empEmail = (string) data_get($emp, 'email', '');
                        $empRole = strtolower((string) data_get($emp, 'role', 'cashier'));
                    @endphp
                    <tr class="emp-index-row"
                        data-name="{{ strtolower($empName) }}"
                        data-email="{{ strtolower($empEmail) }}"
                        data-role="{{ $empRole }}"
                        style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 11px 12px; font-weight: 700; color: #1e293b;">{{ $empName }}</td>
                        <td style="padding: 11px 12px; color: #475569;">{{ $empEmail }}</td>
                        <td style="padding: 11px 12px; white-space: nowrap;">
                            @if($empRole === 'admin')
                                <span class="badge-admin">ADMIN</span>
                            @else
                                <span class="badge-cashier">CASHIER</span>
                            @endif
                        </td>
                        <td style="padding: 11px 12px; text-align: center; white-space: nowrap;">
                            <div style="display: inline-flex; gap: 6px; align-items: center; justify-content: center; flex-wrap: wrap;">
                                <button type="button" onclick="openEmpEditModal('{{ $empId }}')" style="background: #1c2a3a; color: #ffffff; padding: 6px 14px; border: none; border-radius: 7px; cursor: pointer; font-size: 11px; font-weight: 600; display: inline-flex; align-items: center; gap: 5px;">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit / Password
                                </button>
                                <form action="{{ route('owner.employees.destroy', $empId) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus karyawan {{ $empName }}?');" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; padding: 6px 10px; border-radius: 7px; cursor: pointer; font-size: 11px; font-weight: 600; display: inline-flex; align-items: center; gap: 5px;">
                                        <i class="fa-solid fa-trash-can"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 36px; color: #64748b;">
                            <i class="fa-solid fa-users-slash" style="font-size: 28px; margin-bottom: 8px; display: block; color: #94a3b8;"></i>
                            Belum ada data karyawan terdaftar.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Kartu Ringkas Karyawan (HP <= 640px) -->
        <div class="emp-mobile-list" id="empMobileList">
            @forelse($empCollection as $emp)
            @php
                $empId = data_get($emp, 'id');
                $empName = (string) data_get($emp, 'name', '');
                $empEmail = (string) data_get($emp, 'email', '');
                $empRole = strtolower((string) data_get($emp, 'role', 'cashier'));
            @endphp
            <div class="emp-mobile-card emp-index-mobile-row"
                data-name="{{ strtolower($empName) }}"
                data-email="{{ strtolower($empEmail) }}"
                data-role="{{ $empRole }}">
                <div class="emp-mobile-top">
                    <div style="min-width: 0;">
                        <div style="font-size: 12.5px; font-weight: 800; color: #0f172a; overflow-wrap: anywhere;">
                            {{ $empName }}
                        </div>
                        <div style="font-size: 11px; color: #475569; overflow-wrap: anywhere;">
                            {{ $empEmail }}
                        </div>
                    </div>
                    @if($empRole === 'admin')
                        <span class="badge-admin">ADMIN</span>
                    @else
                        <span class="badge-cashier">CASHIER</span>
                    @endif
                </div>

                <div class="emp-mobile-actions">
                    <button type="button" onclick="openEmpEditModal('{{ $empId }}')" style="flex: 1; background: #1c2a3a; color: #ffffff; padding: 7px 10px; border: none; border-radius: 7px; cursor: pointer; font-size: 11px; font-weight: 600; display: inline-flex; align-items: center; justify-content: center; gap: 5px;">
                        <i class="fa-solid fa-pen-to-square"></i> Edit / Password
                    </button>
                    <form action="{{ route('owner.employees.destroy', $empId) }}" method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus karyawan {{ $empName }}?');" style="display: inline-flex;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; padding: 7px 12px; border-radius: 7px; cursor: pointer; font-size: 11px; font-weight: 600; display: inline-flex; align-items: center; justify-content: center; gap: 5px;">
                            <i class="fa-solid fa-trash-can"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div style="text-align: center; padding: 24px; color: #64748b; font-size: 12px;">
                <i class="fa-solid fa-users-slash" style="font-size: 22px; margin-bottom: 6px; display: block; color: #94a3b8;"></i>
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
        <div style="background: #1c2a3a; color: #ffffff; padding: 14px 20px; display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-user-gear"></i>
                <h5 style="font-size: 13px; font-weight: 700; margin: 0;">Edit Email, Jabatan &amp; Password</h5>
            </div>
            <button type="button" onclick="closeEmpEditModal()" style="background: none; border: none; color: #cbd5e1; font-size: 16px; cursor: pointer;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form id="empEditForm" method="POST" action="">
            @csrf
            @method('PUT')
            <div style="padding: 20px; display: flex; flex-direction: column; gap: 14px;">
                <div>
                    <label style="display: block; font-size: 11px; font-weight: 700; color: #475569; margin-bottom: 5px;">Nama Lengkap</label>
                    <input type="text" name="name" id="empEditName" required class="emp-control" style="width: 100%;">
                </div>
                <div>
                    <label style="display: block; font-size: 11px; font-weight: 700; color: #475569; margin-bottom: 5px;">Email / Username</label>
                    <input type="email" name="email" id="empEditEmail" required class="emp-control" style="width: 100%;">
                </div>
                <div>
                    <label style="display: block; font-size: 11px; font-weight: 700; color: #475569; margin-bottom: 5px;">Jabatan / Role</label>
                    <select name="role" id="empEditRole" required class="emp-control" style="width: 100%;">
                        <option value="admin">Admin (Kelola Produk)</option>
                        <option value="cashier">Kasir (POS Transaksi)</option>
                    </select>
                </div>
                <div style="border-top: 1px dashed #cbd5e1; padding-top: 12px; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px;">
                    <div>
                        <label style="display: block; font-size: 11px; font-weight: 700; color: #475569; margin-bottom: 5px;">Password Baru</label>
                        <input type="password" name="password" id="empEditPassword" minlength="6" placeholder="Kosongkan jika tetap" class="emp-control" style="width: 100%;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 11px; font-weight: 700; color: #475569; margin-bottom: 5px;">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" id="empEditPasswordConfirm" minlength="6" placeholder="Ulangi password baru" class="emp-control" style="width: 100%;">
                    </div>
                </div>
            </div>
            <div style="padding: 12px 20px; background: #f8fafc; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="closeEmpEditModal()"
                    style="padding: 8px 14px; background: #e2e8f0; color: #334155; border: none; border-radius: 8px; font-size: 12px; font-weight: 600; cursor: pointer;">
                    Batal
                </button>
                <button type="submit"
                    style="padding: 8px 16px; background: #1c2a3a; color: #ffffff; border: none; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer;">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let isMobileEmpKpiOpen = false;

    function isMobileEmpViewport() {
        return window.innerWidth <= 768;
    }

    function applyEmpKpiViewportState() {
        const wrapper = document.getElementById('empKpiWrapper');
        const btn = document.getElementById('toggleEmpKpiBtn');
        const label = document.getElementById('toggleEmpKpiLabel');
        const icon = document.getElementById('toggleEmpKpiIcon');
        const collapsedBar = document.getElementById('empKpiCollapsedBar');

        if (!isMobileEmpViewport()) {
            wrapper?.classList.remove('is-open');
            collapsedBar?.classList.add('is-hidden');
            btn?.classList.remove('is-active');
            btn?.setAttribute('aria-expanded', 'true');
            if (label) label.innerText = 'Hide KPI';
            if (icon) icon.className = 'fa-solid fa-eye-slash';
            return;
        }

        wrapper?.classList.toggle('is-open', isMobileEmpKpiOpen);
        collapsedBar?.classList.toggle('is-hidden', isMobileEmpKpiOpen);
        btn?.classList.toggle('is-active', isMobileEmpKpiOpen);
        btn?.setAttribute('aria-expanded', isMobileEmpKpiOpen ? 'true' : 'false');
        if (label) label.innerText = isMobileEmpKpiOpen ? 'Hide KPI' : 'Tampilkan KPI';
        if (icon) icon.className = isMobileEmpKpiOpen ? 'fa-solid fa-eye-slash' : 'fa-solid fa-chart-pie';
    }

    function toggleEmpKpiPanel() {
        if (!isMobileEmpViewport()) return;
        isMobileEmpKpiOpen = !isMobileEmpKpiOpen;
        applyEmpKpiViewportState();
    }

    function toggleEmpMobileDropdown(e) {
        if (e) e.stopPropagation();
        const menu = document.getElementById('empMobileDdMenu');
        const trigger = document.getElementById('empMobileDdTrigger');
        const chevron = document.getElementById('empMobileDdChevron');
        if (!menu) return;

        const willOpen = !menu.classList.contains('is-open');
        menu.classList.toggle('is-open', willOpen);
        trigger?.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        if (chevron) {
            chevron.className = willOpen ? 'fa-solid fa-chevron-up' : 'fa-solid fa-chevron-down';
        }
    }

    function closeEmpMobileDropdown() {
        const menu = document.getElementById('empMobileDdMenu');
        const trigger = document.getElementById('empMobileDdTrigger');
        const chevron = document.getElementById('empMobileDdChevron');
        menu?.classList.remove('is-open');
        trigger?.setAttribute('aria-expanded', 'false');
        if (chevron) chevron.className = 'fa-solid fa-chevron-down';
    }

    function selectEmpMobileRole(btn) {
        if (!btn) return;
        const roleVal = btn.getAttribute('data-role') ?? '';
        const labelText = btn.getAttribute('data-label') || 'Semua Role';
        const roleSelect = document.getElementById('empRoleFilter');
        const ddLabel = document.getElementById('empMobileDdLabel');

        if (roleSelect) roleSelect.value = roleVal;
        if (ddLabel) ddLabel.textContent = labelText;

        document.querySelectorAll('#empMobileDdMenu .emp-mobile-dd-item').forEach(item => {
            item.classList.toggle('is-selected', item === btn);
        });

        closeEmpMobileDropdown();
        filterEmpTable();
    }

    document.addEventListener('click', function (e) {
        const ddWrap = document.getElementById('empMobileDropdownWrap');
        if (ddWrap && !ddWrap.contains(e.target)) {
            closeEmpMobileDropdown();
        }
    });

    window.addEventListener('resize', function () {
        applyEmpKpiViewportState();
    });

    const empIndexRootEl = document.getElementById('empIndexRoot');
    const empIndexDataMap = empIndexRootEl
        ? JSON.parse(empIndexRootEl.getAttribute('data-employees') || '{}')
        : {};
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
        modal.style.display = 'flex';
    }

    function closeEmpEditModal() {
        const modal = document.getElementById('empEditModal');
        if (modal) modal.style.display = 'none';
    }

    function filterEmpTable() {
        const keyword = (document.getElementById('empSearchInput')?.value || '').toLowerCase().trim();
        const roleVal = (document.getElementById('empRoleFilter')?.value || '').toLowerCase().trim();
        const items = document.querySelectorAll('#empIndexTable tbody tr.emp-index-row, #empMobileList .emp-index-mobile-row');

        items.forEach(item => {
            const name = item.getAttribute('data-name') || '';
            const email = item.getAttribute('data-email') || '';
            const role = item.getAttribute('data-role') || '';
            const matchSearch = !keyword || name.includes(keyword) || email.includes(keyword);
            const matchRole = !roleVal || role === roleVal;
            item.style.display = (matchSearch && matchRole) ? '' : 'none';
        });
    }

    document.addEventListener('click', function (e) {
        const modal = document.getElementById('empEditModal');
        if (modal && e.target === modal) {
            closeEmpEditModal();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeEmpEditModal();
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        applyEmpKpiViewportState();
    });
</script>
@endsection