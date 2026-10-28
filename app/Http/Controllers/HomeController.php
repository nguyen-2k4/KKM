<?php

namespace App\Http\Controllers;

use App\Contracts\ProductManagementInterface;
use App\Services\BlogService;
use App\Services\ProductService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private ProductManagementInterface $productService,
        private BlogService $blogService,
    ) {}

    // #region Trang Chủ
    public function TrangChu(): View
    {
        /** @var ProductService $service */
        $service = $this->productService;
        $data = $service->SanPhamTrangChu();
        $data['featuredBlogPosts'] = $this->blogService->DanhSachBaiViet()->take(6);
        return view('home', $data);
    }
    // #endregion

    // #region Trang Giới Thiệu
    public function TrangGioiThieu(): View
    {
        return view('shop.about');
    }
    // #endregion
}
