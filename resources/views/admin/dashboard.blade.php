@extends('layouts.app')
@section('title', 'Madusis')
@section('styles')
<style>
    .adm-dash-wrap {
        flex: 1;
        min-height: 0;
        height: 100%;
        width: 100%;
        padding: 14px 24px 16px;
        background: #f8fafc;
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        gap: 14px;
        font-family: 'Poppins', sans-serif;
    }
    .adm-table-card {
        flex: 1;
        min-height: 0;
        min-width: 0;
        width: 100%;
        max-width: 100%;
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid var(--border-color, #e2e8f0);
        padding: 12px 16px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        box-sizing: border-box;
    }
    .adm-table-scroll {
        flex: 1;
        min-height: 0;
        overflow-y: auto;
        overflow-x: auto;
        border: 1px solid #f1f5f9;
        border-radius: 10px;
        -webkit-overflow-scrolling: touch;
    }
    .adm-table-scroll::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    .adm-table-scroll::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 999px;
    }
    .adm-table-scroll::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 999px;
    }
    .adm-table-scroll::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
    .adm-table thead th {
        position: sticky;
        top: 0;
        z-index: 5;
        background: #f1f5f9;
    }
    .adm-dash-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        flex-shrink: 0;
    }
    .adm-header-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    /* Tombol Toggle & Bar Ringkasan KPI: Disembunyikan di PC, Aktif di Mobile */
    .adm-kpi-toggle-btn {
        display: none;
    }
    .adm-kpi-collapsed-bar {
        display: none;
    }

    .adm-btn-primary {
        background: linear-gradient(135deg, #1c2a3a 0%, #0284c7 100%);
        color: #ffffff;
        text-decoration: none;
        padding: 10px 18px;
        border-radius: 9px;
        font-size: 11.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        white-space: nowrap;
        box-shadow: 0 3px 10px rgba(28, 42, 58, 0.14);
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }
    .adm-btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 5px 14px rgba(28, 42, 58, 0.2);
    }

    /* KPI Strip Bergaya Gradien */
    .adm-kpi-wrapper {
        display: block;
        flex-shrink: 0;
    }
    .kpi-showcase-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
    }
    @media (max-width: 1100px) {
        .kpi-showcase-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (max-width: 600px) {
        .kpi-showcase-grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 8px;
        }
    }
    .kpi-gradient-card {
        position: relative;
        overflow: hidden;
        border-radius: 14px;
        padding: 12px 16px;
        color: #ffffff;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.1);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 88px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .kpi-gradient-card:hover {
        transform: translateY(-1px);
        box-shadow: 0 12px 22px rgba(15, 23, 42, 0.14);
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
        gap: 8px;
        position: relative;
        z-index: 2;
    }
    .kpi-mini-icon {
        width: 24px;
        height: 24px;
        border-radius: 7px;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(4px);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        color: #ffffff;
        flex-shrink: 0;
    }
    .kpi-card-label {
        font-size: 11.5px;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.95);
    }
    .kpi-card-value {
        font-size: 18px;
        font-weight: 800;
        line-height: 1.15;
        margin: 6px 0 3px 0;
        position: relative;
        z-index: 2;
        letter-spacing: -0.3px;
        word-break: break-word;
    }
    .kpi-card-sub {
        font-size: 10.5px;
        color: rgba(255, 255, 255, 0.85);
        position: relative;
        z-index: 2;
    }
    .kpi-watermark-icon {
        position: absolute;
        right: -8px;
        bottom: -12px;
        font-size: 64px;
        color: rgba(255, 255, 255, 0.14);
        pointer-events: none;
        z-index: 1;
    }

    /* Filter & Toolbar */
    .adm-filter-card {
        background: #ffffff;
        padding: 10px 14px;
        border-radius: 12px;
        border: 1px solid var(--border-color, #e2e8f0);
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        flex-shrink: 0;
    }
    .adm-filter-controls {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        flex: 1 1 320px;
        min-width: 0;
    }
    .adm-desktop-filters {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }
    .adm-mobile-dropdown-wrap {
        display: none;
    }
    .adm-input,
    .adm-select {
        padding: 8px 12px;
        border-radius: 9px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        font-size: 12px;
        color: #1e293b;
        outline: none;
        box-sizing: border-box;
        transition: all 0.18s ease;
    }
    .adm-input:focus,
    .adm-select:focus {
        border-color: #1c2a3a;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(28, 42, 58, 0.08);
    }
    .adm-btn-reset {
        padding: 8px 12px;
        border-radius: 9px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #475569;
        font-size: 11.5px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        white-space: nowrap;
    }
    .adm-btn-reset:hover {
        background: #f1f5f9;
        color: #1e293b;
    }

    /* Table Card */
    .adm-table {
        width: 100%;
        min-width: 780px;
        border-collapse: collapse;
        font-size: 12px;
    }
    .adm-table thead tr {
        background: #f1f5f9;
        text-align: left;
        color: #475569;
    }
    .adm-table th {
        padding: 10px 12px;
        font-weight: 700;
        white-space: nowrap;
        border-bottom: 1px solid #e2e8f0;
    }
    .adm-table td {
        padding: 10px 12px;
        vertical-align: middle;
    }
    .adm-table tbody tr.product-row {
        border-bottom: 1px solid #f1f5f9;
        transition: background 0.15s ease;
    }
    .adm-table tbody tr.product-row:hover {
        background: #f8fafc;
    }

    /* Mobile Card View (<= 640px) */
    .adm-mobile-list {
        display: none;
    }
    .adm-mobile-card {
        width: 100%;
        max-width: 100%;
        min-width: 0;
        box-sizing: border-box;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 12px;
        display: flex;
        flex-direction: column;
        gap: 7px;
        flex-shrink: 0;
    }
    .adm-mobile-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 8px;
        min-width: 0;
    }
    .adm-mobile-prod-info {
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: 0;
        flex: 1;
    }
    .adm-mobile-stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 6px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 7px 8px;
        min-width: 0;
    }
    .adm-mobile-stat-item {
        display: flex;
        flex-direction: column;
        gap: 1px;
        min-width: 0;
    }
    .adm-mobile-stat-label {
        font-size: 9px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
    }
    .adm-mobile-stat-val {
        font-size: 11px;
        font-weight: 700;
        color: #0f172a;
        overflow-wrap: anywhere;
    }
    .adm-mobile-actions {
        display: flex;
        gap: 6px;
        min-width: 0;
    }
    .adm-mobile-actions .btn-action-edit,
    .adm-mobile-actions .btn-action-delete {
        flex: 1;
        min-width: 0;
        justify-content: center;
        padding: 6px 8px;
        font-size: 10.5px;
    }

    .stock-pill {
        font-size: 11px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 999px;
        display: inline-block;
        white-space: nowrap;
        max-width: fit-content;
    }
    .stock-low {
        background: #fee2e2;
        color: #dc2626;
    }
    .stock-normal {
        background: #f1f5f9;
        color: #1e293b;
    }
    .status-badge {
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 700;
        display: inline-block;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .status-active {
        background: #dcfce7;
        color: #16a34a;
    }
    .status-inactive {
        background: #fee2e2;
        color: #dc2626;
    }
    .adm-action-group {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        flex-wrap: nowrap;
    }
    .btn-action-edit {
        background: #e2e8f0;
        color: #1e293b;
        text-decoration: none;
        padding: 6px 11px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 11px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: background 0.18s ease, color 0.18s ease;
        white-space: nowrap;
    }
    .btn-action-edit:hover {
        background: #1c2a3a;
        color: #ffffff;
    }
    .btn-action-delete {
        background: #fee2e2;
        color: #dc2626;
        border: 1px solid #fecaca;
        padding: 6px 10px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 11px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        cursor: pointer;
        transition: background 0.18s ease, color 0.18s ease, border-color 0.18s ease;
        white-space: nowrap;
    }
    .btn-action-delete:hover {
        background: #dc2626;
        color: #ffffff;
        border-color: #dc2626;
    }

    /* Mode Mobile (<= 768px): KPI disembunyikan default & tombol Hide/Show KPI muncul */
    @media (max-width: 768px) {
        .adm-dash-wrap {
            padding: 10px 10px 12px;
            gap: 8px;
        }
        .adm-dash-header {
            padding: 10px 12px;
            border-radius: 12px;
            gap: 8px;
        }
        .adm-kpi-toggle-btn {
            background: #ffffff;
            color: #1c2a3a;
            border: 1px solid #cbd5e1;
            padding: 8px 12px;
            border-radius: 9px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            white-space: nowrap;
            transition: all 0.16s ease;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        }
        .adm-kpi-toggle-btn.is-active {
            background: #1c2a3a;
            color: #ffffff;
            border-color: #1c2a3a;
        }
        .adm-kpi-collapsed-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 6px;
            background: #ffffff;
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
            padding: 7px 10px;
            flex-shrink: 0;
        }
        .adm-kpi-collapsed-bar.is-hidden {
            display: none;
        }
        .adm-quick-stats {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 5px;
        }
        .adm-quick-chip {
            font-size: 10px;
            font-weight: 600;
            color: #334155;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 2px 7px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .adm-quick-chip strong {
            color: #0f172a;
            font-weight: 700;
        }

        .adm-kpi-wrapper {
            display: grid;
            grid-template-rows: 0fr;
            opacity: 0;
            margin-top: -8px;
            pointer-events: none;
            transition: grid-template-rows 0.3s cubic-bezier(0.16, 1, 0.3, 1),
                        opacity 0.22s ease,
                        margin-top 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .adm-kpi-wrapper.is-open {
            grid-template-rows: 1fr;
            opacity: 1;
            margin-top: 0;
            pointer-events: auto;
        }
        .adm-kpi-inner {
            overflow: hidden;
        }

        .adm-filter-card {
            padding: 8px 10px;
            gap: 6px;
        }
        .adm-table-card {
            padding: 10px 12px;
            border-radius: 12px;
        }
    }

    /* Khusus Mobile (<= 640px): Sembunyikan filter desktop, tampilkan dropdown scrollable mobile */
    @media (max-width: 640px) {
        .adm-desktop-filters {
            display: none;
        }
        .adm-mobile-dropdown-wrap {
            position: relative;
            display: block;
            width: 100%;
            min-width: 0;
        }
        .adm-mobile-dd-trigger {
            width: 100%;
            padding: 8px 12px;
            border-radius: 9px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #1e293b;
            font-size: 11.5px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            cursor: pointer;
            box-sizing: border-box;
        }
        .adm-mobile-dd-menu {
            display: none;
            position: absolute;
            top: calc(100% + 4px);
            left: 0;
            right: 0;
            z-index: 90;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.14);
            max-height: 210px;
            overflow-y: auto;
            overflow-x: hidden;
            -webkit-overflow-scrolling: touch;
            padding: 4px 0;
        }
        .adm-mobile-dd-menu.is-open {
            display: block;
        }
        .adm-mobile-dd-group {
            padding: 5px 10px 3px;
            font-size: 9.5px;
            font-weight: 700;
            text-transform: uppercase;
            color: #64748b;
            background: #f8fafc;
            border-top: 1px solid #f1f5f9;
            border-bottom: 1px solid #f1f5f9;
        }
        .adm-mobile-dd-group:first-child {
            border-top: none;
        }
        .adm-mobile-dd-item {
            width: 100%;
            border: none;
            background: transparent;
            text-align: left;
            padding: 7px 12px;
            font-size: 11.5px;
            color: #1e293b;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .adm-mobile-dd-item:hover,
        .adm-mobile-dd-item.is-selected {
            background: #e0f2fe;
            color: #0369a1;
            font-weight: 700;
        }

        .adm-table-scroll {
            display: none;
        }
        .adm-mobile-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            padding-right: 2px;
            width: 100%;
            max-width: 100%;
            min-width: 0;
            -webkit-overflow-scrolling: touch;
        }
    }

    @media (max-width: 600px) {
        .adm-dash-header > div:first-child {
            width: 100%;
        }
        .adm-header-actions {
            width: 100%;
        }
        .adm-kpi-toggle-btn,
        .adm-header-actions .adm-btn-primary {
            flex: 1 1 130px;
        }
        .adm-btn-reset {
            flex: 1 1 100%;
            max-width: 100%;
            min-width: 0;
        }
    }
</style>
@endsection
@section('content')
@php
    $prodCollection = collect($products ?? []);
    $totalProductsCount = $prodCollection->count();
    $lowStockCount = $prodCollection->filter(fn($p) => (int) ($p->stock ?? 0) <= 6)->count();
    $inactiveCount = $prodCollection->filter(fn($p) => empty($p->is_available))->count();
    $totalStockCapital = $prodCollection->sum(function($p) {
        return max(0, (int) ($p->stock ?? 0)) * max(0, (float) ($p->purchase_price ?? 0));
    });
    $categoryOptions = $prodCollection
        ->map(fn($p) => data_get($p, 'category.name'))
        ->filter()
        ->unique()
        ->sort()
        ->values();
@endphp
<div class="adm-dash-wrap">
    <!-- Header Admin -->
    <div class="adm-dash-header">
        <div>
            <h2 style="font-size: 20px; font-weight: 800; color: #1e293b; margin: 0;">Manajemen Stok &amp; Katalog</h2>
            <p style="font-size: 11.5px; color: #64748b; margin: 3px 0 0 0;">
                Kelola harga modal, harga jual, stok gudang, dan ketersediaan barang warung
            </p>
        </div>
        <div class="adm-header-actions">
            <!-- Tombol ini hanya muncul di mode mobile (<= 768px) -->
            <button type="button" class="adm-kpi-toggle-btn" id="toggleAdmKpiBtn" onclick="toggleAdmKpiPanel()" aria-expanded="false" aria-controls="admKpiWrapper">
                <i class="fa-solid fa-chart-pie" id="toggleAdmKpiIcon"></i>
                <span id="toggleAdmKpiLabel">Tampilkan KPI</span>
            </button>

            <a href="{{ route('admin.products.create') }}" class="adm-btn-primary">
                <i class="fa-solid fa-plus"></i> Tambah Produk Baru
            </a>
        </div>
    </div>

    <!-- Bar Ringkasan Cepat Saat KPI Disembunyikan di Mobile -->
    <div class="adm-kpi-collapsed-bar" id="admKpiCollapsedBar">
        <div class="adm-quick-stats">
            <span class="adm-quick-chip">
                <i class="fa-solid fa-boxes-stacked" style="color: #4653e5;"></i>
                Produk: <strong>{{ $totalProductsCount }}</strong>
            </span>
            <span class="adm-quick-chip">
                <i class="fa-solid fa-eye-slash" style="color: #0369a1;"></i>
                Non-Aktif: <strong>{{ $inactiveCount }}</strong>
            </span>
            <span class="adm-quick-chip">
                <i class="fa-solid fa-triangle-exclamation" style="color: #d97706;"></i>
                Stok Kritis: <strong>{{ $lowStockCount }}</strong>
            </span>
        </div>
        <span style="font-size: 10px; color: #64748b;">
            KPI disembunyikan &bull; Klik <strong>Tampilkan KPI</strong>
        </span>
    </div>

    <!-- Panel KPI: Selalu tampil di PC, bisa di-toggle di Mobile -->
    <div class="adm-kpi-wrapper" id="admKpiWrapper">
        <div class="adm-kpi-inner">
            <div class="kpi-showcase-grid">
                <div class="kpi-gradient-card kpi-grad-indigo">
                    <div class="kpi-card-top">
                        <span class="kpi-mini-icon"><i class="fa-solid fa-boxes-stacked"></i></span>
                        <span class="kpi-card-label">Total Produk</span>
                    </div>
                    <div class="kpi-card-value">{{ $totalProductsCount }} Item</div>
                    <div class="kpi-card-sub">Akumulasi katalog warung</div>
                    <i class="fa-solid fa-boxes-stacked kpi-watermark-icon"></i>
                </div>
                <div class="kpi-gradient-card kpi-grad-emerald">
                    <div class="kpi-card-top">
                        <span class="kpi-mini-icon"><i class="fa-solid fa-coins"></i></span>
                        <span class="kpi-card-label">Estimasi Nilai Modal</span>
                    </div>
                    <div class="kpi-card-value">Rp {{ number_format($totalStockCapital, 0, ',', '.') }}</div>
                    <div class="kpi-card-sub">&#8599; Stok &times; harga beli</div>
                    <i class="fa-solid fa-sack-dollar kpi-watermark-icon"></i>
                </div>
                <div class="kpi-gradient-card kpi-grad-cyan">
                    <div class="kpi-card-top">
                        <span class="kpi-mini-icon"><i class="fa-solid fa-eye-slash"></i></span>
                        <span class="kpi-card-label">Produk Non-Aktif</span>
                    </div>
                    <div class="kpi-card-value">{{ $inactiveCount }} Item</div>
                    <div class="kpi-card-sub">Status tidak tersedia</div>
                    <i class="fa-solid fa-receipt kpi-watermark-icon"></i>
                </div>
                <div class="kpi-gradient-card kpi-grad-amber">
                    <div class="kpi-card-top">
                        <span class="kpi-mini-icon"><i class="fa-solid fa-triangle-exclamation"></i></span>
                        <span class="kpi-card-label">Stok Kritis (&le; 6)</span>
                    </div>
                    <div class="kpi-card-value">{{ $lowStockCount }} Item</div>
                    <div class="kpi-card-sub">Perlu restock segera</div>
                    <i class="fa-solid fa-clock kpi-watermark-icon"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter, Pencarian & Sorting Bar -->
    <div class="adm-filter-card">
        <div class="adm-filter-controls">
            <div style="position: relative; min-width: 190px; flex: 1; max-width: 300px;">
                <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 12px;"></i>
                <input type="text" id="adminProductSearch" oninput="applyAdminFilters()" placeholder="Cari nama produk atau kategori..."
                    class="adm-input" style="width: 100%; padding-left: 33px;">
            </div>

            <!-- Filter Desktop Asli (Tidak diubah) -->
            <div class="adm-desktop-filters">
                <select id="adminCategoryFilter" onchange="applyAdminFilters()" class="adm-select">
                    <option value="">Semua Kategori</option>
                    @foreach($categoryOptions as $catName)
                        <option value="{{ strtolower($catName) }}">{{ $catName }}</option>
                    @endforeach
                </select>
                <select id="adminStatusFilter" onchange="applyAdminFilters()" class="adm-select">
                    <option value="">Semua Status</option>
                    <option value="active">Aktif</option>
                    <option value="inactive">Non-Aktif</option>
                </select>
                <select id="adminStockFilter" onchange="applyAdminFilters()" class="adm-select">
                    <option value="">Semua Stok</option>
                    <option value="low">Stok Kritis (&le; 6)</option>
                    <option value="empty">Habis (0)</option>
                </select>
                <select id="adminSortSelect" onchange="applyAdminFilters()" class="adm-select">
                    <option value="default">Urutan Default</option>
                    <option value="stock_asc">Stok: Terendah &rarr; Tertinggi</option>
                    <option value="stock_desc">Stok: Tertinggi &rarr; Terendah</option>
                    <option value="price_asc">Harga Jual: Termurah</option>
                    <option value="price_desc">Harga Jual: Termahal</option>
                </select>
            </div>

            <!-- Dropdown Scrollable Khusus Mobile (<= 640px) -->
            <div class="adm-mobile-dropdown-wrap" id="admMobileDropdownWrap">
                <input type="hidden" id="admMobileFilterValue" value="">
                <button type="button" class="adm-mobile-dd-trigger" id="admMobileDdTrigger" onclick="toggleMobileFilterDropdown(event)" aria-expanded="false">
                    <span id="admMobileDdLabel">Semua Filter &amp; Urutan</span>
                    <i class="fa-solid fa-chevron-down" id="admMobileDdChevron" style="font-size: 10px; color: #64748b;"></i>
                </button>
                <div class="adm-mobile-dd-menu" id="admMobileDdMenu" role="listbox">
                    <div class="adm-mobile-dd-group">Umum</div>
                    <button type="button" class="adm-mobile-dd-item is-selected" data-value="" data-label="Semua Filter & Urutan" onclick="selectMobileFilterOption(this)">
                        <span>Semua Produk</span>
                    </button>

                    @if($categoryOptions->isNotEmpty())
                    <div class="adm-mobile-dd-group">Kategori</div>
                    @foreach($categoryOptions as $catName)
                    <button type="button" class="adm-mobile-dd-item" data-value="cat:{{ strtolower($catName) }}" data-label="Kategori: {{ $catName }}" onclick="selectMobileFilterOption(this)">
                        <span>{{ $catName }}</span>
                    </button>
                    @endforeach
                    @endif

                    <div class="adm-mobile-dd-group">Status &amp; Stok</div>
                    <button type="button" class="adm-mobile-dd-item" data-value="status:active" data-label="Status: Aktif" onclick="selectMobileFilterOption(this)">
                        <span>Status: Aktif</span>
                    </button>
                    <button type="button" class="adm-mobile-dd-item" data-value="status:inactive" data-label="Status: Non-Aktif" onclick="selectMobileFilterOption(this)">
                        <span>Status: Non-Aktif</span>
                    </button>
                    <button type="button" class="adm-mobile-dd-item" data-value="stock:low" data-label="Stok Kritis (&le; 6)" onclick="selectMobileFilterOption(this)">
                        <span>Stok Kritis (&le; 6)</span>
                    </button>
                    <button type="button" class="adm-mobile-dd-item" data-value="stock:empty" data-label="Stok Habis (0)" onclick="selectMobileFilterOption(this)">
                        <span>Stok Habis (0)</span>
                    </button>

                    <div class="adm-mobile-dd-group">Urutan</div>
                    <button type="button" class="adm-mobile-dd-item" data-value="sort:stock_asc" data-label="Stok: Terendah &rarr; Tertinggi" onclick="selectMobileFilterOption(this)">
                        <span>Stok: Terendah &rarr; Tertinggi</span>
                    </button>
                    <button type="button" class="adm-mobile-dd-item" data-value="sort:stock_desc" data-label="Stok: Tertinggi &rarr; Terendah" onclick="selectMobileFilterOption(this)">
                        <span>Stok: Tertinggi &rarr; Terendah</span>
                    </button>
                    <button type="button" class="adm-mobile-dd-item" data-value="sort:price_asc" data-label="Harga Jual: Termurah" onclick="selectMobileFilterOption(this)">
                        <span>Harga Jual: Termurah</span>
                    </button>
                    <button type="button" class="adm-mobile-dd-item" data-value="sort:price_desc" data-label="Harga Jual: Termahal" onclick="selectMobileFilterOption(this)">
                        <span>Harga Jual: Termahal</span>
                    </button>
                </div>
            </div>

            <button type="button" onclick="resetAdminFilters()" class="adm-btn-reset">
                <i class="fa-solid fa-rotate-left"></i> Reset
            </button>
        </div>
        <span style="font-size: 11.5px; color: #64748b;" id="productCountInfo">
            Menampilkan <strong>{{ $totalProductsCount }}</strong> produk
        </span>
    </div>

    <!-- Table & Kartu Ringkasan Produk -->
    <div class="adm-table-card">
        <!-- Tabel (PC & Tablet) -->
        <div class="adm-table-scroll">
            <table class="adm-table" id="adminProductsTable">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga Modal</th>
                        <th>Harga Jual</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="productTableBody">
                    @forelse($prodCollection as $prod)
                    @php
                        $stokAngka = (int) ($prod->stock ?? 0);
                        $hargaJualAngka = (float) ($prod->selling_price ?? 0);
                        $statusKey = $prod->is_available ? 'active' : 'inactive';
                    @endphp
                    <tr class="product-row"
                        data-name="{{ strtolower($prod->name) }}"
                        data-category="{{ strtolower($prod->category->name ?? '') }}"
                        data-status="{{ $statusKey }}"
                        data-stock="{{ $stokAngka }}"
                        data-price="{{ $hargaJualAngka }}">
                        <td style="font-weight: 700; color: #1e293b; white-space: nowrap;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                @if($prod->image)
                                    <img src="{{ asset($prod->image) }}" alt="{{ $prod->name }}"
                                        style="width: 32px; height: 32px; border-radius: 8px; object-fit: cover; border: 1px solid #e2e8f0; flex-shrink: 0;">
                                @else
                                    <div style="width: 32px; height: 32px; border-radius: 8px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; color: #94a3b8; flex-shrink: 0;">
                                        <i class="fa-solid fa-box"></i>
                                    </div>
                                @endif
                                <span>{{ $prod->name }}</span>
                            </div>
                        </td>
                        <td style="color: #475569; white-space: nowrap;">{{ $prod->category->name ?? '-' }}</td>
                        <td style="color: #64748b; white-space: nowrap;">Rp {{ number_format($prod->purchase_price, 0, ',', '.') }}</td>
                        <td style="font-weight: 700; color: #059669; white-space: nowrap;">Rp {{ number_format($prod->selling_price, 0, ',', '.') }}</td>
                        <td style="white-space: nowrap;">
                            <span class="stock-pill {{ $stokAngka <= 6 ? 'stock-low' : 'stock-normal' }}">
                                {{ $stokAngka <= 0 ? 'Habis (0)' : ($stokAngka <= 6 ? 'Kritis (' . $stokAngka . ')' : $stokAngka) }}
                            </span>
                        </td>
                        <td style="white-space: nowrap;">
                            <span class="status-badge {{ $prod->is_available ? 'status-active' : 'status-inactive' }}">
                                {{ $prod->is_available ? 'Aktif' : 'Non-Aktif' }}
                            </span>
                        </td>
                        <td style="text-align: center; white-space: nowrap;">
                            <div class="adm-action-group">
                                <a href="{{ route('admin.products.edit', $prod->id) }}" class="btn-action-edit">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </a>
                                <form action="{{ route('admin.products.destroy', $prod->id) }}" method="POST"
                                    style="display: inline; margin: 0;"
                                    onsubmit="return confirm('Yakin ingin menghapus produk \'{{ addslashes($prod->name) }}\'?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action-delete" title="Hapus Produk">
                                        <i class="fa-solid fa-trash-can"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr id="emptyRow">
                        <td colspan="7" style="text-align: center; padding: 32px; color: #94a3b8;">
                            <i class="fa-solid fa-box-open" style="font-size: 26px; display: block; margin-bottom: 8px;"></i>
                            Belum ada produk terdaftar.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Kartu Ringkas (HP <= 640px) -->
        <div class="adm-mobile-list" id="productMobileList">
            @forelse($prodCollection as $prod)
            @php
                $stokAngka = (int) ($prod->stock ?? 0);
                $hargaJualAngka = (float) ($prod->selling_price ?? 0);
                $statusKey = $prod->is_available ? 'active' : 'inactive';
            @endphp
            <div class="adm-mobile-card product-mobile-item"
                data-name="{{ strtolower($prod->name) }}"
                data-category="{{ strtolower($prod->category->name ?? '') }}"
                data-status="{{ $statusKey }}"
                data-stock="{{ $stokAngka }}"
                data-price="{{ $hargaJualAngka }}">
                <div class="adm-mobile-top">
                    <div class="adm-mobile-prod-info">
                        @if($prod->image)
                            <img src="{{ asset($prod->image) }}" alt="{{ $prod->name }}"
                                style="width: 32px; height: 32px; border-radius: 8px; object-fit: cover; border: 1px solid #e2e8f0; flex-shrink: 0;">
                        @else
                            <div style="width: 32px; height: 32px; border-radius: 8px; background: #ffffff; border: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: center; color: #94a3b8; flex-shrink: 0;">
                                <i class="fa-solid fa-box"></i>
                            </div>
                        @endif
                        <div style="min-width: 0;">
                            <div style="font-size: 12.5px; font-weight: 800; color: #0f172a; overflow-wrap: anywhere;">{{ $prod->name }}</div>
                            <div style="font-size: 10px; color: #64748b; overflow-wrap: anywhere;">{{ $prod->category->name ?? '-' }}</div>
                        </div>
                    </div>
                    <span class="status-badge {{ $prod->is_available ? 'status-active' : 'status-inactive' }}">
                        {{ $prod->is_available ? 'Aktif' : 'Non-Aktif' }}
                    </span>
                </div>

                <div class="adm-mobile-stats">
                    <div class="adm-mobile-stat-item">
                        <span class="adm-mobile-stat-label">Harga Jual</span>
                        <span class="adm-mobile-stat-val" style="color: #059669;">Rp {{ number_format($prod->selling_price, 0, ',', '.') }}</span>
                    </div>
                    <div class="adm-mobile-stat-item">
                        <span class="adm-mobile-stat-label">Harga Modal</span>
                        <span class="adm-mobile-stat-val" style="color: #64748b;">Rp {{ number_format($prod->purchase_price, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px; min-width: 0;">
                    <span style="font-size: 10px; font-weight: 600; color: #64748b; text-transform: uppercase;">Stok</span>
                    <span class="stock-pill {{ $stokAngka <= 6 ? 'stock-low' : 'stock-normal' }}">
                        {{ $stokAngka <= 0 ? 'Habis (0)' : ($stokAngka <= 6 ? 'Kritis (' . $stokAngka . ')' : $stokAngka) }}
                    </span>
                </div>

                <div class="adm-mobile-actions">
                    <a href="{{ route('admin.products.edit', $prod->id) }}" class="btn-action-edit">
                        <i class="fa-solid fa-pen-to-square"></i> Edit
                    </a>
                    <form action="{{ route('admin.products.destroy', $prod->id) }}" method="POST"
                        style="flex: 1; display: flex; min-width: 0; margin: 0;"
                        onsubmit="return confirm('Yakin ingin menghapus produk \'{{ addslashes($prod->name) }}\'?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-action-delete" style="width: 100%;" title="Hapus Produk">
                            <i class="fa-solid fa-trash-can"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div style="text-align: center; padding: 24px; color: #94a3b8; font-size: 12px;">
                <i class="fa-solid fa-box-open" style="font-size: 22px; display: block; margin-bottom: 6px;"></i>
                Belum ada produk terdaftar.
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
    let isMobileAdmKpiOpen = false;

    function dismissAdmToast(el) {
        if (!el || el.classList.contains('is-hiding')) return;
        el.classList.add('is-hiding');
        setTimeout(() => {
            if (el.parentElement) el.parentElement.removeChild(el);
        }, 260);
    }

    function isMobileAdmViewport() {
        return window.innerWidth <= 768;
    }

    function isMobileFilterViewport() {
        return window.innerWidth <= 640;
    }

    function applyAdmKpiViewportState() {
        const wrapper = document.getElementById('admKpiWrapper');
        const btn = document.getElementById('toggleAdmKpiBtn');
        const label = document.getElementById('toggleAdmKpiLabel');
        const icon = document.getElementById('toggleAdmKpiIcon');
        const collapsedBar = document.getElementById('admKpiCollapsedBar');

        if (!isMobileAdmViewport()) {
            wrapper?.classList.remove('is-open');
            collapsedBar?.classList.add('is-hidden');
            btn?.classList.remove('is-active');
            btn?.setAttribute('aria-expanded', 'true');
            if (label) label.innerText = 'Hide KPI';
            if (icon) icon.className = 'fa-solid fa-eye-slash';
            return;
        }

        wrapper?.classList.toggle('is-open', isMobileAdmKpiOpen);
        collapsedBar?.classList.toggle('is-hidden', isMobileAdmKpiOpen);
        btn?.classList.toggle('is-active', isMobileAdmKpiOpen);
        btn?.setAttribute('aria-expanded', isMobileAdmKpiOpen ? 'true' : 'false');
        if (label) label.innerText = isMobileAdmKpiOpen ? 'Hide KPI' : 'Tampilkan KPI';
        if (icon) icon.className = isMobileAdmKpiOpen ? 'fa-solid fa-eye-slash' : 'fa-solid fa-chart-pie';
    }

    function toggleAdmKpiPanel() {
        if (!isMobileAdmViewport()) return;
        isMobileAdmKpiOpen = !isMobileAdmKpiOpen;
        applyAdmKpiViewportState();
    }

    function toggleMobileFilterDropdown(e) {
        if (e) e.stopPropagation();
        const menu = document.getElementById('admMobileDdMenu');
        const trigger = document.getElementById('admMobileDdTrigger');
        const chevron = document.getElementById('admMobileDdChevron');
        if (!menu) return;
        const willOpen = !menu.classList.contains('is-open');
        menu.classList.toggle('is-open', willOpen);
        trigger?.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        if (chevron) {
            chevron.className = willOpen ? 'fa-solid fa-chevron-up' : 'fa-solid fa-chevron-down';
        }
    }

    function closeMobileFilterDropdown() {
        const menu = document.getElementById('admMobileDdMenu');
        const trigger = document.getElementById('admMobileDdTrigger');
        const chevron = document.getElementById('admMobileDdChevron');
        menu?.classList.remove('is-open');
        trigger?.setAttribute('aria-expanded', 'false');
        if (chevron) chevron.className = 'fa-solid fa-chevron-down';
    }

    function selectMobileFilterOption(btn) {
        if (!btn) return;
        const val = btn.getAttribute('data-value') || '';
        const lbl = btn.getAttribute('data-label') || 'Semua Filter & Urutan';
        const hiddenVal = document.getElementById('admMobileFilterValue');
        const labelEl = document.getElementById('admMobileDdLabel');

        if (hiddenVal) hiddenVal.value = val;
        if (labelEl) labelEl.innerHTML = lbl;

        document.querySelectorAll('#admMobileDdMenu .adm-mobile-dd-item').forEach(item => {
            item.classList.toggle('is-selected', item === btn);
        });

        closeMobileFilterDropdown();
        applyAdminFilters();
    }

    function applyAdminFilters() {
        const keyword = (document.getElementById('adminProductSearch')?.value || '').toLowerCase().trim();
        const tbody = document.getElementById('productTableBody');
        const mobileList = document.getElementById('productMobileList');
        if (!tbody) return;

        let catFilter = '';
        let statusFilter = '';
        let stockFilter = '';
        let sortBy = 'default';

        if (isMobileFilterViewport()) {
            const mobVal = (document.getElementById('admMobileFilterValue')?.value || '').toLowerCase().trim();
            if (mobVal.startsWith('cat:')) {
                catFilter = mobVal.replace('cat:', '');
            } else if (mobVal.startsWith('status:')) {
                statusFilter = mobVal.replace('status:', '');
            } else if (mobVal.startsWith('stock:')) {
                stockFilter = mobVal.replace('stock:', '');
            } else if (mobVal.startsWith('sort:')) {
                sortBy = mobVal.replace('sort:', '');
            }
        } else {
            catFilter = (document.getElementById('adminCategoryFilter')?.value || '').toLowerCase().trim();
            statusFilter = (document.getElementById('adminStatusFilter')?.value || '').toLowerCase().trim();
            stockFilter = (document.getElementById('adminStockFilter')?.value || '').toLowerCase().trim();
            sortBy = document.getElementById('adminSortSelect')?.value || 'default';
        }

        const rows = Array.from(tbody.querySelectorAll('tr.product-row'));
        const mobileCards = mobileList ? Array.from(mobileList.querySelectorAll('.product-mobile-item')) : [];

        const compareItems = (a, b) => {
            const stockA = Number(a.getAttribute('data-stock') || 0);
            const stockB = Number(b.getAttribute('data-stock') || 0);
            const priceA = Number(a.getAttribute('data-price') || 0);
            const priceB = Number(b.getAttribute('data-price') || 0);
            if (sortBy === 'stock_asc') return stockA - stockB;
            if (sortBy === 'stock_desc') return stockB - stockA;
            if (sortBy === 'price_asc') return priceA - priceB;
            if (sortBy === 'price_desc') return priceB - priceA;
            return 0;
        };

        rows.sort(compareItems);
        mobileCards.sort(compareItems);

        let visibleCount = 0;
        rows.forEach((row, idx) => {
            tbody.appendChild(row);
            const name = row.getAttribute('data-name') || '';
            const category = row.getAttribute('data-category') || '';
            const status = row.getAttribute('data-status') || '';
            const stock = Number(row.getAttribute('data-stock') || 0);
            const matchSearch = !keyword || name.includes(keyword) || category.includes(keyword);
            const matchCat = !catFilter || category === catFilter;
            const matchStatus = !statusFilter || status === statusFilter;
            const matchStock = !stockFilter
                || (stockFilter === 'low' && stock <= 6)
                || (stockFilter === 'empty' && stock <= 0);
            const isMatch = matchSearch && matchCat && matchStatus && matchStock;

            row.style.display = isMatch ? '' : 'none';
            if (mobileCards[idx]) {
                mobileList.appendChild(mobileCards[idx]);
                mobileCards[idx].style.display = isMatch ? '' : 'none';
            }
            if (isMatch) visibleCount++;
        });

        const countInfo = document.getElementById('productCountInfo');
        if (countInfo) {
            countInfo.innerHTML = `Menampilkan <strong>${visibleCount}</strong> produk`;
        }
    }

    function resetAdminFilters() {
        const searchEl = document.getElementById('adminProductSearch');
        const catEl = document.getElementById('adminCategoryFilter');
        const statusEl = document.getElementById('adminStatusFilter');
        const stockEl = document.getElementById('adminStockFilter');
        const sortEl = document.getElementById('adminSortSelect');
        const mobVal = document.getElementById('admMobileFilterValue');
        const mobLbl = document.getElementById('admMobileDdLabel');

        if (searchEl) searchEl.value = '';
        if (catEl) catEl.value = '';
        if (statusEl) statusEl.value = '';
        if (stockEl) stockEl.value = '';
        if (sortEl) sortEl.value = 'default';
        if (mobVal) mobVal.value = '';
        if (mobLbl) mobLbl.innerText = 'Semua Filter & Urutan';

        document.querySelectorAll('#admMobileDdMenu .adm-mobile-dd-item').forEach((item, i) => {
            item.classList.toggle('is-selected', i === 0);
        });

        closeMobileFilterDropdown();
        applyAdminFilters();
    }

    document.addEventListener('click', function (e) {
        const ddWrap = document.getElementById('admMobileDropdownWrap');
        if (ddWrap && !ddWrap.contains(e.target)) {
            closeMobileFilterDropdown();
        }
    });

    window.addEventListener('resize', function () {
        applyAdmKpiViewportState();
        applyAdminFilters();
    });

    document.addEventListener('DOMContentLoaded', function () {
        const toasts = document.querySelectorAll('#admToastContainer .adm-toast');
        toasts.forEach(t => {
            setTimeout(() => dismissAdmToast(t), 4500);
        });
        applyAdmKpiViewportState();
        applyAdminFilters();
    });
</script>
@endsection