@extends('layouts.app')
@section('title', 'Madusis')
@section('styles')
<style>
    .text-stock-habis {
        font-size: 11px;
        color: #dc2626;
        font-weight: 700;
    }
    .text-stock-normal {
        font-size: 11px;
        color: #64748b;
        font-weight: normal;
    }
    /* Toast Notifikasi di kanan atas */
    .toast-notification {
        position: fixed;
        top: 20px;
        right: 20px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        padding: 14px 20px;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        display: flex;
        align-items: center;
        gap: 12px;
        z-index: 99999;
        animation: slideInRight 0.3s ease forwards;
        max-width: 350px;
    }
    .toast-notification.hiding {
        animation: slideOutRight 0.3s ease forwards;
    }
    @keyframes slideInRight {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOutRight {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }

    /* Layout Utama POS */
    .pos-layout {
        display: flex;
        flex: 1;
        width: 100%;
        min-width: 0;
        min-height: 0;
        overflow: hidden;
    }

    /* Panel katalog kiri: fixed header kategori+search, area grid di bawahnya yang di-scroll */
    .pos-main-content {
        flex: 1;
        min-width: 0;
        min-height: 0;
        overflow: hidden;
        padding: 18px 20px 0 20px;
        display: flex;
        flex-direction: column;
        gap: 14px;
        box-sizing: border-box;
    }
    .category-search-bar {
        position: sticky;
        top: 0;
        z-index: 15;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        background: #ffffff;
        padding: 10px 15px;
        border-radius: 12px;
        border: 1px solid var(--border-color);
    }
    .category-search-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }
    .categories-scroll {
        display: flex;
        gap: 8px;
        overflow-x: auto;
        white-space: nowrap;
        scrollbar-width: none;
        -ms-overflow-style: none;
        min-width: 0;
        flex: 1;
    }
    .categories-scroll::-webkit-scrollbar {
        display: none;
        width: 0;
        height: 0;
    }
    .pos-products-scroll {
        flex: 1;
        min-height: 0;
        overflow-y: auto;
        overflow-x: hidden;
        padding-bottom: 20px;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }
    .pos-products-scroll::-webkit-scrollbar {
        display: none;
        width: 0;
        height: 0;
    }
    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
        gap: 15px;
    }

    /* Status kartu produk */
    .product-card-available {
        background: #ffffff;
        cursor: pointer;
        transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease, background 0.22s ease;
    }
    .product-card-available:hover {
        background: linear-gradient(155deg, #ffffff 0%, #f1f5f9 58%, rgba(28, 42, 58, 0.08) 100%);
        border-color: #1c2a3a !important;
        transform: translateY(-3px);
        box-shadow: 0 10px 22px rgba(28, 42, 58, 0.12);
    }
    .product-card-available:hover .product-card-body {
        background: linear-gradient(180deg, rgba(28, 42, 58, 0.01) 0%, rgba(28, 42, 58, 0.07) 100%);
    }
    .product-card-disabled {
        background: #f1f5f9;
        opacity: 0.45;
        filter: grayscale(100%);
        cursor: not-allowed;
    }

    /* Panel Order Summary Kanan (Desktop tetap tampil seperti biasa) */
    .order-summary-panel {
        width: 390px;
        min-width: 390px;
        max-width: 100%;
        background: #ffffff;
        border-left: 1px solid var(--border-color);
        display: flex;
        flex-direction: column;
        padding: 18px 20px;
        box-sizing: border-box;
        height: 100%;
        overflow: hidden;
        transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .summary-items-list {
        flex: 1;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 8px;
        padding-right: 3px;
        min-height: 0;
    }
    .quick-cash-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 6px;
    }

    /* Tombol Ringkasan & Tombol X disembunyikan di desktop */
    .pos-backdrop {
        display: none;
    }
    .summary-toggle-btn {
        display: none;
    }
    .summary-close-btn {
        display: none;
    }

    /* Mode Mobile / Tablet (<= 960px): Ringkasan & Tombol X tampil, Panel jadi Slide-Over Drawer */
    @media (max-width: 960px) {
        .pos-layout {
            overflow: visible;
        }
        .pos-main-content {
            padding: 14px 12px;
            overflow: visible;
        }
        .pos-products-scroll {
            overflow: visible;
            padding-bottom: 12px;
        }

        .summary-toggle-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 12px;
            border-radius: 10px;
            border: none;
            background: #1c2a3a;
            color: #ffffff;
            font-size: 11.5px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
            box-shadow: 0 4px 10px rgba(28, 42, 58, 0.14);
            transition: background 0.15s ease, transform 0.15s ease;
        }
        .summary-toggle-btn:hover {
            background: #0f172a;
        }
        .summary-badge-count {
            background: #0284c7;
            color: #ffffff;
            font-size: 10px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 999px;
            line-height: 1.2;
        }
        .summary-mini-total {
            font-size: 11px;
            font-weight: 600;
            color: #bae6fd;
        }

        .pos-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(2px);
            z-index: 105;
        }
        .pos-backdrop.is-open {
            display: block;
        }

        .order-summary-panel {
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            width: min(390px, 92vw);
            min-width: 0;
            height: 100dvh;
            z-index: 120;
            border-left: 1px solid var(--border-color);
            box-shadow: -12px 0 32px rgba(15, 23, 42, 0.2);
            transform: translateX(100%);
            overflow-y: auto;
            padding-bottom: 84px;
            pointer-events: none;
        }
        .order-summary-panel.is-open {
            transform: translateX(0);
            pointer-events: auto;
        }

        .summary-close-btn {
            position: relative;
            z-index: 10;
            display: inline-flex;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #1c2a3a;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 13px;
            flex-shrink: 0;
            pointer-events: auto;
            touch-action: manipulation;
        }
        .summary-close-btn:active {
            background: #e2e8f0;
        }
    }

    /* Penyesuaian HP (<= 600px) */
    @media (max-width: 600px) {
        .category-search-bar {
            flex-direction: column;
            align-items: stretch;
            gap: 10px;
            padding: 10px 12px;
        }
        .category-search-actions {
            width: 100%;
            justify-content: space-between;
        }
        .category-search-bar .search-box {
            flex: 1;
            min-width: 0;
        }
        .category-search-bar #productSearchInput {
            width: 100% !important;
        }
        .product-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }
        .quick-cash-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 360px) {
        .product-grid {
            grid-template-columns: 1fr;
        }
        .summary-mini-total {
            display: none;
        }
    }

    /* Custom Scrollbar untuk Order Summary & Suggestions */
    #cart-items-container::-webkit-scrollbar,
    #customer_suggestions::-webkit-scrollbar {
        width: 5px;
    }
    #cart-items-container::-webkit-scrollbar-track,
    #customer_suggestions::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 10px;
    }
    #cart-items-container::-webkit-scrollbar-thumb,
    #customer_suggestions::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }
    #cart-items-container::-webkit-scrollbar-thumb:hover,
    #customer_suggestions::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    /* Card item di dalam keranjang */
    .summary-item-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
        padding: 9px 10px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        width: 100%;
        box-sizing: border-box;
        transition: border-color 0.15s ease;
    }
    .summary-item-row:hover {
        border-color: rgba(28, 42, 58, 0.25);
    }

    /* Tombol Nominal Cepat (#1c2a3a) */
    .quick-cash-btn {
        flex: 1;
        padding: 6px 4px;
        font-size: 11px;
        font-weight: 600;
        color: #1c2a3a;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.15s ease;
        white-space: nowrap;
    }
    .quick-cash-btn:hover {
        background: #1c2a3a;
        color: #ffffff;
        border-color: #1c2a3a;
    }

    /* Wrapper input dengan prefix Rp */
    .rp-input-wrap {
        display: flex;
        align-items: center;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 0 12px;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .rp-input-wrap:focus-within {
        border-color: #1c2a3a;
        box-shadow: 0 0 0 3px rgba(28, 42, 58, 0.1);
    }
    .rp-input-wrap span {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        margin-right: 6px;
        user-select: none;
    }
    .rp-input-wrap input {
        width: 100%;
        border: none;
        outline: none;
        background: transparent;
        padding: 8px 0;
        font-size: 12px;
        font-weight: 600;
        color: #1e293b;
    }

    /* Modal Invoice / Struk Digital */
    .receipt-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(4px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 99999;
        padding: 16px;
    }
    .receipt-modal-card {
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
    .receipt-body-scroll {
        padding: 18px 20px;
        overflow-y: auto;
        color: #1e293b;
    }
    .receipt-divider {
        border-top: 1px dashed #cbd5e1;
        margin: 12px 0;
    }

    /* Mode Cetak (Print) */
    @media print {
        body * {
            visibility: hidden !important;
        }
        #receiptPrintArea, #receiptPrintArea * {
            visibility: visible !important;
        }
        #receiptPrintArea {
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

    /* Hilangkan spinner panah input number */
    .summary-item-row input[type="number"]::-webkit-outer-spin-button,
    .summary-item-row input[type="number"]::-webkit-inner-spin-button,
    .rp-input-wrap input[type="number"]::-webkit-outer-spin-button,
    .rp-input-wrap input[type="number"]::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    .summary-item-row input[type="number"],
    .rp-input-wrap input[type="number"] {
        -moz-appearance: textfield;
        appearance: textfield;
    }
</style>
@endsection

@section('content')
<!-- POS Layout Utama (Membungkus Kiri & Kanan) -->
<div class="pos-layout" id="posLayout">
    <!-- KOLOM KIRI: Kategori & Search Fixed, Daftar Produk Scroll Tanpa Scrollbar -->
    <div class="pos-main-content">
        <!-- Baris Kategori & Pencarian (Tetap / Fixed di Atas) -->
        <div class="category-search-bar">
            <!-- Tombol Kategori -->
            <div class="categories-scroll" id="category-pills-container">
                <button type="button" class="category-pill active" data-category="all" onclick="filterProducts('all', this)">Semua Kategori</button>
                @foreach($categories as $cat)
                    <button type="button" class="category-pill" data-category="{{ $cat->id }}" onclick="filterProducts('{{ $cat->id }}', this)">{{ $cat->name }}</button>
                @endforeach
            </div>

            <!-- Input Search Produk + Tombol Buka Order Summary (Mobile Only) -->
            <div class="category-search-actions">
                <div class="search-box" style="width: auto; flex-shrink: 0; position: relative;">
                    <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 12px;"></i>
                    <input type="text" id="productSearchInput" oninput="filterProducts()" placeholder="Cari menu..." style="padding: 7px 12px 7px 32px; border-radius: 20px; border: 1px solid var(--border-color); background: #f8fafc; font-size: 12px; outline: none; width: 160px;">
                </div>
                <button type="button" class="summary-toggle-btn" id="openSummaryBtn" onclick="openOrderSummary()" title="Buka Ringkasan Pesanan">
                    <i class="fa-solid fa-basket-shopping"></i>
                    <span>Ringkasan</span>
                    <span class="summary-badge-count" id="summaryBadgeCount">0</span>
                    <span class="summary-mini-total" id="summaryMiniTotal">Rp 0</span>
                </button>
            </div>
        </div>

        <!-- Area Scroll Daftar Produk (Scrollbar disembunyikan) -->
        <div class="pos-products-scroll">
            <div class="product-grid">
                @foreach($products as $prod)
                @php
                    $isHabis = $prod->stock <= 0;
                    $isNonAktif = !$prod->is_available;
                    $tidakTersedia = $isHabis || $isNonAktif;
                @endphp
                <div class="product-card {{ $tidakTersedia ? 'product-card-disabled' : 'product-card-available' }}"
                    data-id="{{ $prod->id }}"
                    data-name="{{ $prod->name }}"
                    data-price="{{ $prod->selling_price }}"
                    data-stock="{{ $prod->stock }}"
                    data-category-id="{{ $prod->category_id }}"
                    @if(!$tidakTersedia) onclick="handleCardClick(this)" @endif
                    style="border: 1px solid var(--border-color); border-radius: 12px; overflow: hidden; display: flex; flex-direction: column;">
                    <!-- Kotak Gambar Produk -->
                    <div style="width: 100%; height: 120px; background: #f1f5f9; position: relative; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                        @if($prod->image)
                            <img src="{{ asset($prod->image) }}" alt="{{ $prod->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <i class="fa-solid fa-image" style="font-size: 28px; color: #cbd5e1;"></i>
                        @endif
                        @if($isHabis)
                            <span style="position: absolute; top: 10px; right: 10px; background: #fee2e2; color: #dc2626; font-size: 10px; font-weight: 700; padding: 3px 8px; border-radius: 6px;">Stok Habis</span>
                        @elseif($isNonAktif)
                            <span style="position: absolute; top: 10px; right: 10px; background: #f1f5f9; color: #64748b; font-size: 10px; font-weight: 700; padding: 3px 8px; border-radius: 6px; border: 1px solid #cbd5e1;">Non-Aktif</span>
                        @else
                            <span style="position: absolute; top: 10px; right: 10px; background: #dcfce7; color: #16a34a; font-size: 10px; font-weight: 700; padding: 3px 8px; border-radius: 6px;">Tersedia</span>
                        @endif
                    </div>
                    <div class="product-card-body" style="padding: 12px; display: flex; flex-direction: column; gap: 4px; position: relative;">
                        <span style="font-size: 13px; font-weight: 600; color: #1e293b;">{{ $prod->name }}</span>
                        <span style="font-size: 12px; font-weight: 700; color: #02c77f;">Rp {{ number_format($prod->selling_price, 0, ',', '.') }}</span>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 4px;">
                            <span class="{{ $isHabis ? 'text-stock-habis' : 'text-stock-normal' }}">
                                Stok: {{ $prod->stock }}
                            </span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Backdrop saat Order Summary terbuka di mobile -->
    <div class="pos-backdrop" id="posSummaryBackdrop" onclick="closeOrderSummary()"></div>

    <!-- 3. ORDER SUMMARY DI KANAN -->
    <div class="order-summary-panel" id="orderSummaryPanel">
        <form action="{{ route('cashier.order.store') }}" method="POST" id="checkout-form" onsubmit="prepareCheckout(event)" style="display: flex; flex-direction: column; height: 100%; justify-content: space-between; gap: 10px;">
            @csrf
            <input type="hidden" name="total_amount" id="totalAmountInput" value="0">
            <!-- BAGIAN ATAS: Pelanggan + Daftar Item -->
            <div style="display: flex; flex-direction: column; flex: 1; min-height: 0; gap: 10px;">
                <!-- Header & Pilih Pelanggan -->
                <div style="position: relative; flex-shrink: 0;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; gap: 8px;">
                        <label for="customer_search" style="font-size: 12px; font-weight: 700; color: #1c2a3a; margin: 0;">Pelanggan</label>
                        <div style="display: flex; align-items: center; gap: 6px;">
                            <span style="font-size: 10px; font-weight: 600; background: #f1f5f9; color: #475569; padding: 2px 8px; border-radius: 6px;">
                                Kasir: {{ auth()->user()->name ?? 'Kasir' }}
                            </span>
                            <button type="button" class="summary-close-btn" id="closeSummaryBtn" onclick="closeOrderSummary()" title="Tutup Ringkasan" aria-label="Tutup Ringkasan">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>
                    </div>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div style="position: relative; flex: 1; display: flex; align-items: center; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 10px; padding: 0 10px;">
                            <i class="fa-regular fa-user" style="color: #1c2a3a; font-size: 13px; margin-right: 8px;"></i>
                            <input type="text" id="customer_search"
                                data-customers="{{ json_encode($customers) }}"
                                placeholder="Cari atau ketik nama pelanggan..." autocomplete="off"
                                style="width: 100%; border: none; outline: none; background: transparent; padding: 8px 0; font-size: 12px; font-weight: 500; color: #1e293b;" required>
                            <input type="hidden" name="customer_id" id="customer_id">
                        </div>
                    </div>
                    <!-- Kotak Saran Autocomplete -->
                    <div id="customer_suggestions" style="display: none; position: absolute; top: 100%; left: 0; right: 0; margin-top: 4px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 10px; max-height: 150px; overflow-y: auto; z-index: 99; box-shadow: 0 8px 20px rgba(28, 42, 58, 0.12);"></div>
                </div>
                <!-- Daftar Item Keranjang (Scrollable) -->
                <div class="summary-items-list" id="cart-items-container">
                    <div id="cart-empty-state" style="text-align: center; color: #94a3b8; font-size: 12px; padding: 24px 0;">
                        <i class="fa-solid fa-basket-shopping" style="font-size: 22px; margin-bottom: 6px; color: #cbd5e1; display: block;"></i>
                        Belum ada produk dipilih
                    </div>
                </div>
            </div>
            <!-- BAGIAN BAWAH: Metode Bayar, Nominal Cepat, Input Bayar, Ringkasan & Tombol -->
            <div style="border-top: 1px solid #e2e8f0; padding-top: 10px; background: #ffffff; flex-shrink: 0; display: flex; flex-direction: column; gap: 8px;">
                <!-- Metode Pembayaran -->
                <div>
                    <label for="paymentMethodSelect" style="font-size: 11px; font-weight: 700; color: #1c2a3a; display: block; margin-bottom: 5px;">Metode Pembayaran</label>
                    <select name="payment_method" id="paymentMethodSelect" onchange="toggleCashInput(); updateCheckoutButtonState();"
                        style="width: 100%; padding: 7px 10px; border-radius: 10px; border: 1.5px solid #1c2a3a; background: rgba(28, 42, 58, 0.04); color: #1c2a3a; font-size: 12px; font-weight: 600; outline: none; cursor: pointer;">
                        <option value="cash">Tunai / Cash</option>
                        <option value="qris">QRIS</option>
                        <option value="debt">Utang / Bon (Khusus Level 2)</option>
                    </select>
                </div>
                <!-- Bagian Tunai / Utang (Nominal Cepat + Jumlah Bayar) -->
                <div id="cashPaymentSection" style="display: flex; flex-direction: column; gap: 8px;">
                    <div>
                        <span style="font-size: 11px; font-weight: 600; color: #475569; display: block; margin-bottom: 5px;">Nominal Cepat</span>
                        <div class="quick-cash-grid">
                            <button type="button" class="quick-cash-btn" onclick="setQuickCash(10000)">Rp 10.000</button>
                            <button type="button" class="quick-cash-btn" onclick="setQuickCash(20000)">Rp 20.000</button>
                            <button type="button" class="quick-cash-btn" onclick="setQuickCash(50000)">Rp 50.000</button>
                            <button type="button" class="quick-cash-btn" onclick="setQuickCash(100000)">Rp 100.000</button>
                        </div>
                    </div>
                    <div>
                        <label for="paidAmountInput" style="font-size: 11px; font-weight: 700; color: #1c2a3a; display: block; margin-bottom: 4px;">Jumlah Bayar (Rp)</label>
                        <div class="rp-input-wrap">
                            <span>Rp</span>
                            <input type="number" name="paid_amount" id="paidAmountInput" min="0" step="any"
                                placeholder="0" oninput="calculateChange(); updateCheckoutButtonState();">
                        </div>
                        @error('paid_amount')
                            <div style="background: #fee2e2; color: #dc2626; padding: 4px 8px; border-radius: 6px; font-size: 10px; margin-top: 4px;">
                                <i class="fa-solid fa-triangle-exclamation"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>
                <!-- Ringkasan Subtotal, Kembalian & Total -->
                <div style="display: flex; flex-direction: column; gap: 4px; padding-top: 4px;">
                    <div style="display: flex; justify-content: space-between; font-size: 11px; color: #64748b;">
                        <span>Subtotal</span>
                        <span id="cart-subtotal" style="font-weight: 600; color: #1e293b;">Rp 0</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 11px; color: #64748b;">
                        <span>Kembalian / Sisa</span>
                        <span id="changeTextDisplay" style="font-weight: 600; color: #16a34a;">Rp 0</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: baseline; border-top: 1px dashed #cbd5e1; padding-top: 6px; margin-top: 2px;">
                        <span style="font-size: 13px; font-weight: 700; color: #1c2a3a;">Total</span>
                        <span id="cart-total" style="font-size: 17px; font-weight: 800; color: #1c2a3a;">Rp 0</span>
                    </div>
                </div>
                <!-- Tombol Konfirmasi / Status Kurang Bayar -->
                <button type="submit" id="confirmPaymentBtn" class="btn-confirm-payment"
                    style="width: 100%; padding: 10px 14px; background: #1c2a3a; border: none; border-radius: 10px; color: #ffffff; font-size: 12px; font-weight: 700; cursor: pointer; transition: all 0.2s ease; display: flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 4px 12px rgba(28, 42, 58, 0.15);">
                    <i class="fa-solid fa-receipt"></i>
                    <span id="confirmPaymentText">Confirm Payment</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('modals')
    @if(session('last_order'))
        @php
            $rawOrder = session('last_order');
            $trx = is_array($rawOrder) ? (object) $rawOrder : $rawOrder;
            $trxCashierName = is_object($trx->cashier ?? null)
                ? ($trx->cashier->name ?? 'Kasir')
                : (is_array($trx->cashier ?? null) ? ($trx->cashier['name'] ?? 'Kasir') : (auth()->user()->name ?? 'Kasir'));
            $trxCustomerName = is_object($trx->user ?? null)
                ? ($trx->user->name ?? 'Pelanggan Umum')
                : (is_array($trx->user ?? null) ? ($trx->user['name'] ?? 'Pelanggan Umum') : 'Pelanggan Umum');
            $trxItems = $trx->orderItems ?? ($trx->order_items ?? []);
        @endphp
        <div id="receiptModal" class="receipt-modal-backdrop">
            <div class="receipt-modal-card">
                <!-- Header Modal (Tidak ikut tercetak) -->
                <div class="no-print" style="background: #1c2a3a; color: #ffffff; padding: 14px 20px; display: flex; align-items: center; justify-content: space-between;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-file-invoice"></i>
                        <span style="font-size: 13px; font-weight: 700;">Invoice &amp; Struk Digital</span>
                    </div>
                    <button type="button" onclick="closeReceiptModal()" style="background: none; border: none; color: #cbd5e1; font-size: 16px; cursor: pointer;">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                <!-- Area Struk yang Dicetak -->
                <div id="receiptPrintArea" class="receipt-body-scroll">
                    <div style="text-align: center; margin-bottom: 10px;">
                        <div style="font-size: 16px; font-weight: 800; color: #1c2a3a; letter-spacing: 0.5px;">MADUSIS</div>
                        <div style="font-size: 11px; color: #64748b;">Struk Pembayaran &amp; Invoice Digital</div>
                        <div style="font-size: 10px; color: #64748b; margin-top: 2px;">
                            No. Order: <strong>{{ data_get($trx, 'id', '-') }}</strong>
                        </div>
                        <div style="font-size: 10px; color: #64748b;">
                            {{ !empty($trx->created_at) ? \Carbon\Carbon::parse($trx->created_at)->format('d/m/Y H:i:s') : now()->format('d/m/Y H:i:s') }} WIB
                        </div>
                    </div>
                    <div class="receipt-divider"></div>
                    <div style="font-size: 11px; display: flex; flex-direction: column; gap: 4px;">
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: #64748b;">Kasir</span>
                            <strong style="color: #1e293b;">{{ $trxCashierName }}</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: #64748b;">Pelanggan</span>
                            <strong style="color: #1e293b;">{{ $trxCustomerName }}</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: #64748b;">Metode Bayar</span>
                            <strong style="color: #1c2a3a; text-transform: uppercase;">{{ data_get($trx, 'payment_method', '-') }}</strong>
                        </div>
                    </div>
                    <div class="receipt-divider"></div>
                    <!-- Daftar Item -->
                    <div style="display: flex; flex-direction: column; gap: 8px;">
                        @foreach($trxItems as $item)
                            @php
                                $itemObj = is_array($item) ? (object) $item : $item;
                                $prodData = $itemObj->product ?? null;
                                $prodName = is_object($prodData)
                                    ? ($prodData->name ?? 'Produk')
                                    : (is_array($prodData) ? ($prodData['name'] ?? 'Produk') : 'Produk');
                                $qtyVal = (int) data_get($itemObj, 'quantity', 0);
                                $priceVal = (float) data_get($itemObj, 'price', 0);
                                $subtotalVal = (float) data_get($itemObj, 'subtotal', $qtyVal * $priceVal);
                            @endphp
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; font-size: 11px;">
                                <div style="min-width: 0;">
                                    <div style="font-weight: 600; color: #1e293b;">{{ $prodName }}</div>
                                    <div style="font-size: 10px; color: #64748b;">
                                        {{ $qtyVal }} &times; Rp {{ number_format($priceVal, 0, ',', '.') }}
                                    </div>
                                </div>
                                <div style="font-weight: 700; color: #1c2a3a; white-space: nowrap;">
                                    Rp {{ number_format($subtotalVal, 0, ',', '.') }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="receipt-divider"></div>
                    <!-- Ringkasan Nominal -->
                    @php
                        $totalVal = (float) data_get($trx, 'total_amount', 0);
                        $paidVal = (float) data_get($trx, 'paid_amount', 0);
                        $changeVal = (float) data_get($trx, 'change_amount', 0);
                        $methodVal = data_get($trx, 'payment_method', 'cash');
                    @endphp
                    <div style="font-size: 11px; display: flex; flex-direction: column; gap: 5px;">
                        <div style="display: flex; justify-content: space-between; font-size: 13px; font-weight: 800; color: #1c2a3a;">
                            <span>Total</span>
                            <span>Rp {{ number_format($totalVal, 0, ',', '.') }}</span>
                        </div>
                        @if($methodVal === 'cash')
                            <div style="display: flex; justify-content: space-between; color: #475569;">
                                <span>Dibayar</span>
                                <span>Rp {{ number_format($paidVal, 0, ',', '.') }}</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; color: #16a34a; font-weight: 700;">
                                <span>Kembalian</span>
                                <span>Rp {{ number_format($changeVal, 0, ',', '.') }}</span>
                            </div>
                        @elseif($methodVal === 'debt')
                            <div style="display: flex; justify-content: space-between; color: #475569;">
                                <span>Bayar Awal</span>
                                <span>Rp {{ number_format($paidVal, 0, ',', '.') }}</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; color: #dc2626; font-weight: 700;">
                                <span>Tercatat Utang</span>
                                <span>Rp {{ number_format(max(0, $totalVal - $paidVal), 0, ',', '.') }}</span>
                            </div>
                        @endif
                    </div>
                    <div class="receipt-divider"></div>
                    <div style="text-align: center; font-size: 10px; color: #64748b;">
                        Terima kasih telah berbelanja di <strong>Madusis</strong>.<br>
                        Simpan struk ini sebagai bukti transaksi yang sah.
                    </div>
                </div>
                <!-- Tombol Aksi Bawah (Tidak ikut tercetak) -->
                <div class="no-print" style="padding: 12px 20px; background: #f8fafc; border-top: 1px solid #e2e8f0; display: flex; gap: 10px;">
                    <button type="button" onclick="closeReceiptModal()" style="flex: 1; padding: 9px 12px; border-radius: 10px; border: 1px solid #cbd5e1; background: #ffffff; color: #1c2a3a; font-size: 12px; font-weight: 600; cursor: pointer;">
                        Tutup
                    </button>
                    <button type="button" onclick="window.print()" style="flex: 1.5; padding: 9px 12px; border-radius: 10px; border: none; background: #1c2a3a; color: #ffffff; font-size: 12px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px; box-shadow: 0 4px 12px rgba(28, 42, 58, 0.15);">
                        <i class="fa-solid fa-print"></i> Cetak Struk
                    </button>
                </div>
            </div>
        </div>
    @endif
@endsection

@section('scripts')
<script>
    let cart = [];
    let currentGrandTotal = 0;
    let activeCategory = 'all';

    function isMobileSummaryViewport() {
        return window.innerWidth <= 960;
    }

    function openOrderSummary() {
        if (!isMobileSummaryViewport()) return;
        const panel = document.getElementById('orderSummaryPanel');
        const backdrop = document.getElementById('posSummaryBackdrop');
        panel?.classList.add('is-open');
        backdrop?.classList.add('is-open');
    }

    function closeOrderSummary() {
        const panel = document.getElementById('orderSummaryPanel');
        const backdrop = document.getElementById('posSummaryBackdrop');
        panel?.classList.remove('is-open');
        backdrop?.classList.remove('is-open');
    }

    function updateSummaryBadge(totalQty, totalAmount) {
        const badge = document.getElementById('summaryBadgeCount');
        const miniTotal = document.getElementById('summaryMiniTotal');
        if (badge) badge.innerText = totalQty;
        if (miniTotal) miniTotal.innerText = 'Rp ' + Number(totalAmount || 0).toLocaleString('id-ID');
    }

    const customerSearch = document.getElementById('customer_search');
    const customersData = customerSearch ? JSON.parse(customerSearch.getAttribute('data-customers') || '[]') : [];
    const customerIdInput = document.getElementById('customer_id');
    const suggestionsBox = document.getElementById('customer_suggestions');

    if (customerSearch) {
        customerSearch.addEventListener('input', function() {
            const keyword = this.value.trim();
            const keywordLower = keyword.toLowerCase();
            suggestionsBox.innerHTML = '';
            customerIdInput.value = '';
            if (keyword.length === 0) {
                suggestionsBox.style.display = 'none';
                checkCustomerLevelUI(1);
                return;
            }
            const filtered = customersData.filter(c => c.name.toLowerCase().includes(keywordLower));
            if (filtered.length > 0) {
                filtered.forEach(cust => {
                    let div = document.createElement('div');
                    div.style.cssText = 'padding: 8px 12px; font-size: 11px; cursor: pointer; border-bottom: 1px solid #f1f5f9;';
                    let level = cust.buyer_level || 1;
                    div.innerHTML = `<strong>${cust.name}</strong> <span style="font-size: 9px; background: ${level >= 2 ? '#dcfce7' : '#f1f5f9'}; color: ${level >= 2 ? '#16a34a' : '#64748b'}; padding: 2px 6px; border-radius: 4px; float: right;">Level ${level}</span>`;
                    div.onclick = function() {
                        customerSearch.value = cust.name;
                        customerIdInput.value = cust.id;
                        suggestionsBox.style.display = 'none';
                        checkCustomerLevelUI(level);
                    };
                    suggestionsBox.appendChild(div);
                });
            }
            let createDiv = document.createElement('div');
            createDiv.style.cssText = 'padding: 8px 12px; font-size: 11px; cursor: pointer; background: #f0fdf4; color: #16a34a; font-weight: 600; border-top: 1px solid #dcfce7;';
            createDiv.innerHTML = `<i class="fa-solid fa-plus"></i> Tambah "${keyword}" sebagai Pelanggan Baru`;
            createDiv.onclick = function() {
                customerSearch.value = keyword;
                customerIdInput.value = 'NEW:' + keyword;
                suggestionsBox.style.display = 'none';
                checkCustomerLevelUI(1);
            };
            suggestionsBox.appendChild(createDiv);
            suggestionsBox.style.display = 'block';
        });
    }

    document.addEventListener('click', function(e) {
        if (customerSearch && suggestionsBox && !customerSearch.contains(e.target) && !suggestionsBox.contains(e.target)) {
            suggestionsBox.style.display = 'none';
        }
    });

    function filterProducts(categoryId = null, element = null) {
        if (categoryId !== null) {
            activeCategory = categoryId;
            document.querySelectorAll('.category-pill').forEach(btn => {
                btn.classList.remove('active');
                btn.style.background = 'transparent';
                btn.style.color = '#475569';
            });
            if (element) {
                element.classList.add('active');
                element.style.background = 'var(--sidebar-bg, #1c2a3a)';
                element.style.color = '#ffffff';
            }
        }
        const searchInput = document.getElementById('productSearchInput');
        const keyword = searchInput ? searchInput.value.toLowerCase().trim() : '';
        const productCards = document.querySelectorAll('.product-card');
        productCards.forEach(card => {
            const productName = (card.getAttribute('data-name') || '').toLowerCase();
            const productCatId = card.getAttribute('data-category-id');
            const matchesCategory = (activeCategory === 'all' || productCatId === String(activeCategory));
            const matchesSearch = productName.includes(keyword);
            card.style.display = (matchesCategory && matchesSearch) ? 'flex' : 'none';
        });
    }

    function addToCart(id, name, price, stock) {
        let existingItem = cart.find(item => item.id === id);
        if (existingItem) {
            if (existingItem.qty < stock) {
                existingItem.qty++;
            } else {
                alert('Stok produk tidak mencukupi!');
                return;
            }
        } else {
            cart.push({
                id: id,
                name: name,
                price: price,
                qty: 1,
                maxStock: stock
            });
        }
        renderCart();
    }

    function updateQty(id, change) {
        let item = cart.find(item => item.id === id);
        if (item) {
            let newQty = item.qty + change;
            if (newQty > 0 && newQty <= item.maxStock) {
                item.qty = newQty;
            } else if (newQty <= 0) {
                cart = cart.filter(i => i.id !== id);
            } else {
                alert('Stok maksimum tercapai!');
            }
        }
        renderCart();
    }

    function setQtyManual(id, newQtyValue) {
        let newQty = parseInt(newQtyValue);
        let item = cart.find(i => i.id === id);
        if (item) {
            if (isNaN(newQty) || newQty <= 0) {
                cart = cart.filter(i => i.id !== id);
            } else if (newQty > item.maxStock) {
                alert('Stok maksimum hanya ' + item.maxStock + '!');
                item.qty = item.maxStock;
            } else {
                item.qty = newQty;
            }
        }
        renderCart();
    }

    function getProductImageSrc(productId) {
        const card = document.querySelector(`.product-card[data-id="${productId}"] img`);
        return card ? card.getAttribute('src') : '';
    }

    function renderCart() {
        const container = document.getElementById('cart-items-container');
        const subtotalEl = document.getElementById('cart-subtotal');
        const totalEl = document.getElementById('cart-total');
        const totalInput = document.getElementById('totalAmountInput');
        if (!container) return;
        container.innerHTML = '';

        if (cart.length === 0) {
            container.innerHTML = `
                <div id="cart-empty-state" style="text-align: center; color: #94a3b8; font-size: 12px; padding: 24px 0;">
                    <i class="fa-solid fa-basket-shopping" style="font-size: 22px; margin-bottom: 6px; color: #cbd5e1; display: block;"></i>
                    Belum ada produk dipilih
                </div>`;
            subtotalEl.innerText = 'Rp 0';
            totalEl.innerText = 'Rp 0';
            currentGrandTotal = 0;
            if (totalInput) totalInput.value = 0;
            updateSummaryBadge(0, 0);
            calculateChange();
            updateCheckoutButtonState();
            return;
        }

        let subtotal = 0;
        let totalQty = 0;

        cart.forEach(item => {
            const itemTotal = item.price * item.qty;
            subtotal += itemTotal;
            totalQty += item.qty;
            const imgSrc = getProductImageSrc(item.id);
            const itemElement = document.createElement('div');
            itemElement.className = 'summary-item-row';
            itemElement.innerHTML = `
                <div style="display: flex; align-items: center; gap: 8px; min-width: 0; flex: 1;">
                    <div style="width: 34px; height: 34px; border-radius: 8px; background: #e2e8f0; overflow: hidden; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        ${imgSrc
                            ? `<img src="${imgSrc}" alt="${item.name}" style="width: 100%; height: 100%; object-fit: cover;">`
                            : `<i class="fa-solid fa-box" style="color: #64748b; font-size: 13px;"></i>`
                        }
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 1px; min-width: 0;">
                        <span style="font-size: 11px; font-weight: 700; color: #1e293b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="${item.name}">${item.name}</span>
                        <span style="font-size: 10px; color: #64748b;">Rp ${item.price.toLocaleString('id-ID')} &times; ${item.qty}</span>
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 5px; flex-shrink: 0;">
                    <div style="display: flex; align-items: center; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 7px; overflow: hidden;">
                        <button type="button" onclick="updateQty('${item.id}', -1)" style="width: 20px; height: 22px; border: none; background: #f8fafc; color: #1c2a3a; font-weight: 700; font-size: 11px; cursor: pointer;">-</button>
                        <input type="number" value="${item.qty}" min="1" max="${item.maxStock}" onchange="setQtyManual('${item.id}', this.value)"
                            style="width: 28px; text-align: center; border: none; outline: none; font-size: 11px; font-weight: 700; color: #1c2a3a; padding: 0;">
                        <button type="button" onclick="updateQty('${item.id}', 1)" style="width: 20px; height: 22px; border: none; background: #f8fafc; color: #1c2a3a; font-weight: 700; font-size: 11px; cursor: pointer;">+</button>
                    </div>
                    <button type="button" onclick="setQtyManual('${item.id}', 0)" title="Hapus"
                        style="background: none; border: none; color: #94a3b8; cursor: pointer; padding: 2px; font-size: 11px;">
                        <i class="fa-regular fa-trash-can"></i>
                    </button>
                    <span style="font-size: 11px; font-weight: 700; color: #1c2a3a; min-width: 62px; text-align: right;">
                        Rp ${itemTotal.toLocaleString('id-ID')}
                    </span>
                </div>
            `;
            container.appendChild(itemElement);
        });

        const formattedTotal = 'Rp ' + subtotal.toLocaleString('id-ID');
        subtotalEl.innerText = formattedTotal;
        totalEl.innerText = formattedTotal;
        currentGrandTotal = subtotal;
        if (totalInput) totalInput.value = subtotal;
        updateSummaryBadge(totalQty, subtotal);
        calculateChange();
        updateCheckoutButtonState();
    }

    function handleCardClick(element) {
        const id = element.getAttribute('data-id');
        const name = element.getAttribute('data-name');
        const price = parseFloat(element.getAttribute('data-price'));
        const stock = parseInt(element.getAttribute('data-stock'));
        addToCart(id, name, price, stock);
    }

    function prepareCheckout(event) {
        if (cart.length === 0) {
            event.preventDefault();
            alert('Belum ada produk yang dipilih dalam keranjang!');
            return;
        }
        document.querySelectorAll('input[name^="cart["]').forEach(el => el.remove());
        const form = document.getElementById('checkout-form');
        if (form) {
            cart.forEach((item, index) => {
                let inputId = document.createElement('input');
                inputId.type = 'hidden';
                inputId.name = `cart[${index}][product_id]`;
                inputId.value = item.id;
                form.appendChild(inputId);
                let inputQty = document.createElement('input');
                inputQty.type = 'hidden';
                inputQty.name = `cart[${index}][quantity]`;
                inputQty.value = item.qty;
                form.appendChild(inputQty);
            });
        }
    }

    function toggleCashInput() {
        const paymentMethod = document.getElementById('paymentMethodSelect');
        const cashSection = document.getElementById('cashPaymentSection');
        if (paymentMethod && cashSection) {
            if (paymentMethod.value === 'cash' || paymentMethod.value === 'debt') {
                cashSection.style.display = 'flex';
            } else {
                cashSection.style.display = 'none';
            }
        }
    }

    function setQuickCash(amount) {
        const paidInput = document.getElementById('paidAmountInput');
        if (!paidInput) return;
        paidInput.value = amount;
        calculateChange();
        updateCheckoutButtonState();
    }

    function calculateChange() {
        const paidInput = document.getElementById('paidAmountInput');
        const changeText = document.getElementById('changeTextDisplay');
        if (!paidInput || !changeText) return;
        let paidAmount = parseFloat(paidInput.value || 0);
        let change = paidAmount - currentGrandTotal;
        if (paidInput.value === '' || paidAmount === 0) {
            changeText.style.color = '#16a34a';
            changeText.innerText = 'Rp 0';
        } else if (change >= 0) {
            changeText.style.color = '#16a34a';
            changeText.innerText = 'Rp ' + change.toLocaleString('id-ID');
        } else {
            changeText.style.color = '#dc2626';
            changeText.innerText = 'Kurang Rp ' + Math.abs(change).toLocaleString('id-ID');
        }
    }

    function updateCheckoutButtonState() {
        const btn = document.getElementById('confirmPaymentBtn');
        const btnText = document.getElementById('confirmPaymentText');
        const method = document.getElementById('paymentMethodSelect')?.value;
        const paidAmount = parseFloat(document.getElementById('paidAmountInput')?.value || 0);
        if (!btn || !btnText) return;
        if (method === 'cash' && currentGrandTotal > 0 && paidAmount < currentGrandTotal) {
            const kurang = currentGrandTotal - paidAmount;
            btn.style.background = '#e2e8f0';
            btn.style.color = '#64748b';
            btn.style.boxShadow = 'none';
            btnText.innerText = 'Kurang Rp ' + kurang.toLocaleString('id-ID');
        } else {
            btn.style.background = '#1c2a3a';
            btn.style.color = '#ffffff';
            btn.style.boxShadow = '0 4px 12px rgba(28, 42, 58, 0.15)';
            btnText.innerText = 'Confirm Payment';
        }
    }

    function checkCustomerLevelUI(level) {
        const paymentSelect = document.querySelector('select[name="payment_method"]');
        if (!paymentSelect) return;
        let debtOption = paymentSelect.querySelector('option[value="debt"]');
        if (level < 2) {
            if (debtOption) {
                debtOption.disabled = true;
                debtOption.text = "Utang / Bon (Khusus Level 2)";
            }
            if (paymentSelect.value === 'debt') {
                paymentSelect.value = 'cash';
                toggleCashInput();
            }
        } else {
            if (debtOption) {
                debtOption.disabled = false;
                debtOption.text = "Utang / Bon";
            }
        }
        updateCheckoutButtonState();
    }

    window.addEventListener('resize', function() {
        if (!isMobileSummaryViewport()) {
            closeOrderSummary();
        }
    });

    document.addEventListener("DOMContentLoaded", function() {
        toggleCashInput();
        calculateChange();
        updateCheckoutButtonState();
    });

    function closeReceiptModal() {
        const modal = document.getElementById('receiptModal');
        if (modal) modal.style.display = 'none';
    }

    document.addEventListener('click', function(e) {
        const modal = document.getElementById('receiptModal');
        if (modal && e.target === modal) {
            closeReceiptModal();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeReceiptModal();
            closeOrderSummary();
        }
    });
</script>
@endsection