@extends('layouts.app')

@section('content')
<section class="section-padding">
	<div class="container">
		<div class="section-title"><h1>Giỏ hàng</h1><p>Các sản phẩm bạn đã chọn</p></div>
		<div id="cart-empty-layout" style="display:none; text-align:center; padding:40px 0;">
			<p>Giỏ hàng đang trống.</p>
			<a class="btn-primary" href="{{ route('products') }}">Tiếp tục mua sắm</a>
		</div>
		<div id="cart-active-layout" style="display:none; grid-template-columns:1fr 300px; gap:30px; align-items:start;">
			<div style="overflow-x:auto;">
				<table class="cart-page-table" style="width:100%; border-collapse:collapse; min-width:650px;">
					<thead><tr><th style="text-align:left; padding:12px;">Sản phẩm</th><th style="padding:12px;">Đơn giá</th><th style="padding:12px;">Số lượng</th><th style="text-align:right; padding:12px;">Thành tiền</th><th></th></tr></thead>
					<tbody id="cart-page-table-body"></tbody>
				</table>
				<button type="button" class="btn-secondary" onclick="clearFullCart()" style="margin-top:20px;">Xóa giỏ hàng</button>
			</div>
			<aside style="border:1px solid #eadfe0; padding:22px; border-radius:6px;"><h2 style="margin-top:0;">Tóm tắt đơn hàng</h2><div style="display:flex; justify-content:space-between; margin-bottom:18px;"><span>Tạm tính</span><strong id="checkout-subtotal">0đ</strong></div><div style="display:flex; justify-content:space-between; border-top:1px solid #eadfe0; padding-top:16px; margin-bottom:20px;"><span>Tổng cộng</span><strong id="checkout-total">0đ</strong></div><a class="btn-primary" href="{{ route('checkout') }}">Thanh toán</a></aside>
		</div>
	</div>
</section>
@endsection
