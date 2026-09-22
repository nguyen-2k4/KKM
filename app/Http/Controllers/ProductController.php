<?php

namespace App\Http\Controllers;

use App\Contracts\ProductManagementInterface;
use App\Http\Responses\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private ProductManagementInterface $productService,
    ) {}

    // #region Giao diện Sản phẩm Web
    public function DanhSachSanPham(Request $request): View
    {
        return view('shop.products', [
            'products' => $this->productService->DanhSachSanPham([
                'category' => $request->string('category')->toString(),
                'brand' => $request->string('brand')->toString(),
                'q' => $request->string('q')->toString(),
                'sort' => $request->string('sort', 'relevant')->toString(),
                'min_price' => $request->query('min_price'),
                'max_price' => $request->query('max_price'),
            ], true),
        ]);
    }

    public function ChiTietSanPham(Request $request): View
    {
        $product = $this->productService->ChiTietSanPham((int) $request->query('id'));
        abort_unless($product !== null, 404);
        return view('shop.product', [
            'product' => $product,
            'related' => $this->productService->SanPhamLienQuan($product),
        ]);
    }
    // #endregion

    // #region API Sản phẩm
    public function DanhSachSanPhamApi(): JsonResponse
    {
        return ApiResponse::success(data: $this->productService->DanhSachSanPham());
    }

    public function ChiTietSanPhamApi(int|Request $product): JsonResponse
    {
        $id = $product instanceof Request ? (int) $product->query('id') : (int) $product;
        $model = $this->productService->ChiTietSanPham($id);
        return $model ? ApiResponse::success(data: $model) : ApiResponse::error('Không tìm thấy sản phẩm', 404);
    }
    // #endregion
}