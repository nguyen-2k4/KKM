<?php

namespace App\Http\Controllers;

use App\Contracts\OrderManagementInterface;
use App\Http\Responses\ApiResponse;
use App\Services\Security\TokenSecurityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\HttpException;

class OrderController extends Controller
{
    public function __construct(
        private OrderManagementInterface $orderService,
        private TokenSecurityService $tokenService,
    ) {}

    // #region Giao diện Đơn hàng & Thanh toán Web
    public function ThanhToan(): View
    {
        return view('shop.checkout');
    }

    /**
     * LichSuDonHang
     *
     * @param Request $request
     * @return View
     */
    public function LichSuDonHang(Request $request): View
    {
        $auth = $this->tokenService->resolveAuthenticatedUser($request);
        if (!$auth) {
            return view('shop.orders', [
                'authenticated' => false,
                'orders' => collect(),
                'items' => collect(),
            ]);
        }

        $orders = $this->orderService->XemLichSuDonHang((int) $auth->id);
        $items = $orders->mapWithKeys(fn ($order) => [$order->id => $order->items]);

        return view('shop.orders', [
            'authenticated' => true,
            'orders' => $orders,
            'items' => $items,
        ]);
    }
    // #endregion

    // #region API Đơn hàng & Mua hàng
    /**
     * DatHang
     *
     * @param Request $request
     * @return JsonResponse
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

        $auth = $this->tokenService->resolveAuthenticatedUser($request);
        $userId = $auth ? (int) $auth->id : ($request->session()->has('user_id') ? (int) $request->session()->get('user_id') : null);

        try {
            $orderData = $this->orderService->DatHang($request->all(), $userId);
        } catch (HttpException $e) {
            return ApiResponse::error($e->getMessage(), $e->getStatusCode());
        }

        return ApiResponse::success('Đặt hàng thành công!', extra: $orderData);
    }

    /**
     * XemLichSuDonHang (API bảo mật: Chặn đứng rò rỉ đơn hàng & IDOR)
     */
    public function XemLichSuDonHang(Request $request): JsonResponse
    {
        $auth = $this->tokenService->resolveAuthenticatedUser($request);
        $q = trim((string) $request->query('q', $request->input('q', '')));

        // 1. Trường hợp Khách hàng đã đăng nhập (Có Token hoặc Session): Chỉ xem đơn của chính mình
        if ($auth) {
            $orders = $this->orderService->XemLichSuDonHang((int) $auth->id, $q);
            return ApiResponse::success(data: $orders);
        }

        // 2. Trường hợp Khách vãng lai: Bắt buộc phải có cả Mã đơn VÀ Số điện thoại đặt hàng
        $phone = trim((string) $request->query('phone', $request->input('phone', '')));
        if (!empty($q) && !empty($phone)) {
            $orders = $this->orderService->TraCuuDonHangKhachHang($q, $phone);
            return ApiResponse::success(data: $orders);
        }

        return ApiResponse::error('Vui lòng đăng nhập hoặc cung cấp cả Mã đơn hàng và Số điện thoại đặt hàng để tra cứu', 401, []);
    }
    // #endregion
}
