<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Services\BlogService;
use Illuminate\Database\Seeder;

class BlogPostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = BlogService::getStaticBlogPosts();

        foreach ($posts as $postData) {
            BlogPost::updateOrCreate(
                ['slug' => $postData['slug']],
                [
                    'title' => $postData['title'],
                    'excerpt' => $postData['excerpt'],
                    'content' => $postData['content'],
                    'thumbnail' => $postData['thumbnail'],
                    'category' => $postData['category'],
                    'author' => $postData['author'],
                    'author_avatar' => $postData['author_avatar'],
                    'read_time' => $postData['read_time'],
                    'views' => $postData['views'],
                    'is_featured' => $postData['is_featured'],
                    'published_at' => $postData['published_at'],
                ]
            );
        }
    }
}
