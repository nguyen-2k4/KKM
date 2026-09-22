@extends('layouts.app')

@section('content')
<div class="register-page-wrap">
    <div class="container">
        <div class="register-card-box">
            <!-- Left Side Banner -->
            <div class="register-side-banner">
                <div>
                    <span class="side-brand-tag">KKM CLUB MEMBER</span>
                    <h2 class="side-banner-title">Gia Nhập KKM Cosmetics ngay hôm nay</h2>
                    <p class="side-banner-desc">Đăng ký tài khoản để trải nghiệm chu trình chăm sóc da chuẩn Hàn và nhận ngay các đặc quyền dành riêng cho thành viên.</p>
                </div>

                <div class="side-perks-list">
                    <div><i class="fa-solid fa-gift"></i> Tặng voucher giảm 10% cho đơn hàng đầu tiên</div>
                    <div><i class="fa-solid fa-truck-fast"></i> Miễn phí vận chuyển cho đơn hàng từ 500k</div>
                    <div><i class="fa-solid fa-coins"></i> Tích điểm 3% giá trị đơn hàng KKM Club</div>
                    <div><i class="fa-solid fa-comments-dollar"></i> Nhận thông báo khuyến mãi & quà tặng độc quyền</div>
                </div>
            </div>

            <!-- Right Side Form Box -->
            <div class="register-form-box">
                <div class="register-form-head">
                    <h2>Đăng Ký Tài Khoản</h2>
                    <p>Điền thông tin bên dưới để tạo tài khoản KKM mới</p>
                </div>

                <form id="register-form">
                    <div class="input-field-group">
                        <label for="reg-fullname">Họ và tên *</label>
                        <div class="input-field-icon-wrap">
                            <i class="fa-regular fa-user"></i>
                            <input class="form-input-custom" id="reg-fullname" placeholder="Ví dụ: Nguyễn Văn A" required>
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="input-field-group">
                            <label for="reg-phone">Số điện thoại *</label>
                            <div class="input-field-icon-wrap">
                                <i class="fa-solid fa-phone"></i>
                                <input class="form-input-custom" id="reg-phone" type="tel" placeholder="Ví dụ: 0901234567" required>
                            </div>
                        </div>

                        <div class="input-field-group">
                            <label for="reg-email">Địa chỉ Email *</label>
                            <div class="input-field-icon-wrap">
                                <i class="fa-regular fa-envelope"></i>
                                <input class="form-input-custom" id="reg-email" type="email" placeholder="email@domain.com" required>
                            </div>
                        </div>
                    </div>

                    <div class="input-field-group">
                        <label for="reg-address">Địa chỉ giao hàng mặc định</label>
                        <div class="input-field-icon-wrap">
                            <i class="fa-solid fa-location-dot"></i>
                            <input class="form-input-custom" id="reg-address" placeholder="Số nhà, tên đường, quận/huyện, tỉnh/thành">
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="input-field-group">
                            <label for="reg-password">Mật khẩu *</label>
                            <div class="input-field-icon-wrap">
                                <i class="fa-solid fa-lock"></i>
                                <input class="form-input-custom" id="reg-password" type="password" placeholder="Tối thiểu 6 ký tự" required>
                            </div>
                        </div>

                        <div class="input-field-group">
                            <label for="reg-confirm">Xác nhận mật khẩu *</label>
                            <div class="input-field-icon-wrap">
                                <i class="fa-solid fa-shield-check"></i>
                                <input class="form-input-custom" id="reg-confirm" type="password" placeholder="Nhập lại mật khẩu" required>
                            </div>
                        </div>
                    </div>

                    <button class="btn-register-submit" type="submit">
                        <i class="fa-solid fa-user-plus"></i> Đăng Ký Tài Khoản Ngay
                    </button>
                </form>

                <div class="register-login-link">
                    Đã có tài khoản? <a href="{{ route('login') }}">Đăng nhập tại đây</a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('register-form').addEventListener('submit', async e => {
    e.preventDefault();
    if (document.getElementById('reg-password').value !== document.getElementById('reg-confirm').value) {
        return alert('Mật khẩu xác nhận không khớp. Vui lòng kiểm tra lại!');
    }
    
    const submitBtn = e.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Đang tạo tài khoản...';

    try {
        const r = await fetch('{{ route('api', ['action' => 'register']) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                fullname: document.getElementById('reg-fullname').value,
                phone: document.getElementById('reg-phone').value,
                email: document.getElementById('reg-email').value,
                address: document.getElementById('reg-address').value,
                password: document.getElementById('reg-password').value
            })
        });
        const d = await r.json();
        if (d.status === 'success') {
            alert('Đăng ký tài khoản thành công!');
            location = '{{ route('home') }}';
        } else {
            alert(d.message || 'Đăng ký thất bại. Vui lòng thử lại!');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    } catch (err) {
        console.error(err);
        alert('Không thể kết nối máy chủ. Vui lòng thử lại sau.');
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    }
});
</script>
@endpush
@endsection

