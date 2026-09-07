<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use RefreshDatabase;

    /**
     * TC-01: Trang chủ tải thành công
     */
    public function test_trang_chu_tai_thanh_cong(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    /**
     * TC-02: Quick Search Overlay
     *
     * Backend kiểm tra route tìm kiếm với từ khóa cream.
     * Việc mở popup và nhấn Enter thuộc phần JavaScript/UI.
     */
    public function test_quick_search_voi_tu_khoa_cream(): void
    {
        $response = $this->get('/products.php?q=cream');

        $response->assertStatus(200);
    }
}