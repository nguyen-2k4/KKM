<?php

namespace App\Services;

use App\Models\Order;
use GuzzleHttp\Client;
use Symfony\Component\HttpKernel\Exception\HttpException;

class PaymentService
{
    // #region Kiểm tra & Tra cứu Thanh toán Tự động SePay (Khóa Chế độ Mock trên Production)
    public function KiemTraThanhToan(int $orderId): array
    {
        $order = Order::find($orderId);
        if (!$order) {
            throw new HttpException(404, 'Không tìm thấy đơn hàng');
        }
        if ($order->status === 'Completed') {
            return ['paid' => true];
        }

        $token = getenv('SEPAY_API_TOKEN') ?: config('services.sepay.token') ?: env('SEPAY_API_TOKEN');
        if (!$token) {
            throw new HttpException(400, 'Vui lòng cấu hình SEPAY_API_TOKEN trong file .env để kiểm tra thanh toán tự động.');
        }

        // Chỉ cho phép chế độ tự động duyệt đơn 'mock' ở môi trường phát triển cục bộ hoặc kiểm thử (Local / Testing)
        if ($token === 'mock') {
            if (!app()->environment(['local', 'testing'])) {
                throw new HttpException(403, 'Chế độ thanh toán giả lập (mock) bị vô hiệu hóa trên môi trường Production.');
            }
            $order->update(['status' => 'Completed']);
            return ['paid' => true];
        }

        try {
            $response = (new Client(['timeout' => 5]))->request('GET', 'https://userapi.sepay.vn/v2/transactions', [
                'headers' => ['Authorization' => 'Bearer ' . $token, 'Content-Type' => 'application/json'],
                'query' => ['transfer_type' => 'in', 'per_page' => 20],
            ]);
            $body = json_decode($response->getBody(), true);
            foreach ($body['data'] ?? [] as $transaction) {
                if (
                    stripos($transaction['transaction_content'] ?? '', 'KKM DH' . $order->id) !== false
                    && (float) ($transaction['amount_in'] ?? 0) >= (float) $order->total_amount
                ) {
                    $order->update(['status' => 'Completed']);
                    return ['paid' => true];
                }
            }
        } catch (\Exception $e) {
            // Không trả về $e->getMessage() nguyên bản để tránh lộ thông tin kết nối nội bộ
            throw new HttpException(500, 'Không thể kết nối cổng xác thực thanh toán SePay lúc này.', $e);
        }

        return ['paid' => false];
    }
    // #endregion

    // #region Xử lý & Xác thực Chữ ký Webhook SePay (Timing-Safe Comparison)
    public function XuLyWebhookSePay(?string $authorization, ?string $token, string $content, float $amount): array
    {
        $configuredToken = trim((string) $token);

        // 1. Bắt buộc phải có token cấu hình trên máy chủ và header Authorization hợp lệ
        if (
            empty($configuredToken) ||
            empty($authorization) ||
            !preg_match('/Bearer\s+(.*)$/i', $authorization, $matches)
        ) {
            throw new HttpException(401, 'Unauthorized');
        }

        $providedToken = trim((string) $matches[1]);

        // 2. So sánh chuỗi an toàn thời gian (Timing-Safe) bằng hash_equals chống Timing Attack
        if ($providedToken === '' || !hash_equals($configuredToken, $providedToken)) {
            throw new HttpException(401, 'Unauthorized');
        }

        // 3. Kiểm tra định dạng nội dung chuyển khoản KKM DH<mã_đơn>
        if (!preg_match('/KKM\s*DH(\d+)/i', $content, $matches)) {
            throw new HttpException(400, 'Invalid transaction content format');
        }

        $order = Order::find((int) $matches[1]);
        if (!$order) {
            throw new HttpException(404, 'Order not found');
        }
        if ($amount < (float) $order->total_amount) {
            throw new HttpException(400, 'Amount is insufficient');
        }

        $order->update(['status' => 'Completed']);
        return ['message' => 'Order marked as paid'];
    }
    // #endregion
}
