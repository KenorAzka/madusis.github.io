@extends('layouts.app')
@section('title', 'Admin - Tambah Produk Baru')

@section('styles')
<style>
    .adm-form-wrap {
        flex: 1;
        padding: 24px 28px;
        overflow-y: auto;
        background: #f8fafc;
        display: flex;
        flex-direction: column;
        width: 100%;
        box-sizing: border-box;
    }
    .adm-form-header {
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
    .adm-form-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(320px, 0.85fr);
        gap: 20px;
        width: 100%;
        align-items: stretch;
        box-sizing: border-box;
    }
    @media (max-width: 960px) {
        .adm-form-grid {
            grid-template-columns: minmax(0, 1fr);
        }
    }
    .adm-card-box {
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
        animation: admCreateSlideIn 0.3s ease forwards;
        transition: opacity 0.25s ease, transform 0.25s ease;
    }
    .adm-toast-error.is-hiding {
        opacity: 0;
        transform: translateX(28px);
    }
    @keyframes admCreateSlideIn {
        from { opacity: 0; transform: translateX(32px); }
        to { opacity: 1; transform: translateX(0); }
    }
</style>
@endsection

@section('content')
@if($errors->any())
<div class="adm-toast-container" id="admCreateToastContainer">
    <div class="adm-toast-error" role="alert">
        <div style="display: flex; align-items: flex-start; gap: 10px;">
            <i class="fa-solid fa-triangle-exclamation" style="color: #dc2626; font-size: 15px; margin-top: 2px;"></i>
            <div>
                <div style="font-size: 12px; font-weight: 700; color: #991b1b;">Gagal Menyimpan Produk</div>
                <div style="font-size: 12px; color: #475569; margin-top: 2px;">{{ $errors->first() }}</div>
            </div>
        </div>
        <button type="button" onclick="dismissCreateToast(this.parentElement)"
            style="background: none; border: none; color: #94a3b8; cursor: pointer; font-size: 14px; padding: 0;">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
</div>
@endif

<div class="adm-form-wrap">
    <!-- Header -->
    <div class="adm-form-header">
        <a href="{{ route('admin.dashboard') }}" class="adm-back-btn" title="Kembali ke Katalog">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div>
            <h2 style="font-size: 20px; font-weight: 800; color: #1e293b; margin: 0;">Tambah Produk Baru</h2>
            <p style="font-size: 12px; color: #64748b; margin: 2px 0 0 0;">
                Isi rincian informasi produk baru untuk dimasukkan ke dalam stok toko.
            </p>
        </div>
    </div>

    <!-- Layout Form 2 Kolom -->
    <form action="{{ route('cashier.product.store') }}" method="POST" enctype="multipart/form-data" class="adm-form-grid">
        @csrf

        <!-- KOTAK KIRI: Form Input -->
        <div class="adm-card-box">
            <div class="adm-inner-grid">
                <div class="adm-span-2">
                    <label for="prodName" class="adm-label">Nama Produk</label>
                    <input type="text" id="prodName" name="name" value="{{ old('name') }}"
                        placeholder="Contoh: Djarum Super 12" required class="adm-control">
                </div>

                <div>
                    <label for="prodCategory" class="adm-label">Kategori</label>
                    <select id="prodCategory" name="category_id" required class="adm-control">
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="prodStatus" class="adm-label">Status Ketersediaan</label>
                    <select id="prodStatus" name="is_available" required class="adm-control">
                        <option value="1" {{ old('is_available', '1') == '1' ? 'selected' : '' }}>Available (Tersedia)</option>
                        <option value="0" {{ old('is_available') == '0' ? 'selected' : '' }}>Not Available (Habis)</option>
                    </select>
                </div>

                <div>
                    <label for="purchasePrice" class="adm-label">Harga Beli / Modal (Rp)</label>
                    <input type="number" id="purchasePrice" name="purchase_price" value="{{ old('purchase_price') }}"
                        min="0" placeholder="Contoh: 25000" required oninput="updateMarginPreview()" class="adm-control">
                </div>

                <div>
                    <label for="sellingPrice" class="adm-label">Harga Jual (Rp)</label>
                    <input type="number" id="sellingPrice" name="selling_price" value="{{ old('selling_price') }}"
                        min="0" placeholder="Contoh: 28000" required oninput="updateMarginPreview()" class="adm-control">
                </div>

                <div class="adm-span-2">
                    <div class="adm-margin-box" id="marginPreviewBox">
                        <div>
                            <div style="font-size: 10px; font-weight: 700; color: #64748b; text-transform: uppercase;">Estimasi Laba per Unit</div>
                            <div id="marginProfitText" style="font-size: 13px; font-weight: 800; color: #16a34a; margin-top: 2px;">Rp 0</div>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-size: 10px; font-weight: 700; color: #64748b; text-transform: uppercase;">Margin</div>
                            <div id="marginPercentText" style="font-size: 13px; font-weight: 800; color: #0284c7; margin-top: 2px;">0%</div>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="prodStock" class="adm-label">Stok Awal</label>
                    <input type="number" id="prodStock" name="stock" value="{{ old('stock') }}"
                        min="0" placeholder="Contoh: 50" required class="adm-control">
                </div>

                <div>
                    <label for="imageInput" class="adm-label">Foto Produk (Opsional)</label>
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
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Produk
                </button>
            </div>
        </div>

        <!-- KOTAK KANAN: Pratinjau Foto Produk -->
        <div class="adm-card-box" style="padding: 16px; justify-content: flex-start; gap: 10px;">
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
                <img id="imagePreview" src="" alt="Preview Produk" style="display: none;">
                <div id="placeholderText" style="display: flex; flex-direction: column; align-items: center; color: #64748b; gap: 8px;">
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

    function updateMarginPreview() {
        const modal = Number(document.getElementById('purchasePrice')?.value || 0);
        const jual = Number(document.getElementById('sellingPrice')?.value || 0);
        const diff = jual - modal;
        const marginPct = modal > 0 ? ((diff / modal) * 100) : 0;

        const box = document.getElementById('marginPreviewBox');
        const profitEl = document.getElementById('marginProfitText');
        const pctEl = document.getElementById('marginPercentText');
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

    function dismissCreateToast(el) {
        if (!el || el.classList.contains('is-hiding')) return;
        el.classList.add('is-hiding');
        setTimeout(() => {
            if (el.parentElement) el.parentElement.removeChild(el);
        }, 260);
    }

    document.addEventListener('DOMContentLoaded', function () {
        updateMarginPreview();
        const toasts = document.querySelectorAll('#admCreateToastContainer .adm-toast-error');
        toasts.forEach(t => setTimeout(() => dismissCreateToast(t), 5000));
    });
</script>
@endsection