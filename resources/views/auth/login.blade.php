@extends('layouts.auth')

@section('title', 'Madusis')
@section('mobile_subtitle', 'Smart POS & Store Control')
@section('wrapper_class', 'ref-auth-shell ref-login-mode')

@push('styles')
<style>
    .ref-auth-shell {
        max-width: 1080px !important;
        min-height: 620px;
        grid-template-columns: 1.05fr 0.95fr !important;
        padding: 14px !important;
        gap: 14px !important;
        border-radius: 32px !important;
        background: rgba(6, 13, 25, 0.72) !important;
    }
    .ref-auth-shell .brand-panel {
        border-radius: 24px !important;
        border: 1px solid rgba(56, 189, 248, 0.22) !important;
        background: linear-gradient(160deg, rgba(2, 132, 199, 0.24) 0%, rgba(13, 25, 44, 0.96) 58%, rgba(6, 13, 25, 0.99) 100%) !important;
        padding: 32px 34px !important;
    }
    .ref-auth-shell .form-panel {
        border-radius: 24px !important;
        border: 1px solid rgba(148, 163, 184, 0.18) !important;
        background: rgba(13, 25, 44, 0.92) !important;
        padding: 36px 40px !important;
    }
    .ref-auth-shell .form-header h2 {
        font-size: 30px !important;
        font-weight: 800 !important;
        letter-spacing: -0.02em;
    }
    .ref-auth-shell .form-control {
        border-radius: 999px !important;
        padding-left: 42px !important;
    }
    .ref-auth-shell .toggle-password {
        right: 12px !important;
    }
    .ref-auth-shell .btn-submit {
        border-radius: 999px !important;
    }
    .ref-mockup-card {
        margin-top: 22px;
        background: rgba(6, 13, 25, 0.55);
        border: 1px solid rgba(56, 189, 248, 0.25);
        border-radius: 22px;
        padding: 18px;
        transition: border-color 0.25s ease, transform 0.25s ease;
    }
    .ref-mockup-card:hover {
        border-color: rgba(56, 189, 248, 0.45);
        transform: translateY(-2px);
    }
    .ref-mockup-bars {
        display: flex;
        align-items: flex-end;
        gap: 8px;
        height: 54px;
        margin-top: 12px;
    }
    .ref-mockup-bars span {
        flex: 1;
        border-radius: 8px 8px 2px 2px;
        background: linear-gradient(180deg, #38bdf8 0%, #0284c7 100%);
        transform-origin: bottom;
        animation: barPulseSoft 3.4s ease-in-out infinite;
    }
    .ref-mockup-bars span:nth-child(2) { animation-delay: 0.25s; }
    .ref-mockup-bars span:nth-child(3) { animation-delay: 0.5s; }
    .ref-mockup-bars span:nth-child(4) { animation-delay: 0.75s; }
    .ref-mockup-bars span:nth-child(5) { animation-delay: 1s; }

    @keyframes barPulseSoft {
        0%, 100% { transform: scaleY(1); opacity: 0.86; }
        50% { transform: scaleY(1.09); opacity: 1; }
    }

    @media (prefers-reduced-motion: reduce) {
        .ref-mockup-bars span { animation: none !important; }
    }

    @media (max-width: 860px) {
        .ref-auth-shell {
            grid-template-columns: 1fr !important;
            padding: 10px !important;
            border-radius: 24px !important;
        }
        .ref-auth-shell .form-panel {
            padding: 24px 20px !important;
        }
    }
</style>
@endpush

@section('brand_panel')
<div>
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:24px;">
        <div class="brand-header">
            <div class="brand-icon"><i class="fa-solid fa-store"></i></div>
            <div>
                <div class="brand-title">MADUSIS</div>
                <div class="brand-subtitle">Smart POS &amp; Store Control</div>
            </div>
        </div>
        <span style="font-size:11px;color:#7dd3fc;">Kasir &amp; Admin</span>
    </div>

    <h1 style="font-size:34px;font-weight:800;line-height:1.1;letter-spacing:-0.02em;margin-bottom:10px;">Manage<br>your store.</h1>
    <p style="font-size:12.5px;line-height:1.6;color:var(--text-muted);">Masuk untuk mengelola transaksi kasir, stok barang, dan riwayat pelanggan dalam satu sistem.</p>

    <div class="ref-mockup-card">
        <div style="display:flex;justify-content:space-between;align-items:center;font-size:11px;color:#cbd5e1;">
            <span>Shift &amp; Cashflow</span>
            <strong style="color:#38bdf8;">Live</strong>
        </div>
        <div class="ref-mockup-bars" aria-hidden="true">
            <span style="height:40%;"></span>
            <span style="height:68%;"></span>
            <span style="height:52%;"></span>
            <span style="height:95%;"></span>
            <span style="height:76%;"></span>
        </div>
    </div>
</div>

<div class="brand-footer">
    <span>&copy; {{ date('Y') }} Madusis POS</span>
    <span>Akses Terenkripsi</span>
</div>
@endsection

@section('content')
<div class="form-header">
    <h2>Sign In</h2>
    <p>Gunakan email dan password terdaftar untuk melanjutkan</p>
</div>

@if ($errors->any())
    <div class="alert-danger">
        <i class="fa-solid fa-circle-exclamation" style="margin-top:2px;"></i>
        <span>{{ $errors->first() }}</span>
    </div>
@endif

<form method="POST" action="{{ route('login') }}" id="loginForm">
    @csrf
    <div class="form-group" style="margin-bottom: 16px;">
        <label for="email">Alamat Email</label>
        <div class="input-wrapper">
            <i class="fa-regular fa-envelope input-icon-left"></i>
            <input id="email" type="email" class="form-control no-toggle" name="email"
                value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
        </div>
    </div>

    <div class="form-group" style="margin-bottom: 14px;">
        <label for="password">Password</label>
        <div class="input-wrapper">
            <i class="fa-solid fa-lock input-icon-left"></i>
            <input id="password" type="password" class="form-control" name="password"
                placeholder="Masukkan password Anda" required>
            <i class="fa-regular fa-eye toggle-password" onclick="togglePasswordVisibility('password', this)"></i>
        </div>
    </div>

    <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin:6px 0 22px;font-size:12px;">
        <label style="display:inline-flex;align-items:center;gap:8px;color:#cbd5e1;cursor:pointer;">
            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }} style="width:15px;height:15px;accent-color:#0284c7;">
            <span>Ingat sesi saya</span>
        </label>
        @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" style="color:#7dd3fc;text-decoration:none;font-weight:500;">Lupa Password?</a>
        @endif
    </div>

    <button type="submit" class="btn-submit" id="loginSubmitBtn">
        <i class="fa-solid fa-right-to-bracket" id="loginBtnIcon"></i>
        <span id="loginBtnText">Masuk ke Sistem</span>
    </button>
</form>

@if (Route::has('register'))
    <div class="auth-footer">
        Belum memiliki akun pelanggan?
        <a href="{{ route('register') }}">Daftar sekarang</a>
    </div>
@endif
@endsection

@push('scripts')
<script>
    bindSubmitLoading('loginForm', 'loginSubmitBtn', 'loginBtnIcon', 'loginBtnText', 'Memproses masuk...');
</script>
@endpush