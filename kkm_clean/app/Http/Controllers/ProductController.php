<?php

namespace App\Http\Controllers;

use App\Http\Responses\ApiResponse;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(private ProductService $productService) {}

    /*
    |--------------------------------------------------------------------------
    | TRANG CHỦ
    |--------------------------------------------------------------------------
    */

    public function TrangChu(): View
    {
        return view('home', $this->productService->SanPhamTrangChu());
    }

    /*
    |--------------------------------------------------------------------------
    | API SẢN PHẨM
    |--------------------------------------------------------------------------
    */

    public function DanhSachSanPham(): JsonResponse
    {
        return ApiResponse::success(data: $this->productService->DanhSachSanPham());
    }

    public function ChiTietSanPham(int $product): JsonResponse
    {
        $model = $this->productService->ChiTietSanPham($product);
        return $model ? ApiResponse::success(data: $model) : ApiResponse::error('Không tìm thấy sản phẩm', 404);
    }
}