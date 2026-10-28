<?php

namespace App\Http\Middleware;

use App\Http\Responses\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class RateLimitApi
{
    /**
     * Giới hạn tần suất gọi API chống Spam và tấn công vét cạn / treo Database MySQL
     */
    public function handle(Request $request, Closure $next, int $maxAttempts = 60, int $decaySeconds = 60): Response
    {
        $ip = $request->ip() ?: '127.0.0.1';
        $key = 'api_rate_limit:' . $ip . ':' . ($request->route()?->getName() ?? $request->path());

        // Nếu là action đăng nhập/đăng ký thì siết chặt hơn (10 lần/phút)
        $action = $request->query('action') ?: $request->input('action');
        if (in_array($action, ['login', 'register'])) {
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

        $response = $next($request);

        return $response;
    }
}
