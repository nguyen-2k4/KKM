<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Tạo admin phục vụ các test.
     */
    private function createAdmin(): int
    {
        return DB::table('users')->insertGetId([
            'name' => 'Administrator',
            'fullname' => 'Administrator',
            'phone' => '0999999999',
            'email' => 'admin@test.vn',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * TC-22: Đăng nhập Admin
     */
    public function test_dang_nhap_admin(): void
    {
        $this->createAdmin();

        $response = $this->post('/admin.php', [
            'action' => 'login',
            'email' => 'admin@test.vn',
            'password' => 'admin123',
        ]);

        $response->assertStatus(302);
        $response->assertRedirect('/admin.php');

        $this->assertNotNull(session('admin_id'));
        $this->assertEquals('Administrator', session('admin_name'));
    }

    /**
     * TC-23: Xem thống kê tổng quan
     */
    public function test_xem_thong_ke_tong_quan(): void
    {
        $this->createAdmin();

        DB::table('users')->insert([
            'name' => 'Customer',
            'fullname' => 'Customer',
            'phone' => '0901111111',
            'email' => 'customer@test.vn',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('orders')->insert([
            'customer_name' => 'Customer',
            'customer_phone' => '0901111111',
            'customer_email' => 'customer@test.vn',
            'customer_address' => 'HCM',
            'payment_method' => 'COD',
            'total_amount' => 500000,
            'status' => 'Completed',
            'created_at' => now(),
        ]);

        $response = $this->withSession([
            'admin_id' => 1,
            'admin_name' => 'Administrator',
        ])->get('/admin.php');

        $response->assertStatus(200);
        $response->assertViewIs('shop.admin');
        $response->assertViewHas('stats');

        $stats = $response->viewData('stats');

        $this->assertEquals(1, $stats['users']);
        $this->assertEquals(1, $stats['orders']);
        $this->assertEquals(500000, $stats['revenue']);
    }

    /**
     * TC-24: CRUD tài khoản khách hàng
     */
    public function test_crud_tai_khoan_khach_hang(): void
    {
        $this->createAdmin();

        // CREATE
        $response = $this->withSession([
            'admin_id' => 1,
            'admin_name' => 'Administrator',
        ])->post('/admin.php', [
            'action' => 'customer_create',
            'fullname' => 'Customer Test',
            'email' => 'customer@test.vn',
            'phone' => '0903333333',
            'address' => 'HCM',
            'password' => 'password123',
        ]);

        $response->assertStatus(302);

        $this->assertDatabaseHas('users', [
            'email' => 'customer@test.vn',
            'fullname' => 'Customer Test',
            'role' => 'customer',
        ]);

        $customerId = DB::table('users')
            ->where('email', 'customer@test.vn')
            ->value('id');

        // UPDATE
        $response = $this->withSession([
            'admin_id' => 1,
            'admin_name' => 'Administrator',
        ])->post('/admin.php', [
            'action' => 'customer_update',
            'customer_id' => $customerId,
            'fullname' => 'Customer Updated',
            'email' => 'customer@test.vn',
            'phone' => '0904444444',
            'address' => 'District 1',
        ]);

        $response->assertStatus(302);

        $this->assertDatabaseHas('users', [
            'id' => $customerId,
            'fullname' => 'Customer Updated',
            'phone' => '0904444444',
        ]);

        // DELETE
        $response = $this->withSession([
            'admin_id' => 1,
            'admin_name' => 'Administrator',
        ])->post('/admin.php', [
            'action' => 'customer_delete',
            'customer_id' => $customerId,
        ]);

        $response->assertStatus(302);

        $this->assertDatabaseMissing('users', [
            'id' => $customerId,
        ]);
    }

    /**
     * TC-25: Đổi trạng thái đơn hàng
     */
    public function test_doi_trang_thai_don_hang(): void
    {
        $this->createAdmin();

        $orderId = DB::table('orders')->insertGetId([
            'customer_name' => 'Customer',
            'customer_phone' => '0905555555',
            'customer_email' => 'customer@test.vn',
            'customer_address' => 'HCM',
            'payment_method' => 'COD',
            'total_amount' => 300000,
            'status' => 'Pending',
            'created_at' => now(),
        ]);

        $response = $this->withSession([
            'admin_id' => 1,
            'admin_name' => 'Administrator',
        ])->post('/admin.php', [
            'action' => 'status',
            'order_id' => $orderId,
            'status' => 'Completed',
        ]);

        $response->assertStatus(302);

        $this->assertDatabaseHas('orders', [
            'id' => $orderId,
            'status' => 'Completed',
        ]);
    }

    /**
     * Test admin logout via GET action
     */
    public function test_admin_logout_via_get(): void
    {
        $response = $this->withSession([
            'admin_id' => 1,
            'admin_name' => 'Administrator',
        ])->get('/admin.php?action=logout');

        $response->assertStatus(302);
        $response->assertRedirect('/admin.php');
        $this->assertNull(session('admin_id'));
    }

    /**
     * Test unauthenticated access to admin page
     */
    public function test_truy_cap_admin_chua_dang_nhap(): void
    {
        $response = $this->get('/admin.php');
        $response->assertStatus(200);
        $response->assertViewIs('shop.admin');
        $response->assertViewHas('authenticated', false);
    }

    /**
     * Test unauthenticated post action aborts
     */
    public function test_thao_tac_admin_chua_dang_nhap_bi_chan(): void
    {
        $response = $this->post('/admin.php', [
            'action' => 'status',
            'order_id' => 1,
            'status' => 'Completed',
        ]);
        $response->assertStatus(403);
    }

    /**
     * Test customer_create validation error (duplicate email)
     */
    public function test_admin_them_khach_hang_trung_email(): void
    {
        $this->createAdmin();

        DB::table('users')->insert([
            'name' => 'Existing',
            'fullname' => 'Existing User',
            'phone' => '0901234567',
            'email' => 'duplicate@test.vn',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        $response = $this->withSession([
            'admin_id' => 1,
            'admin_name' => 'Administrator',
        ])->post('/admin.php', [
            'action' => 'customer_create',
            'fullname' => 'New Customer',
            'email' => 'duplicate@test.vn',
            'phone' => '0907654321',
            'address' => 'HCM',
            'password' => 'password123',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHasErrors(['email']);
    }

    /**
     * Test customer_update validation error (duplicate email of another user)
     */
    public function test_admin_sua_khach_hang_trung_email(): void
    {
        $this->createAdmin();

        $user1 = DB::table('users')->insertGetId([
            'name' => 'User1',
            'fullname' => 'User One',
            'phone' => '0901111111',
            'email' => 'user1@test.vn',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        DB::table('users')->insert([
            'name' => 'User2',
            'fullname' => 'User Two',
            'phone' => '0902222222',
            'email' => 'user2@test.vn',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        $response = $this->withSession([
            'admin_id' => 1,
            'admin_name' => 'Administrator',
        ])->post('/admin.php', [
            'action' => 'customer_update',
            'customer_id' => $user1,
            'fullname' => 'User One Updated',
            'email' => 'user2@test.vn',
            'phone' => '0901111111',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHasErrors(['email']);
    }

    /**
     * Test order deletion action
     */
    public function test_admin_xoa_don_hang(): void
    {
        $this->createAdmin();

        $orderId = DB::table('orders')->insertGetId([
            'customer_name' => 'Customer',
            'customer_phone' => '0905555555',
            'customer_email' => 'customer@test.vn',
            'customer_address' => 'HCM',
            'payment_method' => 'COD',
            'total_amount' => 300000,
            'status' => 'Pending',
            'created_at' => now(),
        ]);

        $response = $this->withSession([
            'admin_id' => 1,
            'admin_name' => 'Administrator',
        ])->post('/admin.php', [
            'action' => 'delete',
            'order_id' => $orderId,
        ]);

        $response->assertStatus(302);
        $this->assertDatabaseMissing('orders', [
            'id' => $orderId,
        ]);
    }

    /**
     * Test order status update validation error
     */
    public function test_admin_doi_trang_thai_don_hang_validate_error(): void
    {
        $this->createAdmin();

        $response = $this->withSession([
            'admin_id' => 1,
            'admin_name' => 'Administrator',
        ])->post('/admin.php', [
            'action' => 'status',
            'order_id' => 1,
            'status' => 'InvalidStatus',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHasErrors(['status']);
    }

    /**
     * Test admin panel filtering orders by status
     */
    public function test_admin_filter_don_hang_theo_trang_thai(): void
    {
        $this->createAdmin();

        DB::table('orders')->insert([
            [
                'customer_name' => 'Pending Customer',
                'customer_phone' => '0901111111',
                'customer_email' => 'p@test.com',
                'customer_address' => 'HCM',
                'payment_method' => 'COD',
                'total_amount' => 100000,
                'status' => 'Pending',
                'created_at' => now(),
            ],
            [
                'customer_name' => 'Completed Customer',
                'customer_phone' => '0902222222',
                'customer_email' => 'c@test.com',
                'customer_address' => 'HCM',
                'payment_method' => 'COD',
                'total_amount' => 200000,
                'status' => 'Completed',
                'created_at' => now(),
            ],
        ]);

        $response = $this->withSession([
            'admin_id' => 1,
            'admin_name' => 'Administrator',
        ])->get('/admin.php?order_status=Completed');

        $response->assertStatus(200);
        $response->assertSee('Completed Customer');
        $response->assertDontSee('Pending Customer');
    }

    /**
     * Test admin panel searching orders
     */
    public function test_admin_search_don_hang(): void
    {
        $this->createAdmin();

        DB::table('orders')->insert([
            [
                'customer_name' => 'Normal Customer',
                'customer_phone' => '0901111111',
                'customer_email' => 'n@test.com',
                'customer_address' => 'HCM',
                'payment_method' => 'COD',
                'total_amount' => 100000,
                'status' => 'Pending',
                'created_at' => now(),
            ],
            [
                'customer_name' => 'Special FindMe',
                'customer_phone' => '0902222222',
                'customer_email' => 's@test.com',
                'customer_address' => 'HCM',
                'payment_method' => 'COD',
                'total_amount' => 200000,
                'status' => 'Pending',
                'created_at' => now(),
            ],
        ]);

        $response = $this->withSession([
            'admin_id' => 1,
            'admin_name' => 'Administrator',
        ])->get('/admin.php?order_search=FindMe');

        $response->assertStatus(200);
        $response->assertSee('Special FindMe');
        $response->assertDontSee('Normal Customer');
    }
}