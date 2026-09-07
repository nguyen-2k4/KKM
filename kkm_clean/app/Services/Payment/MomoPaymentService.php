<?php

namespace App\Services\Payment;

use App\Contracts\PaymentGatewayInterface;
use App\Models\Order;

class MomoPaymentService implements PaymentGatewayInterface
{
    public function processPayment(Order $order, float $amount): array
    {
        // Mock / Tích hợp xử lý cổng thanh toán MoMo E-Wallet
        $redirectUrl = 'https://payment.momo.vn/v2/gateway/pay?orderId=' . $order->id . '&amount=' . $amount;

        return [
            'success' => true,
            'payment_method' => 'MOMO',
            'order_id' => $order->id,
            'amount' => $amount,
            'status' => 'Pending',
            'redirect_url' => $redirectUrl,
            'message' => 'Vui lòng chuyển tới ứng dụng MoMo để hoàn tất thanh toán.',
        ];
    }
}
