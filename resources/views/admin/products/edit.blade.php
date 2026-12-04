@extends('layouts.app')
@section('title', 'Admin - Edit Detail Produk')

@section('styles')
<style>
    .adm-edit-wrap {
        flex: 1;
        padding: 24px 28px;
        overflow-y: auto;
        background: #f8fafc;
        display: flex;
        flex-direction: column;
        width: 100%;
        box-sizing: border-box;
    }
    .adm-edit-header {
        display: flex;
        gap: 12px;
        width: 100%;
        margin-bottom: 20px;
        align-items: center;
    }
    .adm-back-btn {
        background: #e2e8f0;
        color: #475569;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }
    .adm-back-btn:hover {
        background: #1c2a3a;
        color: #ffffff;
    }
    .adm-edit-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(320px, 0.85fr);
        gap: 20px;
        width: 100%;
        align-items: stretch;
        box-sizing: border-box;
    }
    @media (max-width: 960px) {
        .adm-edit-grid {
            grid-template-columns: minmax(0, 1fr);
        }
    }
    .adm-edit-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid var(--border-color, #e2e8f0);
        padding: 22px 24px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-sizing: border-box;
    }
    .adm-inner-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }
    @media (max-width: 640px) {
        .adm-inner-grid {
            grid-template-columns: 1fr;
        }
        .adm-span-2 {
            grid-column: span 1 !important;
        }
    }
    .adm-span-2 {
        grid-column: span 2;
    }
    .adm-label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #475569;
        margin-bottom: 6px;
    }
    .adm-control {
        width: 100%;
        padding: 10px 12px;
        border-radius: 8px;
        border: 1px solid var(--border-color, #cbd5e1);
        font-size: 12px;
        color: #1e293b;
        background: #f8fafc;
        outline: none;
        box-sizing: border-box;
        transition: all 0.18s ease;
    }
    .adm-control:focus {
        border-color: #1c2a3a;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(28, 42, 58, 0.08);
    }
    .adm-margin-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }
    .adm-margin-box.is-loss {
        background: #fef2f2;
        border-color: #fca5a5;
    }
    .adm-zoom-bar {
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .adm-zoom-btn {
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        padding: 3px 8px;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
    }
    .adm-zoom-btn:hover {
        background: #e2e8f0;
    }
    .adm-img-stage {
        flex: 1;
        width: 100%;
        min-height: 360px;
        border-radius: 12px;
        background: #0f172a;
        overflow: hidden;
        position: relative;
        cursor: grab;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .adm-img-stage.is-dragging {
        cursor: grabbing;
    }
    .adm-img-stage img {
        max-width: 85%;
        max-height: 85%;
        object-fit: contain;
        user-select: none;
        transition: transform 0.12s ease-out;
        transform-origin: center center;
    }

    /* Toast Error Kanan Atas */
    .adm-toast-container {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 100000;
        max-width: 380px;
        width: calc(100% - 40px);
    }
    .adm-toast-error {
        background: #ffffff;
        border: 1px solid #fca5a5;
        border-left: 4px solid #dc2626;
        padding: 13px 16px;
        border-radius: 12px;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.16);
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        animation: admEditSlideIn 0.3s ease forwards;
        transition: opacity 0.25s ease, transform 0.25s ease;
    }
    .adm-toast-error.is-hiding {
        opacity: 0;
        transform: translateX(28px);
    }
    @keyframes admEditSlideIn {
        from { opacity: 0; transform: translateX(32px); }
        to { opacity: 1; transform: translateX(0); }
    }
    .adm-hidden {
    display: none !important;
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
                <div style="font-size: 12px; font-weight: 700; color: #991b1b;">Gagal Memperbarui Produk</div>
                <div style="font-size: 12px; color: #475569; margin-top: 2px;">{{ $errors->first() }}</div>
            </div>
        </div>
        <button type="button" onclick="dismissEditToast(this.parentElement)"
            style="background: none; border: none; color: #94a3b8; cursor: pointer; font-size: 14px; padding: 0;">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
</div>
@endif

<div class="adm-edit-wrap">
    <!-- Header -->
    <div class="adm-edit-header">
        <a href="{{ route('admin.dashboard') }}" class="adm-back-btn" title="Kembali ke Katalog">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div>
            <h2 style="font-size: 20px; font-weight: 800; color: #1e293b; margin: 0;">Edit Produk: {{ $product->name }}</h2>
            <p style="font-size: 12px; color: #64748b; margin: 2px 0 0 0;">
                Perbarui informasi harga, stok, status ketersediaan, atau foto produk ini.
            </p>
        </div>
    </div>

    <!-- Layout Form 2 Kolom -->
    <form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="adm-edit-grid">
        @csrf
        @method('PUT')

        <!-- KOTAK KIRI: Form Input Utama -->
        <div class="adm-edit-card">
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
                        oninput="updateEditMarginPreview()" class="adm-control">
                </div>

                <div>
                    <label for="editSellingPrice" class="adm-label">Harga Jual (Rp)</label>
                    <input type="number" id="editSellingPrice" name="selling_price"
                        value="{{ old('selling_price', $product->selling_price) }}" min="0" required
                        oninput="updateEditMarginPreview()" class="adm-control">
                </div>

                <div class="adm-span-2">
                    <div class="adm-margin-box" id="editMarginBox">
                        <div>
                            <div style="font-size: 10px; font-weight: 700; color: #64748b; text-transform: uppercase;">Estimasi Laba per Unit</div>
                            <div id="editProfitText" style="font-size: 13px; font-weight: 800; color: #16a34a; margin-top: 2px;">Rp 0</div>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-size: 10px; font-weight: 700; color: #64748b; text-transform: uppercase;">Margin</div>
                            <div id="editPercentText" style="font-size: 13px; font-weight: 800; color: #0284c7; margin-top: 2px;">0%</div>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="editProdStock" class="adm-label">Stok</label>
                    <input type="number" id="editProdStock" name="stock" value="{{ old('stock', $product->stock) }}"
                        min="0" required class="adm-control">
                </div>

                <div>
                    <label for="imageInput" class="adm-label">Ganti Foto Produk (Opsional)</label>
                    <input type="file" name="image" id="imageInput" accept="image/*" onchange="previewFile(event)" class="adm-control">
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 22px; padding-top: 14px; border-top: 1px solid #f1f5f9;">
                <a href="{{ route('admin.dashboard') }}"
                    style="background: #e2e8f0; color: #475569; text-decoration: none; padding: 10px 20px; border-radius: 8px; font-size: 12px; font-weight: 600;">
                    Batal
                </a>
                <button type="submit"
                    style="background: var(--sidebar-bg, #1c2a3a); color: #fff; border: none; padding: 10px 24px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fa-solid fa-check"></i> Perbarui Produk
                </button>
            </div>
        </div>

        <!-- KOTAK KANAN: Pratinjau Gambar Interaktif -->
        <div class="adm-edit-card" style="padding: 16px; justify-content: flex-start; gap: 10px;">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;">
                <span style="font-size: 12px; font-weight: 700; color: #1e293b;">Pratinjau Foto Produk</span>
                <div class="adm-zoom-bar">
                    <button type="button" onclick="adjustZoom(-0.2)" class="adm-zoom-btn" title="Perkecil">-</button>
                    <span id="zoomPercentLabel" style="font-size: 11px; font-weight: 700; color: #475569; min-width: 38px; text-align: center;">100%</span>
                    <button type="button" onclick="adjustZoom(0.2)" class="adm-zoom-btn" title="Perbesar">+</button>
                    <button type="button" onclick="resetImageView()" class="adm-zoom-btn" title="Reset">Reset</button>
                </div>
            </div>

            <div id="imageContainer" class="adm-img-stage">
                <img id="imagePreview"
                    src="{{ $product->image ? asset($product->image) : '' }}"
                    alt="Preview Produk"
                    @class(['adm-hidden' => empty($product->image)])>

                <div id="placeholderText" @class(['adm-hidden' => !empty($product->image)]) style="flex-direction: column; align-items: center; color: #64748b; gap: 8px; display: flex;">
                    style="display: {{ $product->image ? 'none' : 'flex' }}; flex-direction: column; align-items: center; color: #64748b; gap: 8px;">
                    <i class="fa-solid fa-image" style="font-size: 46px; color: #334155;"></i>
                    <span style="font-size: 12px;">Belum Ada Foto Produk</span>
                </div>
            </div>
            <div style="font-size: 10px; color: #64748b; display: flex; justify-content: space-between;">
                <span><i class="fa-solid fa-hand-pointer"></i> Klik &amp; geser untuk menggeser</span>
                <span><i class="fa-solid fa-magnifying-glass-plus"></i> Scroll untuk zoom</span>
            </div>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    const container = document.getElementById('imageContainer');
    const img = document.getElementById('imagePreview');
    const placeholder = document.getElementById('placeholderText');

    let isDragging = false;
    let startX = 0, startY = 0;
    let posX = 0, posY = 0;
    let zoomScale = 1;

    function applyImageTransform() {
        if (!img) return;
        img.style.transform = `translate(${posX}px, ${posY}px) scale(${zoomScale})`;
        const label = document.getElementById('zoomPercentLabel');
        if (label) label.textContent = `${Math.round(zoomScale * 100)}%`;
    }

    function adjustZoom(delta) {
        if (!img || img.style.display === 'none') return;
        zoomScale = Math.min(3, Math.max(0.5, Number((zoomScale + delta).toFixed(2))));
        applyImageTransform();
    }

    function resetImageView() {
        posX = 0;
        posY = 0;
        zoomScale = 1;
        applyImageTransform();
    }

    container.addEventListener('mousedown', (e) => {
        if (!img || img.style.display === 'none') return;
        isDragging = true;
        container.classList.add('is-dragging');
        startX = e.clientX - posX;
        startY = e.clientY - posY;
    });

    document.addEventListener('mouseup', () => {
        isDragging = false;
        container.classList.remove('is-dragging');
    });

    document.addEventListener('mousemove', (e) => {
        if (!isDragging) return;
        posX = e.clientX - startX;
        posY = e.clientY - startY;
        applyImageTransform();
    });

    container.addEventListener('wheel', (e) => {
        if (!img || img.style.display === 'none') return;
        e.preventDefault();
        adjustZoom(e.deltaY < 0 ? 0.15 : -0.15);
    }, { passive: false });

    function previewFile(event) {
        const input = event.target;
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                img.src = e.target.result;
                img.style.display = 'block';
                if (placeholder) placeholder.style.display = 'none';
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

        if (diff < 0) {
            box?.classList.add('is-loss');
            profitEl.style.color = '#dc2626';
            pctEl.style.color = '#dc2626';
        } else {
            box?.classList.remove('is-loss');
            profitEl.style.color = '#16a34a';
            pctEl.style.color = '#0284c7';
        }
    }

    function dismissEditToast(el) {
        if (!el || el.classList.contains('is-hiding')) return;
        el.classList.add('is-hiding');
        setTimeout(() => {
            if (el.parentElement) el.parentElement.removeChild(el);
        }, 260);
    }

    document.addEventListener('DOMContentLoaded', function () {
        updateEditMarginPreview();
        const toasts = document.querySelectorAll('#admEditToastContainer .adm-toast-error');
        toasts.forEach(t => setTimeout(() => dismissEditToast(t), 5000));
    });
</script>
@endsection