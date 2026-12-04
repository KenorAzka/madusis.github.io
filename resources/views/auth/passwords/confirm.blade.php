@extends('layouts.auth')

@section('title', 'Madusis — Konfirmasi Password')
@section('wrapper_class', 'single-panel')
@section('mobile_subtitle', 'Security Verification')

@section('content')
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