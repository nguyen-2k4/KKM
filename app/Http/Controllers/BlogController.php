<?php

namespace App\Http\Controllers;

use App\Services\BlogService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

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

    // #region API Đọc Bài Viết Liên Tục (Infinite Scroll)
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
            'title' => strip_tags((string) $nextPost->title),
            'slug' => $nextPost->slug,
            'category' => strip_tags((string) ($nextPost->category ?? 'Làm Đẹp')),
            'read_time' => strip_tags((string) ($nextPost->read_time ?? '5 phút đọc')),
            'views' => (int) ($nextPost->views ?? 0),
            'author' => strip_tags((string) ($nextPost->author ?? 'KKM Beauty Specialist')),
            'author_avatar' => BlogService::cleanUrl(
                $nextPost->author_avatar ?? null,
                'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150&auto=format&fit=crop&q=80'
            ),
            'published_at' => date('d/m/Y', strtotime($nextPost->published_at ?? now())),
            'content' => $nextPost->content ?? '',
            'url' => route('blog.show', $nextPost->slug),
        ]);
    }
    // #endregion

    // #region Proxy Phục vụ Hình ảnh Blog (Ẩn 100% URL API Backend khỏi F12 Trình duyệt)
    /**
     * Phục vụ hình ảnh bài viết thông qua domain nội bộ của Laravel (/blog/images/{filename})
     * Giúp che giấu hoàn toàn địa chỉ máy chủ Next.js / Vercel API ở phía Client
     */
    public function serveImage(string $filename): Response
    {
        $safeFilename = basename($filename);
        if (empty($safeFilename) || $safeFilename !== $filename || str_contains($filename, '..')) {
            abort(400, 'Tên file hình ảnh không hợp lệ.');
        }

        // 1. Ưu tiên phục vụ trực tiếp từ kho ảnh tĩnh public/images/ của Laravel nếu có sẵn (Tốc độ 0ms)
        $localPath = public_path('images/' . $safeFilename);
        if (is_file($localPath) && preg_match('/\.(jpg|jpeg|png|webp|gif)$/i', $safeFilename)) {
            return response()->file($localPath, [
                'Cache-Control' => 'public, max-age=31536000, immutable',
                'X-Content-Type-Options' => 'nosniff',
                'Content-Security-Policy' => "default-src 'none'; sandbox",
            ]);
        }

        // 2. Nếu là ảnh mới upload lưu trong MongoDB, Laravel gọi ngầm Server-to-Server tới Blog API
        $remoteImage = $this->blogService->LayAnhTuApi($safeFilename);
        if ($remoteImage && !empty($remoteImage['body'])) {
            return response($remoteImage['body'], 200, [
                'Content-Type' => $remoteImage['mime'] ?? 'image/jpeg',
                'Content-Length' => strlen($remoteImage['body']),
                'Cache-Control' => 'public, max-age=86400',
                'X-Content-Type-Options' => 'nosniff',
                'Content-Security-Policy' => "default-src 'none'; sandbox",
            ]);
        }

        // 3. Fallback ảnh mặc định nếu không tìm thấy
        $fallbackPath = public_path('images/kkm_prod_1.jpg');
        if (is_file($fallbackPath)) {
            return response()->file($fallbackPath, [
                'Cache-Control' => 'public, max-age=3600',
                'X-Content-Type-Options' => 'nosniff',
            ]);
        }

        abort(404, 'Không tìm thấy hình ảnh yêu cầu.');
    }
    // #endregion
}
