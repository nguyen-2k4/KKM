<?php

namespace App\Http\Controllers;

use App\Http\Responses\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function __construct(
        private ProductController $productController,
        private AuthController $authController,
        private OrderController $orderController,
        private PaymentController $paymentController,
    ) {}

    // #region Điều phối Yêu cầu API Gateway
    public function XuLyYeuCauApi(Request $request): JsonResponse
    {
        return match ($request->query('action')) {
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
    // #endregion
}
