@extends('layouts.app')
@section('title', 'Madusis - Kelola Kategori')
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

    .adm-kpi-toggle-btn {
        display: none;
    }

    .adm-kpi-collapsed-bar {
        display: none;
    }

    .adm-mobile-add-cat-btn {
        display: none;
    }

    .adm-btn-primary {
        background: linear-gradient(135deg, #1c2a3a 0%, #0284c7 100%);
        color: #ffffff;
        text-decoration: none;
        border: none;
        padding: 10px 18px;
        border-radius: 9px;
        font-size: 11.5px;
        font-weight: 700;
        cursor: pointer;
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

    .adm-btn-secondary {
        background: #ffffff;
        color: #1e293b;
        text-decoration: none;
        border: 1px solid #cbd5e1;
        padding: 9px 15px;
        border-radius: 9px;
        font-size: 11.5px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        white-space: nowrap;
        transition: background 0.18s ease, border-color 0.18s ease;
    }

    .adm-btn-secondary:hover {
        background: #f1f5f9;
        border-color: #94a3b8;
    }

    /* KPI Strip Bergaya Gradien (Sama dengan Dashboard) */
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
        min-height: 84px;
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
        margin: 5px 0 2px 0;
        position: relative;
        z-index: 2;
        letter-spacing: -0.3px;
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
        font-size: 62px;
        color: rgba(255, 255, 255, 0.14);
        pointer-events: none;
        z-index: 1;
    }

    /* Workspace 2 Kolom (Desktop) */
    .adm-cat-workspace {
        flex: 1;
        min-height: 0;
        min-width: 0;
        display: grid;
        grid-template-columns: minmax(300px, 380px) minmax(0, 1fr);
        gap: 14px;
        overflow: hidden;
    }

    .adm-form-card {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid var(--border-color, #e2e8f0);
        padding: 16px 18px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        display: flex;
        flex-direction: column;
        gap: 14px;
        overflow-y: auto;
        min-height: 0;
        box-sizing: border-box;
    }

    .adm-card-title {
        font-size: 14px;
        font-weight: 800;
        color: #1e293b;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .adm-card-title i {
        color: #0284c7;
    }

    .adm-card-sub {
        font-size: 11.5px;
        color: #64748b;
        margin: 3px 0 0 0;
        line-height: 1.45;
    }

    .adm-field-group {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .adm-field-label {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 11.5px;
        font-weight: 700;
        color: #334155;
    }

    .adm-optional-pill {
        font-size: 10px;
        font-weight: 600;
        color: #64748b;
        background: #f1f5f9;
        padding: 2px 8px;
        border-radius: 999px;
    }

    .adm-input {
        width: 100%;
        padding: 9px 12px;
        border-radius: 9px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        font-size: 12px;
        color: #1e293b;
        outline: none;
        box-sizing: border-box;
        transition: all 0.18s ease;
    }

    .adm-input:focus {
        border-color: #1c2a3a;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(28, 42, 58, 0.08);
    }

    .adm-field-hint {
        font-size: 10.5px;
        color: #64748b;
        line-height: 1.4;
    }

    .adm-field-hint code {
        background: #f1f5f9;
        color: #0369a1;
        padding: 1px 6px;
        border-radius: 6px;
        font-size: 10.5px;
    }

    .adm-field-error {
        font-size: 11px;
        font-weight: 600;
        color: #dc2626;
    }

    .adm-cat-right {
        flex: 1;
        min-height: 0;
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 12px;
        overflow: hidden;
    }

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
        flex: 1 1 240px;
        min-width: 0;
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
        background: rgba(2, 132, 199, 0.55);
        border-radius: 999px;
    }

    .adm-table-scroll::-webkit-scrollbar-thumb:hover {
        background: #0284c7;
    }

    .adm-table {
        width: 100%;
        min-width: 620px;
        border-collapse: collapse;
        font-size: 12px;
    }

    .adm-table thead th {
        position: sticky;
        top: 0;
        z-index: 5;
        background: #f1f5f9;
        text-align: left;
        color: #475569;
        padding: 10px 12px;
        font-weight: 700;
        white-space: nowrap;
        border-bottom: 1px solid #e2e8f0;
    }

    .adm-table td {
        padding: 10px 12px;
        vertical-align: middle;
    }

    .adm-table tbody tr.category-row {
        border-bottom: 1px solid #f1f5f9;
        transition: background 0.15s ease;
    }

    .adm-table tbody tr.category-row:hover {
        background: #f8fafc;
    }

    .slug-pill {
        font-size: 11px;
        font-weight: 600;
        padding: 3px 9px;
        border-radius: 999px;
        background: #f1f5f9;
        color: #334155;
        display: inline-block;
        white-space: nowrap;
    }

    .count-pill {
        font-size: 10.5px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 999px;
        background: #e0f2fe;
        color: #0369a1;
        display: inline-block;
        white-space: nowrap;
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
        border: none;
        padding: 6px 11px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 11px;
        cursor: pointer;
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
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: background 0.18s ease, color 0.18s ease, border-color 0.18s ease;
        white-space: nowrap;
    }

    .btn-action-delete:hover {
        background: #dc2626;
        color: #ffffff;
        border-color: #dc2626;
    }

    /* Mobile Card List (<= 640px) */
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
        gap: 8px;
        flex-shrink: 0;
    }

    .adm-mobile-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        min-width: 0;
    }

    .adm-mobile-detail-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        padding: 8px 10px;
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .adm-mobile-detail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        font-size: 10.5px;
    }

    .adm-mobile-detail-label {
        color: #64748b;
        font-weight: 600;
        flex-shrink: 0;
    }

    .adm-mobile-detail-val {
        color: #0f172a;
        font-weight: 700;
        text-align: right;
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

    /* Modal (Edit & Mobile Create) */
    .adm-modal-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.45);
        backdrop-filter: blur(4px);
        z-index: 999;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }

    .adm-modal-backdrop.is-open {
        display: flex;
    }

    .adm-modal-box {
        width: 100%;
        max-width: 420px;
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 20px 44px rgba(15, 23, 42, 0.22);
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    .adm-modal-header {
        background: linear-gradient(135deg, #1c2a3a 0%, #0284c7 100%);
        color: #ffffff;
        padding: 14px 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }

    .adm-modal-header .adm-card-title,
    .adm-modal-header .adm-card-title i {
        color: #ffffff;
    }

    .adm-modal-body {
        padding: 18px 20px 20px;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .adm-modal-close {
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.24);
        width: 30px;
        height: 30px;
        border-radius: 8px;
        color: #ffffff;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background 0.16s ease, transform 0.16s ease;
    }

    .adm-modal-close:hover {
        background: rgba(255, 255, 255, 0.28);
        color: #ffffff;
        transform: scale(1.04);
    }

    .adm-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        margin-top: 4px;
    }

    /* Mode Tablet / Mobile (<= 960px) */
    @media (max-width: 960px) {
        .adm-dash-wrap {
            height: auto;
            min-height: 100%;
            overflow-y: auto;
        }

        .adm-cat-workspace {
            grid-template-columns: 1fr;
            overflow: visible;
        }

        .adm-form-card,
        .adm-cat-right,
        .adm-table-card {
            overflow: visible;
        }
    }

    @media (max-width: 768px) {
        .adm-dash-wrap {
            padding: 10px 10px 16px;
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

    /* Khusus Mobile (<= 640px):
       - Sembunyikan form kiri & tombol tambah produk
       - Tampilkan tombol "Tambah Kategori" untuk buka modal tambah kategori
       - Daftar data kategori jelas & scrollable di dalam kartu */
    @media (max-width: 640px) {
        .adm-desktop-form-card {
            display: none;
        }

        .adm-desktop-add-product-btn {
            display: none;
        }

        .adm-mobile-add-cat-btn {
            display: inline-flex;
        }

        .adm-dash-header > div:first-child,
        .adm-header-actions {
            width: 100%;
        }

        .adm-kpi-toggle-btn,
        .adm-header-actions .adm-btn-secondary,
        .adm-mobile-add-cat-btn {
            flex: 1 1 130px;
        }

        .adm-table-scroll {
            display: none;
        }

        .adm-table-card {
            max-height: 58dvh;
            overflow: hidden;
        }

        .adm-mobile-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
            flex: 1;
            min-height: 0;
            max-height: 52dvh;
            overflow-y: auto;
            overflow-x: hidden;
            padding-right: 4px;
            width: 100%;
            max-width: 100%;
            min-width: 0;
            scrollbar-width: thin;
            scrollbar-color: rgba(2, 132, 199, 0.55) transparent;
            -webkit-overflow-scrolling: touch;
        }

        .adm-mobile-list::-webkit-scrollbar {
            width: 5px;
        }

        .adm-mobile-list::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 999px;
        }

        .adm-mobile-list::-webkit-scrollbar-thumb {
            background: rgba(2, 132, 199, 0.55);
            border-radius: 999px;
        }
    }
</style>
@endsection

@section('content')
@php
    $catCollection = collect($categories ?? []);
    $totalCategoriesCount = $catCollection->count();
    $totalLinkedProducts = $catCollection->sum(fn($c) => (int) ($c->products_count ?? $c->products->count()));
    $emptyCategoriesCount = $catCollection->filter(fn($c) => (int) ($c->products_count ?? $c->products->count()) === 0)->count();
    $activeSlugCount = $catCollection->filter(fn($c) => !empty($c->slug))->count();
@endphp

@if(auth()->check() && auth()->user()->role === 'admin')
<div class="adm-dash-wrap" data-update-url-template="{{ route('admin.categories.update', ['id' => '__ID__']) }}">
    <!-- Header Admin -->
    <div class="adm-dash-header">
        <div>
            <h2 style="font-size: 20px; font-weight: 800; color: #1e293b; margin: 0;">Kelola Kategori Produk</h2>
            <p style="font-size: 11.5px; color: #64748b; margin: 3px 0 0 0;">
                Tambah, ubah, dan hapus kategori untuk mengelompokkan stok serta katalog barang warung
            </p>
        </div>
        <div class="adm-header-actions">
            <button type="button" class="adm-kpi-toggle-btn" id="toggleCatKpiBtn" onclick="toggleCatKpiPanel()" aria-expanded="false" aria-controls="catKpiWrapper">
                <i class="fa-solid fa-chart-pie" id="toggleCatKpiIcon"></i>
                <span id="toggleCatKpiLabel">Tampilkan KPI</span>
            </button>

            <a href="{{ route('admin.dashboard') }}" class="adm-btn-secondary">
                <i class="fa-solid fa-arrow-left"></i> Dashboard
            </a>

            <!-- Tombol khusus mobile: memunculkan modal tambah kategori -->
            <button type="button" class="adm-btn-primary adm-mobile-add-cat-btn" onclick="openMobileCreateCategoryModal()">
                <i class="fa-solid fa-folder-plus"></i> Tambah Kategori
            </button>

            <!-- Tombol desktop asli (disembunyikan di mobile) -->
            <a href="{{ route('admin.products.create') }}" class="adm-btn-primary adm-desktop-add-product-btn">
                <i class="fa-solid fa-plus"></i> Tambah Produk
            </a>
        </div>
    </div>

    <!-- Bar Ringkasan Cepat Saat KPI Disembunyikan di Mobile -->
    <div class="adm-kpi-collapsed-bar" id="catKpiCollapsedBar">
        <div class="adm-quick-stats">
            <span class="adm-quick-chip">
                <i class="fa-solid fa-tags" style="color: #4653e5;"></i>
                Kategori: <strong>{{ $totalCategoriesCount }}</strong>
            </span>
            <span class="adm-quick-chip">
                <i class="fa-solid fa-boxes-stacked" style="color: #047857;"></i>
                Produk: <strong>{{ $totalLinkedProducts }}</strong>
            </span>
            <span class="adm-quick-chip">
                <i class="fa-solid fa-folder-open" style="color: #d97706;"></i>
                Kosong: <strong>{{ $emptyCategoriesCount }}</strong>
            </span>
        </div>
        <span style="font-size: 10px; color: #64748b;">
            KPI disembunyikan &bull; Klik <strong>Tampilkan KPI</strong>
        </span>
    </div>

    <!-- Panel KPI -->
    <div class="adm-kpi-wrapper" id="catKpiWrapper">
        <div class="adm-kpi-inner">
            <div class="kpi-showcase-grid">
                <div class="kpi-gradient-card kpi-grad-indigo">
                    <div class="kpi-card-top">
                        <span class="kpi-mini-icon"><i class="fa-solid fa-tags"></i></span>
                        <span class="kpi-card-label">Total Kategori</span>
                    </div>
                    <div class="kpi-card-value">{{ $totalCategoriesCount }} Kategori</div>
                    <div class="kpi-card-sub">Terdaftar di sistem</div>
                    <i class="fa-solid fa-tags kpi-watermark-icon"></i>
                </div>

                <div class="kpi-gradient-card kpi-grad-emerald">
                    <div class="kpi-card-top">
                        <span class="kpi-mini-icon"><i class="fa-solid fa-boxes-stacked"></i></span>
                        <span class="kpi-card-label">Produk Terkelompok</span>
                    </div>
                    <div class="kpi-card-value">{{ $totalLinkedProducts }} Produk</div>
                    <div class="kpi-card-sub">Terkait kategori aktif</div>
                    <i class="fa-solid fa-boxes-stacked kpi-watermark-icon"></i>
                </div>

                <div class="kpi-gradient-card kpi-grad-cyan">
                    <div class="kpi-card-top">
                        <span class="kpi-mini-icon"><i class="fa-solid fa-link"></i></span>
                        <span class="kpi-card-label">Slug Tersedia</span>
                    </div>
                    <div class="kpi-card-value">{{ $activeSlugCount }} Slug</div>
                    <div class="kpi-card-sub">Siap dipakai filter katalog</div>
                    <i class="fa-solid fa-link kpi-watermark-icon"></i>
                </div>

                <div class="kpi-gradient-card kpi-grad-amber">
                    <div class="kpi-card-top">
                        <span class="kpi-mini-icon"><i class="fa-solid fa-folder-open"></i></span>
                        <span class="kpi-card-label">Kategori Kosong</span>
                    </div>
                    <div class="kpi-card-value">{{ $emptyCategoriesCount }} Kategori</div>
                    <div class="kpi-card-sub">Belum memiliki produk</div>
                    <i class="fa-solid fa-folder-open kpi-watermark-icon"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Workspace 2 Kolom -->
    <div class="adm-cat-workspace">
        <!-- Kolom Kiri: Form Tambah Kategori Baru (Desktop) -->
        <div class="adm-form-card adm-desktop-form-card">
            <div>
                <h3 class="adm-card-title">
                    <i class="fa-solid fa-folder-plus"></i>
                    <span>Tambah Kategori Baru</span>
                </h3>
                <p class="adm-card-sub">
                    Masukkan nama kategori baru. Jika slug dikosongkan, sistem akan membuatnya otomatis.
                </p>
            </div>

            <form method="POST" action="{{ route('admin.categories.store') }}" style="display: flex; flex-direction: column; gap: 12px;">
                @csrf

                <div class="adm-field-group">
                    <label for="categoryName" class="adm-field-label">
                        <span>Nama Kategori</span>
                    </label>
                    <input type="text"
                           id="categoryName"
                           name="name"
                           class="adm-input"
                           value="{{ old('name') }}"
                           placeholder="Contoh: Galon & Air Mineral"
                           maxlength="100"
                           required>
                    @error('name')
                        <span class="adm-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="adm-field-group">
                    <label for="categorySlug" class="adm-field-label">
                        <span>Slug Kategori</span>
                        <span class="adm-optional-pill">Opsional</span>
                    </label>
                    <input type="text"
                           id="categorySlug"
                           name="slug"
                           class="adm-input"
                           value="{{ old('slug') }}"
                           placeholder="contoh: galon-air-mineral"
                           maxlength="120">
                    <span class="adm-field-hint">
                        Pratinjau slug: <code id="slugPreview">{{ old('slug') ?: '-' }}</code>
                    </span>
                    @error('slug')
                        <span class="adm-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="adm-btn-primary" style="width: 100%; margin-top: 4px;">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Kategori
                </button>
            </form>
        </div>

        <!-- Kolom Kanan: Pencarian & Daftar Kategori -->
        <div class="adm-cat-right">
            <div class="adm-filter-card">
                <div class="adm-filter-controls">
                    <div style="position: relative; min-width: 180px; flex: 1; max-width: 300px;">
                        <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 12px;"></i>
                        <input type="text"
                               id="adminCategorySearch"
                               oninput="filterAdminCategories()"
                               placeholder="Cari nama kategori atau slug..."
                               class="adm-input"
                               style="padding-left: 33px;">
                    </div>
                    <button type="button" onclick="resetCategorySearch()" class="adm-btn-reset">
                        <i class="fa-solid fa-rotate-left"></i> Reset
                    </button>
                </div>
                <span style="font-size: 11.5px; color: #64748b;" id="categoryCountInfo">
                    Menampilkan <strong>{{ $totalCategoriesCount }}</strong> kategori
                </span>
            </div>

            <div class="adm-table-card">
                <!-- Tabel (PC & Tablet) -->
                <div class="adm-table-scroll">
                    <table class="adm-table">
                        <thead>
                            <tr>
                                <th style="width: 52px;">No</th>
                                <th>Nama Kategori</th>
                                <th>Slug</th>
                                <th>Jumlah Produk</th>
                                <th style="text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="categoryTableBody">
                            @forelse($catCollection as $idx => $cat)
                                @php
                                    $prodTotal = (int) ($cat->products_count ?? $cat->products->count());
                                @endphp
                                <tr class="category-row"
                                    data-name="{{ strtolower($cat->name) }}"
                                    data-slug="{{ strtolower($cat->slug ?? '') }}">
                                    <td style="color: #64748b; font-weight: 600;">{{ $idx + 1 }}</td>
                                    <td style="font-weight: 700; color: #1e293b;">{{ $cat->name }}</td>
                                    <td><span class="slug-pill">{{ $cat->slug ?? '-' }}</span></td>
                                    <td><span class="count-pill">{{ $prodTotal }} Produk</span></td>
                                    <td style="text-align: center; white-space: nowrap;">
                                        <div class="adm-action-group">
                                            <button type="button"
                                                    class="btn-action-edit"
                                                    data-id="{{ $cat->id }}"
                                                    data-name="{{ $cat->name }}"
                                                    data-slug="{{ $cat->slug }}"
                                                    onclick="openEditCategoryModal(this)">
                                                <i class="fa-solid fa-pen-to-square"></i> Edit
                                            </button>

                                            <form action="{{ route('admin.categories.destroy', $cat->id) }}"
                                                  method="POST"
                                                  style="display: inline; margin: 0;"
                                                  onsubmit="return confirm('Yakin ingin menghapus kategori \'{{ addslashes($cat->name) }}\'?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action-delete" title="Hapus Kategori">
                                                    <i class="fa-solid fa-trash-can"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="text-align: center; padding: 32px; color: #94a3b8;">
                                        <i class="fa-solid fa-tags" style="font-size: 24px; display: block; margin-bottom: 8px;"></i>
                                        Belum ada kategori terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Kartu Ringkas Scrollable dengan Detail Jelas (HP <= 640px) -->
                <div class="adm-mobile-list" id="categoryMobileList">
                    @forelse($catCollection as $idx => $cat)
                        @php
                            $prodTotal = (int) ($cat->products_count ?? $cat->products->count());
                        @endphp
                        <div class="adm-mobile-card category-mobile-item"
                             data-name="{{ strtolower($cat->name) }}"
                             data-slug="{{ strtolower($cat->slug ?? '') }}">
                            <div class="adm-mobile-top">
                                <div style="font-size: 13px; font-weight: 800; color: #0f172a; overflow-wrap: anywhere;">
                                    <span style="color: #64748b; font-weight: 700; margin-right: 4px;">#{{ $idx + 1 }}</span>
                                    {{ $cat->name }}
                                </div>
                                <span class="count-pill">{{ $prodTotal }} Produk</span>
                            </div>

                            <div class="adm-mobile-detail-box">
                                <div class="adm-mobile-detail-row">
                                    <span class="adm-mobile-detail-label">ID Kategori</span>
                                    <span class="adm-mobile-detail-val">{{ $cat->id }}</span>
                                </div>
                                <div class="adm-mobile-detail-row">
                                    <span class="adm-mobile-detail-label">Slug URL</span>
                                    <span class="adm-mobile-detail-val">{{ $cat->slug ?: '-' }}</span>
                                </div>
                                <div class="adm-mobile-detail-row">
                                    <span class="adm-mobile-detail-label">Keterkaitan Produk</span>
                                    <span class="adm-mobile-detail-val" style="color: {{ $prodTotal > 0 ? '#047857' : '#d97706' }};">
                                        {{ $prodTotal > 0 ? 'Dipakai ' . $prodTotal . ' produk' : 'Belum ada produk' }}
                                    </span>
                                </div>
                            </div>

                            <div class="adm-mobile-actions">
                                <button type="button"
                                        class="btn-action-edit"
                                        data-id="{{ $cat->id }}"
                                        data-name="{{ $cat->name }}"
                                        data-slug="{{ $cat->slug }}"
                                        onclick="openEditCategoryModal(this)">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </button>
                                <form action="{{ route('admin.categories.destroy', $cat->id) }}"
                                      method="POST"
                                      style="flex: 1; display: flex; min-width: 0; margin: 0;"
                                      onsubmit="return confirm('Yakin ingin menghapus kategori \'{{ addslashes($cat->name) }}\'?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action-delete" style="width: 100%;" title="Hapus Kategori">
                                        <i class="fa-solid fa-trash-can"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div style="text-align: center; padding: 24px; color: #94a3b8; font-size: 12px;">
                            <i class="fa-solid fa-tags" style="font-size: 22px; display: block; margin-bottom: 6px;"></i>
                            Belum ada kategori terdaftar.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Kategori (Khusus Mobile) -->
<div class="adm-modal-backdrop" id="mobileCreateCategoryModal" role="dialog" aria-modal="true" aria-labelledby="mobileCreateCategoryTitle">
    <div class="adm-modal-box">
        <div class="adm-modal-header">
            <h3 class="adm-card-title" id="mobileCreateCategoryTitle">
                <i class="fa-solid fa-folder-plus"></i>
                <span>Tambah Kategori Baru</span>
            </h3>
            <button type="button" class="adm-modal-close" onclick="closeMobileCreateCategoryModal()" aria-label="Tutup modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="adm-modal-body">
            <form method="POST" action="{{ route('admin.categories.store') }}" style="display: flex; flex-direction: column; gap: 12px;">
                @csrf

                <div class="adm-field-group">
                    <label for="mobileCategoryName" class="adm-field-label">
                        <span>Nama Kategori</span>
                    </label>
                    <input type="text"
                           id="mobileCategoryName"
                           name="name"
                           class="adm-input"
                           value="{{ old('name') }}"
                           placeholder="Contoh: Galon & Air Mineral"
                           maxlength="100"
                           required>
                </div>

                <div class="adm-field-group">
                    <label for="mobileCategorySlug" class="adm-field-label">
                        <span>Slug Kategori</span>
                        <span class="adm-optional-pill">Opsional</span>
                    </label>
                    <input type="text"
                           id="mobileCategorySlug"
                           name="slug"
                           class="adm-input"
                           value="{{ old('slug') }}"
                           placeholder="contoh: galon-air-mineral"
                           maxlength="120">
                    <span class="adm-field-hint">
                        Pratinjau slug: <code id="mobileSlugPreview">-</code>
                    </span>
                </div>

                <div class="adm-modal-footer">
                    <button type="button" class="adm-btn-secondary" onclick="closeMobileCreateCategoryModal()">Batal</button>
                    <button type="submit" class="adm-btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Kategori -->
<div class="adm-modal-backdrop" id="editCategoryModal" role="dialog" aria-modal="true" aria-labelledby="editCategoryModalTitle">
    <div class="adm-modal-box">
        <div class="adm-modal-header">
            <h3 class="adm-card-title" id="editCategoryModalTitle">
                <i class="fa-solid fa-pen-to-square"></i>
                <span>Edit Kategori</span>
            </h3>
            <button type="button" class="adm-modal-close" onclick="closeEditCategoryModal()" aria-label="Tutup modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="adm-modal-body">
            <form method="POST" id="editCategoryForm" action="" style="display: flex; flex-direction: column; gap: 12px;">
                @csrf
                @method('PUT')

                <div class="adm-field-group">
                    <label for="editCategoryName" class="adm-field-label">
                        <span>Nama Kategori</span>
                    </label>
                    <input type="text"
                           id="editCategoryName"
                           name="name"
                           class="adm-input"
                           maxlength="100"
                           required>
                </div>

                <div class="adm-field-group">
                    <label for="editCategorySlug" class="adm-field-label">
                        <span>Slug Kategori</span>
                        <span class="adm-optional-pill">Opsional</span>
                    </label>
                    <input type="text"
                           id="editCategorySlug"
                           name="slug"
                           class="adm-input"
                           maxlength="120">
                    <span class="adm-field-hint">
                        Pratinjau slug: <code id="editSlugPreview">-</code>
                    </span>
                </div>

                <div class="adm-modal-footer">
                    <button type="button" class="adm-btn-secondary" onclick="closeEditCategoryModal()">Batal</button>
                    <button type="submit" class="adm-btn-primary">
                        <i class="fa-solid fa-check"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@else
<div class="adm-dash-wrap">
    <div class="adm-table-card" style="align-items: center; justify-content: center; text-align: center; padding: 36px 20px;">
        <i class="fa-solid fa-ban" style="font-size: 28px; color: #dc2626; margin-bottom: 8px;"></i>
        <h3 style="font-size: 15px; font-weight: 800; color: #1e293b; margin: 0 0 4px 0;">Akses Ditolak</h3>
        <p style="font-size: 12px; color: #64748b; margin: 0;">Halaman ini hanya dapat diakses oleh Admin.</p>
    </div>
</div>
@endif
@endsection

@section('scripts')
<script>
    let isMobileCatKpiOpen = false;
    const catWrapEl = document.querySelector('.adm-dash-wrap');
    const updateCategoryUrlTemplate = catWrapEl ? String(catWrapEl.dataset.updateUrlTemplate || '') : '';

    function isMobileCatViewport() {
        return window.innerWidth <= 768;
    }

    function applyCatKpiViewportState() {
        const wrapper = document.getElementById('catKpiWrapper');
        const btn = document.getElementById('toggleCatKpiBtn');
        const label = document.getElementById('toggleCatKpiLabel');
        const icon = document.getElementById('toggleCatKpiIcon');
        const collapsedBar = document.getElementById('catKpiCollapsedBar');

        if (!isMobileCatViewport()) {
            wrapper?.classList.remove('is-open');
            collapsedBar?.classList.add('is-hidden');
            btn?.classList.remove('is-active');
            btn?.setAttribute('aria-expanded', 'true');
            if (label) label.innerText = 'Hide KPI';
            if (icon) icon.className = 'fa-solid fa-eye-slash';
            return;
        }

        wrapper?.classList.toggle('is-open', isMobileCatKpiOpen);
        collapsedBar?.classList.toggle('is-hidden', isMobileCatKpiOpen);
        btn?.classList.toggle('is-active', isMobileCatKpiOpen);
        btn?.setAttribute('aria-expanded', isMobileCatKpiOpen ? 'true' : 'false');
        if (label) label.innerText = isMobileCatKpiOpen ? 'Hide KPI' : 'Tampilkan KPI';
        if (icon) icon.className = isMobileCatKpiOpen ? 'fa-solid fa-eye-slash' : 'fa-solid fa-chart-pie';
    }

    function toggleCatKpiPanel() {
        if (!isMobileCatViewport()) return;
        isMobileCatKpiOpen = !isMobileCatKpiOpen;
        applyCatKpiViewportState();
    }

    function toCategorySlug(text) {
        return String(text || '')
            .normalize('NFKD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .trim()
            .replace(/[\s_-]+/g, '-')
            .replace(/^-+|-+$/g, '');
    }

    function filterAdminCategories() {
        const keyword = (document.getElementById('adminCategorySearch')?.value || '').toLowerCase().trim();
        const rows = Array.from(document.querySelectorAll('#categoryTableBody tr.category-row'));
        const mobileCards = Array.from(document.querySelectorAll('#categoryMobileList .category-mobile-item'));

        let visibleCount = 0;
        rows.forEach((row, idx) => {
            const name = row.getAttribute('data-name') || '';
            const slug = row.getAttribute('data-slug') || '';
            const isMatch = !keyword || name.includes(keyword) || slug.includes(keyword);

            row.style.display = isMatch ? '' : 'none';
            if (mobileCards[idx]) {
                mobileCards[idx].style.display = isMatch ? '' : 'none';
            }
            if (isMatch) visibleCount++;
        });

        const countInfo = document.getElementById('categoryCountInfo');
        if (countInfo) {
            countInfo.innerHTML = `Menampilkan <strong>${visibleCount}</strong> kategori`;
        }
    }

    function resetCategorySearch() {
        const searchEl = document.getElementById('adminCategorySearch');
        if (searchEl) searchEl.value = '';
        filterAdminCategories();
    }

    function openMobileCreateCategoryModal() {
        const modal = document.getElementById('mobileCreateCategoryModal');
        const nameInput = document.getElementById('mobileCategoryName');
        const preview = document.getElementById('mobileSlugPreview');
        const slugInput = document.getElementById('mobileCategorySlug');

        if (!modal) return;
        if (preview && nameInput && slugInput) {
            preview.textContent = toCategorySlug(slugInput.value || nameInput.value) || '-';
        }
        modal.classList.add('is-open');
        setTimeout(() => nameInput?.focus(), 60);
    }

    function closeMobileCreateCategoryModal() {
        document.getElementById('mobileCreateCategoryModal')?.classList.remove('is-open');
    }

    function openEditCategoryModal(btn) {
        const modal = document.getElementById('editCategoryModal');
        const form = document.getElementById('editCategoryForm');
        const nameInput = document.getElementById('editCategoryName');
        const slugInput = document.getElementById('editCategorySlug');
        const preview = document.getElementById('editSlugPreview');

        if (!btn || !modal || !form || !nameInput || !slugInput) return;

        const id = btn.getAttribute('data-id') || '';
        const name = btn.getAttribute('data-name') || '';
        const slug = btn.getAttribute('data-slug') || '';

        form.action = updateCategoryUrlTemplate.replace('__ID__', encodeURIComponent(id));
        nameInput.value = name;
        slugInput.value = slug;
        if (preview) {
            preview.textContent = toCategorySlug(slug || name) || '-';
        }

        modal.classList.add('is-open');
        setTimeout(() => nameInput.focus(), 60);
    }

    function closeEditCategoryModal() {
        document.getElementById('editCategoryModal')?.classList.remove('is-open');
    }

    window.addEventListener('resize', applyCatKpiViewportState);

    document.addEventListener('DOMContentLoaded', function () {
        applyCatKpiViewportState();

        // Sync slug desktop form
        const nameInput = document.getElementById('categoryName');
        const slugInput = document.getElementById('categorySlug');
        const slugPreview = document.getElementById('slugPreview');

        if (nameInput && slugInput && slugPreview) {
            let userEditedSlug = slugInput.value.trim().length > 0;

            function updateSlugPreview() {
                const val = slugInput.value.trim()
                    ? toCategorySlug(slugInput.value)
                    : toCategorySlug(nameInput.value);
                slugPreview.textContent = val || '-';
            }

            nameInput.addEventListener('input', function () {
                if (!userEditedSlug) {
                    slugInput.value = toCategorySlug(this.value);
                }
                updateSlugPreview();
            });

            slugInput.addEventListener('input', function () {
                userEditedSlug = this.value.trim().length > 0;
                updateSlugPreview();
            });

            updateSlugPreview();
        }

        // Sync slug modal mobile form
        const mobName = document.getElementById('mobileCategoryName');
        const mobSlug = document.getElementById('mobileCategorySlug');
        const mobPreview = document.getElementById('mobileSlugPreview');
        const mobModal = document.getElementById('mobileCreateCategoryModal');

        if (mobName && mobSlug && mobPreview) {
            let mobUserEdited = mobSlug.value.trim().length > 0;

            const syncMobPreview = () => {
                const val = mobSlug.value.trim()
                    ? toCategorySlug(mobSlug.value)
                    : toCategorySlug(mobName.value);
                mobPreview.textContent = val || '-';
            };

            mobName.addEventListener('input', function () {
                if (!mobUserEdited) {
                    mobSlug.value = toCategorySlug(this.value);
                }
                syncMobPreview();
            });

            mobSlug.addEventListener('input', function () {
                mobUserEdited = this.value.trim().length > 0;
                syncMobPreview();
            });

            syncMobPreview();
        }

        mobModal?.addEventListener('click', function (e) {
            if (e.target === mobModal) closeMobileCreateCategoryModal();
        });

        // Sync slug edit modal
        const editName = document.getElementById('editCategoryName');
        const editSlug = document.getElementById('editCategorySlug');
        const editPreview = document.getElementById('editSlugPreview');
        const editModal = document.getElementById('editCategoryModal');

        if (editName && editSlug && editPreview) {
            const syncEditPreview = () => {
                const val = editSlug.value.trim()
                    ? toCategorySlug(editSlug.value)
                    : toCategorySlug(editName.value);
                editPreview.textContent = val || '-';
            };
            editName.addEventListener('input', syncEditPreview);
            editSlug.addEventListener('input', syncEditPreview);
        }

        editModal?.addEventListener('click', function (e) {
            if (e.target === editModal) closeEditCategoryModal();
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeEditCategoryModal();
                closeMobileCreateCategoryModal();
            }
        });
    });
</script>
@endsection