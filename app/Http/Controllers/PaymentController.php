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

    // #region API Kiểm tra thanh toán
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

    // #region Webhook Cổng thanh toán SePay
    public function TiepNhanWebhookSePay(Request $request): JsonResponse
    {
        $transactionContent = $request->input('transactionContent');
        if (!$transactionContent) {
            $transactionContent = $request->input('transaction_content', '');
        }
        $amountIn = (float) ($request->input('amountIn') ?? $request->input('amount_in') ?? 0);
        try {
            $result = $this->paymentService->XuLyWebhookSePay(
                $request->header('Authorization'),
                env('SEPAY_API_TOKEN'),
                $transactionContent,
                $amountIn
            );
            return ApiResponse::success($result['message']);
        } catch (HttpException $e) {
            return ApiResponse::error($e->getMessage(), $e->getStatusCode());
        }
    }
    // #endregion
}
