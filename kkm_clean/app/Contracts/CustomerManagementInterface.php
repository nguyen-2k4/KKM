<?php

namespace App\Contracts;

use App\Models\User;

interface CustomerManagementInterface
{
    public function DangNhap(string $emailOrPhone, string $password): ?User;
    
    public function DangNhapAdmin(string $email, string $password): ?User;

    public function DangKy(array $data): User;

    public function ThemKhachHang(array $data): User;

    public function SuaKhachHang(int $customerId, array $data): bool;

    public function XoaKhachHang(int $customerId): bool;

    public function DaTonTaiEmailHoacDienThoai(string $email, string $phone): bool;
}
