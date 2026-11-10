<?php

namespace App\Http\Controllers;

use App\Contracts\CustomerManagementInterface;
use App\Contracts\OrderManagementInterface;
use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Services\AdminService;
use App\Services\BlogService;
use App\Services\Security\TokenSecurityService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function __construct(
        private CustomerManagementInterface $userService,
        private OrderManagementInterface $orderService,
        private AdminService $adminService,
        private BlogService $blogService,
        private TokenSecurityService $tokenService,
    ) {}

    // #region Giao diện Quản trị & Điều hướng Admin (Tích hợp Chống Session Fixation & Thu hồi Token)
    public function QuanLyAdmin(Request $request): View|RedirectResponse
    {
        if ($request->query('action') === 'logout') {
            $this->tokenService->revokeToken($request->session()->get('admin_token'));
            $request->session()->forget(['admin_token', 'admin_id', 'admin_name', 'admin_role']);
            $request->session()->regenerateToken();
            return redirect()->route('admin');
        }

        if (!$this->tokenService->isAdmin($request)) {
            return view('shop.admin', ['authenticated' => false]);
        }

        $customerSearch = trim((string) $request->query('customer_search', ''));
        $orderSearch = trim((string) $request->query('order_search', ''));
        $orderStatus = trim((string) $request->query('order_status', ''));
        $dashboard = $this->adminService->TongQuan($customerSearch, $orderSearch, $orderStatus);

        $blogPosts = $this->blogService->DanhSachBaiViet();
        $dashboard['stats']['posts'] = $blogPosts->count();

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
            'blogPosts' => $blogPosts,
            'categories' => $this->blogService->TatCaChuyenMuc(),
        ]);
    }

    public function XuLyThaoTacQuanTri(Request $request): RedirectResponse
    {
        $action = $request->input('action');
        if ($action === 'login') {
            return $this->DangNhapAdmin($request);
        }

        abort_unless($this->tokenService->isAdmin($request), 403, 'Từ chối quyền truy cập: Bạn không có quyền quản trị viên');

        return match ($action) {
            'customer_create' => $this->ThemKhachHang(app(StoreCustomerRequest::class)),
            'customer_update' => $this->SuaKhachHang(app(UpdateCustomerRequest::class)),
            'customer_delete' => $this->XoaKhachHang($request),
            'status' => $this->CapNhatTrangThaiDonHang(app(UpdateOrderStatusRequest::class)),
            'delete' => $this->XoaDonHang($request),
            'blog_create' => $this->ThemBaiViet($request),
            'blog_update' => $this->SuaBaiViet($request),
            'blog_delete' => $this->XoaBaiViet($request),
            default => back()->with('success', 'Đã cập nhật đơn hàng.'),
        };
    }

    public function DangNhapAdmin(Request $request): RedirectResponse
    {
        $user = $this->userService->DangNhapAdmin(trim($request->input('email', '')), $request->input('password', ''));
        if (!$user) {
            return back()->with('error', 'Email hoặc mật khẩu admin không chính xác.');
        }

        // Tái tạo Session ID mới sau khi xác thực Admin để chống tấn công Session Fixation
        $request->session()->regenerate();

        $token = $this->tokenService->createToken($user, 'admin');

        $request->session()->put([
            'admin_token' => $token,
            'admin_id' => $user->id,
            'admin_name' => $user->fullname ?: $user->name,
            'admin_role' => 'admin',
        ]);

        return redirect()->route('admin');
    }
    // #endregion

    // #region Quản lý Khách hàng (Admin)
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
    // #endregion

    // #region Quản lý Đơn hàng (Admin)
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
    // #endregion

    // #region Quản lý Bài viết Blog (Admin - MongoDB via Next.js)
    public function ThemBaiViet(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'author' => 'nullable|string|max:100',
            'thumbnail' => 'nullable|string|max:500',
            'thumbnail_file' => 'nullable|file|image|max:10240',
            'read_time' => 'nullable|string|max:50',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'is_featured' => 'nullable',
        ]);

        $validated['is_featured'] = $request->has('is_featured');
        if ($request->hasFile('thumbnail_file')) {
            $validated['thumbnail_file'] = $request->file('thumbnail_file');
        }

        $this->blogService->ThemBaiViet($validated);

        return back()->with('success', 'Đã thêm bài viết mới và lưu trữ vào MongoDB thành công!');
    }

    public function SuaBaiViet(Request $request): RedirectResponse
    {
        $id = $request->input('post_id');
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'author' => 'nullable|string|max:100',
            'thumbnail' => 'nullable|string|max:500',
            'thumbnail_file' => 'nullable|file|image|max:10240',
            'read_time' => 'nullable|string|max:50',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'is_featured' => 'nullable',
        ]);

        $validated['is_featured'] = $request->has('is_featured');
        if ($request->hasFile('thumbnail_file')) {
            $validated['thumbnail_file'] = $request->file('thumbnail_file');
        }

        $this->blogService->SuaBaiViet($id, $validated);

        return back()->with('success', 'Đã cập nhật bài viết thành công trên MongoDB!');
    }

    public function XoaBaiViet(Request $request): RedirectResponse
    {
        $id = $request->input('post_id');
        $this->blogService->XoaBaiViet($id);

        return back()->with('success', 'Đã xóa bài viết khỏi hệ thống Blog (MongoDB)!');
    }
    // #endregion
}
