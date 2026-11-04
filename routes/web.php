<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// #region Trang Chủ & Giới Thiệu
Route::get('/', [HomeController::class, 'TrangChu'])->name('home');
Route::get('/about', [HomeController::class, 'TrangGioiThieu'])->name('about');
// #endregion

// #region Blog & Làm Đẹp (Tích hợp Image Proxy ẩn URL API Backend)
Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/blog/images/{filename}', [BlogController::class, 'serveImage'])
    ->where('filename', '[a-zA-Z0-9_\-\.]+')
    ->name('blog.image');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/api/blog/next/{slug}', [BlogController::class, 'nextPostApi'])->name('api.blog.next');
// #endregion

// #region Sản Phẩm
Route::get('/products', [ProductController::class, 'DanhSachSanPham'])->name('products');
Route::get('/product', [ProductController::class, 'ChiTietSanPham'])->name('product');
Route::get('/api/products', [ProductController::class, 'DanhSachSanPhamApi'])->name('api.products.index');
Route::get('/api/products/{product}', [ProductController::class, 'ChiTietSanPhamApi'])->name('api.products.show');
// #endregion

// #region Giỏ Hàng & Đơn Hàng
Route::get('/cart', [CartController::class, 'GioHang'])->name('cart');
Route::get('/checkout', [OrderController::class, 'ThanhToan'])->name('checkout');
Route::get('/order_history', [OrderController::class, 'LichSuDonHang'])->name('orders');
// #endregion

// #region Xác Thực Khách Hàng
Route::get('/login', [AuthController::class, 'DangNhap'])->name('login');
Route::get('/register', [AuthController::class, 'DangKy'])->name('register');
Route::get('/logout', [AuthController::class, 'DangXuat'])->name('logout');
// #endregion

// #region Quản Trị Hệ Thống (Admin)
Route::get('/admin', [AdminController::class, 'QuanLyAdmin'])->name('admin');
Route::post('/admin', [AdminController::class, 'XuLyThaoTacQuanTri'])->name('admin.action');
// #endregion

// #region API Gateway
Route::match(['get', 'post'], '/api', [ApiController::class, 'XuLyYeuCauApi'])
    ->middleware('throttle.api')
    ->name('api');
// #endregion
