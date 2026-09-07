<?php

use App\Http\Controllers\LegacyApiController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'TrangChu'])->name('home');
Route::get('/api/products', [ProductController::class, 'DanhSachSanPham'])->name('api.products.index');
Route::get('/api/products/{product}', [ProductController::class, 'ChiTietSanPham'])->name('api.products.show');
Route::get('/products.php', [ShopController::class, 'DanhSachSanPham'])->name('products');
Route::get('/product.php', [ShopController::class, 'ChiTietSanPham'])->name('product');
Route::get('/about.php', [ShopController::class, 'TrangGioiThieu'])->name('about');
Route::get('/cart.php', [ShopController::class, 'GioHang'])->name('cart');
Route::get('/checkout.php', [ShopController::class, 'ThanhToan'])->name('checkout');
Route::get('/login.php', [ShopController::class, 'DangNhap'])->name('login');
Route::get('/register.php', [ShopController::class, 'DangKy'])->name('register');
Route::get('/logout', [ShopController::class, 'DangXuat'])->name('logout');
Route::get('/order_history.php', [ShopController::class, 'LichSuDonHang'])->name('orders');
Route::get('/admin.php', [ShopController::class, 'QuanLyAdmin'])->name('admin');
Route::post('/admin.php', [ShopController::class, 'XuLyThaoTacQuanTri'])->name('admin.action');
Route::match(['get', 'post'], '/api.php', [LegacyApiController::class, 'XuLyYeuCauApi'])->name('legacy.api');
