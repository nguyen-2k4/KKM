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
                        <img src="{{ $post->author_avatar ?? 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150&auto=format&fit=crop&q=80' }}" 
                             alt="{{ $post->author }}" class="author-avatar-lg">
                        <div class="author-meta">
                            <span class="name">{{ $post->author }}</span>
                            <span class="date">Đăng ngày {{ date('d/m/Y', strtotime($post->published_at ?? now())) }}</span>
                        </div>
                    </div>

                    <div class="blog-share-actions">
                        <span class="share-label">Chia sẻ:</span>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}" target="_blank" class="share-btn fb" title="Chia sẻ Facebook">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                        <a href="https://pinterest.com/pin/create/button/?url={{ urlencode(request()->fullUrl()) }}" target="_blank" class="share-btn pin" title="Ghim Pinterest">
                            <i class="fa-brands fa-pinterest-p"></i>
                        </a>
                        <button type="button" class="share-btn copy" id="copy-blog-link-btn" title="Sao chép liên kết" onclick="copyCurrentUrl()">
                            <i class="fa-solid fa-link"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content Container with Two Columns -->
    <div class="container blog-detail-layout">
        <!-- Left Column: Rich Article Body with Continuous Images -->
        <article class="blog-main-content">
            <!-- Article Body Content -->
            <div class="blog-body-html">
                {!! $post->content !!}
            </div>

            <!-- Tags & Share Footer -->
            <div class="blog-content-footer">
                <div class="blog-tags-list">
                    <span class="tags-title"><i class="fa-solid fa-tags"></i> Từ khóa:</span>
                    <a href="{{ route('blog', ['q' => 'skincare']) }}" class="tag-pill">#skincare</a>
                    <a href="{{ route('blog', ['q' => 'mỹ phẩm Hàn Quốc']) }}" class="tag-pill">#myphamhanquoc</a>
                    <a href="{{ route('blog', ['q' => 'phục hồi da']) }}" class="tag-pill">#phuchoida</a>
                    <a href="{{ route('blog', ['q' => 'kem dưỡng']) }}" class="tag-pill">#kemduong</a>
                </div>

                <div class="blog-share-bottom">
                    <span>Thấy bài viết hữu ích? Chia sẻ ngay:</span>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}" target="_blank" class="share-btn fb">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                </div>
            </div>

            <!-- Author Bio Card -->
            <div class="author-bio-card">
                <img src="{{ $post->author_avatar ?? 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150&auto=format&fit=crop&q=80' }}" 
                     alt="{{ $post->author }}" class="bio-avatar">
                <div class="bio-info">
                    <h4>Về tác giả: {{ $post->author }}</h4>
                    <p>Chuyên gia nghiên cứu và phát triển giải pháp chăm sóc da liễu tại KKM Cosmetics. Đam mê chia sẻ những kiến thức mỹ phẩm khoa học, giúp phụ nữ Việt Nam tự tin sở hữu làn da căng bóng và khỏe mạnh chuẩn Hàn.</p>
                </div>
            </div>

            <!-- Back to Blog Button -->
            <div class="blog-bottom-nav">
                <a href="{{ route('blog') }}" class="btn-secondary">
                    <i class="fa-solid fa-arrow-left"></i> Quay lại danh sách bài viết
                </a>
                <a href="{{ route('products') }}" class="btn-primary">
                    Xem cửa hàng mỹ phẩm KKM <i class="fa-solid fa-arrow-right"></i>
                </a>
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
                                    <img src="{{ asset('images/' . $recPost->thumbnail) }}" alt="{{ $recPost->title }}" loading="lazy">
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

<script>
function copyCurrentUrl() {
    navigator.clipboard.writeText(window.location.href).then(function() {
        alert('Đã sao chép liên kết bài viết vào bộ nhớ tạm!');
    }).catch(function() {
        const temp = document.createElement('input');
        temp.value = window.location.href;
        document.body.appendChild(temp);
        temp.select();
        document.execCommand('copy');
        document.body.removeChild(temp);
        alert('Đã sao chép liên kết bài viết vào bộ nhớ tạm!');
    });
}
</script>
@endsection
