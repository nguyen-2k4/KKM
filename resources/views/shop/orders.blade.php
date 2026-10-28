@extends('layouts.app')

@section('content')
<style>
    .order-history-wrap { max-width: 1000px; margin: 0 auto; padding: 40px 24px 80px; }
    .order-history-header { text-align: center; margin-bottom: 35px; }
    .order-history-header h1 { font-size: 30px; font-weight:700; color: var(--ink); margin-bottom: 8px; }
    .order-history-header p { color: var(--muted); font-size: 15px; }

    .auth-alert-card {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: 24px;
        padding: 56px 32px;
        text-align: center;
        box-shadow: 0 12px 35px rgba(37, 75, 56, 0.06);
        max-width: 550px;
        margin: 40px auto;
    }
    .auth-alert-card i { font-size: 52px; color: var(--forest); margin-bottom: 20px; }
    .auth-alert-card h2 { font-size: 22px; font-weight:700; margin-bottom: 12px; color: var(--ink); }
    .auth-alert-card p { color: var(--muted); margin-bottom: 25px; line-height: 1.6; }
    .auth-alert-buttons { display: flex; gap: 15px; justify-content: center; flex-wrap: wrap; }

    .order-card {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: 20px;
        margin-bottom: 24px;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(37, 75, 56, 0.04);
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .order-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 35px rgba(37, 75, 56, 0.1);
    }
    .order-card-head {
        background: var(--sage);
        padding: 16px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid var(--border);
        flex-wrap: wrap;
        gap: 12px;
    }
    .order-card-meta { display: flex; align-items: center; gap: 16px; flex-wrap: wrap; }
    .order-id-badge { font-weight: 700; color: var(--forest); font-size: 16px; }
    .order-date { color: var(--muted); font-size: 13.5px; }

    .badge-status {
        display: inline-block;
        padding: 5px 14px;
        border-radius: 9999px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    .badge-pending { background: #fef3c7; color: #92400e; }
    .badge-delivering { background: #e0f2fe; color: #0369a1; }
    .badge-completed { background: #dcfce7; color: #15803d; }
    .badge-cancelled { background: #fee2e2; color: #b91c1c; }

    .order-card-body { padding: 24px; }
    .order-items-list { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
    .order-items-list td { padding: 14px 0; border-bottom: 1px solid var(--border); vertical-align: middle; }
    .order-items-list tr:last-child td { border-bottom: none; }
    .order-item-img {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        overflow: hidden;
        background: var(--sage);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 16px;
    }
    .order-item-img img { width: 100%; height: 100%; object-fit: cover; }
    .order-item-title { font-weight: 600; color: var(--ink); font-size: 14.5px; margin-bottom: 4px; }
    .order-item-brand { font-size: 12px; color: var(--muted); font-weight: 600; }
    .order-item-calc { text-align: right; font-size: 14px; color: var(--muted); }
    .order-item-price { font-weight: 700; color: var(--forest); }

    .order-card-footer {
        background: #fafbf8;
        padding: 18px 24px;
        border-top: 1px solid var(--border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }
    .order-info-details { font-size: 13.5px; color: var(--muted); line-height: 1.6; max-width: 580px; }
    .order-total-block { text-align: right; }
    .order-total-block span { font-size: 13px; color: var(--muted); display: block; margin-bottom: 2px; }
    .order-total-block strong { font-size: 22px; color: var(--forest); font-weight: 800; }

    .empty-history-box {
        text-align: center;
        padding: 64px 24px;
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: 24px;
        box-shadow: 0 10px 30px rgba(37, 75, 56, 0.05);
    }
    .empty-history-box i { font-size: 48px; color: var(--olive); margin-bottom: 16px; display:block; }
</style>

<div class="order-history-wrap">
    <div class="order-history-header">
        <h1>Lịch Sử Mua Hàng</h1>
        <p>Theo dõi tiến trình và quản lý toàn bộ các đơn hàng của bạn</p>
    </div>

    @if (!$authenticated)
        <div class="auth-alert-card">
            <i class="fa-solid fa-lock"></i>
            <h2>Yêu cầu đăng nhập</h2>
            <p>Bạn cần đăng nhập vào tài khoản KKM để xem thông tin chi tiết các đơn hàng đã đặt và cập nhật trạng thái giao hàng.</p>
            <div class="auth-alert-buttons">
                <a href="{{ route('login') }}" class="btn-primary"><i class="fa-solid fa-right-to-bracket" style="margin-right:8px;"></i>Đăng nhập ngay</a>
                <a href="{{ route('register') }}" class="btn-secondary">Đăng ký tài khoản</a>
            </div>
        </div>
    @else
        @if ($orders->isEmpty())
            <div class="empty-history-box">
                <i class="fa-solid fa-receipt"></i>
                <h3>Bạn chưa có đơn hàng nào</h3>
                <p style="color: var(--text-muted); margin: 10px 0 25px;">Hãy khám phá các sản phẩm chăm sóc da và làm đẹp chính hãng tại KKM ngay hôm nay!</p>
                <a href="{{ route('products') }}" class="btn-primary">Khám phá sản phẩm ngay</a>
            </div>
        @else
            @foreach ($orders as $order)
                <article class="order-card">
                    <div class="order-card-head">
                        <div class="order-card-meta">
                            <span class="order-id-badge"><i class="fa-solid fa-box-archive" style="margin-right:6px;"></i>Đơn hàng #{{ $order->id }}</span>
                            <span class="order-date"><i class="fa-regular fa-calendar" style="margin-right:4px;"></i>{{ date('d/m/Y H:i', strtotime($order->created_at)) }}</span>
                            @if ($order->shipping_code)
                                <span style="font-size: 13px; color: var(--text-muted); background: #eee5e7; padding: 2px 8px; border-radius: 4px;">
                                    Mã vận đơn: <strong>{{ $order->shipping_code }}</strong>
                                </span>
                            @endif
                        </div>
                        <div>
                            @php
                                $statusClass = match($order->status) {
                                    'Delivering' => 'badge-delivering',
                                    'Completed' => 'badge-completed',
                                    'Cancelled' => 'badge-cancelled',
                                    default => 'badge-pending',
                                };
                                $statusName = match($order->status) {
                                    'Delivering' => 'Đang giao hàng',
                                    'Completed' => 'Hoàn thành',
                                    'Cancelled' => 'Đã hủy',
                                    default => 'Chờ xử lý',
                                };
                            @endphp
                            <span class="badge-status {{ $statusClass }}">{{ $statusName }}</span>
                        </div>
                    </div>

                    <div class="order-card-body">
                        <table class="order-items-list">
                            @foreach ($items->get($order->id, []) as $item)
                                <tr>
                                    <td style="width: 70px;">
                                        <div class="order-item-img">
                                            @if ($item->product_image)
                                                <img src="{{ asset('images/' . $item->product_image) }}" alt="{{ $item->product_name }}">
                                            @else
                                                <i class="fa-solid fa-bottle-droplet" style="color: var(--primary-color);"></i>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="order-item-title">{{ $item->product_name }}</div>
                                        <div class="order-item-brand">{{ $item->product_brand ?? 'KKM Cosmetics' }}</div>
                                    </td>
                                    <td class="order-item-calc">
                                        {{ number_format($item->price, 0, ',', '.') }}đ x {{ $item->quantity }}
                                        <div class="order-item-price">{{ number_format($item->price * $item->quantity, 0, ',', '.') }}đ</div>
                                    </td>
                                </tr>
                            @endforeach
                        </table>
                    </div>

                    <div class="order-card-footer">
                        <div class="order-info-details">
                            <div><strong>Người nhận:</strong> {{ $order->customer_name }} ({{ $order->customer_phone }})</div>
                            <div><strong>Địa chỉ:</strong> {{ $order->customer_address }}</div>
                            <div><strong>Phương thức:</strong> {{ $order->payment_method === 'COD' ? 'Thanh toán khi nhận hàng (COD)' : 'Chuyển khoản QR ngân hàng (MB Bank)' }}</div>
                            @if ($order->customer_note)
                                <div><strong>Ghi chú:</strong> <em>{{ $order->customer_note }}</em></div>
                            @endif
                            @if ($order->estimated_delivery_date)
                                <div><strong>Dự kiến giao hàng:</strong> {{ date('d/m/Y', strtotime($order->estimated_delivery_date)) }}</div>
                            @endif
                        </div>
                        <div class="order-total-block">
                            <span>Tổng tiền thanh toán</span>
                            <strong>{{ number_format($order->total_amount, 0, ',', '.') }}đ</strong>
                        </div>
                    </div>
                </article>
            @endforeach
        @endif
    @endif
</div>
@endsection
