@extends('layouts.app')

@section('content')
<style>
.kkm-cart-page-wrap {
    max-width: 1200px;
    margin: 0 auto;
    padding: 40px 24px 80px;
}
.kkm-cart-header {
    margin-bottom: 32px;
}
.kkm-cart-header h1 {
    font-size: 32px;
    font-weight: 700;
    color: var(--ink);
    margin-bottom: 6px;
}
.kkm-cart-header p {
    color: var(--muted);
    font-size: 15px;
}

/* Empty Cart State */
.kkm-cart-empty-box {
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 24px;
    padding: 72px 24px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(37, 75, 56, 0.05);
}

/* Active Cart Grid */
.kkm-cart-grid {
    display: grid;
    grid-template-columns: 1fr 340px;
    gap: 32px;
    align-items: start;
}
@media (max-width: 900px) {
    .kkm-cart-grid {
        grid-template-columns: 1fr;
    }
}

.kkm-cart-table-card {
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 24px;
    box-shadow: 0 10px 25px rgba(37, 75, 56, 0.04);
    overflow-x: auto;
}
.kkm-cart-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 600px;
}
.kkm-cart-table th {
    text-align: left;
    padding: 14px 16px;
    font-size: 13.5px;
    font-weight: 700;
    color: var(--forest);
    border-bottom: 1.5px solid var(--sage);
    text-transform: uppercase;
    letter-spacing: 0.05em;
}
.kkm-cart-table td {
    padding: 18px 16px;
    border-bottom: 1px solid var(--border);
    vertical-align: middle;
}

/* Summary Card */
.kkm-cart-summary-card {
    background: var(--sage);
    border: 1px solid var(--border);
    border-radius: 24px;
    padding: 28px;
    box-shadow: 0 10px 30px rgba(37, 75, 56, 0.06);
}
.kkm-cart-summary-title {
    font-size: 20px;
    font-weight: 700;
    color: var(--forest);
    margin-bottom: 20px;
    padding-bottom: 12px;
    border-bottom: 1px solid var(--border);
}
.kkm-summary-row {
    display: flex;
    justify-content: space-between;
    font-size: 15px;
    color: var(--ink);
    margin-bottom: 12px;
}
.kkm-summary-total-row {
    display: flex;
    justify-content: space-between;
    font-size: 20px;
    font-weight: 700;
    color: var(--forest);
    padding-top: 16px;
    margin-top: 16px;
    border-top: 1.5px dashed var(--border);
    margin-bottom: 24px;
}
</style>

<div class="kkm-cart-page-wrap">
    <div class="kkm-cart-header">
        <p class="kkm-section-kicker">MUA SẮM TIỆN LỢI</p>
        <h1>Giỏ hàng của bạn</h1>
        <p>Kiểm tra các sản phẩm đã chọn trước khi tiến hành thanh toán an toàn.</p>
    </div>

    <!-- Giỏ Hàng Trống -->
    <div id="cart-empty-layout" class="kkm-cart-empty-box" style="display:none;">
        <i class="fa-solid fa-bag-shopping" style="font-size: 52px; color: var(--olive); margin-bottom: 20px; display:block;"></i>
        <h2 style="font-size: 22px; font-weight: 700; color: var(--ink); margin-bottom: 8px;">Giỏ hàng của bạn đang trống</h2>
        <p style="font-size: 15px; color: var(--muted); max-width: 420px; margin: 0 auto 28px;">
            Hãy khám phá các sản phẩm chăm sóc da và trang điểm chính hãng để tìm ra món đồ bạn yêu thích.
        </p>
        <a href="{{ route('products') }}" class="pill-btn-forest">
            Khám phá sản phẩm ngay
        </a>
    </div>

    <!-- Giỏ Hàng Có Sản Phẩm -->
    <div id="cart-active-layout" class="kkm-cart-grid" style="display:none;">
        <div>
            <div class="kkm-cart-table-card">
                <table class="kkm-cart-table">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th style="text-align:center;">Đơn giá</th>
                            <th style="text-align:center;">Số lượng</th>
                            <th style="text-align:right;">Thành tiền</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="cart-page-table-body"></tbody>
                </table>
            </div>

            <div style="display:flex; justify-content:space-between; align-items:center; margin-top:24px; flex-wrap:wrap; gap:12px;">
                <a href="{{ route('products') }}" class="pill-btn-outline" style="font-size:13.5px;">
                    &larr; Tiếp tục mua sắm
                </a>
                <button type="button" class="pill-btn-outline" onclick="clearFullCart()" style="color:#dc2626 !important; border-color:#dc2626; font-size:13.5px;">
                    <i class="fa-regular fa-trash-can"></i> Xóa toàn bộ giỏ hàng
                </button>
            </div>
        </div>

        <!-- Sidebar Tóm Tắt Đơn Hàng -->
        <aside class="kkm-cart-summary-card">
            <h2 class="kkm-cart-summary-title">Tóm tắt đơn hàng</h2>

            <div class="kkm-summary-row">
                <span>Tạm tính</span>
                <strong id="checkout-subtotal">0 ₫</strong>
            </div>

            <div class="kkm-summary-row">
                <span>Vận chuyển</span>
                <span style="color:var(--forest); font-weight:600;">Miễn phí (từ 500k)</span>
            </div>

            <div class="kkm-summary-row">
                <span>Bảo hiểm hàng hóa</span>
                <span style="color:var(--muted);">Đã bao gồm</span>
            </div>

            <div class="kkm-summary-total-row">
                <span>Tổng thanh toán</span>
                <strong id="checkout-total">0 ₫</strong>
            </div>

            <a href="{{ route('checkout') }}" class="pill-btn-forest" style="width:100%; text-align:center; padding:14px 20px;">
                Tiến hành thanh toán <i class="fa-solid fa-arrow-right" style="font-size:12px; margin-left:6px;"></i>
            </a>

            <div style="display:flex; flex-direction:column; gap:8px; margin-top:20px; font-size:12px; color:var(--muted); text-align:center;">
                <span><i class="fa-solid fa-lock"></i> Thanh toán an toàn và bảo mật 100%</span>
                <span><i class="fa-solid fa-rotate-left"></i> Đổi trả dễ dàng trong vòng 7 ngày</span>
            </div>
        </aside>
    </div>
</div>
@endsection
