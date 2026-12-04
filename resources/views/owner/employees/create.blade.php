@extends('layouts.app')
@section('title', 'Tambah Karyawan - Madusis')

@section('styles')
<style>
    .emp-create-wrap {
        flex: 1;
        min-height: 0;
        height: 100%;
        width: 100%;
        padding: 18px 24px 22px;
        overflow-y: auto;
        overflow-x: hidden;
        background: #f8fafc;
        display: flex;
        flex-direction: column;
        gap: 14px;
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
        -webkit-overflow-scrolling: touch;
    }
    .emp-create-wrap::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    .emp-create-wrap::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 999px;
    }
    .emp-create-wrap::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 999px;
    }
    .emp-create-wrap::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    .emp-create-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        width: 100%;
        flex-shrink: 0;
    }
    .emp-create-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }
    .emp-back-btn {
        background: #e2e8f0;
        color: #475569;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }
    .emp-back-btn:hover {
        background: #1c2a3a;
        color: #ffffff;
    }

    /* Tombol Toggle & Bar Ringkasan Info: Disembunyikan di PC, Aktif di Mobile */
    .emp-info-toggle-btn {
        display: none;
    }
    .emp-info-collapsed-bar {
        display: none;
    }
    .emp-info-wrapper {
        display: block;
        flex-shrink: 0;
    }

    .emp-create-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 16px;
        align-items: start;
        width: 100%;
        flex-shrink: 0;
    }
    .emp-create-layout.has-drawer {
        grid-template-columns: minmax(0, 1.15fr) minmax(300px, 0.85fr);
    }
    @media (max-width: 980px) {
        .emp-create-layout.has-drawer {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    .emp-create-card {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid var(--border-color, #e2e8f0);
        padding: 20px 22px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
    }
    .emp-side-card {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid var(--border-color, #e2e8f0);
        padding: 18px 20px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        display: none;
        flex-direction: column;
        gap: 12px;
        min-width: 0;
        box-sizing: border-box;
    }
    .emp-side-card.is-open {
        display: flex;
    }

    /* Backdrop Overlay Khusus Mobile */
    .emp-mobile-drawer-backdrop {
        display: none;
    }

    .emp-staff-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 12px;
        border-radius: 10px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        min-width: 0;
    }
    .badge-role-admin {
        font-size: 10px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 999px;
        background: #e0f2fe;
        color: #0369a1;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .badge-role-cashier {
        font-size: 10px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 999px;
        background: #dcfce7;
        color: #15803d;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .emp-form-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }
    @media (max-width: 720px) {
        .emp-form-grid-2 {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    .emp-label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #475569;
        margin-bottom: 6px;
    }
    .emp-field {
        width: 100%;
        padding: 10px 12px;
        border-radius: 9px;
        border: 1px solid #cbd5e1;
        font-size: 12px;
        background: #f8fafc;
        color: #1e293b;
        outline: none;
        box-sizing: border-box;
        transition: all 0.18s ease;
    }
    .emp-field:focus {
        border-color: #1c2a3a;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(28, 42, 58, 0.08);
    }

    .emp-mobile-role-wrap {
        display: none;
    }

    .emp-password-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }
    .emp-password-wrap .emp-field {
        padding-right: 38px;
    }
    .emp-toggle-pw {
        position: absolute;
        right: 8px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #64748b;
        cursor: pointer;
        padding: 4px 6px;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .emp-toggle-pw:hover {
        color: #1c2a3a;
    }

    .emp-role-hint {
        padding: 12px 14px;
        border-radius: 10px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        font-size: 11.5px;
        color: #475569;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    /* Toast Error Kanan Atas */
    .emp-toast-container {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 100000;
        display: flex;
        flex-direction: column;
        gap: 10px;
        max-width: 390px;
        width: calc(100% - 40px);
        pointer-events: none;
    }
    .emp-toast-error {
        pointer-events: auto;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        padding: 13px 16px;
        border-radius: 12px;
        font-size: 12px;
        background: #ffffff;
        border: 1px solid #fca5a5;
        border-left: 4px solid #dc2626;
        color: #7f1d1d;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.16);
        animation: empCreateToastIn 0.32s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        transition: opacity 0.25s ease, transform 0.25s ease;
    }
    .emp-toast-error.is-hiding {
        opacity: 0;
        transform: translateX(28px);
    }
    @keyframes empCreateToastIn {
        from {
            opacity: 0;
            transform: translateX(36px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    /* Mode Mobile (<= 768px): Panduan Role disembunyikan default & Drawer Staf geser dari kanan menimpa konten */
    @media (max-width: 768px) {
        .emp-create-wrap {
            padding: 10px 10px 16px;
            gap: 8px;
        }
        .emp-info-toggle-btn {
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
        .emp-info-toggle-btn.is-active {
            background: #1c2a3a;
            color: #ffffff;
            border-color: #1c2a3a;
        }
        .emp-info-collapsed-bar {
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
        .emp-info-collapsed-bar.is-hidden {
            display: none;
        }
        .emp-quick-chips {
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

        .emp-info-wrapper {
            display: grid;
            grid-template-rows: 0fr;
            opacity: 0;
            margin-top: -8px;
            pointer-events: none;
            transition: grid-template-rows 0.3s cubic-bezier(0.16, 1, 0.3, 1),
                        opacity 0.22s ease,
                        margin-top 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .emp-info-wrapper.is-open {
            grid-template-rows: 1fr;
            opacity: 1;
            margin-top: 0;
            pointer-events: auto;
        }
        .emp-info-inner {
            overflow: hidden;
        }

        /* Jangan ubah grid utama saat drawer terbuka di mobile karena drawer berupa overlay fixed */
        .emp-create-layout,
        .emp-create-layout.has-drawer {
            grid-template-columns: minmax(0, 1fr);
        }

        /* Backdrop gelap saat drawer staf terbuka */
        .emp-mobile-drawer-backdrop {
            display: block;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(2px);
            z-index: 9980;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.28s ease;
        }
        .emp-mobile-drawer-backdrop.is-open {
            opacity: 1;
            pointer-events: auto;
        }

        /* Panel Daftar Staf geser dari kanan menimpa konten utama */
        .emp-side-card,
        .emp-side-card.is-open {
            display: flex;
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            width: min(86vw, 360px);
            max-width: 100%;
            height: 100vh;
            height: 100dvh;
            border-radius: 18px 0 0 18px;
            border-right: none;
            z-index: 9990;
            padding: 18px 16px;
            box-shadow: -14px 0 36px rgba(15, 23, 42, 0.22);
            transform: translateX(100%);
            visibility: hidden;
            pointer-events: none;
            transition: transform 0.34s cubic-bezier(0.22, 1, 0.36, 1),
                        visibility 0.34s ease;
            will-change: transform;
        }
        .emp-side-card.is-open {
            transform: translateX(0);
            visibility: visible;
            pointer-events: auto;
        }
        .emp-side-card .emp-staff-scroll {
            flex: 1;
            min-height: 0;
            max-height: none !important;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
        }

        .emp-create-card {
            padding: 14px 14px;
            border-radius: 12px;
        }
    }

    /* Khusus Mobile (<= 640px): Dropdown Jabatan yang bisa di-scroll */
    @media (max-width: 640px) {
        .emp-create-header > div:first-child {
            width: 100%;
        }
        .emp-create-actions {
            width: 100%;
        }
        .emp-info-toggle-btn,
        #toggleStaffDrawerBtn {
            flex: 1 1 130px;
            justify-content: center;
        }

        #empRole.emp-field {
            display: none;
        }
        .emp-mobile-role-wrap {
            position: relative;
            display: block;
            width: 100%;
            min-width: 0;
        }
        .emp-mobile-role-trigger {
            width: 100%;
            padding: 10px 12px;
            border-radius: 9px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #1e293b;
            font-size: 12px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            cursor: pointer;
            box-sizing: border-box;
        }
        .emp-mobile-role-menu {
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
            max-height: 170px;
            overflow-y: auto;
            overflow-x: hidden;
            -webkit-overflow-scrolling: touch;
            padding: 4px 0;
        }
        .emp-mobile-role-menu.is-open {
            display: block;
        }
        .emp-mobile-role-item {
            width: 100%;
            border: none;
            background: transparent;
            text-align: left;
            padding: 9px 12px;
            font-size: 12px;
            color: #1e293b;
            cursor: pointer;
            display: block;
        }
        .emp-mobile-role-item:hover,
        .emp-mobile-role-item.is-selected {
            background: #e0f2fe;
            color: #0369a1;
            font-weight: 700;
        }
    }
</style>
@endsection

@section('content')
@php
    $staffList = collect($employees ?? [])
        ->filter(fn($emp) => is_object($emp) || is_array($emp))
        ->values();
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
                <div style="font-weight: 700; color: #991b1b;">Periksa Input Karyawan</div>
                <ul style="margin: 4px 0 0 16px; padding: 0; color: #b91c1c;">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        <button type="button" onclick="dismissCreateToast(this.parentElement)"
            style="background: none; border: none; color: #64748b; cursor: pointer; font-size: 14px; padding: 0;" aria-label="Tutup">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
</div>
@endif

<div class="emp-create-wrap" data-staff-count="{{ $staffList->count() }}">
    <!-- Header -->
    <div class="emp-create-header">
        <div style="display: flex; gap: 12px; align-items: center;">
            <a href="{{ route('owner.employees.index') }}" class="emp-back-btn" title="Kembali ke Daftar Karyawan">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div>
                <h2 style="font-size: 20px; font-weight: 800; color: #1e293b; margin: 0;">Tambah Karyawan Baru</h2>
                <p style="font-size: 11.5px; color: #64748b; margin: 2px 0 0 0;">
                    Daftarkan akun staf baru untuk mengakses sistem Admin atau Kasir.
                </p>
            </div>
        </div>

        <div class="emp-create-actions">
            <!-- Tombol ini hanya muncul di mode mobile (<= 768px) -->
            <button type="button" class="emp-info-toggle-btn" id="toggleEmpRoleInfoBtn" onclick="toggleEmpRoleInfo()" aria-expanded="false" aria-controls="empRoleInfoWrapper">
                <i class="fa-solid fa-circle-info" id="toggleEmpRoleInfoIcon"></i>
                <span id="toggleEmpRoleInfoLabel">Tampilkan Info Role</span>
            </button>

            <button type="button" id="toggleStaffDrawerBtn" onclick="toggleStaffDrawer()" aria-controls="empSideDrawer" aria-expanded="false"
                style="font-size: 11.5px; font-weight: 700; color: #1c2a3a; padding: 8px 14px; border-radius: 9px; border: 1px solid #cbd5e1; background: #ffffff; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; white-space: nowrap;">
                <i class="fa-solid fa-users"></i>
                <span id="toggleStaffDrawerLabel">Lihat Daftar Staf ({{ $staffList->count() }})</span>
            </button>
        </div>
    </div>

    <!-- Bar Ringkasan Cepat Saat Info Role Disembunyikan di Mobile -->
    <div class="emp-info-collapsed-bar" id="empRoleInfoCollapsedBar">
        <div class="emp-quick-chips">
            <span class="emp-quick-chip">
                <i class="fa-solid fa-user-shield" style="color: #0369a1;"></i>
                Admin: Stok &amp; Produk
            </span>
            <span class="emp-quick-chip">
                <i class="fa-solid fa-cash-register" style="color: #15803d;"></i>
                Kasir: POS &amp; Bon
            </span>
        </div>
        <span style="font-size: 10px; color: #64748b;">
            Info disembunyikan &bull; Klik <strong>Tampilkan Info Role</strong>
        </span>
    </div>

    <!-- Panel Info Role: Selalu tampil di PC, bisa di-toggle di Mobile -->
    <div class="emp-info-wrapper" id="empRoleInfoWrapper">
        <div class="emp-info-inner">
            <div class="emp-role-hint">
                <div><strong>Admin:</strong> Mengelola data produk, kategori, dan stok barang di warung.</div>
                <div><strong>Kasir:</strong> Melayani transaksi POS, pembayaran tunai/QRIS, serta pencatatan &amp; cicilan bon pelanggan.</div>
            </div>
        </div>
    </div>

    <!-- Backdrop Overlay Khusus Mobile -->
    <div class="emp-mobile-drawer-backdrop" id="empMobileDrawerBackdrop" onclick="toggleStaffDrawer(false)"></div>

    <!-- Layout Utama: Form Kiri + Panel Staf Kanan Saat Ditekan -->
    <div class="emp-create-layout" id="empCreateLayout">
        <!-- Form Container -->
        <form action="{{ route('owner.employees.store') }}" method="POST" class="emp-create-card">
            @csrf

            <div style="display: flex; align-items: center; gap: 8px; padding-bottom: 12px; margin-bottom: 16px; border-bottom: 1px solid #f1f5f9;">
                <i class="fa-solid fa-user-plus" style="color: #0284c7; font-size: 15px;"></i>
                <h3 style="font-size: 14px; font-weight: 700; color: #1e293b; margin: 0;">Informasi Akun Staf</h3>
            </div>

            <div style="display: flex; flex-direction: column; gap: 15px;">
                <div class="emp-form-grid-2">
                    <div>
                        <label for="empName" class="emp-label">Nama Lengkap</label>
                        <input type="text" id="empName" name="name" value="{{ old('name') }}"
                            placeholder="Contoh: Budi Santoso" required class="emp-field">
                    </div>

                    <div>
                        <label for="empEmail" class="emp-label">Email / Username Login</label>
                        <input type="email" id="empEmail" name="email" value="{{ old('email') }}"
                            placeholder="Contoh: kasir@madusis.com" required class="emp-field">
                    </div>
                </div>

                <div class="emp-form-grid-2">
                    <div>
                        <label for="empPassword" class="emp-label">Kata Sandi (Password)</label>
                        <div class="emp-password-wrap">
                            <input type="password" id="empPassword" name="password" minlength="6"
                                placeholder="Minimal 6 karakter" required class="emp-field">
                            <button type="button" class="emp-toggle-pw" onclick="toggleCreatePassword('empPassword', 'iconEmpPassword')"
                                aria-label="Tampilkan atau sembunyikan password" title="Show / Hide Password">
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

                        <!-- Dropdown Scrollable Khusus Mobile (<= 640px) -->
                        <div class="emp-mobile-role-wrap" id="empMobileRoleWrap">
                            <button type="button" class="emp-mobile-role-trigger" id="empMobileRoleTrigger" onclick="toggleEmpMobileRoleDropdown(event)" aria-expanded="false">
                                <span id="empMobileRoleLabel">{{ $activeRoleLabel }}</span>
                                <i class="fa-solid fa-chevron-down" id="empMobileRoleChevron" style="font-size: 10px; color: #64748b;"></i>
                            </button>
                            <div class="emp-mobile-role-menu" id="empMobileRoleMenu" role="listbox">
                                @foreach($roleChoices as $rVal => $rText)
                                    <button type="button"
                                        class="emp-mobile-role-item {{ $oldRole === $rVal ? 'is-selected' : '' }}"
                                        data-role="{{ $rVal }}"
                                        data-label="{{ $rText }}"
                                        onclick="selectEmpMobileRoleOption(this)">
                                        {{ $rText }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 22px; padding-top: 16px; border-top: 1px solid #f1f5f9; flex-wrap: wrap;">
                <a href="{{ route('owner.employees.index') }}"
                    style="background: #e2e8f0; color: #475569; text-decoration: none; padding: 10px 20px; border-radius: 9px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; justify-content: center;">
                    Batal
                </a>
                <button type="submit"
                    style="background: linear-gradient(135deg, #1c2a3a 0%, #0284c7 100%); color: #fff; border: none; padding: 10px 24px; border-radius: 9px; font-size: 12px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 7px; box-shadow: 0 4px 12px rgba(28, 42, 58, 0.14);">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Karyawan
                </button>
            </div>
        </form>

        <!-- Panel Samping Kanan: Daftar Staf Aktif -->
        <aside class="emp-side-card" id="empSideDrawer" aria-hidden="true">
            <div style="display: flex; align-items: center; justify-content: space-between; padding-bottom: 10px; border-bottom: 1px solid #f1f5f9; flex-shrink: 0;">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-id-badge" style="color: #0284c7; font-size: 14px;"></i>
                    <h4 style="font-size: 13px; font-weight: 700; color: #1e293b; margin: 0;">Staf Terdaftar ({{ $staffList->count() }})</h4>
                </div>
                <button type="button" onclick="toggleStaffDrawer(false)"
                    style="background: #f1f5f9; border: none; color: #475569; cursor: pointer; font-size: 13px; width: 28px; height: 28px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center;" title="Tutup" aria-label="Tutup Daftar Staf">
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
                            <div style="font-size: 12px; font-weight: 700; color: #1e293b; overflow-wrap: anywhere;">
                                {{ $stafName }}
                            </div>
                            <div style="font-size: 11px; color: #64748b; overflow-wrap: anywhere;">
                                {{ $stafEmail }}
                            </div>
                        </div>
                        @if($stafRole === 'admin')
                            <span class="badge-role-admin">ADMIN</span>
                        @else
                            <span class="badge-role-cashier">CASHIER</span>
                        @endif
                    </div>
                @empty
                    <div style="text-align: center; padding: 24px 12px; font-size: 12px; color: #64748b;">
                        Belum ada staf terdaftar.
                    </div>
                @endforelse
            </div>

            <div style="padding-top: 10px; border-top: 1px solid #f1f5f9; display: flex; justify-content: flex-end; flex-shrink: 0;">
                <a href="{{ route('owner.employees.index') }}"
                    style="font-size: 11px; font-weight: 700; color: #0284c7; text-decoration: none;">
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

    function isMobileCreateViewport() {
        return window.innerWidth <= 768;
    }

    function applyEmpRoleInfoState() {
        const wrapper = document.getElementById('empRoleInfoWrapper');
        const btn = document.getElementById('toggleEmpRoleInfoBtn');
        const label = document.getElementById('toggleEmpRoleInfoLabel');
        const icon = document.getElementById('toggleEmpRoleInfoIcon');
        const collapsedBar = document.getElementById('empRoleInfoCollapsedBar');

        if (!isMobileCreateViewport()) {
            wrapper?.classList.remove('is-open');
            collapsedBar?.classList.add('is-hidden');
            btn?.classList.remove('is-active');
            btn?.setAttribute('aria-expanded', 'true');
            if (label) label.innerText = 'Hide Info Role';
            if (icon) icon.className = 'fa-solid fa-eye-slash';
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
            label.textContent = isStaffDrawerOpen
                ? 'Sembunyikan Daftar Staf'
                : `Lihat Daftar Staf (${totalStaffCount})`;
        }
    }

    function toggleEmpRoleInfo() {
        if (!isMobileCreateViewport()) return;
        isMobileEmpInfoOpen = !isMobileEmpInfoOpen;
        applyEmpRoleInfoState();
    }

    function toggleStaffDrawer(forceState) {
        isStaffDrawerOpen = typeof forceState === 'boolean'
            ? forceState
            : !isStaffDrawerOpen;
        applyStaffDrawerState();
    }

    function toggleEmpMobileRoleDropdown(e) {
        if (e) e.stopPropagation();
        const menu = document.getElementById('empMobileRoleMenu');
        const trigger = document.getElementById('empMobileRoleTrigger');
        const chevron = document.getElementById('empMobileRoleChevron');
        if (!menu) return;

        const willOpen = !menu.classList.contains('is-open');
        menu.classList.toggle('is-open', willOpen);
        trigger?.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        if (chevron) {
            chevron.className = willOpen ? 'fa-solid fa-chevron-up' : 'fa-solid fa-chevron-down';
        }
    }

    function closeEmpMobileRoleDropdown() {
        const menu = document.getElementById('empMobileRoleMenu');
        const trigger = document.getElementById('empMobileRoleTrigger');
        const chevron = document.getElementById('empMobileRoleChevron');
        menu?.classList.remove('is-open');
        trigger?.setAttribute('aria-expanded', 'false');
        if (chevron) chevron.className = 'fa-solid fa-chevron-down';
    }

    function selectEmpMobileRoleOption(btn) {
        if (!btn) return;
        const val = btn.getAttribute('data-role') ?? '';
        const text = btn.getAttribute('data-label') || 'Pilih Jabatan';
        const selectEl = document.getElementById('empRole');
        const labelEl = document.getElementById('empMobileRoleLabel');

        if (selectEl) selectEl.value = val;
        if (labelEl) labelEl.textContent = text;

        document.querySelectorAll('#empMobileRoleMenu .emp-mobile-role-item').forEach(item => {
            item.classList.toggle('is-selected', item === btn);
        });

        closeEmpMobileRoleDropdown();
    }

    function toggleCreatePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (!input) return;

        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';

        if (icon) {
            icon.classList.toggle('fa-eye', !isHidden);
            icon.classList.toggle('fa-eye-slash', isHidden);
        }
    }

    function dismissCreateToast(el) {
        if (!el || el.classList.contains('is-hiding')) return;
        el.classList.add('is-hiding');
        setTimeout(() => {
            if (el.parentElement) el.parentElement.removeChild(el);
        }, 260);
    }

    document.addEventListener('click', function (e) {
        const wrap = document.getElementById('empMobileRoleWrap');
        if (wrap && !wrap.contains(e.target)) {
            closeEmpMobileRoleDropdown();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && isStaffDrawerOpen) {
            toggleStaffDrawer(false);
        }
    });

    window.addEventListener('resize', function () {
        applyEmpRoleInfoState();
        applyStaffDrawerState();
    });

    document.addEventListener('DOMContentLoaded', function () {
        applyEmpRoleInfoState();
        applyStaffDrawerState();
        const toasts = document.querySelectorAll('#empCreateToastContainer .emp-toast-error');
        toasts.forEach(t => {
            setTimeout(() => dismissCreateToast(t), 5000);
        });
    });
</script>
@endsection