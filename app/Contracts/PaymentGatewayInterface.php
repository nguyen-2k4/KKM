<?php

namespace App\Contracts;

use App\Models\Order;

interface PaymentGatewayInterface
{
    /**
     * Xử lý giao dịch thanh toán cho đơn hàng.
     *
     * @param Order $order Đơn hàng cần thanh toán
     * @param float $amount Số tiền thanh toán
     * @return array Kết quả xử lý thanh toán (bao gồm status, message, redirect_url nếu có)
     */
    public function processPayment(Order $order, float $amount): array;
}
