@extends('layouts.customer')

@section('title', 'Katalog Produk Tersedia - MADUSIS')

@section('styles')
<style>
    /* Standar modern (Firefox & browser pendukung CSS Scrollbar) */
    * {
        scrollbar-width: thin; /* Membuat scrollbar lebih tipis */
        scrollbar-color: #1c2a3a transparent; /* thumb (primary) | track */
    }

    *:hover {
        scrollbar-color: #2c425c rgba(15, 23, 42, 0.04);
    }

    /* Chrome, Edge, Opera, Safari (WebKit) */
    ::-webkit-scrollbar {
        width: 6px;   /* Ketebalan scrollbar vertikal */
        height: 6px;  /* Ketebalan scrollbar horizontal */
    }

    ::-webkit-scrollbar-track {
        background: transparent;
        border-radius: 999px;
    }

    ::-webkit-scrollbar-thumb {
        background: rgba(2, 132, 199, 0.5); /* Warna primary agak lembut saat idle */
        border-radius: 999px;
        transition: background 0.2s ease;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: var(--accent, #0284c7); /* Warna primary penuh saat di-hover/di-drag */
    }

    ::-webkit-scrollbar-corner {
        background: transparent;
    }
    .catalog-page {
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    /* Header Banner Katalog */
    .catalog-hero {
        background: linear-gradient(125deg, #1c2a3a 0%, #0f3d5e 55%, #0284c7 100%);
        color: #ffffff;
        border-radius: var(--radius-lg);
        padding: 24px 26px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        box-shadow: 0 12px 28px rgba(28, 42, 58, 0.14);
    }

    .catalog-hero-title {
        font-size: 20px;
        font-weight: 700;
        line-height: 1.3;
        margin-bottom: 6px;
    }

    .catalog-hero-desc {
        font-size: 13px;
        color: rgba(255, 255, 255, 0.86);
        line-height: 1.5;
        max-width: 620px;
    }

    .catalog-counter-pill {
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.24);
        backdrop-filter: blur(8px);
        padding: 10px 16px;
        border-radius: 14px;
        text-align: right;
        min-width: 145px;
    }

    .catalog-counter-pill .label {
        font-size: 11px;
        color: rgba(255, 255, 255, 0.78);
        display: block;
    }

    .catalog-counter-pill .value {
        font-size: 18px;
        font-weight: 800;
        color: #ffffff;
    }

    /* Filter & Search Bar */
    .catalog-toolbar {
        background: var(--surface);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 14px 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
        box-shadow: var(--shadow-sm);
    }

    .category-pills {
        display: flex;
        align-items: center;
        gap: 8px;
        overflow-x: auto;
        scrollbar-width: none;
        padding-bottom: 2px;
        max-width: 100%;
    }

    .category-pills::-webkit-scrollbar {
        display: none;
    }

    .cat-pill {
        padding: 8px 15px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        color: var(--ink-secondary);
        background: #f1f5f9;
        border: 1px solid transparent;
        white-space: nowrap;
        cursor: pointer;
        transition: all 0.18s ease;
    }

    .cat-pill:hover {
        background: #e2e8f0;
        color: var(--ink-primary);
    }

    .cat-pill.active {
        background: var(--navy);
        color: #ffffff;
        box-shadow: 0 4px 10px rgba(28, 42, 58, 0.2);
    }

    .search-box {
        display: flex;
        align-items: center;
        gap: 8px;
        flex: 0 1 320px;
    }

    .search-input-wrap {
        position: relative;
        flex: 1;
    }

    .search-input-wrap i.fa-magnifying-glass {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--ink-muted);
        font-size: 12.5px;
        pointer-events: none;
    }

    .search-input {
        width: 100%;
        padding: 9px 34px 9px 36px;
        border-radius: 999px;
        border: 1px solid #cbd5e1;
        background: var(--surface-muted);
        color: var(--ink-primary);
        font-size: 12.5px;
        outline: none;
        transition: border-color 0.18s ease, background 0.18s ease, box-shadow 0.18s ease;
    }

    .search-input:focus {
        background: #ffffff;
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
    }

    .btn-clear-search {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        border: none;
        background: transparent;
        color: var(--ink-muted);
        cursor: pointer;
        font-size: 12px;
        padding: 2px 4px;
        display: none;
        align-items: center;
        justify-content: center;
    }

    .btn-clear-search.visible {
        display: inline-flex;
    }

    .btn-clear-search:hover {
        color: var(--ink-primary);
    }

    .btn-reset {
        background: #f1f5f9;
        color: var(--ink-secondary);
        border: none;
        padding: 9px 13px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
        cursor: pointer;
        transition: background 0.18s ease, color 0.18s ease;
    }

    .btn-reset:hover {
        background: #e2e8f0;
        color: var(--ink-primary);
    }

    /* Product Grid */
    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(225px, 1fr));
        gap: 18px;
    }

    .product-card {
        background: var(--surface);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        box-shadow: var(--shadow-sm);
        opacity: 1;
        transform: translateY(0) scale(1);
        transition: opacity 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
    }

    .product-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 22px rgba(15, 23, 42, 0.08);
    }

    .product-card.is-hidden {
        display: none;
    }

    .product-card.is-entering {
        opacity: 0;
        transform: translateY(6px) scale(0.985);
    }

    .product-thumb {
        position: relative;
        width: 100%;
        aspect-ratio: 4 / 3;
        background: #f1f5f9;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .product-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .product-placeholder {
        color: #94a3b8;
        font-size: 32px;
    }

    .stock-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background: rgba(220, 252, 231, 0.95);
        color: var(--success);
        font-size: 10.5px;
        font-weight: 700;
        padding: 4px 9px;
        border-radius: 999px;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
    }

    .product-body {
        padding: 14px 15px 15px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 12px;
        flex: 1;
    }

    .product-cat {
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: var(--accent-dark);
        margin-bottom: 4px;
        display: block;
    }

    .product-name {
        font-size: 14px;
        font-weight: 700;
        color: var(--ink-primary);
        line-height: 1.35;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .product-footer {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 8px;
        padding-top: 10px;
        border-top: 1px solid #f1f5f9;
    }

    .product-price {
        font-size: 15px;
        font-weight: 800;
        color: var(--navy);
    }

    .product-stock-text {
        font-size: 11.5px;
        font-weight: 600;
        color: var(--ink-muted);
        white-space: nowrap;
    }

    .empty-state {
        grid-column: 1 / -1;
        background: var(--surface);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 48px 20px;
        text-align: center;
        color: var(--ink-muted);
        display: none;
    }

    .empty-state.visible {
        display: block;
    }

    .empty-state i {
        font-size: 38px;
        color: #cbd5e1;
        margin-bottom: 12px;
        display: block;
    }

    .empty-state h3 {
        font-size: 15px;
        font-weight: 700;
        color: var(--ink-primary);
        margin-bottom: 4px;
    }

    .empty-state p {
        font-size: 12.5px;
    }

    @media (max-width: 768px) {
        .catalog-page {
            gap: 12px;
        }

        .catalog-hero {
            padding: 18px 18px;
            border-radius: 16px;
        }

        .catalog-hero-title {
            font-size: 17px;
        }

        .catalog-hero-desc {
            font-size: 12px;
        }

        .catalog-counter-pill {
            width: 100%;
            text-align: left;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 9px 14px;
        }

        /* display: contents agar category-pills ikut scroll normal
           sementara search-box tetap sticky di bawah top-navbar */
        .catalog-toolbar {
            display: contents;
        }

        .category-pills {
            background: var(--surface);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 10px 12px;
            box-shadow: var(--shadow-sm);
        }

        .search-box {
            position: sticky;
            top: 56px;
            z-index: 45;
            flex: none;
            width: 100%;
            background: rgba(244, 247, 251, 0.94);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            padding: 8px 0;
            margin: -2px 0;
            border-bottom: 1px solid rgba(15, 23, 42, 0.06);
        }

        .search-input {
            background: #ffffff;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
        }

        .btn-reset {
            background: #ffffff;
            border: 1px solid #cbd5e1;
        }

        .product-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .product-body {
            padding: 11px 12px 12px;
            gap: 10px;
        }

        .product-name {
            font-size: 13px;
        }

        .product-price {
            font-size: 13.5px;
        }

        .product-footer {
            flex-direction: column;
            align-items: flex-start;
            gap: 2px;
            padding-top: 8px;
        }
    }
</style>
@endsection

@section('content')
<div class="catalog-page" data-initial-category="{{ (string) ($categoryId ?? '') }}">
    <section class="catalog-hero">
        <div>
            <h1 class="catalog-hero-title">Katalog Produk Tersedia</h1>
            <p class="catalog-hero-desc">
                Daftar produk yang sedang tersedia dan siap dibeli di toko MADUSIS. Pantau ketersediaan stok dan harga terbaru sebelum datang ke kasir.
            </p>
        </div>
        <div class="catalog-counter-pill">
            <span class="label">Produk Tersedia</span>
            <span class="value" id="visibleProductCount">{{ $products->count() }} Item</span>
        </div>
    </section>

    <section class="catalog-toolbar">
        <div class="category-pills" role="tablist" aria-label="Filter Kategori Produk">
            <button type="button"
                    class="cat-pill {{ empty($categoryId) ? 'active' : '' }}"
                    data-category=""
                    aria-selected="{{ empty($categoryId) ? 'true' : 'false' }}">
                Semua
            </button>

            @foreach($categories as $cat)
                <button type="button"
                        class="cat-pill {{ (string) $categoryId === (string) $cat->id ? 'active' : '' }}"
                        data-category="{{ $cat->id }}"
                        aria-selected="{{ (string) $categoryId === (string) $cat->id ? 'true' : 'false' }}">
                    {{ $cat->name }}
                </button>
            @endforeach
        </div>

        <form method="GET" action="{{ route('customer.catalog') }}" class="search-box" id="catalogFilterForm" onsubmit="return false;">
            <div class="search-input-wrap">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text"
                       id="liveSearchInput"
                       name="search"
                       value="{{ $search ?? '' }}"
                       placeholder="Ketik nama produk untuk mencari..."
                       class="search-input"
                       autocomplete="off"
                       aria-label="Cari nama produk">
                <button type="button" id="clearSearchBtn" class="btn-clear-search" title="Hapus pencarian" aria-label="Hapus pencarian">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <button type="button" id="resetFilterBtn" class="btn-reset" title="Reset filter">
                Reset
            </button>
        </form>
    </section>

    <section class="product-grid" id="productGrid">
        @forelse($products as $prod)
            <article class="product-card"
                     data-category="{{ $prod->category_id }}"
                     data-name="{{ mb_strtolower($prod->name) }}"
                     data-category-name="{{ mb_strtolower(optional($prod->category)->name ?? '') }}">
                <div class="product-thumb">
                    @if(!empty($prod->image))
                        <img src="{{ asset($prod->image) }}" alt="{{ $prod->name }}" loading="lazy">
                    @else
                        <i class="fa-solid fa-box product-placeholder"></i>
                    @endif
                    <span class="stock-badge">Tersedia</span>
                </div>

                <div class="product-body">
                    <div>
                        <span class="product-cat">{{ optional($prod->category)->name ?? 'Umum' }}</span>
                        <h2 class="product-name" title="{{ $prod->name }}">{{ $prod->name }}</h2>
                    </div>

                    <div class="product-footer">
                        <span class="product-price">Rp {{ number_format($prod->selling_price, 0, ',', '.') }}</span>
                        <span class="product-stock-text">Stok: {{ $prod->stock }}</span>
                    </div>
                </div>
            </article>
        @empty
        @endforelse

        <div class="empty-state {{ $products->isEmpty() ? 'visible' : '' }}" id="emptyCatalogState">
            <i class="fa-solid fa-box-open"></i>
            <h3>Produk Tidak Ditemukan</h3>
            <p id="emptyCatalogDesc">
                {{ $products->isEmpty() ? 'Belum ada produk tersedia yang siap ditampilkan saat ini.' : 'Tidak ada produk yang cocok dengan kata kunci atau kategori yang dipilih.' }}
            </p>
        </div>
    </section>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('liveSearchInput');
    const clearSearchBtn = document.getElementById('clearSearchBtn');
    const resetFilterBtn = document.getElementById('resetFilterBtn');
    const categoryButtons = Array.from(document.querySelectorAll('.cat-pill'));
    const productCards = Array.from(document.querySelectorAll('.product-card'));
    const emptyState = document.getElementById('emptyCatalogState');
    const emptyDesc = document.getElementById('emptyCatalogDesc');
    const countBadge = document.getElementById('visibleProductCount');

    const catalogPage = document.querySelector('.catalog-page');
    let activeCategory = catalogPage ? String(catalogPage.dataset.initialCategory || '') : '';

    function syncUrlState(keyword, category) {
        const url = new URL(window.location.href);
        if (category) {
            url.searchParams.set('category', category);
        } else {
            url.searchParams.delete('category');
        }

        if (keyword) {
            url.searchParams.set('search', keyword);
        } else {
            url.searchParams.delete('search');
        }

        window.history.replaceState({}, '', url.toString());
    }

    function applyCatalogFilters(animate = true) {
        const keyword = (searchInput.value || '').trim().toLowerCase();
        let visibleCount = 0;

        clearSearchBtn.classList.toggle('visible', searchInput.value.length > 0);

        productCards.forEach((card) => {
            const cardCat = String(card.dataset.category || '');
            const cardName = String(card.dataset.name || '');
            const cardCatName = String(card.dataset.categoryName || '');

            const matchesCategory = !activeCategory || cardCat === activeCategory;
            const matchesKeyword = !keyword || cardName.includes(keyword) || cardCatName.includes(keyword);
            const shouldShow = matchesCategory && matchesKeyword;

            if (shouldShow) {
                visibleCount++;
                const wasHidden = card.classList.contains('is-hidden');
                card.classList.remove('is-hidden');

                if (animate && wasHidden) {
                    card.classList.add('is-entering');
                    requestAnimationFrame(() => {
                        requestAnimationFrame(() => {
                            card.classList.remove('is-entering');
                        });
                    });
                } else {
                    card.classList.remove('is-entering');
                }
            } else {
                card.classList.add('is-hidden');
                card.classList.remove('is-entering');
            }
        });

        if (countBadge) {
            countBadge.textContent = `${visibleCount} Item`;
        }

        if (emptyState) {
            const hasAnyProducts = productCards.length > 0;
            emptyState.classList.toggle('visible', visibleCount === 0);

            if (emptyDesc) {
                if (!hasAnyProducts) {
                    emptyDesc.textContent = 'Belum ada produk tersedia yang siap ditampilkan saat ini.';
                } else if (keyword || activeCategory) {
                    emptyDesc.textContent = 'Tidak ada produk yang cocok dengan kata kunci atau kategori yang dipilih.';
                } else {
                    emptyDesc.textContent = 'Belum ada produk tersedia yang siap ditampilkan saat ini.';
                }
            }
        }

        syncUrlState((searchInput.value || '').trim(), activeCategory);
    }

    categoryButtons.forEach((btn) => {
        btn.addEventListener('click', function () {
            activeCategory = String(this.dataset.category || '');

            categoryButtons.forEach((item) => {
                const isSelected = item === this;
                item.classList.toggle('active', isSelected);
                item.setAttribute('aria-selected', isSelected ? 'true' : 'false');
            });

            this.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            applyCatalogFilters(true);
        });
    });

    searchInput.addEventListener('input', function () {
        applyCatalogFilters(true);
    });

    clearSearchBtn.addEventListener('click', function () {
        searchInput.value = '';
        searchInput.focus();
        applyCatalogFilters(true);
    });

    resetFilterBtn.addEventListener('click', function () {
        searchInput.value = '';
        activeCategory = '';

        categoryButtons.forEach((item) => {
            const isAll = String(item.dataset.category || '') === '';
            item.classList.toggle('active', isAll);
            item.setAttribute('aria-selected', isAll ? 'true' : 'false');
        });

        applyCatalogFilters(true);
    });

    applyCatalogFilters(false);
});
</script>
@endsection