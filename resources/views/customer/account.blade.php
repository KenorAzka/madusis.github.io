@extends('layouts.customer')

@section('title', 'Profil & Pengaturan Akun - MADUSIS')

@section('styles')
<style>
    .account-page {
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .account-hero {
        background: linear-gradient(125deg, #1c2a3a 0%, #0f3d5e 55%, #0284c7 100%);
        color: #ffffff;
        border-radius: var(--radius-lg);
        padding: 22px 26px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        box-shadow: 0 12px 28px rgba(28, 42, 58, 0.14);
    }

    .account-hero-title {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .account-hero-desc {
        font-size: 12.5px;
        color: rgba(255, 255, 255, 0.85);
    }

    .level-summary-box {
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.24);
        backdrop-filter: blur(8px);
        border-radius: 14px;
        padding: 10px 16px;
        text-align: right;
    }

    .level-summary-label {
        font-size: 11px;
        color: rgba(255, 255, 255, 0.78);
        display: block;
    }

    .level-summary-value {
        font-size: 15px;
        font-weight: 800;
        color: #ffffff;
    }

    .alert-banner {
        border-radius: var(--radius-md);
        padding: 13px 16px;
        font-size: 12.5px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .alert-success {
        background: var(--success-soft);
        color: var(--success);
        border: 1px solid rgba(21, 128, 61, 0.2);
    }

    .alert-error {
        background: var(--danger-soft);
        color: var(--danger);
        border: 1px solid rgba(220, 38, 38, 0.2);
        align-items: flex-start;
        flex-direction: column;
        gap: 6px;
    }

    .alert-error ul {
        margin-left: 18px;
        font-weight: 500;
    }

    .account-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;
        align-items: start;
    }

    .account-card {
        background: var(--surface);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 20px 22px;
        box-shadow: var(--shadow-sm);
    }

    .account-card-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--ink-primary);
        margin-bottom: 4px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .account-card-title i {
        color: var(--accent);
    }

    .account-card-subtitle {
        font-size: 12px;
        color: var(--ink-muted);
        margin-bottom: 18px;
    }

    .form-group {
        margin-bottom: 14px;
    }

    .form-label {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 12px;
        font-weight: 600;
        color: var(--ink-secondary);
        margin-bottom: 6px;
    }

    .locked-tag {
        font-size: 10.5px;
        font-weight: 700;
        color: var(--ink-muted);
        background: #f1f5f9;
        padding: 2px 8px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .form-control {
        width: 100%;
        padding: 10px 13px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        background: var(--surface-muted);
        color: var(--ink-primary);
        font-size: 13px;
        outline: none;
        transition: border-color 0.18s ease, background 0.18s ease, box-shadow 0.18s ease;
    }

    .form-control:focus {
        background: #ffffff;
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
    }

    .form-control[readonly] {
        background: #eef2f6;
        color: var(--ink-muted);
        cursor: not-allowed;
        border-color: #e2e8f0;
    }

    .form-control[readonly]:focus {
        box-shadow: none;
        border-color: #e2e8f0;
    }

    .field-error {
        font-size: 11.5px;
        color: var(--danger);
        margin-top: 5px;
        font-weight: 500;
    }

    .form-hint {
        font-size: 11px;
        color: var(--ink-muted);
        margin-top: 5px;
    }

    .btn-primary-submit {
        background: linear-gradient(135deg, var(--navy), var(--accent));
        color: #ffffff;
        border: none;
        padding: 10px 18px;
        border-radius: 10px;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: transform 0.16s ease, box-shadow 0.16s ease;
        box-shadow: 0 6px 14px rgba(2, 132, 199, 0.22);
    }

    .btn-primary-submit:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 18px rgba(2, 132, 199, 0.3);
    }

    @media (max-width: 768px) {
        .account-page {
            gap: 14px;
        }

        .account-hero {
            padding: 18px;
            border-radius: 16px;
        }

        .account-hero-title {
            font-size: 17px;
        }

        .level-summary-box {
            width: 100%;
            text-align: left;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .account-grid {
            grid-template-columns: 1fr;
            gap: 14px;
        }

        .account-card {
            padding: 16px;
        }

        .btn-primary-submit {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endsection

@section('content')
<div class="account-page">
    <section class="account-hero">
        <div>
            <h1 class="account-hero-title">Profil & Pengaturan Akun</h1>
            <p class="account-hero-desc">
                Kelola nama/username, nomor telepon, dan password akun pelanggan Anda.
            </p>
        </div>
        <div class="level-summary-box">
            <span class="level-summary-label">Level Customer</span>
            <span class="level-summary-value">{{ $levelLabel }}</span>
        </div>
    </section>

    @if(session('success'))
        <div class="alert-banner alert-success">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="alert-banner alert-error">
            <div><i class="fa-solid fa-circle-exclamation"></i> <strong>Periksa kembali input Anda:</strong></div>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="account-grid">
        <!-- Form Data Profil -->
        <section class="account-card">
            <h2 class="account-card-title">
                <i class="fa-solid fa-id-card"></i>
                <span>Informasi Profil</span>
            </h2>
            <p class="account-card-subtitle">
                Email tidak dapat diubah. Level pelanggan saat ini: <strong>{{ $levelLabel }}</strong>.
            </p>

            <form method="POST" action="{{ route('customer.account.update') }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="customerLevelView" class="form-label">
                        <span>Level Customer</span>
                        <span class="locked-tag"><i class="fa-solid fa-award"></i> Info Akun</span>
                    </label>
                    <input type="text"
                           id="customerLevelView"
                           class="form-control"
                           value="{{ $levelLabel }}"
                           readonly>
                </div>

                <div class="form-group">
                    <label for="customerEmail" class="form-label">
                        <span>Alamat Email</span>
                        <span class="locked-tag"><i class="fa-solid fa-lock"></i> Terkunci</span>
                    </label>
                    <input type="email"
                           id="customerEmail"
                           class="form-control"
                           value="{{ $user->email }}"
                           readonly>
                    <div class="form-hint">Email tidak dapat diganti setelah akun terdaftar.</div>
                </div>

                <div class="form-group">
                    <label for="customerName" class="form-label">
                        <span>Nama / Username</span>
                    </label>
                    <input type="text"
                           id="customerName"
                           name="name"
                           class="form-control"
                           value="{{ old('name', $user->name) }}"
                           required>
                    @error('name')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="customerPhone" class="form-label">
                        <span>Nomor Telepon / WhatsApp</span>
                    </label>
                    <input type="text"
                           id="customerPhone"
                           name="phone"
                           class="form-control"
                           value="{{ old('phone', $user->phone) }}"
                           placeholder="Contoh: 0882005641003">
                    @error('phone')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn-primary-submit">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan Perubahan Profil</span>
                </button>
            </form>
        </section>

        <!-- Form Ubah Password -->
        <section class="account-card">
            <h2 class="account-card-title">
                <i class="fa-solid fa-key"></i>
                <span>Ubah Password</span>
            </h2>
            <p class="account-card-subtitle">
                Gunakan password kuat minimal 6 karakter dengan kombinasi huruf besar, huruf kecil, angka, dan simbol.
            </p>

            <form method="POST" action="{{ route('customer.account.password') }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="currentPassword" class="form-label">
                        <span>Password Saat Ini</span>
                    </label>
                    <input type="password"
                           id="currentPassword"
                           name="current_password"
                           class="form-control"
                           required>
                    @error('current_password')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="newPassword" class="form-label">
                        <span>Password Baru</span>
                    </label>
                    <input type="password"
                           id="newPassword"
                           name="password"
                           class="form-control"
                           required>
                    @error('password')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="newPasswordConfirmation" class="form-label">
                        <span>Konfirmasi Password Baru</span>
                    </label>
                    <input type="password"
                           id="newPasswordConfirmation"
                           name="password_confirmation"
                           class="form-control"
                           required>
                </div>

                <button type="submit" class="btn-primary-submit">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>Perbarui Password</span>
                </button>
            </form>
        </section>
    </div>
</div>
@endsection