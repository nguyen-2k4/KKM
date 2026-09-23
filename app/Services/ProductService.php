<?php

namespace App\Services;

use App\Contracts\ProductManagementInterface;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ProductService implements ProductManagementInterface
{
    // #region Truy vấn & Danh sách Sản phẩm
    public function DanhSachSanPham(array $filters = [], bool $paginate = false): LengthAwarePaginator|Collection
    {
        $query = Product::query();

        if (!empty($filters['category'])) {
            $query->where('category', $filters['category']);
        }
        if (!empty($filters['brand'])) {
            $query->where('brand', $filters['brand']);
        }
        if (!empty($filters['q'])) {
            $term = '%' . $filters['q'] . '%';
            $query->where(function ($builder) use ($term) {
                $builder->where('name', 'like', $term)->orWhere('keywords', 'like', $term);
            });
        }
        if (isset($filters['min_price']) && is_numeric($filters['min_price'])) {
            $query->where('price', '>=', (float) $filters['min_price']);
        }
        if (isset($filters['max_price']) && is_numeric($filters['max_price'])) {
            $query->where('price', '<=', (float) $filters['max_price']);
        }

        $sort = $filters['sort'] ?? 'relevant';
        match ($sort) {
            'newest' => $query->orderByDesc('id'),
            'hot' => $query->where('is_hot', true)->orderByDesc('id'),
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            default => $query->orderByDesc('id'),
        };

        return $paginate ? $query->paginate(24) : $query->get();
    }

    public function ChiTietSanPham(int $productId): ?Product
    {
        return Product::find($productId);
    }
    // #endregion

    // #region Sản phẩm Trang chủ & Gợi ý
    public function SanPhamTrangChu(): array
    {
        return [
            'newProducts' => Product::query()->where('is_new', true)->orderBy('id')->limit(8)->get(),
            'hotProducts' => Product::query()->where('is_hot', true)->orderBy('id')->limit(8)->get(),
        ];
    }

    public function SanPhamLienQuan(Product $product, int $limit = 4): Collection
    {
        return Product::query()
            ->where('id', '!=', $product->id)
            ->where(fn ($query) => $query->where('category', $product->category)->orWhere('brand', $product->brand))
            ->limit($limit)->get();
    }
    // #endregion
}
