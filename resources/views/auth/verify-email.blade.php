@extends('layouts.auth')

@section('title', 'Madusis')
@section('wrapper_class', 'single-panel ref-single-shell')
@section('mobile_subtitle', 'Email Verification')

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
    .ref-single-shell .btn-submit {
        border-radius: 999px !important;
    }
    .verify-badge-icon {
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
        animation: verifyFloat 3.6s ease-in-out infinite;
    }
    @keyframes verifyFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-4px); }
    }
    @media (prefers-reduced-motion: reduce) {
        .verify-badge-icon { animation: none !important; }
    }
</style>
@endpush

@section('content')
<div class="verify-badge-icon">
    <i class="fa-regular fa-envelope-open"></i>
</div>

<div class="form-header" style="text-align: center; margin-bottom: 16px;">
    <h2>Verifikasi Alamat Email Anda</h2>
    <p>Sebelum melanjutkan, mohon periksa kotak masuk atau folder spam email Anda untuk tautan verifikasi. Jika belum menerima, klik tombol di bawah untuk mengirim ulang.</p>
</div>

@if (session('message'))
    <div class="alert-success">
        <i class="fa-solid fa-circle-check" style="margin-top:2px;"></i>
        <span>Tautan verifikasi baru telah dikirim ke alamat email Anda.</span>
    </div>
@endif

<form method="POST" action="{{ route('verification.send') }}" id="verifyForm">
    @csrf
    <button type="submit" class="btn-submit" id="verifySubmitBtn">
        <i class="fa-solid fa-rotate-right" id="verifyBtnIcon"></i>
        <span id="verifyBtnText">Kirim Ulang Email Verifikasi</span>
    </button>
</form>

<div class="auth-footer">
    @if (Route::has('logout'))
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit" style="background:none;border:none;color:#94a3b8;font-family:'Poppins',sans-serif;font-size:12px;font-weight:500;cursor:pointer;transition:color 0.2s ease;">
                <i class="fa-solid fa-right-from-bracket" style="margin-right:4px;"></i>Keluar Akun
            </button>
        </form>
    @elseif (Route::has('login'))
        <a href="{{ route('login') }}">Kembali ke Login</a>
    @endif
</div>
@endsection

@push('scripts')
<script>
    bindSubmitLoading('verifyForm', 'verifySubmitBtn', 'verifyBtnIcon', 'verifyBtnText', 'Mengirim ulang...');
</script>
@endpush