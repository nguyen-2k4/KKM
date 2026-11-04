<?php

namespace App\Http\Controllers;

use App\Contracts\CustomerManagementInterface;
use App\Contracts\OrderManagementInterface;
use App\Http\Responses\ApiResponse;
use App\Services\Security\TokenSecurityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function __construct(
        private ProductController $productController,
        private AuthController $authController,
        private OrderController $orderController,
        private PaymentController $paymentController,
        private TokenSecurityService $tokenService,
        private OrderManagementInterface $orderService,
        private CustomerManagementInterface $customerService,
    ) {}

    // #region Điều phối Yêu cầu API Gateway (Chặn Thao tác Biến đổi Dữ liệu qua HTTP GET - KKM-SEC-01)
    public function XuLyYeuCauApi(Request $request): JsonResponse
    {
        $action = (string) ($request->query('action') ?: $request->input('action'));

        // 0. Bắt buộc sử dụng phương thức HTTP POST đối với các action làm biến đổi dữ liệu (Chống CSRF qua thẻ <img> / GET)
        $postOnlyActions = [
            'checkout',
            'login',
            'register',
            'sepay_webhook',
            'admin_status',
            'admin_order_delete',
            'admin_customer_delete',
        ];
        if (in_array($action, $postOnlyActions, true) && !$request->isMethod('post')) {
            return ApiResponse::error('Phương thức yêu cầu không hợp lệ. Thao tác này bắt buộc sử dụng HTTP POST.', 405);
        }

        // 1. Chặn đứng các action quản trị nhạy cảm nếu không có Admin Token hoặc Admin Session
        if (str_starts_with($action, 'admin_')) {
            if (!$this->tokenService->isAdmin($request)) {
                return ApiResponse::error('Từ chối truy cập: Thao tác này yêu cầu quyền quản trị viên (Admin Token / Session Required)', 403);
            }

            return match ($action) {
                'admin_status' => $this->xuLyAdminDoiTrangThaiDon($request),
                'admin_order_delete' => $this->xuLyAdminXoaDon($request),
                'admin_customer_delete' => $this->xuLyAdminXoaKhachHang($request),
                default => ApiResponse::error('Admin action không hợp lệ', 400),
            };
        }

        // 2. Các action thông thường
        return match ($action) {
            'products' => $this->productController->DanhSachSanPhamApi(),
            'product' => $this->productController->ChiTietSanPhamApi($request),
            'login' => $this->authController->ApiDangNhap($request),
            'register' => $this->authController->ApiDangKy($request),
            'logout' => $this->authController->ApiDangXuat(),
            'checkout' => $this->orderController->DatHang($request),
            'order_history' => $this->orderController->XemLichSuDonHang($request),
            'check_payment' => $this->paymentController->KiemTraThanhToan($request),
            'sepay_webhook' => $this->paymentController->TiepNhanWebhookSePay($request),
            default => ApiResponse::error('Action không hợp lệ'),
        };
    }

    private function xuLyAdminDoiTrangThaiDon(Request $request): JsonResponse
    {
        $orderId = $request->integer('order_id');
        $status = trim((string) $request->input('status'));

        if (!$orderId || !in_array($status, ['Pending', 'Delivering', 'Completed', 'Cancelled'])) {
            return ApiResponse::error('Trạng thái hoặc mã đơn hàng không hợp lệ', 422);
        }

        $this->orderService->CapNhatTrangThaiDonHang($orderId, $status);
        return ApiResponse::success('Cập nhật trạng thái đơn hàng thành công');
    }

    private function xuLyAdminXoaDon(Request $request): JsonResponse
    {
        $orderId = $request->integer('order_id');
        if (!$orderId) {
            return ApiResponse::error('Mã đơn hàng không hợp lệ', 422);
        }

        $this->orderService->XoaDonHang($orderId);
        return ApiResponse::success('Đã xóa đơn hàng');
    }

    private function xuLyAdminXoaKhachHang(Request $request): JsonResponse
    {
        $customerId = $request->integer('customer_id');
        if (!$customerId) {
            return ApiResponse::error('Mã khách hàng không hợp lệ', 422);
        }

        $this->customerService->XoaKhachHang($customerId);
        return ApiResponse::success('Đã xóa khách hàng');
    }
    // #endregion
}
