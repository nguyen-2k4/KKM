<?php

namespace App\Services\Payment;

use App\Contracts\PaymentGatewayInterface;
use App\Models\Order;

class SePayPaymentService implements PaymentGatewayInterface
{
    public function processPayment(Order $order, float $amount): array
    {
        $qrCodeUrl = 'https://qr.sepay.vn/img?bank=MBBank&acc=0901234567&amount=' . (int) $amount . '&des=KKM%20DH' . $order->id;

        return [
            'success' => true,
            'payment_method' => 'BANKING',
            'order_id' => $order->id,
            'amount' => $amount,
            'status' => 'Pending',
            'qr_code_url' => $qrCodeUrl,
            'message' => 'Quét mã QR để chuyển khoản qua ngân hàng SePay.',
        ];
    }
}
