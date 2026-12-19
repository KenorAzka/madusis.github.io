@extends('layouts.app')
@section('title', 'Madusis')

@section('styles')
<style>
    .csh-summary-wrap {
        flex: 1;
        height: 100%;
        width: 100%;
        min-width: 0;
        padding: 22px 26px;
        background:
            radial-gradient(circle at top right, rgba(2, 132, 199, 0.08), transparent 42%),
            radial-gradient(circle at bottom left, rgba(16, 185, 129, 0.07), transparent 45%),
            #f8fafc;
        display: flex;
        flex-direction: column;
        box-sizing: border-box;
        overflow: hidden;
        gap: 14px;
        font-family: 'Poppins', sans-serif;
    }

    /* Header Glassy Modern */
    .csh-summary-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        flex-shrink: 0;
        min-width: 0;
    }
    .csh-header-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    /* Tombol KPI & Bar Ringkasan: Disembunyikan di PC, Muncul di Mobile */
    .csh-kpi-toggle-btn {
        display: none;
    }
    .csh-kpi-collapsed-bar {
        display: none;
    }

    .csh-back-btn {
        background: linear-gradient(135deg, #1c2a3a 0%, #0284c7 100%);
        color: #ffffff;
        text-decoration: none;
        padding: 9px 16px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        white-space: nowrap;
        box-shadow: 0 6px 14px rgba(2, 132, 199, 0.22);
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }
    .csh-back-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 18px rgba(2, 132, 199, 0.3);
    }

    /* Wrapper KPI: Di PC selalu terbuka penuh */
    .kpi-collapsible-wrapper {
        display: block;
        flex-shrink: 0;
        min-width: 0;
    }
    .kpi-collapsible-inner {
        padding: 2px 0 4px 0;
    }

    /* KPI Strip Bergaya Gradien */
    .kpi-showcase-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
    }
    @media (max-width: 1150px) {
        .kpi-showcase-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (max-width: 600px) {
        .kpi-showcase-grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 10px;
        }
    }
    .kpi-gradient-card {
        position: relative;
        overflow: hidden;
        border-radius: 16px;
        padding: 15px 18px;
        color: #ffffff;
        box-shadow: 0 10px 22px rgba(15, 23, 42, 0.12);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 108px;
        min-width: 0;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .kpi-gradient-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 26px rgba(15, 23, 42, 0.16);
    }
    .kpi-grad-indigo {
        background: linear-gradient(135deg, #5b6cf9 0%, #4653e5 100%);
    }
    .kpi-grad-emerald {
        background: linear-gradient(135deg, #0ea57e 0%, #047857 100%);
    }
    .kpi-grad-cyan {
        background: linear-gradient(135deg, #0694c7 0%, #0369a1 100%);
    }
    .kpi-grad-amber {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    }
    .kpi-card-top {
        display: flex;
        align-items: center;
        gap: 9px;
        position: relative;
        z-index: 2;
    }
    .kpi-mini-icon {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.22);
        backdrop-filter: blur(4px);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        color: #ffffff;
        flex-shrink: 0;
    }
    .kpi-card-label {
        font-size: 12px;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.96);
    }
    .kpi-card-value {
        font-size: 20px;
        font-weight: 800;
        line-height: 1.2;
        margin: 8px 0 4px 0;
        position: relative;
        z-index: 2;
        letter-spacing: -0.3px;
        word-break: break-word;
    }
    .kpi-card-sub {
        font-size: 11px;
        color: rgba(255, 255, 255, 0.88);
        position: relative;
        z-index: 2;
    }
    .kpi-watermark-icon {
        position: absolute;
        right: -10px;
        bottom: -14px;
        font-size: 74px;
        color: rgba(255, 255, 255, 0.14);
        pointer-events: none;
        z-index: 1;
    }

    /* Card Riwayat Transaksi */
    .csh-history-card {
        flex: 1;
        width: 100%;
        min-width: 0;
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid rgba(226, 232, 240, 0.95);
        padding: 18px 20px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        min-height: 0;
        box-sizing: border-box;
    }
    .csh-history-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 14px;
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 12px;
        flex-shrink: 0;
        min-width: 0;
    }
    .csh-history-title-wrap {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }
    .csh-title-icon {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        background: rgba(2, 132, 199, 0.1);
        color: #0284c7;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }
    .csh-filter-controls {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        min-width: 0;
    }
    .csh-filter-input,
    .csh-filter-select {
        padding: 8px 12px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        font-size: 11.5px;
        color: #1e293b;
        outline: none;
        box-sizing: border-box;
        transition: border-color 0.15s ease, background 0.15s ease, box-shadow 0.15s ease;
    }
    .csh-filter-input:focus,
    .csh-filter-select:focus {
        border-color: #1c2a3a;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(28, 42, 58, 0.08);
    }

    .csh-order-item {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 16px;
        display: flex;
        flex-direction: column;
        gap: 10px;
        flex-shrink: 0;
        width: 100%;
        max-width: 100%;
        min-width: 0;
        box-sizing: border-box;
        overflow: hidden;
        transition: border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
    }
    .csh-order-item:hover {
        background: #ffffff;
        border-color: rgba(28, 42, 58, 0.25);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
    }
    .csh-order-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        min-width: 0;
    }
    .csh-order-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        min-width: 0;
        max-width: 100%;
    }
    .csh-order-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        min-width: 0;
    }
    .csh-order-total-box {
        text-align: right;
        margin-right: 4px;
    }
    .csh-items-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 9px 12px;
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
    }
    .csh-items-list {
        display: flex;
        flex-direction: column;
        gap: 6px;
        min-width: 0;
    }
    .csh-item-chip {
        font-size: 11px;
        background: #f8fafc;
        color: #334155;
        padding: 6px 10px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
    }
    .csh-item-name {
        min-width: 0;
        flex: 1;
        word-break: break-word;
        overflow-wrap: anywhere;
        line-height: 1.35;
    }
    .csh-item-price {
        white-space: nowrap;
        flex-shrink: 0;
        font-weight: 700;
        color: #0f172a;
    }
    .csh-cash-info {
        font-size: 11px;
        color: #64748b;
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        padding-top: 2px;
    }
    .csh-btn-receipt {
        background: #ffffff;
        color: #1c2a3a;
        border: 1px solid #cbd5e1;
        font-size: 11px;
        font-weight: 700;
        padding: 6px 12px;
        border-radius: 9px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: all 0.15s ease;
    }
    .csh-btn-receipt:hover {
        background: #1c2a3a;
        color: #ffffff;
        border-color: #1c2a3a;
    }
    .csh-btn-void {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
        font-size: 11px;
        font-weight: 700;
        padding: 6px 12px;
        border-radius: 9px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: all 0.15s ease;
    }
    .csh-btn-void:hover {
        background: #dc2626;
        color: #ffffff;
        border-color: #dc2626;
    }
    .badge-cashier-tag {
        font-size: 10px;
        font-weight: 700;
        background: #e2e8f0;
        color: #1e293b;
        padding: 2px 8px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    /* Styling Custom Scrollbar */
    .custom-scroll {
        overflow-y: auto;
        overflow-x: hidden;
        padding-right: 5px;
        min-width: 0;
        -webkit-overflow-scrolling: touch;
    }
    .custom-scroll::-webkit-scrollbar {
        width: 6px;
    }
    .custom-scroll::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 10px;
    }
    .custom-scroll::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }
    .custom-scroll::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    /* Modal Invoice / Struk Digital */
    .summary-receipt-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(4px);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 99999;
        padding: 16px;
    }
    .summary-receipt-card {
        width: 100%;
        max-width: 400px;
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 20px 45px rgba(28, 42, 58, 0.25);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        max-height: 90vh;
    }
    .summary-receipt-body {
        padding: 18px 20px;
        overflow-y: auto;
        color: #1e293b;
    }
    .summary-receipt-divider {
        border-top: 1px dashed #cbd5e1;
        margin: 12px 0;
    }

    /* Mode Mobile (<= 768px): KPI tersembunyi default, card tidak tembus, scroll aktif */
    @media (max-width: 768px) {
        .csh-summary-wrap {
            height: auto;
            min-height: 100dvh;
            overflow: visible;
            padding: 12px 10px 28px;
            gap: 10px;
        }
        .csh-summary-header {
            padding: 12px 14px;
            border-radius: 14px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
        }
        .csh-kpi-toggle-btn {
            background: #ffffff;
            color: #1c2a3a;
            border: 1px solid #cbd5e1;
            padding: 9px 14px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            transition: all 0.18s ease;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        }
        .csh-kpi-toggle-btn.is-active {
            background: #1c2a3a;
            color: #ffffff;
            border-color: #1c2a3a;
        }
        .csh-kpi-collapsed-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            background: #ffffff;
            border: 1px dashed #cbd5e1;
            border-radius: 14px;
            padding: 10px 12px;
            flex-shrink: 0;
        }
        .csh-kpi-collapsed-bar.is-hidden {
            display: none;
        }
        .csh-quick-stats {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
            min-width: 0;
        }
        .csh-quick-chip {
            font-size: 10.5px;
            font-weight: 600;
            color: #334155;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 4px 9px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            max-width: 100%;
        }
        .csh-quick-chip strong {
            color: #0f172a;
            font-weight: 700;
        }

        .kpi-collapsible-wrapper {
            display: grid;
            grid-template-rows: 0fr;
            opacity: 0;
            margin-top: -10px;
            pointer-events: none;
            transition: grid-template-rows 0.32s cubic-bezier(0.16, 1, 0.3, 1),
                        opacity 0.24s ease,
                        margin-top 0.32s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .kpi-collapsible-wrapper.is-open {
            grid-template-rows: 1fr;
            opacity: 1;
            margin-top: 0;
            pointer-events: auto;
        }
        .kpi-collapsible-inner {
            overflow: hidden;
        }

        .csh-history-card {
            overflow: hidden;
            padding: 12px;
            border-radius: 14px;
            flex: none;
        }
        .csh-history-card .custom-scroll {
            overflow-y: auto;
            overflow-x: hidden;
            max-height: 62dvh;
            padding-right: 2px;
            overscroll-behavior: contain;
        }
    }

    @media (max-width: 600px) {
        .csh-summary-header > div:first-child {
            width: 100%;
        }
        .csh-header-actions {
            width: 100%;
        }
        .csh-kpi-toggle-btn,
        .csh-back-btn {
            flex: 1 1 140px;
        }
        .csh-filter-controls {
            width: 100%;
        }
        .csh-filter-input,
        .csh-filter-select {
            flex: 1 1 140px;
            min-width: 0;
        }
        .csh-order-item {
            padding: 11px;
        }
        .csh-order-head {
            align-items: flex-start;
        }
        .csh-order-actions {
            width: 100%;
            justify-content: space-between;
            padding-top: 8px;
            border-top: 1px dashed #e2e8f0;
        }
        .csh-order-total-box {
            text-align: left;
            margin-right: auto;
        }
    }

    @media print {
        body * {
            visibility: hidden !important;
        }
        #summaryReceiptPrintArea, #summaryReceiptPrintArea * {
            visibility: visible !important;
        }
        #summaryReceiptPrintArea {
            position: fixed !important;
            left: 0 !important;
            top: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 12px !important;
            box-shadow: none !important;
            border: none !important;
            background: #ffffff !important;
        }
        .no-print {
            display: none !important;
        }
    }
</style>
@endsection

@section('content')
@php
    $activitiesCol = collect($recentActivities ?? []);
    $validOrdersCol = $activitiesCol->filter(fn($o) => ($o->status ?? '') !== 'cancelled');
    $txCountToday = $validOrdersCol->count();
    $avgOrderToday = $txCountToday > 0
        ? ($validOrdersCol->sum(fn($o) => (float) ($o->total_amount ?? 0)) / $txCountToday)
        : 0;
    $activeUserName = \Illuminate\Support\Facades\Auth::user()->name ?? 'Kasir';
    $activeCashierName = $activeUserName;
    $isAdminView = (bool) ($isAdmin ?? ((\Illuminate\Support\Facades\Auth::user()->role ?? '') === 'admin'));
    $scopeLabel = $isAdminView ? 'Semua Kasir' : $activeUserName;
@endphp

<div class="csh-summary-wrap">
    <!-- Header Halaman -->
    <div class="csh-summary-header">
        <div style="min-width: 0;">
            <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0; letter-spacing: -0.3px;">Ringkasan Shift Kasir</h2>
            <p style="font-size: 12px; color: #64748b; margin: 3px 0 0 0;">
                @if($isAdminView)
                    Mode Pantauan Admin: <strong style="color: #1c2a3a;">Semua Kasir</strong> &bull; {{ now()->translatedFormat('d M Y') }}
                @else
                    Kasir bertugas: <strong style="color: #1c2a3a;">{{ $activeUserName }}</strong> &bull; {{ now()->translatedFormat('d M Y') }}
                @endif
            </p>
        </div>

        <div class="csh-header-actions">
            <button type="button" class="csh-kpi-toggle-btn" id="toggleKpiBtn" onclick="toggleKpiPanel()" aria-expanded="false" aria-controls="kpiCollapsiblePanel">
                <i class="fa-solid fa-chart-pie" id="toggleKpiIcon"></i>
                <span id="toggleKpiLabel">Tampilkan KPI</span>
            </button>
            @php
                $activeRole = strtolower((string) ($userRole ?? optional(auth()->user())->role ?? ''));
            @endphp

            @if($activeRole === 'cashier')
                @if(\Illuminate\Support\Facades\Route::has('cashier.index'))
                    <a href="{{ route('cashier.index') }}" class="csh-back-btn">
                        <i class="fa-solid fa-cash-register"></i> Kembali ke Kasir
                    </a>
                @endif
            @endif
        </div>
    </div>

    <!-- Ringkasan Cepat Saat KPI Disembunyikan di Mobile -->
    <div class="csh-kpi-collapsed-bar" id="kpiCollapsedBar">
        <div class="csh-quick-stats">
            <span class="csh-quick-chip">
                <i class="fa-solid fa-wallet" style="color: #059669;"></i>
                Pendapatan: <strong>Rp {{ number_format($totalHarian ?? 0, 0, ',', '.') }}</strong>
            </span>
            <span class="csh-quick-chip">
                <i class="fa-solid fa-book-bookmark" style="color: #d97706;"></i>
                Utang: <strong>Rp {{ number_format($totalUtang ?? 0, 0, ',', '.') }}</strong>
            </span>
            <span class="csh-quick-chip">
                <i class="fa-solid fa-receipt" style="color: #4f46e5;"></i>
                Valid: <strong>{{ $txCountToday }} Order</strong>
            </span>
        </div>
        <span style="font-size: 11px; color: #64748b;">
            KPI disembunyikan &bull; Klik <strong>Tampilkan KPI</strong>
        </span>
    </div>

    <!-- Panel KPI -->
    <div class="kpi-collapsible-wrapper" id="kpiCollapsiblePanel">
        <div class="kpi-collapsible-inner">
            <div class="kpi-showcase-grid">
                <div class="kpi-gradient-card kpi-grad-emerald">
                    <div class="kpi-card-top">
                        <span class="kpi-mini-icon"><i class="fa-solid fa-wallet"></i></span>
                        <span class="kpi-card-label">Pendapatan Shift Ini</span>
                    </div>
                    <div class="kpi-card-value">Rp {{ number_format($totalHarian ?? 0, 0, ',', '.') }}</div>
                    <div class="kpi-card-sub">&#8599; Kas &amp; QRIS ({{ $scopeLabel }})</div>
                    <i class="fa-solid fa-sack-dollar kpi-watermark-icon"></i>
                </div>

                <div class="kpi-gradient-card kpi-grad-amber">
                    <div class="kpi-card-top">
                        <span class="kpi-mini-icon"><i class="fa-solid fa-book-bookmark"></i></span>
                        <span class="kpi-card-label">Total Sisa Utang</span>
                    </div>
                    <div class="kpi-card-value">Rp {{ number_format($totalUtang ?? 0, 0, ',', '.') }}</div>
                    <div class="kpi-card-sub">Bon aktif tercatat</div>
                    <i class="fa-solid fa-clock kpi-watermark-icon"></i>
                </div>

                <div class="kpi-gradient-card kpi-grad-indigo">
                    <div class="kpi-card-top">
                        <span class="kpi-mini-icon"><i class="fa-solid fa-receipt"></i></span>
                        <span class="kpi-card-label">Transaksi Valid</span>
                    </div>
                    <div class="kpi-card-value">{{ $txCountToday }} Order</div>
                    <div class="kpi-card-sub">Di luar transaksi void</div>
                    <i class="fa-solid fa-receipt kpi-watermark-icon"></i>
                </div>

                <div class="kpi-gradient-card kpi-grad-cyan">
                    <div class="kpi-card-top">
                        <span class="kpi-mini-icon"><i class="fa-solid fa-chart-line"></i></span>
                        <span class="kpi-card-label">Rata-Rata Order</span>
                    </div>
                    <div class="kpi-card-value">Rp {{ number_format($avgOrderToday, 0, ',', '.') }}</div>
                    <div class="kpi-card-sub">Per transaksi valid</div>
                    <i class="fa-solid fa-chart-line kpi-watermark-icon"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Kontainer Transaksi Terakhir -->
    <div class="csh-history-card">
        <div class="csh-history-top">
            <div class="csh-history-title-wrap">
                <span class="csh-title-icon"><i class="fa-solid fa-clock-rotate-left"></i></span>
                <div>
                    <h3 style="font-size: 14px; font-weight: 700; color: #0f172a; margin: 0;">
                        Transaksi Hari Ini ({{ $scopeLabel }})
                    </h3>
                    <span style="font-size: 11px; color: #64748b;">{{ $activitiesCol->count() }} total riwayat tercatat</span>
                </div>
            </div>

            <div class="csh-filter-controls">
                <input type="text" id="shiftSearchInput" oninput="filterShiftOrders()"
                    placeholder="Cari pelanggan / ID order..." class="csh-filter-input">
                <select id="shiftMethodFilter" onchange="filterShiftOrders()" class="csh-filter-select">
                    <option value="">Semua Metode</option>
                    <option value="cash">CASH</option>
                    <option value="qris">QRIS</option>
                    <option value="debt">DEBT</option>
                    <option value="cancelled">VOID</option>
                </select>
            </div>
        </div>

        <!-- List Transaksi -->
        <div class="custom-scroll" id="shiftOrdersList" style="flex: 1; display: flex; flex-direction: column; gap: 12px;">
            @forelse($activitiesCol as $order)
            @php
                $orderFilterTag = $order->status === 'cancelled' ? 'cancelled' : strtolower((string) $order->payment_method);
                $servedByCashier = $order->cashier->name ?? $activeCashierName;
            @endphp
            <div class="csh-order-item shift-order-card"
                data-search="{{ strtolower(($order->user->name ?? 'pelanggan umum') . ' ' . $order->id . ' ' . $servedByCashier) }}"
                data-tag="{{ $orderFilterTag }}">
                <div class="csh-order-head">
                    <div class="csh-order-meta">
                        <span style="font-size: 13px; font-weight: 700; color: #0f172a;">
                            {{ $order->user->name ?? 'Pelanggan Umum' }}
                        </span>
                        @if($order->status === 'cancelled')
                            <span style="font-size: 10px; font-weight: 700; background: #fee2e2; color: #dc2626; padding: 3px 9px; border-radius: 999px;">CANCELLED (VOID)</span>
                        @elseif($order->payment_method === 'cash')
                            <span style="font-size: 10px; font-weight: 700; background: #dcfce7; color: #16a34a; padding: 3px 9px; border-radius: 999px;">CASH</span>
                        @elseif($order->payment_method === 'debt')
                            <span style="font-size: 10px; font-weight: 700; background: #fef9c3; color: #ca8a04; padding: 3px 9px; border-radius: 999px;">DEBT</span>
                        @else
                            <span style="font-size: 10px; font-weight: 700; background: #e0f2fe; color: #0284c7; padding: 3px 9px; border-radius: 999px;">QRIS</span>
                        @endif
                        <span class="badge-cashier-tag">
                            <i class="fa-solid fa-user-tie"></i> Kasir: {{ $servedByCashier }}
                        </span>
                        <span style="font-size: 11px; color: #64748b;">
                            &bull; Order <strong>#{{ $order->id }}</strong> &bull; {{ optional($order->created_at)->format('H:i:s') }} WIB
                        </span>
                    </div>

                    <div class="csh-order-actions">
                        <div class="csh-order-total-box">
                            <span style="font-size: 14px; font-weight: 800; color: #0284c7;">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </span>
                            <span style="display: block; font-size: 9.5px; color: #94a3b8;">Total Belanja</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <button type="button" onclick="openOrderReceipt('{{ $order->id }}')" class="csh-btn-receipt">
                                <i class="fa-solid fa-print"></i> Struk
                            </button>
                        @php
                            $currentRole = strtolower((string) ($userRole ?? optional(auth()->user())->role ?? ''));
                            $isAdminUser = in_array($currentRole, ['admin'], true);
                        @endphp

                        @if($isAdminUser && $order->status !== 'cancelled')
                            <button type="button" onclick="openVoidModal('{{ $order->id }}')" class="csh-btn-void">
                                <i class="fa-solid fa-ban"></i> Void
                            </button>
                        @endif
                        </div>
                    </div>
                </div>

                <!-- Detail Barang yang Dibeli -->
                <div class="csh-items-box">
                    <span style="font-size: 10px; font-weight: 700; color: #475569; display: block; margin-bottom: 6px;">Item Dibeli:</span>
                    <div class="csh-items-list">
                        @forelse($order->orderItems as $item)
                            <div class="csh-item-chip">
                                <span class="csh-item-name">
                                    <strong>{{ $item->product->name ?? 'Produk Dihapus' }}</strong> ({{ $item->quantity }}x)
                                </span>
                                <span class="csh-item-price">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </span>
                            </div>
                        @empty
                            <span style="font-size: 10px; color: #94a3b8; font-style: italic;">Rincian item tidak ditemukan</span>
                        @endforelse
                    </div>
                </div>

                <!-- Info Pembayaran Tunai -->
                @if($order->payment_method === 'cash')
                <div class="csh-cash-info">
                    <span>Bayar: <strong style="color: #1e293b;">Rp {{ number_format($order->paid_amount, 0, ',', '.') }}</strong></span>
                    <span>Kembalian: <strong style="color: #16a34a;">Rp {{ number_format($order->change_amount, 0, ',', '.') }}</strong></span>
                </div>
                @endif
            </div>

            <!-- Modal Otorisasi Password Owner/Admin -->
            @if($order->status !== 'cancelled')
            <div id="voidModal-{{ $order->id }}" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.55); backdrop-filter: blur(3px); z-index: 99999; align-items: center; justify-content: center; padding: 16px;">
                <div style="background: #fff; width: 100%; max-width: 400px; border-radius: 14px; overflow: hidden; box-shadow: 0 18px 36px rgba(15, 23, 42, 0.25);">
                    <form action="{{ route('cashier.orders.void', $order->id) }}" method="POST">
                        @csrf
                        <div style="background: #dc2626; color: #fff; padding: 13px 18px; display: flex; justify-content: space-between; align-items: center;">
                            <h5 style="font-size: 14px; font-weight: 700; margin: 0;">Konfirmasi Pembatalan (Void)</h5>
                            <button type="button" onclick="closeVoidModal('{{ $order->id }}')" style="background: none; border: none; color: #fff; font-size: 16px; cursor: pointer;">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>
                        <div style="padding: 18px 20px;">
                            <p style="font-size: 12px; color: #64748b; margin-bottom: 14px;">
                                Transaksi ID: <strong>{{ $order->id }}</strong> senilai <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong> akan dibatalkan dan stok produk akan dikembalikan otomatis.
                            </p>
                            <div>
                                <label style="font-size: 11px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px;">Password Owner / Admin:</label>
                                <input type="password" name="owner_password" required placeholder="Masukkan password otorisasi..."
                                    style="width: 100%; padding: 9px 12px; border-radius: 8px; border: 1px solid #cbd5e1; font-size: 12px; outline: none; box-sizing: border-box;">
                            </div>
                        </div>
                        <div style="padding: 12px 20px; background: #f8fafc; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 10px;">
                            <button type="button" onclick="closeVoidModal('{{ $order->id }}')" style="padding: 7px 13px; background: #e2e8f0; color: #1e293b; border: none; border-radius: 8px; font-size: 12px; font-weight: 600; cursor: pointer;">Tutup</button>
                            <button type="submit" style="padding: 7px 14px; background: #dc2626; color: #fff; border: none; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer;">Setujui &amp; Batalkan</button>
                        </div>
                    </form>
                </div>
            </div>
            @endif
            @empty
            <div style="text-align: center; padding: 40px; color: #94a3b8;">
                <i class="fa-solid fa-receipt" style="font-size: 28px; margin-bottom: 8px; display: block;"></i>
                Belum ada transaksi {{ $isAdminView ? 'dari kasir manapun' : 'oleh ' . $activeUserName }} hari ini.
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@section('modals')
@php
    $receiptPayload = $activitiesCol->mapWithKeys(function ($ord) {
        return [
            $ord->id => [
                'id' => $ord->id,
                'time' => optional($ord->created_at)->format('d/m/Y H:i:s') . ' WIB',
                'cashier' => $ord->cashier->name ?? (auth()->user()->name ?? 'Kasir'),
                'customer' => $ord->user->name ?? 'Pelanggan Umum',
                'payment_method' => $ord->payment_method,
                'status' => $ord->status,
                'total_amount' => (float) $ord->total_amount,
                'paid_amount' => (float) $ord->paid_amount,
                'change_amount' => (float) $ord->change_amount,
                'items' => collect($ord->orderItems ?? [])->map(function ($it) {
                    return [
                        'name' => $it->product->name ?? 'Produk Dihapus',
                        'quantity' => (int) $it->quantity,
                        'price' => (float) $it->price,
                        'subtotal' => (float) $it->subtotal,
                    ];
                })->values()->all(),
            ],
        ];
    })->all();
@endphp

<div id="summaryReceiptModal" class="summary-receipt-backdrop" data-orders="{{ json_encode($receiptPayload) }}">
    <div class="summary-receipt-card">
        <div class="no-print" style="background: #1c2a3a; color: #ffffff; padding: 14px 20px; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-file-invoice"></i>
                <span style="font-size: 13px; font-weight: 700;">Invoice &amp; Struk Digital</span>
            </div>
            <button type="button" onclick="closeOrderReceipt()" style="background: none; border: none; color: #cbd5e1; font-size: 16px; cursor: pointer;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div id="summaryReceiptPrintArea" class="summary-receipt-body">
            <div style="text-align: center; margin-bottom: 10px;">
                <div style="font-size: 16px; font-weight: 800; color: #1c2a3a; letter-spacing: 0.5px;">MADUSIS</div>
                <div style="font-size: 11px; color: #64748b;">Struk Pembayaran &amp; Invoice Digital</div>
                <div style="font-size: 10px; color: #64748b; margin-top: 2px;">
                    No. Order: <strong id="rcptOrderId">-</strong>
                </div>
                <div style="font-size: 10px; color: #64748b;" id="rcptOrderTime">-</div>
                <div id="rcptVoidBadge" style="display: none; margin-top: 6px;">
                    <span style="font-size: 10px; font-weight: 700; background: #fee2e2; color: #dc2626; padding: 2px 8px; border-radius: 6px;">CANCELLED (VOID)</span>
                </div>
            </div>

            <div class="summary-receipt-divider"></div>

            <div style="font-size: 11px; display: flex; flex-direction: column; gap: 4px;">
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #64748b;">Kasir</span>
                    <strong style="color: #1e293b;" id="rcptCashierName">-</strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #64748b;">Pelanggan</span>
                    <strong style="color: #1e293b;" id="rcptCustomerName">-</strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #64748b;">Metode Bayar</span>
                    <strong style="color: #1c2a3a; text-transform: uppercase;" id="rcptPaymentMethod">-</strong>
                </div>
            </div>

            <div class="summary-receipt-divider"></div>
            <div id="rcptItemsList" style="display: flex; flex-direction: column; gap: 8px;"></div>
            <div class="summary-receipt-divider"></div>
            <div id="rcptTotalsBox" style="font-size: 11px; display: flex; flex-direction: column; gap: 5px;"></div>
            <div class="summary-receipt-divider"></div>

            <div style="text-align: center; font-size: 10px; color: #64748b;">
                Terima kasih telah berbelanja di <strong>Madusis</strong>.<br>
                Simpan struk ini sebagai bukti transaksi yang sah.
            </div>
        </div>

        <div class="no-print" style="padding: 12px 20px; background: #f8fafc; border-top: 1px solid #e2e8f0; display: flex; gap: 10px;">
            <button type="button" onclick="closeOrderReceipt()" style="flex: 1; padding: 9px 12px; border-radius: 10px; border: 1px solid #cbd5e1; background: #ffffff; color: #1c2a3a; font-size: 12px; font-weight: 600; cursor: pointer;">
                Tutup
            </button>
            <button type="button" onclick="window.print()" style="flex: 1.5; padding: 9px 12px; border-radius: 10px; border: none; background: #1c2a3a; color: #ffffff; font-size: 12px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px; box-shadow: 0 4px 12px rgba(28, 42, 58, 0.15);">
                <i class="fa-solid fa-print"></i> Cetak Struk
            </button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const receiptModalEl = document.getElementById('summaryReceiptModal');
    const summaryOrdersMap = receiptModalEl
        ? JSON.parse(receiptModalEl.getAttribute('data-orders') || '{}')
        : {};

    let isMobileKpiOpen = false;

    function isMobileKpiViewport() {
        return window.innerWidth <= 768;
    }

    function applyKpiViewportState() {
        const panel = document.getElementById('kpiCollapsiblePanel');
        const btn = document.getElementById('toggleKpiBtn');
        const label = document.getElementById('toggleKpiLabel');
        const icon = document.getElementById('toggleKpiIcon');
        const collapsedBar = document.getElementById('kpiCollapsedBar');

        if (!isMobileKpiViewport()) {
            panel?.classList.remove('is-open');
            collapsedBar?.classList.add('is-hidden');
            btn?.classList.remove('is-active');
            btn?.setAttribute('aria-expanded', 'true');
            if (label) label.innerText = 'Sembunyikan KPI';
            if (icon) icon.className = 'fa-solid fa-eye-slash';
            return;
        }

        panel?.classList.toggle('is-open', isMobileKpiOpen);
        collapsedBar?.classList.toggle('is-hidden', isMobileKpiOpen);
        btn?.classList.toggle('is-active', isMobileKpiOpen);
        btn?.setAttribute('aria-expanded', isMobileKpiOpen ? 'true' : 'false');
        if (label) label.innerText = isMobileKpiOpen ? 'Sembunyikan KPI' : 'Tampilkan KPI';
        if (icon) icon.className = isMobileKpiOpen ? 'fa-solid fa-eye-slash' : 'fa-solid fa-chart-pie';
    }

    function toggleKpiPanel() {
        if (!isMobileKpiViewport()) return;
        isMobileKpiOpen = !isMobileKpiOpen;
        applyKpiViewportState();
    }

    window.addEventListener('resize', applyKpiViewportState);
    document.addEventListener('DOMContentLoaded', applyKpiViewportState);

    function formatRp(num) {
        return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
    }

    function filterShiftOrders() {
        const keyword = (document.getElementById('shiftSearchInput')?.value || '').toLowerCase().trim();
        const tagFilter = (document.getElementById('shiftMethodFilter')?.value || '').toLowerCase().trim();
        const cards = document.querySelectorAll('#shiftOrdersList .shift-order-card');
        cards.forEach(card => {
            const searchHaystack = card.getAttribute('data-search') || '';
            const cardTag = card.getAttribute('data-tag') || '';
            const matchSearch = !keyword || searchHaystack.includes(keyword);
            const matchTag = !tagFilter || cardTag === tagFilter;
            card.style.display = (matchSearch && matchTag) ? '' : 'none';
        });
    }

    function openOrderReceipt(orderId) {
        const ord = summaryOrdersMap[orderId];
        const modal = document.getElementById('summaryReceiptModal');
        if (!ord || !modal) return;

        document.getElementById('rcptOrderId').innerText = ord.id;
        document.getElementById('rcptOrderTime').innerText = ord.time;
        document.getElementById('rcptCashierName').innerText = ord.cashier || '-';
        document.getElementById('rcptCustomerName').innerText = ord.customer;
        document.getElementById('rcptPaymentMethod').innerText = ord.payment_method || '-';

        const voidBadge = document.getElementById('rcptVoidBadge');
        if (voidBadge) {
            voidBadge.style.display = (ord.status === 'cancelled') ? 'block' : 'none';
        }

        const itemsContainer = document.getElementById('rcptItemsList');
        itemsContainer.innerHTML = '';
        if (ord.items && ord.items.length > 0) {
            ord.items.forEach(item => {
                const row = document.createElement('div');
                row.style.cssText = 'display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; font-size: 11px;';
                row.innerHTML = `
                    <div style="min-width: 0;">
                        <div style="font-weight: 600; color: #1e293b;">${item.name}</div>
                        <div style="font-size: 10px; color: #64748b;">${item.quantity} &times; ${formatRp(item.price)}</div>
                    </div>
                    <div style="font-weight: 700; color: #1c2a3a; white-space: nowrap;">${formatRp(item.subtotal)}</div>
                `;
                itemsContainer.appendChild(row);
            });
        } else {
            itemsContainer.innerHTML = '<div style="font-size: 11px; color: #94a3b8; font-style: italic;">Rincian item tidak tersedia</div>';
        }

        const totalsBox = document.getElementById('rcptTotalsBox');
        let totalsHtml = `
            <div style="display: flex; justify-content: space-between; font-size: 13px; font-weight: 800; color: #1c2a3a;">
                <span>Total</span>
                <span>${formatRp(ord.total_amount)}</span>
            </div>
        `;
        if (ord.payment_method === 'cash') {
            totalsHtml += `
                <div style="display: flex; justify-content: space-between; color: #475569;">
                    <span>Dibayar</span>
                    <span>${formatRp(ord.paid_amount)}</span>
                </div>
                <div style="display: flex; justify-content: space-between; color: #16a34a; font-weight: 700;">
                    <span>Kembalian</span>
                    <span>${formatRp(ord.change_amount)}</span>
                </div>
            `;
        } else if (ord.payment_method === 'debt') {
            const sisaUtang = Math.max(0, Number(ord.total_amount || 0) - Number(ord.paid_amount || 0));
            totalsHtml += `
                <div style="display: flex; justify-content: space-between; color: #475569;">
                    <span>Bayar Awal</span>
                    <span>${formatRp(ord.paid_amount)}</span>
                </div>
                <div style="display: flex; justify-content: space-between; color: #dc2626; font-weight: 700;">
                    <span>Tercatat Utang</span>
                    <span>${formatRp(sisaUtang)}</span>
                </div>
            `;
        }
        totalsBox.innerHTML = totalsHtml;
        modal.style.display = 'flex';
    }

    function closeOrderReceipt() {
        const modal = document.getElementById('summaryReceiptModal');
        if (modal) modal.style.display = 'none';
    }

    function openVoidModal(id) {
        const modal = document.getElementById('voidModal-' + id);
        if (modal) {
            modal.style.display = 'flex';
        }
    }

    function closeVoidModal(id) {
        const modal = document.getElementById('voidModal-' + id);
        if (modal) {
            modal.style.display = 'none';
        }
    }

    document.addEventListener('click', function (e) {
        const receiptModal = document.getElementById('summaryReceiptModal');
        if (receiptModal && e.target === receiptModal) {
            closeOrderReceipt();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeOrderReceipt();
        }
    });
</script>
@endsection