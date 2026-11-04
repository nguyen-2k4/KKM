<?php

namespace App\Http\Controllers;

use App\Http\Responses\ApiResponse;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;

class PaymentController extends Controller
{
    public function __construct(
        private PaymentService $paymentService,
    ) {}

    // #region API Kiểm tra Trạng thái Thanh toán Đơn hàng
    public function KiemTraThanhToan(Request $request): JsonResponse
    {
        try {
            $result = $this->paymentService->KiemTraThanhToan((int) $request->query('order_id'));
            return ApiResponse::success(extra: $result);
        } catch (\Exception $e) {
            $status = $e instanceof HttpException ? $e->getStatusCode() : 500;
            return ApiResponse::error($e->getMessage(), $status);
        }
    }
    // #endregion

    // #region Webhook Tiếp nhận Giao dịch Ngân hàng từ Cổng SePay
    public function TiepNhanWebhookSePay(Request $request): JsonResponse
    {
        $transactionContent = $request->input('transactionContent');
        if (!$transactionContent) {
            $transactionContent = $request->input('transaction_content', '');
        }
        $amountIn = (float) ($request->input('amountIn') ?? $request->input('amount_in') ?? 0);

        // Ưu tiên đọc từ getenv (phục vụ kiểm thử động) và config('services.sepay.token') (chuẩn Production config:cache)
        $sepayToken = getenv('SEPAY_API_TOKEN') ?: config('services.sepay.token') ?: env('SEPAY_API_TOKEN');

        try {
            $result = $this->paymentService->XuLyWebhookSePay(
                $request->header('Authorization'),
                $sepayToken ? (string) $sepayToken : null,
                (string) $transactionContent,
                $amountIn
            );
            return ApiResponse::success($result['message']);
        } catch (HttpException $e) {
            return ApiResponse::error($e->getMessage(), $e->getStatusCode());
        }
    }
    // #endregion
}
