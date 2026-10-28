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

<!-- SECTION BLOG & BÍ QUYẾT LÀM ĐẸP (CAROUSEL) -->
<section id="home-blog-journal" class="kkm-section home-blog-section">
    <div class="kkm-section-header">
        <div>
            <p class="kkm-section-kicker"><i class="fa-solid fa-sparkles"></i> KKM BEAUTY JOURNAL</p>
            <h2 class="kkm-section-title">Bí quyết & Xu hướng làm đẹp</h2>
        </div>
        <div class="home-blog-header-right">
            <a href="{{ route('blog') }}" class="home-blog-view-all">
                Xem tất cả bài viết <i class="fa-solid fa-arrow-right"></i>
            </a>
            <div class="home-blog-nav-btns">
                <button type="button" class="home-blog-nav-btn prev" id="blogCarouselPrev" aria-label="Bài trước">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>
                <button type="button" class="home-blog-nav-btn next" id="blogCarouselNext" aria-label="Bài tiếp theo">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </div>

    @if(!empty($featuredBlogPosts) && $featuredBlogPosts->isNotEmpty())
        <div class="home-blog-carousel-wrapper" id="homeBlogCarousel">
            <div class="home-blog-carousel-track" id="homeBlogTrack">
                @foreach($featuredBlogPosts as $index => $bPost)
                    <article class="home-blog-card" data-index="{{ $index }}">
                        <a href="{{ route('blog.show', $bPost->slug) }}" class="home-blog-thumb-wrap">
                            <img src="{{ \App\Services\BlogService::getImageUrl($bPost->thumbnail ?? null) }}" 
                                 alt="{{ $bPost->title }}" 
                                 loading="lazy" 
                                 class="home-blog-thumb-img">
                            <span class="home-blog-category-tag">
                                <i class="fa-solid fa-tag"></i> {{ $bPost->category ?? 'Làm Đẹp' }}
                            </span>
                            <span class="home-blog-read-badge">
                                <i class="fa-regular fa-clock"></i> {{ $bPost->read_time ?? '5 phút đọc' }}
                            </span>
                        </a>

                        <div class="home-blog-body">
                            <div class="home-blog-meta-top">
                                <span class="home-blog-date">
                                    <i class="fa-regular fa-calendar"></i> {{ date('d/m/Y', strtotime($bPost->published_at ?? now())) }}
                                </span>
                                <span class="home-blog-views">
                                    <i class="fa-regular fa-eye"></i> {{ number_format($bPost->views ?? 0) }} lượt xem
                                </span>
                            </div>

                            <h3 class="home-blog-title">
                                <a href="{{ route('blog.show', $bPost->slug) }}" title="{{ $bPost->title }}">
                                    {{ $bPost->title }}
                                </a>
                            </h3>

                            <p class="home-blog-excerpt">
                                {{ Str::limit(strip_tags($bPost->excerpt ?? $bPost->content ?? ''), 115) }}
                            </p>

                            <div class="home-blog-footer">
                                <div class="home-blog-author">
                                    <img src="{{ $bPost->author_avatar ?? 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150&auto=format&fit=crop&q=80' }}" 
                                         alt="{{ $bPost->author ?? 'Tác giả KKM' }}" 
                                         class="home-blog-author-avatar">
                                    <span class="home-blog-author-name">{{ $bPost->author ?? 'KKM Specialist' }}</span>
                                </div>
                                <a href="{{ route('blog.show', $bPost->slug) }}" class="home-blog-read-more">
                                    Đọc bài <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- Dots Indicator -->
            <div class="home-blog-dots" id="homeBlogDots"></div>
        </div>
    @else
        <div class="home-blog-empty">
            <p>Đang cập nhật các bài viết làm đẹp mới nhất.</p>
        </div>
    @endif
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const track = document.getElementById('homeBlogTrack');
    const carouselWrapper = document.getElementById('homeBlogCarousel');
    const prevBtn = document.getElementById('blogCarouselPrev');
    const nextBtn = document.getElementById('blogCarouselNext');
    const dotsContainer = document.getElementById('homeBlogDots');

    if (!track || !carouselWrapper) return;

    const cards = Array.from(track.querySelectorAll('.home-blog-card'));
    const totalCards = cards.length;
    if (totalCards === 0) return;

    let currentIndex = 0;
    let itemsPerView = window.innerWidth < 768 ? 1 : 2;
    let isPaused = false;
    let autoPlayTimer = null;

    function getCardWidth() {
        if (cards.length === 0) return 0;
        const card = cards[0];
        const style = window.getComputedStyle(track);
        const gap = parseFloat(style.columnGap || style.gap) || 24;
        return card.offsetWidth + gap;
    }

    function updateDots() {
        if (!dotsContainer) return;
        dotsContainer.innerHTML = '';
        const maxIndex = Math.max(0, totalCards - itemsPerView);
        for (let i = 0; i <= maxIndex; i++) {
            const dot = document.createElement('button');
            dot.className = 'home-blog-dot' + (i === currentIndex ? ' active' : '');
            dot.setAttribute('type', 'button');
            dot.setAttribute('aria-label', 'Chuyển đến bài ' + (i + 1));
            dot.addEventListener('click', () => {
                goToSlide(i);
                resetTimer();
            });
            dotsContainer.appendChild(dot);
        }
    }

    function goToSlide(index) {
        itemsPerView = window.innerWidth < 768 ? 1 : 2;
        const maxIndex = Math.max(0, totalCards - itemsPerView);
        if (index > maxIndex) {
            currentIndex = 0;
        } else if (index < 0) {
            currentIndex = maxIndex;
        } else {
            currentIndex = index;
        }

        const moveAmount = currentIndex * getCardWidth();
        track.style.transform = `translateX(-${moveAmount}px)`;

        if (dotsContainer) {
            const dots = dotsContainer.querySelectorAll('.home-blog-dot');
            dots.forEach((dot, idx) => {
                dot.classList.toggle('active', idx === currentIndex);
            });
        }
    }

    function nextSlide() {
        itemsPerView = window.innerWidth < 768 ? 1 : 2;
        const maxIndex = Math.max(0, totalCards - itemsPerView);
        if (currentIndex >= maxIndex) {
            goToSlide(0);
        } else {
            goToSlide(currentIndex + 1);
        }
    }

    function prevSlide() {
        itemsPerView = window.innerWidth < 768 ? 1 : 2;
        const maxIndex = Math.max(0, totalCards - itemsPerView);
        if (currentIndex <= 0) {
            goToSlide(maxIndex);
        } else {
            goToSlide(currentIndex - 1);
        }
    }

    if (nextBtn) nextBtn.addEventListener('click', () => { nextSlide(); resetTimer(); });
    if (prevBtn) prevBtn.addEventListener('click', () => { prevSlide(); resetTimer(); });

    function startTimer() {
        if (autoPlayTimer) clearInterval(autoPlayTimer);
        autoPlayTimer = setInterval(() => {
            if (!isPaused) {
                nextSlide();
            }
        }, 5000);
    }

    function resetTimer() {
        clearInterval(autoPlayTimer);
        startTimer();
    }

    carouselWrapper.addEventListener('mouseenter', () => { isPaused = true; });
    carouselWrapper.addEventListener('mouseleave', () => { isPaused = false; });

    let touchStartX = 0;
    let touchEndX = 0;

    carouselWrapper.addEventListener('touchstart', (e) => {
        isPaused = true;
        touchStartX = e.changedTouches[0].screenX;
    }, { passive: true });

    carouselWrapper.addEventListener('touchend', (e) => {
        isPaused = false;
        touchEndX = e.changedTouches[0].screenX;
        const threshold = 40;
        if (touchStartX - touchEndX > threshold) {
            nextSlide();
        } else if (touchEndX - touchStartX > threshold) {
            prevSlide();
        }
        resetTimer();
    }, { passive: true });

    window.addEventListener('resize', () => {
        itemsPerView = window.innerWidth < 768 ? 1 : 2;
        updateDots();
        goToSlide(currentIndex);
    });

    updateDots();
    startTimer();
});
</script>
@endpush