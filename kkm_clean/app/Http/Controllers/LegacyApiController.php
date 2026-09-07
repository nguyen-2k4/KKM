<?php

namespace App\Http\Controllers;

use App\Contracts\CustomerManagementInterface;
use App\Contracts\OrderManagementInterface;
use App\Contracts\ProductManagementInterface;
use App\Http\Responses\ApiResponse;
use App\Models\Order;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpKernel\Exception\HttpException;

class LegacyApiController extends Controller
{
    public function __construct(
        private ProductManagementInterface $productService,
        private CustomerManagementInterface $userService,
        private OrderManagementInterface $orderService,
        private PaymentService $paymentService,
    ) {}

    /*
    |--------------------------------------------------------------------------
    | ĐIỀU HƯỚNG YÊU CẦU API
    |--------------------------------------------------------------------------
    */

    public function XuLyYeuCauApi(Request $request): JsonResponse
    {
        return match ($request->query('action')) {
            'products' => $this->LayDanhSachSanPham(),
            'product' => $this->LayChiTietSanPham($request),
            'login' => $this->DangNhap($request),
            'register' => $this->DangKy($request),
            'logout' => $this->DangXuat(),
            'checkout' => $this->DatHang($request),
            'order_history' => $this->XemLichSuDonHang($request),
            'check_payment' => $this->KiemTraThanhToan($request),
            'sepay_webhook' => $this->TiepNhanWebhookSePay($request),
            default => ApiResponse::error('Action không hợp lệ'),
        };
    }

    /*
    |--------------------------------------------------------------------------
    | SẢN PHẨM
    |--------------------------------------------------------------------------
    */

    public function LayDanhSachSanPham(): JsonResponse
    {
        return ApiResponse::success(data: $this->productService->DanhSachSanPham());
    }

    public function LayChiTietSanPham(Request $request): JsonResponse
    {
        $product = $this->productService->ChiTietSanPham((int) $request->query('id'));
        return $product ? ApiResponse::success(data: $product) : ApiResponse::error('Không tìm thấy sản phẩm', 404);
    }

    /*
    |--------------------------------------------------------------------------
    | TÀI KHOẢN KHÁCH HÀNG
    |--------------------------------------------------------------------------
    */

    public function DangNhap(Request $request): JsonResponse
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

        session([
            'user_id' => $user->id,
            'user_name' => $user->fullname,
            'user_email' => $user->email,
            'user_phone' => $user->phone,
            'user_address' => $user->address,
            'user_role' => $user->role,
        ]);

        return ApiResponse::success('Đăng nhập thành công!', extra: ['role' => $user->role]);
    }

    public function DangKy(Request $request): JsonResponse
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

        session([
            'user_id' => $user->id,
            'user_name' => $fullname,
            'user_email' => $email,
            'user_phone' => $phone,
            'user_address' => $address,
            'user_role' => 'customer',
        ]);

        return ApiResponse::success('Đăng ký tài khoản thành công!', extra: ['role' => 'customer']);
    }

    public function DangXuat(): JsonResponse
    {
        session()->flush();
        return ApiResponse::success();
    }

    /*
    |--------------------------------------------------------------------------
    | ĐƠN HÀNG & MUA HÀNG
    |--------------------------------------------------------------------------
    */

    public function DatHang(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'phone' => 'required',
            'address' => 'required',
            'cart' => 'required|array|min:1',
        ]);

        if ($validator->fails()) {
            return ApiResponse::error('Vui lòng cung cấp đủ thông tin');
        }

        try {
            $orderData = $this->orderService->DatHang($request->all(), session('user_id'));
        } catch (HttpException $e) {
            return ApiResponse::error($e->getMessage(), $e->getStatusCode());
        }

        return ApiResponse::success('Đặt hàng thành công!', extra: $orderData);
    }

    public function XemLichSuDonHang(Request $request): JsonResponse
    {
        $userId = session('user_id');
        $q = trim((string) $request->query('q'));

        if (!$userId && empty($q)) {
            return ApiResponse::error('Vui lòng đăng nhập để xem lịch sử mua hàng', 401, []);
        }

        $orders = $this->orderService->XemLichSuDonHang($userId ? (int) $userId : null, $q);

        return ApiResponse::success(data: $orders);
    }

    /*
    |--------------------------------------------------------------------------
    | THANH TOÁN & WEBHOOK SEPAY
    |--------------------------------------------------------------------------
    */

    public function KiemTraThanhToan(Request $request): JsonResponse
    {
        try {
            $result = $this->paymentService->KiemTraThanhToan((int) $request->query('order_id'));
            return ApiResponse::success(extra: $result);
        } catch (\Exception $e) {
            $status = $e instanceof HttpException ? $e->getStatusCode() : 500;
            return ApiResponse::error($e->getMessage(), $status);
        }
    }

    public function TiepNhanWebhookSePay(Request $request): JsonResponse
    {
        $transactionContent = $request->input('transactionContent');
        if (!$transactionContent) {
            $transactionContent = $request->input('transaction_content', '');
        }
        $amountIn = (float) ($request->input('amountIn') ?? $request->input('amount_in') ?? 0);
        try {
            $result = $this->paymentService->XuLyWebhookSePay($request->header('Authorization'), env('SEPAY_API_TOKEN'), $transactionContent, $amountIn);
            return ApiResponse::success($result['message']);
        } catch (HttpException $e) {
            return ApiResponse::error($e->getMessage(), $e->getStatusCode());
        }
    }
}