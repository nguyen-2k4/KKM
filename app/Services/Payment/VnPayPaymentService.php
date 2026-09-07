<?php

namespace App\Services\Payment;

use App\Contracts\PaymentGatewayInterface;
use App\Models\Order;

class VnPayPaymentService implements PaymentGatewayInterface
{
    public function processPayment(Order $order, float $amount): array
    {
        // Mock / Tích hợp xử lý cổng thanh toán VNPAY
        $vnpUrl = 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html?vnp_TxnRef=' . $order->id . '&vnp_Amount=' . ($amount * 100);

        return [
            'success' => true,
            'payment_method' => 'VNPAY',
            'order_id' => $order->id,
            'amount' => $amount,
            'status' => 'Pending',
            'redirect_url' => $vnpUrl,
            'message' => 'Vui lòng chuyển tới cổng VNPAY để hoàn tất thanh toán.',
        ];
    }
}
