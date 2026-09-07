<?php

namespace App\Http\Controllers;

use App\Contracts\CustomerManagementInterface;
use App\Contracts\OrderManagementInterface;
use App\Contracts\ProductManagementInterface;
use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Services\AdminService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function __construct(
        private ProductManagementInterface $productService,
        private CustomerManagementInterface $userService,
        private OrderManagementInterface $orderService,
        private AdminService $adminService,
    ) {}

    /*
    |--------------------------------------------------------------------------
    | SẢN PHẨM
    |--------------------------------------------------------------------------
    |
    */

    public function DanhSachSanPham(Request $request): View
    {
        return view('shop.products', [
            'products' => $this->productService->DanhSachSanPham([
                'category' => $request->string('category')->toString(),
                'brand' => $request->string('brand')->toString(),
                'q' => $request->string('q')->toString(),
                'sort' => $request->string('sort', 'relevant')->toString(),
                'min_price' => $request->query('min_price'),
                'max_price' => $request->query('max_price'),
            ], true),
        ]);
    }

    public function ChiTietSanPham(Request $request): View
    {
        $product = $this->productService->ChiTietSanPham((int) $request->query('id'));
        abort_unless($product !== null, 404);
        return view('shop.product', [
            'product' => $product,
            'related' => $this->productService->SanPhamLienQuan($product),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | TRANG THÔNG TIN & MUA HÀNG
    |--------------------------------------------------------------------------
    |
    */

    public function TrangGioiThieu(): View
    {
        return view('shop.about');
    }

    public function GioHang(): View
    {
        return view('shop.cart');
    }

    public function ThanhToan(): View
    {
        return view('shop.checkout');
    }

    /*
    |--------------------------------------------------------------------------
    | TÀI KHOẢN KHÁCH HÀNG
    |--------------------------------------------------------------------------
    |
    */

    public function DangNhap(): View
    {
        return view('shop.login');
    }

    public function DangKy(): View
    {
        return view('shop.register');
    }

    public function DangXuat(Request $request): RedirectResponse
    {
        $request->session()->flush();
        return redirect()->route('home');
    }

    /*
    |--------------------------------------------------------------------------
    | ĐƠN HÀNG KHÁCH HÀNG
    |--------------------------------------------------------------------------
    |
    */

    public function LichSuDonHang(Request $request): View
    {
        if (!$request->session()->has('user_id')) {
            return view('shop.orders', [
                'authenticated' => false,
                'orders' => collect(),
                'items' => collect(),
            ]);
        }

        $orders = $this->orderService->XemLichSuDonHang((int) $request->session()->get('user_id'));
        $items = $orders->mapWithKeys(fn ($order) => [$order->id => $order->items]);

        return view('shop.orders', [
            'authenticated' => true,
            'orders' => $orders,
            'items' => $items,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | QUẢN TRỊ ADMIN - GIAO DIỆN & ĐIỀU HƯỚNG
    |--------------------------------------------------------------------------
    |
    */

    public function QuanLyAdmin(Request $request): View|RedirectResponse
    {
        if ($request->query('action') === 'logout') {
            $request->session()->forget(['admin_id', 'admin_name']);
            return redirect('/admin.php');
        }

        if (!$request->session()->has('admin_id')) {
            return view('shop.admin', ['authenticated' => false]);
        }

        $customerSearch = trim((string) $request->query('customer_search', ''));
        $orderSearch = trim((string) $request->query('order_search', ''));
        $orderStatus = trim((string) $request->query('order_status', ''));
        $dashboard = $this->adminService->TongQuan($customerSearch, $orderSearch, $orderStatus);

        return view('shop.admin', [
            'authenticated' => true,
            'adminName' => $request->session()->get('admin_name'),
            'users' => $dashboard['users'],
            'customerSearch' => $customerSearch,
            'orders' => $dashboard['orders'],
            'orderSearch' => $orderSearch,
            'orderStatus' => $orderStatus,
            'items' => $dashboard['items'],
            'stats' => $dashboard['stats'],
        ]);
    }

    public function XuLyThaoTacQuanTri(Request $request): RedirectResponse
    {
        $action = $request->input('action');
        if ($action === 'login') {
            return $this->DangNhapAdmin($request);
        }

        abort_unless($request->session()->has('admin_id'), 403);

        return match ($action) {
            'customer_create' => $this->ThemKhachHang(app(StoreCustomerRequest::class)),
            'customer_update' => $this->SuaKhachHang(app(UpdateCustomerRequest::class)),
            'customer_delete' => $this->XoaKhachHang($request),
            'status' => $this->CapNhatTrangThaiDonHang(app(UpdateOrderStatusRequest::class)),
            'delete' => $this->XoaDonHang($request),
            default => back()->with('success', 'Đã cập nhật đơn hàng.'),
        };
    }

    public function DangNhapAdmin(Request $request): RedirectResponse
    {
        $user = $this->userService->DangNhapAdmin(trim($request->input('email', '')), $request->input('password', ''));
        if (!$user) {
            return back()->with('error', 'Email hoặc mật khẩu admin không chính xác.');
        }
        $request->session()->put(['admin_id' => $user->id, 'admin_name' => $user->fullname ?: $user->name]);
        return redirect('/admin.php');
    }

    /*
    |--------------------------------------------------------------------------
    | QUẢN LÝ KHÁCH HÀNG (ADMIN)
    |--------------------------------------------------------------------------
    |
    */

    public function ThemKhachHang(StoreCustomerRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $this->userService->ThemKhachHang($data);
        return back()->with('success', 'Đã lưu tài khoản khách hàng.');
    }

    public function SuaKhachHang(UpdateCustomerRequest $request): RedirectResponse
    {
        $customerId = $request->integer('customer_id');
        $data = $request->validated();
        $this->userService->SuaKhachHang($customerId, $data);
        return back()->with('success', 'Đã lưu tài khoản khách hàng.');
    }

    public function XoaKhachHang(Request $request): RedirectResponse
    {
        $this->userService->XoaKhachHang($request->integer('customer_id'));
        return back()->with('success', 'Đã xóa tài khoản khách hàng.');
    }

    /*
    |--------------------------------------------------------------------------
    | QUẢN LÝ ĐƠN HÀNG (ADMIN)
    |--------------------------------------------------------------------------
    |
    */

    public function CapNhatTrangThaiDonHang(UpdateOrderStatusRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $this->orderService->CapNhatTrangThaiDonHang((int) $data['order_id'], $data['status']);
        return back()->with('success', 'Đã cập nhật đơn hàng.');
    }

    public function XoaDonHang(Request $request): RedirectResponse
    {
        $this->orderService->XoaDonHang($request->integer('order_id'));
        return back()->with('success', 'Đã cập nhật đơn hàng.');
    }
}