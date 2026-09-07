<?php

namespace App\Contracts;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ProductManagementInterface
{
    public function DanhSachSanPham(array $filters = [], bool $paginate = false): LengthAwarePaginator|Collection;

    public function ChiTietSanPham(int $id): ?Product;

    public function SanPhamLienQuan(Product $product, int $limit = 4): Collection;
}
