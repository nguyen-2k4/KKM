<?php

namespace App\Http\Controllers;

use App\Services\BlogService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function __construct(
        private BlogService $blogService
    ) {}

    // #region Giao diện Blog Web
    /**
     * Trang danh sách bài viết Blog
     */
    public function index(Request $request): View
    {
        $category = $request->query('category');
        $search = $request->query('q');

        $posts = $this->blogService->DanhSachBaiViet($category, $search);
        $categories = $this->blogService->TatCaChuyenMuc();
        $featuredPost = $posts->firstWhere('is_featured', true) ?? $posts->first();
        $recommendedPosts = $this->blogService->BaiVietGoiY($featuredPost?->id ?? null, 4);

        return view('blog.index', [
            'title' => 'KKM Beauty Journal | Bí Quyết & Xu Hướng Mỹ Phẩm Hàn Quốc',
            'posts' => $posts,
            'featuredPost' => $featuredPost,
            'categories' => $categories,
            'selectedCategory' => $category ?? 'all',
            'search' => $search,
            'recommendedPosts' => $recommendedPosts,
        ]);
    }

    /**
     * Trang chi tiết bài viết Blog
     */
    public function show(string $slug): View
    {
        $post = $this->blogService->ChiTietBaiViet($slug);

        if (!$post) {
            abort(404, 'Bài viết không tồn tại');
        }

        $recommendedPosts = $this->blogService->BaiVietGoiY($post->id, 5);
        $featuredProducts = $this->blogService->SanPhamKhuyenDung(3);
        $categories = $this->blogService->TatCaChuyenMuc();

        return view('blog.show', [
            'title' => $post->title . ' | KKM Beauty Journal',
            'post' => $post,
            'recommendedPosts' => $recommendedPosts,
            'featuredProducts' => $featuredProducts,
            'categories' => $categories,
        ]);
    }
    // #endregion
}
