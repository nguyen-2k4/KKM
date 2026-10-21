<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'KKM — Đẹp theo cách của bạn' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..800;1,9..40,400..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('index.css') }}">
    <style>
        :root {
            --ivory: #f7f8f2;
            --sage: #e4ebdd;
            --forest: #254b38;
            --forest-hover: #183b2b;
            --olive: #64774d;
            --ink: #253b2e;
            --muted: #58695b;
            --border: #cbd8c6;
            --card-bg: #fffefa;
        }
        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--ivory);
            color: var(--ink);
        }
    </style>
</head>

<body data-authenticated="{{ session()->has('user_id') ? 'true' : 'false' }}">

    <!-- Header Navigation Sang Trọng KKM -->
    <header id="main-header" class="kkm-header">
        <div class="kkm-header-inner">
            <a href="{{ route('home') }}" class="kkm-brand-logo" aria-label="KKM — về đầu trang">
                KKM
            </a>

            <nav class="kkm-nav-list" aria-label="Điều hướng chính">
                <a class="kkm-nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Trang chủ</a>
                <a class="kkm-nav-link {{ request()->routeIs('products*') ? 'active' : '' }}" href="{{ route('products') }}">Sản phẩm</a>
                <a class="kkm-nav-link" href="{{ route('products') }}#collections">Bộ sưu tập</a>
                <a class="kkm-nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Về KKM</a>
                <a class="kkm-nav-link {{ request()->routeIs('blog*') ? 'active' : '' }}" href="{{ route('blog') }}">Bài viết</a>
            </nav>

            <div style="display: flex; align-items: center; gap: 12px; margin-left: auto;">
                <!-- Search Box -->
                <div class="kkm-search-box">
                    <input type="search" id="site-search" class="kkm-search-input" placeholder="Tìm kiếm sản phẩm..." value="{{ request('q') }}">
                    <button type="button" class="kkm-search-btn" id="search-trigger" aria-label="Tìm kiếm">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </div>

                <!-- Tài khoản -->
                @if(session()->has('user_id'))
                    <a href="{{ route('orders') }}" class="kkm-icon-btn" title="Lịch sử đơn hàng & Tài khoản">
                        <i class="fa-solid fa-user-check" style="color:var(--forest)"></i>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="kkm-icon-btn" title="Đăng nhập">
                        <i class="fa-regular fa-user"></i>
                    </a>
                @endif

                <!-- Nút Giỏ hàng -->
                <button type="button" class="kkm-icon-btn" id="cart-drawer-trigger" aria-label="Mở giỏ hàng">
                    <i class="fa-solid fa-bag-shopping"></i>
                    <span class="kkm-cart-badge" id="cart-badge-count">0</span>
                </button>
            </div>
        </div>
    </header>

    @if(session()->has('user_id'))
    <div class="kkm-session-bar">
        <div class="kkm-session-inner">
            <span><i class="fa-solid fa-circle-user" style="margin-right:6px"></i> Xin chào, <strong>{{ session('user_name') }}</strong>!</span>
            <div>
                @if(session('is_admin'))
                <a href="{{ route('admin') }}" style="color:var(--forest); font-weight:700;"><i class="fa-solid fa-shield-halved"></i> Quản trị</a>
                @endif
                <a href="{{ route('logout') }}" style="color:#dc2626;"><i class="fa-solid fa-arrow-right-from-bracket"></i> Đăng xuất</a>
            </div>
        </div>
    </div>
    @endif

    <!-- Overlay Search Box Dành Cho Giao Diện Full -->
    <div class="search-overlay" id="search-overlay-box">
        <div class="search-form-container" style="background:#fff; border-radius:9999px; border:1px solid var(--border); padding:8px 24px;">
            <i class="fa-solid fa-magnifying-glass" style="color:var(--forest); font-size:18px"></i>
            <input type="text" class="search-input" id="search-overlay-input" placeholder="Bạn muốn tìm sản phẩm nào? (Nhập và gõ Enter)...">
            <button class="search-close" id="search-overlay-close">&times;</button>
        </div>
    </div>

    <!-- Giỏ hàng trượt (Cart Drawer) Phong cách mới -->
    <div class="kkm-drawer-shade" id="cart-overlay"></div>
    <aside class="kkm-cart-drawer" id="cart-drawer-panel" role="dialog" aria-modal="true" aria-label="Giỏ hàng của bạn">
        <div class="kkm-drawer-head">
            <h3>Giỏ hàng của bạn</h3>
            <button type="button" class="kkm-drawer-close-btn" id="cart-drawer-close-btn" aria-label="Đóng giỏ hàng">&times;</button>
        </div>
        <div class="kkm-drawer-body" id="cart-drawer-list">
            <div style="text-align:center; padding: 48px 0; color: var(--muted);">
                <i class="fa-solid fa-bag-shopping" style="font-size: 42px; margin-bottom: 16px; color: var(--olive); display:block;"></i>
                <p style="font-size:15px">Giỏ hàng đang trống. Hãy chọn món đồ bạn yêu thích!</p>
            </div>
        </div>
        <div class="kkm-drawer-footer">
            <div class="kkm-drawer-sum-row">
                <span>Tạm tính:</span>
                <strong id="cart-drawer-subtotal">0 ₫</strong>
            </div>
            <div class="kkm-drawer-sum-total">
                <span>Tổng tiền:</span>
                <strong id="cart-drawer-total-price">0 ₫</strong>
            </div>
            <div style="display: flex; flex-direction:column; gap:10px;">
                <a href="{{ route('checkout') }}" class="pill-btn-forest" style="width:100%; text-align:center;">
                    Thanh toán ngay
                </a>
                <a href="{{ route('cart') }}" class="pill-btn-outline" style="width:100%; text-align:center;">
                    Xem giỏ hàng chi tiết
                </a>
            </div>
        </div>
    </aside>

    <main>
        @yield('content')
    </main>

    <!-- Footer Xanh Rừng Thẳm Phong Cách KKM -->
    <footer class="kkm-footer">
        <div class="kkm-footer-inner">
            <div>
                <p class="kkm-footer-brand-title">KKM</p>
                <p class="kkm-footer-brand-desc">Vẻ đẹp tinh tế bắt đầu từ việc yêu thương chính mình. Tuyển chọn mỹ phẩm chăm sóc da và trang điểm cao cấp chính hãng từ Hàn Quốc.</p>
            </div>
            <div>
                <h3 class="kkm-footer-col-title">Thông tin & Hỗ trợ</h3>
                <ul class="kkm-footer-links">
                    <li><a href="{{ route('about') }}">Cam kết của KKM</a></li>
                    <li><a href="{{ route('products') }}">Danh mục sản phẩm</a></li>
                    <li><a href="{{ route('blog') }}">Cẩm nang làm đẹp</a></li>
                    <li><a href="mailto:hello@kkm.example">Liên hệ hỗ trợ: hello@kkm.example</a></li>
                </ul>
            </div>
            <div>
                <h3 class="kkm-footer-col-title">Kết nối cùng KKM</h3>
                <p style="font-size:14px; color:rgba(247,248,242,0.8); margin-bottom:14px;">Theo dõi KKM để cập nhật ưu đãi và xu hướng làm đẹp mới nhất.</p>
                <div class="kkm-footer-social-row">
                    <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="kkm-footer-social-btn" aria-label="Instagram">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                    <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" class="kkm-footer-social-btn" aria-label="Facebook">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    <a href="https://tiktok.com" target="_blank" rel="noopener noreferrer" class="kkm-footer-social-btn" aria-label="TikTok">
                        <i class="fa-brands fa-tiktok"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="kkm-footer-bottom">
            <p>&copy; 2026 KKM Korean Cosmetics. Đẹp theo cách của bạn.</p>
        </div>
    </footer>

    <!-- Modal Yêu Cầu Đăng Nhập -->
    <div class="auth-modal-overlay" id="auth-modal-overlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(16,38,27,0.55); backdrop-filter:blur(4px); z-index:99999; align-items:center; justify-content:center;">
        <div class="auth-modal-card" style="background:#fff; width:90%; max-width:420px; border-radius:24px; padding:32px 26px; text-align:center; box-shadow:0 20px 45px rgba(37,75,56,0.2); animation:rise 0.3s cubic-bezier(0.16,1,0.3,1); border: 1px solid var(--border);">
            <div style="width:64px; height:64px; background:var(--sage); color:var(--forest); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 16px; font-size:26px;">
                <i class="fa-solid fa-user-lock"></i>
            </div>
            <h3 style="font-size:20px; font-weight:700; color:var(--ink); margin-bottom:8px;">Bạn chưa đăng nhập</h3>
            <p style="font-size:14px; color:var(--muted); line-height:1.6; margin-bottom:24px;">Hãy đăng nhập để lưu sản phẩm vào giỏ hàng và nhận trọn vẹn ưu đãi thành viên.</p>
            <div style="display:flex; gap:12px; justify-content:center;">
                <button type="button" id="auth-modal-cancel-btn" style="flex:1; padding:12px 18px; border:1px solid var(--border); background:#fff; color:var(--muted); border-radius:9999px; font-weight:600; cursor:pointer; font-size:14px;">Không, cảm ơn</button>
                <a href="{{ route('login') }}" class="pill-btn-forest" style="flex:1; font-size:14px; padding:12px 18px;">Đăng nhập</a>
            </div>
        </div>
    </div>

    <!-- Toast Capsule Notification -->
    <div class="kkm-toast" id="toast" role="status" aria-live="polite"></div>

    <script src="{{ asset('main.js') }}?v=kkm-organic-2"></script>
    @stack('scripts')
</body>

</html>