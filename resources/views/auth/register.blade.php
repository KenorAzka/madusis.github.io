@extends('layouts.auth')

@section('title', 'Madusis — Registrasi Akun Pelanggan')
@section('mobile_subtitle', 'Customer Catalog & Member Portal')

@push('styles')
<style>
    .stepper-bar {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-bottom: 18px;
    }

    .step-pill {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 9px 12px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(148, 163, 184, 0.16);
        color: #94a3b8;
        font-size: 11.5px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        text-align: left;
    }

    .step-pill.is-active {
        background: rgba(2, 132, 199, 0.16);
        border-color: rgba(56, 189, 248, 0.45);
        color: #f8fafc;
    }

    .step-pill.is-done {
        border-color: rgba(52, 211, 153, 0.35);
        color: #a7f3d0;
    }

    .step-badge {
        width: 22px;
        height: 22px;
        border-radius: 7px;
        background: rgba(148, 163, 184, 0.16);
        color: #cbd5e1;
        font-size: 11px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .step-pill.is-active .step-badge {
        background: linear-gradient(135deg, #0369a1 0%, #38bdf8 100%);
        color: #ffffff;
    }

    .step-pill.is-done .step-badge {
        background: rgba(16, 185, 129, 0.22);
        color: #6ee7b7;
    }

    .step-panel {
        display: none;
        animation: fadeStep 0.25s ease;
    }

    .step-panel.is-active {
        display: block;
    }

    @keyframes fadeStep {
        from { opacity: 0; transform: translateY(6px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .step-actions {
        display: flex;
        gap: 10px;
        margin-top: 16px;
    }

    .btn-secondary-step {
        min-height: 46px;
        padding: 12px 16px;
        border-radius: 12px;
        border: 1px solid rgba(148, 163, 184, 0.28);
        background: rgba(255, 255, 255, 0.04);
        color: #e2e8f0;
        font-family: 'Poppins', sans-serif;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }

    .btn-secondary-step:hover {
        background: rgba(255, 255, 255, 0.09);
        border-color: rgba(56, 189, 248, 0.45);
    }

    .step-hint-error {
        display: none;
        align-items: center;
        gap: 8px;
        margin-top: 10px;
        padding: 9px 12px;
        border-radius: 10px;
        background: rgba(239, 68, 68, 0.14);
        border: 1px solid rgba(248, 113, 113, 0.35);
        color: #fecaca;
        font-size: 11.5px;
    }
</style>
@endpush

@section('brand_panel')
<div>
    <div class="brand-header">
        <div class="brand-icon"><i class="fa-solid fa-store"></i></div>
        <div>
            <div class="brand-title">MADUSIS</div>
            <div class="brand-subtitle">Customer Catalog &amp; Member Portal</div>
        </div>
    </div>

    <div style="margin-top: 22px;">
        <h1 style="font-size: 22px; font-weight: 700; line-height: 1.35; margin-bottom: 8px;">Cek Ketersediaan Produk Sebelum ke Toko</h1>
        <p style="font-size: 12px; line-height: 1.6; color: var(--text-muted);">Daftar akun pelanggan untuk memantau ketersediaan barang toko secara langsung serta melihat riwayat transaksi dan kasbon Anda.</p>
    </div>

    <div style="margin-top: 18px; background: var(--surface-elevated); border: 1px solid rgba(56, 189, 248, 0.22); border-radius: 16px; padding: 14px 15px;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:9px;font-size:11px;font-weight:600;color:#e0f2fe;">
            <span><i class="fa-solid fa-boxes-stacked" style="color:#38bdf8;margin-right:6px;"></i>Pratinjau Katalog Live</span>
            <span style="font-size:10px;color:#7dd3fc;">Read-Only</span>
        </div>
        <input type="text" id="miniCatalogFilter" placeholder="Cari barang (Beras, Minyak, Gula)..."
            oninput="filterMiniCatalog(this.value)"
            style="width:100%;min-height:36px;padding:7px 10px;border-radius:9px;border:1px solid rgba(148,163,184,0.2);background:rgba(6,13,25,0.65);color:#f8fafc;font-family:'Poppins',sans-serif;font-size:11px;outline:none;margin-bottom:8px;">
        <div id="miniProductList" style="display:flex;flex-direction:column;gap:6px;">
            <div class="mini-product-item" data-name="beras premium 5kg" style="display:flex;align-items:center;justify-content:space-between;padding:6px 9px;border-radius:8px;background:rgba(255,255,255,0.03);font-size:11px;color:#cbd5e1;">
                <span>Beras Premium 5kg</span>
                <span style="font-size:9.5px;font-weight:600;padding:2px 7px;border-radius:6px;background:rgba(16,185,129,0.16);color:#6ee7b7;">Tersedia</span>
            </div>
            <div class="mini-product-item" data-name="minyak goreng 2l" style="display:flex;align-items:center;justify-content:space-between;padding:6px 9px;border-radius:8px;background:rgba(255,255,255,0.03);font-size:11px;color:#cbd5e1;">
                <span>Minyak Goreng 2L</span>
                <span style="font-size:9.5px;font-weight:600;padding:2px 7px;border-radius:6px;background:rgba(16,185,129,0.16);color:#6ee7b7;">Tersedia</span>
            </div>
            <div class="mini-product-item" data-name="gula pasir 1kg" style="display:flex;align-items:center;justify-content:space-between;padding:6px 9px;border-radius:8px;background:rgba(255,255,255,0.03);font-size:11px;color:#cbd5e1;">
                <span>Gula Pasir 1kg</span>
                <span style="font-size:9.5px;font-weight:600;padding:2px 7px;border-radius:6px;background:rgba(16,185,129,0.16);color:#6ee7b7;">Tersedia</span>
            </div>
        </div>
    </div>
</div>

<div class="brand-footer">
    <span>&copy; {{ date('Y') }} Madusis POS</span>
    <span>Data Terlindungi</span>
</div>
@endsection

@section('content')
<div class="form-header" style="margin-bottom: 14px;">
    <h2>Buat Akun Pelanggan</h2>
    <p id="stepSubtitle">Langkah 1 dari 2 — Lengkapi identitas dasar Anda</p>
</div>

<div class="stepper-bar" role="tablist">
    <button type="button" class="step-pill is-active" id="stepPill1" onclick="goToStep(1)">
        <span class="step-badge">1</span>
        <span>Identitas</span>
    </button>
    <button type="button" class="step-pill" id="stepPill2" onclick="handleStep2PillClick()">
        <span class="step-badge">2</span>
        <span>Password</span>
    </button>
</div>

@if ($errors->any())
    <div class="alert-danger">
        <i class="fa-solid fa-circle-exclamation" style="margin-top:2px;"></i>
        <span>{{ $errors->first() }}</span>
    </div>
@endif

<div id="stepClientError" class="step-hint-error">
    <i class="fa-solid fa-circle-info"></i>
    <span id="stepClientErrorText"></span>
</div>

<form method="POST" action="{{ route('register') }}" id="registerForm">
    @csrf

    <!-- STEP 1: IDENTITAS -->
    <div class="step-panel is-active" id="stepPanel1">
        <div class="form-group" style="margin-bottom: 14px;">
            <label for="name">Nama Lengkap</label>
            <div class="input-wrapper">
                <i class="fa-regular fa-user input-icon-left"></i>
                <input id="name" type="text" class="form-control no-toggle" name="name"
                    value="{{ old('name') }}" placeholder="Masukkan nama lengkap Anda" required autofocus>
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 14px;">
            <label for="email">
                <span>Alamat Email</span>
                <span class="label-hint">Verifikasi</span>
            </label>
            <div class="input-wrapper">
                <i class="fa-regular fa-envelope input-icon-left"></i>
                <input id="email" type="email" class="form-control no-toggle" name="email"
                    value="{{ old('email') }}" placeholder="nama@email.com" required>
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 6px;">
            <label for="phone">
                <span>No. WhatsApp</span>
                <span class="label-hint" id="phoneCounter">0 digit</span>
            </label>
            <div class="input-wrapper">
                <i class="fa-brands fa-whatsapp input-icon-left"></i>
                <input id="phone" type="text" class="form-control no-toggle" name="phone"
                    value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" required oninput="formatPhoneInput(this)">
            </div>
        </div>

        <div class="step-actions">
            <button type="button" class="btn-submit" onclick="goToStep(2)">
                <span>Lanjut ke Password</span>
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>
    </div>

    <!-- STEP 2: PASSWORD -->
    <div class="step-panel" id="stepPanel2">
        <div class="form-group" style="margin-bottom: 14px;">
            <label for="password">Password</label>
            <div class="input-wrapper">
                <i class="fa-solid fa-lock input-icon-left"></i>
                <input id="password" type="password" class="form-control" name="password"
                    placeholder="Minimal 6 karakter" required oninput="validatePassword(this.value); checkPasswordMatch();">
                <i class="fa-regular fa-eye toggle-password" onclick="togglePasswordVisibility('password', this)"></i>
            </div>

            <div style="margin-top:8px;padding:10px 12px;border-radius:11px;background:rgba(2,6,23,0.42);border:1px solid rgba(148,163,184,0.14);">
                <div style="display:flex;justify-content:space-between;align-items:center;font-size:10.5px;color:#94a3b8;margin-bottom:6px;">
                    <span>Kekuatan Password</span>
                    <strong id="strengthLabel" style="color:#fca5a5;">Lemah</strong>
                </div>
                <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:6px;margin-bottom:8px;">
                    <div id="bar1" style="height:4px;border-radius:999px;background:rgba(148,163,184,0.22);transition:background 0.25s ease;"></div>
                    <div id="bar2" style="height:4px;border-radius:999px;background:rgba(148,163,184,0.22);transition:background 0.25s ease;"></div>
                    <div id="bar3" style="height:4px;border-radius:999px;background:rgba(148,163,184,0.22);transition:background 0.25s ease;"></div>
                    <div id="bar4" style="height:4px;border-radius:999px;background:rgba(148,163,184,0.22);transition:background 0.25s ease;"></div>
                </div>
                <ul id="password-requirements" style="list-style:none;display:grid;grid-template-columns:1fr 1fr;gap:4px 10px;font-size:10.5px;">
                    <li id="length" style="display:flex;align-items:center;gap:6px;color:#fca5a5;"><i class="fa-solid fa-circle-xmark"></i><span>Min. 6 karakter</span></li>
                    <li id="letter" style="display:flex;align-items:center;gap:6px;color:#fca5a5;"><i class="fa-solid fa-circle-xmark"></i><span>Huruf besar &amp; kecil</span></li>
                    <li id="number" style="display:flex;align-items:center;gap:6px;color:#fca5a5;"><i class="fa-solid fa-circle-xmark"></i><span>Angka (0-9)</span></li>
                    <li id="symbol" style="display:flex;align-items:center;gap:6px;color:#fca5a5;"><i class="fa-solid fa-circle-xmark"></i><span>Simbol (!@#$%^&amp;*)</span></li>
                </ul>
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 6px;">
            <label for="password_confirmation">Konfirmasi Password</label>
            <div class="input-wrapper">
                <i class="fa-solid fa-shield-check input-icon-left"></i>
                <input id="password_confirmation" type="password" class="form-control"
                    name="password_confirmation" placeholder="Ulangi password" required oninput="checkPasswordMatch()">
                <i class="fa-regular fa-eye toggle-password" onclick="togglePasswordVisibility('password_confirmation', this)"></i>
            </div>
            <div id="matchStatus" style="margin-top:8px;padding:9px 11px;border-radius:11px;background:rgba(2,6,23,0.35);border:1px solid rgba(148,163,184,0.12);font-size:11px;display:flex;align-items:center;gap:7px;color:#94a3b8;">
                <i class="fa-regular fa-circle-dot"></i>
                <span>Ketik ulang password untuk memastikan cocok.</span>
            </div>
        </div>

        <div class="step-actions">
            <button type="button" class="btn-secondary-step" onclick="goToStep(1)">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali</span>
            </button>
            <button type="submit" class="btn-submit" id="registerSubmitBtn" style="flex:1;">
                <i class="fa-solid fa-user-plus" id="registerBtnIcon"></i>
                <span id="registerBtnText">Daftar Akun</span>
            </button>
        </div>
    </div>
</form>

<div class="auth-footer">
    Sudah memiliki akun?
    <a href="{{ route('login') }}">Masuk di sini</a>
</div>
@endsection

@push('scripts')
<script>
    bindSubmitLoading('registerForm', 'registerSubmitBtn', 'registerBtnIcon', 'registerBtnText', 'Mendaftarkan akun...');

    function showStepError(msg) {
        const box = document.getElementById('stepClientError');
        const text = document.getElementById('stepClientErrorText');
        if (box && text) {
            text.textContent = msg;
            box.style.display = 'flex';
        }
    }

    function clearStepError() {
        const box = document.getElementById('stepClientError');
        if (box) box.style.display = 'none';
    }

    function validateStep1() {
        const nameEl = document.getElementById('name');
        const emailEl = document.getElementById('email');
        const phoneEl = document.getElementById('phone');

        const name = (nameEl?.value || '').trim();
        const email = (emailEl?.value || '').trim();
        const phone = (phoneEl?.value || '').replace(/\D/g, '');

        if (!name) {
            showStepError('Nama lengkap wajib diisi sebelum lanjut.');
            nameEl?.focus();
            return false;
        }
        if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            showStepError('Masukkan alamat email yang valid.');
            emailEl?.focus();
            return false;
        }
        if (phone.length < 9) {
            showStepError('No. WhatsApp minimal 9 digit.');
            phoneEl?.focus();
            return false;
        }

        clearStepError();
        return true;
    }

    function goToStep(stepNumber) {
        if (stepNumber === 2 && !validateStep1()) {
            return;
        }

        clearStepError();
        const panel1 = document.getElementById('stepPanel1');
        const panel2 = document.getElementById('stepPanel2');
        const pill1 = document.getElementById('stepPill1');
        const pill2 = document.getElementById('stepPill2');
        const subtitle = document.getElementById('stepSubtitle');

        if (stepNumber === 1) {
            panel1?.classList.add('is-active');
            panel2?.classList.remove('is-active');
            pill1?.classList.add('is-active');
            pill2?.classList.remove('is-active');
            if (subtitle) subtitle.textContent = 'Langkah 1 dari 2 — Lengkapi identitas dasar Anda';
            document.getElementById('name')?.focus();
        } else {
            panel1?.classList.remove('is-active');
            panel2?.classList.add('is-active');
            pill1?.classList.remove('is-active');
            pill1?.classList.add('is-done');
            pill2?.classList.add('is-active');
            if (subtitle) subtitle.textContent = 'Langkah 2 dari 2 — Atur password akun Anda';
            document.getElementById('password')?.focus();
        }
    }

    function handleStep2PillClick() {
        goToStep(2);
    }

    function filterMiniCatalog(keyword) {
        const q = (keyword || '').toLowerCase().trim();
        document.querySelectorAll('#miniProductList .mini-product-item').forEach((item) => {
            const name = item.getAttribute('data-name') || '';
            item.style.display = name.includes(q) ? 'flex' : 'none';
        });
    }

    function setReqItem(el, ok, labelText) {
        if (!el) return;
        el.style.color = ok ? '#86efac' : '#fca5a5';
        el.innerHTML = `<i class="fa-solid ${ok ? 'fa-circle-check' : 'fa-circle-xmark'}"></i><span>${labelText}</span>`;
    }

    function validatePassword(password) {
        const hasLength = password.length >= 6;
        const hasLetter = /(?=.*[a-z])(?=.*[A-Z])/.test(password);
        const hasNumber = /\d/.test(password);
        const hasSymbol = /[^A-Za-z0-9\s]/.test(password);

        setReqItem(document.getElementById('length'), hasLength, 'Min. 6 karakter');
        setReqItem(document.getElementById('letter'), hasLetter, 'Huruf besar & kecil');
        setReqItem(document.getElementById('number'), hasNumber, 'Angka (0-9)');
        setReqItem(document.getElementById('symbol'), hasSymbol, 'Simbol (!@#$%^&*)');

        const score = [hasLength, hasLetter, hasNumber, hasSymbol].filter(Boolean).length;
        const palette = score === 4
            ? { color: '#4ade80', text: 'Sangat Kuat' }
            : score === 3
                ? { color: '#38bdf8', text: 'Kuat' }
                : score === 2
                    ? { color: '#facc15', text: 'Sedang' }
                    : { color: '#f87171', text: 'Lemah' };

        [1, 2, 3, 4].forEach((n, idx) => {
            const bar = document.getElementById(`bar${n}`);
            if (bar) bar.style.background = idx < score ? palette.color : 'rgba(148, 163, 184, 0.22)';
        });

        const labelEl = document.getElementById('strengthLabel');
        if (labelEl) {
            labelEl.textContent = password.length === 0 ? 'Lemah' : palette.text;
            labelEl.style.color = password.length === 0 ? '#fca5a5' : palette.color;
        }
    }

    function checkPasswordMatch() {
        const pass = document.getElementById('password')?.value || '';
        const confirm = document.getElementById('password_confirmation')?.value || '';
        const statusEl = document.getElementById('matchStatus');
        if (!statusEl) return;

        if (!confirm) {
            statusEl.style.color = '#94a3b8';
            statusEl.innerHTML = '<i class="fa-regular fa-circle-dot"></i><span>Ketik ulang password untuk memastikan cocok.</span>';
            return;
        }
        if (pass === confirm) {
            statusEl.style.color = '#86efac';
            statusEl.innerHTML = '<i class="fa-solid fa-circle-check"></i><span>Password cocok</span>';
        } else {
            statusEl.style.color = '#fca5a5';
            statusEl.innerHTML = '<i class="fa-solid fa-circle-xmark"></i><span>Konfirmasi password belum sama</span>';
        }
    }

    function formatPhoneInput(inputEl) {
        const digitsOnly = (inputEl.value || '').replace(/\D/g, '').slice(0, 15);
        inputEl.value = digitsOnly;
        const counter = document.getElementById('phoneCounter');
        if (counter) counter.textContent = `${digitsOnly.length} digit`;
    }

    document.addEventListener('DOMContentLoaded', () => {
        const passInput = document.getElementById('password');
        const phoneInput = document.getElementById('phone');
        if (passInput && passInput.value) { validatePassword(passInput.value); checkPasswordMatch(); }
        if (phoneInput && phoneInput.value) { formatPhoneInput(phoneInput); }
    });
</script>
@endpush