<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Tạo dữ liệu sản phẩm mẫu cho các test.
     */
    private function createSampleProducts(): void
    {
        DB::table('products')->insert([
            [
                'name' => 'Hydrating Cream Wecure',
                'brand' => 'Wecure',
                'category' => 'skin-care',
                'image' => 'cream.jpg',
                'price' => 250000,
                'old_price' => 300000,
                'rating' => 4.5,
                'review_count' => 10,
                'keywords' => 'cream hydrating moisturizer skin',
                'description' => 'Kem dưỡng ẩm Wecure.',
                'ingredients' => 'Water, Glycerin',
                'usage_info' => 'Sử dụng ngày 2 lần.',
                'is_new' => true,
                'is_hot' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Wecure Sun Cream',
                'brand' => 'Wecure',
                'category' => 'sun-care',
                'image' => 'sun-cream.jpg',
                'price' => 200000,
                'old_price' => 250000,
                'rating' => 4.2,
                'review_count' => 8,
                'keywords' => 'sun cream sunscreen',
                'description' => 'Kem chống nắng Wecure.',
                'ingredients' => 'Water',
                'usage_info' => 'Sử dụng trước khi ra ngoài.',
                'is_new' => true,
                'is_hot' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Wecure Lipstick',
                'brand' => 'Wecure',
                'category' => 'makeup',
                'image' => 'lipstick.jpg',
                'price' => 150000,
                'old_price' => null,
                'rating' => 4.0,
                'review_count' => 5,
                'keywords' => 'lipstick makeup lips',
                'description' => 'Son môi Wecure.',
                'ingredients' => 'Wax, Oil',
                'usage_info' => 'Thoa trực tiếp lên môi.',
                'is_new' => false,
                'is_hot' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * TC-03: Danh sách tất cả sản phẩm
     */
    public function test_danh_sach_tat_ca_san_pham(): void
    {
        $this->createSampleProducts();

        $response = $this->get('/products.php');

        $response->assertStatus(200);
        $response->assertViewIs('shop.products');
        $response->assertViewHas('products');

        $products = $response->viewData('products');

        $this->assertCount(3, $products->items());
    }

    /**
     * TC-04: Lọc theo Danh mục
     */
    public function test_loc_theo_danh_muc(): void
    {
        $this->createSampleProducts();

        $response = $this->get('/products.php?category=skin-care');

        $response->assertStatus(200);
        $response->assertViewIs('shop.products');
        $response->assertViewHas('products');

        $products = $response->viewData('products');

        $this->assertCount(1, $products->items());

        $this->assertEquals(
            'Hydrating Cream Wecure',
            $products->items()[0]->name
        );

        $this->assertEquals(
            'skin-care',
            $products->items()[0]->category
        );
    }

    /**
     * TC-05: Lọc theo Thương hiệu
     */
    public function test_loc_theo_thuong_hieu(): void
    {
        $this->createSampleProducts();

        $response = $this->get('/products.php?brand=Wecure');

        $response->assertStatus(200);
        $response->assertViewIs('shop.products');
        $response->assertViewHas('products');

        $products = $response->viewData('products');

        $this->assertCount(3, $products->items());

        $names = collect($products->items())->pluck('name');

        $this->assertTrue(
            $names->contains('Hydrating Cream Wecure')
        );

        $this->assertTrue(
            $names->contains('Wecure Sun Cream')
        );

        $this->assertTrue(
            $names->contains('Wecure Lipstick')
        );
    }

    /**
     * TC-06: Tìm kiếm theo từ khóa
     */
    public function test_tim_kiem_theo_tu_khoa(): void
    {
        $this->createSampleProducts();

        $response = $this->get('/products.php?q=cream');

        $response->assertStatus(200);
        $response->assertViewIs('shop.products');
        $response->assertViewHas('products');

        $products = $response->viewData('products');

        $this->assertCount(2, $products->items());

        $names = collect($products->items())->pluck('name');

        $this->assertTrue(
            $names->contains('Hydrating Cream Wecure')
        );

        $this->assertTrue(
            $names->contains('Wecure Sun Cream')
        );
    }

    /**
     * TC-07: Chi tiết sản phẩm hợp lệ
     */
    public function test_chi_tiet_san_pham_hop_le(): void
    {
        $this->createSampleProducts();

        $product = DB::table('products')
            ->where('name', 'Hydrating Cream Wecure')
            ->first();

        $response = $this->get('/product.php?id=' . $product->id);

        $response->assertStatus(200);
        $response->assertViewIs('shop.product');
        $response->assertViewHas('product');
        $response->assertViewHas('related');

        $response->assertSee('Hydrating Cream Wecure');
    }

    /**
     * TC-08: Chi tiết sản phẩm không tồn tại
     */
    public function test_chi_tiet_san_pham_khong_ton_tai(): void
    {
        $response = $this->get('/product.php?id=99999');

        $response->assertStatus(404);
    }

    /**
     * Test JSON API list of products
     */
    public function test_api_danh_sach_san_pham(): void
    {
        $this->createSampleProducts();

        $response = $this->get('/api/products');
        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'success',
        ]);
        $this->assertCount(3, $response->json('data'));

        // Legacy action check
        $responseLegacy = $this->get('/api.php?action=products');
        $responseLegacy->assertStatus(200);
        $responseLegacy->assertJson([
            'status' => 'success',
        ]);
    }

    /**
     * Test JSON API detail of existing product
     */
    public function test_api_chi_tiet_san_pham_ton_tai(): void
    {
        $this->createSampleProducts();
        $product = DB::table('products')->where('name', 'Hydrating Cream Wecure')->first();

        $response = $this->get('/api/products/' . $product->id);
        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'success',
            'data' => [
                'name' => 'Hydrating Cream Wecure',
            ],
        ]);

        // Legacy action check
        $responseLegacy = $this->get('/api.php?action=product&id=' . $product->id);
        $responseLegacy->assertStatus(200);
        $responseLegacy->assertJson([
            'status' => 'success',
        ]);
    }

    /**
     * Test JSON API detail of non-existing product
     */
    public function test_api_chi_tiet_san_pham_khong_ton_tai(): void
    {
        $response = $this->get('/api/products/99999');
        $response->assertStatus(404);
        $response->assertJson([
            'status' => 'error',
            'message' => 'Không tìm thấy sản phẩm',
        ]);

        // Legacy action check
        $responseLegacy = $this->get('/api.php?action=product&id=99999');
        $responseLegacy->assertStatus(404);
        $responseLegacy->assertJson([
            'status' => 'error',
        ]);
    }
}