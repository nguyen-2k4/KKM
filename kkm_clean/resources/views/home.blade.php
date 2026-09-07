@extends('layouts.app')

@section('content')
<!-- MẪU 3: HERO BANNER SECTION (MODERN CLEAN BLUE & WHITE) -->
<section class="mau3-hero">
    <div class="container mau3-hero-container">
        <div class="mau3-hero-text">
            <span class="mau3-hero-tag">KKM COSMETICS</span>
            <h1 class="mau3-hero-title">Korean Beauty <br><span>For Your Skin</span></h1>
            <p class="mau3-hero-desc">Sản phẩm chính hãng từ Hàn Quốc. Cho làn da khỏe đẹp mỗi ngày.</p>
            <a href="{{ route('products') }}" class="btn-mau3-primary">SHOP NOW</a>
        </div>
        <div class="mau3-hero-img-box">
            <div class="mau3-hero-bg-circle"></div>
            @if(isset($newProducts[0]) && $newProducts[0]->image)
                <img src="{{ asset('images/' . $newProducts[0]->image) }}" alt="Korean Beauty Model" class="mau3-hero-img">
            @else
                <img src="{{ asset('images/kkm_prod_1.jpg') }}" alt="Korean Beauty Model" class="mau3-hero-img">
            @endif
        </div>
    </div>
</section>

<!-- MẪU 3: TRUST BADGES ROW -->
<section class="mau3-trust-bar">
    <div class="container">
        <div class="mau3-trust-grid">
            <div class="mau3-trust-item">
                <div class="mau3-trust-icon"><i class="fa-solid fa-shield-check"></i></div>
                <div class="mau3-trust-text">
                    <strong>100% AUTHENTIC</strong>
                    <span>Chính hãng 100%</span>
                </div>
            </div>
            <div class="mau3-trust-item">
                <div class="mau3-trust-icon"><i class="fa-solid fa-truck-fast"></i></div>
                <div class="mau3-trust-text">
                    <strong>FREE SHIPPING</strong>
                    <span>Đơn từ 500.000đ</span>
                </div>
            </div>
            <div class="mau3-trust-item">
                <div class="mau3-trust-icon"><i class="fa-solid fa-credit-card"></i></div>
                <div class="mau3-trust-text">
                    <strong>SECURE PAYMENT</strong>
                    <span>Thanh toán an toàn</span>
                </div>
            </div>
            <div class="mau3-trust-item">
                <div class="mau3-trust-icon"><i class="fa-solid fa-headset"></i></div>
                <div class="mau3-trust-text">
                    <strong>24/7 SUPPORT</strong>
                    <span>Hỗ trợ tận tình</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- MẪU 3: SHOP BY CATEGORY SECTION (CIRCULAR GRID) -->
<section class="mau3-section">
    <div class="container">
        <div class="mau3-section-head">
            <h2>SHOP BY CATEGORY</h2>
            <a href="{{ route('products') }}" class="mau3-view-all">View all &rarr;</a>
        </div>

        <div class="mau3-category-grid">
            <a href="{{ route('products', ['category' => 'skin-care']) }}" class="mau3-cat-card">
                <div class="mau3-cat-thumb">
                    <img src="{{ asset('images/kkm_prod_1.jpg') }}" alt="Skincare">
                </div>
                <span>Skincare</span>
            </a>

            <a href="{{ route('products', ['category' => 'makeup']) }}" class="mau3-cat-card">
                <div class="mau3-cat-thumb">
                    <img src="{{ asset('images/kkm_prod_2.jpg') }}" alt="Makeup">
                </div>
                <span>Makeup</span>
            </a>

            <a href="{{ route('products', ['category' => 'body-care']) }}" class="mau3-cat-card">
                <div class="mau3-cat-thumb">
                    <img src="{{ asset('images/kkm_prod_3.jpg') }}" alt="Body Care">
                </div>
                <span>Body Care</span>
            </a>

            <a href="{{ route('products', ['category' => 'hair-care']) }}" class="mau3-cat-card">
                <div class="mau3-cat-thumb">
                    <img src="{{ asset('images/kkm_prod_4.jpg') }}" alt="Hair Care">
                </div>
                <span>Hair Care</span>
            </a>

            <a href="{{ route('products', ['category' => 'perfume']) }}" class="mau3-cat-card">
                <div class="mau3-cat-thumb">
                    <img src="{{ asset('images/kkm_prod_5.jpg') }}" alt="Perfume">
                </div>
                <span>Perfume</span>
            </a>

            <a href="{{ route('products', ['category' => 'gift-set']) }}" class="mau3-cat-card">
                <div class="mau3-cat-thumb">
                    <img src="{{ asset('images/kkm_prod_6.jpg') }}" alt="Gift Set">
                </div>
                <span>Gift Set</span>
            </a>
        </div>
    </div>
</section>

<!-- MẪU 3: BEST SELLERS SECTION -->
<section class="mau3-section bg-light-blue">
    <div class="container">
        <div class="mau3-section-head">
            <h2>BEST SELLERS</h2>
            <a href="{{ route('products') }}" class="mau3-view-all">View all &rarr;</a>
        </div>

        <div class="mau3-product-grid">
            @forelse ($newProducts as $index => $product)
                <article class="mau3-prod-card">
                    <div class="mau3-prod-badges">
                        @if($index == 0)
                            <span class="mau3-badge badge-blue">BEST</span>
                        @elseif($product->old_price && $product->old_price > $product->price)
                            @php $disc = round((($product->old_price - $product->price)/$product->old_price)*100); @endphp
                            <span class="mau3-badge badge-red">-{{ $disc }}%</span>
                        @else
                            <span class="mau3-badge badge-light">NEW</span>
                        @endif
                    </div>

                    <a href="{{ route('product', ['id' => $product->id]) }}" class="mau3-prod-img-wrapper">
                        <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->name }}">
                    </a>

                    <div class="mau3-prod-info">
                        <span class="mau3-prod-brand">{{ $product->brand ?? 'KKM' }}</span>
                        <a href="{{ route('product', ['id' => $product->id]) }}" class="mau3-prod-title">{{ $product->name }}</a>

                        <div class="mau3-prod-price-row">
                            <span class="mau3-prod-price">{{ number_format($product->price, 0, ',', '.') }}đ</span>
                            @if($product->old_price && $product->old_price > $product->price)
                                <span class="mau3-prod-old-price">{{ number_format($product->old_price, 0, ',', '.') }}đ</span>
                            @endif
                        </div>

                        <div class="mau3-prod-rating">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <span>(112)</span>
                        </div>

                        <button class="mau3-add-cart-btn add-to-cart-btn"
                                data-id="{{ $product->id }}" 
                                data-name="{{ $product->name }}" 
                                data-price="{{ $product->price }}" 
                                data-image="{{ $product->image }}">
                            Thêm vào giỏ
                        </button>
                    </div>
                </article>
            @empty
                <p>Đang cập nhật danh sách sản phẩm bán chạy.</p>
            @endforelse
        </div>
    </div>
</section>

<!-- MẪU 3: SPECIAL OFFER BANNER -->
<section class="mau3-section">
    <div class="container">
        <div class="mau3-offer-banner">
            <div class="mau3-offer-content">
                <span class="mau3-offer-tag">SPECIAL OFFER</span>
                <h2 class="mau3-offer-title">UP TO 30% OFF</h2>
                <p class="mau3-offer-subtitle">For selected items</p>
                <a href="{{ route('products') }}" class="btn-mau3-primary">SHOP NOW</a>
            </div>
            <div class="mau3-offer-img">
                @if(isset($newProducts[1]) && $newProducts[1]->image)
                    <img src="{{ asset('images/' . $newProducts[1]->image) }}" alt="Special Offer">
                @else
                    <img src="{{ asset('images/kkm_prod_10.jpg') }}" alt="Special Offer">
                @endif
            </div>
        </div>
    </div>
</section>

<!-- MẪU 3: FOOTER PERKS ROW -->
<section class="mau3-perks-bar">
    <div class="container">
        <div class="mau3-perks-grid">
            <div class="mau3-perk-item">
                <i class="fa-regular fa-award"></i>
                <div class="mau3-perk-info">
                    <strong>PREMIUM BRANDS</strong>
                    <span>Đối tác chính thức</span>
                </div>
            </div>
            <div class="mau3-perk-item">
                <i class="fa-regular fa-arrows-rotate"></i>
                <div class="mau3-perk-info">
                    <strong>EASY RETURNS</strong>
                    <span>Trong 7 ngày</span>
                </div>
            </div>
            <div class="mau3-perk-item">
                <i class="fa-regular fa-heart"></i>
                <div class="mau3-perk-info">
                    <strong>MEMBER BENEFITS</strong>
                    <span>Ưu đãi hấp dẫn</span>
                </div>
            </div>
            <div class="mau3-perk-item">
                <i class="fa-regular fa-gift"></i>
                <div class="mau3-perk-info">
                    <strong>FREE GIFTS</strong>
                    <span>Cho đơn từ 1.000.000đ</span>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
