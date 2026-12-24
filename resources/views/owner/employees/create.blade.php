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
    @keyframes empCreateToastIn {
        from { opacity: 0; transform: translateX(36px) scale(0.97); }
        to   { opacity: 1; transform: translateX(0) scale(1); }
    }

    .emp-create-wrap {
        flex: 1;
        min-height: 0;
        height: 100%;
        width: 100%;
        padding: 18px 24px 22px;
        overflow-y: auto;
        overflow-x: hidden;
        background: transparent;
        display: flex;
        flex-direction: column;
        gap: 14px;
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
        color: var(--mds-text);
        -webkit-overflow-scrolling: touch;
        scrollbar-width: thin;
        scrollbar-color: rgba(148, 163, 184, 0.55) transparent;
    }
    html[data-theme="dark"] .emp-create-wrap,
    html.dark .emp-create-wrap,
    body.dark .emp-create-wrap,
    body.dark-mode .emp-create-wrap {
        scrollbar-color: rgba(148, 163, 184, 0.36) transparent;
    }
    .emp-create-wrap::-webkit-scrollbar,
    .emp-staff-scroll::-webkit-scrollbar { width: 7px; height: 7px; }
    .emp-create-wrap::-webkit-scrollbar-track,
    .emp-staff-scroll::-webkit-scrollbar-track { background: transparent; }
    .emp-create-wrap::-webkit-scrollbar-thumb,
    .emp-staff-scroll::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.55); border-radius: 999px; }
    .emp-create-wrap::-webkit-scrollbar-thumb:hover,
    .emp-staff-scroll::-webkit-scrollbar-thumb:hover { background: rgba(100, 116, 139, 0.75); }
    html[data-theme="dark"] .emp-create-wrap::-webkit-scrollbar-thumb,
    html[data-theme="dark"] .emp-staff-scroll::-webkit-scrollbar-thumb,
    html.dark .emp-create-wrap::-webkit-scrollbar-thumb,
    body.dark .emp-create-wrap::-webkit-scrollbar-thumb,
    body.dark-mode .emp-create-wrap::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.36); }

    /* Header */
    .emp-create-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        width: 100%;
        flex-shrink: 0;
        animation: mdsFadeUp 0.36s cubic-bezier(0.22, 1, 0.36, 1) both;
    }
    .emp-create-actions { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; }
    .emp-back-btn {
        background: var(--mds-surface);
        color: var(--mds-navy);
        border: 1px solid var(--mds-border);
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: transform 0.18s ease, border-color 0.18s ease, background 0.18s ease, color 0.18s ease;
        flex-shrink: 0;
        box-shadow: var(--mds-card-shadow);
    }
    .emp-back-btn:hover {
        background: linear-gradient(135deg, #1c2a3a 0%, var(--mds-blue) 100%);
        color: #ffffff;
        border-color: transparent;
        transform: translateX(-2px);
    }
    .emp-title { font-size: 20px; font-weight: 800; color: var(--mds-navy); margin: 0; letter-spacing: -0.02em; line-height: 1.2; }
    .emp-subtitle { font-size: 11.5px; color: var(--mds-muted); margin: 3px 0 0; }

    .emp-drawer-btn {
        font-size: 11.5px; font-weight: 700; color: var(--mds-navy); padding: 9px 14px;
        border-radius: 11px; border: 1px solid var(--mds-border); background: var(--mds-surface);
        cursor: pointer; display: inline-flex; align-items: center; gap: 6px; white-space: nowrap;
        font-family: inherit; box-shadow: var(--mds-card-shadow);
        transition: transform 0.18s ease, border-color 0.18s ease, background 0.18s ease, color 0.18s ease;
    }
    .emp-drawer-btn:hover,
    .emp-drawer-btn[aria-expanded="true"] {
        border-color: var(--mds-blue);
        color: var(--mds-blue-dark);
        transform: translateY(-1px);
    }

    .emp-info-toggle-btn,
    .emp-info-collapsed-bar { display: none; }
    .emp-info-wrapper {
        display: block;
        flex-shrink: 0;
        animation: mdsFadeUp 0.42s cubic-bezier(0.22, 1, 0.36, 1) 0.05s both;
    }

    .emp-create-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 16px;
        align-items: start;
        width: 100%;
        flex-shrink: 0;
        animation: mdsFadeUp 0.48s cubic-bezier(0.22, 1, 0.36, 1) 0.08s both;
    }
    .emp-create-layout.has-drawer {
        grid-template-columns: minmax(0, 1.15fr) minmax(300px, 0.85fr);
    }
    @media (max-width: 980px) {
        .emp-create-layout.has-drawer { grid-template-columns: minmax(0, 1fr); }
    }

    .emp-create-card {
        background: var(--mds-surface);
        border-radius: 16px;
        border: 1px solid var(--mds-border);
        padding: 20px 22px;
        box-shadow: var(--mds-panel-shadow);
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .emp-create-card:hover { transform: translateY(-1px); }

    .emp-side-card {
        background: var(--mds-surface);
        border-radius: 16px;
        border: 1px solid var(--mds-border);
        padding: 18px 20px;
        box-shadow: var(--mds-panel-shadow);
        display: none;
        flex-direction: column;
        gap: 12px;
        min-width: 0;
        box-sizing: border-box;
    }
    .emp-side-card.is-open { display: flex; }

    .emp-mobile-drawer-backdrop { display: none; }

    .emp-staff-item {
        display: flex; align-items: center; justify-content: space-between; gap: 10px;
        padding: 10px 12px; border-radius: 12px; background: var(--mds-surface-2);
        border: 1px solid var(--mds-border); min-width: 0;
        transition: transform 0.16s ease, border-color 0.16s ease;
    }
    .emp-staff-item:hover { transform: translateX(2px); border-color: rgba(56, 189, 248, 0.45); }

    .badge-role-admin {
        font-size: 10px; font-weight: 700; padding: 3px 9px; border-radius: 999px;
        background: var(--mds-blue-soft); color: var(--mds-blue-dark); white-space: nowrap; flex-shrink: 0;
    }
    .badge-role-cashier {
        font-size: 10px; font-weight: 700; padding: 3px 9px; border-radius: 999px;
        background: rgba(16, 185, 129, 0.16); color: #15803d; white-space: nowrap; flex-shrink: 0;
    }
    html[data-theme="dark"] .badge-role-cashier,
    html.dark .badge-role-cashier,
    body.dark .badge-role-cashier,
    body.dark-mode .badge-role-cashier { color: #6ee7b7; }

    .emp-form-grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
    @media (max-width: 720px) { .emp-form-grid-2 { grid-template-columns: minmax(0, 1fr); } }

    .emp-label { display: block; font-size: 12px; font-weight: 700; color: var(--mds-muted); margin-bottom: 6px; }
    .emp-field {
        width: 100%; padding: 10px 12px; border-radius: 10px; border: 1px solid var(--mds-border);
        font-size: 12px; background: var(--mds-surface-2); color: var(--mds-text);
        outline: none; box-sizing: border-box; font-family: inherit; transition: all 0.18s ease;
    }
    .emp-field:focus {
        border-color: var(--mds-blue); background: var(--mds-surface);
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
    }

    .emp-mobile-role-wrap { display: none; }
    .emp-password-wrap { position: relative; display: flex; align-items: center; }
    .emp-password-wrap .emp-field { padding-right: 38px; }
    .emp-toggle-pw {
        position: absolute; right: 8px; top: 50%; transform: translateY(-50%);
        background: none; border: none; color: var(--mds-muted); cursor: pointer;
        padding: 4px 6px; font-size: 13px; display: inline-flex; align-items: center; justify-content: center;
        transition: color 0.15s ease;
    }
    .emp-toggle-pw:hover { color: var(--mds-blue); }

    .emp-role-hint {
        padding: 12px 16px; border-radius: 14px; background: var(--mds-surface);
        border: 1px solid var(--mds-border); border-left: 3px solid var(--mds-blue);
        font-size: 11.5px; color: var(--mds-muted); display: flex; flex-direction: column; gap: 4px;
        box-shadow: var(--mds-card-shadow);
    }
    .emp-role-hint strong { color: var(--mds-navy); }

    .emp-btn-cancel {
        background: var(--mds-surface-2); color: var(--mds-navy); border: 1px solid var(--mds-border);
        text-decoration: none; padding: 10px 20px; border-radius: 11px; font-size: 12px; font-weight: 600;
        display: inline-flex; align-items: center; justify-content: center;
        transition: all 0.16s ease;
    }
    .emp-btn-cancel:hover { border-color: rgba(148, 163, 184, 0.65); transform: translateY(-1px); }

    .emp-btn-submit {
        background: linear-gradient(135deg, #1c2a3a 0%, var(--mds-blue) 100%);
        color: #ffffff; border: none; padding: 10px 24px; border-radius: 11px;
        font-size: 12px; font-weight: 700; cursor: pointer;
        display: inline-flex; align-items: center; justify-content: center; gap: 7px;
        font-family: inherit; box-shadow: 0 8px 18px rgba(2, 132, 199, 0.24);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .emp-btn-submit:hover { transform: translateY(-1.5px); box-shadow: 0 12px 24px rgba(2, 132, 199, 0.32); }

    /* Toast Error */
    .emp-toast-container {
        position: fixed; top: 20px; right: 20px; z-index: 100000;
        display: flex; flex-direction: column; gap: 10px; max-width: 390px;
        width: calc(100% - 40px); pointer-events: none;
    }
    .emp-toast-error {
        pointer-events: auto; display: flex; align-items: flex-start; justify-content: space-between;
        gap: 12px; padding: 13px 16px; border-radius: 14px; font-size: 12px;
        background: var(--mds-surface); border: 1px solid rgba(239, 68, 68, 0.35);
        border-left: 4px solid #dc2626; color: #b91c1c;
        box-shadow: 0 14px 30px rgba(15, 23, 42, 0.22);
        animation: empCreateToastIn 0.32s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        transition: opacity 0.25s ease, transform 0.25s ease;
    }
    html[data-theme="dark"] .emp-toast-error,
    html.dark .emp-toast-error,
    body.dark .emp-toast-error,
    body.dark-mode .emp-toast-error { color: #fca5a5; }
    .emp-toast-error.is-hiding { opacity: 0; transform: translateX(28px); }

    @media (max-width: 768px) {
        .emp-create-wrap { padding: 10px 10px 16px; gap: 8px; }
        .emp-info-toggle-btn {
            background: var(--mds-surface); color: var(--mds-navy); border: 1px solid var(--mds-border);
            padding: 8px 12px; border-radius: 10px; font-size: 11px; font-weight: 700; cursor: pointer;
            display: inline-flex; align-items: center; justify-content: center; gap: 6px; white-space: nowrap;
        }
        .emp-info-toggle-btn.is-active { background: #1c2a3a; color: #ffffff; border-color: #1c2a3a; }
        .emp-info-collapsed-bar {
            display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 6px;
            background: var(--mds-surface); border: 1px dashed var(--mds-border);
            border-radius: 12px; padding: 8px 10px; flex-shrink: 0;
        }
        .emp-info-collapsed-bar.is-hidden { display: none; }
        .emp-quick-chips { display: flex; align-items: center; flex-wrap: wrap; gap: 5px; }
        .emp-quick-chip {
            font-size: 10px; font-weight: 600; color: var(--mds-muted);
            background: var(--mds-surface-2); border: 1px solid var(--mds-border);
            padding: 3px 8px; border-radius: 999px; display: inline-flex; align-items: center; gap: 4px;
        }
        .emp-info-wrapper {
            display: grid; grid-template-rows: 0fr; opacity: 0; margin-top: -8px; pointer-events: none;
            transition: grid-template-rows 0.28s ease, opacity 0.22s ease, margin-top 0.28s ease;
        }
        .emp-info-wrapper.is-open { grid-template-rows: 1fr; opacity: 1; margin-top: 0; pointer-events: auto; }
        .emp-info-inner { overflow: hidden; }
        .emp-create-layout, .emp-create-layout.has-drawer { grid-template-columns: minmax(0, 1fr); }

        .emp-mobile-drawer-backdrop {
            display: block; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.52);
            backdrop-filter: blur(4px); z-index: 9980; opacity: 0; pointer-events: none;
            transition: opacity 0.28s ease;
        }
        .emp-mobile-drawer-backdrop.is-open { opacity: 1; pointer-events: auto; }

        .emp-side-card, .emp-side-card.is-open {
            display: flex; position: fixed; top: 0; right: 0; bottom: 0;
            width: min(86vw, 360px); max-width: 100%; height: 100dvh;
            border-radius: 18px 0 0 18px; border-right: none; z-index: 9990; padding: 18px 16px;
            box-shadow: -14px 0 36px rgba(15, 23, 42, 0.28);
            transform: translateX(100%); visibility: hidden; pointer-events: none;
            transition: transform 0.34s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.34s ease;
        }
        .emp-side-card.is-open { transform: translateX(0); visibility: visible; pointer-events: auto; }
        .emp-side-card .emp-staff-scroll { flex: 1; min-height: 0; max-height: none !important; overflow-y: auto; }
        .emp-create-card { padding: 14px; border-radius: 14px; }
    }

    @media (max-width: 640px) {
        .emp-create-header > div:first-child, .emp-create-actions { width: 100%; }
        .emp-info-toggle-btn, #toggleStaffDrawerBtn { flex: 1 1 130px; justify-content: center; }
        #empRole.emp-field { display: none; }
        .emp-mobile-role-wrap { position: relative; display: block; width: 100%; min-width: 0; }
        .emp-mobile-role-trigger {
            width: 100%; padding: 10px 12px; border-radius: 10px;
            border: 1px solid var(--mds-border); background: var(--mds-surface-2);
            color: var(--mds-navy); font-size: 12px; font-weight: 600;
            display: flex; align-items: center; justify-content: space-between; gap: 8px; cursor: pointer;
        }
        .emp-mobile-role-menu {
            display: none; position: absolute; top: calc(100% + 4px); left: 0; right: 0; z-index: 90;
            background: var(--mds-surface); border: 1px solid var(--mds-border); border-radius: 12px;
            box-shadow: 0 14px 28px rgba(15, 23, 42, 0.22); max-height: 170px; overflow-y: auto; padding: 4px 0;
        }
        .emp-mobile-role-menu.is-open { display: block; }
        .emp-mobile-role-item {
            width: 100%; border: none; background: transparent; text-align: left;
            padding: 9px 12px; font-size: 12px; color: var(--mds-text); cursor: pointer; display: block;
        }
        .emp-mobile-role-item:hover, .emp-mobile-role-item.is-selected {
            background: var(--mds-blue-soft); color: var(--mds-blue-dark); font-weight: 700;
        }
    }
</style>
@endsection

@section('content')
@php
    $staffList = collect($employees ?? [])->filter(fn($emp) => is_object($emp) || is_array($emp))->values();
    $oldRole = (string) old('role', '');
    $roleChoices = [
        ''        => 'Pilih Jabatan',
        'admin'   => 'Admin (Kelola Produk & Stok)',
        'cashier' => 'Kasir (POS Transaksi & Bon)',
    ];
    $activeRoleLabel = $roleChoices[$oldRole] ?? 'Pilih Jabatan';
@endphp

@if($errors->any())
<div class="emp-toast-container" id="empCreateToastContainer">
    <div class="emp-toast-error" role="alert">
        <div style="display: flex; align-items: flex-start; gap: 9px;">
            <i class="fa-solid fa-circle-exclamation" style="color: #dc2626; font-size: 15px; margin-top: 1px;"></i>
            <div>
                <div style="font-weight: 700;">Periksa Input Karyawan</div>
                <ul style="margin: 4px 0 0 16px; padding: 0;">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        <button type="button" onclick="dismissCreateToast(this.parentElement)" style="background: none; border: none; color: var(--mds-muted); cursor: pointer; font-size: 14px; padding: 0;" aria-label="Tutup">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
</div>
@endif

<div class="emp-create-wrap" data-staff-count="{{ $staffList->count() }}">
    <div class="emp-create-header">
        <div style="display: flex; gap: 12px; align-items: center;">
            <a href="{{ route('owner.employees.index') }}" class="emp-back-btn" title="Kembali ke Daftar Karyawan">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div>
                <h2 class="emp-title">Tambah Karyawan Baru</h2>
                <p class="emp-subtitle">Daftarkan akun staf baru untuk mengakses sistem Admin atau Kasir.</p>
            </div>
        </div>

        <div class="emp-create-actions">
            <button type="button" class="emp-info-toggle-btn" id="toggleEmpRoleInfoBtn" onclick="toggleEmpRoleInfo()" aria-expanded="false" aria-controls="empRoleInfoWrapper">
                <i class="fa-solid fa-circle-info" id="toggleEmpRoleInfoIcon"></i>
                <span id="toggleEmpRoleInfoLabel">Tampilkan Info Role</span>
            </button>
            <button type="button" class="emp-drawer-btn" id="toggleStaffDrawerBtn" onclick="toggleStaffDrawer()" aria-controls="empSideDrawer" aria-expanded="false">
                <i class="fa-solid fa-users" style="color: var(--mds-blue);"></i>
                <span id="toggleStaffDrawerLabel">Lihat Daftar Staf ({{ $staffList->count() }})</span>
            </button>
        </div>
    </div>

    <div class="emp-info-collapsed-bar" id="empRoleInfoCollapsedBar">
        <div class="emp-quick-chips">
            <span class="emp-quick-chip"><i class="fa-solid fa-user-shield" style="color: var(--mds-blue-dark);"></i> Admin: Stok &amp; Produk</span>
            <span class="emp-quick-chip"><i class="fa-solid fa-cash-register" style="color: #10b981;"></i> Kasir: POS &amp; Bon</span>
        </div>
        <span style="font-size: 10px; color: var(--mds-muted);">Info disembunyikan &bull; Klik <strong>Tampilkan Info Role</strong></span>
    </div>

    <div class="emp-info-wrapper" id="empRoleInfoWrapper">
        <div class="emp-info-inner">
            <div class="emp-role-hint">
                <div><strong>Admin:</strong> Mengelola data produk, kategori, dan stok barang di warung.</div>
                <div><strong>Kasir:</strong> Melayani transaksi POS, pembayaran tunai/QRIS, serta pencatatan &amp; cicilan bon pelanggan.</div>
            </div>
        </div>
    </div>

    <div class="emp-mobile-drawer-backdrop" id="empMobileDrawerBackdrop" onclick="toggleStaffDrawer(false)"></div>

    <div class="emp-create-layout" id="empCreateLayout">
        <form action="{{ route('owner.employees.store') }}" method="POST" class="emp-create-card">
            @csrf

            <div style="display: flex; align-items: center; gap: 8px; padding-bottom: 12px; margin-bottom: 16px; border-bottom: 1px solid var(--mds-border);">
                <i class="fa-solid fa-user-plus" style="color: var(--mds-blue); font-size: 15px;"></i>
                <h3 style="font-size: 14px; font-weight: 800; color: var(--mds-navy); margin: 0;">Informasi Akun Staf</h3>
            </div>

            <div style="display: flex; flex-direction: column; gap: 15px;">
                <div class="emp-form-grid-2">
                    <div>
                        <label for="empName" class="emp-label">Nama Lengkap</label>
                        <input type="text" id="empName" name="name" value="{{ old('name') }}" placeholder="Contoh: Budi Santoso" required class="emp-field">
                    </div>

                    <div>
                        <label for="empEmail" class="emp-label">Email / Username Login</label>
                        <input type="email" id="empEmail" name="email" value="{{ old('email') }}" placeholder="Contoh: kasir@madusis.com" required class="emp-field">
                    </div>
                </div>

                <div class="emp-form-grid-2">
                    <div>
                        <label for="empPassword" class="emp-label">Kata Sandi (Password)</label>
                        <div class="emp-password-wrap">
                            <input type="password" id="empPassword" name="password" minlength="6" placeholder="Minimal 6 karakter" required class="emp-field">
                            <button type="button" class="emp-toggle-pw" onclick="toggleCreatePassword('empPassword', 'iconEmpPassword')" aria-label="Tampilkan atau sembunyikan password" title="Show / Hide Password">
                                <i class="fa-solid fa-eye" id="iconEmpPassword"></i>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label for="empRole" class="emp-label">Jabatan / Role</label>
                        <select id="empRole" name="role" required class="emp-field">
                            @foreach($roleChoices as $rVal => $rText)
                                <option value="{{ $rVal }}" {{ $oldRole === $rVal ? 'selected' : '' }}>{{ $rText }}</option>
                            @endforeach
                        </select>

                        <div class="emp-mobile-role-wrap" id="empMobileRoleWrap">
                            <button type="button" class="emp-mobile-role-trigger" id="empMobileRoleTrigger" onclick="toggleEmpMobileRoleDropdown(event)" aria-expanded="false">
                                <span id="empMobileRoleLabel">{{ $activeRoleLabel }}</span>
                                <i class="fa-solid fa-chevron-down" id="empMobileRoleChevron" style="font-size: 10px; color: var(--mds-muted);"></i>
                            </button>
                            <div class="emp-mobile-role-menu" id="empMobileRoleMenu" role="listbox">
                                @foreach($roleChoices as $rVal => $rText)
                                    <button type="button" class="emp-mobile-role-item {{ $oldRole === $rVal ? 'is-selected' : '' }}" data-role="{{ $rVal }}" data-label="{{ $rText }}" onclick="selectEmpMobileRoleOption(this)">
                                        {{ $rText }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 22px; padding-top: 16px; border-top: 1px solid var(--mds-border); flex-wrap: wrap;">
                <a href="{{ route('owner.employees.index') }}" class="emp-btn-cancel">Batal</a>
                <button type="submit" class="emp-btn-submit">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Karyawan
                </button>
            </div>
        </form>

        <aside class="emp-side-card" id="empSideDrawer" aria-hidden="true">
            <div style="display: flex; align-items: center; justify-content: space-between; padding-bottom: 10px; border-bottom: 1px solid var(--mds-border); flex-shrink: 0;">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-id-badge" style="color: var(--mds-blue); font-size: 14px;"></i>
                    <h4 style="font-size: 13px; font-weight: 800; color: var(--mds-navy); margin: 0;">Staf Terdaftar ({{ $staffList->count() }})</h4>
                </div>
                <button type="button" onclick="toggleStaffDrawer(false)" style="background: var(--mds-surface-2); border: 1px solid var(--mds-border); color: var(--mds-navy); cursor: pointer; font-size: 13px; width: 28px; height: 28px; border-radius: 9px; display: inline-flex; align-items: center; justify-content: center;" title="Tutup" aria-label="Tutup Daftar Staf">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="emp-staff-scroll" style="display: flex; flex-direction: column; gap: 8px; max-height: 410px; overflow-y: auto; padding-right: 2px;">
                @forelse($staffList as $staf)
                    @php
                        $stafName = (string) data_get($staf, 'name', '');
                        $stafEmail = (string) data_get($staf, 'email', '');
                        $stafRole = strtolower((string) data_get($staf, 'role', 'cashier'));
                    @endphp
                    <div class="emp-staff-item">
                        <div style="min-width: 0;">
                            <div style="font-size: 12px; font-weight: 700; color: var(--mds-navy); overflow-wrap: anywhere;">{{ $stafName }}</div>
                            <div style="font-size: 11px; color: var(--mds-muted); overflow-wrap: anywhere;">{{ $stafEmail }}</div>
                        </div>
                        @if($stafRole === 'admin') <span class="badge-role-admin">ADMIN</span>
                        @else <span class="badge-role-cashier">CASHIER</span>
                        @endif
                    </div>
                @empty
                    <div style="text-align: center; padding: 24px 12px; font-size: 12px; color: var(--mds-muted);">Belum ada staf terdaftar.</div>
                @endforelse
            </div>

            <div style="padding-top: 10px; border-top: 1px solid var(--mds-border); display: flex; justify-content: flex-end; flex-shrink: 0;">
                <a href="{{ route('owner.employees.index') }}" style="font-size: 11px; font-weight: 700; color: var(--mds-blue); text-decoration: none;">
                    Kelola di Halaman Utama &rarr;
                </a>
            </div>
        </aside>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const empWrapEl = document.querySelector('.emp-create-wrap');
    const totalStaffCount = Number(empWrapEl?.getAttribute('data-staff-count') || 0);
    let isMobileEmpInfoOpen = false;
    let isStaffDrawerOpen = false;

    function isMobileCreateViewport() { return window.innerWidth <= 768; }

    function applyEmpRoleInfoState() {
        const wrapper = document.getElementById('empRoleInfoWrapper');
        const btn = document.getElementById('toggleEmpRoleInfoBtn');
        const label = document.getElementById('toggleEmpRoleInfoLabel');
        const icon = document.getElementById('toggleEmpRoleInfoIcon');
        const collapsedBar = document.getElementById('empRoleInfoCollapsedBar');
        if (!isMobileCreateViewport()) {
            wrapper?.classList.remove('is-open'); collapsedBar?.classList.add('is-hidden');
            btn?.classList.remove('is-active'); btn?.setAttribute('aria-expanded', 'true');
            if (label) label.innerText = 'Hide Info Role'; if (icon) icon.className = 'fa-solid fa-eye-slash';
            return;
        }
        wrapper?.classList.toggle('is-open', isMobileEmpInfoOpen);
        collapsedBar?.classList.toggle('is-hidden', isMobileEmpInfoOpen);
        btn?.classList.toggle('is-active', isMobileEmpInfoOpen);
        btn?.setAttribute('aria-expanded', isMobileEmpInfoOpen ? 'true' : 'false');
        if (label) label.innerText = isMobileEmpInfoOpen ? 'Hide Info Role' : 'Tampilkan Info Role';
        if (icon) icon.className = isMobileEmpInfoOpen ? 'fa-solid fa-eye-slash' : 'fa-solid fa-circle-info';
    }

    function applyStaffDrawerState() {
        const layout = document.getElementById('empCreateLayout');
        const drawer = document.getElementById('empSideDrawer');
        const backdrop = document.getElementById('empMobileDrawerBackdrop');
        const btn = document.getElementById('toggleStaffDrawerBtn');
        const label = document.getElementById('toggleStaffDrawerLabel');
        if (!layout || !drawer) return;

        drawer.classList.toggle('is-open', isStaffDrawerOpen);
        drawer.setAttribute('aria-hidden', isStaffDrawerOpen ? 'false' : 'true');
        btn?.setAttribute('aria-expanded', isStaffDrawerOpen ? 'true' : 'false');

        if (isMobileCreateViewport()) {
            layout.classList.remove('has-drawer');
            backdrop?.classList.toggle('is-open', isStaffDrawerOpen);
            document.body.style.overflow = isStaffDrawerOpen ? 'hidden' : '';
        } else {
            layout.classList.toggle('has-drawer', isStaffDrawerOpen);
            backdrop?.classList.remove('is-open');
            document.body.style.overflow = '';
        }

        if (label) {
            label.textContent = isStaffDrawerOpen ? 'Sembunyikan Daftar Staf' : `Lihat Daftar Staf (${totalStaffCount})`;
        }
    }

    function toggleEmpRoleInfo() { if (isMobileCreateViewport()) { isMobileEmpInfoOpen = !isMobileEmpInfoOpen; applyEmpRoleInfoState(); } }
    function toggleStaffDrawer(forceState) { isStaffDrawerOpen = typeof forceState === 'boolean' ? forceState : !isStaffDrawerOpen; applyStaffDrawerState(); }

    function toggleEmpMobileRoleDropdown(e) {
        if (e) e.stopPropagation();
        const menu = document.getElementById('empMobileRoleMenu');
        const trigger = document.getElementById('empMobileRoleTrigger');
        const chevron = document.getElementById('empMobileRoleChevron');
        if (!menu) return;
        const willOpen = !menu.classList.contains('is-open');
        menu.classList.toggle('is-open', willOpen);
        trigger?.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        if (chevron) chevron.className = willOpen ? 'fa-solid fa-chevron-up' : 'fa-solid fa-chevron-down';
    }
    function closeEmpMobileRoleDropdown() {
        document.getElementById('empMobileRoleMenu')?.classList.remove('is-open');
        document.getElementById('empMobileRoleTrigger')?.setAttribute('aria-expanded', 'false');
        const chevron = document.getElementById('empMobileRoleChevron');
        if (chevron) chevron.className = 'fa-solid fa-chevron-down';
    }
    function selectEmpMobileRoleOption(btn) {
        if (!btn) return;
        const selectEl = document.getElementById('empRole');
        const labelEl = document.getElementById('empMobileRoleLabel');
        if (selectEl) selectEl.value = btn.getAttribute('data-role') ?? '';
        if (labelEl) labelEl.textContent = btn.getAttribute('data-label') || 'Pilih Jabatan';
        document.querySelectorAll('#empMobileRoleMenu .emp-mobile-role-item').forEach(item => item.classList.toggle('is-selected', item === btn));
        closeEmpMobileRoleDropdown();
    }

    function toggleCreatePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (!input) return;
        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        if (icon) { icon.classList.toggle('fa-eye', !isHidden); icon.classList.toggle('fa-eye-slash', isHidden); }
    }

    function dismissCreateToast(el) {
        if (!el || el.classList.contains('is-hiding')) return;
        el.classList.add('is-hiding');
        setTimeout(() => { if (el.parentElement) el.parentElement.removeChild(el); }, 260);
    }

    document.addEventListener('click', e => { if (!document.getElementById('empMobileRoleWrap')?.contains(e.target)) closeEmpMobileRoleDropdown(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && isStaffDrawerOpen) toggleStaffDrawer(false); });
    window.addEventListener('resize', () => { applyEmpRoleInfoState(); applyStaffDrawerState(); });

    document.addEventListener('DOMContentLoaded', () => {
        applyEmpRoleInfoState();
        applyStaffDrawerState();
        document.querySelectorAll('#empCreateToastContainer .emp-toast-error').forEach(t => setTimeout(() => dismissCreateToast(t), 5000));
    });
</script>
@endsection