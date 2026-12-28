<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hóa đơn đơn hàng #{{ $order->id }} — The Zad</title>
    <style>
        body { font-family: "DejaVu Sans", sans-serif; color: #0f172a; font-size: 13px; line-height: 1.5; margin: 24px; }
        .header { border-bottom: 2px solid #0d9488; padding-bottom: 12px; margin-bottom: 20px; }
        .brand { font-size: 20px; font-weight: bold; color: #0f766e; }
        .meta { color: #64748b; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #e2e8f0; padding: 10px; text-align: left; }
        th { background-color: #f6f8fa; font-weight: bold; }
        .total { text-align: right; font-size: 15px; font-weight: bold; color: #0f766e; margin-top: 16px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">{{ config('brand.wordmark') }} — Hóa đơn bán hàng</div>
        <div class="meta">Mã đơn hàng: #{{ $order->id }} · Ngày tạo: {{ optional($order->created_at)->format('d/m/Y H:i') }}</div>
    </div>

    <p><strong>Khách hàng:</strong> {{ $order->name }}</p>
    <p><strong>Email:</strong> {{ $order->email }} · <strong>Điện thoại:</strong> {{ $order->phone }}</p>
    <p><strong>Địa chỉ giao hàng:</strong> {{ $order->address }}</p>

    <table>
        <thead>
            <tr>
                <th>Sản phẩm</th>
                <th>Số lượng</th>
                <th>Thanh toán</th>
                <th>Trạng thái</th>
                <th>Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $order->product_title }}</td>
                <td>{{ $order->quantity }}</td>
                <td>{{ $order->payment_status }}</td>
                <td>{{ $order->delivery_status }}</td>
                <td>@vnd($order->price)</td>
            </tr>
        </tbody>
    </table>

    <div class="total">Tổng thanh toán: @vnd($order->price)</div>
</body>
</html>
