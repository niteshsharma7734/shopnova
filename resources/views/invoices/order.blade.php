<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tax Invoice {{ $order->order_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #202334; }
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #6C4CF1; padding-bottom: 12px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #e2e8f0; padding: 8px; text-align: left; }
        th { background: #f5f6fa; font-weight: bold; }
        .right { text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h1 style="margin:0;color:#6C4CF1;">SHOPNOVA</h1>
            <p style="margin:4px 0 0 0;">GSTIN: {{ config('shopnova.brand.gstin') }}</p>
            <p style="margin:2px 0 0 0;">{{ config('shopnova.brand.address') }}</p>
        </div>
        <div style="text-align:right;">
            <h2 style="margin:0;">TAX INVOICE</h2>
            <p style="margin:4px 0 0 0;">Order #: {{ $order->order_number }}</p>
            <p style="margin:2px 0 0 0;">Date: {{ $order->created_at->format('d M Y') }}</p>
        </div>
    </div>

    <p><strong>Billed & Shipped To:</strong><br>
    {{ $order->shipping_name }}<br>
    {{ $order->shipping_address_line_1 }} {{ $order->shipping_address_line_2 }}<br>
    {{ $order->shipping_city }}, {{ $order->shipping_state }} - {{ $order->shipping_pin_code }}<br>
    Phone: {{ $order->shipping_phone }} | Email: {{ $order->shipping_email }}</p>

    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th>SKU</th>
                <th class="right">Qty</th>
                <th class="right">Unit Price</th>
                <th class="right">GST</th>
                <th class="right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product_name }} {{ $item->variant_name ? "({$item->variant_name})" : '' }}</td>
                    <td>{{ $item->sku }}</td>
                    <td class="right">{{ $item->quantity }}</td>
                    <td class="right">INR {{ number_format((float) $item->unit_price, 2) }}</td>
                    <td class="right">INR {{ number_format((float) $item->tax_amount, 2) }}</td>
                    <td class="right">INR {{ number_format((float) $item->line_total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table style="width:45%;margin-left:auto;">
        <tr><td>Subtotal</td><td class="right">INR {{ number_format((float) $order->subtotal, 2) }}</td></tr>
        <tr><td>Discount</td><td class="right">- INR {{ number_format((float) $order->discount_amount, 2) }}</td></tr>
        <tr><td>CGST + SGST</td><td class="right">INR {{ number_format((float) $order->tax_amount, 2) }}</td></tr>
        <tr><td>Shipping</td><td class="right">INR {{ number_format((float) $order->shipping_amount, 2) }}</td></tr>
        @if((float) $order->cod_fee > 0)
            <tr><td>COD Fee</td><td class="right">INR {{ number_format((float) $order->cod_fee, 2) }}</td></tr>
        @endif
        <tr><th>Grand Total</th><th class="right">INR {{ number_format((float) $order->total, 2) }}</th></tr>
    </table>
</body>
</html>
