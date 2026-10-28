<?php

namespace App\Services;

use App\Contracts\OrderManagementInterface;
use App\Models\Order;
use App\Models\Product;
use App\Services\Payment\PaymentGatewayResolver;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\HttpException;

class OrderService implements OrderManagementInterface
{
    public function __construct(
        private ?PaymentGatewayResolver $paymentResolver = null
    ) {
        $this->paymentResolver = $paymentResolver ?? new PaymentGatewayResolver();
    }

    // #region Xử lý Đặt hàng & Mua hàng
    public function DatHang(array $data, ?int $userId): array
    {
        $idempotencyKey = $data['idempotency_key'] ?? null;
        if ($idempotencyKey) {
            $existingOrder = Order::where('idempotency_key', $idempotencyKey)->first();
            if ($existingOrder) {
                return $this->ThongTinDatHang($existingOrder);
            }
        }

        return DB::transaction(function () use ($data, $userId, $idempotencyKey) {
            $total = 0;
            $items = [];

            foreach ($data['cart'] as $item) {
                $product = Product::find((int) ($item['id'] ?? 0));
                if (!$product || (int) ($item['quantity'] ?? 0) < 1) {
                    throw new HttpException(400, 'Sản phẩm không hợp lệ');
                }

                $quantity = (int) $item['quantity'];
                $total += $product->price * $quantity;
                $items[] = ['product_id' => $product->id, 'quantity' => $quantity, 'price' => $product->price];
            }

            $paymentMethod = $data['payment'] ?? 'COD';

            $order = Order::create([
                'user_id' => $userId,
                'customer_name' => trim($data['name']),
                'customer_phone' => trim($data['phone']),
                'customer_email' => trim($data['email'] ?? ''),
                'customer_address' => trim($data['address']),
                'payment_method' => $paymentMethod,
                'customer_note' => trim($data['note'] ?? ''),
                'shipping_code' => 'KKM' . random_int(10000000, 99999999) . 'VN',
                'estimated_delivery_date' => now()->addDays(3)->toDateString(),
                'total_amount' => $total,
                'status' => 'Pending',
                'idempotency_key' => $idempotencyKey,
            ]);

            foreach ($items as $item) {
                $order->items()->create($item);
            }

            // Gọi cổng thanh toán tương ứng theo OCP / DIP
            $paymentGateway = $this->paymentResolver->resolve($paymentMethod);
            $paymentResult = $paymentGateway->processPayment($order, (float) $total);

            $orderInfo = $this->ThongTinDatHang($order);
            $orderInfo['payment_details'] = $paymentResult;

            return $orderInfo;
        });
    }
    // #endregion

    // #region Quản lý & Lịch sử Đơn hàng
    /**
     * Xem lịch sử đơn hàng của người dùng đã xác thực (Bảo mật: chỉ xem đơn của chính mình)
     *
     * @param ?int $userId
     * @param string $search
     * @return Collection
     */
    public function XemLichSuDonHang(?int $userId, string $search = ''): Collection
    {
        if (!$userId) {
            return collect();
        }

        $query = Order::query()->with(['items.product'])
            ->where('user_id', $userId);

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $cleanId = (int) ltrim($search, '#');
                if ($cleanId > 0) {
                    $builder->where('id', $cleanId);
                }
                $builder->orWhere('shipping_code', 'LIKE', "%{$search}%")
                    ->orWhere('customer_phone', 'LIKE', "%{$search}%");
            });
        }

        $orders = $query->orderByDesc('id')->get();
        $this->attachProductDetails($orders);

        return $orders;
    }

    /**
     * Tra cứu đơn hàng an toàn cho khách vãng lai: Bắt buộc khớp cả Mã đơn hàng VÀ Số điện thoại đặt hàng
     */
    public function TraCuuDonHangKhachHang(string $orderIdOrCode, string $phone): Collection
    {
        $orderIdOrCode = trim($orderIdOrCode);
        $phone = trim($phone);

        if (empty($orderIdOrCode) || empty($phone)) {
            return collect();
        }

        $cleanId = (int) ltrim($orderIdOrCode, '#');

        $query = Order::query()->with(['items.product'])
            ->where('customer_phone', $phone)
            ->where(function ($builder) use ($cleanId, $orderIdOrCode) {
                if ($cleanId > 0) {
                    $builder->where('id', $cleanId);
                }
                $builder->orWhere('shipping_code', $orderIdOrCode);
            });

        $orders = $query->orderByDesc('id')->get();
        $this->attachProductDetails($orders);

        return $orders;
    }

    private function attachProductDetails(Collection $orders): void
    {
        $orders->each(function ($order) {
            $order->items->each(function ($item) {
                $item->product_name = $item->product?->name;
                $item->product_image = $item->product?->image;
                $item->product_brand = $item->product?->brand;
            });
        });
    }

    public function CapNhatTrangThaiDonHang(int $orderId, string $status): int
    {
        return Order::where('id', $orderId)->update(['status' => $status]);
    }

    public function XoaDonHang(int $orderId): int
    {
        return Order::where('id', $orderId)->delete();
    }
    // #endregion

    // #region Helper Đơn hàng
    private function ThongTinDatHang(Order $order): array
    {
        return [
            'order_id' => $order->id,
            'total_amount' => $order->total_amount,
            'shipping_code' => $order->shipping_code,
            'estimated_delivery_date' => $order->estimated_delivery_date,
            'customer_name' => $order->customer_name,
            'customer_phone' => $order->customer_phone,
            'payment_method' => $order->payment_method,
        ];
    }
    // #endregion
}

