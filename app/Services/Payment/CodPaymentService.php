<?php

namespace App\Services\Payment;

use App\Contracts\PaymentGatewayInterface;
use App\Models\Order;

class CodPaymentService implements PaymentGatewayInterface
{
    public function processPayment(Order $order, float $amount): array
    {
        return [
            'success' => true,
            'payment_method' => 'COD',
            'order_id' => $order->id,
            'amount' => $amount,
            'status' => 'Pending',
            'message' => 'Đơn hàng sẽ được thanh toán bằng tiền mặt khi nhận hàng (COD).',
        ];
    }
}
