@extends('layouts.app')

@section('content')
<style>
.products-layout-wrapper {
    max-width: 1280px;
    margin: 0 auto;
    padding: 30px 20px 60px;
}

/* Page Title Section */
.products-header-banner {
    margin-bottom: 24px;
}
.products-header-banner h1 {
    font-size: 28px;
    font-weight: 800;
    color: var(--text-main);
    margin-bottom: 8px;
}
.products-header-banner p {
    color: var(--text-muted);
    font-size: 14px;
    line-height: 1.6;
}

/* Layout 2 Cột */
.products-main-grid {
    display: grid;
    grid-template-columns: 260px 1fr;
    gap: 24px;
    align-items: start;
}
@media (max-width: 991px) {
    .products-main-grid {
        grid-template-columns: 1fr;
    }
}

/* Sidebar Bên Trái - Bộ Lọc */
.sidebar-filter-card {
    background: #fff;
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 20px;
    box-shadow: var(--shadow-sm);
}
.sidebar-title {
    font-size: 15px;
    font-weight: 700;
    color: var(--primary-color);
    padding-bottom: 12px;
    margin-bottom: 16px;
    border-bottom: 2px solid var(--secondary-color);
    display: flex;
    align-items: center;
    gap: 8px;
}
.filter-group-heading {
    font-size: 14px;
    font-weight: 700;
    color: var(--text-main);
    margin: 16px 0 10px;
}
.filter-category-list {
    list-style: none;
    padding: 0;
    margin: 0 0 20px;
}
.filter-category-item {
    margin-bottom: 6px;
}
.filter-category-link {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 8px 12px;
    border-radius: 8px;
    color: var(--text-main);
    text-decoration: none;
    font-size: 13.5px;
    font-weight: 500;
    transition: var(--transition-fast);
}
.filter-category-link:hover, .filter-category-link.active {
    background: var(--secondary-color);
    color: var(--primary-color);
    font-weight: 700;
}

/* Thương hiệu Grid Logo */
.brand-grid-select {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
    margin-bottom: 20px;
}
.brand-chip-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 8px 6px;
    border: 1px solid var(--border-color);
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    color: var(--text-muted);
    text-decoration: none;
    text-align: center;
    background: #fafcfb;
    transition: var(--transition-fast);
}
.brand-chip-btn:hover, .brand-chip-btn.active {
    border-color: var(--primary-color);
    color: var(--primary-color);
    background: #fff;
    box-shadow: 0 2px 8px rgba(88,139,131,0.12);
}

/* Lọc mức giá */
.price-filter-box {
    background: #f9fbf9;
    border: 1px solid var(--border-color);
    border-radius: 10px;
    padding: 14px;
    margin-top: 10px;
}
.price-inputs {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 12px;
}
.price-input-field {
    width: 100%;
    padding: 6px 8px;
    border: 1px solid var(--border-color);
    border-radius: 6px;
    font-size: 12px;
    text-align: center;
}
.btn-apply-filter {
    width: 100%;
    padding: 9px;
    background: var(--primary-color);
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: var(--transition-fast);
}
.btn-apply-filter:hover {
    background: var(--primary-dark);
}

/* Thanh Sắp Xếp Trên Cùng (Top Sorting Bar) */
.top-sorting-bar {
    background: #fff;
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 8px;
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 24px;
    overflow-x: auto;
}
.sort-label {
    font-size: 13.5px;
    font-weight: 700;
    color: var(--text-muted);
    padding: 0 12px;
    white-space: nowrap;
}
.sort-tab-btn {
    padding: 8px 18px;
    border: 1px solid transparent;
    border-radius: 8px;
    background: transparent;
    color: var(--text-main);
    font-size: 13.5px;
    font-weight: 600;
    text-decoration: none;
    white-space: nowrap;
    cursor: pointer;
    transition: var(--transition-fast);
}
.sort-tab-btn:hover {
    background: #f0f7f4;
}
.sort-tab-btn.active {
    background: var(--secondary-color);
    color: var(--primary-color);
    border-color: var(--primary-light);
    font-weight: 700;
}
.sort-dropdown-select {
    padding: 7px 12px;
    border: 1px solid var(--border-color);
    border-radius: 8px;
    font-size: 13.5px;
    font-weight: 600;
    color: var(--text-main);
    background: #fff;
    cursor: pointer;
    margin-left: auto;
}

/* Lưới Sản Phẩm Modern Card */
.products-grid-list {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
}
@media (max-width: 1100px) {
    .products-grid-list { grid-template-columns: repeat(3, 1fr); }
}
@media (max-width: 768px) {
    .products-grid-list { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 480px) {
    .products-grid-list { grid-template-columns: 1fr; }
}

.product-item-card {
    background: #fff;
    border: 1px solid var(--border-color);
    border-radius: 12px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    transition: var(--transition);
    position: relative;
}
.product-item-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-md);
    border-color: var(--primary-light);
}
.product-img-holder {
    width: 100%;
    aspect-ratio: 1/1;
    overflow: hidden;
    background: #fafcfb;
    position: relative;
}
.product-img-holder img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}
.product-item-card:hover .product-img-holder img {
    transform: scale(1.06);
}
.product-body-info {
    padding: 14px;
    display: flex;
    flex-direction: column;
    flex: 1;
}
.product-brand-tag {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    color: var(--primary-color);
    letter-spacing: 0.5px;
    margin-bottom: 4px;
}
.product-title-name {
    font-size: 13.5px;
    font-weight: 600;
    color: var(--text-main);
    text-decoration: none;
    line-height: 1.4;
    height: 38px;
    overflow: hidden;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    margin-bottom: 10px;
}
.product-title-name:hover {
    color: var(--primary-color);
}
.product-price-row {
    display: flex;
    align-items: baseline;
    gap: 8px;
    margin-top: auto;
    margin-bottom: 12px;
}
.current-price {
    font-size: 16px;
    font-weight: 800;
    color: var(--color-error);
}
.old-price-text {
    font-size: 12px;
    color: var(--text-muted);
    text-decoration: line-through;
}
.btn-card-add-cart {
    width: 100%;
    padding: 9px;
    background: var(--secondary-color);
    color: var(--primary-color);
    border: 1px solid var(--accent-light);
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: var(--transition-fast);
}
.btn-card-add-cart:hover {
    background: var(--primary-color);
    color: #fff;
    border-color: var(--primary-color);
}
</style>

<div class="products-layout-wrapper">
    <!-- Header Banner -->
    <div class="products-header-banner">
        <h1>Danh Sách Sản Phẩm Mỹ Phẩm</h1>
        <p>Mỹ phẩm chính hãng Hàn Quốc từ các thương hiệu hàng đầu: Wecure, Pink Rosa, Rubato...</p>
    </div>

    <!-- 2 Cột Main Layout -->
    <div class="products-main-grid">
        <!-- Sidebar Bên Trái (Lọc theo danh mục & thương hiệu & giá) -->
        <aside class="sidebar-filter-card">
            <div class="sidebar-title">
                <i class="fa-solid fa-list-ul"></i> Danh sách sản phẩm
            </div>

            <!-- Loại Sản Phẩm -->
            <div class="filter-group-heading">Loại sản phẩm</div>
            <ul class="filter-category-list">
                @php
                    $categories = [
                        '' => 'Tất cả sản phẩm',
                        'skin-care' => 'Skincare / Chăm sóc da',
                        'body-care' => 'Body Care / Dưỡng thể',
                        'hair-care' => 'Hair Care / Chăm sóc tóc',
                        'perfume' => 'Perfume / Nước hoa',
                        'supplement' => 'Thực phẩm bổ sung',
                    ];
                    $currentCat = request('category', '');
                    $currentBrand = request('brand', '');
                    $currentSort = request('sort', 'relevant');
                @endphp

                @foreach($categories as $catKey => $catLabel)
                    <li class="filter-category-item">
                        <a href="{{ route('products', array_merge(request()->except('category', 'page'), $catKey ? ['category' => $catKey] : [])) }}"
                           class="filter-category-link {{ $currentCat === $catKey ? 'active' : '' }}">
                            <span>{{ $catLabel }}</span>
                            <i class="fa-solid fa-chevron-right" style="font-size: 10px;"></i>
                        </a>
                    </li>
                @endforeach
            </ul>

            <!-- Lựa Chọn Hãng / Thương Hiệu -->
            <div class="filter-group-heading">Lựa chọn hãng</div>
            <div class="brand-grid-select">
                @foreach(['Wecure', 'Pink Rosa', 'Rubato', 'Innisfree', 'Laneige', 'COSRX'] as $b)
                    <a href="{{ route('products', array_merge(request()->except('brand', 'page'), $currentBrand === $b ? [] : ['brand' => $b])) }}"
                       class="brand-chip-btn {{ $currentBrand === $b ? 'active' : '' }}">
                        {{ $b }}
                    </a>
                @endforeach
            </div>

            <!-- Mức Giá -->
            <div class="filter-group-heading">Mức giá</div>
            <form method="get" action="{{ route('products') }}">
                @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                @if(request('brand')) <input type="hidden" name="brand" value="{{ request('brand') }}"> @endif
                @if(request('q')) <input type="hidden" name="q" value="{{ request('q') }}"> @endif
                @if(request('sort')) <input type="hidden" name="sort" value="{{ request('sort') }}"> @endif

                <div class="price-filter-box">
                    <div class="price-inputs">
                        <input type="number" name="min_price" class="price-input-field" placeholder="Từ" value="{{ request('min_price') }}">
                        <span style="color:var(--text-muted);">-</span>
                        <input type="number" name="max_price" class="price-input-field" placeholder="Đến" value="{{ request('max_price') }}">
                    </div>
                    <button type="submit" class="btn-apply-filter">ÁP DỤNG</button>
                </div>
            </form>
        </aside>

        <!-- Cột Phải: Thanh Sắp Xếp & Lưới Sản Phẩm -->
        <div>
            <!-- Top Sorting Bar -->
            <div class="top-sorting-bar">
                <span class="sort-label">Sắp xếp theo</span>

                <a href="{{ route('products', array_merge(request()->all(), ['sort' => 'relevant'])) }}"
                   class="sort-tab-btn {{ $currentSort === 'relevant' ? 'active' : '' }}">
                   Liên quan
                </a>

                <a href="{{ route('products', array_merge(request()->all(), ['sort' => 'newest'])) }}"
                   class="sort-tab-btn {{ $currentSort === 'newest' ? 'active' : '' }}">
                   Mới nhất
                </a>

                <a href="{{ route('products', array_merge(request()->all(), ['sort' => 'hot'])) }}"
                   class="sort-tab-btn {{ $currentSort === 'hot' ? 'active' : '' }}">
                   Bán chạy / Hot
                </a>

                <select class="sort-dropdown-select" onchange="location = this.value;">
                    <option value="{{ route('products', array_merge(request()->all(), ['sort' => 'price_asc'])) }}" @selected($currentSort === 'price_asc')>Giá: Thấp đến Cao</option>
                    <option value="{{ route('products', array_merge(request()->all(), ['sort' => 'price_desc'])) }}" @selected($currentSort === 'price_desc')>Giá: Cao đến Thấp</option>
                </select>
            </div>

            <!-- Product Grid List -->
            <div class="products-grid-list">
                @forelse($products as $product)
                    <article class="product-item-card">
                        <a href="{{ route('product', ['id' => $product->id]) }}" class="product-img-holder">
                            <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->name }}" loading="lazy">
                        </a>
                        <div class="product-body-info">
                            <span class="product-brand-tag">{{ $product->brand }}</span>
                            <a href="{{ route('product', ['id' => $product->id]) }}" class="product-title-name">
                                {{ $product->name }}
                            </a>
                            <div class="product-price-row">
                                <span class="current-price">{{ number_format($product->price, 0, ',', '.') }}đ</span>
                                @if($product->old_price)
                                    <span class="old-price-text">{{ number_format($product->old_price, 0, ',', '.') }}đ</span>
                                @endif
                            </div>
                            <button class="btn-card-add-cart add-to-cart-btn"
                                    data-id="{{ $product->id }}"
                                    data-name="{{ $product->name }}"
                                    data-price="{{ $product->price }}"
                                    data-image="{{ $product->image }}">
                                <i class="fa-solid fa-cart-shopping" style="margin-right: 4px;"></i> Thêm vào giỏ
                            </button>
                        </div>
                    </article>
                @empty
                    <div style="grid-column: 1 / -1; background:#fff; border:1px solid var(--border-color); border-radius:12px; padding: 50px 20px; text-align:center; color: var(--text-muted);">
                        <i class="fa-solid fa-box-open" style="font-size: 48px; color: var(--primary-color); margin-bottom: 15px; display:block;"></i>
                        <h3 style="font-size: 18px; color: var(--text-main); margin-bottom: 8px;">Không tìm thấy sản phẩm phù hợp</h3>
                        <p style="font-size: 14px;">Vui lòng thử chọn danh mục hoặc bộ lọc khác.</p>
                    </div>
                @endforelse
            </div>

            <!-- Phân Trang -->
            <div class="products-pagination" style="margin-top: 30px;">
                {{ $products->withQueryString()->links('pagination.custom') }}
            </div>
        </div>
    </div>
</div>
@endsection

