<?php

namespace Database\Seeders;

use App\Services\BlogService;
use Illuminate\Database\Seeder;

class BlogPostSeeder extends Seeder
{
    public function run(): void
    {
        $blogService = app(BlogService::class);
        $posts = BlogService::getStaticBlogPosts();

        foreach ($posts as $postData) {
            $blogService->ThemBaiViet($postData);
        }
    }
}
