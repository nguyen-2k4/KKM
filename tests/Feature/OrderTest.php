<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    /**
     * TC-18: Đặt hàng thành công COD
     */
    public function test_dat_hang_thanh_cong_cod(): void
    {
        $product = Product::factory()->create([
            'name' => 'Test Cream',
            'price' => 150000,
        ]);

        $response = $this->post('/api.php?action=checkout', [
            'name' => 'Nguyen Van Test',
            'phone' => '0901234567',
            'email' => 'order@example.com',
            'address' => 'Ho Chi Minh City',
            'payment' => 'COD',
            'note' => 'Giao hang gio hanh chinh',
            'cart' => [
                [
                    'id' => $product->id,
                    'quantity' => 2,
                ],
            ],
        ]);

        $response->assertStatus(200);

        $response->assertJson([
            'status' => 'success',
        ]);

        $this->assertDatabaseHas('orders', [
            'customer_phone' => '0901234567',
            'payment_method' => 'COD',
            'total_amount' => 300000,
            'status' => 'Pending',
        ]);

        $orderId = $response->json('order_id');

        $this->assertDatabaseHas('order_items', [
            'order_id' => $orderId,
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 150000,
        ]);

        $this->assertStringStartsWith(
            'KKM',
            DB::table('orders')->where('id', $orderId)->value('shipping_code')
        );
    }

    /**
     * TC-19: Đặt hàng khi giỏ rỗng / thiếu thông tin
     */
    public function test_dat_hang_khi_gio_rong_hoac_thieu_thong_tin(): void
    {
        $response = $this->post('/api.php?action=checkout', [
            'name' => '',
            'phone' => '',
            'address' => '',
            'cart' => [],
        ]);

        $response->assertStatus(400);

        $response->assertJson([
            'status' => 'error',
        ]);

        $this->assertDatabaseCount('orders', 0);
    }

    /**
     * TC-20: Tra cứu đơn theo số điện thoại
     */
    public function test_tra_cuu_don_theo_so_dien_thoai(): void
    {
        DB::table('orders')->insert([
            'customer_name' => 'Nguyen Van Test',
            'customer_phone' => '0901234567',
            'customer_email' => 'order@example.com',
            'customer_address' => 'HCM',
            'payment_method' => 'COD',
            'total_amount' => 200000,
            'status' => 'Pending',
            'shipping_code' => 'KKM12345678VN',
            'estimated_delivery_date' => now()->addDays(3)->toDateString(),
            'created_at' => now(),
        ]);

        $response = $this->get('/api.php?action=order_history&q=0901234567');

        $response->assertStatus(200);

        $response->assertJson([
            'status' => 'success',
        ]);

        $this->assertCount(1, $response->json('data'));
        $this->assertEquals(
            '0901234567',
            $response->json('data.0.customer_phone')
        );
    }

    /**
     * TC-21: Tra cứu đơn theo mã đơn hàng
     */
    public function test_tra_cuu_don_theo_ma_don_hang(): void
    {
        $orderId = DB::table('orders')->insertGetId([
            'customer_name' => 'Nguyen Van Test',
            'customer_phone' => '0901234567',
            'customer_email' => 'order@example.com',
            'customer_address' => 'HCM',
            'payment_method' => 'COD',
            'total_amount' => 250000,
            'status' => 'Pending',
            'shipping_code' => 'KKM87654321VN',
            'estimated_delivery_date' => now()->addDays(3)->toDateString(),
            'created_at' => now(),
        ]);

        $response = $this->get(
            '/api.php?action=order_history&q=' . urlencode('#' . $orderId)
        );

        $response->assertStatus(200);

        $response->assertJson([
            'status' => 'success',
        ]);

        $this->assertCount(1, $response->json('data'));
        $this->assertEquals(
            $orderId,
            $response->json('data.0.id')
        );
    }

    /**
     * Test idempotency key during checkout
     */
    public function test_checkout_idempotency_key(): void
    {
        $product = Product::factory()->create([
            'name' => 'Test Cream',
            'price' => 150000,
        ]);

        $idempotencyKey = \Illuminate\Support\Str::uuid()->toString();

        $payload = [
            'name' => 'Nguyen Van Test',
            'phone' => '0901234567',
            'email' => 'order@example.com',
            'address' => 'Ho Chi Minh City',
            'payment' => 'COD',
            'note' => 'Giao hang gio hanh chinh',
            'cart' => [
                [
                    'id' => $product->id,
                    'quantity' => 2,
                ],
            ],
            'idempotency_key' => $idempotencyKey,
        ];

        // First checkout request
        $response1 = $this->post('/api.php?action=checkout', $payload);
        $response1->assertStatus(200);
        $orderId1 = $response1->json('order_id');

        // Second checkout request with the same idempotency key
        $response2 = $this->post('/api.php?action=checkout', $payload);
        $response2->assertStatus(200);
        $orderId2 = $response2->json('order_id');

        // Verify that only one order is created in database
        $this->assertEquals($orderId1, $orderId2);
        $this->assertDatabaseCount('orders', 1);
    }

    /**
     * Test SePay webhook success
     */
    public function test_sepay_webhook_thanh_cong(): void
    {
        $token = 'mock_sepay_token';
        putenv("SEPAY_API_TOKEN={$token}");

        $orderId = DB::table('orders')->insertGetId([
            'customer_name' => 'Nguyen Van Test',
            'customer_phone' => '0901234567',
            'customer_email' => 'order@example.com',
            'customer_address' => 'HCM',
            'payment_method' => 'BANKING',
            'total_amount' => 300000,
            'status' => 'Pending',
            'created_at' => now(),
        ]);

        $payload = [
            'transactionContent' => "KKM DH{$orderId} 0901234567",
            'amountIn' => 300000,
        ];

        $response = $this->post('/api.php?action=sepay_webhook', $payload, [
            'Authorization' => "Bearer {$token}",
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'success',
        ]);

        $this->assertDatabaseHas('orders', [
            'id' => $orderId,
            'status' => 'Completed',
        ]);
    }

    /**
     * Test SePay webhook unauthorized
     */
    public function test_sepay_webhook_unauthorized(): void
    {
        $response = $this->post('/api.php?action=sepay_webhook', [], [
            'Authorization' => 'Bearer wrong_token',
        ]);

        $response->assertStatus(401);
    }

    /**
     * Test payment verification check success
     */
    public function test_kiem_tra_thanh_toan_thanh_cong(): void
    {
        $orderId = DB::table('orders')->insertGetId([
            'customer_name' => 'Nguyen Van Test',
            'customer_phone' => '0901234567',
            'customer_email' => 'order@example.com',
            'customer_address' => 'HCM',
            'payment_method' => 'BANKING',
            'total_amount' => 300000,
            'status' => 'Completed',
            'created_at' => now(),
        ]);

        $response = $this->get('/api.php?action=check_payment&order_id=' . $orderId);
        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'success',
            'paid' => true,
        ]);
    }

    /**
     * Test payment verification check with non-existing order
     */
    public function test_kiem_tra_thanh_toan_order_khong_ton_tai(): void
    {
        $response = $this->get('/api.php?action=check_payment&order_id=99999');
        $response->assertStatus(404);
        $response->assertJson([
            'status' => 'error',
        ]);
    }

    /**
     * Test search order history by email and shipping code
     */
    public function test_order_history_search_by_email_or_shipping_code(): void
    {
        DB::table('orders')->insert([
            'customer_name' => 'Nguyen Van SpecialName',
            'customer_phone' => '0901234567',
            'customer_email' => 'special@example.com',
            'customer_address' => 'HCM',
            'payment_method' => 'COD',
            'total_amount' => 200000,
            'status' => 'Pending',
            'shipping_code' => 'KKM77777777VN',
            'created_at' => now(),
        ]);

        // Search by email
        $response = $this->get('/api.php?action=order_history&q=special@example.com');
        $response->assertStatus(200);
        $this->assertCount(1, $response->json('data'));
        $this->assertEquals('Nguyen Van SpecialName', $response->json('data.0.customer_name'));

        // Search by shipping code
        $response2 = $this->get('/api.php?action=order_history&q=KKM77777777VN');
        $response2->assertStatus(200);
        $this->assertCount(1, $response2->json('data'));
    }

    /**
     * Test order history with neither session nor query parameter q
     */
    public function test_order_history_chua_dang_nhap_khong_tu_khoa(): void
    {
        $response = $this->get('/api.php?action=order_history');
        $response->assertStatus(401);
        $response->assertJson([
            'status' => 'error',
            'message' => 'Vui lòng đăng nhập để xem lịch sử mua hàng',
        ]);
    }

    /**
     * Test order history page UI when not logged in
     */
    public function test_trang_lich_su_mua_hang_chua_dang_nhap(): void
    {
        $response = $this->get('/order_history.php');
        $response->assertStatus(200);
        $response->assertViewIs('shop.orders');
        $response->assertViewHas('authenticated', false);
    }

    /**
     * Test order history page UI when logged in
     */
    public function test_trang_lich_su_mua_hang_da_dang_nhap(): void
    {
        $response = $this->withSession([
            'user_id' => 1,
            'user_name' => 'Customer',
        ])->get('/order_history.php');

        $response->assertStatus(200);
        $response->assertViewIs('shop.orders');
        $response->assertViewHas('authenticated', true);
        $response->assertViewHas('orders');
    }
}