<?php

namespace App\Services;

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Collection;

class AdminService
{
    // #region Thống kê & Tổng quan Quản trị
    /**
     * Tổng quan báo cáo & danh sách quản trị
     *
     * @param string $customerSearch
     * @param string $orderSearch
     * @param string $orderStatus
     * @return array
     */
    public function TongQuan(string $customerSearch = '', string $orderSearch = '', string $orderStatus = ''): array
    {
        $usersQuery = User::where('role', '!=', 'admin')
            ->when($customerSearch, function ($query) use ($customerSearch) {
                $term = '%' . $customerSearch . '%';
                $query->where(function ($builder) use ($term) {
                    $builder->where('fullname', 'like', $term)
                        ->orWhere('name', 'like', $term)
                        ->orWhere('email', 'like', $term)
                        ->orWhere('phone', 'like', $term);
                });
            });

        $users = $usersQuery->orderByDesc('id')->paginate(10, ['*'], 'customers_page');

        $ordersQuery = Order::query()->with(['user', 'items.product'])
            ->when($orderStatus, function ($query) use ($orderStatus) {
                $query->where('status', $orderStatus);
            })
            ->when($orderSearch, function ($query) use ($orderSearch) {
                $term = '%' . $orderSearch . '%';
                $query->where(function ($builder) use ($term, $orderSearch) {
                    $builder->where('id', (int) ltrim($orderSearch, '#'))
                        ->orWhere('customer_name', 'like', $term)
                        ->orWhere('customer_phone', 'like', $term)
                        ->orWhere('customer_email', 'like', $term)
                        ->orWhere('shipping_code', 'like', $term);
                });
            });

        $orders = $ordersQuery->orderByDesc('id')->paginate(10, ['*'], 'orders_page');

        $orders->each(function ($order) {
            $order->account_name = $order->user?->fullname;
        });

        $items = $orders->mapWithKeys(function ($order) {
            return [
                $order->id => $order->items->map(function ($item) {
                    $item->product_name = $item->product?->name;
                    return $item;
                })
            ];
        });

        return [
            'users' => $users,
            'orders' => $orders,
            'items' => $items,
            'stats' => [
                'users' => User::where('role', '!=', 'admin')->count(),
                'orders' => Order::count(),
                'revenue' => Order::where('status', '!=', 'Cancelled')->sum('total_amount'),
            ],
        ];
    }
    // #endregion
}
