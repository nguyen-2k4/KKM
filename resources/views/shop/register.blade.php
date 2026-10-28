@extends('layouts.app')

@section('content')
<style>
.kkm-auth-wrap {
    max-width: 1050px;
    margin: 48px auto 80px;
    padding: 0 24px;
}
.kkm-auth-card {
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 28px;
    overflow: hidden;
    display: grid;
    grid-template-columns: 1fr 1.25fr;
    box-shadow: 0 16px 40px rgba(37, 75, 56, 0.08);
}
@media (max-width: 850px) {
    .kkm-auth-card {
        grid-template-columns: 1fr;
    }
}
.kkm-auth-side {
    background: var(--sage);
    padding: 48px 36px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    border-right: 1px solid var(--border);
}
.kkm-auth-side-title {
    font-size: 26px;
    font-weight: 700;
    color: var(--ink);
    line-height: 1.3;
    margin: 12px 0 16px;
}
.kkm-auth-side-desc {
    font-size: 14.5px;
    line-height: 1.6;
    color: #475c4c;
}
.kkm-auth-perks {
    list-style: none;
    padding: 0;
    margin: 32px 0 0;
    display: flex;
    flex-direction: column;
    gap: 16px;
}
.kkm-auth-perk-item {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 14px;
    color: var(--ink);
    font-weight: 500;
}
.kkm-auth-perk-item i {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #ffffff;
    color: var(--forest);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    flex-shrink: 0;
}

/* Form Box */
.kkm-auth-form-box {
    padding: 48px 40px;
}
.kkm-auth-form-title {
    font-size: 24px;
    font-weight: 700;
    color: var(--ink);
    margin-bottom: 6px;
}
.kkm-auth-form-subtitle {
    font-size: 14px;
    color: var(--muted);
    margin-bottom: 28px;
}
.kkm-form-grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}
@media (max-width: 600px) {
    .kkm-form-grid-2 {
        grid-template-columns: 1fr;
    }
}
.kkm-auth-field {
    margin-bottom: 18px;
}
.kkm-auth-label {
    display: block;
    font-size: 13.5px;
    font-weight: 600;
    color: var(--ink);
    margin-bottom: 8px;
}
.kkm-auth-input-wrap {
    position: relative;
    display: flex;
    align-items: center;
}
.kkm-auth-input-wrap i {
    position: absolute;
    left: 16px;
    color: var(--muted);
    font-size: 15px;
}
.kkm-auth-input {
    width: 100%;
    padding: 12px 16px 12px 44px;
    border-radius: 9999px;
    border: 1px solid var(--border);
    background: #ffffff;
    font-size: 14px;
    color: var(--ink);
    outline: none;
    transition: all 0.2s ease;
}
.kkm-auth-input:focus {
    border-color: var(--forest);
    box-shadow: 0 0 0 3px rgba(37, 75, 56, 0.1);
}
.kkm-auth-btn-submit {
    width: 100%;
    padding: 13px;
    border-radius: 9999px;
    background: var(--forest);
    color: #ffffff;
    border: none;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    margin-top: 10px;
    transition: all 0.25s ease;
}
.kkm-auth-btn-submit:hover {
    background: var(--forest-hover);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(37, 75, 56, 0.2);
}
.kkm-auth-switch {
    text-align: center;
    margin-top: 24px;
    font-size: 14px;
    color: var(--muted);
}
.kkm-auth-switch a {
    color: var(--forest);
    font-weight: 600;
    text-decoration: underline;
}
</style>

<div class="kkm-auth-wrap">
    <div class="kkm-auth-card">
        <!-- Left Side Banner -->
        <div class="kkm-auth-side">
            <div>
                <span class="kkm-section-kicker">KKM CLUB MEMBER</span>
                <h2 class="kkm-auth-side-title">Gia nhập đại gia đình KKM</h2>
                <p class="kkm-auth-side-desc">
                    Đăng ký tài khoản để trải nghiệm chu trình chăm sóc da chuẩn Hàn và nhận ngay các đặc quyền dành riêng cho thành viên.
                </p>

                <ul class="kkm-auth-perks">
                    <li class="kkm-auth-perk-item">
                        <i class="fa-solid fa-gift"></i>
                        <span>Tặng voucher giảm 10% cho đơn hàng đầu tiên</span>
                    </li>
                    <li class="kkm-auth-perk-item">
                        <i class="fa-solid fa-truck-fast"></i>
                        <span>Miễn phí vận chuyển cho đơn hàng từ 500k</span>
                    </li>
                    <li class="kkm-auth-perk-item">
                        <i class="fa-solid fa-coins"></i>
                        <span>Tích điểm 3% giá trị đơn hàng KKM Club</span>
                    </li>
                    <li class="kkm-auth-perk-item">
                        <i class="fa-solid fa-sparkles"></i>
                        <span>Ưu tiên nhận quà tặng và khuyến mãi độc quyền</span>
                    </li>
                </ul>
            </div>
            <div style="font-size:12px; color:var(--muted); margin-top:32px;">
                Cam kết bảo mật thông tin cá nhân 100%.
            </div>
        </div>

        <!-- Right Side Form Box -->
        <div class="kkm-auth-form-box">
            <h1 class="kkm-auth-form-title">Đăng Ký Tài Khoản</h1>
            <p class="kkm-auth-form-subtitle">Điền thông tin bên dưới để tạo tài khoản KKM mới</p>

            <form id="register-form">
                <div class="kkm-auth-field">
                    <label class="kkm-auth-label" for="reg-fullname">Họ và tên *</label>
                    <div class="kkm-auth-input-wrap">
                        <i class="fa-regular fa-user"></i>
                        <input class="kkm-auth-input" id="reg-fullname" placeholder="Ví dụ: Nguyễn Văn A" required>
                    </div>
                </div>

                <div class="kkm-form-grid-2">
                    <div class="kkm-auth-field">
                        <label class="kkm-auth-label" for="reg-phone">Số điện thoại *</label>
                        <div class="kkm-auth-input-wrap">
                            <i class="fa-solid fa-phone"></i>
                            <input class="kkm-auth-input" id="reg-phone" type="tel" placeholder="Ví dụ: 0901234567" required>
                        </div>
                    </div>

                    <div class="kkm-auth-field">
                        <label class="kkm-auth-label" for="reg-email">Địa chỉ Email *</label>
                        <div class="kkm-auth-input-wrap">
                            <i class="fa-regular fa-envelope"></i>
                            <input class="kkm-auth-input" id="reg-email" type="email" placeholder="email@domain.com" required>
                        </div>
                    </div>
                </div>

                <div class="kkm-auth-field">
                    <label class="kkm-auth-label" for="reg-address">Địa chỉ nhận hàng mặc định</label>
                    <div class="kkm-auth-input-wrap">
                        <i class="fa-solid fa-location-dot"></i>
                        <input class="kkm-auth-input" id="reg-address" placeholder="Số nhà, tên đường, quận/huyện, tỉnh/thành">
                    </div>
                </div>

                <div class="kkm-form-grid-2">
                    <div class="kkm-auth-field">
                        <label class="kkm-auth-label" for="reg-password">Mật khẩu *</label>
                        <div class="kkm-auth-input-wrap">
                            <i class="fa-solid fa-lock"></i>
                            <input class="kkm-auth-input" id="reg-password" type="password" placeholder="Tối thiểu 6 ký tự" required>
                        </div>
                    </div>

                    <div class="kkm-auth-field">
                        <label class="kkm-auth-label" for="reg-confirm">Xác nhận mật khẩu *</label>
                        <div class="kkm-auth-input-wrap">
                            <i class="fa-solid fa-shield-check"></i>
                            <input class="kkm-auth-input" id="reg-confirm" type="password" placeholder="Nhập lại mật khẩu" required>
                        </div>
                    </div>
                </div>

                <button class="kkm-auth-btn-submit" type="submit">
                    <i class="fa-solid fa-user-plus" style="margin-right:6px"></i> Đăng Ký Tài Khoản Ngay
                </button>
            </form>

            <div class="kkm-auth-switch">
                Đã có tài khoản? <a href="{{ route('login') }}">Đăng nhập tại đây</a>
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
