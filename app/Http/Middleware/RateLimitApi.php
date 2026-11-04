<?php

namespace App\Http\Middleware;

use App\Http\Responses\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class RateLimitApi
{
    // #region Giới hạn Tần suất Gọi API Phân tách theo Action (Chống Brute-Force & DoS - KKM-SEC-02)
    /**
     * Giới hạn tần suất gọi API chống Spam và tấn công vét cạn / treo Database MySQL
     * Phân tách bộ đếm theo từng action cụ thể để thao tác xem sản phẩm không làm khóa nhầm chức năng Đăng nhập
     */
    public function handle(Request $request, Closure $next, int $maxAttempts = 60, int $decaySeconds = 60): Response
    {
        $ip = $request->ip() ?: '127.0.0.1';
        $rawAction = (string) ($request->query('action') ?: $request->input('action') ?: 'default');
        $action = preg_replace('/[^a-z0-9_-]/', '', strtolower(trim($rawAction))) ?: 'default';

        $key = 'api_rate_limit:' . $ip . ':' . ($request->route()?->getName() ?? $request->path()) . ':' . $action;

        // Nếu là action đăng nhập/đăng ký thì siết chặt hơn (10 lần/phút trên riêng bucket xác thực)
        if (in_array($action, ['login', 'register'], true)) {
            $maxAttempts = 10;
        }

        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($key);
            return ApiResponse::error(
                "Bạn đã gửi quá nhiều yêu cầu. Vui lòng thử lại sau {$seconds} giây.",
                429,
                ['retry_after_seconds' => $seconds]
            );
        }

        RateLimiter::hit($key, $decaySeconds);

        return $next($request);
    }
    // #endregion
}
