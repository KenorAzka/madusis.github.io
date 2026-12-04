@extends('layouts.auth')

@section('title', 'Madusis — Lupa Password')
@section('mobile_subtitle', 'Password Reset Service')

@section('brand_panel')
<div>
    <div class="brand-header">
        <div class="brand-icon"><i class="fa-solid fa-store"></i></div>
        <div>
            <div class="brand-title">MADUSIS</div>
            <div class="brand-subtitle">Password Reset Service</div>
        </div>
    </div>

    <div style="margin-top: 26px;">
        <h1 style="font-size: 22px; font-weight: 700; line-height: 1.35; margin-bottom: 10px;">Pulihkan Akses Akun Anda</h1>
        <p style="font-size: 12px; line-height: 1.65; color: var(--text-muted);">Tautan pemulihan password akan dikirimkan ke alamat email yang terdaftar pada akun Madusis Anda.</p>
    </div>

    <div style="margin-top: 18px; background: var(--surface-elevated); border: 1px solid rgba(56, 189, 248, 0.22); border-radius: 15px; padding: 14px; display: flex; flex-direction: column; gap: 10px; font-size: 11.5px; color: #cbd5e1;">
        <div style="display:flex;align-items:center;gap:10px;"><span style="width:22px;height:22px;border-radius:7px;background:rgba(56,189,248,0.16);color:#7dd3fc;font-size:10.5px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;">1</span><span>Masukkan email terdaftar Anda</span></div>
        <div style="display:flex;align-items:center;gap:10px;"><span style="width:22px;height:22px;border-radius:7px;background:rgba(56,189,248,0.16);color:#7dd3fc;font-size:10.5px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;">2</span><span>Buka tautan reset di kotak masuk / spam</span></div>
        <div style="display:flex;align-items:center;gap:10px;"><span style="width:22px;height:22px;border-radius:7px;background:rgba(56,189,248,0.16);color:#7dd3fc;font-size:10.5px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;">3</span><span>Tetapkan password baru yang aman</span></div>
    </div>
</div>

<div class="brand-footer">
    <span>&copy; {{ date('Y') }} Madusis POS</span>
    <span>Layanan Mandiri</span>
</div>
@endsection

@section('content')
<div class="form-header">
    <h2>Lupa Password</h2>
    <p>Masukkan email Anda untuk menerima tautan pemulihan password</p>
</div>

@if (session('status'))
    <div class="alert-success">
        <i class="fa-solid fa-circle-check" style="margin-top:2px;"></i>
        <span>{{ session('status') }}</span>
    </div>
@endif

@if ($errors->any())
    <div class="alert-danger">
        <i class="fa-solid fa-circle-exclamation" style="margin-top:2px;"></i>
        <span>{{ $errors->first() }}</span>
    </div>
@endif

<form method="POST" action="{{ route('password.email') }}" id="forgotForm">
    @csrf
    <div class="form-group" style="margin-bottom: 18px;">
        <label for="email">Email Terdaftar</label>
        <div class="input-wrapper">
            <i class="fa-regular fa-envelope input-icon-left"></i>
            <input id="email" type="email" class="form-control no-toggle" name="email"
                value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
        </div>
    </div>

    <button type="submit" class="btn-submit" id="forgotSubmitBtn">
        <i class="fa-solid fa-paper-plane" id="forgotBtnIcon"></i>
        <span id="forgotBtnText">Kirim Tautan Reset Password</span>
    </button>
</form>

<div class="auth-footer">
    Sudah ingat password Anda?
    <a href="{{ route('login') }}">Kembali ke Login</a>
</div>
@endsection

@push('scripts')
<script>
    bindSubmitLoading('forgotForm', 'forgotSubmitBtn', 'forgotBtnIcon', 'forgotBtnText', 'Mengirim tautan...');
</script>
@endpush