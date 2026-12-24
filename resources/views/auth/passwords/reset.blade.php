@extends('layouts.auth')

@section('title', 'Madusis')
@section('mobile_subtitle', 'Account Credential Recovery')
@section('wrapper_class', 'ref-auth-shell ref-reset-mode')

@push('styles')
<style>
    .ref-auth-shell {
        max-width: 1080px !important;
        grid-template-columns: 1.02fr 0.98fr !important;
        align-items: stretch !important;
        padding: 14px !important;
        gap: 14px !important;
        border-radius: 32px !important;
        background: rgba(6, 13, 25, 0.72) !important;
        overflow: hidden !important;
    }
    .ref-auth-shell .brand-panel {
        border-radius: 24px !important;
        border: 1px solid rgba(56, 189, 248, 0.22) !important;
        background: linear-gradient(155deg, rgba(2, 132, 199, 0.22) 0%, rgba(13, 25, 44, 0.96) 58%, rgba(6, 13, 25, 0.99) 100%) !important;
        padding: 32px 34px !important;
    }
    .ref-auth-shell .form-panel {
        justify-content: flex-start !important;
        border-radius: 24px !important;
        border: 1px solid rgba(148, 163, 184, 0.18) !important;
        background: rgba(13, 25, 44, 0.94) !important;
        padding: 30px 34px !important;
    }
    .ref-auth-shell .form-control {
        border-radius: 999px !important;
        padding-left: 42px !important;
    }
    .ref-auth-shell .form-control[readonly] {
        background: rgba(2, 6, 23, 0.55) !important;
        border-color: rgba(148, 163, 184, 0.16) !important;
        color: #cbd5e1 !important;
        cursor: not-allowed;
        user-select: none;
    }
    .ref-auth-shell .form-control[readonly]:focus {
        box-shadow: none !important;
        border-color: rgba(148, 163, 184, 0.16) !important;
    }
    .ref-auth-shell .toggle-password {
        right: 12px !important;
    }
    .ref-auth-shell .btn-submit {
        border-radius: 999px !important;
    }
    .recovery-tip-card {
        margin-top: 18px;
        background: var(--surface-elevated);
        border: 1px solid rgba(56, 189, 248, 0.22);
        border-radius: 20px;
        padding: 15px;
        transition: transform 0.25s ease, border-color 0.25s ease;
    }
    .recovery-tip-card:hover {
        transform: translateY(-2px);
        border-color: rgba(56, 189, 248, 0.45);
    }
    .strength-bar-fill {
        height: 4px;
        border-radius: 999px;
        background: rgba(148, 163, 184, 0.22);
        transition: background-color 0.25s ease, transform 0.25s ease;
    }
    @media (max-width: 860px) {
        .ref-auth-shell {
            grid-template-columns: 1fr !important;
            padding: 10px !important;
            border-radius: 24px !important;
        }
        .ref-auth-shell .form-panel {
            padding: 22px 18px !important;
        }
    }
</style>
@endpush

@section('brand_panel')
<div>
    <div class="brand-header">
        <div class="brand-icon"><i class="fa-solid fa-store"></i></div>
        <div>
            <div class="brand-title">MADUSIS</div>
            <div class="brand-subtitle">Account Credential Recovery</div>
        </div>
    </div>

    <div style="margin-top: 26px;">
        <h1 style="font-size: 28px; font-weight: 800; line-height: 1.2; margin-bottom: 10px;">Perbarui Kredensial<br>Akun Anda</h1>
        <p style="font-size: 12px; line-height: 1.65; color: var(--text-muted);">Gunakan kombinasi password yang kuat dan belum pernah dipakai pada layanan lain untuk menjaga keamanan akses sistem Madusis.</p>
    </div>

    <div class="recovery-tip-card">
        <div style="font-size:11px;font-weight:600;color:#7dd3fc;margin-bottom:6px;display:flex;align-items:center;gap:6px;">
            <i class="fa-solid fa-shield-halved"></i>
            <span>Tips Keamanan Password</span>
        </div>
        <p style="font-size:11px;color:#cbd5e1;line-height:1.55;">Gabungkan huruf besar, huruf kecil, angka, serta simbol, lalu hindari menggunakan informasi pribadi yang mudah ditebak.</p>
    </div>
</div>

<div class="brand-footer">
    <span>&copy; {{ date('Y') }} Madusis POS</span>
    <span>Pemulihan Akun</span>
</div>
@endsection

@section('content')
<div class="form-header">
    <h2>Buat Password Baru</h2>
    <p>Email akun dikunci sesuai tautan pemulihan — masukkan password baru Anda</p>
</div>

@if ($errors->any())
    <div class="alert-danger">
        <i class="fa-solid fa-circle-exclamation" style="margin-top:2px;"></i>
        <span>{{ $errors->first() }}</span>
    </div>
@endif

<form method="POST" action="{{ route('password.update') }}" id="resetForm">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <input type="hidden" name="email" value="{{ $email ?? old('email') }}">

    <div class="form-group" style="margin-bottom: 14px;">
        <label for="email_display">
            <span>Alamat Email</span>
            <span class="label-hint"><i class="fa-solid fa-lock" style="margin-right:3px;"></i>Terkunci</span>
        </label>
        <div class="input-wrapper">
            <i class="fa-regular fa-envelope input-icon-left"></i>
            <input id="email_display" type="email" class="form-control no-toggle"
                value="{{ $email ?? old('email') }}" readonly tabindex="-1" aria-readonly="true">
        </div>
    </div>

    <div class="form-group" style="margin-bottom: 14px;">
        <label for="password">Password Baru</label>
        <div class="input-wrapper">
            <i class="fa-solid fa-lock input-icon-left"></i>
            <input id="password" type="password" class="form-control" name="password"
                placeholder="Minimal 6 karakter" required oninput="validatePassword(this.value); checkPasswordMatch();" autofocus>
            <i class="fa-regular fa-eye toggle-password" onclick="togglePasswordVisibility('password', this)"></i>
        </div>

        <div style="margin-top:8px;padding:10px 12px;border-radius:14px;background:rgba(2,6,23,0.42);border:1px solid rgba(148,163,184,0.14);">
            <div style="display:flex;justify-content:space-between;align-items:center;font-size:10.5px;color:#94a3b8;margin-bottom:6px;">
                <span>Kekuatan Password</span>
                <strong id="strengthLabel" style="color:#fca5a5;">Lemah</strong>
            </div>
            <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:6px;margin-bottom:8px;">
                <div id="bar1" class="strength-bar-fill"></div>
                <div id="bar2" class="strength-bar-fill"></div>
                <div id="bar3" class="strength-bar-fill"></div>
                <div id="bar4" class="strength-bar-fill"></div>
            </div>
            <ul id="password-requirements" style="list-style:none;display:grid;grid-template-columns:1fr 1fr;gap:4px 10px;font-size:10.5px;">
                <li id="length" style="display:flex;align-items:center;gap:6px;color:#fca5a5;"><i class="fa-solid fa-circle-xmark"></i><span>Min. 6 karakter</span></li>
                <li id="letter" style="display:flex;align-items:center;gap:6px;color:#fca5a5;"><i class="fa-solid fa-circle-xmark"></i><span>Huruf besar &amp; kecil</span></li>
                <li id="number" style="display:flex;align-items:center;gap:6px;color:#fca5a5;"><i class="fa-solid fa-circle-xmark"></i><span>Angka (0-9)</span></li>
                <li id="symbol" style="display:flex;align-items:center;gap:6px;color:#fca5a5;"><i class="fa-solid fa-circle-xmark"></i><span>Simbol (!@#$%^&amp;*)</span></li>
            </ul>
        </div>
    </div>

    <div class="form-group" style="margin-bottom: 18px;">
        <label for="password-confirm">Konfirmasi Password Baru</label>
        <div class="input-wrapper">
            <i class="fa-solid fa-shield-check input-icon-left"></i>
            <input id="password-confirm" type="password" class="form-control" name="password_confirmation"
                placeholder="Ulangi password baru" required oninput="checkPasswordMatch()">
            <i class="fa-regular fa-eye toggle-password" onclick="togglePasswordVisibility('password-confirm', this)"></i>
        </div>
        <div id="matchStatus" style="margin-top:7px;padding:8px 12px;border-radius:12px;background:rgba(2,6,23,0.35);border:1px solid rgba(148,163,184,0.12);font-size:11px;display:flex;align-items:center;gap:7px;color:#94a3b8;">
            <i class="fa-regular fa-circle-dot"></i>
            <span>Ketik ulang password baru untuk memastikan cocok.</span>
        </div>
    </div>

    <button type="submit" class="btn-submit" id="resetSubmitBtn">
        <i class="fa-solid fa-key" id="resetBtnIcon"></i>
        <span id="resetBtnText">Simpan Password Baru</span>
    </button>
</form>

<div class="auth-footer">
    Kembali ke halaman masuk?
    <a href="{{ route('login') }}">Login di sini</a>
</div>
@endsection

@push('scripts')
<script>
    bindSubmitLoading('resetForm', 'resetSubmitBtn', 'resetBtnIcon', 'resetBtnText', 'Menyimpan password...');

    function setReqItem(el, ok, labelText) {
        if (!el) return;
        el.style.color = ok ? '#86efac' : '#fca5a5';
        const icon = el.querySelector('i');
        const span = el.querySelector('span');
        if (icon) icon.className = `fa-solid ${ok ? 'fa-circle-check' : 'fa-circle-xmark'}`;
        if (span) span.textContent = labelText;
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
            if (bar) {
                bar.style.background = idx < score ? palette.color : 'rgba(148, 163, 184, 0.22)';
                bar.style.transform = idx < score ? 'scaleY(1.15)' : 'scaleY(1)';
            }
        });

        const labelEl = document.getElementById('strengthLabel');
        if (labelEl) {
            labelEl.textContent = password.length === 0 ? 'Lemah' : palette.text;
            labelEl.style.color = password.length === 0 ? '#fca5a5' : palette.color;
        }
    }

    function checkPasswordMatch() {
        const pass = document.getElementById('password')?.value || '';
        const confirm = document.getElementById('password-confirm')?.value || '';
        const statusEl = document.getElementById('matchStatus');
        if (!statusEl) return;

        if (!confirm) {
            statusEl.style.color = '#94a3b8';
            statusEl.innerHTML = '<i class="fa-regular fa-circle-dot"></i><span>Ketik ulang password baru untuk memastikan cocok.</span>';
            return;
        }
        if (pass === confirm) {
            statusEl.style.color = '#86efac';
            statusEl.innerHTML = '<i class="fa-solid fa-circle-check"></i><span>Password baru cocok</span>';
        } else {
            statusEl.style.color = '#fca5a5';
            statusEl.innerHTML = '<i class="fa-solid fa-circle-xmark"></i><span>Konfirmasi password belum sama</span>';
        }
    }
</script>
@endpush