@extends('layouts.app')

@section('content')
<!-- HERO SECTION — ĐẸP THEO CÁCH CỦA BẠN -->
<section class="kkm-hero">
    <div class="kkm-hero-container">
        <div class="rise">
            <p class="kkm-hero-eyebrow">VẺ ĐẸP RẤT RIÊNG CỦA BẠN</p>
            <h1 class="kkm-hero-title">Đẹp theo cách<br>của bạn</h1>
            <p class="kkm-hero-desc">
                Khám phá mỹ phẩm chăm sóc da và trang điểm KKM — những lựa chọn tinh tế từ Hàn Quốc để bạn tỏa sáng tự nhiên, lành tính và trọn vẹn nhất mỗi ngày.
            </p>
            <div style="display:flex; gap:16px; align-items:center; flex-wrap:wrap;">
                <a href="{{ route('products') }}" class="pill-btn-forest">
                    Khám phá sản phẩm <i class="fa-solid fa-arrow-right" style="font-size:13px"></i>
                </a>
                <a href="{{ route('about') }}" class="pill-btn-outline">
                    Về KKM
                </a>
            </div>
        </div>
        <div class="rise kkm-hero-image-wrap" style="animation-delay: 0.12s;">
            <div class="kkm-hero-decor-circle"></div>
            @if(isset($newProducts[0]) && $newProducts[0]->image)
                <img src="{{ asset('images/' . $newProducts[0]->image) }}" alt="KKM Korean Cosmetics Hero" class="kkm-hero-img">
            @else
                <img src="{{ asset('images/kkm_prod_1.jpg') }}" alt="KKM Korean Cosmetics Hero" class="kkm-hero-img">
            @endif
        </div>
    </div>
</section>

<!-- SECTION BỘ SƯU TẬP — CHỌN ĐIỀU BẠN YÊU -->
<section id="collections" class="kkm-section">
    <div class="kkm-section-header">
        <p class="kkm-section-kicker">KHÁM PHÁ KKM</p>
        <div style="display:flex; justify-content:space-between; align-items:flex-end;">
            <h2 class="kkm-section-title">Chọn điều bạn yêu</h2>
            <a href="{{ route('products') }}" style="color:var(--forest); font-weight:600; font-size:14px; text-decoration:none;">
                Xem tất cả danh mục &rarr;
            </a>
        </div>
    </div>

    <div class="kkm-cat-grid">
        <a href="{{ route('products', ['category' => 'skin-care']) }}" class="kkm-cat-card">
            <div class="kkm-cat-thumb">
                <img src="{{ asset('images/kkm_prod_1.jpg') }}" alt="Chăm sóc da Skincare" loading="lazy">
            </div>
            <span class="kkm-cat-name">Chăm sóc da</span>
        </a>

        <a href="{{ route('products', ['category' => 'makeup']) }}" class="kkm-cat-card">
            <div class="kkm-cat-thumb">
                <img src="{{ asset('images/kkm_prod_2.jpg') }}" alt="Trang điểm Makeup" loading="lazy">
            </div>
            <span class="kkm-cat-name">Trang điểm</span>
        </a>

        <a href="{{ route('products', ['category' => 'lip']) }}" class="kkm-cat-card">
            <div class="kkm-cat-thumb">
                <img src="{{ asset('images/kkm_prod_3.jpg') }}" alt="Son môi Lip Care" loading="lazy">
            </div>
            <span class="kkm-cat-name">Son môi</span>
        </a>

        <a href="{{ route('products', ['category' => 'perfume']) }}" class="kkm-cat-card">
            <div class="kkm-cat-thumb">
                <img src="{{ asset('images/kkm_prod_5.jpg') }}" alt="Nước hoa Perfume" loading="lazy">
            </div>
            <span class="kkm-cat-name">Nước hoa</span>
        </a>
    </div>
</section>

<!-- SECTION SẢN PHẨM NỔI BẬT — TUYỂN CHỌN DÀNH CHO BẠN -->
<section id="products" style="background:#f0f4eb; padding:64px 24px;">
    <div style="max-width:1280px; margin:0 auto;">
        <div class="kkm-section-header" style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:16px;">
            <div>
                <p class="kkm-section-kicker">TUYỂN CHỌN DÀNH CHO BẠN</p>
                <h2 class="kkm-section-title">Sản phẩm nổi bật</h2>
            </div>
            <div style="display:flex; gap:12px; align-items:center;">
                <a href="{{ route('products') }}" class="pill-btn-outline" style="background:#fff; font-size:13.5px;">
                    Xem trọn bộ sưu tập <i class="fa-solid fa-arrow-right" style="font-size:11px"></i>
                </a>
            </div>
        </div>

        <div class="kkm-prod-grid">
            @php
                $displayProducts = $hotProducts->isNotEmpty() ? $hotProducts : $newProducts;
            @endphp

            @forelse($displayProducts as $prod)
            <article class="kkm-prod-card" data-product-id="{{ $prod->id }}">
                <div class="kkm-prod-thumb-wrap">
                    @if($prod->image)
                        <img src="{{ asset('images/' . $prod->image) }}" alt="{{ $prod->name }}" class="kkm-prod-thumb" loading="lazy">
                    @else
                        <img src="{{ asset('images/kkm_prod_1.jpg') }}" alt="{{ $prod->name }}" class="kkm-prod-thumb" loading="lazy">
                    @endif

                    @if($prod->is_hot)
                        <span class="kkm-prod-badge">Bán chạy</span>
                    @elseif($prod->is_new)
                        <span class="kkm-prod-badge badge-new">Mới</span>
                    @endif
                </div>

                <div class="kkm-prod-info">
                    <p class="kkm-prod-rating">★★★★★ 4.9</p>
                    <a href="{{ route('product', ['id' => $prod->id]) }}" class="kkm-prod-title" title="{{ $prod->name }}">
                        {{ $prod->name }}
                    </a>
                    <p class="kkm-prod-desc">
                        {{ $prod->description ?? 'Tinh chất dưỡng da tự nhiên từ Hàn Quốc, dịu nhẹ và rạng rỡ.' }}
                    </p>

                    <div class="kkm-prod-price-row">
                        <span class="kkm-prod-price">{{ number_format($prod->price, 0, ',', '.') }} ₫</span>
                        @if($prod->old_price && $prod->old_price > $prod->price)
                            <span class="kkm-prod-old-price">{{ number_format($prod->old_price, 0, ',', '.') }} ₫</span>
                        @endif
                    </div>

                    <button type="button" class="kkm-prod-add-btn add-to-cart-btn"
                        data-id="{{ $prod->id }}"
                        data-name="{{ $prod->name }}"
                        data-price="{{ $prod->price }}"
                        data-image="{{ $prod->image }}">
                        <i class="fa-solid fa-plus" style="font-size:12px"></i> Thêm vào giỏ
                    </button>
                </div>
            </article>
            @empty
            <div style="grid-column: 1 / -1; text-align:center; padding: 48px; background:var(--card-bg); border-radius:20px; border:1px solid var(--border);">
                <p style="color:var(--muted); font-size:16px;">Đang cập nhật sản phẩm nổi bật.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- SECTION VÌ SAO CHỌN KKM? -->
<section id="about" class="kkm-trust-section">
    <div style="text-align:center; margin-bottom:36px;">
        <p class="kkm-section-kicker">GIÁ TRỊ CỦA CHÚNG TÔI</p>
        <h2 class="kkm-section-title">Vì sao chọn KKM?</h2>
    </div>

    <div class="kkm-trust-grid">
        <div class="kkm-trust-card">
            <div class="kkm-trust-icon"><i class="fa-solid fa-certificate"></i></div>
            <h3 class="kkm-trust-title">Sản phẩm chính hãng</h3>
            <p class="kkm-trust-sub">100% nhập khẩu chính ngạch từ các thương hiệu uy tín Hàn Quốc, có giấy kiểm nghiệm rõ ràng.</p>
        </div>

        <div class="kkm-trust-card">
            <div class="kkm-trust-icon"><i class="fa-solid fa-truck-fast"></i></div>
            <h3 class="kkm-trust-title">Giao hàng nhanh</h3>
            <p class="kkm-trust-sub">Vận chuyển nhanh chóng toàn quốc, đóng gói chỉn chu bảo quản sản phẩm an toàn tối đa.</p>
        </div>

        <div class="kkm-trust-card">
            <div class="kkm-trust-icon"><i class="fa-solid fa-arrows-rotate"></i></div>
            <h3 class="kkm-trust-title">Đổi trả dễ dàng</h3>
            <p class="kkm-trust-sub">Hỗ trợ đổi trả linh hoạt trong vòng 7 ngày nếu có lỗi từ nhà sản xuất hoặc kích ứng da.</p>
        </div>

        <div class="kkm-trust-card">
            <div class="kkm-trust-icon"><i class="fa-solid fa-hand-holding-heart"></i></div>
            <h3 class="kkm-trust-title">Tư vấn tận tâm</h3>
            <p class="kkm-trust-sub">Đội ngũ am hiểu chuyên sâu sẵn sàng gợi ý chu trình dưỡng da chuẩn xác dành riêng cho bạn.</p>
        </div>
    </div>
</section>

<!-- SECTION ƯU ĐÃI DÀNH RIÊNG CHO BẠN -->
<section class="kkm-offer-banner">
    <div style="max-width:800px; margin:0 auto;">
        <h2 class="kkm-offer-title">Ưu đãi dành riêng cho bạn</h2>
        <p class="kkm-offer-desc">
            Muốn tìm hiểu các dòng sản phẩm phù hợp nhất với làn da của bạn và nhận mã giảm giá đặc quyền? Hãy kết nối ngay cùng đội ngũ KKM.
        </p>
        <a href="mailto:hello@kkm.example?subject=Tu%20van%20uu%20dai%20KKM" class="pill-btn-forest">
            <i class="fa-regular fa-envelope"></i> Liên hệ nhận tư vấn ưu đãi
        </a>
        <p style="font-size:12px; color:var(--muted); margin-top:14px;">
            Hệ thống hỗ trợ 24/7 qua email và các kênh mạng xã hội chính thức của KKM.
        </p>
    </div>
</section>
@endsection