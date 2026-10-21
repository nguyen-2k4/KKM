@extends('layouts.app')

@section('content')
<style>
    .checkout-wrap { max-width: 1100px; margin: 0 auto; padding: 40px 24px 80px; }
    .checkout-header { text-align: center; margin-bottom: 35px; }
    .checkout-header h1 { font-size: 30px; font-weight:700; color: var(--ink); margin-bottom: 8px; }
    .checkout-header p { color: var(--muted); font-size: 15px; }

    .checkout-grid {
        display: grid;
        grid-template-columns: 1.15fr 0.85fr;
        gap: 30px;
        align-items: start;
    }
    @media (max-width: 850px) {
        .checkout-grid { grid-template-columns: 1fr; }
    }

    .checkout-card {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 25px rgba(37, 75, 56, 0.04);
        margin-bottom: 24px;
    }
    .checkout-card h2 {
        font-size: 18px;
        font-weight: 700;
        color: var(--forest);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .checkout-card h2 i { color: var(--olive); }

    .form-group { margin-bottom: 18px; }
    .form-group label { display: block; font-weight: 600; font-size: 13.5px; margin-bottom: 8px; color: var(--ink); }
    .form-group input, .form-group textarea, .form-group select {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid var(--border);
        border-radius: 12px;
        font: inherit;
        font-size: 14px;
        color: var(--ink);
        background: #ffffff;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .form-group input:focus, .form-group textarea:focus {
        border-color: var(--forest);
        box-shadow: 0 0 0 3px rgba(37, 75, 56, 0.1);
        outline: none;
    }

    .payment-options { display: flex; flex-direction: column; gap: 12px; margin-top: 10px; }
    .payment-option-label {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 16px 20px;
        border: 1.5px solid var(--border);
        border-radius: 16px;
        cursor: pointer;
        background: #ffffff;
        transition: all 0.2s ease;
    }
    .payment-option-label:hover { border-color: var(--olive); background: #fafcf9; }
    .payment-option-label.active { border-color: var(--forest); background: var(--sage); }
    .payment-option-label input[type="radio"] { accent-color: var(--forest); width: 18px; height: 18px; cursor: pointer; }
    .payment-option-title { font-weight: 600; font-size: 14.5px; color: var(--ink); }
    .payment-option-desc { font-size: 12.5px; color: var(--muted); margin-top: 2px; }

    .cart-summary-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px 0;
        border-bottom: 1px solid var(--border);
    }
    .cart-summary-item:last-child { border-bottom: none; }
    .cart-summary-img {
        width: 56px;
        height: 56px;
        border-radius: 12px;
        overflow: hidden;
        background: var(--sage);
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .cart-summary-img img { width: 100%; height: 100%; object-fit: cover; }
    .cart-summary-info { flex: 1; min-width: 0; }
    .cart-summary-name { font-size: 13.5px; font-weight: 600; line-height: 1.4; margin-bottom: 3px; color: var(--ink); }
    .cart-summary-qty { font-size: 12px; color: var(--muted); }
    .cart-summary-price { font-weight: 700; color: var(--forest); font-size: 14.5px; text-align: right; }

    .checkout-total-row {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        font-size: 14px;
        color: var(--muted);
    }
    .checkout-grand-total {
        border-top: 1.5px dashed var(--border);
        margin-top: 10px;
        padding-top: 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .checkout-grand-total span { font-size: 16px; font-weight: 700; color: var(--ink); }
    .checkout-grand-total strong { font-size: 22px; color: var(--forest); font-weight: 800; }

    .btn-checkout-submit {
        width: 100%;
        margin-top: 24px;
        padding: 14px;
        font-size: 16px;
        font-weight: 700;
        background: var(--forest);
        color: #fff;
        border: none;
        border-radius: 9999px;
        cursor: pointer;
        transition: transform 0.2s, background 0.2s, box-shadow 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }
    .btn-checkout-submit:hover {
        background: var(--forest-hover);
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(37, 75, 56, 0.25);
    }

    /* Modal / Step Chuyển khoản QR */
    .qr-payment-card {
        text-align: center;
        padding: 36px 30px;
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: 24px;
        box-shadow: 0 12px 35px rgba(37, 75, 56, 0.08);
        max-width: 600px;
        margin: 0 auto;
    }
    .qr-badge {
        display: inline-block;
        background: var(--sage);
        color: var(--forest);
        padding: 5px 14px;
        border-radius: 9999px;
        font-weight: 700;
        font-size: 12px;
        margin-bottom: 12px;
    }
    .qr-image-container {
        width: 250px;
        height: 250px;
        margin: 15px auto;
        padding: 10px;
        border: 1px solid #e0d0d3;
        border-radius: 10px;
        background: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .qr-image-container img { max-width: 100%; max-height: 100%; object-fit: contain; }
    .qr-bank-table {
        width: 100%;
        text-align: left;
        margin: 20px 0;
        font-size: 14px;
        border-collapse: collapse;
    }
    .qr-bank-table td { padding: 8px 12px; border-bottom: 1px solid #f3e9ea; }
    .qr-bank-table td:first-child { color: var(--text-muted); font-weight: 600; width: 40%; }
    .qr-bank-table td:last-child { font-weight: 700; color: var(--primary-dark); }
    .copy-btn {
        background: #fdf0f2;
        border: 1px solid #f3cfd4;
        color: var(--primary-dark);
        border-radius: 4px;
        padding: 2px 8px;
        font-size: 11px;
        cursor: pointer;
        margin-left: 8px;
    }

    /* Màn hình thành công */
    .success-card {
        text-align: center;
        padding: 50px 30px;
        background: #fff;
        border: 1px solid #eadfe0;
        border-radius: 12px;
        box-shadow: 0 4px 25px rgba(0,0,0,0.05);
        max-width: 600px;
        margin: 0 auto;
    }
    .success-icon { font-size: 64px; color: #2b8a3e; margin-bottom: 20px; }
    .success-details {
        background: #fdfbfb;
        border: 1px solid #f0e6e7;
        border-radius: 8px;
        padding: 18px;
        text-align: left;
        margin: 25px 0;
        font-size: 14px;
        line-height: 1.8;
    }
</style>

<div class="checkout-wrap">
    <div class="checkout-header">
        <h1>Thanh Toán Đơn Hàng</h1>
        <p>Kiểm tra danh sách sản phẩm và hoàn tất thông tin nhận hàng</p>
    </div>

    <!-- Màn hình chính Form Checkout -->
    <div id="checkout-main-view">
        <form id="checkout-form">
            <div class="checkout-grid">
                <!-- Cột trái: Thông tin nhận hàng & Phương thức thanh toán -->
                <div>
                    <div class="checkout-card">
                        <h2><i class="fa-solid fa-location-dot"></i> 1. Thông Tin Nhận Hàng</h2>
                        <div class="form-group">
                            <label for="buyer-name">Họ và tên người nhận *</label>
                            <input type="text" id="buyer-name" value="{{ session('user_name', '') }}" required placeholder="Ví dụ: Nguyễn Văn A">
                        </div>
                        <div class="form-group">
                            <label for="buyer-phone">Số điện thoại *</label>
                            <input type="tel" id="buyer-phone" value="{{ session('user_phone', '') }}" required placeholder="Ví dụ: 0901234567">
                        </div>
                        <div class="form-group">
                            <label for="buyer-email">Email (nhận thông báo đơn hàng)</label>
                            <input type="email" id="buyer-email" value="{{ session('user_email', '') }}" placeholder="Ví dụ: email@domain.com">
                        </div>
                        <div class="form-group">
                            <label for="buyer-address">Địa chỉ giao hàng chi tiết *</label>
                            <textarea id="buyer-address" rows="3" required placeholder="Số nhà, tên đường, phường/xã, quận/huyện, tỉnh/thành phố">{{ session('user_address', '') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="buyer-note">Ghi chú giao hàng (nếu có)</label>
                            <textarea id="buyer-note" rows="2" placeholder="Ví dụ: Giao giờ hành chính, gọi trước khi đến..."></textarea>
                        </div>
                    </div>

                    <div class="checkout-card">
                        <h2><i class="fa-solid fa-credit-card"></i> 2. Phương Thức Thanh Toán</h2>
                        <div class="payment-options">
                            <label class="payment-option-label active" id="label-pay-cod">
                                <input type="radio" name="payment_method" value="COD" checked>
                                <div>
                                    <div class="payment-option-title"><i class="fa-solid fa-money-bill-wave" style="color:#2b8a3e; margin-right:6px;"></i> Thanh toán khi nhận hàng (COD)</div>
                                    <div class="payment-option-desc">Thanh toán tiền mặt trực tiếp cho nhân viên giao hàng khi nhận sản phẩm.</div>
                                </div>
                            </label>

                            <label class="payment-option-label" id="label-pay-banking">
                                <input type="radio" name="payment_method" value="BANKING">
                                <div>
                                    <div class="payment-option-title"><i class="fa-solid fa-qrcode" style="color:var(--primary-color); margin-right:6px;"></i> Chuyển khoản ngân hàng qua mã QR (MB Bank)</div>
                                    <div class="payment-option-desc">Quét mã VietQR bằng app ngân hàng (MB Bank - 0362614245 - LE TRAN KHOI NGUYEN).</div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Cột phải: Danh sách sản phẩm thanh toán & Tổng tiền -->
                <div>
                    <div class="checkout-card">
                        <h2><i class="fa-solid fa-bag-shopping"></i> Danh Sách Sản Phẩm (<span id="checkout-items-count">0</span>)</h2>
                        <div id="checkout-items-list">
                            <!-- Render bằng JavaScript từ kkm_cart -->
                            <p style="color:var(--text-muted); text-align:center; padding:20px 0;">Đang tải danh sách sản phẩm...</p>
                        </div>

                        <div style="margin-top: 15px;">
                            <div class="checkout-total-row">
                                <span>Tạm tính</span>
                                <span id="checkout-subtotal-price">0đ</span>
                            </div>
                            <div class="checkout-total-row">
                                <span>Phí vận chuyển</span>
                                <span style="color:#2b8a3e; font-weight:600;">Miễn phí</span>
                            </div>
                            <div class="checkout-grand-total">
                                <span>Tổng cộng:</span>
                                <strong id="checkout-total-price">0đ</strong>
                            </div>
                        </div>

                        <button type="submit" class="btn-checkout-submit" id="btn-submit-order">
                            <i class="fa-solid fa-lock"></i> Xác Nhận Đặt Hàng
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Màn hình Thanh toán chuyển khoản QR (Ẩn ban đầu) -->
    <div id="checkout-qr-view" style="display: none;">
        <div class="qr-payment-card">
            <span class="qr-badge"><i class="fa-solid fa-qrcode"></i> THANH TOÁN CHUYỂN KHOẢN QR</span>
            <h2 style="font-size: 22px; color: var(--primary-dark); margin-bottom: 6px;">Quét Mã QR MB Bank Để Thanh Toán</h2>
            <p style="color: var(--text-muted); font-size: 14px;">Mở ứng dụng ngân hàng bất kỳ để quét mã QR bên dưới:</p>

            <div class="qr-image-container">
                <img id="qr-code-img" src="" alt="Mã QR Thanh Toán MB Bank">
            </div>

            <table class="qr-bank-table">
                <tr>
                    <td>Ngân hàng:</td>
                    <td><strong>MB Bank (Ngân hàng Quân Đội)</strong></td>
                </tr>
                <tr>
                    <td>Số tài khoản:</td>
                    <td>
                        <span id="qr-bank-acc">0362614245</span>
                        <button type="button" class="copy-btn" onclick="copyText('0362614245', 'Đã sao chép số tài khoản!')">Sao chép</button>
                    </td>
                </tr>
                <tr>
                    <td>Tên người nhận:</td>
                    <td><strong>LE TRAN KHOI NGUYEN</strong></td>
                </tr>
                <tr>
                    <td>Số tiền cần chuyển:</td>
                    <td>
                        <span id="qr-bank-amount" style="color:var(--primary-color); font-size:16px;">0đ</span>
                        <button type="button" class="copy-btn" id="copy-amount-btn">Sao chép</button>
                    </td>
                </tr>
                <tr>
                    <td>Nội dung chuyển khoản:</td>
                    <td>
                        <span id="qr-bank-content" style="color:#b76e00;">KKM DH...</span>
                        <button type="button" class="copy-btn" id="copy-content-btn">Sao chép</button>
                    </td>
                </tr>
            </table>

            <div style="background:#fff8f8; border:1px solid #f5cbd0; border-radius:8px; padding:12px; font-size:13px; color:#8f1f35; margin-bottom:15px; text-align:left;">
                <i class="fa-solid fa-circle-info"></i> <strong>Lưu ý:</strong> Vui lòng giữ nguyên nội dung chuyển khoản để hệ thống tự động xác nhận đơn hàng của bạn nhanh nhất.
            </div>

            <div id="payment-status-loader" style="display:flex; align-items:center; justify-content:center; gap:10px; margin: 15px 0 15px; padding: 12px; background: #f0f7f4; border: 1px solid #c2e3d2; border-radius: 8px; color: #1e5631; font-weight: 600; font-size: 14px;">
                <i class="fa-solid fa-spinner fa-spin" style="font-size: 16px; color: #2b8a3e;"></i>
                <span id="payment-status-text">Hệ thống đang chờ giao dịch chuyển khoản...</span>
            </div>

            <button type="button" class="btn-checkout-submit" id="btn-qr-completed" style="background:#1971c2; margin-top: 10px;">
                <i class="fa-solid fa-magnifying-glass"></i> Kiểm Tra Giao Dịch Ngay
            </button>
        </div>
    </div>

    <!-- Màn hình Đặt hàng thành công (Ẩn ban đầu) -->
    <div id="checkout-success-view" style="display: none;">
        <div class="success-card">
            <i class="fa-solid fa-circle-check success-icon"></i>
            <h2 style="font-size: 24px; color: var(--primary-dark); margin-bottom: 8px;">Đặt Hàng Thành Công!</h2>
            <p style="color: var(--text-muted); font-size: 15px;">Cảm ơn bạn đã mua sắm tại KKM Korean Cosmetics. Đơn hàng của bạn đang được chuẩn bị để giao đến bạn sớm nhất.</p>

            <div class="success-details">
                <div><strong>Mã đơn hàng:</strong> <span id="success-order-id" style="color:var(--primary-dark); font-weight:700;">#</span></div>
                <div><strong>Mã vận đơn:</strong> <span id="success-shipping-code" style="color:#1971c2; font-weight:700;">KKM...VN</span></div>
                <div><strong>Tổng tiền thanh toán:</strong> <span id="success-total-amount" style="color:var(--primary-color); font-weight:700;">0đ</span></div>
                <div><strong>Phương thức thanh toán:</strong> <span id="success-payment-method">COD</span></div>
                <div><strong>Người nhận:</strong> <span id="success-customer-name">...</span> (<span id="success-customer-phone">...</span>)</div>
                <div><strong>Dự kiến giao hàng:</strong> <span id="success-delivery-date">...</span></div>
            </div>

            <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
                <a href="{{ route('orders') }}" class="btn-primary"><i class="fa-solid fa-receipt" style="margin-right:6px;"></i>Xem Lịch Sử Đơn Hàng</a>
                <a href="{{ route('home') }}" class="btn-secondary">Tiếp Tục Mua Sắm</a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    let cart = [];
    try {
        cart = JSON.parse(localStorage.getItem('kkm_cart')) || [];
        if (!Array.isArray(cart)) cart = [];
    } catch (e) {
        cart = [];
    }

    const itemsCountEl = document.getElementById('checkout-items-count');
    const itemsListEl = document.getElementById('checkout-items-list');
    const subtotalEl = document.getElementById('checkout-subtotal-price');
    const totalEl = document.getElementById('checkout-total-price');
    const checkoutForm = document.getElementById('checkout-form');
    const submitBtn = document.getElementById('btn-submit-order');

    let createdOrderData = null;

    function generateUUID() {
        return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function(c) {
            var r = Math.random() * 16 | 0, v = c == 'x' ? r : (r & 0x3 | 0x8);
            return v.toString(16);
        });
    }
    let idempotencyKey = localStorage.getItem('kkm_checkout_idempotency_key') || generateUUID();
    localStorage.setItem('kkm_checkout_idempotency_key', idempotencyKey);

    // Radio styles
    const radioCOD = document.querySelector('input[name="payment_method"][value="COD"]');
    const radioBanking = document.querySelector('input[name="payment_method"][value="BANKING"]');
    const labelCOD = document.getElementById('label-pay-cod');
    const labelBanking = document.getElementById('label-pay-banking');

    if (radioCOD && radioBanking) {
        radioCOD.addEventListener('change', () => {
            labelCOD.classList.add('active');
            labelBanking.classList.remove('active');
        });
        radioBanking.addEventListener('change', () => {
            labelBanking.classList.add('active');
            labelCOD.classList.remove('active');
        });
    }

    // Render danh sách sản phẩm từ cart
    function renderCheckoutCart() {
        if (!cart || cart.length === 0) {
            itemsCountEl.textContent = '0';
            itemsListEl.innerHTML = `
                <div style="text-align:center; padding: 30px 0; color:var(--text-muted);">
                    <i class="fa-solid fa-basket-shopping" style="font-size:36px; margin-bottom:10px; display:block;"></i>
                    Giỏ hàng của bạn đang trống!
                    <div style="margin-top:15px;"><a href="{{ route('products') }}" class="btn-primary" style="font-size:13px; padding:8px 16px;">Mua sắm ngay</a></div>
                </div>
            `;
            subtotalEl.textContent = '0đ';
            totalEl.textContent = '0đ';
            if (submitBtn) submitBtn.disabled = true;
            return;
        }

        let totalCount = 0;
        let totalPrice = 0;
        let html = '';

        cart.forEach(item => {
            totalCount += item.quantity;
            const itemTotal = item.price * item.quantity;
            totalPrice += itemTotal;

            html += `
                <div class="cart-summary-item">
                    <div class="cart-summary-img">
                        ${item.image ? `<img src="images/${item.image}" alt="${item.name}">` : `<i class="fa-solid fa-bottle-droplet" style="color:var(--primary-color);"></i>`}
                    </div>
                    <div class="cart-summary-info">
                        <div class="cart-summary-name">${item.name}</div>
                        <div class="cart-summary-qty">${new Intl.NumberFormat('vi-VN').format(item.price)}đ x ${item.quantity}</div>
                    </div>
                    <div class="cart-summary-price">${new Intl.NumberFormat('vi-VN').format(itemTotal)}đ</div>
                </div>
            `;
        });

        itemsCountEl.textContent = totalCount;
        itemsListEl.innerHTML = html;
        subtotalEl.textContent = new Intl.NumberFormat('vi-VN').format(totalPrice) + 'đ';
        totalEl.textContent = new Intl.NumberFormat('vi-VN').format(totalPrice) + 'đ';
        if (submitBtn) submitBtn.disabled = false;
    }

    renderCheckoutCart();

    // Xử lý gửi đặt hàng
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            if (!cart || cart.length === 0) {
                alert('Giỏ hàng của bạn đang trống!');
                return;
            }

            const paymentMethod = document.querySelector('input[name="payment_method"]:checked')?.value || 'COD';
            const name = document.getElementById('buyer-name').value.trim();
            const phone = document.getElementById('buyer-phone').value.trim();
            const email = document.getElementById('buyer-email').value.trim();
            const address = document.getElementById('buyer-address').value.trim();
            const note = document.getElementById('buyer-note').value.trim();

            if (!name || !phone || !address) {
                alert('Vui lòng điền đầy đủ họ tên, số điện thoại và địa chỉ giao hàng.');
                return;
            }

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Đang xử lý đơn hàng...';

            try {
                const res = await fetch('{{ route("api", ["action" => "checkout"]) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        name, phone, email, address, note,
                        payment: paymentMethod,
                        cart,
                        idempotency_key: idempotencyKey
                    })
                });

                const result = await res.json();

                if (result.status !== 'success') {
                    alert(result.message || 'Đã có lỗi xảy ra khi tạo đơn hàng.');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fa-solid fa-lock"></i> Xác Nhận Đặt Hàng';
                    return;
                }

                createdOrderData = result;

                if (paymentMethod === 'BANKING') {
                    // Hiển thị màn hình QR chuyển khoản MB Bank
                    showQRPaymentView(result, phone);
                } else {
                    // COD: Chuyển thẳng đến màn hình thành công
                    localStorage.removeItem('kkm_cart');
                    if (window.clearCartState) window.clearCartState();
                    showSuccessView(result, 'Thanh toán khi nhận hàng (COD)');
                }
            } catch (err) {
                console.error(err);
                alert('Không thể kết nối tới máy chủ. Vui lòng thử lại sau.');
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fa-solid fa-lock"></i> Xác Nhận Đặt Hàng';
            }
        });
    }

    let checkPaymentInterval = null;

    function showQRPaymentView(order, phone) {
        document.getElementById('checkout-main-view').style.display = 'none';
        document.getElementById('checkout-qr-view').style.display = 'block';
        window.scrollTo({ top: 0, behavior: 'smooth' });

        const amount = Number(order.total_amount);
        const orderId = order.order_id;
        const transferContent = `KKM DH${orderId} ${phone}`;

        document.getElementById('qr-bank-amount').textContent = new Intl.NumberFormat('vi-VN').format(amount) + 'đ';
        document.getElementById('qr-bank-content').textContent = transferContent;

        const copyAmountBtn = document.getElementById('copy-amount-btn');
        if (copyAmountBtn) {
            copyAmountBtn.onclick = () => copyText(amount.toString(), 'Đã sao chép số tiền!');
        }
        const copyContentBtn = document.getElementById('copy-content-btn');
        if (copyContentBtn) {
            copyContentBtn.onclick = () => copyText(transferContent, 'Đã sao chép nội dung chuyển khoản!');
        }

        // VietQR link
        const qrUrl = `https://img.vietqr.io/image/MB-0362614245-compact2.png?amount=${amount}&addInfo=${encodeURIComponent(transferContent)}&accountName=LE%20TRAN%20KHOI%20NGUYEN`;
        document.getElementById('qr-code-img').src = qrUrl;

        const loaderText = document.getElementById('payment-status-text');

        // Hàm kiểm tra thanh toán
        const verifyPayment = async (isManual = false) => {
            if (isManual) {
                loaderText.textContent = 'Đang kiểm tra giao dịch tức thời...';
            }
            try {
                const res = await fetch(`{{ route("api") }}?action=check_payment&order_id=${orderId}`);
                const data = await res.json();
                
                if (data.status === 'success' && data.paid === true) {
                    if (checkPaymentInterval) clearInterval(checkPaymentInterval);
                    localStorage.removeItem('kkm_cart');
                    if (window.clearCartState) window.clearCartState();
                    document.getElementById('checkout-qr-view').style.display = 'none';
                    showSuccessView(order, 'Chuyển khoản QR ngân hàng (MB Bank)');
                    return true;
                } else if (isManual) {
                    loaderText.textContent = 'Hệ thống chưa tìm thấy giao dịch. Vui lòng chuyển khoản đúng nội dung.';
                    setTimeout(() => {
                        loaderText.textContent = 'Hệ thống đang chờ giao dịch chuyển khoản...';
                    }, 4000);
                }
            } catch (err) {
                console.error("Lỗi khi kiểm tra thanh toán:", err);
            }
            return false;
        };

        // Bắt đầu tự động kiểm tra mỗi 3 giây
        if (checkPaymentInterval) clearInterval(checkPaymentInterval);
        checkPaymentInterval = setInterval(() => {
            verifyPayment(false);
        }, 3000);

        // Bấm nút kiểm tra thủ công (cưỡng bức kiểm tra ngay lập tức)
        const qrCompletedBtn = document.getElementById('btn-qr-completed');
        qrCompletedBtn.onclick = async () => {
            qrCompletedBtn.disabled = true;
            const originalHTML = qrCompletedBtn.innerHTML;
            qrCompletedBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Đang Kiểm Tra...';
            
            const isPaid = await verifyPayment(true);
            
            if (!isPaid) {
                setTimeout(() => {
                    qrCompletedBtn.disabled = false;
                    qrCompletedBtn.innerHTML = originalHTML;
                }, 2000);
            }
        };

        // Dọn dẹp interval khi rời trang
        window.addEventListener('beforeunload', () => {
            if (checkPaymentInterval) clearInterval(checkPaymentInterval);
        });
    }

    function showSuccessView(order, paymentMethodName) {
        localStorage.removeItem('kkm_checkout_idempotency_key');
        document.getElementById('checkout-main-view').style.display = 'none';
        document.getElementById('checkout-qr-view').style.display = 'none';
        document.getElementById('checkout-success-view').style.display = 'block';
        window.scrollTo({ top: 0, behavior: 'smooth' });

        document.getElementById('success-order-id').textContent = '#' + order.order_id;
        document.getElementById('success-shipping-code').textContent = order.shipping_code || 'Chờ cập nhật';
        document.getElementById('success-total-amount').textContent = new Intl.NumberFormat('vi-VN').format(order.total_amount) + 'đ';
        document.getElementById('success-payment-method').textContent = paymentMethodName;
        document.getElementById('success-customer-name').textContent = order.customer_name || document.getElementById('buyer-name').value;
        document.getElementById('success-customer-phone').textContent = order.customer_phone || document.getElementById('buyer-phone').value;
        document.getElementById('success-delivery-date').textContent = order.estimated_delivery_date ? formatDate(order.estimated_delivery_date) : 'Trong 3 ngày làm việc';
    }

    function formatDate(dateStr) {
        const parts = dateStr.split('-');
        if (parts.length === 3) return `${parts[2]}/${parts[1]}/${parts[0]}`;
        return dateStr;
    }
});

window.copyText = function(text, successMsg) {
    navigator.clipboard.writeText(text).then(() => {
        alert(successMsg || 'Đã sao chép!');
    }).catch(() => {
        const input = document.createElement('input');
        input.value = text;
        document.body.appendChild(input);
        input.select();
        document.execCommand('copy');
        document.body.removeChild(input);
        alert(successMsg || 'Đã sao chép!');
    });
};
</script>
@endpush
@endsection
