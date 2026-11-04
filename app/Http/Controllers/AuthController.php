<?php

namespace App\Http\Controllers;

use App\Contracts\CustomerManagementInterface;
use App\Http\Responses\ApiResponse;
use App\Services\Security\TokenSecurityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(
        private CustomerManagementInterface $userService,
        private TokenSecurityService $tokenService,
    ) {}

    // #region Giao diện Xác thực Web & Đăng xuất Thu hồi Token
    public function DangNhap(): View
    {
        return view('shop.login');
    }

    public function DangKy(): View
    {
        return view('shop.register');
    }

    public function DangXuat(Request $request): RedirectResponse
    {
        // Thu hồi ngay lập tức mã JWT đang lưu trong Session trước khi xóa phiên
        $this->tokenService->revokeToken($request->session()->get('auth_token'));
        $this->tokenService->revokeToken($request->session()->get('admin_token'));

        $request->session()->flush();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
    // #endregion

    // #region API Xác thực Khách hàng (Chống Session Fixation & Cấp phát JWT)
    public function ApiDangNhap(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email_or_phone' => 'required',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return ApiResponse::error('Tài khoản hoặc mật khẩu không chính xác');
        }

        $emailOrPhone = trim($request->input('email_or_phone', ''));
        $user = $this->userService->DangNhap($emailOrPhone, $request->input('password', ''));

        if (!$user) {
            return ApiResponse::error('Tài khoản hoặc mật khẩu không chính xác');
        }

        // Tái tạo Session ID mới sau khi xác thực thành công để chống tấn công Session Fixation
        $request->session()->regenerate();

        $token = $this->tokenService->createToken($user, $user->role ?? 'customer');

        session([
            'auth_token' => $token,
            'user_id' => $user->id,
            'user_name' => $user->fullname,
            'user_email' => $user->email,
            'user_phone' => $user->phone,
            'user_address' => $user->address,
            'user_role' => $user->role,
        ]);

        return ApiResponse::success('Đăng nhập thành công!', extra: [
            'token' => $token,
            'role' => $user->role,
            'user' => [
                'id' => $user->id,
                'name' => $user->fullname ?: $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
        ]);
    }

    public function ApiDangKy(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'fullname' => 'required',
            'phone' => 'required',
            'email' => 'required',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return ApiResponse::error('Vui lòng điền đầy đủ thông tin');
        }

        $email = trim($request->input('email', ''));
        $password = (string) $request->input('password', '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
            return ApiResponse::error('Email hoặc mật khẩu không hợp lệ');
        }

        $fullname = trim($request->input('fullname', ''));
        $phone = trim($request->input('phone', ''));
        $address = trim($request->input('address', ''));

        if ($this->userService->DaTonTaiEmailHoacDienThoai($email, $phone)) {
            return ApiResponse::error('Email hoặc số điện thoại đã được đăng ký');
        }

        $user = $this->userService->DangKy(compact('fullname', 'phone', 'email', 'address', 'password'));

        // Tái tạo Session ID mới khi đăng ký thành công
        $request->session()->regenerate();

        $token = $this->tokenService->createToken($user, 'customer');

        session([
            'auth_token' => $token,
            'user_id' => $user->id,
            'user_name' => $fullname,
            'user_email' => $email,
            'user_phone' => $phone,
            'user_address' => $address,
            'user_role' => 'customer',
        ]);

        return ApiResponse::success('Đăng ký tài khoản thành công!', extra: [
            'token' => $token,
            'role' => 'customer',
            'user' => [
                'id' => $user->id,
                'name' => $fullname,
                'email' => $email,
                'role' => 'customer',
            ],
        ]);
    }

    public function ApiDangXuat(): JsonResponse
    {
        $this->tokenService->revokeToken(session('auth_token'));
        $this->tokenService->revokeToken(session('admin_token'));

        session()->flush();
        session()->regenerateToken();

        return ApiResponse::success();
    }
    // #endregion
}
