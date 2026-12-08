<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MADUSIS - Pelanggan')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --bg-main: #f4f7fb;
            --surface: #ffffff;
            --surface-muted: #f8fafc;
            --ink-primary: #0f172a;
            --ink-secondary: #475569;
            --ink-muted: #64748b;
            --navy: #1c2a3a;
            --accent: #0284c7;
            --accent-dark: #0369a1;
            --accent-soft: #e0f2fe;
            --success: #15803d;
            --success-soft: #dcfce7;
            --danger: #dc2626;
            --danger-soft: #fee2e2;
            --border-color: rgba(15, 23, 42, 0.08);
            --radius-lg: 18px;
            --radius-md: 14px;
            --radius-sm: 10px;
            --shadow-sm: 0 2px 8px rgba(15, 23, 42, 0.04);
            --shadow-md: 0 10px 28px rgba(15, 23, 42, 0.08);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
            scrollbar-width: thin;
            scrollbar-color: rgba(2, 132, 199, 0.55) transparent;
        }

        *:hover {
            scrollbar-color: var(--accent, #0284c7) rgba(15, 23, 42, 0.04);
        }

        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
            border-radius: 999px;
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(2, 132, 199, 0.5);
            border-radius: 999px;
            transition: background 0.2s ease;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--accent, #0284c7);
        }

        body {
            background-color: var(--bg-main);
            color: var(--ink-primary);
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }

        /* Top Navbar */
        .top-navbar {
            position: sticky;
            top: 0;
            height: 62px;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 24px;
            z-index: 70;
        }

        .brand-section {
            display: flex;
            align-items: center;
            gap: 11px;
            font-weight: 800;
            font-size: 16px;
            letter-spacing: 0.3px;
            color: var(--navy);
            text-decoration: none;
        }

        .brand-mark {
            width: 36px;
            height: 36px;
            border-radius: 11px;
            background: linear-gradient(135deg, var(--navy), var(--accent));
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.22);
        }

        /* Desktop User Info */
        .user-info {
            font-size: 12.5px;
            color: var(--ink-secondary);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-greeting {
            white-space: nowrap;
        }

        .role-badge {
            background: var(--accent-soft);
            color: var(--accent-dark);
            font-size: 11px;
            padding: 4px 10px;
            border-radius: 999px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* Mobile Account Dropdown (Disembunyikan di Desktop) */
        .mobile-account-menu {
            display: none;
            position: relative;
        }

        /* App Body */
        .app-body {
            flex: 1;
            display: flex;
            position: relative;
        }

        /* Floating Dock Sidebar (Desktop) */
        .macos-sidebar-dock {
            position: fixed;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            flex-direction: column;
            gap: 10px;
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            padding: 12px 9px;
            border-radius: 22px;
            border: 1px solid rgba(255, 255, 255, 0.75);
            box-shadow: var(--shadow-md);
            z-index: 90;
        }

        .dock-item {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .dock-item:hover {
            transform: scale(1.08) translateX(3px);
        }

        .dock-icon {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            color: var(--navy);
            background: #f1f5f9;
            transition: all 0.2s ease;
        }

        .dock-item.active .dock-icon {
            background: linear-gradient(135deg, var(--navy), var(--accent));
            color: #ffffff;
            box-shadow: 0 8px 18px rgba(2, 132, 199, 0.3);
        }

        .dock-item.logout-btn .dock-icon {
            color: var(--danger);
            background: var(--danger-soft);
        }

        .dock-item.logout-btn:hover .dock-icon {
            background: var(--danger);
            color: #ffffff;
        }

        .dock-label-mobile {
            display: none;
        }

        .dock-tooltip {
            position: absolute;
            left: 58px;
            background: rgba(15, 23, 42, 0.92);
            color: #ffffff;
            font-size: 11.5px;
            font-weight: 600;
            padding: 6px 11px;
            border-radius: 8px;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.18s ease, transform 0.18s ease;
            transform: translateX(-4px);
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.18);
        }

        .dock-item:hover .dock-tooltip {
            opacity: 1;
            transform: translateX(0);
        }

        .dock-dot {
            position: absolute;
            left: -6px;
            width: 5px;
            height: 5px;
            background: var(--accent);
            border-radius: 50%;
            opacity: 0;
            transition: opacity 0.2s ease;
        }

        .dock-item.active .dock-dot {
            opacity: 1;
        }

        .dock-divider {
            height: 1px;
            width: 28px;
            background: rgba(148, 163, 184, 0.35);
            margin: 2px auto;
        }

        /* Main Content Area */
        .main-content {
            flex: 1;
            width: 100%;
            padding: 24px 28px 36px 92px;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .top-navbar {
                height: 56px;
                padding: 0 16px;
            }

            .brand-section {
                font-size: 15px;
            }

            .brand-mark {
                width: 32px;
                height: 32px;
                font-size: 14px;
                border-radius: 10px;
            }

            .user-info {
                display: none;
            }

            .mobile-account-menu {
                display: block;
            }

            .mobile-account-trigger {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                background: #f8fafc;
                border: 1px solid var(--border-color);
                border-radius: 999px;
                padding: 5px 11px 5px 6px;
                cursor: pointer;
                color: var(--ink-primary);
                transition: background 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
                -webkit-tap-highlight-color: transparent;
            }

            .mobile-account-trigger:active,
            .mobile-account-menu.open .mobile-account-trigger {
                background: #ffffff;
                border-color: rgba(2, 132, 199, 0.35);
                box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
            }

            .mobile-account-avatar {
                width: 26px;
                height: 26px;
                border-radius: 50%;
                background: linear-gradient(135deg, var(--navy), var(--accent));
                color: #ffffff;
                font-size: 11px;
                font-weight: 700;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
            }

            .mobile-account-name-short {
                font-size: 12px;
                font-weight: 700;
                color: var(--ink-primary);
                max-width: 96px;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .mobile-account-chevron {
                font-size: 10px;
                color: var(--ink-muted);
                transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1);
            }

            .mobile-account-menu.open .mobile-account-chevron {
                transform: rotate(180deg);
                color: var(--accent-dark);
            }

            .mobile-account-panel {
                position: absolute;
                top: calc(100% + 10px);
                right: 0;
                width: 236px;
                background: rgba(255, 255, 255, 0.98);
                backdrop-filter: blur(18px);
                -webkit-backdrop-filter: blur(18px);
                border: 1px solid var(--border-color);
                border-radius: 16px;
                box-shadow: 0 16px 36px rgba(15, 23, 42, 0.14);
                padding: 12px;
                opacity: 0;
                visibility: hidden;
                transform: translateY(-8px) scale(0.96);
                transform-origin: top right;
                transition:
                    opacity 0.22s cubic-bezier(0.22, 1, 0.36, 1),
                    transform 0.24s cubic-bezier(0.22, 1, 0.36, 1),
                    visibility 0.22s ease;
                pointer-events: none;
                z-index: 120;
            }

            .mobile-account-menu.open .mobile-account-panel {
                opacity: 1;
                visibility: visible;
                transform: translateY(0) scale(1);
                pointer-events: auto;
            }

            .mobile-panel-header {
                display: flex;
                flex-direction: column;
                gap: 6px;
                padding: 4px 6px 10px;
                border-bottom: 1px solid #f1f5f9;
                margin-bottom: 8px;
            }

            .mobile-panel-greeting {
                font-size: 11px;
                color: var(--ink-muted);
                line-height: 1.2;
            }

            .mobile-panel-fullname {
                font-size: 13.5px;
                font-weight: 700;
                color: var(--ink-primary);
                word-break: break-word;
                line-height: 1.3;
            }

            .mobile-panel-badges {
                display: flex;
                align-items: center;
                gap: 6px;
                flex-wrap: wrap;
            }

            .mobile-panel-status {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                background: var(--accent-soft);
                color: var(--accent-dark);
                font-size: 10.5px;
                font-weight: 700;
                padding: 3px 9px;
                border-radius: 999px;
            }

            .mobile-panel-level {
                display: inline-flex;
                align-items: center;
                background: #f1f5f9;
                color: var(--navy);
                font-size: 10.5px;
                font-weight: 700;
                padding: 3px 9px;
                border-radius: 999px;
            }

            .mobile-panel-status-dot {
                width: 6px;
                height: 6px;
                border-radius: 50%;
                background: var(--accent);
            }

            .mobile-panel-actions {
                display: flex;
                flex-direction: column;
                gap: 4px;
            }

            .mobile-panel-link {
                display: flex;
                align-items: center;
                gap: 9px;
                padding: 8px 10px;
                border-radius: 10px;
                font-size: 12px;
                font-weight: 600;
                color: var(--ink-secondary);
                text-decoration: none;
                transition: background 0.16s ease, color 0.16s ease;
            }

            .mobile-panel-link:hover,
            .mobile-panel-link.active {
                background: #f1f5f9;
                color: var(--navy);
            }

            .mobile-panel-link.danger {
                color: var(--danger);
            }

            .mobile-panel-link.danger:hover {
                background: var(--danger-soft);
                color: var(--danger);
            }

            /* Bottom bar di mobile: sembunyikan tombol logout karena sudah ada di dropdown */
            .macos-sidebar-dock {
                position: fixed;
                left: 0;
                right: 0;
                bottom: 0;
                top: auto;
                transform: none;
                width: 100%;
                flex-direction: row;
                justify-content: space-around;
                align-items: center;
                gap: 4px;
                border-radius: 20px 20px 0 0;
                padding: 8px 10px calc(8px + env(safe-area-inset-bottom));
                border: none;
                border-top: 1px solid var(--border-color);
                background: rgba(255, 255, 255, 0.96);
                box-shadow: 0 -6px 24px rgba(15, 23, 42, 0.08);
            }

            .dock-item.logout-btn,
            .dock-divider,
            .dock-tooltip,
            .dock-dot {
                display: none;
            }

            .dock-item {
                flex: 1;
                flex-direction: column;
                gap: 3px;
                padding: 4px 0;
            }

            .dock-item:hover {
                transform: none;
            }

            .dock-icon {
                width: 36px;
                height: 34px;
                font-size: 15px;
                border-radius: 10px;
            }

            .dock-label-mobile {
                display: block;
                font-size: 10.5px;
                font-weight: 600;
                color: var(--ink-secondary);
                line-height: 1.1;
            }

            .dock-item.active .dock-label-mobile {
                color: var(--accent-dark);
                font-weight: 700;
            }

            .main-content {
                padding: 16px 14px calc(84px + env(safe-area-inset-bottom));
            }
        }
    </style>
    @yield('styles')
</head>
<body>

    <header class="top-navbar">
        <a href="{{ route('customer.catalog') }}" class="brand-section">
            <span class="brand-mark">
                <i class="fa-solid fa-store"></i>
            </span>
            <span>MADUSIS</span>
        </a>

        <!-- Desktop User Info -->
        <div class="user-info">
            <div class="user-greeting">
                <span>Halo, </span><strong>{{ Auth::user()->name ?? 'Pelanggan' }}</strong>
            </div>
            <span class="role-badge">Pelanggan</span>
        </div>

        <!-- Mobile Account Dropdown -->
        <div class="mobile-account-menu" id="mobileAccountMenu">
            <button type="button"
                    class="mobile-account-trigger"
                    id="mobileAccountTrigger"
                    aria-expanded="false"
                    aria-haspopup="true"
                    aria-controls="mobileAccountPanel">
                <span class="mobile-account-avatar">
                    {{ strtoupper(mb_substr(Auth::user()->name ?? 'P', 0, 1)) }}
                </span>
                <span class="mobile-account-name-short">{{ Auth::user()->name ?? 'Pelanggan' }}</span>
                <i class="fa-solid fa-chevron-down mobile-account-chevron"></i>
            </button>

            <div class="mobile-account-panel" id="mobileAccountPanel" role="menu">
                <div class="mobile-panel-header">
                    <span class="mobile-panel-greeting">Akun Terdaftar</span>
                    <span class="mobile-panel-fullname">{{ Auth::user()->name ?? 'Pelanggan' }}</span>
                    <div class="mobile-panel-badges">
                        <span class="mobile-panel-status">
                            <span class="mobile-panel-status-dot"></span>
                            Pelanggan
                        </span>
                        <span class="mobile-panel-level">
                            Lv. {{ Auth::user()->buyer_level ?? 1 }}
                        </span>
                    </div>
                </div>

                <div class="mobile-panel-actions">
                    <a href="{{ route('customer.account') }}"
                       class="mobile-panel-link {{ request()->routeIs('customer.account') ? 'active' : '' }}"
                       role="menuitem">
                        <i class="fa-solid fa-user-gear"></i>
                        <span>Profil & Akun</span>
                    </a>
                    <a href="#"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                       class="mobile-panel-link danger"
                       role="menuitem">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>Keluar Akun</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <div class="app-body">
        <aside class="macos-sidebar-dock" aria-label="Navigasi Pelanggan">
            <a href="{{ route('customer.catalog') }}" class="dock-item {{ request()->routeIs('customer.catalog') ? 'active' : '' }}">
                <span class="dock-dot"></span>
                <span class="dock-icon">
                    <i class="fa-solid fa-box-open"></i>
                </span>
                <span class="dock-label-mobile">Katalog</span>
                <span class="dock-tooltip">Katalog Produk</span>
            </a>

            <a href="{{ route('customer.debts') }}" class="dock-item {{ request()->routeIs('customer.debts') ? 'active' : '' }}">
                <span class="dock-dot"></span>
                <span class="dock-icon">
                    <i class="fa-solid fa-receipt"></i>
                </span>
                <span class="dock-label-mobile">Utang</span>
                <span class="dock-tooltip">Utang & Cicilan</span>
            </a>

            <a href="{{ route('customer.account') }}" class="dock-item {{ request()->routeIs('customer.account') ? 'active' : '' }}">
                <span class="dock-dot"></span>
                <span class="dock-icon">
                    <i class="fa-solid fa-user-gear"></i>
                </span>
                <span class="dock-label-mobile">Akun</span>
                <span class="dock-tooltip">Profil & Akun</span>
            </a>

            <div class="dock-divider"></div>

            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="dock-item logout-btn">
                <span class="dock-icon">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </span>
                <span class="dock-label-mobile">Keluar</span>
                <span class="dock-tooltip">Keluar Akun</span>
            </a>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </aside>

        <main class="main-content">
            @yield('content')
        </main>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const accountMenu = document.getElementById('mobileAccountMenu');
        const accountTrigger = document.getElementById('mobileAccountTrigger');

        if (accountMenu && accountTrigger) {
            accountTrigger.addEventListener('click', function (e) {
                e.stopPropagation();
                const isOpen = accountMenu.classList.toggle('open');
                accountTrigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });

            document.addEventListener('click', function (e) {
                if (!accountMenu.contains(e.target) && accountMenu.classList.contains('open')) {
                    accountMenu.classList.remove('open');
                    accountTrigger.setAttribute('aria-expanded', 'false');
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && accountMenu.classList.contains('open')) {
                    accountMenu.classList.remove('open');
                    accountTrigger.setAttribute('aria-expanded', 'false');
                }
            });
        }
    });
    </script>
    @yield('scripts')
</body>
</html>