@extends('layouts.auth')

@section('title', 'Madusis — Verifikasi Alamat Email')
@section('wrapper_class', 'single-panel')
@section('mobile_subtitle', 'Email Verification')

@section('content')
<div style="width:52px;height:52px;border-radius:15px;margin:0 auto 16px;background:linear-gradient(135deg,#0369a1 0%,#38bdf8 100%);display:flex;align-items:center;justify-content:center;color:#ffffff;font-size:21px;box-shadow:0 12px 26px rgba(2,132,199,0.35);">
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
            <button type="submit" style="background:none;border:none;color:#94a3b8;font-family:'Poppins',sans-serif;font-size:12px;font-weight:500;cursor:pointer;">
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