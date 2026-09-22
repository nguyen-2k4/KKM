<?php

namespace App\Http\Controllers;

use App\Contracts\ProductManagementInterface;
use App\Services\ProductService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private ProductManagementInterface $productService,
    ) {}

    // #region Trang Chủ
    public function TrangChu(): View
    {
        /** @var ProductService $service */
        $service = $this->productService;
        return view('home', $service->SanPhamTrangChu());
    }
    // #endregion

    // #region Trang Giới Thiệu
    public function TrangGioiThieu(): View
    {
        return view('shop.about');
    }
    // #endregion
}
