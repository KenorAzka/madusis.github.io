@extends('layouts.auth')

@section('title', 'Madusis')
@section('mobile_subtitle', 'Password Reset Service')
@section('wrapper_class', 'ref-auth-shell ref-forgot-mode')

@push('styles')
<style>
    .ref-auth-shell {
        max-width: 1020px !important;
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
        border-radius: 24px !important;
        border: 1px solid rgba(148, 163, 184, 0.18) !important;
        background: rgba(13, 25, 44, 0.94) !important;
        padding: 34px 36px !important;
    }
    .ref-auth-shell .form-control {
        border-radius: 999px !important;
        padding-left: 42px !important;
    }
    .ref-auth-shell .btn-submit {
        border-radius: 999px !important;
    }
    .step-guide-row {
        display: flex;
        align-items: center;
        gap: 10px;
        transition: transform 0.2s ease, color 0.2s ease;
    }
    .step-guide-row:hover {
        transform: translateX(3px);
        color: #f8fafc;
    }
    @media (max-width: 860px) {
        .ref-auth-shell {
            grid-template-columns: 1fr !important;
            padding: 10px !important;
            border-radius: 24px !important;
        }
        .ref-auth-shell .form-panel {
            padding: 24px 18px !important;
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
            <div class="brand-subtitle">Password Reset Service</div>
        </div>
    </div>

    <div style="margin-top: 26px;">
        <h1 style="font-size: 28px; font-weight: 800; line-height: 1.2; margin-bottom: 10px;">Pulihkan Akses<br>Akun Anda</h1>
        <p style="font-size: 12px; line-height: 1.65; color: var(--text-muted);">Tautan pemulihan password akan dikirimkan ke alamat email yang terdaftar pada akun Madusis Anda.</p>
    </div>

    <div style="margin-top: 18px; background: var(--surface-elevated); border: 1px solid rgba(56, 189, 248, 0.22); border-radius: 20px; padding: 14px; display: flex; flex-direction: column; gap: 10px; font-size: 11.5px; color: #cbd5e1;">
        <div class="step-guide-row"><span style="width:22px;height:22px;border-radius:999px;background:rgba(56,189,248,0.16);color:#7dd3fc;font-size:10.5px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;">1</span><span>Masukkan email terdaftar Anda</span></div>
        <div class="step-guide-row"><span style="width:22px;height:22px;border-radius:999px;background:rgba(56,189,248,0.16);color:#7dd3fc;font-size:10.5px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;">2</span><span>Buka tautan reset di kotak masuk / spam</span></div>
        <div class="step-guide-row"><span style="width:22px;height:22px;border-radius:999px;background:rgba(56,189,248,0.16);color:#7dd3fc;font-size:10.5px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;">3</span><span>Tetapkan password baru yang aman</span></div>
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