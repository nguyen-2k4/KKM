<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'KKM Korean Cosmetics | Beauty For Your Skin' }}</title>
    <link rel="stylesheet" href="{{ asset('index.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
</head>

<body data-authenticated="{{ session()->has('user_id') ? 'true' : 'false' }}">

    <!-- Header Navigation Mẫu 3 -->
    <header id="main-header" class="header-clean">
        <div class="header-container">
            <div class="logo">
                <a href="{{ route('home') }}">
                    <div class="logo-text">KKM <span>Korean Cosmetics</span></div>
                </a>
            </div>

            <nav class="nav-menu">
                <div class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                        href="{{ route('home') }}">TRANG CHỦ</a></div>
                <div class="nav-item dropdown-wrapper">
                    <a class="nav-link {{ request()->routeIs('products') ? 'active' : '' }}"
                        href="{{ route('products') }}">SẢN PHẨM <i class="fa-solid fa-chevron-down nav-arrow"></i></a>
                    <div class="dropdown">
                        <a class="dropdown-link" href="{{ route('products') }}"><i class="fa-solid fa-grid"></i> Tất Cả
                            Sản Phẩm</a>
                        <a class="dropdown-link" href="{{ route('products', ['category' => 'skin-care']) }}"><i
                                class="fa-solid fa-sparkles"></i> Skincare / Chăm Sóc Da</a>
                        <a class="dropdown-link" href="{{ route('products', ['category' => 'body-care']) }}"><i
                                class="fa-solid fa-heart"></i> Body Care / Dưỡng Thể</a>
                        <a class="dropdown-link" href="{{ route('products', ['category' => 'hair-care']) }}"><i
                                class="fa-solid fa-wind"></i> Hair Care / Chăm Sóc Tóc</a>
                        <a class="dropdown-link" href="{{ route('products', ['category' => 'perfume']) }}"><i
                                class="fa-solid fa-spray-can-sparkles"></i> Perfume / Nước Hoa</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-link" href="{{ route('products', ['brand' => 'Wecure']) }}">Wecure Brand</a>
                        <a class="dropdown-link" href="{{ route('products', ['brand' => 'Pink Rosa']) }}">Pink Rosa
                            Brand</a>
                        <a class="dropdown-link" href="{{ route('products', ['brand' => 'Rubato']) }}">Rubato Brand</a>
                    </div>
                </div>
                <div class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                        href="{{ route('about') }}">VỀ CHÚNG TÔI</a></div>
                <div class="nav-item"><a class="nav-link {{ request()->routeIs('blog*') ? 'active' : '' }}"
                        href="{{ route('blog') }}">BÀI VIẾT</a></div>
            </nav>

            <div class="header-actions">
                <button class="action-btn" id="search-trigger" title="Tìm kiếm"><i
                        class="fa-solid fa-magnifying-glass"></i></button>
                @if(session()->has('user_id'))
                <a class="action-btn" href="{{ route('orders') }}" title="Tài khoản"><i
                        class="fa-solid fa-user-check"></i></a>
                @else
                <a class="action-btn" href="{{ route('login') }}" title="Đăng nhập"><i
                        class="fa-regular fa-user"></i></a>
                @endif
                <button class="action-btn" id="cart-drawer-trigger" title="Giỏ hàng" style="position:relative">
                    <i class="fa-solid fa-bag-shopping"></i>
                    <span class="cart-count" id="cart-badge-count">0</span>
                </button>
            </div>
        </div>
    </header>

    @if(session()->has('user_id'))
    <div class="user-session-bar" style="background:#EBF5FF; border-bottom:1px solid #D0E4FF; color:#0066FF;">
        <div class="container" style="display:flex; justify-content:space-between; align-items:center;">
            <span><i class="fa-solid fa-user-circle"></i> Xin chào, <strong>{{ session('user_name') }}</strong>!</span>
            <div>
                @if(session('is_admin'))
                <a href="{{ route('admin') }}" style="color:#0066FF; font-weight:700; margin-right:15px;"><i
                        class="fa-solid fa-shield-halved"></i> Quản trị</a>
                @endif
                <a href="{{ route('logout') }}" style="color:#EF4444; font-weight:600;"><i
                        class="fa-solid fa-right-from-bracket"></i> Đăng xuất</a>
            </div>
        </div>
    </div>
    @endif

    <!-- Overlay Search Box -->
    <div class="search-overlay" id="search-overlay-box">
        <div class="search-form-container">
            <i class="fa-solid fa-magnifying-glass" style="color:var(--primary-color);font-size:20px"></i>
            <input type="text" class="search-input" id="search-overlay-input"
                placeholder="Bạn muốn tìm sản phẩm skincare nào? (gõ rồi gõ Enter)...">
            <button class="search-close" id="search-overlay-close">&times;</button>
        </div>
    </div>

    <div class="cart-drawer-overlay" id="cart-overlay"></div>
    <aside class="cart-drawer" id="cart-drawer-panel">
        <div class="cart-drawer-header">
            <h3>Giỏ Hàng KKM</h3>
            <button class="cart-drawer-close" id="cart-drawer-close-btn">&times;</button>
        </div>
        <div class="cart-drawer-items" id="cart-drawer-list">
            <div class="empty-cart-message" style="text-align:center;padding:40px 0;color:var(--text-muted)">
                <i class="fa-solid fa-basket-shopping"
                    style="font-size:40px;margin-bottom:15px;display:block;color:var(--primary-color)"></i>
                Giỏ hàng đang trống!
            </div>
        </div>
        <div class="cart-drawer-footer">
            <div class="cart-drawer-summary">
                <span>Tạm tính:</span>
                <span id="cart-drawer-total-price" style="color:var(--primary-color);font-weight:700;">0đ</span>
            </div>
            <div class="cart-drawer-buttons">
                <a href="{{ route('cart') }}" class="btn-secondary"
                    style="border-color:var(--primary-color);color:var(--primary-color);">Xem Giỏ Hàng Chi Tiết</a>
                <a href="{{ route('checkout') }}" class="btn-primary">Thanh Toán Ngay</a>
            </div>
        </div>
    </aside>

    <main>
        @yield('content')
    </main>

    <!-- Footer Modern Clean Mẫu 3 -->
    <footer class="footer-clean">
        <div class="container">
            <div class="footer-bottom-clean">
                <p>&copy; 2026 KKM Korean Cosmetics. Korean Beauty For Your Skin.</p>
            </div>
        </div>
    </footer>

    <!-- Modal Yêu Cầu Đăng Nhập -->
    <div class="auth-modal-overlay" id="auth-modal-overlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); backdrop-filter:blur(4px); z-index:99999; align-items:center; justify-content:center;">
        <div class="auth-modal-card" style="background:#fff; width:90%; max-width:420px; border-radius:16px; padding:30px 24px; text-align:center; box-shadow:0 20px 40px rgba(0,0,0,0.2); animation:modalSlideUp 0.3s cubic-bezier(0.16,1,0.3,1);">
            <div style="width:60px; height:60px; background:var(--secondary-color); color:var(--primary-color); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 16px; font-size:26px;">
                <i class="fa-solid fa-user-lock"></i>
            </div>
            <h3 style="font-size:20px; font-weight:700; color:var(--text-main); margin-bottom:8px;">Bạn chưa đăng nhập</h3>
            <p style="font-size:14px; color:var(--text-muted); line-height:1.5; margin-bottom:24px;">Hãy đăng nhập để sử dụng dịch vụ và tiếp tục thêm sản phẩm vào giỏ hàng.</p>
            <div style="display:flex; gap:12px; justify-content:center;">
                <button type="button" id="auth-modal-cancel-btn" style="flex:1; padding:12px 16px; border:1px solid var(--border-color); background:#fff; color:var(--text-muted); border-radius:10px; font-weight:600; cursor:pointer; font-size:14px; transition:var(--transition-fast);">Không, cảm ơn</button>
                <a href="{{ route('login') }}" style="flex:1; padding:12px 16px; background:var(--primary-color); color:#fff; border-radius:10px; font-weight:600; text-decoration:none; font-size:14px; display:inline-block; transition:var(--transition-fast);">Đăng nhập</a>
            </div>
        </div>
    </div>

    <script src="{{ asset('main.js') }}?v=cart-auth-1"></script>
    @stack('scripts')
</body>

</html>