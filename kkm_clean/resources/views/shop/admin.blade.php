@extends('layouts.app')

@section('content')
<style>
	.admin-wrap { max-width: 1180px; margin: 0 auto; padding: 42px 20px 80px; }
	.admin-login { max-width: 430px; margin: 30px auto; background: #fff; padding: 32px; border: 1px solid #eadfe0; border-radius: 8px; }
	.admin-login h1 { margin: 0 0 8px; }
	.admin-login p { color: #6b7280; margin-bottom: 24px; }
	.admin-field { display: block; margin: 15px 0; font-weight: 600; font-size: 14px; }
	.admin-field input, .admin-table select { width: 100%; padding: 10px 12px; margin-top: 6px; border: 1px solid #d7cacc; border-radius: 4px; font: inherit; }
	.admin-top { display:flex; justify-content:space-between; gap:20px; align-items:center; margin-bottom:28px; }
	.admin-top a { color:#9b3d53; font-weight:600; }
	.admin-stats { display:grid; grid-template-columns:repeat(3, 1fr); gap:16px; margin-bottom:28px; }
	.admin-stat, .admin-panel { background:#fff; border:1px solid #eadfe0; border-radius:8px; padding:20px; }
	.admin-stat small { display:block; color:#6b7280; text-transform:uppercase; font-weight:700; font-size:11px; }
	.admin-stat strong { display:block; font-size:27px; margin-top:7px; color:#7d3048; }
	.admin-grid { display:flex; flex-direction:column; gap:30px; }
	.pagination { display: flex; gap: 6px; list-style: none; padding: 0; margin: 20px 0; justify-content: center; }
	.pagination li { display: inline-block; }
	.pagination li a, .pagination li span { display: block; padding: 8px 14px; border: 1px solid #eadfe0; border-radius: 4px; color: #7d3048; text-decoration: none; font-weight: 600; font-size: 13px; transition: all 0.18s ease; }
	.pagination li a:hover { background: #9b3d53; color: #fff; border-color: #9b3d53; }
	.pagination li.active span { background: #7d3048; color: #fff; border-color: #7d3048; }
	.pagination li.disabled span { color: #ccc; cursor: not-allowed; }
	.admin-panel h2 { font-size:18px; margin:0 0 16px; }
	.admin-table { width:100%; border-collapse:collapse; font-size:13px; }
	.admin-table th, .admin-table td { padding:11px 8px; border-bottom:1px solid #f0e8e9; text-align:left; vertical-align:top; }
	.admin-table th { color:#6b7280; font-size:11px; text-transform:uppercase; }
	.admin-order { border:1px solid #eadfe0; border-radius:6px; margin-bottom:12px; padding:14px; }
	.admin-order-head { display:flex; justify-content:space-between; gap:12px; align-items:start; }
	.admin-order-items { color:#6b7280; font-size:13px; margin:10px 0; }
	.admin-actions { display:flex; gap:8px; align-items:center; margin-top:12px; }
	.admin-actions select { max-width:150px; }
	.admin-actions button { border:0; border-radius:4px; padding:9px 12px; cursor:pointer; font-weight:600; }
	.admin-save { background:#9b3d53; color:#fff; }
	.admin-delete { background:#fbe4e6; color:#a3293f; }
	.admin-actions button, .admin-customer-search button, .admin-customer-form button { transition: transform .18s ease, box-shadow .18s ease, background-color .18s ease; }
	.admin-actions button:hover, .admin-customer-search button:hover, .admin-customer-form button:hover { transform: translateY(-2px); box-shadow: 0 5px 12px rgba(125, 48, 72, .2); }
	.admin-actions button:active, .admin-customer-search button:active, .admin-customer-form button:active { transform: translateY(0); box-shadow: none; }
	.admin-actions button:focus-visible, .admin-customer-search button:focus-visible, .admin-customer-form button:focus-visible, .admin-top a:focus-visible, .admin-customer-form summary:focus-visible, .admin-inline-form input:focus-visible, .admin-customer-search input:focus-visible { outline: 3px solid rgba(155, 61, 83, .25); outline-offset: 2px; }
	.admin-delete:hover { background:#f5cbd0; color:#8f1f35; box-shadow: 0 5px 12px rgba(163, 41, 63, .16); }
	.admin-save:hover { background:#7d3048; }
	.admin-customer-search input, .admin-inline-form input { transition: border-color .18s ease, box-shadow .18s ease; }
	.admin-customer-search input:hover, .admin-inline-form input:hover { border-color:#b98996; }
	.admin-customer-search input:focus, .admin-inline-form input:focus { border-color:#9b3d53; box-shadow:0 0 0 3px rgba(155, 61, 83, .12); outline:0; }
	.admin-order { transition: border-color .18s ease, box-shadow .18s ease, transform .18s ease; }
	.admin-order:hover { border-color:#c99eaa; box-shadow:0 6px 16px rgba(55, 34, 39, .08); transform:translateY(-1px); }
	.admin-table tbody tr { transition: background-color .18s ease; }
	.admin-table tbody tr:hover { background:#fff8f8; }
	.admin-alert { padding:12px 14px; border-radius:5px; margin-bottom:18px; background:#e5f6ea; color:#176b35; }
	.admin-error { background:#fde8e8; color:#a3293f; }
	.admin-customer-search { display:flex; gap:8px; margin-bottom:14px; }
	.admin-customer-search input { flex:1; min-width:0; padding:9px; border:1px solid #d7cacc; border-radius:4px; }
	.admin-customer-form { border:1px solid #eadfe0; padding:10px; margin-bottom:16px; }
	.admin-customer-form summary { cursor:pointer; color:#7d3048; font-weight:700; }
	.admin-customer-form summary:hover, .admin-table details summary:hover { color:#9b3d53; text-decoration:underline; }
	.admin-table details summary { cursor:pointer; color:#7d3048; font-weight:600; margin-top:6px; transition: color .18s ease, transform .18s ease; }
	.admin-table details summary:hover { transform: translateX(2px); }
	.admin-customer-form label, .admin-inline-form input { display:block; width:100%; margin-top:8px; }
	.admin-customer-form input, .admin-inline-form input { padding:8px; border:1px solid #d7cacc; border-radius:4px; }
	.admin-customer-form button { margin-top:10px; }
	.admin-inline-form { min-width:220px; padding-top:8px; }
	.admin-inline-form button { margin-top:8px; }
	@media (max-width: 800px) { .admin-stats, .admin-grid { grid-template-columns:1fr; } .admin-top { align-items:flex-start; flex-direction:column; } }
</style>

@if (!$authenticated)
	<div class="admin-wrap">
		<form class="admin-login" method="post" action="{{ route('admin.action') }}">
			@csrf
			<h1>Quản trị KKM</h1>
			<p>Đăng nhập để quản lý khách hàng và đơn hàng.</p>
			@if(session('error')) <div class="admin-alert admin-error">{{ session('error') }}</div> @endif
			<label class="admin-field">Email<input type="email" name="email" required autocomplete="username"></label>
			<label class="admin-field">Mật khẩu<input type="password" name="password" required autocomplete="current-password"></label>
			<input type="hidden" name="action" value="login">
			<button class="btn-primary" type="submit">Đăng nhập quản trị</button>
		</form>
	</div>
@else
	<div class="admin-wrap">
		<div class="admin-top"><div><h1>Hệ thống quản trị KKM</h1><p>Xin chào, {{ $adminName }}.</p></div><a href="{{ route('admin', ['action' => 'logout']) }}">Đăng xuất</a></div>
		@if(session('success')) <div class="admin-alert">{{ session('success') }}</div> @endif
		<div class="admin-stats">
			<div class="admin-stat"><small>Khách hàng</small><strong>{{ $stats['users'] }}</strong></div>
			<div class="admin-stat"><small>Đơn hàng</small><strong>{{ $stats['orders'] }}</strong></div>
			<div class="admin-stat"><small>Doanh thu thực</small><strong>{{ number_format($stats['revenue'], 0, ',', '.') }}đ</strong></div>
		</div>
		<div class="admin-grid">
			<section class="admin-panel"><h2>Tài khoản khách hàng</h2>
			<form method="get" action="{{ route('admin') }}" class="admin-customer-search">
				<input type="search" name="customer_search" value="{{ $customerSearch }}" placeholder="Tìm tên, email hoặc số điện thoại">
				@if($orderSearch) <input type="hidden" name="order_search" value="{{ $orderSearch }}"> @endif
				@if($orderStatus) <input type="hidden" name="order_status" value="{{ $orderStatus }}"> @endif
				<button class="admin-save" type="submit">Tìm kiếm</button>
			</form>
			<details class="admin-customer-form"><summary>Thêm khách hàng</summary><form method="post" action="{{ route('admin.action') }}">@csrf<input type="hidden" name="action" value="customer_create"><label>Họ tên<input name="fullname" required></label><label>Email<input type="email" name="email" required></label><label>Số điện thoại<input name="phone"></label><label>Địa chỉ<input name="address"></label><label>Mật khẩu<input type="password" name="password" required minlength="6"></label><button class="admin-save" type="submit">Tạo tài khoản</button></form></details>
			<table class="admin-table"><thead><tr><th>Khách hàng</th><th>Liên hệ</th><th>Thao tác</th></tr></thead><tbody>
			@forelse($users as $user)<tr><td><strong>{{ $user->fullname ?: $user->name }}</strong><details><summary>Sửa thông tin</summary><form method="post" action="{{ route('admin.action') }}" class="admin-inline-form">@csrf<input type="hidden" name="action" value="customer_update"><input type="hidden" name="customer_id" value="{{ $user->id }}"><input name="fullname" value="{{ $user->fullname ?: $user->name }}" required><input type="email" name="email" value="{{ $user->email }}" required><input name="phone" value="{{ $user->phone }}" placeholder="Số điện thoại"><input name="address" value="{{ $user->address }}" placeholder="Địa chỉ"><input type="password" name="password" placeholder="Mật khẩu mới"><button class="admin-save" type="submit">Lưu sửa</button></form></details></td><td>{{ $user->email }}<br>{{ $user->phone ?: '-' }}</td><td><form method="post" action="{{ route('admin.action') }}">@csrf<input type="hidden" name="action" value="customer_delete"><input type="hidden" name="customer_id" value="{{ $user->id }}"><button class="admin-delete" type="submit" onclick="return confirm('Xóa khách hàng này?')">Xóa</button></form></td></tr>@empty<tr><td colspan="3">Không tìm thấy khách hàng.</td></tr>@endforelse
			</tbody></table>
			<div style="margin-top: 15px;">
				{{ $users->appends(request()->except('customers_page'))->links('pagination::bootstrap-4') }}
			</div>
			</section>

			<section class="admin-panel"><h2>Quản lý đơn hàng</h2>
			<form method="get" action="{{ route('admin') }}" class="admin-customer-search">
				<input type="search" name="order_search" value="{{ $orderSearch }}" placeholder="Tìm mã đơn, tên, sđt, email, vận đơn...">
				<select name="order_status" style="width: auto; padding: 9px; border: 1px solid #d7cacc; border-radius: 4px; font: inherit;">
					<option value="">Tất cả trạng thái</option>
					<option value="Pending" @selected($orderStatus === 'Pending')>Chờ xử lý</option>
					<option value="Delivering" @selected($orderStatus === 'Delivering')>Đang giao</option>
					<option value="Completed" @selected($orderStatus === 'Completed')>Hoàn thành</option>
					<option value="Cancelled" @selected($orderStatus === 'Cancelled')>Đã hủy</option>
				</select>
				@if($customerSearch) <input type="hidden" name="customer_search" value="{{ $customerSearch }}"> @endif
				<button class="admin-save" type="submit">Lọc đơn</button>
			</form>
			@forelse($orders as $order)
				<article class="admin-order"><div class="admin-order-head"><div><strong>Đơn #{{ $order->id }}</strong><br><small>{{ $order->customer_name }} · {{ $order->customer_phone }}</small></div><strong>{{ number_format($order->total_amount, 0, ',', '.') }}đ</strong></div>
					<div class="admin-order-items">@foreach($items->get($order->id, []) as $item){{ $item->product_name }} x {{ $item->quantity }}<br>@endforeach</div>
					<small>{{ $order->customer_address }} · {{ $order->payment_method }} · Trạng thái: <span style="font-weight: bold; color: #9b3d53;">{{ $order->status }}</span></small>
					<div class="admin-actions"><form method="post" action="{{ route('admin.action') }}">@csrf<input type="hidden" name="action" value="status"><input type="hidden" name="order_id" value="{{ $order->id }}"><select name="status"><option value="Pending" @selected($order->status === 'Pending')>Chờ xử lý</option><option value="Delivering" @selected($order->status === 'Delivering')>Đang giao</option><option value="Completed" @selected($order->status === 'Completed')>Hoàn thành</option><option value="Cancelled" @selected($order->status === 'Cancelled')>Đã hủy</option></select><button class="admin-save" type="submit">Lưu trạng thái</button></form><form method="post" action="{{ route('admin.action') }}">@csrf<input type="hidden" name="action" value="delete"><input type="hidden" name="order_id" value="{{ $order->id }}"><button class="admin-delete" type="submit" onclick="return confirm('Xóa đơn hàng này?')">Xóa đơn</button></form></div>
				</article>
			@empty <p>Chưa có đơn hàng.</p> @endforelse
			<div style="margin-top: 15px;">
				{{ $orders->appends(request()->except('orders_page'))->links('pagination::bootstrap-4') }}
			</div>
			</section>
		</div>
	</div>
@endif
@endsection
