@extends('layouts.app')

@section('content')
<style>
.kkm-detail-wrap {
    max-width: 1280px;
    margin: 0 auto;
    padding: 32px 24px 80px;
}
.kkm-breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13.5px;
    color: var(--muted);
    margin-bottom: 28px;
}
.kkm-breadcrumb a {
    color: var(--muted);
    text-decoration: none;
}
.kkm-breadcrumb a:hover {
    color: var(--forest);
    text-decoration: underline;
}

/* 2 Cột Chi Tiết */
.kkm-detail-grid {
    display: grid;
    grid-template-columns: 1fr 1.15fr;
    gap: 48px;
    align-items: start;
    margin-bottom: 64px;
}
@media (max-width: 900px) {
    .kkm-detail-grid {
        grid-template-columns: 1fr;
        gap: 32px;
    }
}

/* Ảnh sản phẩm */
.kkm-detail-gallery {
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 28px;
    padding: 24px;
    box-shadow: 0 12px 35px rgba(37, 75, 56, 0.08);
    display: flex;
    align-items: center;
    justify-content: center;
}
.kkm-detail-gallery img {
    width: 100%;
    max-height: 520px;
    object-fit: contain;
    border-radius: 18px;
}

/* Thông tin chi tiết */
.kkm-detail-brand-badge {
    display: inline-block;
    padding: 4px 14px;
    border-radius: 9999px;
    background: var(--sage);
    color: var(--forest);
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    margin-bottom: 12px;
}
.kkm-detail-name {
    font-size: 32px;
    font-weight: 700;
    color: var(--ink);
    line-height: 1.25;
    margin-bottom: 12px;
}
.kkm-detail-rating {
    font-size: 14px;
    color: var(--olive);
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 20px;
}
.kkm-detail-price-box {
    display: flex;
    align-items: baseline;
    gap: 14px;
    padding: 16px 20px;
    background: var(--sage);
    border-radius: 16px;
    margin-bottom: 24px;
    width: fit-content;
}
.kkm-detail-current-price {
    font-size: 28px;
    font-weight: 800;
    color: var(--forest);
}
.kkm-detail-old-price {
    font-size: 16px;
    color: var(--muted);
    text-decoration: line-through;
}
.kkm-detail-desc {
    font-size: 15.5px;
    line-height: 1.7;
    color: #3f5546;
    margin-bottom: 28px;
}

/* Action: Quantity & Add to Cart */
.kkm-detail-action-row {
    display: flex;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 32px;
}
.kkm-detail-qty-picker {
    display: flex;
    align-items: center;
    border: 1.5px solid var(--border);
    border-radius: 9999px;
    background: #ffffff;
    padding: 4px;
}
.kkm-detail-qty-btn {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: transparent;
    border: none;
    color: var(--ink);
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.2s ease;
}
.kkm-detail-qty-btn:hover {
    background: var(--sage);
}
.kkm-detail-qty-input {
    width: 44px;
    text-align: center;
    font-weight: 700;
    font-size: 15px;
    border: none;
    outline: none;
    background: transparent;
}
.kkm-detail-btn-cart {
    flex: 1;
    min-width: 220px;
    padding: 14px 28px;
    border-radius: 9999px;
    background: var(--forest);
    color: #ffffff;
    border: none;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    transition: all 0.25s ease;
}
.kkm-detail-btn-cart:hover {
    background: var(--forest-hover);
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(37, 75, 56, 0.25);
}

/* Mini Trust Row */
.kkm-detail-trust-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    padding-top: 24px;
    border-top: 1px solid var(--border);
}
.kkm-detail-trust-item {
    font-size: 12.5px;
    color: var(--muted);
    display: flex;
    align-items: center;
    gap: 8px;
}
.kkm-detail-trust-item i {
    color: var(--olive);
    font-size: 16px;
}

/* Khối Thông Tin Bổ Sung */
.kkm-detail-extra-box {
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 24px;
    padding: 36px 32px;
    margin-bottom: 64px;
    box-shadow: 0 10px 25px rgba(37, 75, 56, 0.04);
}
.kkm-detail-tab-title {
    font-size: 20px;
    font-weight: 700;
    color: var(--forest);
    margin-bottom: 14px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.kkm-detail-tab-content {
    font-size: 15px;
    line-height: 1.7;
    color: #475c4c;
    margin-bottom: 32px;
}
</style>

<div class="kkm-detail-wrap">
    <!-- Breadcrumb -->
    <nav class="kkm-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Trang chủ</a>
        <span>/</span>
        <a href="{{ route('products') }}">Sản phẩm</a>
        <span>/</span>
        <span style="color:var(--ink); font-weight:600;">{{ $product->name }}</span>
    </nav>

    <!-- 2 Cột Main Layout -->
    <div class="kkm-detail-grid">
        <!-- Ảnh Lớn Sản Phẩm -->
        <div class="kkm-detail-gallery">
            @if($product->image)
                <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->name }}">
            @else
                <img src="{{ asset('images/kkm_prod_1.jpg') }}" alt="{{ $product->name }}">
            @endif
        </div>

        <!-- Thông Tin Sản Phẩm -->
        <div>
            @if($product->brand)
                <span class="kkm-detail-brand-badge">{{ $product->brand }}</span>
            @endif

            <h1 class="kkm-detail-name">{{ $product->name }}</h1>

            <div class="kkm-detail-rating">
                <span>★★★★★</span>
                <span>4.9 (Tuyển chọn được yêu thích)</span>
            </div>

            <div class="kkm-detail-price-box">
                <span class="kkm-detail-current-price">{{ number_format($product->price, 0, ',', '.') }} ₫</span>
                @if($product->old_price && $product->old_price > $product->price)
                    <span class="kkm-detail-old-price">{{ number_format($product->old_price, 0, ',', '.') }} ₫</span>
                @endif
            </div>

            <p class="kkm-detail-desc">
                {{ $product->description ?? 'Dòng mỹ phẩm cao cấp phân phối chính hãng từ Hàn Quốc, mang lại giải pháp chăm sóc làn da dịu nhẹ, sáng khỏe và an toàn.' }}
            </p>

            <!-- Bộ Chọn Số Lượng & Nút Thêm Giỏ Hàng -->
            <div class="kkm-detail-action-row">
                <div class="kkm-detail-qty-picker">
                    <button type="button" class="kkm-detail-qty-btn" id="detail-qty-minus">&minus;</button>
                    <input type="number" id="detail-qty-val" class="kkm-detail-qty-input" value="1" min="1" max="99">
                    <button type="button" class="kkm-detail-qty-btn" id="detail-qty-plus">&plus;</button>
                </div>

                <button type="button" class="kkm-detail-btn-cart" id="add-to-cart-detail-btn"
                    data-id="{{ $product->id }}"
                    data-name="{{ $product->name }}"
                    data-price="{{ $product->price }}"
                    data-image="{{ $product->image }}">
                    <i class="fa-solid fa-bag-shopping"></i> Thêm vào giỏ hàng
                </button>
            </div>

            <!-- Cam Kết Chất Lượng -->
            <div class="kkm-detail-trust-row">
                <div class="kkm-detail-trust-item">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>100% chính ngạch</span>
                </div>
                <div class="kkm-detail-trust-item">
                    <i class="fa-solid fa-truck"></i>
                    <span>Giao hàng toàn quốc</span>
                </div>
                <div class="kkm-detail-trust-item">
                    <i class="fa-solid fa-rotate-left"></i>
                    <span>Đổi trả trong 7 ngày</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Thành phần & Hướng dẫn sử dụng -->
    <div class="kkm-detail-extra-box">
        @if($product->ingredients)
            <h2 class="kkm-detail-tab-title"><i class="fa-solid fa-leaf"></i> Thành phần chính</h2>
            <div class="kkm-detail-tab-content">
                {{ $product->ingredients }}
            </div>
        @endif

        @if($product->usage_info)
            <h2 class="kkm-detail-tab-title"><i class="fa-solid fa-wand-magic-sparkles"></i> Hướng dẫn sử dụng</h2>
            <div class="kkm-detail-tab-content" style="margin-bottom:0;">
                {{ $product->usage_info }}
            </div>
        @else
            <h2 class="kkm-detail-tab-title"><i class="fa-solid fa-wand-magic-sparkles"></i> Hướng dẫn sử dụng</h2>
            <p class="kkm-detail-tab-content" style="margin-bottom:0;">
                Làm sạch da, lấy một lượng vừa đủ thoa đều lên mặt hoặc vùng da cần dưỡng, vỗ nhẹ để tinh chất thẩm thấu sâu. Sử dụng đều đặn sáng và tối.
            </p>
        @endif
    </div>

    <!-- Sản phẩm liên quan -->
    @if(isset($related) && $related->isNotEmpty())
    <div>
        <div class="kkm-section-header" style="margin-bottom:24px;">
            <p class="kkm-section-kicker">GỢI Ý THÊM</p>
            <h2 class="kkm-section-title">Sản phẩm liên quan</h2>
        </div>

        <div class="kkm-prod-grid">
            @foreach($related as $rel)
            <article class="kkm-prod-card" data-product-id="{{ $rel->id }}">
                <div class="kkm-prod-thumb-wrap">
                    <a href="{{ route('product', ['id' => $rel->id]) }}" style="display:block; width:100%; height:100%;">
                        @if($rel->image)
                            <img src="{{ asset('images/' . $rel->image) }}" alt="{{ $rel->name }}" class="kkm-prod-thumb" loading="lazy">
                        @else
                            <img src="{{ asset('images/kkm_prod_1.jpg') }}" alt="{{ $rel->name }}" class="kkm-prod-thumb" loading="lazy">
                        @endif
                    </a>
                </div>

                <div class="kkm-prod-info">
                    <p class="kkm-prod-rating">★★★★★ 4.9</p>
                    <a href="{{ route('product', ['id' => $rel->id]) }}" class="kkm-prod-title" title="{{ $rel->name }}">
                        {{ $rel->name }}
                    </a>
                    <p class="kkm-prod-desc">{{ $rel->description ?? '' }}</p>

                    <div class="kkm-prod-price-row">
                        <span class="kkm-prod-price">{{ number_format($rel->price, 0, ',', '.') }} ₫</span>
                    </div>

                    <button type="button" class="kkm-prod-add-btn add-to-cart-btn"
                        data-id="{{ $rel->id }}"
                        data-name="{{ $rel->name }}"
                        data-price="{{ $rel->price }}"
                        data-image="{{ $rel->image }}">
                        <i class="fa-solid fa-plus" style="font-size:12px"></i> Thêm vào giỏ
                    </button>
                </div>
            </article>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const minusBtn = document.getElementById('detail-qty-minus');
    const plusBtn = document.getElementById('detail-qty-plus');
    const qtyInput = document.getElementById('detail-qty-val');

    if (minusBtn && plusBtn && qtyInput) {
        minusBtn.addEventListener('click', () => {
            let val = parseInt(qtyInput.value) || 1;
            if (val > 1) qtyInput.value = val - 1;
        });
        plusBtn.addEventListener('click', () => {
            let val = parseInt(qtyInput.value) || 1;
            qtyInput.value = val + 1;
        });
    }
});
</script>
@endpush
