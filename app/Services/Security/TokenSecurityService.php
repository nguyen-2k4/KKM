<?php

namespace App\Services\Security;

use App\Models\User;
use Illuminate\Http\Request;
use Throwable;

class TokenSecurityService
{
    /**
     * Tạo mã Token xác thực vai trò có chữ ký số bí mật HMAC-SHA256
     */
    public function createToken(User $user, string $role = 'customer', int $ttlSeconds = 604800): string
    {
        $header = [
            'alg' => 'HS256',
            'typ' => 'JWT',
        ];

        $now = time();
        $payload = [
            'sub' => $user->id,
            'role' => $role,
            'email' => $user->email,
            'name' => $user->fullname ?: $user->name,
            'iat' => $now,
            'exp' => $now + $ttlSeconds,
            'jti' => bin2hex(random_bytes(16)),
        ];

        $base64Header = $this->base64UrlEncode(json_encode($header, JSON_UNESCAPED_SLASHES));
        $base64Payload = $this->base64UrlEncode(json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
        $signature = $this->sign("$base64Header.$base64Payload");

        return "$base64Header.$base64Payload.$signature";
    }

    /**
     * Xác thực chữ ký số và hạn dùng của Token
     */
    public function verifyToken(?string $token): ?object
    {
        if (empty($token) || !is_string($token)) {
            return null;
        }

        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return null;
        }

        [$base64Header, $base64Payload, $signature] = $parts;

        // 1. Kiểm tra chữ ký số chống giả mạo bằng hàm so sánh timing-safe
        $expectedSignature = $this->sign("$base64Header.$base64Payload");
        if (!hash_equals($expectedSignature, $signature)) {
            return null; // Chữ ký bị sai lệch hoặc token đã bị sửa đổi
        }

        // 2. Giải mã Payload
        try {
            $payloadJson = $this->base64UrlDecode($base64Payload);
            $payload = json_decode($payloadJson);
            if (!$payload || !isset($payload->sub) || !isset($payload->exp) || !isset($payload->role)) {
                return null;
            }

            // 3. Kiểm tra hạn dùng
            if ($payload->exp < time()) {
                return null; // Token đã hết hạn
            }

            return $payload;
        } catch (Throwable $e) {
            return null;
        }
    }

    /**
     * Trích xuất người dùng và vai trò từ Request (hỗ trợ Header Bearer Token, X-Auth-Token hoặc Session)
     */
    public function resolveAuthenticatedUser(Request $request): ?object
    {
        // 1. Kiểm tra Bearer Token hoặc X-Auth-Token từ Request Header
        $token = $this->extractTokenFromRequest($request);

        if ($token) {
            $payload = $this->verifyToken($token);
            if ($payload) {
                // Kiểm tra trực tiếp từ Database: User còn tồn tại và role thực tế có khớp không
                $user = User::find($payload->sub);
                if ($user && $user->role === $payload->role) {
                    return (object) [
                        'user' => $user,
                        'id' => $user->id,
                        'role' => $user->role,
                        'token' => $token,
                        'source' => 'token',
                    ];
                }
            }
        }

        // 2. Fallback kiểm tra Session Web (PHP Session của Laravel)
        // Ưu tiên session Admin
        if ($request->session()->has('admin_id')) {
            $adminId = (int) $request->session()->get('admin_id');
            $adminUser = User::where('id', $adminId)->where('role', 'admin')->first();
            if ($adminUser) {
                return (object) [
                    'user' => $adminUser,
                    'id' => $adminUser->id,
                    'role' => 'admin',
                    'token' => $request->session()->get('admin_token'),
                    'source' => 'session_admin',
                ];
            }
        }

        // Kiểm tra session Khách hàng
        if ($request->session()->has('user_id')) {
            $userId = (int) $request->session()->get('user_id');
            $customerUser = User::find($userId);
            if ($customerUser) {
                return (object) [
                    'user' => $customerUser,
                    'id' => $customerUser->id,
                    'role' => $customerUser->role ?? 'customer',
                    'token' => $request->session()->get('auth_token'),
                    'source' => 'session_user',
                ];
            }
        }

        return null;
    }

    /**
     * Kiểm tra xem Request hiện tại có phải là Admin hợp lệ đã được xác thực không
     */
    public function isAdmin(Request $request): bool
    {
        $auth = $this->resolveAuthenticatedUser($request);
        return $auth !== null && $auth->role === 'admin';
    }

    /**
     * Lấy token chuỗi từ Header
     */
    private function extractTokenFromRequest(Request $request): ?string
    {
        $header = $request->header('Authorization', '');
        if (preg_match('/Bearer\s+(\S+)/i', $header, $matches)) {
            return $matches[1];
        }

        if ($request->hasHeader('X-Auth-Token')) {
            return $request->header('X-Auth-Token');
        }

        if ($request->has('auth_token')) {
            return (string) $request->input('auth_token');
        }

        return null;
    }

    /**
     * Ký chữ ký HMAC-SHA256 với Secret Key của ứng dụng Laravel (APP_KEY)
     */
    private function sign(string $data): string
    {
        $key = config('app.key');
        if (str_starts_with($key, 'base64:')) {
            $key = base64_decode(substr($key, 7));
        }

        $rawHmac = hash_hmac('sha256', $data, $key, true);
        return $this->base64UrlEncode($rawHmac);
    }

    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private function base64UrlDecode(string $data): string
    {
        $remainder = strlen($data) % 4;
        if ($remainder) {
            $data .= str_repeat('=', 4 - $remainder);
        }
        return base64_decode(strtr($data, '-_', '+/'));
    }
}
