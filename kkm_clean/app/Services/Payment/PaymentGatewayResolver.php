<?php

namespace App\Services\Payment;

use App\Contracts\PaymentGatewayInterface;
use InvalidArgumentException;

class PaymentGatewayResolver
{
    public function resolve(string $method): PaymentGatewayInterface
    {
        return match (strtoupper($method)) {
            'COD' => new CodPaymentService(),
            'MOMO' => new MomoPaymentService(),
            'VNPAY' => new VnPayPaymentService(),
            'BANKING', 'SEPAY', 'QR' => new SePayPaymentService(),
            default => throw new InvalidArgumentException("Phương thức thanh toán '{$method}' không được hỗ trợ."),
        };
    }
}
