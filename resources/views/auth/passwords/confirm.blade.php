@extends('layouts.auth')

@section('title', 'Madusis')
@section('wrapper_class', 'single-panel ref-single-shell')
@section('mobile_subtitle', 'Security Verification')

@push('styles')
<style>
    .ref-single-shell {
        max-width: 470px !important;
        padding: 12px !important;
        border-radius: 30px !important;
        background: rgba(6, 13, 25, 0.72) !important;
    }
    .ref-single-shell .form-panel {
        border-radius: 22px !important;
        border: 1px solid rgba(56, 189, 248, 0.22) !important;
        background: rgba(13, 25, 44, 0.94) !important;
        padding: 32px 28px !important;
    }
    .ref-single-shell .form-control {
        border-radius: 999px !important;
        padding-left: 42px !important;
    }
    .ref-single-shell .toggle-password {
        right: 12px !important;
    }
    .ref-single-shell .btn-submit {
        border-radius: 999px !important;
    }
    .confirm-shield-icon {
        width: 56px;
        height: 56px;
        border-radius: 18px;
        margin: 0 auto 16px;
        background: linear-gradient(135deg, #0369a1 0%, #38bdf8 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: 22px;
        box-shadow: 0 12px 26px rgba(2, 132, 199, 0.35);
        animation: verifyPulse 3.4s ease-in-out infinite;
    }
    @keyframes verifyPulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.04); }
    }
    @media (prefers-reduced-motion: reduce) {
        .confirm-shield-icon { animation: none !important; }
    }
</style>
@endpush

@section('content')
<div class="confirm-shield-icon">
    <i class="fa-solid fa-user-shield"></i>
</div>

<div class="form-header" style="text-align: center;">
    <h2>Konfirmasi Password</h2>
    <p>Harap masukkan password akun Anda sebelum melanjutkan ke halaman sensitif</p>
</div>

@if ($errors->any())
    <div class="alert-danger">
        <i class="fa-solid fa-circle-exclamation" style="margin-top:2px;"></i>
        <span>{{ $errors->first() }}</span>
    </div>
@endif

<form method="POST" action="{{ route('password.confirm') }}" id="confirmForm">
    @csrf
    <div class="form-group" style="margin-bottom: 18px;">
        <label for="password">Password</label>
        <div class="input-wrapper">
            <i class="fa-solid fa-lock input-icon-left"></i>
            <input id="password" type="password" class="form-control" name="password"
                placeholder="Masukkan password Anda" required autofocus>
            <i class="fa-regular fa-eye toggle-password" onclick="togglePasswordVisibility('password', this)"></i>
        </div>
    </div>

    <button type="submit" class="btn-submit" id="confirmSubmitBtn">
        <i class="fa-solid fa-shield-check" id="confirmBtnIcon"></i>
        <span id="confirmBtnText">Konfirmasi Password</span>
    </button>
</form>
@endsection

@push('scripts')
<script>
    bindSubmitLoading('confirmForm', 'confirmSubmitBtn', 'confirmBtnIcon', 'confirmBtnText', 'Memverifikasi...');
</script>
@endpush