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

    /**
     * API lấy bài viết kế tiếp cho tính năng Infinite Scroll (Continuous Reading)
     */
    public function nextPostApi(string $slug): \Illuminate\Http\JsonResponse
    {
        $nextPost = $this->blogService->BaiVietTiepTheo($slug);

        if (!$nextPost) {
            return \App\Http\Responses\ApiResponse::error('Không tìm thấy bài viết kế tiếp', 404);
        }

        return \App\Http\Responses\ApiResponse::success(data: [
            'id' => $nextPost->id ?? null,
            'title' => $nextPost->title,
            'slug' => $nextPost->slug,
            'category' => $nextPost->category ?? 'Làm Đẹp',
            'read_time' => $nextPost->read_time ?? '5 phút đọc',
            'views' => (int) ($nextPost->views ?? 0),
            'author' => $nextPost->author ?? 'KKM Beauty Specialist',
            'author_avatar' => $nextPost->author_avatar ?? 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150&auto=format&fit=crop&q=80',
            'published_at' => date('d/m/Y', strtotime($nextPost->published_at ?? now())),
            'content' => $nextPost->content ?? '',
            'url' => route('blog.show', $nextPost->slug),
        ]);
    }
    // #endregion
}
