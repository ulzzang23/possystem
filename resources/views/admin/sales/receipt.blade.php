<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt #{{ $sale->order_number }}</title>
    <script>
        function autoPrint(){
            setTimeout(()=>{ window.print(); }, 300);
        }
    </script>
    <style>
        :root{ color-scheme: light dark; }
        body{ font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, 'Apple Color Emoji','Segoe UI Emoji'; }
        .container{ max-width: 380px; margin: 0 auto; padding: 12px; }
        .card{ border: 1px solid #e5e7eb; background: #fff; border-radius: 8px; padding: 12px; }
        .muted{ color:#6b7280; font-size: 12px; }
        .row{ display:flex; justify-content:space-between; align-items:center; margin: 4px 0; }
        .title{ font-weight:600; font-size: 14px; }
        .tot{ font-weight:700; }
        table{ width:100%; border-collapse: collapse; }
        th,td{ padding:6px 4px; font-size: 12px; }
        th{ text-align:left; color:#6b7280; border-bottom:1px solid #e5e7eb; }
        tbody td{ border-bottom:1px dashed #e5e7eb; }
        .right{ text-align:right; }
        .center{ text-align:center; }
        .actions{ margin-top: 10px; display:flex; gap:8px; }
        .btn{ display:inline-block; padding:8px 10px; border-radius:6px; border:1px solid #e5e7eb; background:#fff; color:#111827; font-size: 12px; text-decoration:none; }
        @media print{
            .no-print{ display:none !important; }
            body{ background: #fff; }
            .card{ border:0; padding:0; }
        }
    </style>
</head>
<body onload="autoPrint()">
    <div class="container">
        <div class="card">
            <div class="center" style="margin-bottom:8px;">
                <div class="title">Sales Receipt</div>
                <div class="muted">Order #{{ $sale->order_number }}</div>
                <div class="muted">{{ $sale->order_date?->format('Y-m-d H:i') }}</div>
            </div>

            <div style="margin-bottom:8px;">
                <div class="row"><div class="muted">Customer</div><div>{{ $sale->customer?->name ?? 'Walk-in' }}</div></div>
                <div class="row"><div class="muted">Payment</div><div>{{ $sale->type_payment ?? '-' }}</div></div>
                <div class="row"><div class="muted">Status</div><div>{{ ucfirst($sale->status ?? 'unpaid') }}</div></div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Item</th>
                        <th class="right">Price</th>
                        <th class="right">Qty</th>
                        <th class="right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sale->items as $it)
                        <tr>
                            <td>{{ $it->product?->name ?? ('#'.$it->product_id) }}</td>
                            <td class="right">{{ number_format((float)$it->order_price,2) }}</td>
                            <td class="right">{{ number_format((float)$it->quantity,2) }}</td>
                            <td class="right">{{ number_format((float)$it->total_price,2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div style="margin-top:8px;">
                <div class="row"><div class="muted">Subtotal</div><div>{{ number_format((float)$sale->total_cost_before,2) }}</div></div>
                <div class="row"><div class="muted">Discount (%)</div><div>{{ number_format((float)$sale->percent_discount,2) }}%</div></div>
                <div class="row"><div class="muted">Discount (Amt)</div><div>{{ number_format((float)$sale->amount_discount,2) }}</div></div>
                <div class="row tot"><div>Total</div><div>{{ number_format((float)$sale->total_cost,2) }}</div></div>
                <div class="row"><div class="muted">Paid</div><div>{{ number_format((float)$sale->input_payment,2) }}</div></div>
                <div class="row"><div class="muted">Change</div><div>{{ number_format((float)$sale->return_payment,2) }}</div></div>
            </div>

            @if($sale->description)
                <div style="margin-top:8px;">
                    <div class="muted">Note</div>
                    <div style="font-size:12px;">{{ $sale->description }}</div>
                </div>
            @endif

            <div class="center muted" style="margin-top:12px;">Thank you for your purchase</div>

            <div class="actions no-print">
                <a href="{{ route('admin.sales.show', $sale) }}" class="btn">Back</a>
                <a href="#" onclick="window.print();return false;" class="btn">Print</a>
            </div>
        </div>
    </div>
</body>
</html>
