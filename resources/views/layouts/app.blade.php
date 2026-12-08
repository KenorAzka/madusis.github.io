<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('images/Madusis.svg') }}" type="image/x-icon">
    <title>@yield('title', 'Madusis')</title>

    <!-- Google Fonts & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --bg-main: #f8fafc;
            --sidebar-bg: #1c2a3a;
            --card-bg: rgba(28, 42, 58, 0.04);
            --accent-color: #0284c7;
            --border-color: rgba(28, 42, 58, 0.12);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: var(--bg-main);
            color: #1e293b;
            height: 100vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* Top Navbar */
        .top-navbar {
            height: 56px;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 0 22px;
            z-index: 20;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.05);
            flex-shrink: 0;
        }

        .brand-section {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 800;
            font-size: 14px;
            letter-spacing: 0.4px;
            color: var(--sidebar-bg);
            text-decoration: none;
        }

        .brand-badge {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--sidebar-bg), var(--accent-color));
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            box-shadow: 0 4px 10px rgba(2, 132, 199, 0.22);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            font-size: 12px;
            color: #64748b;
        }

        .role-pill {
            background: #e0f2fe;
            color: #0369a1;
            border: 1px solid #bae6fd;
            font-size: 10px;
            font-weight: 700;
            padding: 2px 9px;
            border-radius: 999px;
            text-transform: uppercase;
        }

        .user-name-text {
            font-weight: 700;
            color: #1e293b;
            font-size: 12px;
        }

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
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            padding: 12px 9px;
            border-radius: 22px;
            border: 1px solid rgba(203, 213, 225, 0.75);
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.1), 0 4px 10px rgba(15, 23, 42, 0.04);
            z-index: 100;
        }

        .dock-item {
            position: relative;
            display: flex;
            align-items: center;
            text-decoration: none;
            transition: transform 0.2s cubic-bezier(0.25, 1, 0.5, 1);
        }

        .dock-item:hover {
            transform: scale(1.12) translateX(3px);
        }

        .dock-icon {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            color: var(--sidebar-bg);
            background: #f1f5f9;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.85), 0 2px 4px rgba(15, 23, 42, 0.05);
            transition: all 0.2s ease;
        }

        .dock-item.active .dock-icon {
            background: linear-gradient(135deg, var(--sidebar-bg), var(--accent-color));
            color: #ffffff;
            box-shadow: 0 6px 14px rgba(2, 132, 199, 0.3);
        }

        .dock-icon-logout {
            color: #dc2626;
            background: #fee2e2;
        }

        .dock-item:hover .dock-icon-logout {
            background: #fecaca;
        }

        .dock-tooltip {
            position: absolute;
            left: 56px;
            background: rgba(15, 23, 42, 0.9);
            backdrop-filter: blur(6px);
            color: #ffffff;
            font-size: 11px;
            font-weight: 600;
            padding: 5px 10px;
            border-radius: 7px;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.18s ease, transform 0.18s ease;
            transform: translateX(-6px);
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.2);
        }

        .dock-item:hover .dock-tooltip {
            opacity: 1;
            transform: translateX(0);
        }

        .dock-dot {
            position: absolute;
            left: -5px;
            width: 4px;
            height: 4px;
            background: var(--accent-color);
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
            background: rgba(203, 213, 225, 0.8);
            margin: 2px auto;
        }

        /* Area Konten Utama */
        .main-content {
            flex: 1;
            overflow-y: auto;
            padding-left: 78px;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        /* Toast Notification Top-Right Smooth Slide-In */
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
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            box-shadow: 0 14px 32px rgba(15, 23, 42, 0.14), 0 4px 10px rgba(15, 23, 42, 0.05);
            border: 1px solid rgba(226, 232, 240, 0.9);
            border-left: 4px solid #0284c7;
            font-size: 12px;
            color: #1e293b;
            max-height: 240px;
            overflow: hidden;
            will-change: transform, opacity, max-height, margin;
            animation: madusisToastEnter 0.52s cubic-bezier(0.22, 1, 0.36, 1) both;
            transition:
                transform 0.44s cubic-bezier(0.22, 1, 0.36, 1),
                opacity 0.36s ease,
                max-height 0.44s cubic-bezier(0.22, 1, 0.36, 1),
                padding 0.44s cubic-bezier(0.22, 1, 0.36, 1),
                margin 0.44s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .madusis-toast:nth-child(2) {
            animation-delay: 0.07s;
        }

        .madusis-toast:nth-child(3) {
            animation-delay: 0.14s;
        }

        .madusis-toast.is-success {
            border-left-color: #16a34a;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.97) 0%, rgba(240, 253, 244, 0.97) 100%);
        }

        .madusis-toast.is-error {
            border-left-color: #dc2626;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.97) 0%, rgba(254, 242, 242, 0.97) 100%);
        }

        .madusis-toast.is-hiding {
            opacity: 0;
            transform: translate3d(44px, -4px, 0) scale(0.97);
            max-height: 0;
            padding-top: 0;
            padding-bottom: 0;
            margin-bottom: -10px;
            pointer-events: none;
        }

        .madusis-toast-icon {
            width: 26px;
            height: 26px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .madusis-toast.is-success .madusis-toast-icon {
            background: #dcfce7;
            color: #16a34a;
        }

        .madusis-toast.is-error .madusis-toast-icon {
            background: #fee2e2;
            color: #dc2626;
        }

        .madusis-toast-close {
            background: none;
            border: none;
            color: #94a3b8;
            cursor: pointer;
            font-size: 14px;
            padding: 2px 4px;
            line-height: 1;
            flex-shrink: 0;
            transition: color 0.2s ease, transform 0.2s ease;
        }

        .madusis-toast-close:hover {
            color: #1e293b;
            transform: scale(1.1);
        }

        @keyframes madusisToastEnter {
            0% {
                opacity: 0;
                transform: translate3d(48px, 0, 0) scale(0.97);
            }
            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .madusis-toast {
                animation: none;
                transition: opacity 0.2s ease;
            }
        }

        @media (max-width: 640px) {
            .madusis-toast-stack {
                top: 64px;
                right: 12px;
                width: calc(100vw - 24px);
            }
        }

        @media (max-width: 640px) {
            .madusis-toast-stack {
                top: 64px;
                right: 12px;
                width: calc(100vw - 24px);
            }
        }

        @media (max-width: 640px) {
            .top-navbar {
                padding: 0 14px;
            }
            .date-text {
                display: none;
            }
            .macos-sidebar-dock {
                left: 8px;
                padding: 8px 6px;
                gap: 7px;
                border-radius: 18px;
            }
            .dock-icon {
                width: 36px;
                height: 36px;
                font-size: 15px;
                border-radius: 11px;
            }
            .main-content {
                padding-left: 56px;
            }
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
            <div class="mobile-dropdown-anchor">
                <button type="button" class="mobile-nav-toggle" id="mobileSidebarToggle"
                    onclick="toggleMobileSidebar()" aria-label="Buka atau tutup menu navigasi" aria-expanded="false">
                    <i class="fa-solid fa-bars" id="mobileSidebarToggleIcon"></i>
                </button>
            </div>
        </div>
    </header>
    <!-- Floating Toast Notifications (Top-Right Slide-In) -->
    @if(session('success') || session('error') || $errors->any())
        <div id="madusisToastStack" class="madusis-toast-stack" role="status" aria-live="polite">
            @if(session('success'))
                <div class="madusis-toast is-success" data-autohide="4500">
                    <div style="display: flex; align-items: flex-start; gap: 10px; min-width: 0;">
                        <span class="madusis-toast-icon">
                            <i class="fa-solid fa-circle-check"></i>
                        </span>
                        <div style="min-width: 0;">
                            <div style="font-weight: 700; color: #166534; margin-bottom: 2px;">Berhasil</div>
                            <div style="color: #1e293b; line-height: 1.4;">{{ session('success') }}</div>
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
                        <span class="madusis-toast-icon">
                            <i class="fa-solid fa-circle-exclamation"></i>
                        </span>
                        <div style="min-width: 0;">
                            <div style="font-weight: 700; color: #991b1b; margin-bottom: 2px;">Terjadi Kesalahan</div>
                            <div style="color: #1e293b; line-height: 1.4;">{{ session('error') }}</div>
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
                        <span class="madusis-toast-icon">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                        </span>
                        <div style="min-width: 0;">
                            <div style="font-weight: 700; color: #991b1b; margin-bottom: 2px;">Validasi Gagal</div>
                            @if($errors->count() === 1)
                                <div style="color: #1e293b; line-height: 1.4;">{{ $errors->first() }}</div>
                            @else
                                <ul style="margin: 0; padding-left: 16px; color: #1e293b; line-height: 1.4;">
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
        <!-- Sidebar macOS Dock -->
        <div class="mobile-drawer-backdrop" id="mobileDrawerBackdrop" onclick="closeMobileSidebar()"></div>
        <aside class="macos-sidebar-dock" aria-label="Navigasi Utama">
            @if($userRole === 'cashier')
                <a href="{{ route('cashier.index') }}" class="dock-item {{ request()->routeIs('cashier.index') ? 'active' : '' }}">
                    <div class="dock-dot"></div>
                    <div class="dock-icon">
                        <i class="fa-solid fa-cash-register"></i>
                    </div>
                    <span class="dock-tooltip">Kasir</span>
                </a>
            @endif

            @if($userRole === 'owner')
                <a href="{{ route('owner.dashboard') }}" class="dock-item {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}">
                    <div class="dock-dot"></div>
                    <div class="dock-icon">
                        <i class="fa-solid fa-chart-pie"></i>
                    </div>
                    <span class="dock-tooltip">Executive Summary</span>
                </a>

                <a href="{{ route('owner.reports') }}" class="dock-item {{ request()->routeIs('owner.reports') ? 'active' : '' }}">
                    <div class="dock-dot"></div>
                    <div class="dock-icon">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                    </div>
                    <span class="dock-tooltip">Laporan Keuangan</span>
                </a>
            @endif

            @if($userRole === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="dock-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <div class="dock-dot"></div>
                    <div class="dock-icon">
                        <i class="fa-solid fa-gauge-high"></i>
                    </div>
                    <span class="dock-tooltip">Dashboard Admin</span>
                </a>

                <a href="{{ route('admin.categories.create') }}" class="dock-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <div class="dock-dot"></div>
                    <div class="dock-icon">
                        <i class="fa-solid fa-tags"></i>
                    </div>
                    <span class="dock-tooltip">Tambah Kategori</span>
                </a>
            @endif

            <!-- Buku Utang -->
            <a href="{{ route('debts.index') }}" class="dock-item {{ request()->routeIs('debts.*') ? 'active' : '' }}">
                <div class="dock-dot"></div>
                <div class="dock-icon">
                    <i class="fa-solid fa-book"></i>
                </div>
                <span class="dock-tooltip">Buku Utang</span>
            </a>

            @if($userRole && $userRole !== 'customer')
                <a href="{{ route('customer-management.index') }}" class="dock-item {{ request()->routeIs('customer-management.*') ? 'active' : '' }}">
                    <div class="dock-dot"></div>
                    <div class="dock-icon">
                        <i class="fa-solid fa-address-book"></i>
                    </div>
                    <span class="dock-tooltip">Kelola Customer</span>
                </a>
            @endif

            @if($userRole === 'owner')
                <a href="{{ route('owner.employees.index') }}" class="dock-item {{ request()->routeIs('owner.employees*') ? 'active' : '' }}">
                    <div class="dock-dot"></div>
                    <div class="dock-icon">
                        <i class="fa-solid fa-users-gear"></i>
                    </div>
                    <span class="dock-tooltip">Kelola Karyawan</span>
                </a>
            @endif

            @if(in_array($userRole, ['admin', 'cashier']))
                <a href="{{ route('cashier.summary') }}" class="dock-item {{ request()->routeIs('cashier.summary') ? 'active' : '' }}">
                    <div class="dock-dot"></div>
                    <div class="dock-icon">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                    <span class="dock-tooltip">Ringkasan Shift</span>
                </a>
            @endif

            @if(in_array($userRole, ['admin', 'owner']))
                <a href="{{ route('database.index') }}" class="dock-item {{ request()->routeIs('database.*') ? 'active' : '' }}">
                    <div class="dock-dot"></div>
                    <div class="dock-icon">
                        <i class="fa-solid fa-database"></i>
                    </div>
                    <span class="dock-tooltip">Backup &amp; Restore</span>
                </a>
            @endif

            @if(in_array($userRole, ['owner', 'admin'], true))
                <a href="{{ route('activity-logs.index') }}" class="dock-item {{ request()->routeIs('activity-logs.*') ? 'active' : '' }}">
                    <div class="dock-dot"></div>
                    <div class="dock-icon">
                        <i class="fa-solid fa-clipboard-list"></i>
                    </div>
                    <span class="dock-tooltip">Log Aktivitas</span>
                </a>
            @endif

            <div class="dock-divider"></div>

            <!-- Tombol Logout -->
            @if($currentUser)
                <a href="#" onclick="event.preventDefault(); if (confirm('Yakin ingin keluar dari sesi ini?')) { document.getElementById('logout-form').submit(); }"
                    class="dock-item" title="Keluar">
                    <div class="dock-icon dock-icon-logout">
                        <i class="fa-solid fa-power-off"></i>
                    </div>
                    <span class="dock-tooltip">Keluar</span>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            @endif
        </aside>

        <!-- Area Konten Utama -->
        <main class="main-content">
            @yield('content')
        </main>
    </div>

    @yield('modals')
    <script>
        function dismissMadusisToast(toastEl) {
            if (!toastEl || toastEl.classList.contains('is-hiding')) return;
            toastEl.style.maxHeight = toastEl.scrollHeight + 'px';
            void toastEl.offsetHeight;
            toastEl.classList.add('is-hiding');
            setTimeout(() => toastEl.remove(), 460);
        }

        document.addEventListener('DOMContentLoaded', function () {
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
            if (icon) {
                icon.className = willOpen ? 'fa-solid fa-xmark' : 'fa-solid fa-bars';
            }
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
                if (e.key === 'Escape') closeMobileSidebar();
            });
        });
    </script>
</body>
</html>