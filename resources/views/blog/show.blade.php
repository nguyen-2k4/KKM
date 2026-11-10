@extends('layouts.app')

@section('content')
<div class="blog-detail-page">
    <!-- Breadcrumb Navigation -->
    <div class="blog-breadcrumb-wrapper">
        <div class="container">
            <nav class="blog-breadcrumb">
                <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> Trang chủ</a>
                <span class="sep">/</span>
                <a href="{{ route('blog') }}">Blog Làm Đẹp</a>
                <span class="sep">/</span>
                <a href="{{ route('blog', ['category' => $post->category]) }}">{{ $post->category }}</a>
                <span class="sep">/</span>
                <span class="current">{{ Str::limit($post->title, 40) }}</span>
            </nav>
        </div>
    </div>

    <!-- Article Header -->
    <section class="blog-article-header">
        <div class="container">
            <div class="header-inner">
                <div class="blog-badge-group">
                    <span class="blog-category-badge">{{ $post->category }}</span>
                    <span class="blog-read-badge"><i class="fa-regular fa-clock"></i> {{ $post->read_time }}</span>
                    <span class="blog-views-badge"><i class="fa-regular fa-eye"></i> {{ number_format($post->views) }} lượt xem</span>
                </div>

                <h1 class="blog-detail-title">{{ $post->title }}</h1>

                <div class="blog-author-bar">
                    <div class="author-details">
                        <img src="{{ \App\Services\BlogService::cleanUrl($post->author_avatar ?? null, 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150&auto=format&fit=crop&q=80') }}" 
                             alt="{{ $post->author }}" class="author-avatar-lg">
                        <div class="author-meta">
                            <span class="name">{{ $post->author }}</span>
                            <span class="date">Đăng ngày {{ date('d/m/Y', strtotime($post->published_at ?? now())) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content Container with Two Columns -->
    <div class="container blog-detail-layout">
        <!-- Left Column: Rich Article Body with Continuous Images & Infinite Scroll -->
        <article class="blog-main-content">
            <!-- Initial Current Article Block -->
            <div class="continuous-article-block" 
                 data-slug="{{ $post->slug }}" 
                 data-title="{{ $post->title }} | KKM Beauty Journal" 
                 data-url="{{ route('blog.show', $post->slug) }}">
                
                <!-- Article Body Content -->
                <div class="blog-body-html">
                    {!! $post->content !!}
                </div>

                <!-- Tags Footer -->
                <div class="blog-content-footer">
                    <div class="blog-tags-list">
                        <span class="tags-title"><i class="fa-solid fa-tags"></i> Từ khóa:</span>
                        <a href="{{ route('blog', ['q' => 'skincare']) }}" class="tag-pill">#skincare</a>
                        <a href="{{ route('blog', ['q' => 'mỹ phẩm Hàn Quốc']) }}" class="tag-pill">#myphamhanquoc</a>
                        <a href="{{ route('blog', ['q' => 'phục hồi da']) }}" class="tag-pill">#phuchoida</a>
                        <a href="{{ route('blog', ['q' => 'kem dưỡng']) }}" class="tag-pill">#kemduong</a>
                    </div>
                </div>

                <!-- Author Bio Card -->
                <div class="author-bio-card">
                    <img src="{{ \App\Services\BlogService::cleanUrl($post->author_avatar ?? null, 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150&auto=format&fit=crop&q=80') }}" 
                         alt="{{ $post->author }}" class="bio-avatar">
                    <div class="bio-info">
                        <h4>Về tác giả: {{ $post->author }}</h4>
                        <p>Chuyên gia nghiên cứu và phát triển giải pháp chăm sóc da liễu tại KKM Cosmetics. Đam mê chia sẻ những kiến thức mỹ phẩm khoa học, giúp phụ nữ Việt Nam tự tin sở hữu làn da căng bóng và khỏe mạnh chuẩn Hàn.</p>
                    </div>
                </div>

                <!-- Bottom Navigation Buttons -->
                <div class="blog-bottom-nav">
                    <a href="{{ route('blog') }}" class="btn-secondary">
                        <i class="fa-solid fa-arrow-left"></i> Quay lại danh sách bài viết
                    </a>
                    <a href="{{ route('products') }}" class="btn-primary">
                        Xem cửa hàng mỹ phẩm KKM <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- Dynamic Container for Continuously Loaded Articles -->
            <div id="infinite-scroll-container"></div>

            <!-- Loading Spinner State -->
            <div id="infinite-scroll-loader" class="infinite-scroll-loader" style="display:none;">
                <div class="kkm-spinner"></div>
                <span>Đang kết nối bài viết tiếp theo...</span>
            </div>

            <!-- Sentinel for IntersectionObserver trigger -->
            <div id="infinite-scroll-sentinel" class="infinite-scroll-sentinel" data-next-slug="{{ $post->slug }}"></div>

            <!-- Manual Load Trigger to preserve footer accessibility after 3 continuous articles -->
            <div id="infinite-scroll-manual" class="infinite-scroll-manual" style="display:none;">
                <button type="button" id="btnLoadNextArticle" class="btn-load-next-article">
                    <i class="fa-solid fa-arrow-down"></i> Tải bài viết tiếp theo
                </button>
            </div>
        </article>

        <!-- Right Column: Sticky Sidebar with Recommendations -->
        <aside class="blog-detail-sidebar">
            <div class="sidebar-sticky-inner">
                <!-- Widget 1: Gợi ý các bài blog khác -->
                <div class="sidebar-widget">
                    <div class="widget-header">
                        <i class="fa-solid fa-newspaper"></i>
                        <h4>Gợi Ý Bài Viết Khác</h4>
                    </div>
                    <div class="widget-posts-list">
                        @foreach($recommendedPosts as $recPost)
                            <a href="{{ route('blog.show', $recPost->slug) }}" class="widget-post-item">
                                <div class="widget-post-img">
                                    <img src="{{ \App\Services\BlogService::getImageUrl($recPost->thumbnail) }}" alt="{{ $recPost->title }}" loading="lazy">
                                </div>
                                <div class="widget-post-info">
                                    <span class="widget-post-cat">{{ $recPost->category }}</span>
                                    <h5 class="widget-post-title">{{ $recPost->title }}</h5>
                                    <div class="widget-post-meta">
                                        <span><i class="fa-regular fa-calendar"></i> {{ date('d/m/Y', strtotime($recPost->published_at ?? now())) }}</span>
                                        <span><i class="fa-regular fa-clock"></i> {{ $recPost->read_time }}</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                    <div class="widget-footer-action">
                        <a href="{{ route('blog') }}" class="widget-view-all">Xem tất cả bài viết <i class="fa-solid fa-chevron-right"></i></a>
                    </div>
                </div>

                <!-- Widget 2: Sản Phẩm Được Khuyên Dùng Trong Bài -->
                <div class="sidebar-widget">
                    <div class="widget-header">
                        <i class="fa-solid fa-gem"></i>
                        <h4>Sản Phẩm Khuyên Dùng</h4>
                    </div>
                    <div class="widget-products-list">
                        @foreach($featuredProducts as $prod)
                            <div class="sidebar-product-card">
                                <a href="{{ route('product', ['id' => $prod->id]) }}" class="sidebar-prod-thumb">
                                    <img src="{{ asset('images/' . $prod->image) }}" alt="{{ $prod->name }}" loading="lazy">
                                </a>
                                <div class="sidebar-prod-info">
                                    <h5 class="sidebar-prod-name">
                                        <a href="{{ route('product', ['id' => $prod->id]) }}">{{ $prod->name }}</a>
                                    </h5>
                                    <div class="sidebar-prod-rating">
                                        <i class="fa-solid fa-star"></i> {{ number_format($prod->rating ?? 4.9, 1) }}
                                        <span class="rating-badge">Chính Hãng</span>
                                    </div>
                                    <div class="sidebar-prod-price">
                                        <span class="current-price">{{ number_format($prod->price, 0, ',', '.') }}đ</span>
                                        @if(!empty($prod->old_price) && $prod->old_price > $prod->price)
                                            <del class="old-price">{{ number_format($prod->old_price, 0, ',', '.') }}đ</del>
                                        @endif
                                    </div>
                                    <div class="sidebar-prod-actions">
                                        <a href="{{ route('product', ['id' => $prod->id]) }}" class="sidebar-prod-btn">
                                            Chi tiết <i class="fa-solid fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Widget 3: Chuyên Mục Bài Viết -->
                <div class="sidebar-widget">
                    <div class="widget-header">
                        <i class="fa-solid fa-folder-open"></i>
                        <h4>Chuyên Mục Blog</h4>
                    </div>
                    <ul class="sidebar-category-list">
                        @foreach($categories as $cat)
                            <li>
                                <a href="{{ route('blog', ['category' => $cat['slug'] === 'all' ? null : $cat['slug']]) }}">
                                    <span><i class="fa-solid {{ $cat['icon'] }}"></i> {{ $cat['name'] }}</span>
                                    <i class="fa-solid fa-angle-right"></i>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // #region Khởi tạo Biến & Trạng thái Đọc Bài Viết Liên Tục (Infinite Scroll)
    let currentNextSlug = "{{ $post->slug }}";
    const container = document.getElementById('infinite-scroll-container');
    const sentinel = document.getElementById('infinite-scroll-sentinel');
    const loader = document.getElementById('infinite-scroll-loader');
    const manualWrap = document.getElementById('infinite-scroll-manual');
    const btnLoadNext = document.getElementById('btnLoadNextArticle');

    if (!container || !sentinel) return;

    let isLoading = false;
    let autoLoadCount = 0;
    const MAX_AUTO_LOADS = 3; // Nạp tối đa 3 bài tự động để bảo vệ quyền truy cập chân trang (Footer)
    const loadedSlugs = new Set(["{{ $post->slug }}"]);
    // #endregion

    // #region Theo dõi Khung nhìn & Tự động Cập nhật URL / Tiêu đề Trang
    const activeArticleObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting && entry.intersectionRatio >= 0.25) {
                const target = entry.target;
                const newSlug = target.getAttribute('data-slug');
                const newTitle = target.getAttribute('data-title');
                const newUrl = target.getAttribute('data-url');

                if (newUrl && window.location.pathname !== new URL(newUrl, window.location.origin).pathname) {
                    window.history.replaceState({ slug: newSlug }, newTitle, newUrl);
                    document.title = newTitle;
                }
            }
        });
    }, {
        threshold: [0.25, 0.5]
    });

    document.querySelectorAll('.continuous-article-block').forEach(block => {
        activeArticleObserver.observe(block);
    });
    // #endregion

    // #region Khử trùng Dữ liệu Client-side & Nạp Bài Viết Tiếp Theo (Chống DOM XSS)
    function escapeHtml(str) {
        if (!str) return '';
        const div = document.createElement('div');
        div.textContent = String(str);
        return div.innerHTML;
    }

    function sanitizeSafeUrl(url, fallback = '') {
        if (!url || typeof url !== 'string') return fallback;
        const trimmed = url.trim();
        if (/^(?:javascript|vbscript|data):/i.test(trimmed)) {
            return fallback;
        }
        return escapeHtml(trimmed.replace(/["'<>\\]/g, ''));
    }

    async function loadNextArticle() {
        if (isLoading || !currentNextSlug) return;
        isLoading = true;
        if (loader) loader.style.display = 'flex';
        if (manualWrap) manualWrap.style.display = 'none';

        try {
            const response = await fetch(`/api/blog/next/${encodeURIComponent(currentNextSlug)}`, {
                headers: { 'Accept': 'application/json' }
            });
            const data = await response.json();

            if (data.status === 'success' && data.data) {
                const nextPost = data.data;

                // Nếu bài này đã từng hiển thị thì dừng để tránh lặp vô tận
                if (loadedSlugs.has(nextPost.slug)) {
                    if (sentinel) sentinel.style.display = 'none';
                    if (loader) loader.style.display = 'none';
                    return;
                }

                loadedSlugs.add(nextPost.slug);
                currentNextSlug = nextPost.slug;
                autoLoadCount++;

                const safeAvatar = sanitizeSafeUrl(
                    nextPost.author_avatar,
                    'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150&auto=format&fit=crop&q=80'
                );
                const safePostUrl = sanitizeSafeUrl(nextPost.url, '/blog');

                const articleBlock = document.createElement('div');
                articleBlock.className = 'continuous-article-block';
                articleBlock.setAttribute('data-slug', nextPost.slug);
                articleBlock.setAttribute('data-title', `${nextPost.title} | KKM Beauty Journal`);
                articleBlock.setAttribute('data-url', safePostUrl);

                articleBlock.innerHTML = `
                    <div class="continuous-article-divider">
                        <span class="divider-line"></span>
                        <span class="divider-badge"><i class="fa-solid fa-sparkles"></i> Bài viết tiếp theo</span>
                        <span class="divider-line"></span>
                    </div>

                    <div class="continuous-article-header">
                        <div class="blog-badge-group">
                            <span class="blog-category-badge">${escapeHtml(nextPost.category)}</span>
                            <span class="blog-read-badge"><i class="fa-regular fa-clock"></i> ${escapeHtml(nextPost.read_time)}</span>
                            <span class="blog-views-badge"><i class="fa-regular fa-eye"></i> ${Number(nextPost.views || 0).toLocaleString()} lượt xem</span>
                        </div>
                        <h2 class="continuous-article-title">${escapeHtml(nextPost.title)}</h2>
                        <div class="blog-author-bar">
                            <div class="author-details">
                                <img src="${safeAvatar}" alt="${escapeHtml(nextPost.author)}" class="author-avatar-lg">
                                <div class="author-meta">
                                    <span class="name">${escapeHtml(nextPost.author)}</span>
                                    <span class="date">Đăng ngày ${escapeHtml(nextPost.published_at)}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="blog-body-html">
                        ${nextPost.content}
                    </div>

                    <div class="blog-content-footer">
                        <div class="blog-tags-list">
                            <span class="tags-title"><i class="fa-solid fa-tags"></i> Chuyên mục:</span>
                            <a href="/blog?category=${encodeURIComponent(nextPost.category)}" class="tag-pill">#${escapeHtml(nextPost.category)}</a>
                            <a href="/blog?q=skincare" class="tag-pill">#skincare</a>
                            <a href="/blog?q=kkm" class="tag-pill">#myphamhanquoc</a>
                        </div>
                    </div>

                    <div class="author-bio-card">
                        <img src="${safeAvatar}" alt="${escapeHtml(nextPost.author)}" class="bio-avatar">
                        <div class="bio-info">
                            <h4>Về tác giả: ${escapeHtml(nextPost.author)}</h4>
                            <p>Chuyên gia nghiên cứu và phát triển giải pháp chăm sóc da liễu tại KKM Cosmetics. Đam mê chia sẻ những kiến thức mỹ phẩm khoa học, giúp phụ nữ Việt Nam tự tin sở hữu làn da căng bóng và khỏe mạnh chuẩn Hàn.</p>
                        </div>
                    </div>

                    <div class="blog-bottom-nav">
                        <a href="/blog" class="btn-secondary">
                            <i class="fa-solid fa-arrow-left"></i> Danh sách blog
                        </a>
                        <a href="/products" class="btn-primary">
                            Xem cửa hàng mỹ phẩm KKM <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                `;

                container.appendChild(articleBlock);
                activeArticleObserver.observe(articleBlock);

                if (autoLoadCount >= MAX_AUTO_LOADS) {
                    if (sentinelObserver && sentinel) sentinelObserver.unobserve(sentinel);
                    if (sentinel) sentinel.style.display = 'none';
                    if (manualWrap) manualWrap.style.display = 'block';
                }
            } else {
                if (sentinel) sentinel.style.display = 'none';
            }
        } catch (err) {
            console.error('Lỗi khi tải bài viết tiếp theo:', err);
        } finally {
            isLoading = false;
            if (loader) loader.style.display = 'none';
        }
    }
    // #endregion

    // #region Kích hoạt IntersectionObserver & Nút Tải Thủ Công
    let sentinelObserver = null;
    if ('IntersectionObserver' in window) {
        sentinelObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !isLoading && autoLoadCount < MAX_AUTO_LOADS) {
                    loadNextArticle();
                }
            });
        }, {
            rootMargin: '250px 0px 250px 0px'
        });

        sentinelObserver.observe(sentinel);
    }

    if (btnLoadNext) {
        btnLoadNext.addEventListener('click', () => {
            loadNextArticle();
        });
    }
    // #endregion
});
</script>
@endpush
