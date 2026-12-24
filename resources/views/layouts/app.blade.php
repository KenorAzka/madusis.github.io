<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('images/Madusis.svg') }}" type="image/x-icon">
    <title>@yield('title', 'Madusis')</title>

    <!-- Cegah flash terang saat reload di mode gelap primary -->
    <script>
        (function () {
            try {
                const saved = localStorage.getItem('mds_theme');
                const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                const theme = (saved === 'dark' || saved === 'light') ? saved : (prefersDark ? 'dark' : 'light');
                document.documentElement.setAttribute('data-theme', theme);
            } catch (e) {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();
    </script>

    <!-- Google Fonts & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --mds-navy: #1c2a3a;
            --mds-navy-soft: #26394e;
            --mds-blue: #0284c7;
            --mds-blue-dark: #0369a1;
            --mds-blue-soft: #e0f2fe;

            --bg-main: #f8fafc;
            --sidebar-bg: #1c2a3a;
            --card-bg: rgba(28, 42, 58, 0.04);
            --accent-color: #0284c7;
            --border-color: rgba(28, 42, 58, 0.12);

            --mds-bg: #f1f5f9;
            --mds-surface: #ffffff;
            --mds-surface-2: #f8fafc;
            --mds-border: #e2e8f0;
            --mds-text: #0f172a;
            --mds-muted: #64748b;

            --navbar-bg: rgba(255, 255, 255, 0.96);
            --dock-bg: rgba(255, 255, 255, 0.9);
            --dock-border: rgba(203, 213, 225, 0.78);
            --dock-icon-bg: #f1f5f9;
            --role-pill-bg: #e0f2fe;
            --role-pill-text: #0369a1;
            --role-pill-border: #bae6fd;
            --toast-bg: rgba(255, 255, 255, 0.97);
            --toast-success-bg: linear-gradient(135deg, rgba(255, 255, 255, 0.98) 0%, rgba(240, 253, 244, 0.98) 100%);
            --toast-error-bg: linear-gradient(135deg, rgba(255, 255, 255, 0.98) 0%, rgba(254, 242, 242, 0.98) 100%);
        }

        /* Mode Gelap Tinted Primary (nuansa #1c2a3a, bukan hitam pekat) */
        html[data-theme="dark"] {
            --mds-navy: #e2eef8;
            --mds-navy-soft: #26394e;
            --mds-blue: #38bdf8;
            --mds-blue-dark: #7dd3fc;
            --mds-blue-soft: rgba(56, 189, 248, 0.16);

            --bg-main: #101924;
            --sidebar-bg: #1c2a3a;
            --card-bg: rgba(56, 189, 248, 0.08);
            --accent-color: #38bdf8;
            --border-color: rgba(125, 211, 252, 0.16);

            --mds-bg: #101924;
            --mds-surface: #172433;
            --mds-surface-2: #1e2f42;
            --mds-border: rgba(125, 211, 252, 0.16);
            --mds-text: #e6f0f8;
            --mds-muted: #9ab0c6;

            --navbar-bg: rgba(20, 31, 45, 0.94);
            --dock-bg: rgba(23, 36, 51, 0.92);
            --dock-border: rgba(125, 211, 252, 0.2);
            --dock-icon-bg: #22354a;
            --role-pill-bg: rgba(56, 189, 248, 0.16);
            --role-pill-text: #7dd3fc;
            --role-pill-border: rgba(56, 189, 248, 0.34);
            --toast-bg: rgba(23, 36, 51, 0.98);
            --toast-success-bg: linear-gradient(135deg, rgba(23, 36, 51, 0.98) 0%, rgba(20, 56, 52, 0.96) 100%);
            --toast-error-bg: linear-gradient(135deg, rgba(23, 36, 51, 0.98) 0%, rgba(62, 27, 37, 0.96) 100%);
        }

        /* ==================== SMOOTH THEME WIPE ==================== */
        ::view-transition-old(root),
        ::view-transition-new(root) {
            animation: none;
            mix-blend-mode: normal;
        }

        html.mds-theme-wiping::view-transition-old(root) {
            z-index: 1;
        }

        html.mds-theme-wiping::view-transition-new(root) {
            z-index: 2;
            animation: mdsThemeWipe 760ms cubic-bezier(0.22, 1, 0.36, 1) both;
            will-change: clip-path;
        }

        @keyframes mdsThemeWipe {
            from {
                clip-path: circle(0px at var(--wipe-x, 92%) var(--wipe-y, 28px));
            }
            to {
                clip-path: circle(var(--wipe-r, 165vmax) at var(--wipe-x, 92%) var(--wipe-y, 28px));
            }
        }

        /* Fallback wipe untuk browser tanpa View Transitions API */
        .mds-wipe-fallback {
            position: fixed;
            inset: 0;
            z-index: 999998;
            pointer-events: none;
            background: var(--wipe-bg, #101924);
            clip-path: circle(0px at var(--wipe-x, 92%) var(--wipe-y, 28px));
            opacity: 1;
            will-change: clip-path, opacity;
            transition:
                clip-path 760ms cubic-bezier(0.22, 1, 0.36, 1),
                opacity 220ms ease 620ms;
        }

        .mds-wipe-fallback.is-open {
            clip-path: circle(var(--wipe-r, 165vmax) at var(--wipe-x, 92%) var(--wipe-y, 28px));
        }

        .mds-wipe-fallback.is-done {
            opacity: 0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: var(--bg-main);
            color: var(--mds-text);
            height: 100vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* Top Navbar */
        .top-navbar {
            height: 56px;
            background: var(--navbar-bg);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 0 22px;
            z-index: 20;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.08);
            flex-shrink: 0;
        }

        .brand-section {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 800;
            font-size: 14px;
            letter-spacing: 0.4px;
            color: var(--mds-navy);
            text-decoration: none;
        }

        .brand-badge {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            background: linear-gradient(135deg, #1c2a3a, var(--accent-color));
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            box-shadow: 0 4px 10px rgba(2, 132, 199, 0.24);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            font-size: 12px;
            color: var(--mds-muted);
        }

        .role-pill {
            background: var(--role-pill-bg);
            color: var(--role-pill-text);
            border: 1px solid var(--role-pill-border);
            font-size: 10px;
            font-weight: 700;
            padding: 2px 9px;
            border-radius: 999px;
            text-transform: uppercase;
        }

        .user-name-text {
            font-weight: 700;
            color: var(--mds-text);
            font-size: 12px;
        }

        .theme-toggle-btn {
            height: 32px;
            padding: 0 11px;
            border-radius: 999px;
            border: 1px solid var(--mds-border);
            background: var(--mds-surface-2);
            color: var(--mds-text);
            font-size: 11px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .theme-toggle-btn:hover {
            transform: translateY(-1px);
            border-color: var(--accent-color);
            box-shadow: 0 6px 14px rgba(2, 132, 199, 0.16);
        }
        .theme-toggle-btn:active { transform: scale(0.95); }

        /* App Body Layout */
        .app-body {
            flex: 1;
            display: flex;
            position: relative;
            overflow: hidden;
            min-height: 0;
        }

        /* macOS Floating Sidebar Dock */
        .macos-sidebar-dock {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            flex-direction: column;
            gap: 10px;
            background: var(--dock-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            padding: 12px 9px;
            border-radius: 22px;
            border: 1px solid var(--dock-border);
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.14), 0 4px 10px rgba(15, 23, 42, 0.06);
            z-index: 100;
        }

        .dock-item {
            position: relative;
            display: flex;
            align-items: center;
            text-decoration: none;
            transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .dock-item:hover { transform: scale(1.12) translateX(3px); }

        .dock-icon {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            color: var(--mds-navy);
            background: var(--dock-icon-bg);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.18), 0 2px 4px rgba(15, 23, 42, 0.08);
        }

        .dock-item.active .dock-icon {
            background: linear-gradient(135deg, #1c2a3a, var(--accent-color));
            color: #ffffff;
            box-shadow: 0 6px 14px rgba(2, 132, 199, 0.35);
        }

        .dock-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            min-width: 18px;
            height: 18px;
            padding: 0 5px;
            border-radius: 999px;
            background: #dc2626;
            color: #ffffff;
            font-size: 10px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 2px solid var(--mds-surface);
            line-height: 1;
        }

        .dock-icon-logout { color: #f87171; background: rgba(220, 38, 38, 0.14); }
        .dock-item:hover .dock-icon-logout { background: rgba(220, 38, 38, 0.24); }

        .dock-tooltip {
            position: absolute;
            left: 56px;
            background: #142232;
            border: 1px solid rgba(125, 211, 252, 0.2);
            color: #e6f0f8;
            font-size: 11px;
            font-weight: 600;
            padding: 5px 10px;
            border-radius: 7px;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s ease, transform 0.2s ease;
            transform: translateX(-6px);
        }
        .dock-item:hover .dock-tooltip { opacity: 1; transform: translateX(0); }

        .dock-dot {
            position: absolute;
            left: -5px;
            width: 4px;
            height: 4px;
            background: var(--accent-color);
            border-radius: 50%;
            opacity: 0;
        }
        .dock-item.active .dock-dot { opacity: 1; }

        .dock-divider { height: 1px; width: 28px; background: var(--mds-border); margin: 2px auto; }

        .main-content {
            flex: 1;
            overflow-y: auto;
            padding-left: 78px;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        /* Toast */
        .madusis-toast-stack {
            position: fixed;
            top: 70px;
            right: 22px;
            z-index: 999999;
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-width: 380px;
            width: calc(100vw - 44px);
            pointer-events: none;
        }
        .madusis-toast {
            pointer-events: auto;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            padding: 13px 15px;
            border-radius: 14px;
            background: var(--toast-bg);
            backdrop-filter: blur(12px);
            border: 1px solid var(--mds-border);
            border-left: 4px solid var(--accent-color);
            font-size: 12px;
            color: var(--mds-text);
            max-height: 240px;
            overflow: hidden;
            animation: madusisToastEnter 0.52s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        .madusis-toast.is-success { border-left-color: #16a34a; background: var(--toast-success-bg); }
        .madusis-toast.is-error { border-left-color: #dc2626; background: var(--toast-error-bg); }
        .madusis-toast.is-hiding { opacity: 0; transform: translate3d(44px, -4px, 0) scale(0.97); pointer-events: none; }
        .madusis-toast-icon { width: 26px; height: 26px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; font-size: 13px; flex-shrink: 0; }
        .madusis-toast.is-success .madusis-toast-icon { background: rgba(22, 163, 74, 0.16); color: #22c55e; }
        .madusis-toast.is-error .madusis-toast-icon { background: rgba(220, 38, 38, 0.16); color: #f87171; }
        .madusis-toast-close { background: none; border: none; color: var(--mds-muted); cursor: pointer; font-size: 14px; }

        @keyframes madusisToastEnter {
            0% { opacity: 0; transform: translate3d(48px, 0, 0) scale(0.97); }
            100% { opacity: 1; transform: translate3d(0, 0, 0) scale(1); }
        }

        /* Custom Logout Confirm Modal */
        .mds-logout-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(10, 18, 28, 0.62);
            backdrop-filter: blur(5px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 18px;
            z-index: 1000000;
            opacity: 0;
            transition: opacity 0.22s ease;
        }
        .mds-logout-backdrop.is-open {
            display: flex;
            opacity: 1;
        }
        .mds-logout-dialog {
            width: 100%;
            max-width: 390px;
            background: var(--mds-surface);
            color: var(--mds-text);
            border: 1px solid var(--mds-border);
            border-radius: 18px;
            box-shadow: 0 24px 54px rgba(2, 6, 23, 0.42);
            overflow: hidden;
            transform: translateY(14px) scale(0.96);
            opacity: 0;
            transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.22s ease;
        }
        .mds-logout-backdrop.is-open .mds-logout-dialog {
            transform: translateY(0) scale(1);
            opacity: 1;
        }
        .mds-logout-body {
            padding: 22px 22px 16px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 10px;
        }
        .mds-logout-icon {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            background: rgba(239, 68, 68, 0.14);
            border: 1px solid rgba(239, 68, 68, 0.28);
            color: #ef4444;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }
        .mds-logout-title {
            font-size: 16px;
            font-weight: 800;
            color: var(--mds-navy);
        }
        .mds-logout-desc {
            font-size: 12px;
            line-height: 1.55;
            color: var(--mds-muted);
        }
        .mds-logout-foot {
            padding: 12px 18px 18px;
            display: flex;
            gap: 10px;
        }
        .mds-logout-btn {
            flex: 1;
            height: 40px;
            border-radius: 11px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            transition: transform 0.18s ease, background-color 0.18s ease, border-color 0.18s ease;
        }
        .mds-logout-btn:active { transform: scale(0.97); }
        .mds-logout-cancel {
            background: var(--mds-surface-2);
            color: var(--mds-navy);
            border: 1px solid var(--mds-border);
        }
        .mds-logout-cancel:hover {
            border-color: var(--mds-blue);
        }
        .mds-logout-confirm {
            background: linear-gradient(135deg, #b91c1c 0%, #ef4444 100%);
            color: #ffffff;
            border: none;
            box-shadow: 0 8px 18px rgba(239, 68, 68, 0.28);
        }
        .mds-logout-confirm:hover {
            filter: brightness(1.06);
        }

        @media (prefers-reduced-motion: reduce) {
            ::view-transition-old(root),
            ::view-transition-new(root),
            .mds-wipe-fallback,
            .madusis-toast,
            .mds-logout-backdrop,
            .mds-logout-dialog {
                animation: none !important;
                transition: none !important;
            }
        }

        @media (max-width: 640px) {
            .madusis-toast-stack { top: 64px; right: 12px; width: calc(100vw - 24px); }
            .top-navbar { padding: 0 14px; }
            .date-text, .theme-toggle-label { display: none; }
            .macos-sidebar-dock { left: 8px; padding: 8px 6px; gap: 7px; border-radius: 18px; }
            .dock-icon { width: 36px; height: 36px; font-size: 15px; border-radius: 11px; }
            .main-content { padding-left: 56px; }
        }
    </style>

    <!-- CSS Khusus Halaman -->
    <link rel="stylesheet" href="{{ asset('css/cashier-pos.css') }}">
    @yield('styles')
</head>
<body>
    @php
        $currentUser = auth()->user();
        $userRole = $currentUser->role ?? null;
        $userName = $currentUser->name ?? 'Pengguna';

        $pendingVoidBadgeCount = 0;
        if ($userRole === 'admin' && \Illuminate\Support\Facades\Schema::hasTable('order_void_requests')) {
            $pendingVoidBadgeCount = \Illuminate\Support\Facades\DB::table('order_void_requests')
                ->where('status', 'pending')
                ->count();
        }
    @endphp

    <!-- Top Navbar -->
    <header class="top-navbar">
        <div class="brand-section">
            <span class="brand-badge">
                <i class="fa-solid fa-cash-register"></i>
            </span>
            <span>MADUSIS POS</span>
        </div>

        <div class="user-info">
            <span class="date-text">
                <i class="fa-regular fa-calendar"></i> {{ \Carbon\Carbon::now()->translatedFormat('l, d M Y') }}
            </span>
            @if($userRole)
                <span class="role-pill">{{ $userRole }}</span>
            @endif
            <span class="user-name-text">{{ $userName }}</span>

            <button type="button" class="theme-toggle-btn" id="themeToggleBtn" onclick="toggleMdsTheme()" aria-label="Ganti mode gelap atau terang">
                <i class="fa-solid fa-moon" id="themeToggleIcon"></i>
                <span class="theme-toggle-label" id="themeToggleLabel">Mode Gelap</span>
            </button>

            <div class="mobile-dropdown-anchor">
                <button type="button" class="mobile-nav-toggle" id="mobileSidebarToggle"
                    onclick="toggleMobileSidebar()" aria-label="Buka atau tutup menu navigasi" aria-expanded="false">
                    <i class="fa-solid fa-bars" id="mobileSidebarToggleIcon"></i>
                </button>
            </div>
        </div>
    </header>

    @if(session('success') || session('error') || $errors->any())
        <div id="madusisToastStack" class="madusis-toast-stack" role="status" aria-live="polite">
            @if(session('success'))
                <div class="madusis-toast is-success" data-autohide="4500">
                    <div style="display: flex; align-items: flex-start; gap: 10px; min-width: 0;">
                        <span class="madusis-toast-icon"><i class="fa-solid fa-circle-check"></i></span>
                        <div style="min-width: 0;">
                            <div style="font-weight: 700; color: #22c55e; margin-bottom: 2px;">Berhasil</div>
                            <div style="color: var(--mds-text); line-height: 1.4;">{{ session('success') }}</div>
                        </div>
                    </div>
                    <button type="button" class="madusis-toast-close" onclick="dismissMadusisToast(this.closest('.madusis-toast'))" aria-label="Tutup">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="madusis-toast is-error" data-autohide="6000">
                    <div style="display: flex; align-items: flex-start; gap: 10px; min-width: 0;">
                        <span class="madusis-toast-icon"><i class="fa-solid fa-circle-exclamation"></i></span>
                        <div style="min-width: 0;">
                            <div style="font-weight: 700; color: #f87171; margin-bottom: 2px;">Terjadi Kesalahan</div>
                            <div style="color: var(--mds-text); line-height: 1.4;">{{ session('error') }}</div>
                        </div>
                    </div>
                    <button type="button" class="madusis-toast-close" onclick="dismissMadusisToast(this.closest('.madusis-toast'))" aria-label="Tutup">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            @endif

            @if($errors->any())
                <div class="madusis-toast is-error" data-autohide="6500">
                    <div style="display: flex; align-items: flex-start; gap: 10px; min-width: 0;">
                        <span class="madusis-toast-icon"><i class="fa-solid fa-triangle-exclamation"></i></span>
                        <div style="min-width: 0;">
                            <div style="font-weight: 700; color: #f87171; margin-bottom: 2px;">Validasi Gagal</div>
                            @if($errors->count() === 1)
                                <div style="color: var(--mds-text); line-height: 1.4;">{{ $errors->first() }}</div>
                            @else
                                <ul style="margin: 0; padding-left: 16px; color: var(--mds-text); line-height: 1.4;">
                                    @foreach($errors->all() as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                    <button type="button" class="madusis-toast-close" onclick="dismissMadusisToast(this.closest('.madusis-toast'))" aria-label="Tutup">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            @endif
        </div>
    @endif

    <div class="app-body">
        <div class="mobile-drawer-backdrop" id="mobileDrawerBackdrop" onclick="closeMobileSidebar()"></div>
        <aside class="macos-sidebar-dock" aria-label="Navigasi Utama">
            @if($userRole === 'cashier')
                <a href="{{ route('cashier.index') }}" class="dock-item {{ request()->routeIs('cashier.index') ? 'active' : '' }}">
                    <div class="dock-dot"></div>
                    <div class="dock-icon"><i class="fa-solid fa-cash-register"></i></div>
                    <span class="dock-tooltip">Kasir</span>
                </a>
            @endif

            @if($userRole === 'owner')
                <a href="{{ route('owner.dashboard') }}" class="dock-item {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}">
                    <div class="dock-dot"></div>
                    <div class="dock-icon"><i class="fa-solid fa-chart-pie"></i></div>
                    <span class="dock-tooltip">Executive Summary</span>
                </a>
                <a href="{{ route('owner.reports') }}" class="dock-item {{ request()->routeIs('owner.reports') ? 'active' : '' }}">
                    <div class="dock-dot"></div>
                    <div class="dock-icon"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                    <span class="dock-tooltip">Laporan Keuangan</span>
                </a>
            @endif

            @if($userRole === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="dock-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <div class="dock-dot"></div>
                    <div class="dock-icon"><i class="fa-solid fa-gauge-high"></i></div>
                    <span class="dock-tooltip">Dashboard Admin</span>
                </a>
                <a href="{{ route('admin.categories.create') }}" class="dock-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <div class="dock-dot"></div>
                    <div class="dock-icon"><i class="fa-solid fa-tags"></i></div>
                    <span class="dock-tooltip">Tambah Kategori</span>
                </a>
                @if(\Illuminate\Support\Facades\Route::has('admin.void-requests.index'))
                    <a href="{{ route('admin.void-requests.index') }}" class="dock-item {{ request()->routeIs('admin.void-requests.index') ? 'active' : '' }}">
                        <div class="dock-dot"></div>
                        <div class="dock-icon"><i class="fa-solid fa-file-shield"></i></div>
                        @if($pendingVoidBadgeCount > 0)
                            <span class="dock-badge">{{ $pendingVoidBadgeCount > 99 ? '99+' : $pendingVoidBadgeCount }}</span>
                        @endif
                        <span class="dock-tooltip">Antrean Void</span>
                    </a>
                @endif
            @endif

            <a href="{{ route('debts.index') }}" class="dock-item {{ request()->routeIs('debts.*') ? 'active' : '' }}">
                <div class="dock-dot"></div>
                <div class="dock-icon"><i class="fa-solid fa-book"></i></div>
                <span class="dock-tooltip">Buku Utang</span>
            </a>

            @if($userRole && $userRole !== 'customer')
                <a href="{{ route('customer-management.index') }}" class="dock-item {{ request()->routeIs('customer-management.*') ? 'active' : '' }}">
                    <div class="dock-dot"></div>
                    <div class="dock-icon"><i class="fa-solid fa-address-book"></i></div>
                    <span class="dock-tooltip">Kelola Customer</span>
                </a>
            @endif

            @if($userRole === 'owner')
                <a href="{{ route('owner.employees.index') }}" class="dock-item {{ request()->routeIs('owner.employees*') ? 'active' : '' }}">
                    <div class="dock-dot"></div>
                    <div class="dock-icon"><i class="fa-solid fa-users-gear"></i></div>
                    <span class="dock-tooltip">Kelola Karyawan</span>
                </a>
            @endif

            @if(in_array($userRole, ['admin', 'cashier']))
                <a href="{{ route('cashier.summary') }}" class="dock-item {{ request()->routeIs('cashier.summary') ? 'active' : '' }}">
                    <div class="dock-dot"></div>
                    <div class="dock-icon"><i class="fa-solid fa-chart-line"></i></div>
                    <span class="dock-tooltip">Ringkasan Shift</span>
                </a>
            @endif

            @if(in_array($userRole, ['admin', 'owner']))
                <a href="{{ route('database.index') }}" class="dock-item {{ request()->routeIs('database.*') ? 'active' : '' }}">
                    <div class="dock-dot"></div>
                    <div class="dock-icon"><i class="fa-solid fa-database"></i></div>
                    <span class="dock-tooltip">Backup &amp; Restore</span>
                </a>
            @endif

            @if(in_array($userRole, ['owner', 'admin'], true))
                <a href="{{ route('activity-logs.index') }}" class="dock-item {{ request()->routeIs('activity-logs.*') ? 'active' : '' }}">
                    <div class="dock-dot"></div>
                    <div class="dock-icon"><i class="fa-solid fa-clipboard-list"></i></div>
                    <span class="dock-tooltip">Log Aktivitas</span>
                </a>
            @endif

            <div class="dock-divider"></div>

            @if($currentUser)
                <a href="#" onclick="event.preventDefault(); openLogoutModal();"
                    class="dock-item" title="Keluar">
                    <div class="dock-icon dock-icon-logout"><i class="fa-solid fa-power-off"></i></div>
                    <span class="dock-tooltip">Keluar</span>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            @endif
        </aside>

        <main class="main-content">
            @yield('content')
        </main>
    </div>

    @if($currentUser)
        <div id="mdsLogoutModal" class="mds-logout-backdrop" role="dialog" aria-modal="true" aria-labelledby="mdsLogoutTitle" onclick="if (event.target === this) closeLogoutModal();">
            <div class="mds-logout-dialog">
                <div class="mds-logout-body">
                    <div class="mds-logout-icon">
                        <i class="fa-solid fa-right-from-bracket"></i>
                    </div>
                    <div id="mdsLogoutTitle" class="mds-logout-title">Keluar dari Sesi?</div>
                    <p class="mds-logout-desc">
                        Sesi aktif untuk <strong>{{ $userName }}</strong> akan diakhiri. Pastikan seluruh transaksi atau catatan kerja sudah tersimpan.
                    </p>
                </div>
                <div class="mds-logout-foot">
                    <button type="button" class="mds-logout-btn mds-logout-cancel" onclick="closeLogoutModal()">
                        Batal
                    </button>
                    <button type="button" class="mds-logout-btn mds-logout-confirm" onclick="submitLogoutForm()">
                        <i class="fa-solid fa-power-off"></i> Ya, Keluar
                    </button>
                </div>
            </div>
        </div>
    @endif

    @yield('modals')

    <script>
        let isThemeWiping = false;

        function openLogoutModal() {
            const modal = document.getElementById('mdsLogoutModal');
            if (!modal) return;
            modal.style.display = 'flex';
            requestAnimationFrame(() => {
                modal.classList.add('is-open');
            });
        }

        function closeLogoutModal() {
            const modal = document.getElementById('mdsLogoutModal');
            if (!modal) return;
            modal.classList.remove('is-open');
            setTimeout(() => {
                if (!modal.classList.contains('is-open')) {
                    modal.style.display = 'none';
                }
            }, 220);
        }

        function submitLogoutForm() {
            const form = document.getElementById('logout-form');
            if (form) form.submit();
        }

        function syncMdsThemeUI(theme) {
            const isDark = theme === 'dark';
            const label = document.getElementById('themeToggleLabel');
            const icon = document.getElementById('themeToggleIcon');
            if (label) label.innerText = isDark ? 'Mode Terang' : 'Mode Gelap';
            if (icon) icon.className = isDark ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
        }

        function applyMdsThemeValue(next) {
            const root = document.documentElement;
            root.setAttribute('data-theme', next);
            try { localStorage.setItem('mds_theme', next); } catch (e) {}
            syncMdsThemeUI(next);
        }

        function getWipeOrigin() {
            const btn = document.getElementById('themeToggleBtn');
            const w = window.innerWidth;
            const h = window.innerHeight;
            if (!btn) {
                return { x: w - 60, y: 28, r: Math.hypot(w, h) * 1.05 };
            }
            const rect = btn.getBoundingClientRect();
            const x = rect.left + rect.width / 2;
            const y = rect.top + rect.height / 2;
            const maxDx = Math.max(x, w - x);
            const maxDy = Math.max(y, h - y);
            return { x, y, r: Math.hypot(maxDx, maxDy) * 1.06 };
        }

        function runFallbackWipe(next, origin) {
            const overlay = document.createElement('div');
            overlay.className = 'mds-wipe-fallback';
            overlay.style.setProperty('--wipe-x', `${origin.x.toFixed(1)}px`);
            overlay.style.setProperty('--wipe-y', `${origin.y.toFixed(1)}px`);
            overlay.style.setProperty('--wipe-r', `${origin.r.toFixed(1)}px`);
            overlay.style.setProperty('--wipe-bg', next === 'dark' ? '#101924' : '#f8fafc');
            document.body.appendChild(overlay);

            requestAnimationFrame(() => {
                overlay.classList.add('is-open');
            });

            setTimeout(() => {
                applyMdsThemeValue(next);
                overlay.classList.add('is-done');
            }, 460);

            setTimeout(() => {
                overlay.remove();
                isThemeWiping = false;
            }, 880);
        }

        function toggleMdsTheme() {
            if (isThemeWiping) return;

            const root = document.documentElement;
            const current = root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
            const next = current === 'dark' ? 'light' : 'dark';
            const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            if (reduceMotion) {
                applyMdsThemeValue(next);
                return;
            }

            isThemeWiping = true;
            const origin = getWipeOrigin();
            root.style.setProperty('--wipe-x', `${origin.x.toFixed(1)}px`);
            root.style.setProperty('--wipe-y', `${origin.y.toFixed(1)}px`);
            root.style.setProperty('--wipe-r', `${origin.r.toFixed(1)}px`);

            if (typeof document.startViewTransition === 'function') {
                root.classList.add('mds-theme-wiping');
                const transition = document.startViewTransition(() => {
                    applyMdsThemeValue(next);
                });
                transition.finished.finally(() => {
                    root.classList.remove('mds-theme-wiping');
                    isThemeWiping = false;
                });
            } else {
                runFallbackWipe(next, origin);
            }
        }

        function dismissMadusisToast(toastEl) {
            if (!toastEl || toastEl.classList.contains('is-hiding')) return;
            toastEl.style.maxHeight = toastEl.scrollHeight + 'px';
            void toastEl.offsetHeight;
            toastEl.classList.add('is-hiding');
            setTimeout(() => toastEl.remove(), 460);
        }

        document.addEventListener('DOMContentLoaded', function () {
            syncMdsThemeUI(document.documentElement.getAttribute('data-theme') || 'light');

            document.querySelectorAll('#madusisToastStack .madusis-toast').forEach((toast) => {
                const delay = parseInt(toast.getAttribute('data-autohide') || '4500', 10);
                if (delay > 0) {
                    setTimeout(() => dismissMadusisToast(toast), delay);
                }
            });
        });
    </script>
    @yield('scripts')
    <script>
        function applyDropdownStagger(open) {
            const items = document.querySelectorAll('.macos-sidebar-dock .dock-item, .sidebar .menu-item');
            items.forEach((el, idx) => {
                if (window.innerWidth <= 860) {
                    el.style.transitionDelay = open ? `${Math.min(idx * 22, 180)}ms` : '0ms';
                } else {
                    el.style.transitionDelay = '0ms';
                }
            });
        }

        function toggleMobileSidebar() {
            const dock = document.querySelector('.macos-sidebar-dock');
            const backdrop = document.getElementById('mobileDrawerBackdrop');
            const btn = document.getElementById('mobileSidebarToggle');
            const icon = document.getElementById('mobileSidebarToggleIcon');
            if (!dock) return;

            const willOpen = !dock.classList.contains('is-open');
            applyDropdownStagger(willOpen);
            dock.classList.toggle('is-open', willOpen);
            backdrop?.classList.toggle('is-open', willOpen);
            btn?.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            if (icon) icon.className = willOpen ? 'fa-solid fa-xmark' : 'fa-solid fa-bars';
        }

        function closeMobileSidebar() {
            const dock = document.querySelector('.macos-sidebar-dock');
            const backdrop = document.getElementById('mobileDrawerBackdrop');
            const btn = document.getElementById('mobileSidebarToggle');
            const icon = document.getElementById('mobileSidebarToggleIcon');
            applyDropdownStagger(false);
            dock?.classList.remove('is-open');
            backdrop?.classList.remove('is-open');
            btn?.setAttribute('aria-expanded', 'false');
            if (icon) icon.className = 'fa-solid fa-bars';
        }

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.macos-sidebar-dock .dock-item, .sidebar .menu-item').forEach((item) => {
                item.addEventListener('click', () => {
                    if (window.innerWidth <= 860) closeMobileSidebar();
                });
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    const logoutModal = document.getElementById('mdsLogoutModal');
                    if (logoutModal && logoutModal.classList.contains('is-open')) {
                        closeLogoutModal();
                        return;
                    }
                    closeMobileSidebar();
                }
            });
        });
    </script>
</body>
</html>