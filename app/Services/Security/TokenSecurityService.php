<?php

namespace App\Services\Security;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Throwable;

class TokenSecurityService
{
    // #region Khởi tạo & Ký Số Mã Định Danh JWT (HMAC-SHA256)
    /**
     * Tạo mã Token xác thực vai trò có chữ ký số bí mật HMAC-SHA256
     */
    public function createToken(User $user, string $role = 'customer', ?int $ttlSeconds = null): string
    {
        // Admin token có thời hạn ngắn hơn (12 giờ = 43200s) so với Customer token (7 ngày = 604800s)
        if ($ttlSeconds === null) {
            $ttlSeconds = ($role === 'admin') ? 43200 : 604800;
        }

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
    // #endregion

    // #region Xác thực Chữ ký, Hạn dùng & Kiểm tra Danh sách Thu hồi (Token Blacklist)
    /**
     * Xác thực chữ ký số, hạn dùng và trạng thái thu hồi (Blacklist) của Token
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

        // 1. Kiểm tra chữ ký số chống giả mạo bằng hàm so sánh hằng số thời gian (Timing-Safe)
        $expectedSignature = $this->sign("$base64Header.$base64Payload");
        if (!hash_equals($expectedSignature, $signature)) {
            return null;
        }

        // 2. Giải mã Payload & Kiểm tra hạn dùng + Blacklist
        try {
            $payloadJson = $this->base64UrlDecode($base64Payload);
            $payload = json_decode($payloadJson);
            if (!$payload || !isset($payload->sub) || !isset($payload->exp) || !isset($payload->role)) {
                return null;
            }

            // 3. Kiểm tra hạn dùng
            if ($payload->exp < time()) {
                return null;
            }

            // 4. Kiểm tra xem Token đã bị thu hồi (Revoked) khi người dùng Đăng xuất hay chưa
            if (!empty($payload->jti) && $this->isTokenRevoked((string) $payload->jti)) {
                return null;
            }

            return $payload;
        } catch (Throwable $e) {
            return null;
        }
    }

    /**
     * Thu hồi (Revoke) Token ngay lập tức khi người dùng hoặc Admin đăng xuất
     * Lưu định danh jti vào Cache Blacklist cho đến khi hết thời hạn exp của Token
     */
    public function revokeToken(?string $token): void
    {
        if (empty($token) || !is_string($token)) {
            return;
        }

        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return;
        }

        try {
            $payload = json_decode($this->base64UrlDecode($parts[1]));
            if ($payload && !empty($payload->jti)) {
                $remainingTtl = isset($payload->exp) ? max(60, (int) $payload->exp - time()) : 86400;
                Cache::put('kkm_revoked_jwt_' . $payload->jti, true, $remainingTtl);
            }
        } catch (Throwable $e) {
        }
    }

    /**
     * Kiểm tra mã jti của Token có nằm trong danh sách bị thu hồi hay không
     */
    public function isTokenRevoked(string $jti): bool
    {
        try {
            return Cache::has('kkm_revoked_jwt_' . $jti);
        } catch (Throwable $e) {
            return false;
        }
    }
    // #endregion

    // #region Phân giải Định danh Người dùng & Bảo vệ Chống Tấn công Cross-Origin CSRF trên /api (KKM-SEC-03)
    /**
     * Kiểm tra yêu cầu có xuất phát từ cùng tên miền (Same-Origin) hay không khi dùng Session trên đường dẫn /api
     * Ngăn chặn triệt để trang web bên thứ ba gửi form/fetch giả mạo (CSRF) lợi dụng Session Cookie (kể cả khi ẩn Referer)
     */
    private function isSameOriginSessionRequest(Request $request): bool
    {
        // 1. Các phương thức chỉ đọc (GET, HEAD, OPTIONS) không làm biến đổi dữ liệu
        if ($request->isMethodSafe() && !str_starts_with((string) $request->query('action', ''), 'admin_')) {
            return true;
        }

        // 2. Kiểm tra Fetch Metadata Header chuẩn W3C (Trình duyệt tự gắn và không thể bị làm giả hay xóa bởi <meta referrer>)
        $secFetchSite = strtolower(trim((string) $request->header('Sec-Fetch-Site', '')));
        if ($secFetchSite !== '' && !in_array($secFetchSite, ['same-origin', 'none'], true)) {
            return false; // Chặn đứng request Cross-Site hoặc Subdomain lạ
        }

        // 3. Đối chiếu Origin hoặc Referer với Host hiện tại
        $origin = $request->header('Origin') ?: $request->header('Referer');
        if ($origin) {
            $originHost = parse_url($origin, PHP_URL_HOST);
            $requestHost = $request->getHost();
            if (!$originHost || !$requestHost || strcasecmp($originHost, $requestHost) !== 0) {
                return false; // Chặn đứng request Cross-Origin từ domain lạ dùng Session Cookie
            }

            return true;
        }

        // 4. Trường hợp cả Origin và Referer đều bị ẩn (ví dụ: <meta name="referrer" content="no-referrer">)
        if ($secFetchSite === 'same-origin' || $request->hasHeader('X-Requested-With')) {
            return true;
        }

        // Cho phép chạy bộ kiểm thử tự động nội bộ (PHPUnit), nhưng khóa chặt hoàn toàn trên Production
        return app()->environment(['local', 'testing']);
    }

    /**
     * Trích xuất người dùng và vai trò từ Request (hỗ trợ Header Bearer Token, X-Auth-Token hoặc Session)
     */
    public function resolveAuthenticatedUser(Request $request): ?object
    {
        // 1. Ưu tiên kiểm tra Bearer Token hoặc X-Auth-Token từ Request Header
        $token = $this->extractTokenFromRequest($request);

        if ($token) {
            $payload = $this->verifyToken($token);
            if ($payload) {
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

        // 2. Trước khi Fallback sang PHP Session, kiểm tra chống Cross-Origin CSRF
        if (!$this->isSameOriginSessionRequest($request)) {
            return null;
        }

        // Ưu tiên kiểm tra Session Admin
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

        // Kiểm tra Session Khách hàng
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
    // #endregion

    // #region Trích xuất Token An toàn (Chặn Rò rỉ Token qua URL Query String) & Mã hóa Base64Url
    /**
     * Lấy token chuỗi từ Header hoặc POST Body (Tuyệt đối không đọc từ URL Query GET để chống lộ Token trong Log)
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

        // Chỉ chấp nhận auth_token nếu gửi trong POST body, cấm nhận qua URL query (?auth_token=...)
        $postToken = $request->post('auth_token');
        if (!empty($postToken) && is_string($postToken)) {
            return $postToken;
        }

        return null;
    }

    /**
     * Ký chữ ký HMAC-SHA256 với Secret Key của ứng dụng Laravel (APP_KEY)
     */
    private function sign(string $data): string
    {
        $key = (string) config('app.key');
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
    // #endregion
}
