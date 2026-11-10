@extends('layouts.app')

@section('content')
<div class="blog-index-page">
    <!-- Hero Header -->
    <section class="blog-hero">
        <div class="container">
            <div class="blog-hero-badge">
                <i class="fa-solid fa-sparkles"></i> KKM Beauty Journal & Skin Secrets
            </div>
            <h1 class="blog-hero-title">Khám Phá Thế Giới Skincare & Xu Hướng Làm Đẹp Hàn Quốc</h1>
            <p class="blog-hero-desc">Tổng hợp những sản phẩm mỹ phẩm mới ra mắt, gợi ý sản phẩm nên mua và bí quyết chăm sóc da chuẩn khoa học cùng các chuyên gia da liễu KKM.</p>
            
            <!-- Category Filter Pills -->
            <div class="blog-categories-wrapper">
                <div class="blog-categories-list">
                    @foreach($categories as $cat)
                        <a href="{{ route('blog', ['category' => $cat['slug'] === 'all' ? null : $cat['slug']]) }}" 
                           class="blog-cat-pill {{ ($selectedCategory == $cat['slug'] || (!$selectedCategory && $cat['slug'] == 'all')) ? 'active' : '' }}">
                            <i class="fa-solid {{ $cat['icon'] }}"></i>
                            <span>{{ $cat['name'] }}</span>
                        </a>
                    @endforeach
                </div>

                <!-- Blog Search Box -->
                <form action="{{ route('blog') }}" method="GET" class="blog-search-form">
                    @if($selectedCategory && $selectedCategory !== 'all')
                        <input type="hidden" name="category" value="{{ $selectedCategory }}">
                    @endif
                    <div class="blog-search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Tìm kiếm bài viết, sản phẩm hot...">
                        @if($search)
                            <a href="{{ route('blog') }}" class="blog-search-clear" title="Xóa tìm kiếm">&times;</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </section>

    <div class="container blog-main-container">
        @if($posts->isEmpty())
            <div class="blog-empty-state">
                <i class="fa-solid fa-newspaper"></i>
                <h3>Không tìm thấy bài viết phù hợp</h3>
                <p>Thử tìm kiếm với từ khóa khác hoặc quay lại danh sách tất cả bài viết.</p>
                <a href="{{ route('blog') }}" class="btn-primary">Xem tất cả bài viết</a>
            </div>
        @else
            <!-- Featured Post Highlight (Chỉ hiện khi không tìm kiếm) -->
            @if(!$search && $featuredPost)
                <section class="blog-featured-section">
                    <div class="blog-featured-card">
                        <div class="featured-img-wrap">
                            <a href="{{ route('blog.show', $featuredPost->slug) }}">
                                <img src="{{ \App\Services\BlogService::getImageUrl($featuredPost->thumbnail) }}" alt="{{ $featuredPost->title }}">
                            </a>
                            <span class="featured-tag"><i class="fa-solid fa-fire"></i> Tiêu Điểm</span>
                        </div>
                        <div class="featured-content">
                            <div class="blog-meta-top">
                                <span class="blog-category-badge">{{ $featuredPost->category }}</span>
                                <span class="blog-read-time"><i class="fa-regular fa-clock"></i> {{ $featuredPost->read_time }}</span>
                            </div>
                            <h2 class="featured-title">
                                <a href="{{ route('blog.show', $featuredPost->slug) }}">{{ $featuredPost->title }}</a>
                            </h2>
                            <p class="featured-excerpt">{{ $featuredPost->excerpt }}</p>
                            <div class="featured-footer">
                                <div class="blog-author-info">
                                    <img src="{{ \App\Services\BlogService::cleanUrl($featuredPost->author_avatar ?? null, 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150&auto=format&fit=crop&q=80') }}" 
                                         alt="{{ $featuredPost->author }}" class="author-avatar">
                                    <div>
                                        <div class="author-name">{{ $featuredPost->author }}</div>
                                        <div class="publish-date">{{ date('d/m/Y', strtotime($featuredPost->published_at ?? now())) }}</div>
                                    </div>
                                </div>
                                <a href="{{ route('blog.show', $featuredPost->slug) }}" class="featured-read-btn">
                                    <span>Đọc bài viết</span>
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </section>
            @endif

            <!-- Main Listing Grid with Sidebar Layout -->
            <div class="blog-grid-with-sidebar">
                <!-- Left Grid of Posts -->
                <div class="blog-posts-main">
                    <div class="section-title-wrapper">
                        <h3 class="section-title">
                            @if($search)
                                Kết Quả Tìm Kiếm Cho: "{{ $search }}" ({{ $posts->count() }} bài viết)
                            @elseif($selectedCategory && $selectedCategory !== 'all')
                                Chuyên Mục: {{ $selectedCategory }} ({{ $posts->count() }} bài viết)
                            @else
                                Bài Viết Mới Cập Nhật
                            @endif
                        </h3>
                    </div>

                    <div class="blog-cards-grid">
                        @foreach($posts as $post)
                            <article class="blog-card">
                                <div class="blog-card-thumb">
                                    <a href="{{ route('blog.show', $post->slug) }}">
                                        <img src="{{ \App\Services\BlogService::getImageUrl($post->thumbnail) }}" alt="{{ $post->title }}" loading="lazy">
                                    </a>
                                    <span class="blog-card-cat">{{ $post->category }}</span>
                                </div>
                                <div class="blog-card-body">
                                    <div class="blog-card-meta">
                                        <span><i class="fa-regular fa-calendar"></i> {{ date('d/m/Y', strtotime($post->published_at ?? now())) }}</span>
                                        <span><i class="fa-regular fa-clock"></i> {{ $post->read_time }}</span>
                                    </div>
                                    <h3 class="blog-card-title">
                                        <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                                    </h3>
                                    <p class="blog-card-excerpt">{{ Str::limit($post->excerpt, 115) }}</p>
                                    <div class="blog-card-footer">
                                        <div class="blog-card-author">
                                            <img src="{{ \App\Services\BlogService::cleanUrl($post->author_avatar ?? null, 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=150&auto=format&fit=crop&q=80') }}" 
                                                 alt="{{ $post->author }}" class="avatar-sm">
                                            <span>{{ Str::limit($post->author, 20) }}</span>
                                        </div>
                                        <a href="{{ route('blog.show', $post->slug) }}" class="card-read-more" title="Đọc bài">
                                            <i class="fa-solid fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>

                <!-- Right Sidebar of Listing -->
                <aside class="blog-listing-sidebar">
                    <!-- Widget: Bài viết nhiều lượt xem nhất -->
                    <div class="sidebar-widget">
                        <div class="widget-header">
                            <i class="fa-solid fa-arrow-trend-up"></i>
                            <h4>Đọc Nhiều Nhất</h4>
                        </div>
                        <div class="widget-posts-list">
                            @foreach($recommendedPosts as $rec)
                                <a href="{{ route('blog.show', $rec->slug) }}" class="widget-post-item">
                                    <div class="widget-post-img">
                                        <img src="{{ \App\Services\BlogService::getImageUrl($rec->thumbnail) }}" alt="{{ $rec->title }}">
                                    </div>
                                    <div class="widget-post-info">
                                        <span class="widget-post-cat">{{ $rec->category }}</span>
                                        <h5 class="widget-post-title">{{ Str::limit($rec->title, 55) }}</h5>
                                        <span class="widget-post-time"><i class="fa-regular fa-clock"></i> {{ $rec->read_time }}</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Widget: Banner Đăng Ký Tư Vấn Da -->
                    <div class="sidebar-widget banner-widget">
                        <div class="banner-icon"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
                        <h4>Tư Vấn Routine Chuẩn Da</h4>
                        <p>Nhận phân tích làn da và gợi ý các sản phẩm phù hợp hoàn toàn miễn phí từ chuyên gia KKM.</p>
                        <a href="{{ route('products') }}" class="btn-sidebar-cta">Khám Phá Sản Phẩm</a>
                    </div>
                </aside>
            </div>
        @endif
    </div>
</div>
@endsection
