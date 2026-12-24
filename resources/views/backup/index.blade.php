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

    .bkp-page-wrap {
        flex: 1;
        min-height: 0;
        width: 100%;
        height: 100%;
        padding: 20px 26px 24px;
        overflow-y: auto;
        overflow-x: hidden;
        background: transparent;
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
        color: var(--mds-text);
        -webkit-overflow-scrolling: touch;
        scrollbar-width: thin;
        scrollbar-color: rgba(148, 163, 184, 0.55) transparent;
    }
    html[data-theme="dark"] .bkp-page-wrap,
    html.dark .bkp-page-wrap,
    body.dark .bkp-page-wrap,
    body.dark-mode .bkp-page-wrap {
        scrollbar-color: rgba(148, 163, 184, 0.36) transparent;
    }
    .bkp-page-wrap::-webkit-scrollbar { width: 7px; }
    .bkp-page-wrap::-webkit-scrollbar-track { background: transparent; }
    .bkp-page-wrap::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.55); border-radius: 999px; }
    .bkp-page-wrap::-webkit-scrollbar-thumb:hover { background: rgba(100, 116, 139, 0.75); }
    html[data-theme="dark"] .bkp-page-wrap::-webkit-scrollbar-thumb,
    html.dark .bkp-page-wrap::-webkit-scrollbar-thumb,
    body.dark .bkp-page-wrap::-webkit-scrollbar-thumb,
    body.dark-mode .bkp-page-wrap::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.36); }

    /* Header */
    .bkp-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 16px;
        animation: mdsFadeUp 0.36s cubic-bezier(0.22, 1, 0.36, 1) both;
    }
    .bkp-header-left { display: flex; align-items: center; gap: 12px; min-width: 0; }
    .bkp-header-icon {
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
    .bkp-title {
        font-size: 20px;
        font-weight: 800;
        color: var(--mds-navy);
        margin: 0;
        letter-spacing: -0.02em;
        line-height: 1.2;
    }
    .bkp-subtitle {
        font-size: 12px;
        color: var(--mds-muted);
        margin: 3px 0 0;
    }
    .bkp-db-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--mds-surface);
        border: 1px solid var(--mds-border);
        padding: 8px 14px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 600;
        color: var(--mds-muted);
        box-shadow: var(--mds-card-shadow);
    }
    .bkp-db-pill strong { color: var(--mds-navy); font-weight: 700; }

    /* Status / Meta Strip */
    .bkp-meta-grid {
        display: grid;
        grid-template-columns: 1.25fr 1fr 1fr;
        gap: 14px;
        margin-bottom: 16px;
    }
    .bkp-meta-card {
        background: var(--mds-surface);
        border: 1px solid var(--mds-border);
        border-radius: 16px;
        padding: 15px 18px;
        box-shadow: var(--mds-card-shadow);
        animation: mdsFadeUp 0.42s cubic-bezier(0.22, 1, 0.36, 1) both;
    }
    .bkp-meta-card.is-hero {
        background: linear-gradient(135deg, #1c2a3a 0%, #0f4c75 58%, #0284c7 100%);
        border: none;
        color: #ffffff;
        box-shadow: 0 14px 28px rgba(2, 132, 199, 0.24);
    }
    .bkp-meta-card.accent-blue  { border-top: 3px solid var(--mds-blue); }
    .bkp-meta-card.accent-amber { border-top: 3px solid #f59e0b; }
    .bkp-meta-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 11.5px;
        font-weight: 600;
        color: var(--mds-muted);
    }
    .bkp-meta-card.is-hero .bkp-meta-top { color: rgba(255, 255, 255, 0.85); }
    .bkp-meta-val {
        font-size: 19px;
        font-weight: 800;
        color: var(--mds-navy);
        margin: 8px 0 3px;
        letter-spacing: -0.02em;
        word-break: break-word;
    }
    .bkp-meta-card.is-hero .bkp-meta-val { color: #ffffff; }
    .bkp-meta-sub { font-size: 11px; color: var(--mds-muted); }
    .bkp-meta-card.is-hero .bkp-meta-sub { color: rgba(255, 255, 255, 0.82); }

    /* Grid Utama */
    .bkp-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 360px), 1fr));
        gap: 16px;
        margin-bottom: 16px;
    }
    .bkp-card {
        background: var(--mds-surface);
        border: 1px solid var(--mds-border);
        border-radius: 18px;
        padding: 22px;
        box-shadow: var(--mds-panel-shadow);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 16px;
        box-sizing: border-box;
        animation: mdsFadeUp 0.48s cubic-bezier(0.22, 1, 0.36, 1) 0.12s both;
        transition: transform 0.22s ease, box-shadow 0.22s ease;
    }
    .bkp-card:hover { transform: translateY(-2px); box-shadow: 0 14px 30px rgba(15, 23, 42, 0.08); }
    .bkp-card.accent-sky   { border-top: 3px solid var(--mds-blue); }
    .bkp-card.accent-amber { border-top: 3px solid #f59e0b; }

    .bkp-icon-box {
        width: 46px;
        height: 46px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        margin-bottom: 12px;
    }
    .bkp-icon-download { background: var(--mds-blue-soft); color: var(--mds-blue-dark); }
    .bkp-icon-upload   { background: rgba(245, 158, 11, 0.16); color: #d97706; }

    .bkp-card-title {
        font-size: 16px;
        font-weight: 800;
        color: var(--mds-navy);
        margin: 0 0 6px;
        letter-spacing: -0.015em;
    }
    .bkp-card-desc {
        font-size: 12px;
        color: var(--mds-muted);
        line-height: 1.55;
        margin: 0 0 14px;
    }
    .bkp-checklist {
        list-style: none;
        padding: 0;
        margin: 0 0 14px;
        display: flex;
        flex-direction: column;
        gap: 8px;
        font-size: 11.5px;
        color: var(--mds-text);
    }
    .bkp-checklist li {
        display: flex;
        align-items: flex-start;
        gap: 8px;
    }

    .bkp-dropzone {
        position: relative;
        border: 2px dashed var(--mds-border);
        border-radius: 13px;
        padding: 18px 14px;
        text-align: center;
        background: var(--mds-surface-2);
        margin-bottom: 14px;
        cursor: pointer;
        transition: border-color 0.16s ease, background 0.16s ease;
    }
    .bkp-dropzone:hover,
    .bkp-dropzone.is-dragover {
        border-color: var(--mds-blue);
        background: var(--mds-blue-soft);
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
        border-radius: 11px;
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
        font-family: inherit;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .bkp-btn:hover { transform: translateY(-1.5px); }
    .bkp-btn-backup {
        background: linear-gradient(135deg, #1c2a3a 0%, var(--mds-blue) 100%);
        color: #ffffff;
        box-shadow: 0 8px 18px rgba(2, 132, 199, 0.24);
    }
    .bkp-btn-restore {
        background: linear-gradient(135deg, #92400e 0%, #d97706 100%);
        color: #ffffff;
        box-shadow: 0 8px 18px rgba(217, 119, 6, 0.24);
    }

    .bkp-warning-box {
        background: var(--mds-surface);
        border: 1px solid var(--mds-border);
        border-left: 4px solid #f59e0b;
        border-radius: 15px;
        padding: 14px 16px;
        font-size: 12px;
        color: var(--mds-text);
        display: flex;
        align-items: flex-start;
        gap: 12px;
        box-shadow: var(--mds-card-shadow);
    }
    .bkp-warning-box code {
        background: var(--mds-surface-2);
        border: 1px solid var(--mds-border);
        padding: 1px 6px;
        border-radius: 6px;
        font-size: 11px;
        color: var(--mds-navy);
    }

    /* Modal */
    .bkp-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(10, 18, 28, 0.62);
        backdrop-filter: blur(5px);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 100000;
        padding: 14px;
    }
    .bkp-modal-card {
        width: 100%;
        max-width: 440px;
        background: var(--mds-surface);
        border: 1px solid var(--mds-border);
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 26px 56px rgba(7, 13, 21, 0.45);
    }
    .bkp-modal-head {
        background: linear-gradient(135deg, #7f1d1d 0%, #dc2626 100%);
        color: #ffffff;
        padding: 14px 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .bkp-modal-body {
        padding: 18px 20px;
        font-size: 12px;
        color: var(--mds-muted);
        line-height: 1.6;
    }
    .bkp-modal-alert {
        background: rgba(239, 68, 68, 0.12);
        border: 1px solid rgba(239, 68, 68, 0.3);
        color: #dc2626;
        padding: 10px 12px;
        border-radius: 11px;
        font-size: 11.5px;
    }
    html[data-theme="dark"] .bkp-modal-alert,
    html.dark .bkp-modal-alert,
    body.dark .bkp-modal-alert,
    body.dark-mode .bkp-modal-alert { color: #fecaca; }

    .bkp-modal-footer {
        padding: 12px 18px;
        background: var(--mds-surface-2);
        border-top: 1px solid var(--mds-border);
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 10px;
    }
    .bkp-modal-cancel {
        padding: 9px 14px;
        border-radius: 9px;
        border: 1px solid var(--mds-border);
        background: var(--mds-surface);
        color: var(--mds-navy);
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        font-family: inherit;
    }
    .bkp-modal-danger {
        padding: 9px 16px;
        border-radius: 9px;
        border: none;
        background: #dc2626;
        color: #ffffff;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        font-family: inherit;
    }

    @media (max-width: 960px) {
        .bkp-meta-grid { grid-template-columns: minmax(0, 1fr); }
    }
    @media (max-width: 768px) {
        .bkp-page-wrap { padding: 14px 12px 20px; }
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
        <div class="bkp-header-left">
            <div class="bkp-header-icon">
                <i class="fa-solid fa-database"></i>
            </div>
            <div>
                <h2 class="bkp-title">Backup &amp; Restore Database</h2>
                <p class="bkp-subtitle">
                    Kelola dan amankan seluruh data transaksi, produk, stok, serta bon pelanggan Madusis POS.
                </p>
            </div>
        </div>

        <div class="bkp-db-pill">
            <i class="fa-solid fa-server" style="color: #10b981;"></i>
            <span>Database Aktif: <strong>{{ $dbName }}</strong></span>
        </div>
    </div>

    <div class="bkp-meta-grid">
        <div class="bkp-meta-card is-hero">
            <div class="bkp-meta-top">
                <span>Koneksi Aktif</span>
                <i class="fa-solid fa-plug-circle-check"></i>
            </div>
            <div class="bkp-meta-val">{{ strtoupper($connName) }}</div>
            <div class="bkp-meta-sub">Target: {{ $dbName }}</div>
        </div>

        <div class="bkp-meta-card accent-blue">
            <div class="bkp-meta-top">
                <span>Format Cadangan</span>
                <i class="fa-solid fa-file-code" style="color: var(--mds-blue);"></i>
            </div>
            <div class="bkp-meta-val">.SQL</div>
            <div class="bkp-meta-sub">Struktur tabel &amp; isi data lengkap</div>
        </div>

        <div class="bkp-meta-card accent-amber">
            <div class="bkp-meta-top">
                <span>Mode Pemulihan</span>
                <i class="fa-solid fa-triangle-exclamation" style="color: #f59e0b;"></i>
            </div>
            <div class="bkp-meta-val">Overwrite</div>
            <div class="bkp-meta-sub">Menimpa data berjalan saat restore</div>
        </div>
    </div>

    <div class="bkp-grid">
        <div class="bkp-card accent-sky">
            <div>
                <div class="bkp-icon-box bkp-icon-download">
                    <i class="fa-solid fa-cloud-arrow-down"></i>
                </div>
                <h3 class="bkp-card-title">Backup Database (.sql)</h3>
                <p class="bkp-card-desc">
                    Unduh salinan lengkap struktur tabel dan isi data database ke perangkat Anda sebagai arsip cadangan.
                </p>
                <ul class="bkp-checklist">
                    <li><i class="fa-solid fa-circle-check" style="color: var(--mds-blue); margin-top: 2px;"></i> <span>Mencakup data produk, transaksi, bon &amp; akun pengguna</span></li>
                    <li><i class="fa-solid fa-circle-check" style="color: var(--mds-blue); margin-top: 2px;"></i> <span>Disarankan rutin dilakukan secara berkala atau saat tutup toko</span></li>
                    <li><i class="fa-solid fa-circle-check" style="color: var(--mds-blue); margin-top: 2px;"></i> <span>Simpan file di penyimpanan aman (flashdisk / folder arsip)</span></li>
                </ul>
            </div>

            <a href="{{ route('database.backup') }}" class="bkp-btn bkp-btn-backup">
                <i class="fa-solid fa-download"></i> Unduh Backup (.sql)
            </a>
        </div>

        <div class="bkp-card accent-amber">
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
                        <i class="fa-solid fa-file-code" style="font-size: 22px; color: #f59e0b; margin-bottom: 6px; display: block;"></i>
                        <div style="font-size: 12px; font-weight: 700; color: var(--mds-navy);">Klik atau pilih file cadangan (.sql) di sini</div>
                        <div style="font-size: 11px; color: var(--mds-muted); margin-top: 2px;">Hanya mendukung format file .sql</div>
                    </div>
                    <div id="bkpDropzoneSelected" style="display: none;">
                        <i class="fa-solid fa-file-circle-check" style="font-size: 20px; color: #10b981; margin-bottom: 4px; display: block;"></i>
                        <div id="bkpSelectedFileName" style="font-size: 12px; font-weight: 700; color: var(--mds-navy); word-break: break-all;"></div>
                        <div id="bkpSelectedFileSize" class="num" style="font-size: 11px; color: var(--mds-muted); margin-top: 2px;"></div>
                    </div>
                </div>

                <button type="button" onclick="openRestoreConfirmModal()" class="bkp-btn bkp-btn-restore">
                    <i class="fa-solid fa-rotate-left"></i> Pulihkan Database
                </button>
            </form>
        </div>
    </div>

    <div class="bkp-warning-box">
        <i class="fa-solid fa-shield-halved" style="font-size: 18px; color: #f59e0b; margin-top: 1px; flex-shrink: 0;"></i>
        <div style="line-height: 1.55;">
            <strong>Tips Keamanan Data:</strong> Selalu buat file <em>backup</em> terbaru sebelum melakukan <em>restore</em>, dan salin file <code>.sql</code> secara berkala ke penyimpanan cadangan luar perangkat.
        </div>
    </div>
</div>
@endsection

@section('modals')
<div id="restoreConfirmModal" class="bkp-modal-backdrop">
    <div class="bkp-modal-card">
        <div class="bkp-modal-head">
            <div style="display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <h4 style="font-size: 13.5px; font-weight: 700; margin: 0;">Konfirmasi Restore Database</h4>
            </div>
            <button type="button" onclick="closeRestoreConfirmModal()" style="background: none; border: none; color: #fecaca; font-size: 16px; cursor: pointer;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="bkp-modal-body">
            <p style="margin: 0 0 10px;">
                Anda akan memulihkan database dari file: <strong id="modalRestoreFileName" style="color: var(--mds-navy);">-</strong>
            </p>
            <div class="bkp-modal-alert">
                <strong>Peringatan:</strong> Seluruh data transaksi, produk, dan pengguna yang ada saat ini akan ditimpa sesuai isi file <code>.sql</code>.
            </div>
        </div>

        <div class="bkp-modal-footer">
            <button type="button" onclick="closeRestoreConfirmModal()" class="bkp-modal-cancel">Batal</button>
            <button type="button" onclick="submitRestoreForm()" class="bkp-modal-danger">Ya, Pulihkan Sekarang</button>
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

    document.addEventListener('DOMContentLoaded', function () {
        const dropzone = document.getElementById('bkpDropzone');
        if (!dropzone) return;
        ['dragenter', 'dragover'].forEach(ev => {
            dropzone.addEventListener(ev, () => dropzone.classList.add('is-dragover'));
        });
        ['dragleave', 'drop'].forEach(ev => {
            dropzone.addEventListener(ev, () => dropzone.classList.remove('is-dragover'));
        });
    });

    document.addEventListener('click', function (e) {
        const modal = document.getElementById('restoreConfirmModal');
        if (modal && e.target === modal) closeRestoreConfirmModal();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeRestoreConfirmModal();
    });
</script>
@endsection