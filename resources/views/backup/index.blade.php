@extends('layouts.app')
@section('title', 'Madusis')

@section('styles')
<style>
    .bkp-page-wrap {
        flex: 1;
        min-height: 0;
        width: 100%;
        height: 100%;
        padding: 20px 26px;
        overflow-y: auto;
        overflow-x: hidden;
        background: #f8fafc;
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
        -webkit-overflow-scrolling: touch;
    }
    .bkp-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 18px;
    }
    .bkp-title {
        font-size: 20px;
        font-weight: 800;
        color: #1c2a3a;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 9px;
    }
    .bkp-subtitle {
        font-size: 12px;
        color: #64748b;
        margin: 4px 0 0 0;
    }
    .bkp-db-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        padding: 7px 14px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        color: #334155;
    }
    .bkp-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 360px), 1fr));
        gap: 18px;
        margin-bottom: 18px;
    }
    .bkp-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 16px;
        box-sizing: border-box;
    }
    .bkp-icon-box {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        margin-bottom: 12px;
    }
    .bkp-icon-download { background: #e0f2fe; color: #0284c7; }
    .bkp-icon-upload { background: #fef3c7; color: #d97706; }
    .bkp-card-title {
        font-size: 16px;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 6px 0;
    }
    .bkp-card-desc {
        font-size: 12px;
        color: #64748b;
        line-height: 1.55;
        margin: 0 0 14px 0;
    }
    .bkp-checklist {
        list-style: none;
        padding: 0;
        margin: 0 0 14px 0;
        display: flex;
        flex-direction: column;
        gap: 8px;
        font-size: 11.5px;
        color: #475569;
    }
    .bkp-checklist li {
        display: flex;
        align-items: flex-start;
        gap: 8px;
    }
    .bkp-dropzone {
        position: relative;
        border: 2px dashed #cbd5e1;
        border-radius: 12px;
        padding: 16px 14px;
        text-align: center;
        background: #f8fafc;
        margin-bottom: 14px;
        cursor: pointer;
    }
    .bkp-dropzone input[type="file"] {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
        width: 100%;
        height: 100%;
    }
    .bkp-btn {
        width: 100%;
        padding: 11px 16px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 700;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
        box-sizing: border-box;
    }
    .bkp-btn-backup { background: #0284c7; color: #ffffff; }
    .bkp-btn-restore { background: #d97706; color: #ffffff; }
    .bkp-warning-box {
        background: #fffbeb;
        border: 1px solid #fde68a;
        border-left: 4px solid #d97706;
        border-radius: 14px;
        padding: 14px 16px;
        font-size: 12px;
        color: #78350f;
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }
    .bkp-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.58);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 100000;
        padding: 14px;
    }
    .bkp-modal-card {
        width: 100%;
        max-width: 430px;
        background: #ffffff;
        border-radius: 16px;
        overflow: hidden;
    }
    .bkp-modal-footer {
        padding: 12px 18px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 10px;
    }
    @media (max-width: 768px) {
        .bkp-page-wrap { padding: 14px 12px 18px; }
        .bkp-grid { grid-template-columns: minmax(0, 1fr); gap: 14px; }
    }
</style>
@endsection

@section('content')
@php
    $connName = config('database.default', 'mysql');
    $dbName = config("database.connections.{$connName}.database", 'database');
@endphp

<div class="bkp-page-wrap">
    <div class="bkp-header">
        <div>
            <h2 class="bkp-title">
                <span>Backup &amp; Restore Database</span>
            </h2>
            <p class="bkp-subtitle">
                Kelola dan amankan seluruh data transaksi, produk, stok, serta bon pelanggan Madusis POS.
            </p>
        </div>

        <div class="bkp-db-pill">
            <i class="fa-solid fa-server" style="color: #16a34a;"></i>
            <span>Database Aktif: <strong>{{ $dbName }}</strong></span>
        </div>
    </div>

    <div class="bkp-grid">
        <div class="bkp-card">
            <div>
                <div class="bkp-icon-box bkp-icon-download">
                    <i class="fa-solid fa-cloud-arrow-down"></i>
                </div>
                <h3 class="bkp-card-title">Backup Database (.sql)</h3>
                <p class="bkp-card-desc">
                    Unduh salinan lengkap struktur tabel dan isi data database ke perangkat Anda sebagai arsip cadangan.
                </p>
                <ul class="bkp-checklist">
                    <li><i class="fa-solid fa-check-circle" style="color: #0284c7;"></i> <span>Mencakup data produk, transaksi, bon &amp; akun pengguna</span></li>
                    <li><i class="fa-solid fa-check-circle" style="color: #0284c7;"></i> <span>Disarankan rutin dilakukan secara berkala atau saat tutup toko</span></li>
                    <li><i class="fa-solid fa-check-circle" style="color: #0284c7;"></i> <span>Simpan file di penyimpanan aman (flashdisk / folder arsip)</span></li>
                </ul>
            </div>

            <a href="{{ route('database.backup') }}" class="bkp-btn bkp-btn-backup">
                <i class="fa-solid fa-download"></i> Unduh Backup (.sql)
            </a>
        </div>

        <div class="bkp-card">
            <div>
                <div class="bkp-icon-box bkp-icon-upload">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                </div>
                <h3 class="bkp-card-title">Restore Database (.sql)</h3>
                <p class="bkp-card-desc">
                    Pulihkan seluruh data dari file cadangan <strong>.sql</strong> yang valid.
                    <strong style="color: #dc2626;">Perhatian:</strong> Proses ini akan menimpa data berjalan saat ini.
                </p>
            </div>

            <form id="restoreDatabaseForm" action="{{ route('database.restore') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="bkp-dropzone" id="bkpDropzone">
                    <input type="file" name="backup_file" id="backupFileInput" accept=".sql" required onchange="handleBackupFileSelect(this)">
                    <div id="bkpDropzoneDefault">
                        <i class="fa-solid fa-file-code" style="font-size: 22px; color: #d97706; margin-bottom: 6px; display: block;"></i>
                        <div style="font-size: 12px; font-weight: 700; color: #334155;">Klik atau pilih file cadangan (.sql) di sini</div>
                        <div style="font-size: 11px; color: #64748b; margin-top: 2px;">Hanya mendukung format file .sql</div>
                    </div>
                    <div id="bkpDropzoneSelected" style="display: none;">
                        <i class="fa-solid fa-file-circle-check" style="font-size: 20px; color: #16a34a; margin-bottom: 4px; display: block;"></i>
                        <div id="bkpSelectedFileName" style="font-size: 12px; font-weight: 700; color: #1e293b; word-break: break-all;"></div>
                        <div id="bkpSelectedFileSize" style="font-size: 11px; color: #64748b; margin-top: 2px;"></div>
                    </div>
                </div>

                <button type="button" onclick="openRestoreConfirmModal()" class="bkp-btn bkp-btn-restore">
                    <i class="fa-solid fa-rotate-left"></i> Pulihkan Database
                </button>
            </form>
        </div>
    </div>

    <div class="bkp-warning-box">
        <i class="fa-solid fa-shield-halved" style="font-size: 18px; color: #d97706; margin-top: 1px; flex-shrink: 0;"></i>
        <div style="line-height: 1.55;">
            <strong>Tips Keamanan Data:</strong> Selalu buat file <em>backup</em> terbaru sebelum melakukan <em>restore</em>, dan salin file <code>.sql</code> secara berkala ke penyimpanan cadangan luar perangkat.
        </div>
    </div>
</div>
@endsection

@section('modals')
<div id="restoreConfirmModal" class="bkp-modal-backdrop">
    <div class="bkp-modal-card">
        <div style="background: #991b1b; color: #ffffff; padding: 14px 16px; display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <h4 style="font-size: 13px; font-weight: 700; margin: 0;">Konfirmasi Restore Database</h4>
            </div>
            <button type="button" onclick="closeRestoreConfirmModal()" style="background: none; border: none; color: #fecaca; font-size: 15px; cursor: pointer;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div style="padding: 16px; font-size: 12px; color: #334155; line-height: 1.6;">
            <p style="margin: 0 0 10px 0;">
                Anda akan memulihkan database dari file: <strong id="modalRestoreFileName" style="color: #1e293b;">-</strong>
            </p>
            <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 10px 12px; border-radius: 10px; font-size: 11px;">
                <strong>Peringatan:</strong> Seluruh data transaksi, produk, dan pengguna yang ada saat ini akan ditimpa sesuai isi file <code>.sql</code>.
            </div>
        </div>

        <div class="bkp-modal-footer">
            <button type="button" onclick="closeRestoreConfirmModal()"
                style="padding: 9px 14px; border-radius: 8px; border: none; background: #e2e8f0; color: #334155; font-size: 12px; font-weight: 600; cursor: pointer;">
                Batal
            </button>
            <button type="button" onclick="submitRestoreForm()"
                style="padding: 9px 16px; border-radius: 8px; border: none; background: #dc2626; color: #ffffff; font-size: 12px; font-weight: 700; cursor: pointer;">
                Ya, Pulihkan Sekarang
            </button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function formatFileSize(bytes) {
        if (!bytes && bytes !== 0) return '';
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }

    function handleBackupFileSelect(input) {
        const defaultEl = document.getElementById('bkpDropzoneDefault');
        const selectedEl = document.getElementById('bkpDropzoneSelected');
        const nameEl = document.getElementById('bkpSelectedFileName');
        const sizeEl = document.getElementById('bkpSelectedFileSize');

        if (!input.files || !input.files.length) {
            if (defaultEl) defaultEl.style.display = 'block';
            if (selectedEl) selectedEl.style.display = 'none';
            return;
        }

        const file = input.files[0];
        if (!file.name.toLowerCase().endsWith('.sql')) {
            alert('Harap pilih file berekstensi .sql');
            input.value = '';
            return;
        }

        if (nameEl) nameEl.textContent = file.name;
        if (sizeEl) sizeEl.textContent = 'Ukuran: ' + formatFileSize(file.size);
        if (defaultEl) defaultEl.style.display = 'none';
        if (selectedEl) selectedEl.style.display = 'block';
    }

    function openRestoreConfirmModal() {
        const fileInput = document.getElementById('backupFileInput');
        if (!fileInput || !fileInput.files || !fileInput.files.length) {
            alert('Silakan pilih file cadangan (.sql) terlebih dahulu.');
            return;
        }
        document.getElementById('modalRestoreFileName').textContent = fileInput.files[0].name;
        document.getElementById('restoreConfirmModal').style.display = 'flex';
    }

    function closeRestoreConfirmModal() {
        document.getElementById('restoreConfirmModal').style.display = 'none';
    }

    function submitRestoreForm() {
        document.getElementById('restoreDatabaseForm')?.submit();
    }

    document.addEventListener('click', function (e) {
        const modal = document.getElementById('restoreConfirmModal');
        if (modal && e.target === modal) closeRestoreConfirmModal();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeRestoreConfirmModal();
    });
</script>
@endsection