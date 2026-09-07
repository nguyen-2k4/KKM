<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * TC-12: Đăng ký tài khoản mới hợp lệ
     */
    public function test_dang_ky_tai_khoan_moi_hop_le(): void
    {
        $response = $this->post('/api.php?action=register', [
            'fullname' => 'Nguyen Van Test',
            'phone' => '0901234567',
            'email' => 'test@example.com',
            'address' => 'Ho Chi Minh City',
            'password' => 'password123',
        ]);

        $response->assertStatus(200);

        $response->assertJson([
            'status' => 'success',
            'role' => 'customer',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'phone' => '0901234567',
            'role' => 'customer',
        ]);

        $this->assertNotNull(session('user_id'));
        $this->assertEquals('customer', session('user_role'));
    }

    /**
     * TC-13: Đăng ký trùng Email/SĐT
     */
    public function test_dang_ky_trung_email_hoac_so_dien_thoai(): void
    {
        DB::table('users')->insert([
            'name' => 'Existing User',
            'fullname' => 'Existing User',
            'phone' => '0909999999',
            'email' => 'existing@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->post('/api.php?action=register', [
            'fullname' => 'New User',
            'phone' => '0909999999',
            'email' => 'new@example.com',
            'address' => 'HCM',
            'password' => 'password123',
        ]);

        $response->assertStatus(400);

        $response->assertJson([
            'status' => 'error',
        ]);
    }

    /**
     * TC-14: Đăng ký thiếu thông tin
     */
    public function test_dang_ky_thieu_thong_tin(): void
    {
        $response = $this->post('/api.php?action=register', [
            'fullname' => '',
            'phone' => '',
            'email' => '',
            'password' => '',
        ]);

        $response->assertStatus(400);

        $response->assertJson([
            'status' => 'error',
            'message' => 'Vui lòng điền đầy đủ thông tin',
        ]);
    }

    /**
     * TC-15: Đăng nhập khách hàng thành công
     */
    public function test_dang_nhap_khach_hang_thanh_cong(): void
    {
        DB::table('users')->insert([
            'name' => 'Test User',
            'fullname' => 'Test User',
            'phone' => '0901111111',
            'email' => 'login@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->post('/api.php?action=login', [
            'email_or_phone' => 'login@example.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(200);

        $response->assertJson([
            'status' => 'success',
            'role' => 'customer',
        ]);

        $this->assertNotNull(session('user_id'));
    }

    /**
     * TC-16: Đăng nhập sai mật khẩu
     */
    public function test_dang_nhap_sai_mat_khau(): void
    {
        DB::table('users')->insert([
            'name' => 'Test User',
            'fullname' => 'Test User',
            'phone' => '0902222222',
            'email' => 'wrongpass@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->post('/api.php?action=login', [
            'email_or_phone' => 'wrongpass@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertStatus(400);

        $response->assertJson([
            'status' => 'error',
        ]);

        $this->assertNull(session('user_id'));
    }

    /**
     * TC-17: Đăng xuất tài khoản
     */
    public function test_dang_xuat_tai_khoan(): void
    {
        $this->withSession([
            'user_id' => 1,
            'user_name' => 'Test User',
            'user_role' => 'customer',
        ]);

        $response = $this->get('/logout');

        $response->assertStatus(302);
        $response->assertRedirect('/');

        $this->assertNull(session('user_id'));
        $this->assertNull(session('user_role'));
    }

    /**
     * Test registration with invalid email format
     */
    public function test_dang_ky_email_khong_hop_le(): void
    {
        $response = $this->post('/api.php?action=register', [
            'fullname' => 'Nguyen Van Test',
            'phone' => '0901234567',
            'email' => 'invalid-email-format',
            'address' => 'Ho Chi Minh City',
            'password' => 'password123',
        ]);

        $response->assertStatus(400);
        $response->assertJson([
            'status' => 'error',
            'message' => 'Email hoặc mật khẩu không hợp lệ',
        ]);
    }

    /**
     * Test registration with password too short
     */
    public function test_dang_ky_mat_khau_ngan(): void
    {
        $response = $this->post('/api.php?action=register', [
            'fullname' => 'Nguyen Van Test',
            'phone' => '0901234567',
            'email' => 'valid@example.com',
            'address' => 'Ho Chi Minh City',
            'password' => '123',
        ]);

        $response->assertStatus(400);
        $response->assertJson([
            'status' => 'error',
            'message' => 'Email hoặc mật khẩu không hợp lệ',
        ]);
    }

    /**
     * Test login with non-existent user
     */
    public function test_dang_nhap_user_khong_ton_tai(): void
    {
        $response = $this->post('/api.php?action=login', [
            'email_or_phone' => 'notfound@example.com',
            'password' => 'somepassword',
        ]);

        $response->assertStatus(400);
        $response->assertJson([
            'status' => 'error',
            'message' => 'Tài khoản hoặc mật khẩu không chính xác',
        ]);
    }

    /**
     * Test JSON API logout action
     */
    public function test_api_dang_xuat(): void
    {
        $this->withSession([
            'user_id' => 1,
            'user_name' => 'Test User',
            'user_role' => 'customer',
        ]);

        $response = $this->get('/api.php?action=logout');

        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'success',
        ]);

        $this->assertNull(session('user_id'));
    }
}