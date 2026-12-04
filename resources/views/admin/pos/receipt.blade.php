<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt {{ $order->order_number }} | AURA Restaurant</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            background: #f3f4f6;
            color: #111827;
            margin: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .receipt {
            width: 300px;
            background: #ffffff;
            padding: 18px;
            border: 1px dashed #9ca3af;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        .divider { border-top: 1px dashed #9ca3af; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        th, td { padding: 4px 0; text-align: left; }
        .right { text-align: right; }
        .actions { margin-top: 16px; display: flex; gap: 10px; }
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            font-family: sans-serif;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-print { background: #07241e; color: #d4af37; }
        .btn-back { background: #e5e7eb; color: #111827; }
        @media print {
            body { background: #fff; padding: 0; }
            .receipt { border: none; box-shadow: none; width: 100%; max-width: 80mm; }
            .actions { display: none; }
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="center">
            <div class="bold" style="font-size: 18px;">AURA RESTAURANT</div>
            <div style="font-size: 11px;">Fine Dining &amp; Royal Lounge</div>
            <div style="font-size: 11px;">POS Tax Invoice</div>
        </div>

        <div class="divider"></div>

        <div style="font-size: 12px; line-height: 1.5;">
            <div><span class="bold">Order:</span> {{ $order->order_number }}</div>
            <div><span class="bold">Date:</span> {{ $order->created_at->format('d M Y, h:i A') }}</div>
            <div><span class="bold">Type:</span> {{ ucfirst(str_replace('_', ' ', $order->order_type)) }}
                @if($order->table_number) (Table {{ $order->table_number }}) @endif
            </div>
            <div><span class="bold">Guest:</span> {{ $order->customer_name }}</div>
        </div>

        <div class="divider"></div>

        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th class="right">Qty</th>
                    <th class="right">Amt</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->item_name }}</td>
                    <td class="right">{{ $item->quantity }}</td>
                    <td class="right">₹{{ number_format((float) $item->subtotal, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="divider"></div>

        <table>
            <tr>
                <td>Subtotal</td>
                <td class="right">₹{{ number_format((float) $order->subtotal, 2) }}</td>
            </tr>
            @if((float) $order->discount_amount > 0)
            <tr>
                <td>Discount</td>
                <td class="right">-₹{{ number_format((float) $order->discount_amount, 2) }}</td>
            </tr>
            @endif
            <tr>
                <td>GST (5%)</td>
                <td class="right">₹{{ number_format((float) $order->tax_amount, 2) }}</td>
            </tr>
            <tr class="bold" style="font-size: 14px;">
                <td>GRAND TOTAL</td>
                <td class="right">₹{{ number_format((float) $order->total_amount, 2) }}</td>
            </tr>
        </table>

        <div class="divider"></div>

        <div class="center" style="font-size: 11px;">
            <div>Payment: <span class="bold">{{ strtoupper($order->payment_method) }} ({{ strtoupper($order->payment_status) }})</span></div>
            <div style="margin-top: 6px;">Thank you for dining with AURA!</div>
        </div>
    </div>

    <div class="actions">
        <button onclick="window.print()" class="btn btn-print">Print Receipt</button>
        <a href="{{ route('admin.pos.index') }}" class="btn btn-back">Back to POS</a>
    </div>
</body>
</html>
