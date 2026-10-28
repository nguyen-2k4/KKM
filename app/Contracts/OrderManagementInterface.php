<?php

namespace App\Contracts;

use Illuminate\Support\Collection;

interface OrderManagementInterface
{
    public function DatHang(array $data, ?int $userId): array;

    public function XemLichSuDonHang(?int $userId, string $search = ''): Collection;

    public function TraCuuDonHangKhachHang(string $orderIdOrCode, string $phone): Collection;

    public function CapNhatTrangThaiDonHang(int $orderId, string $status): int;

    public function XoaDonHang(int $orderId): int;
}
