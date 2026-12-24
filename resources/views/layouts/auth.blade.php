<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Madusis')</title>
    <link rel="icon" href="{{ asset('images/Madusis.svg') }}" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg-primary: #060d19;
            --surface-card: rgba(13, 25, 44, 0.9);
            --surface-elevated: rgba(18, 34, 58, 0.76);
            --surface-input: rgba(255, 255, 255, 0.05);
            --border-subtle: rgba(148, 163, 184, 0.22);
            --border-focus: #38bdf8;
            --accent-primary: #0284c7;
            --accent-secondary: #38bdf8;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --btn-gradient: linear-gradient(135deg, #0369a1 0%, #0284c7 55%, #0ea5e9 100%);
            --btn-shadow: 0 12px 26px rgba(2, 132, 199, 0.34);
            --brand-gradient: linear-gradient(155deg, rgba(2, 132, 199, 0.22) 0%, rgba(11, 22, 40, 0.95) 58%, rgba(6, 13, 25, 0.99) 100%);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        html, body {
            overflow-x: hidden;
            max-width: 100%;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100dvh;
            background: radial-gradient(circle at 20% 15%, #0e2442 0%, var(--bg-primary) 58%, #03070f 100%);
            color: var(--text-main);
            display: grid;
            place-items: center;
            padding: 20px;
            position: relative;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(56, 189, 248, 0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(56, 189, 248, 0.04) 1px, transparent 1px);
            background-size: 38px 38px;
            pointer-events: none;
            z-index: 0;
        }

        .aurora-glow {
            position: fixed;
            width: 390px;
            height: 390px;
            border-radius: 50%;
            filter: blur(115px);
            opacity: 0.22;
            pointer-events: none;
            z-index: 0;
        }

        .aurora-1 { background: #0284c7; top: -110px; left: -90px; }
        .aurora-2 { background: #0d9488; bottom: -120px; right: -90px; }

        .auth-wrapper {
            --mouse-x: 50%;
            --mouse-y: 50%;
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: var(--auth-max-width, 1040px);
            display: grid;
            grid-template-columns: var(--auth-columns, 1.04fr 0.96fr);
            background: var(--surface-card);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
            border: 1px solid var(--border-subtle);
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 28px 70px rgba(0, 0, 0, 0.6), 0 0 42px rgba(2, 132, 199, 0.14);
        }

        /* Variasi Login: kontras hangat pada CTA, visual kiri */
        .auth-wrapper.auth-mode-login {
            --brand-gradient: linear-gradient(155deg, rgba(28, 42, 58, 0.98) 0%, rgba(15, 23, 42, 0.98) 62%, rgba(9, 13, 22, 1) 100%);
            --btn-gradient: linear-gradient(95deg, #ff7e5f 0%, #ff5e62 55%, #f97316 100%);
            --btn-shadow: 0 12px 26px rgba(255, 94, 98, 0.32);
            --border-focus: #fb7185;
        }

        /* Variasi Register: dibalik arah (form kiri, visual kanan) + aksen emerald */
        .auth-wrapper.auth-mode-register {
            grid-template-columns: 0.96fr 1.04fr;
            --brand-gradient: linear-gradient(145deg, rgba(6, 95, 70, 0.32) 0%, rgba(15, 23, 42, 0.96) 58%, rgba(6, 13, 25, 1) 100%);
            --btn-gradient: linear-gradient(95deg, #00e599 0%, #02c77f 60%, #0d9488 100%);
            --btn-shadow: 0 12px 26px rgba(2, 199, 127, 0.28);
            --border-focus: #34f5b5;
        }

        .auth-wrapper.auth-mode-register .brand-panel {
            order: 2;
            border-right: none;
            border-left: 1px solid var(--border-subtle);
        }

        .auth-wrapper.auth-mode-register .form-panel {
            order: 1;
        }

        .auth-wrapper.single-panel {
            --auth-max-width: 460px;
            --auth-columns: 1fr;
        }

        .auth-wrapper::after {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(480px circle at var(--mouse-x) var(--mouse-y), rgba(56, 189, 248, 0.09), transparent 60%);
            pointer-events: none;
            z-index: 2;
        }

        .brand-panel {
            position: relative;
            z-index: 3;
            padding: 36px 34px;
            background: var(--brand-gradient);
            border-right: 1px solid var(--border-subtle);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 24px;
        }

        .brand-header { display: flex; align-items: center; gap: 12px; }

        .brand-icon {
            width: 42px; height: 42px; border-radius: 12px;
            background: linear-gradient(135deg, #0369a1 0%, #38bdf8 100%);
            display: flex; align-items: center; justify-content: center;
            color: #ffffff; font-size: 17px; flex-shrink: 0;
            box-shadow: 0 10px 24px rgba(2, 132, 199, 0.35);
        }

        .auth-mode-login .brand-icon {
            background: linear-gradient(135deg, #ff7e5f 0%, #ff5e62 100%);
            box-shadow: 0 10px 24px rgba(255, 94, 98, 0.32);
        }

        .auth-mode-register .brand-icon {
            background: linear-gradient(135deg, #00e599 0%, #0d9488 100%);
            color: #06281e;
            box-shadow: 0 10px 24px rgba(2, 199, 127, 0.32);
        }

        .brand-title { font-size: 18px; font-weight: 800; letter-spacing: 0.9px; color: #ffffff; }
        .brand-subtitle { font-size: 11px; color: #7dd3fc; font-weight: 500; }

        .mobile-brand-bar {
            display: none;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 18px;
            padding-bottom: 14px;
            border-bottom: 1px solid rgba(148, 163, 184, 0.15);
        }

        .mobile-brand-left { display: flex; align-items: center; gap: 10px; }
        .mobile-brand-left .brand-icon { width: 34px; height: 34px; border-radius: 10px; font-size: 14px; }
        .mobile-brand-left .brand-title { font-size: 15px; }

        .brand-footer {
            display: flex; align-items: center; justify-content: space-between; gap: 8px;
            font-size: 11px; color: #64748b;
            border-top: 1px solid rgba(148, 163, 184, 0.14); padding-top: 14px;
        }

        .form-panel {
            position: relative;
            z-index: 3;
            padding: 36px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-width: 0;
        }

        .form-panel.is-error { animation: shakeForm 0.4s ease; }

        @keyframes shakeForm {
            10%, 90% { transform: translateX(-2px); }
            20%, 80% { transform: translateX(4px); }
            30%, 50%, 70% { transform: translateX(-5px); }
            40%, 60% { transform: translateX(5px); }
        }

        .form-header { margin-bottom: 20px; }
        .form-header h2 { font-size: 21px; font-weight: 700; color: #ffffff; margin-bottom: 5px; }
        .form-header p { font-size: 12.5px; color: var(--text-muted); line-height: 1.55; }

        .alert-danger {
            display: flex; align-items: flex-start; gap: 9px;
            background: rgba(239, 68, 68, 0.14); border: 1px solid rgba(248, 113, 113, 0.4);
            color: #fecaca; padding: 11px 14px; border-radius: 12px; font-size: 12px; margin-bottom: 16px;
        }

        .alert-success {
            display: flex; align-items: flex-start; gap: 9px;
            background: rgba(16, 185, 129, 0.14); border: 1px solid rgba(52, 211, 153, 0.4);
            color: #86efac; padding: 11px 14px; border-radius: 12px; font-size: 12px; margin-bottom: 16px;
        }

        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px 16px; }
        .span-2 { grid-column: span 2; }
        .form-group { min-width: 0; }

        .form-group label {
            display: flex; align-items: center; justify-content: space-between; gap: 8px;
            font-size: 12px; font-weight: 600; color: #cbd5e1; margin-bottom: 7px;
        }

        .label-hint { font-size: 10.5px; font-weight: 500; color: #7dd3fc; }
        .input-wrapper { position: relative; display: flex; align-items: center; }

        .input-icon-left {
            position: absolute; left: 13px; color: #64748b; font-size: 13.5px;
            pointer-events: none; transition: color 0.2s ease;
        }

        .form-control {
            width: 100%;
            min-height: 44px;
            padding: 11px 40px 11px 39px;
            border-radius: 12px;
            border: 1px solid rgba(148, 163, 184, 0.24);
            background: var(--surface-input);
            color: #ffffff;
            font-family: 'Poppins', sans-serif;
            font-size: 13.5px;
            outline: none;
            transition: all 0.2s ease;
        }

        .form-control.no-toggle { padding-right: 14px; }
        .form-control::placeholder { color: #64748b; }
        .form-control:focus {
            border-color: var(--border-focus);
            background: rgba(2, 132, 199, 0.08);
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.16);
        }
        .input-wrapper:focus-within .input-icon-left { color: var(--border-focus); }

        .toggle-password {
            position: absolute; right: 8px; color: #94a3b8; font-size: 14px;
            cursor: pointer; width: 32px; height: 32px;
            display: inline-flex; align-items: center; justify-content: center;
            border-radius: 8px; transition: color 0.2s ease, background 0.2s ease;
        }
        .toggle-password:hover { color: #ffffff; background: rgba(255, 255, 255, 0.06); }

        .btn-submit {
            width: 100%;
            min-height: 46px;
            padding: 12px 18px;
            border: none;
            border-radius: 12px;
            background: var(--btn-gradient);
            color: #ffffff;
            font-family: 'Poppins', sans-serif;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex; align-items: center; justify-content: center; gap: 9px;
            box-shadow: var(--btn-shadow);
            transition: transform 0.2s ease, box-shadow 0.2s ease, opacity 0.2s ease;
        }

        .auth-mode-register .btn-submit { color: #06281e; }
        .btn-submit:hover:not(:disabled) { transform: translateY(-1px); filter: brightness(1.04); }
        .btn-submit:disabled { opacity: 0.75; cursor: not-allowed; }

        .auth-footer {
            margin-top: 20px; padding-top: 16px;
            border-top: 1px solid rgba(148, 163, 184, 0.15);
            text-align: center; font-size: 12.5px; color: var(--text-muted);
        }

        .auth-footer a { color: #38bdf8; font-weight: 600; text-decoration: none; margin-left: 4px; }
        .auth-footer a:hover { color: #7dd3fc; text-decoration: underline; }

        @media (max-width: 860px) {
            body { padding: 14px; place-items: center; align-content: center; }
            .auth-wrapper,
            .auth-wrapper.auth-mode-register {
                grid-template-columns: 1fr;
                max-width: 460px;
                width: 100%;
                margin: 0 auto;
                border-radius: 20px;
            }
            .brand-panel { display: none; order: initial; }
            .form-panel { order: initial; padding: 22px 18px; width: 100%; }
            .mobile-brand-bar { display: flex; }
            .form-header h2 { font-size: 19px; }
        }

        @media (max-width: 560px) {
            body { padding: 10px; }
            .form-grid { grid-template-columns: 1fr; gap: 12px; }
            .span-2 { grid-column: span 1; }
            .form-panel { padding: 18px 15px; }
            .auth-wrapper { border-radius: 18px; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="aurora-glow aurora-1"></div>
    <div class="aurora-glow aurora-2"></div>

    <div class="auth-wrapper @yield('wrapper_class')" id="authCard">
        @hasSection('brand_panel')
            <div class="brand-panel">
                @yield('brand_panel')
            </div>
        @endif

        <div class="form-panel {{ $errors->any() ? 'is-error' : '' }}">
            <div class="mobile-brand-bar">
                <div class="mobile-brand-left">
                    <div class="brand-icon"><i class="fa-solid fa-store"></i></div>
                    <div>
                        <div class="brand-title">MADUSIS</div>
                        <div class="brand-subtitle">@yield('mobile_subtitle', 'POS & Store System')</div>
                    </div>
                </div>
                @yield('mobile_badge')
            </div>

            @yield('content')
        </div>
    </div>

    <script>
        const authCard = document.getElementById('authCard');
        if (authCard && window.matchMedia('(hover: hover)').matches) {
            authCard.addEventListener('mousemove', (e) => {
                const rect = authCard.getBoundingClientRect();
                const x = ((e.clientX - rect.left) / rect.width) * 100;
                const y = ((e.clientY - rect.top) / rect.height) * 100;
                authCard.style.setProperty('--mouse-x', `${x}%`);
                authCard.style.setProperty('--mouse-y', `${y}%`);
            });
        }

        function togglePasswordVisibility(fieldId, iconElement) {
            const input = document.getElementById(fieldId);
            if (!input || !iconElement) return;
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            iconElement.classList.toggle('fa-eye', !isHidden);
            iconElement.classList.toggle('fa-eye-slash', isHidden);
        }

        function bindSubmitLoading(formId, btnId, iconId, textId, loadingLabel) {
            const form = document.getElementById(formId);
            if (!form) return;
            form.addEventListener('submit', function () {
                const btn = document.getElementById(btnId);
                const icon = document.getElementById(iconId);
                const text = document.getElementById(textId);
                if (btn) btn.disabled = true;
                if (icon) icon.className = 'fa-solid fa-spinner fa-spin';
                if (text) text.textContent = loadingLabel;
            });
        }
    </script>
    @stack('scripts')
</body>
</html>