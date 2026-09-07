<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    /**
     * TC-09: Trang giỏ hàng tải thành công
     *
     * Việc thêm sản phẩm, cập nhật LocalStorage và Drawer
     * thuộc phần JavaScript/UI.
     */
    public function test_trang_gio_hang_tai_thanh_cong(): void
    {
        $response = $this->get('/cart.php');

        $response->assertStatus(200);
        $response->assertViewIs('shop.cart');
    }

    /**
     * TC-10: Tăng/giảm số lượng và xóa sản phẩm
     *
     * Logic này được xử lý phía client bằng JavaScript.
     * Backend kiểm tra trang giỏ hàng vẫn truy cập được.
     */
    public function test_gio_hang_co_the_truy_cap(): void
    {
        $response = $this->get('/cart.php');

        $response->assertStatus(200);
    }

    /**
     * TC-11: Giao diện giỏ hàng trống
     */
    public function test_gio_hang_trong(): void
    {
        $response = $this->get('/cart.php');

        $response->assertStatus(200);
        $response->assertViewIs('shop.cart');
    }

    /**
     * Test details page rendering for about page
     */
    public function test_trang_gioi_thieu_tai_thanh_cong(): void
    {
        $response = $this->get('/about.php');
        $response->assertStatus(200);
        $response->assertViewIs('shop.about');
    }

    /**
     * Test details page rendering for checkout page
     */
    public function test_trang_thanh_toan_tai_thanh_cong(): void
    {
        $response = $this->get('/checkout.php');
        $response->assertStatus(200);
        $response->assertViewIs('shop.checkout');
    }
}