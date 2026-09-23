<?php

namespace App\Services;

use App\Contracts\CustomerManagementInterface;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserService implements CustomerManagementInterface
{
    // #region Xác thực & Quản lý Tài khoản Khách hàng
    public function DangNhap(string $emailOrPhone, string $password): ?User
    {
        $user = User::where('email', $emailOrPhone)->orWhere('phone', $emailOrPhone)->first();

        return $user && $this->KiemTraMatKhau($user, $password) ? $user : null;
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

        return $user && $this->KiemTraMatKhau($user, $password) ? $user : null;
    }

    private function KiemTraMatKhau(User $user, string $password): bool
    {
        if (empty($user->password)) {
            return false;
        }

        try {
            if (Hash::check($password, $user->password)) {
                return true;
            }
        } catch (\RuntimeException $e) {
            // Không phải thuật toán Bcrypt hợp lệ (dữ liệu legacy / chuỗi lạ)
        }

        // Tự động tương thích nếu mật khẩu cũ là plain-text hoặc MD5 và nâng cấp lên Bcrypt
        if ($user->password === $password || $user->password === md5($password)) {
            $user->update(['password' => Hash::make($password)]);
            return true;
        }

        return false;
    }
    // #endregion

    // #region Quản trị Khách hàng (Admin CRUD)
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
    // #endregion
}
