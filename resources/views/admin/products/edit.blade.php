@extends('layouts.app')
@section('title', 'Madusis')

@section('styles')
<style>
    :root {
        --mds-navy: #1c2a3a;
        --mds-navy-soft: #26394e;
        --mds-blue: #0284c7;
        --mds-blue-dark: #0369a1;
        --mds-blue-soft: #e0f2fe;
        --mds-bg: #f1f5f9;
        --mds-surface: #ffffff;
        --mds-surface-2: #f8fafc;
        --mds-border: #e2e8f0;
        --mds-text: #0f172a;
        --mds-muted: #64748b;
        --mds-card-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
        --mds-panel-shadow: 0 10px 28px rgba(15, 23, 42, 0.05);
    }

    html[data-theme="dark"] {
        --mds-navy: #e6f0f8;
        --mds-navy-soft: #26394e;
        --mds-blue: #38bdf8;
        --mds-blue-dark: #7dd3fc;
        --mds-blue-soft: rgba(56, 189, 248, 0.16);
        --mds-bg: #101924;
        --mds-surface: #172433;
        --mds-surface-2: #1e2f42;
        --mds-border: rgba(125, 211, 252, 0.16);
        --mds-text: #e6f0f8;
        --mds-muted: #9ab0c6;
        --mds-card-shadow: 0 8px 22px rgba(7, 13, 21, 0.35);
        --mds-panel-shadow: 0 12px 30px rgba(7, 13, 21, 0.42);
    }

    .num { font-variant-numeric: tabular-nums; }

    .adm-edit-wrap {
        height: calc(100vh - 68px);
        max-height: calc(100vh - 68px);
        padding: 14px 20px 16px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        width: 100%;
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
        color: var(--mds-text);
    }

    .adm-edit-header {
        display: flex;
        gap: 10px;
        width: 100%;
        margin-bottom: 12px;
        align-items: center;
        flex-shrink: 0;
    }
    .adm-header-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: linear-gradient(135deg, #1c2a3a 0%, var(--mds-blue) 100%);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        box-shadow: 0 6px 14px rgba(2, 132, 199, 0.24);
        flex-shrink: 0;
    }
    .adm-back-btn {
        background: var(--mds-surface);
        color: var(--mds-navy);
        border: 1px solid var(--mds-border);
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        flex-shrink: 0;
    }
    .adm-back-btn:hover {
        background: linear-gradient(135deg, #1c2a3a 0%, var(--mds-blue) 100%);
        color: #ffffff;
        border-color: transparent;
    }
    .adm-title { font-size: 17px; font-weight: 800; color: var(--mds-navy); margin: 0; line-height: 1.15; }
    .adm-subtitle { font-size: 11px; color: var(--mds-muted); margin: 2px 0 0; }

    .adm-edit-grid {
        flex: 1;
        min-height: 0;
        display: grid;
        grid-template-columns: minmax(0, 1.35fr) minmax(290px, 0.65fr);
        gap: 14px;
        width: 100%;
        overflow: hidden;
    }

    .adm-edit-card {
        background: var(--mds-surface);
        border-radius: 16px;
        border: 1px solid var(--mds-border);
        box-shadow: var(--mds-panel-shadow);
        display: flex;
        flex-direction: column;
        min-height: 0;
        overflow: hidden;
    }

    .adm-card-scroll {
        flex: 1;
        min-height: 0;
        overflow-y: auto;
        padding: 16px 18px;
        scrollbar-width: thin;
    }

    .adm-inner-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 11px 12px;
    }
    .adm-span-2 { grid-column: span 2; }

    .adm-label {
        display: block;
        font-size: 10.5px;
        font-weight: 700;
        color: var(--mds-muted);
        margin-bottom: 4px;
    }
    .adm-control {
        width: 100%;
        padding: 8px 10px;
        border-radius: 9px;
        border: 1px solid var(--mds-border);
        font-size: 11.5px;
        color: var(--mds-text);
        background: var(--mds-surface-2);
        outline: none;
        box-sizing: border-box;
        font-family: inherit;
    }
    .adm-control:focus {
        border-color: var(--mds-blue);
        background: var(--mds-surface);
        box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.16);
    }

    .adm-margin-box {
        background: var(--mds-surface-2);
        border: 1px solid var(--mds-border);
        border-radius: 10px;
        padding: 8px 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }
    .adm-margin-box.is-loss {
        background: rgba(239, 68, 68, 0.1);
        border-color: rgba(239, 68, 68, 0.35);
    }
    .adm-margin-label { font-size: 9.5px; font-weight: 700; color: var(--mds-muted); text-transform: uppercase; }
    .adm-margin-profit { font-size: 12.5px; font-weight: 800; color: #16a34a; }
    .adm-margin-pct { font-size: 12.5px; font-weight: 800; color: var(--mds-blue); }
    html[data-theme="dark"] .adm-margin-profit { color: #34d399; }
    .adm-margin-box.is-loss .adm-margin-profit,
    .adm-margin-box.is-loss .adm-margin-pct { color: #dc2626; }
    html[data-theme="dark"] .adm-margin-box.is-loss .adm-margin-profit,
    html[data-theme="dark"] .adm-margin-box.is-loss .adm-margin-pct { color: #f87171; }

    .adm-units-box {
        background: var(--mds-surface-2);
        border: 1px solid var(--mds-border);
        border-radius: 12px;
        padding: 10px 12px;
    }
    .adm-units-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
    }
    .adm-units-title { font-size: 11.5px; font-weight: 800; color: var(--mds-navy); margin: 0; }
    .adm-units-sub { font-size: 10px; color: var(--mds-muted); margin: 1px 0 0; }
    .adm-btn-add-unit {
        background: var(--mds-blue-soft);
        color: var(--mds-blue-dark);
        border: 1px solid rgba(2, 132, 199, 0.25);
        border-radius: 8px;
        padding: 5px 10px;
        font-size: 10.5px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
    }
    .adm-unit-row {
        display: grid;
        grid-template-columns: 1.15fr 0.75fr 1fr auto auto;
        gap: 6px;
        align-items: center;
        margin-bottom: 6px;
    }
    .adm-unit-default-label {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        font-size: 10px;
        font-weight: 700;
        color: var(--mds-muted);
        white-space: nowrap;
        cursor: pointer;
    }
    .adm-btn-remove-unit {
        background: rgba(239, 68, 68, 0.12);
        color: #dc2626;
        border: 1px solid rgba(239, 68, 68, 0.25);
        border-radius: 8px;
        width: 30px;
        height: 31px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .adm-form-footer {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        padding: 11px 18px;
        border-top: 1px solid var(--mds-border);
        background: var(--mds-surface);
        flex-shrink: 0;
    }
    .adm-btn-cancel {
        background: var(--mds-surface-2);
        color: var(--mds-navy);
        border: 1px solid var(--mds-border);
        text-decoration: none;
        padding: 8px 16px;
        border-radius: 10px;
        font-size: 11.5px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
    }
    .adm-btn-cancel:hover {
        background: var(--mds-blue-soft);
        border-color: var(--mds-blue);
        color: var(--mds-blue-dark);
    }
    .adm-btn-submit {
        background: linear-gradient(135deg, #1c2a3a 0%, var(--mds-blue) 100%);
        color: #ffffff;
        border: none;
        padding: 8px 20px;
        border-radius: 10px;
        font-size: 11.5px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .adm-side-box { padding: 14px; gap: 10px; justify-content: flex-start; }
    .adm-zoom-bar { display: inline-flex; align-items: center; gap: 4px; }
    .adm-zoom-btn {
        background: var(--mds-surface-2);
        color: var(--mds-navy);
        border: 1px solid var(--mds-border);
        border-radius: 6px;
        padding: 3px 8px;
        font-size: 10.5px;
        font-weight: 700;
        cursor: pointer;
    }
    .adm-img-stage {
        width: 100%;
        height: 220px;
        min-height: 200px;
        border-radius: 12px;
        background: #0b131e;
        border: 1px solid var(--mds-border);
        overflow: hidden;
        position: relative;
        cursor: grab;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .adm-img-stage.is-dragging { cursor: grabbing; }
    .adm-img-stage img {
        max-width: 88%;
        max-height: 88%;
        object-fit: contain;
        user-select: none;
        transition: transform 0.12s ease-out;
    }
    .adm-placeholder-stage { display: flex; flex-direction: column; align-items: center; color: #94a3b8; gap: 6px; }
    .adm-side-hint {
        background: var(--mds-surface-2);
        border: 1px solid var(--mds-border);
        border-radius: 11px;
        padding: 10px 12px;
        font-size: 10.5px;
        color: var(--mds-muted);
        line-height: 1.5;
    }
    .adm-side-hint strong { color: var(--mds-navy); }
    .adm-hidden { display: none !important; }

    .adm-toast-container {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 100000;
        max-width: 380px;
        width: calc(100% - 40px);
    }
    .adm-toast-error {
        background: var(--mds-surface);
        border: 1px solid rgba(239, 68, 68, 0.35);
        border-left: 4px solid #dc2626;
        padding: 13px 16px;
        border-radius: 12px;
        box-shadow: 0 12px 28px rgba(7, 13, 21, 0.25);
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        transition: opacity 0.25s ease, transform 0.25s ease;
    }
    .adm-toast-error.is-hiding { opacity: 0; transform: translateX(28px); }

    @media (max-width: 960px) {
        .adm-edit-wrap { height: auto; max-height: none; overflow: visible; }
        .adm-edit-grid { grid-template-columns: 1fr; overflow: visible; }
        .adm-card-scroll { overflow: visible; }
    }
</style>
@endsection

@section('content')
@if($errors->any())
<div class="adm-toast-container" id="admEditToastContainer">
    <div class="adm-toast-error" role="alert">
        <div style="display: flex; align-items: flex-start; gap: 10px;">
            <i class="fa-solid fa-triangle-exclamation" style="color: #dc2626; font-size: 15px; margin-top: 2px;"></i>
            <div>
                <div style="font-size: 12px; font-weight: 700; color: #dc2626;">Gagal Memperbarui Produk</div>
                <div style="font-size: 12px; color: var(--mds-muted); margin-top: 2px;">{{ $errors->first() }}</div>
            </div>
        </div>
        <button type="button" onclick="dismissEditToast(this.parentElement)"
            style="background: none; border: none; color: var(--mds-muted); cursor: pointer; font-size: 14px; padding: 0;">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
</div>
@endif

@php
    $editUnitsData = old('units');
    if (!is_array($editUnitsData)) {
        $editUnitsData = optional($product->units)
            ->map(fn ($u) => [
                'unit_name'      => $u->unit_name,
                'conversion_qty' => $u->conversion_qty,
                'selling_price'  => $u->selling_price,
                'is_default'     => (bool) $u->is_default,
            ])
            ->values()
            ->all() ?? [];
    }
@endphp

<div class="adm-edit-wrap" id="editUnitsConfig" data-units='@json($editUnitsData)'>
    <div class="adm-edit-header">
        <a href="{{ route('admin.dashboard') }}" class="adm-back-btn" title="Kembali ke Katalog">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div class="adm-header-icon"><i class="fa-solid fa-pen-to-square"></i></div>
        <div>
            <h2 class="adm-title">Edit Produk: {{ $product->name }}</h2>
            <p class="adm-subtitle">Perbarui harga, stok, stok eceran, satuan kemasan, atau foto produk.</p>
        </div>
    </div>

    <form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="adm-edit-grid">
        @csrf
        @method('PUT')

        <div class="adm-edit-card">
            <div class="adm-card-scroll">
                <div class="adm-inner-grid">
                    <div class="adm-span-2">
                        <label for="editProdName" class="adm-label">Nama Produk</label>
                        <input type="text" id="editProdName" name="name" value="{{ old('name', $product->name) }}" required class="adm-control">
                    </div>

                    <div>
                        <label for="editProdCategory" class="adm-label">Kategori</label>
                        <select id="editProdCategory" name="category_id" required class="adm-control">
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="editProdStatus" class="adm-label">Status Ketersediaan</label>
                        <select id="editProdStatus" name="is_available" required class="adm-control">
                            <option value="1" {{ old('is_available', $product->is_available ? '1' : '0') == '1' ? 'selected' : '' }}>Available (Tersedia)</option>
                            <option value="0" {{ old('is_available', $product->is_available ? '1' : '0') == '0' ? 'selected' : '' }}>Not Available (Habis)</option>
                        </select>
                    </div>

                    <div>
                        <label for="editPurchasePrice" class="adm-label">Harga Beli / Modal (Rp)</label>
                        <input type="number" id="editPurchasePrice" name="purchase_price"
                            value="{{ old('purchase_price', $product->purchase_price) }}" min="0" required
                            oninput="updateEditMarginPreview()" class="adm-control num">
                    </div>

                    <div>
                        <label for="editSellingPrice" class="adm-label">Harga Jual Dasar (Rp)</label>
                        <input type="number" id="editSellingPrice" name="selling_price"
                            value="{{ old('selling_price', $product->selling_price) }}" min="0" required
                            oninput="updateEditMarginPreview()" class="adm-control num">
                    </div>

                    <div class="adm-span-2">
                        <div class="adm-margin-box" id="editMarginBox">
                            <div>
                                <div class="adm-margin-label">Estimasi Laba per Unit</div>
                                <div id="editProfitText" class="adm-margin-profit num">Rp 0</div>
                            </div>
                            <div style="text-align: right;">
                                <div class="adm-margin-label">Margin</div>
                                <div id="editPercentText" class="adm-margin-pct num">0.0%</div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="editProdStock" class="adm-label">Stok (Satuan Dasar)</label>
                        <input type="number" id="editProdStock" name="stock" value="{{ old('stock', $product->stock) }}"
                            min="0" required class="adm-control num">
                    </div>

                    <div>
                        <label for="editProdUnit" class="adm-label">Satuan Dasar</label>
                        <input type="text" id="editProdUnit" name="unit" value="{{ old('unit', $product->unit ?: 'pcs') }}"
                            maxlength="32" class="adm-control">
                    </div>

                    <div>
                        <label for="editPackSize" class="adm-label">Isi per Kemasan (pack_size)</label>
                        <input type="number" id="editPackSize" name="pack_size"
                            value="{{ old('pack_size', max(1, (int) ($product->pack_size ?? 1))) }}"
                            min="1" required class="adm-control num">
                    </div>

                    <div>
                        <label for="editLooseStock" class="adm-label">Stok Eceran (loose_stock)</label>
                        <input type="number" id="editLooseStock" name="loose_stock"
                            value="{{ old('loose_stock', max(0, (int) ($product->loose_stock ?? 0))) }}"
                            min="0" required class="adm-control num">
                    </div>

                    <div class="adm-span-2">
                        <label for="imageInput" class="adm-label">Ganti Foto Produk (Opsional)</label>
                        <input type="file" name="image" id="imageInput" accept="image/*" onchange="previewFile(event)" class="adm-control">
                    </div>

                    <div class="adm-span-2 adm-units-box">
                        <div class="adm-units-head">
                            <div>
                                <div class="adm-units-title">Satuan Eceran / Kemasan</div>
                                <div class="adm-units-sub">Atur konversi isi terhadap satuan dasar dan harga jual tiap satuan.</div>
                            </div>
                            <button type="button" class="adm-btn-add-unit" onclick="addEditUnitRow()">
                                <i class="fa-solid fa-plus"></i> Tambah Satuan
                            </button>
                        </div>
                        <div id="editUnitsRepeater"></div>
                    </div>
                </div>
            </div>

            <div class="adm-form-footer">
                <a href="{{ route('admin.dashboard') }}" class="adm-btn-cancel">Batal</a>
                <button type="submit" class="adm-btn-submit">
                    <i class="fa-solid fa-check"></i> Perbarui Produk
                </button>
            </div>
        </div>

        <div class="adm-edit-card adm-side-box">
            <div style="display: flex; justify-content: space-between; align-items: center; gap: 6px;">
                <span style="font-size: 12px; font-weight: 700; color: var(--mds-navy);">Pratinjau Foto</span>
                <div class="adm-zoom-bar">
                    <button type="button" onclick="adjustZoom(-0.2)" class="adm-zoom-btn">-</button>
                    <span id="zoomPercentLabel" class="num" style="font-size: 10.5px; font-weight: 700; color: var(--mds-muted); min-width: 34px; text-align: center;">100%</span>
                    <button type="button" onclick="adjustZoom(0.2)" class="adm-zoom-btn">+</button>
                    <button type="button" onclick="resetImageView()" class="adm-zoom-btn">Reset</button>
                </div>
            </div>

            <div id="imageContainer" class="adm-img-stage">
                <img id="imagePreview"
                    src="{{ $product->image ? asset($product->image) : '' }}"
                    alt="Preview Produk"
                    @class(['adm-hidden' => empty($product->image)])>

                <div id="placeholderText" @class(['adm-placeholder-stage', 'adm-hidden' => !empty($product->image)])>
                    <i class="fa-solid fa-image" style="font-size: 34px; color: #475569;"></i>
                    <span style="font-size: 11px;">Belum Ada Foto</span>
                </div>
            </div>

            <div style="font-size: 10px; color: var(--mds-muted); display: flex; justify-content: space-between;">
                <span><i class="fa-solid fa-hand-pointer"></i> Geser</span>
                <span><i class="fa-solid fa-magnifying-glass-plus"></i> Scroll zoom</span>
            </div>

            <div class="adm-side-hint">
                <strong>Info Satuan Produk:</strong><br>
                Satuan dasar: <em>{{ $product->unit ?: 'pcs' }}</em> &bull; Isi kemasan: <em>{{ max(1, (int) ($product->pack_size ?? 1)) }}</em> &bull; Eceran: <em>{{ max(0, (int) ($product->loose_stock ?? 0)) }}</em>.
            </div>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    const editUnitsConfigEl = document.getElementById('editUnitsConfig');
    let existingUnits = [];
    try {
        existingUnits = JSON.parse(editUnitsConfigEl?.dataset.units || '[]');
    } catch (e) {
        existingUnits = [];
    }
    let editUnitIndex = 0;

    const container = document.getElementById('imageContainer');
    const img = document.getElementById('imagePreview');
    const placeholder = document.getElementById('placeholderText');
    let isDragging = false, startX = 0, startY = 0, posX = 0, posY = 0, zoomScale = 1;

    function applyImageTransform() {
        if (!img) return;
        img.style.transform = `translate(${posX}px, ${posY}px) scale(${zoomScale})`;
        const label = document.getElementById('zoomPercentLabel');
        if (label) label.textContent = `${Math.round(zoomScale * 100)}%`;
    }
    function adjustZoom(delta) {
        if (!img || img.classList.contains('adm-hidden')) return;
        zoomScale = Math.min(3, Math.max(0.5, Number((zoomScale + delta).toFixed(2))));
        applyImageTransform();
    }
    function resetImageView() { posX = 0; posY = 0; zoomScale = 1; applyImageTransform(); }

    container?.addEventListener('mousedown', (e) => {
        if (!img || img.classList.contains('adm-hidden')) return;
        isDragging = true; container.classList.add('is-dragging');
        startX = e.clientX - posX; startY = e.clientY - posY;
    });
    document.addEventListener('mouseup', () => { isDragging = false; container?.classList.remove('is-dragging'); });
    document.addEventListener('mousemove', (e) => {
        if (!isDragging) return;
        posX = e.clientX - startX; posY = e.clientY - startY;
        applyImageTransform();
    });
    container?.addEventListener('wheel', (e) => {
        if (!img || img.classList.contains('adm-hidden')) return;
        e.preventDefault();
        adjustZoom(e.deltaY < 0 ? 0.15 : -0.15);
    }, { passive: false });

    function previewFile(event) {
        const input = event.target;
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                img.src = e.target.result;
                img.classList.remove('adm-hidden');
                if (placeholder) placeholder.classList.add('adm-hidden');
                resetImageView();
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function updateEditMarginPreview() {
        const modal = Number(document.getElementById('editPurchasePrice')?.value || 0);
        const jual = Number(document.getElementById('editSellingPrice')?.value || 0);
        const diff = jual - modal;
        const marginPct = modal > 0 ? ((diff / modal) * 100) : 0;

        const box = document.getElementById('editMarginBox');
        const profitEl = document.getElementById('editProfitText');
        const pctEl = document.getElementById('editPercentText');
        if (!profitEl || !pctEl) return;

        const sign = diff < 0 ? '-' : '';
        profitEl.textContent = `${sign}Rp ${Math.abs(diff).toLocaleString('id-ID')}`;
        pctEl.textContent = `${marginPct.toFixed(1)}%`;
        box?.classList.toggle('is-loss', diff < 0);
    }

    function addEditUnitRow(data = {}) {
        const repeater = document.getElementById('editUnitsRepeater');
        if (!repeater) return;
        const idx = editUnitIndex++;
        const row = document.createElement('div');
        row.className = 'adm-unit-row';
        row.innerHTML = `
            <input type="text" name="units[${idx}][unit_name]" value="${data.unit_name ?? ''}"
                placeholder="Satuan (eceran/renteng)" class="adm-control">
            <input type="number" name="units[${idx}][conversion_qty]" value="${data.conversion_qty ?? 1}"
                min="1" placeholder="Isi" class="adm-control num">
            <input type="number" name="units[${idx}][selling_price]" value="${data.selling_price ?? ''}"
                min="0" placeholder="Harga jual" class="adm-control num">
            <label class="adm-unit-default-label">
                <input type="checkbox" name="units[${idx}][is_default]" value="1" ${data.is_default ? 'checked' : ''}>
                Def
            </label>
            <button type="button" class="adm-btn-remove-unit" onclick="this.parentElement.remove()" title="Hapus">
                <i class="fa-solid fa-trash"></i>
            </button>
        `;
        repeater.appendChild(row);
    }

    function dismissEditToast(el) {
        if (!el || el.classList.contains('is-hiding')) return;
        el.classList.add('is-hiding');
        setTimeout(() => { if (el.parentElement) el.parentElement.removeChild(el); }, 260);
    }

    document.addEventListener('DOMContentLoaded', function () {
        updateEditMarginPreview();
        if (Array.isArray(existingUnits) && existingUnits.length > 0) {
            existingUnits.forEach(u => addEditUnitRow(u));
        }
        const toasts = document.querySelectorAll('#admEditToastContainer .adm-toast-error');
        toasts.forEach(t => setTimeout(() => dismissEditToast(t), 5000));
    });
</script>
@endsection