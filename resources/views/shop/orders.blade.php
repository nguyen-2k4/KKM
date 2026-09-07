@extends('layouts.app')

@section('content')
<style>
    .order-history-wrap { max-width: 960px; margin: 0 auto; padding: 40px 20px 80px; }
    .order-history-header { text-align: center; margin-bottom: 35px; }
    .order-history-header h1 { font-size: 28px; color: var(--primary-dark); margin-bottom: 8px; }
    .order-history-header p { color: var(--text-muted); font-size: 15px; }

    .auth-alert-card {
        background: #fff;
        border: 1px solid #eadfe0;
        border-radius: 12px;
        padding: 50px 30px;
        text-align: center;
        box-shadow: 0 4px 20px rgba(0,0,0,0.04);
        max-width: 550px;
        margin: 40px auto;
    }
    .auth-alert-card i { font-size: 56px; color: var(--primary-color); margin-bottom: 20px; }
    .auth-alert-card h2 { font-size: 22px; margin-bottom: 12px; color: var(--text-color); }
    .auth-alert-card p { color: var(--text-muted); margin-bottom: 25px; line-height: 1.6; }
    .auth-alert-buttons { display: flex; gap: 15px; justify-content: center; flex-wrap: wrap; }

    .order-card {
        background: #fff;
        border: 1px solid #e8dcde;
        border-radius: 12px;
        margin-bottom: 24px;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(0,0,0,0.03);
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .order-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(125, 48, 72, 0.08);
    }
    .order-card-head {
        background: #faf6f7;
        padding: 16px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #f0e6e7;
        flex-wrap: wrap;
        gap: 10px;
    }
    .order-card-meta { display: flex; align-items: center; gap: 15px; flex-wrap: wrap; }
    .order-id-badge { font-weight: 700; color: var(--primary-dark); font-size: 16px; }
    .order-date { color: var(--text-muted); font-size: 13px; }

    .badge-status {
        display: inline-block;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .badge-pending { background: #fff4e5; color: #b76e00; }
    .badge-delivering { background: #e8f4fd; color: #1971c2; }
    .badge-completed { background: #ebfbee; color: #2b8a3e; }
    .badge-cancelled { background: #fbe4e6; color: #c92a2a; }

    .order-card-body { padding: 20px; }
    .order-items-list { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
    .order-items-list td { padding: 12px 0; border-bottom: 1px solid #f5eff0; vertical-align: middle; }
    .order-items-list tr:last-child td { border-bottom: none; }
    .order-item-img {
        width: 55px;
        height: 55px;
        border-radius: 6px;
        overflow: hidden;
        background: #fdfafb;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
    }
    .order-item-img img { width: 100%; height: 100%; object-fit: cover; }
    .order-item-title { font-weight: 600; color: var(--text-color); font-size: 14px; margin-bottom: 4px; }
    .order-item-brand { font-size: 12px; color: var(--text-muted); }
    .order-item-calc { text-align: right; font-size: 14px; color: var(--text-muted); }
    .order-item-price { font-weight: 700; color: var(--primary-dark); }

    .order-card-footer {
        background: #fdfbfb;
        padding: 16px 20px;
        border-top: 1px solid #f0e6e7;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }
    .order-info-details { font-size: 13px; color: var(--text-color); line-height: 1.6; max-width: 580px; }
    .order-total-block { text-align: right; }
    .order-total-block span { font-size: 13px; color: var(--text-muted); display: block; }
    .order-total-block strong { font-size: 20px; color: var(--primary-color); }

    .empty-history-box {
        text-align: center;
        padding: 60px 20px;
        background: #fff;
        border: 1px solid #eadfe0;
        border-radius: 12px;
    }
    .empty-history-box i { font-size: 48px; color: #d7cacc; margin-bottom: 15px; }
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
