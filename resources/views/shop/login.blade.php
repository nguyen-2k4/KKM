@extends('layouts.app')

@section('content')
<div class="register-page-wrap">
    <div class="container">
        <div class="register-card-box">
            <!-- Left Side Banner -->
            <div class="register-side-banner">
                <div>
                    <span class="side-brand-tag">WELCOME BACK</span>
                    <h2 class="side-banner-title">Chào Mừng Bạn Trở Lại KKM Cosmetics</h2>
                    <p class="side-banner-desc">Đăng nhập để tiếp tục hành trình chăm sóc làn da rạng rỡ và nhận ngay các ưu đãi dành riêng cho bạn.</p>
                </div>

                <div class="side-perks-list">
                    <div><i class="fa-solid fa-receipt"></i> Quản lý & tra cứu đơn hàng dễ dàng</div>
                    <div><i class="fa-solid fa-coins"></i> Tích điểm KKM Club cho mỗi đơn hàng</div>
                    <div><i class="fa-solid fa-bolt"></i> Thanh toán nhanh chóng & lưu địa chỉ</div>
                    <div><i class="fa-solid fa-sparkles"></i> Nhận thông báo voucher độc quyền</div>
                </div>
            </div>

            <!-- Right Side Form Box -->
            <div class="register-form-box">
                <div class="register-form-head">
                    <h2>Đăng Nhập Tài Khoản</h2>
                    <p>Nhập email/số điện thoại và mật khẩu của bạn để tiếp tục</p>
                </div>

                <form id="login-form">
                    <div class="input-field-group">
                        <label for="login-identifier">Email hoặc Số điện thoại *</label>
                        <div class="input-field-icon-wrap">
                            <i class="fa-regular fa-envelope"></i>
                            <input class="form-input-custom" id="login-identifier" placeholder="Ví dụ: email@domain.com hoặc 0901234567" required>
                        </div>
                    </div>

                    <div class="input-field-group">
                        <label for="login-password">Mật khẩu *</label>
                        <div class="input-field-icon-wrap">
                            <i class="fa-solid fa-lock"></i>
                            <input class="form-input-custom" id="login-password" type="password" placeholder="Nhập mật khẩu của bạn" required>
                        </div>
                    </div>

                    <button class="btn-register-submit" type="submit">
                        <i class="fa-solid fa-right-to-bracket"></i> Đăng Nhập Ngay
                    </button>
                </form>

                <div class="register-login-link">
                    Chưa có tài khoản? <a href="{{ route('register') }}">Đăng ký tài khoản mới</a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('login-form').addEventListener('submit', async e => {
    e.preventDefault();
    const submitBtn = e.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Đang đăng nhập...';

    try {
        const r = await fetch('{{ route('api', ['action' => 'login']) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                email_or_phone: document.getElementById('login-identifier').value,
                password: document.getElementById('login-password').value
            })
        });
        const d = await r.json();
        if (d.status === 'success') {
            alert('Đăng nhập thành công!');
            location = '{{ route('home') }}';
        } else {
            alert(d.message || 'Đăng nhập thất bại. Vui lòng kiểm tra lại thông tin!');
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

