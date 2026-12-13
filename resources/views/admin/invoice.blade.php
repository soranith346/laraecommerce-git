
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="{{ public_path('front-end/admin/invoice.css') }}">
</head>

<body>

    <table class="header-table">
        <tr>
            <td>
                <h1 class="invoice-title">INVOICE</h1>
                <p class="order-id">Order ID: <strong>#{{ $data->id }}</strong></p>
            </td>
            <td class="status-cell">
                <span class="badge">{{ strtoupper($data->status) }}</span>
            </td>
        </tr>
    </table>

    <table class="info-table">
        <tr>
            <td width="50%">
                <strong class="info-label">Billed To:</strong><br>
                <strong>{{ $data->customer_name }}</strong><br>
                Email: {{ $data->user->email ?? 'Admin Order' }}<br>
                User ID: {{ $data->user_id }}
            </td>
            <td width="50%" class="shipping-info">
                <strong class="info-label">Ship To:</strong><br>
                Address: {{ $data->receiver_address }}<br>
                Phone: {{ $data->receiver_phone }}<br>
                Date: {{ \Carbon\Carbon::parse($data->created_at)->format('d F Y') }}
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th>Product Image</th>
                <th>Product Detail</th>
                <th class="text-center">Quantity</th>
                <th class="text-right">Price</th>
                <th class="text-right">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data->items as $item)
                <tr>
                    <td class="product-image-cell">
                        <img src="{{ public_path('uploads/' . $item->product->image) }}"
                            class="product-image">
                    </td>
                    <td>
                        <strong>{{ $item->product->product_name }}</strong><br>
                        <small>Category: {{ $item->product->category }}</small>
                    </td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-right">${{ number_format($item->price, 2) }}</td>
                    <td class="text-right">${{ number_format($item->price * $item->quantity, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total-box">
        <table class="total-table">
            <tr>
                <td class="subtotal-label">Subtotal:</td>
                <td class="text-right">${{ number_format($data->total_amount, 2) }}</td>
            </tr>
            <tr class="grand-total">
                <td>TOTAL:</td>
                <td class="text-right">${{ number_format($data->total_amount, 2) }}</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        Generated on {{ date('Y-m-d H:i:s') }} | Thank you for your purchase!
    </div>

</body>

</html>
