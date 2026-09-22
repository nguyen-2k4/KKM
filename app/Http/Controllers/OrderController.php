<?php

namespace App\Http\Controllers;

use App\Contracts\OrderManagementInterface;
use App\Http\Responses\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\HttpException;

class OrderController extends Controller
{
    public function __construct(
        private OrderManagementInterface $orderService,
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
        if (!$request->session()->has('user_id')) {
            return view('shop.orders', [
                'authenticated' => false,
                'orders' => collect(),
                'items' => collect(),
            ]);
        }

        $orders = $this->orderService->XemLichSuDonHang((int) $request->session()->get('user_id'));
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
    // #endregion
}
