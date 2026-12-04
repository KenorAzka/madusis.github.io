@extends('layouts.auth')

@section('title', 'Madusis — Buat Password Baru')
@section('mobile_subtitle', 'Account Credential Recovery')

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
        <h1 style="font-size: 22px; font-weight: 700; line-height: 1.35; margin-bottom: 10px;">Perbarui Kredensial Akun Anda</h1>
        <p style="font-size: 12px; line-height: 1.65; color: var(--text-muted);">Gunakan kombinasi password yang kuat dan belum pernah dipakai pada layanan lain untuk menjaga keamanan akses sistem Madusis.</p>
    </div>

    <div style="margin-top: 18px; background: var(--surface-elevated); border: 1px solid rgba(56, 189, 248, 0.22); border-radius: 15px; padding: 14px;">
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
    <p>Masukkan email dan password baru untuk menyelesaikan pemulihan akun</p>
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

    <div class="form-group" style="margin-bottom: 14px;">
        <label for="email">Alamat Email</label>
        <div class="input-wrapper">
            <i class="fa-regular fa-envelope input-icon-left"></i>
            <input id="email" type="email" class="form-control no-toggle" name="email"
                value="{{ $email ?? old('email') }}" placeholder="nama@email.com" required autofocus>
        </div>
    </div>

    <div class="form-group" style="margin-bottom: 14px;">
        <label for="password">Password Baru</label>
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
            <ul id="password-requirements" style="list-style:none;display:grid;grid-template-columns:1fr;gap:4px;font-size:10.5px;">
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
        <div id="matchStatus" style="margin-top:7px;padding:8px 11px;border-radius:10px;background:rgba(2,6,23,0.35);border:1px solid rgba(148,163,184,0.12);font-size:11px;display:flex;align-items:center;gap:7px;color:#94a3b8;">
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