<?php

namespace App\Services;

use App\Contracts\CustomerManagementInterface;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserService implements CustomerManagementInterface
{
    public function DangNhap(string $emailOrPhone, string $password): ?User
    {
        $user = User::where('email', $emailOrPhone)->orWhere('phone', $emailOrPhone)->first();

        return $user && Hash::check($password, $user->password) ? $user : null;
    }

    public function DangKy(array $data): User
    {
        return User::forceCreate([
            'name' => $data['fullname'],
            'fullname' => $data['fullname'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'address' => $data['address'],
            'password' => Hash::make($data['password']),
            'role' => 'customer',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function DaTonTaiEmailHoacDienThoai(string $email, string $phone): bool
    {
        return User::where('email', $email)->orWhere('phone', $phone)->exists();
    }

    public function DangNhapAdmin(string $email, string $password): ?User
    {
        $user = User::where('email', $email)->where('role', 'admin')->first();

        return $user && Hash::check($password, $user->password) ? $user : null;
    }

    public function ThemKhachHang(array $data): User
    {
        return User::forceCreate([
            'name' => $data['fullname'],
            'fullname' => $data['fullname'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'role' => 'customer',
            'created_at' => now(),
            'updated_at' => now(),
            'password' => Hash::make($data['password']),
        ]);
    }

    public function SuaKhachHang(int $customerId, array $data): bool
    {
        $values = [
            'name' => $data['fullname'],
            'fullname' => $data['fullname'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'role' => 'customer',
            'updated_at' => now(),
        ];

        if (isset($data['password'])) {
            $values['password'] = Hash::make($data['password']);
        }

        return User::where('id', $customerId)->where('role', '!=', 'admin')->update($values) > 0;
    }

    public function XoaKhachHang(int $customerId): bool
    {
        return User::where('id', $customerId)->where('role', '!=', 'admin')->delete() > 0;
    }
}
