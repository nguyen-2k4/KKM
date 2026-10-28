<?php

namespace App\Services;

use App\Models\Order;
use GuzzleHttp\Client;
use Symfony\Component\HttpKernel\Exception\HttpException;

class PaymentService
{
    // #region Kiểm tra & Tra cứu Thanh toán SePay
    public function KiemTraThanhToan(int $orderId): array
    {
        $order = Order::find($orderId);
        if (!$order) {
            throw new HttpException(404, 'Không tìm thấy đơn hàng');
        }
        if ($order->status === 'Completed') {
            return ['paid' => true];
        }

        $token = env('SEPAY_API_TOKEN');
        if (!$token) {
            throw new HttpException(400, 'Vui lòng cấu hình SEPAY_API_TOKEN trong file .env để kiểm tra thanh toán tự động.');
        }
        if ($token === 'mock') {
            $order->update(['status' => 'Completed']);
            return ['paid' => true];
        }

        try {
            $response = (new Client())->request('GET', 'https://userapi.sepay.vn/v2/transactions', [
                'headers' => ['Authorization' => 'Bearer ' . $token, 'Content-Type' => 'application/json'],
                'query' => ['transfer_type' => 'in', 'per_page' => 20],
            ]);
            $body = json_decode($response->getBody(), true);
            foreach ($body['data'] ?? [] as $transaction) {
                if (stripos($transaction['transaction_content'] ?? '', 'KKM DH' . $order->id) !== false
                    && (float) ($transaction['amount_in'] ?? 0) >= (float) $order->total_amount) {
                    $order->update(['status' => 'Completed']);
                    return ['paid' => true];
                }
            }
        } catch (\Exception $e) {
            throw new HttpException(500, 'Lỗi kết nối API SePay: ' . $e->getMessage(), $e);
        }

        return ['paid' => false];
    }
    // #endregion

    // #region Xử lý Webhook SePay
    public function XuLyWebhookSePay(?string $authorization, ?string $token, string $content, float $amount): array
    {
        if (!$authorization || !preg_match('/Bearer\s+(.*)$/i', $authorization, $matches) || $matches[1] !== $token) {
            throw new HttpException(401, 'Unauthorized');
        }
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
