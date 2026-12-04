@extends('layouts.auth')

@section('title', 'Madusis — Masuk ke Sistem')
@section('mobile_subtitle', 'Smart POS & Store Control')

@section('brand_panel')
<div>
    <div class="brand-header">
        <div class="brand-icon"><i class="fa-solid fa-store"></i></div>
        <div>
            <div class="brand-title">MADUSIS</div>
            <div class="brand-subtitle">Smart POS &amp; Store Control</div>
        </div>
    </div>

    <div style="margin-top: 24px;">
        <h1 style="font-size: 23px; font-weight: 700; line-height: 1.35; margin-bottom: 8px;">Kendali Penuh Operasional Toko</h1>
        <p style="font-size: 12.5px; line-height: 1.6; color: var(--text-muted);">Masuk untuk mengelola transaksi kasir, stok barang, dan riwayat pelanggan dalam satu sistem.</p>
    </div>
</div>

<div class="brand-footer">
    <span>&copy; {{ date('Y') }} Madusis POS</span>
    <span>Akses Terenkripsi</span>
</div>
@endsection

@section('content')
<div class="form-header">
    <h2>Masuk ke Akun Anda</h2>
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

    <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin:6px 0 20px;font-size:12px;">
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