@extends('layouts.app')

@section('content')
<style>
.kkm-prod-page-wrap {
    max-width: 1280px;
    margin: 0 auto;
    padding: 36px 24px 72px;
}

/* Page Header Banner */
.kkm-prod-banner {
    background: var(--sage);
    border-radius: 24px;
    padding: 36px 32px;
    margin-bottom: 32px;
    border: 1px solid var(--border);
    position: relative;
    overflow: hidden;
}
.kkm-prod-banner h1 {
    font-size: 32px;
    font-weight: 700;
    color: var(--ink);
    margin-bottom: 8px;
}
.kkm-prod-banner p {
    color: #475c4c;
    font-size: 15.5px;
    max-width: 650px;
    line-height: 1.6;
}

/* Layout 2 Cột */
.kkm-prod-main-grid {
    display: grid;
    grid-template-columns: 270px 1fr;
    gap: 28px;
    align-items: start;
}
@media (max-width: 991px) {
    .kkm-prod-main-grid {
        grid-template-columns: 1fr;
    }
}

/* Sidebar Filter Card */
.kkm-sidebar-card {
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 24px 20px;
    box-shadow: 0 10px 25px rgba(37, 75, 56, 0.05);
}
.kkm-sidebar-heading {
    font-size: 16px;
    font-weight: 700;
    color: var(--forest);
    padding-bottom: 12px;
    margin-bottom: 18px;
    border-bottom: 1.5px solid var(--sage);
    display: flex;
    align-items: center;
    gap: 8px;
}
.kkm-filter-group-title {
    font-size: 14px;
    font-weight: 700;
    color: var(--ink);
    margin: 20px 0 12px;
}
.kkm-filter-cat-list {
    list-style: none;
    padding: 0;
    margin: 0 0 20px;
}
.kkm-filter-cat-item {
    margin-bottom: 6px;
}
.kkm-filter-cat-link {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 9px 14px;
    border-radius: 9999px;
    color: var(--ink);
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.2s ease;
}
.kkm-filter-cat-link:hover {
    background: var(--sage);
    color: var(--forest);
}
.kkm-filter-cat-link.active {
    background: var(--forest);
    color: #ffffff !important;
    font-weight: 600;
}

/* Brand Pills */
.kkm-brand-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 24px;
}
.kkm-brand-chip {
    padding: 6px 14px;
    border-radius: 9999px;
    border: 1px solid var(--border);
    background: #ffffff;
    color: var(--ink);
    font-size: 13px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s ease;
}
.kkm-brand-chip:hover {
    border-color: var(--forest);
    color: var(--forest);
}
.kkm-brand-chip.active {
    background: var(--forest);
    border-color: var(--forest);
    color: #ffffff;
    font-weight: 600;
}

/* Price Filter Form */
.kkm-price-inputs {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 12px;
}
.kkm-price-field {
    width: 100%;
    padding: 8px 12px;
    border-radius: 9999px;
    border: 1px solid var(--border);
    background: #ffffff;
    font-size: 13.5px;
    outline: none;
}
.kkm-price-field:focus {
    border-color: var(--forest);
}
.kkm-btn-apply-price {
    width: 100%;
    padding: 9px 16px;
    background: var(--forest);
    color: #ffffff;
    border-radius: 9999px;
    border: none;
    font-size: 13.5px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
}
.kkm-btn-apply-price:hover {
    background: var(--forest-hover);
}

/* Top Sorting Toolbar */
.kkm-sort-toolbar {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 12px 18px;
    margin-bottom: 24px;
}
.kkm-sort-label {
    font-size: 13.5px;
    font-weight: 600;
    color: var(--muted);
    margin-right: 6px;
}
.kkm-sort-chip {
    padding: 7px 16px;
    border-radius: 9999px;
    border: 1px solid transparent;
    background: transparent;
    color: var(--ink);
    font-size: 13.5px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s ease;
}
.kkm-sort-chip:hover {
    background: var(--sage);
    color: var(--forest);
}
.kkm-sort-chip.active {
    background: var(--forest);
    color: #ffffff;
    font-weight: 600;
}
.kkm-sort-select {
    margin-left: auto;
    padding: 8px 14px;
    border-radius: 9999px;
    border: 1px solid var(--border);
    background: #ffffff;
    font-size: 13.5px;
    font-weight: 500;
    color: var(--ink);
    outline: none;
    cursor: pointer;
}
.kkm-sort-select:focus {
    border-color: var(--forest);
}
</style>

<div class="kkm-prod-page-wrap">
    <!-- Header Banner -->
    <div class="kkm-prod-banner">
        <p class="kkm-section-kicker">DANH MỤC SẢN PHẨM</p>
        <h1>Tuyển chọn mỹ phẩm KKM</h1>
        <p>Mỹ phẩm chính hãng Hàn Quốc từ các thương hiệu hàng đầu: Wecure, Pink Rosa, Rubato, COSRX... Nuôi dưỡng làn da sáng khỏe tự nhiên.</p>
    </div>

    <!-- 2 Cột Main Layout -->
    <div class="kkm-prod-main-grid">
        <!-- Sidebar Bên Trái: Bộ Lọc -->
        <aside class="kkm-sidebar-card">
            <div class="kkm-sidebar-heading">
                <i class="fa-solid fa-sliders"></i> Bộ lọc sản phẩm
            </div>

            <!-- Loại Sản Phẩm -->
            <div class="kkm-filter-group-title">Danh mục sản phẩm</div>
            <ul class="kkm-filter-cat-list">
                @php
                    $categories = [
                        '' => 'Tất cả sản phẩm',
                        'skin-care' => 'Chăm sóc da (Skincare)',
                        'makeup' => 'Trang điểm (Makeup)',
                        'lip' => 'Son môi (Lip Care)',
                        'body-care' => 'Dưỡng thể (Body Care)',
                        'hair-care' => 'Chăm sóc tóc (Hair Care)',
                        'perfume' => 'Nước hoa (Perfume)',
                        'supplement' => 'Thực phẩm bổ sung',
                    ];
                    $currentCat = request('category', '');
                    $currentBrand = request('brand', '');
                    $currentSort = request('sort', 'relevant');
                @endphp

                @foreach($categories as $catKey => $catLabel)
                    <li class="kkm-filter-cat-item">
                        <a href="{{ route('products', array_merge(request()->except('category', 'page'), $catKey ? ['category' => $catKey] : [])) }}"
                           class="kkm-filter-cat-link {{ $currentCat === $catKey ? 'active' : '' }}">
                            <span>{{ $catLabel }}</span>
                            <i class="fa-solid fa-chevron-right" style="font-size: 10px;"></i>
                        </a>
                    </li>
                @endforeach
            </ul>

            <!-- Lựa Chọn Thương Hiệu -->
            <div class="kkm-filter-group-title">Thương hiệu</div>
            <div class="kkm-brand-grid">
                @foreach(['Wecure', 'Pink Rosa', 'Rubato', 'Innisfree', 'Laneige', 'COSRX', 'Anua'] as $b)
                    <a href="{{ route('products', array_merge(request()->except('brand', 'page'), $currentBrand === $b ? [] : ['brand' => $b])) }}"
                       class="kkm-brand-chip {{ $currentBrand === $b ? 'active' : '' }}">
                        {{ $b }}
                    </a>
                @endforeach
            </div>

            <!-- Mức Giá -->
            <div class="kkm-filter-group-title">Khoảng giá (VNĐ)</div>
            <form method="get" action="{{ route('products') }}">
                @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                @if(request('brand')) <input type="hidden" name="brand" value="{{ request('brand') }}"> @endif
                @if(request('q')) <input type="hidden" name="q" value="{{ request('q') }}"> @endif
                @if(request('sort')) <input type="hidden" name="sort" value="{{ request('sort') }}"> @endif

                <div class="kkm-price-inputs">
                    <input type="number" name="min_price" class="kkm-price-field" placeholder="Từ" value="{{ request('min_price') }}">
                    <span style="color:var(--muted);">-</span>
                    <input type="number" name="max_price" class="kkm-price-field" placeholder="Đến" value="{{ request('max_price') }}">
                </div>
                <button type="submit" class="kkm-btn-apply-price">Áp dụng lọc giá</button>
            </form>
        </aside>

        <!-- Cột Phải: Toolbar Sắp Xếp & Lưới Sản Phẩm -->
        <div>
            <!-- Top Sorting Toolbar -->
            <div class="kkm-sort-toolbar">
                <span class="kkm-sort-label">Sắp xếp:</span>

                <a href="{{ route('products', array_merge(request()->all(), ['sort' => 'relevant'])) }}"
                   class="kkm-sort-chip {{ $currentSort === 'relevant' ? 'active' : '' }}">
                   Liên quan
                </a>

                <a href="{{ route('products', array_merge(request()->all(), ['sort' => 'newest'])) }}"
                   class="kkm-sort-chip {{ $currentSort === 'newest' ? 'active' : '' }}">
                   Mới nhất
                </a>

                <a href="{{ route('products', array_merge(request()->all(), ['sort' => 'hot'])) }}"
                   class="kkm-sort-chip {{ $currentSort === 'hot' ? 'active' : '' }}">
                   Bán chạy
                </a>

                <select class="kkm-sort-select" onchange="location = this.value;">
                    <option value="{{ route('products', array_merge(request()->all(), ['sort' => 'price_asc'])) }}" @selected($currentSort === 'price_asc')>Giá: Thấp đến Cao</option>
                    <option value="{{ route('products', array_merge(request()->all(), ['sort' => 'price_desc'])) }}" @selected($currentSort === 'price_desc')>Giá: Cao đến Thấp</option>
                </select>
            </div>

            <!-- Product Grid List theo phong cách mới -->
            <div class="kkm-prod-grid" style="grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));">
                @forelse($products as $product)
                    <article class="kkm-prod-card" data-product-id="{{ $product->id }}">
                        <div class="kkm-prod-thumb-wrap">
                            <a href="{{ route('product', ['id' => $product->id]) }}" style="display:block; width:100%; height:100%;">
                                @if($product->image)
                                    <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->name }}" class="kkm-prod-thumb" loading="lazy">
                                @else
                                    <img src="{{ asset('images/kkm_prod_1.jpg') }}" alt="{{ $product->name }}" class="kkm-prod-thumb" loading="lazy">
                                @endif
                            </a>

                            @if($product->is_hot)
                                <span class="kkm-prod-badge">Bán chạy</span>
                            @elseif($product->is_new)
                                <span class="kkm-prod-badge badge-new">Mới</span>
                            @endif
                        </div>

                        <div class="kkm-prod-info">
                            <p class="kkm-prod-rating">★★★★★ 4.9</p>
                            <a href="{{ route('product', ['id' => $product->id]) }}" class="kkm-prod-title" title="{{ $product->name }}">
                                {{ $product->name }}
                            </a>
                            <p class="kkm-prod-desc">
                                {{ $product->description ?? 'Chiết xuất từ thiên nhiên lành tính, an toàn và hiệu quả cho da.' }}
                            </p>

                            <div class="kkm-prod-price-row">
                                <span class="kkm-prod-price">{{ number_format($product->price, 0, ',', '.') }} ₫</span>
                                @if($product->old_price && $product->old_price > $product->price)
                                    <span class="kkm-prod-old-price">{{ number_format($product->old_price, 0, ',', '.') }} ₫</span>
                                @endif
                            </div>

                            <button type="button" class="kkm-prod-add-btn add-to-cart-btn"
                                data-id="{{ $product->id }}"
                                data-name="{{ $product->name }}"
                                data-price="{{ $product->price }}"
                                data-image="{{ $product->image }}">
                                <i class="fa-solid fa-plus" style="font-size:12px"></i> Thêm vào giỏ
                            </button>
                        </div>
                    </article>
                @empty
                    <div style="grid-column: 1 / -1; background:var(--card-bg); border:1px solid var(--border); border-radius:20px; padding: 60px 24px; text-align:center;">
                        <i class="fa-solid fa-box-open" style="font-size: 48px; color: var(--olive); margin-bottom: 16px; display:block;"></i>
                        <h3 style="font-size: 19px; color: var(--ink); margin-bottom: 8px; font-weight:700;">Không tìm thấy sản phẩm phù hợp</h3>
                        <p style="font-size: 14.5px; color: var(--muted); max-width:400px; margin:0 auto 20px;">Vui lòng thử chọn danh mục hoặc điều chỉnh bộ lọc tìm kiếm khác.</p>
                        <a href="{{ route('products') }}" class="pill-btn-forest" style="font-size:13.5px; padding:10px 24px;">Xóa bộ lọc</a>
                    </div>
                @endforelse
            </div>

            <!-- Phân Trang -->
            <div style="margin-top: 36px; display:flex; justify-content:center;">
                {{ $products->withQueryString()->links('pagination.custom') }}
            </div>
        </div>
    </div>
</div>
@endsection
