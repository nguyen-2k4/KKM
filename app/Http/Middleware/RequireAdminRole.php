<?php

namespace App\Http\Middleware;

use App\Http\Responses\ApiResponse;
use App\Services\Security\TokenSecurityService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireAdminRole
{
    public function __construct(
        private TokenSecurityService $tokenService
    ) {}

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!$this->tokenService->isAdmin($request)) {
            if ($request->expectsJson() || $request->is('api*')) {
                return ApiResponse::error('Từ chối truy cập: Thao tác này yêu cầu quyền quản trị viên (Admin Token / Session Required)', 403);
            }

            return redirect()->route('admin')->with('error', 'Vui lòng đăng nhập với tài khoản Admin để tiếp tục.');
        }

        return $next($request);
    }
}
