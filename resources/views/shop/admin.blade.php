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
		<div class="admin-stats" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
			<div class="admin-stat"><small>Khách hàng</small><strong>{{ $stats['users'] }}</strong></div>
			<div class="admin-stat"><small>Đơn hàng</small><strong>{{ $stats['orders'] }}</strong></div>
			<div class="admin-stat"><small>Bài viết Blog (MongoDB)</small><strong>{{ $stats['posts'] ?? 0 }}</strong></div>
			<div class="admin-stat"><small>Doanh thu thực</small><strong>{{ number_format($stats['revenue'], 0, ',', '.') }}đ</strong></div>
		</div>
		<div class="admin-grid">
			<!-- Phân Hệ Quản Lý Bài Viết Blog (MongoDB via Next.js API) -->
			<section class="admin-panel" style="border-top: 4px solid #588B83;">
				<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; flex-wrap:wrap; gap:10px;">
					<div>
						<h2 style="margin:0; color:#2D3A37; display:flex; align-items:center; gap:8px;">
							<i class="fa-solid fa-newspaper" style="color:#588B83;"></i> Quản lý bài viết Blog
						</h2>
						<small style="color:#64748b;">Lưu trữ trên <strong>MongoDB</strong> thông qua <strong>Next.js REST API</strong></small>
					</div>
					<div style="display:flex; gap:10px; align-items:center;">
						<span style="font-size:12px; background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0; padding:4px 10px; border-radius:20px; font-weight:600;">
							<i class="fa-solid fa-circle-check"></i> MongoDB Connected
						</span>
						<a href="{{ route('blog') }}" target="_blank" style="font-size:13px; color:#588B83; text-decoration:none; font-weight:600; display:flex; align-items:center; gap:4px;">
							Xem trang Blog <i class="fa-solid fa-arrow-up-right-from-square"></i>
						</a>
					</div>
				</div>

				<!-- Form Thêm Bài Viết Mới -->
				<details class="admin-customer-form" style="border-color:#D8E7DD; background:#F5F9F6;">
					<summary style="color:#588B83; font-size:14px;"><i class="fa-solid fa-plus-circle"></i> Viết bài đăng mới vào MongoDB</summary>
					<form method="post" action="{{ route('admin.action') }}" enctype="multipart/form-data" style="margin-top:14px;">
						@csrf
						<input type="hidden" name="action" value="blog_create">
						
						<div style="display:grid; grid-template-columns: 2fr 1fr; gap:14px;">
							<div>
								<label style="font-weight:600; font-size:13px;">Tiêu đề bài viết <span style="color:#e11d48;">*</span>
									<input name="title" required placeholder="Nhập tiêu đề hấp dẫn..." style="width:100%; padding:9px; border:1px solid #d7cacc; border-radius:4px; margin-top:4px;">
								</label>
							</div>
							<div>
								<label style="font-weight:600; font-size:13px;">Chuyên mục
									<select name="category" style="width:100%; padding:9px; border:1px solid #d7cacc; border-radius:4px; margin-top:4px; font:inherit;">
										<option value="Sản Phẩm Mới">Sản Phẩm Mới</option>
										<option value="Sản Phẩm Nên Mua">Sản Phẩm Nên Mua</option>
										<option value="Bí Quyết Làm Đẹp">Bí Quyết Làm Đẹp</option>
										<option value="Đánh Giá Sản Phẩm">Đánh Giá Sản Phẩm</option>
									</select>
								</label>
							</div>
						</div>

						<div style="display:grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap:12px; margin-top:10px;">
							<div>
								<label style="font-weight:600; font-size:13px;">Tác giả
									<input name="author" value="Minh Anh - KKM Specialist" style="width:100%; padding:9px; border:1px solid #d7cacc; border-radius:4px; margin-top:4px;">
								</label>
							</div>
							<div>
								<label style="font-weight:600; font-size:13px;">Thời gian đọc
									<input name="read_time" value="5 phút đọc" placeholder="ví dụ: 5 phút đọc" style="width:100%; padding:9px; border:1px solid #d7cacc; border-radius:4px; margin-top:4px;">
								</label>
							</div>
							<div>
								<label style="font-weight:600; font-size:13px;">Tải ảnh bìa (lưu MongoDB)
									<input type="file" name="thumbnail_file" accept="image/*" style="width:100%; padding:6px; border:1px dashed #588B83; border-radius:4px; margin-top:4px; background:#fff; font-size:12px;">
								</label>
							</div>
							<div>
								<label style="font-weight:600; font-size:13px;">Hoặc link / tên ảnh
									<input name="thumbnail" value="kkm_prod_1.jpg" placeholder="kkm_prod_1.jpg hoặc URL" style="width:100%; padding:9px; border:1px solid #d7cacc; border-radius:4px; margin-top:4px;">
								</label>
							</div>
						</div>

						<div style="margin-top:10px;">
							<label style="font-weight:600; font-size:13px;">Đoạn trích tóm tắt (Excerpt)
								<input name="excerpt" placeholder="Tóm tắt ngắn gọn hiển thị ở danh sách bài viết..." style="width:100%; padding:9px; border:1px solid #d7cacc; border-radius:4px; margin-top:4px;">
							</label>
						</div>

						<div style="margin-top:10px;">
							<label style="font-weight:600; font-size:13px;">Nội dung bài viết (HTML / Text) <span style="color:#e11d48;">*</span>
								<textarea name="content" required rows="6" placeholder="<p class='blog-lead'>Đoạn mở đầu...</p><h2>1. Tiêu đề mục</h2><p>Nội dung chi tiết...</p>" style="width:100%; padding:10px; border:1px solid #d7cacc; border-radius:4px; font-family:inherit; font-size:13px; margin-top:4px;"></textarea>
							</label>
						</div>

						<div style="margin-top:12px; display:flex; align-items:center; gap:8px;">
							<input type="checkbox" name="is_featured" id="is_featured_new" value="1" style="width:auto; margin:0;">
							<label for="is_featured_new" style="font-size:13px; font-weight:600; cursor:pointer;">Đặt làm bài viết Tiêu Điểm (Featured Banner)</label>
						</div>

						<button class="admin-save" type="submit" style="margin-top:14px; background:#588B83;">
							<i class="fa-solid fa-paper-plane"></i> Đăng bài viết lên MongoDB
						</button>
					</form>
				</details>

				<!-- Bảng Danh Sách Bài Viết Blog -->
				<div style="overflow-x:auto; margin-top:16px;">
					<table class="admin-table">
						<thead>
							<tr>
								<th style="width:60px;">Ảnh</th>
								<th>Tiêu đề bài viết</th>
								<th>Chuyên mục</th>
								<th>Tác giả / Views</th>
								<th style="width:180px;">Thao tác</th>
							</tr>
						</thead>
						<tbody>
							@forelse($blogPosts as $post)
							<tr>
								<td>
									<img src="{{ \App\Services\BlogService::getImageUrl($post->thumbnail ?? 'kkm_prod_1.jpg') }}" 
										 alt="Thumb" 
										 style="width:50px; height:50px; object-fit:cover; border-radius:4px; border:1px solid #e2e8f0;">
								</td>
								<td>
									<a href="{{ route('blog.show', $post->slug) }}" target="_blank" style="font-weight:700; color:#1e293b; text-decoration:none; display:inline-block; margin-bottom:4px;">
										{{ $post->title }}
									</a>
									@if(!empty($post->is_featured))
										<span style="font-size:10px; background:#fef3c7; color:#b45309; padding:2px 6px; border-radius:4px; font-weight:700; margin-left:4px;">TIÊU ĐIỂM</span>
									@endif
									<div style="font-size:12px; color:#64748b; line-height:1.4;">
										{{ Str::limit($post->excerpt ?? strip_tags($post->content), 85) }}
									</div>

									<!-- Form Sửa Bài Viết Dropdown -->
									<details style="margin-top:8px;">
										<summary style="cursor:pointer; color:#588B83; font-weight:600; font-size:12px;">
											<i class="fa-solid fa-pen-to-square"></i> Chỉnh sửa bài viết
										</summary>
										<form method="post" action="{{ route('admin.action') }}" enctype="multipart/form-data" class="admin-inline-form" style="background:#f8fafc; padding:12px; border:1px solid #cbd5e1; border-radius:6px; margin-top:8px;">
											@csrf
											<input type="hidden" name="action" value="blog_update">
											<input type="hidden" name="post_id" value="{{ $post->id ?? $post->_id }}">

											<label style="font-size:12px; font-weight:600;">Tiêu đề:
												<input name="title" value="{{ $post->title }}" required style="width:100%; padding:6px; font-size:12px; margin-top:2px;">
											</label>

											<div style="display:grid; grid-template-columns: 1fr 1fr; gap:8px; margin-top:6px;">
												<label style="font-size:12px; font-weight:600;">Chuyên mục:
													<select name="category" style="width:100%; padding:6px; font-size:12px; margin-top:2px;">
														<option value="Sản Phẩm Mới" @selected(($post->category ?? '') === 'Sản Phẩm Mới')>Sản Phẩm Mới</option>
														<option value="Sản Phẩm Nên Mua" @selected(($post->category ?? '') === 'Sản Phẩm Nên Mua')>Sản Phẩm Nên Mua</option>
														<option value="Bí Quyết Làm Đẹp" @selected(($post->category ?? '') === 'Bí Quyết Làm Đẹp')>Bí Quyết Làm Đẹp</option>
														<option value="Đánh Giá Sản Phẩm" @selected(($post->category ?? '') === 'Đánh Giá Sản Phẩm')>Đánh Giá Sản Phẩm</option>
													</select>
												</label>
												<label style="font-size:12px; font-weight:600;">Tác giả:
													<input name="author" value="{{ $post->author }}" style="width:100%; padding:6px; font-size:12px; margin-top:2px;">
												</label>
											</div>

											<div style="display:grid; grid-template-columns: 1fr 1fr 1fr; gap:8px; margin-top:6px;">
												<label style="font-size:12px; font-weight:600;">Tải ảnh mới:
													<input type="file" name="thumbnail_file" accept="image/*" style="width:100%; padding:4px; font-size:11px; margin-top:2px; border:1px dashed #588B83; border-radius:4px; background:#fff;">
												</label>
												<label style="font-size:12px; font-weight:600;">Link/tên ảnh:
													<input name="thumbnail" value="{{ $post->thumbnail }}" style="width:100%; padding:6px; font-size:12px; margin-top:2px;">
												</label>
												<label style="font-size:12px; font-weight:600;">Thời gian:
													<input name="read_time" value="{{ $post->read_time }}" style="width:100%; padding:6px; font-size:12px; margin-top:2px;">
												</label>
											</div>

											<label style="font-size:12px; font-weight:600; display:block; margin-top:6px;">Tóm tắt:
												<input name="excerpt" value="{{ $post->excerpt }}" style="width:100%; padding:6px; font-size:12px; margin-top:2px;">
											</label>

											<label style="font-size:12px; font-weight:600; display:block; margin-top:6px;">Nội dung:
												<textarea name="content" rows="5" required style="width:100%; padding:6px; font-size:12px; font-family:inherit; margin-top:2px;">{{ $post->content }}</textarea>
											</label>

											<div style="margin-top:6px; display:flex; align-items:center; gap:6px;">
												<input type="checkbox" name="is_featured" value="1" id="feat_{{ $post->id ?? $post->_id }}" @checked(!empty($post->is_featured)) style="width:auto; margin:0;">
												<label for="feat_{{ $post->id ?? $post->_id }}" style="font-size:12px; cursor:pointer;">Bài viết tiêu điểm</label>
											</div>

											<button class="admin-save" type="submit" style="margin-top:8px; background:#588B83; padding:6px 12px; font-size:12px;">
												<i class="fa-solid fa-floppy-disk"></i> Lưu thay đổi
											</button>
										</form>
									</details>
								</td>
								<td>
									<span style="font-size:12px; background:#F5F9F6; color:#588B83; border:1px solid #D8E7DD; padding:3px 8px; border-radius:4px; font-weight:600;">
										{{ $post->category }}
									</span>
								</td>
								<td>
									<strong style="color:#334155;">{{ $post->author }}</strong><br>
									<small style="color:#64748b;"><i class="fa-regular fa-eye"></i> {{ number_format($post->views ?? 0) }} lượt xem</small>
								</td>
								<td>
									<div style="display:flex; gap:6px; align-items:center;">
										<a href="{{ route('blog.show', $post->slug) }}" target="_blank" title="Xem trực tiếp" style="background:#f1f5f9; color:#475569; padding:7px 10px; border-radius:4px; text-decoration:none; font-size:12px; font-weight:600;">
											<i class="fa-solid fa-eye"></i>
										</a>
										<form method="post" action="{{ route('admin.action') }}" onsubmit="return confirm('Bạn có chắc chắn muốn xóa bài viết này khỏi MongoDB?');">
											@csrf
											<input type="hidden" name="action" value="blog_delete">
											<input type="hidden" name="post_id" value="{{ $post->id ?? $post->_id }}">
											<button class="admin-delete" type="submit" style="padding:7px 10px; font-size:12px;" title="Xóa bài viết">
												<i class="fa-solid fa-trash"></i> Xóa
											</button>
										</form>
									</div>
								</td>
							</tr>
							@empty
							<tr>
								<td colspan="5" style="text-align:center; padding:20px; color:#64748b;">
									Chưa có bài viết nào trên MongoDB. Hãy nhấn vào "Viết bài đăng mới" ở trên để tạo bài đầu tiên!
								</td>
							</tr>
							@endforelse
						</tbody>
					</table>
				</div>
			</section>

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
