<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice - {{ $customer->name }}</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; color: #333; }
        .header { border-bottom: 2px solid #4f46e5; padding-bottom: 20px; margin-bottom: 30px; }
        .invoice-title { color: #4f46e5; font-size: 28px; font-weight: bold; margin: 0; }
        .customer-info { text-align: right; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th { background: #f9fafb; padding: 10px; text-align: left; font-size: 10px; text-transform: uppercase; color: #666; border-bottom: 1px solid #eee; }
        td { padding: 10px; border-bottom: 1px solid #f3f4f6; }
        .totals { margin-left: auto; width: 250px; }
        .total-row { display: flex; justify-content: space-between; padding: 5px 0; }
        .grand-total { font-size: 20px; font-weight: bold; color: #4f46e5; border-top: 1px solid #ddd; margin-top: 10px; padding-top: 10px; }
        .footer { text-align: center; font-size: 10px; color: #999; margin-top: 50px; }
    </style> 
</head>
<body>
    <div class="header">
        <table style="border: none;">
            <tr style="border: none;">
                <td style="border: none; padding: 0;">
                    <h1 class="invoice-title">INVOICE</h1>
                    <div style="font-size: 10px; color: #999; margin-top: 5px;">SWIFTFLOW LOGISTICS</div>
                </td>
                <td style="border: none; padding: 0; text-align: right;">
                    <strong>{{ $customer->name }}</strong><br>
                    {{ $customer->phone }}<br>
                    {{ $customer->address }}
                </td>
            </tr>
        </table>
    </div>

    <table style="margin-bottom: 20px;">
        <tr>
            <td><strong>Period:</strong> {{ $stats['month'] }}</td>
            <td><strong>Shipments:</strong> {{ $stats['total_shipments'] }}</td>
            <td style="text-align: right;"><strong>Date:</strong> {{ date('Y-m-d') }}</td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Tracking #</th>
                <th>Recipient</th>
                <th style="text-align: right;">Fee (L.E)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($shipments as $shipment)
                <tr>
                    <td style="font-size: 12px; color: #666;">{{ $shipment->created_at->format('Y-m-d') }}</td>
                    <td style="font-family: monospace; font-weight: bold;">{{ $shipment->tracking_number }}</td>
                    <td>
                        {{ $shipment->recipient_name }}<br>
                        <span style="font-size: 10px; color: #999;">{{ $shipment->recipientZone->name }}</span>
                    </td>
                    <td style="text-align: right;">{{ number_format($shipment->shipping_cost, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="text-align: right;">
        <div style="font-size: 12px; margin-bottom: 5px;">Subtotal: <strong>{{ number_format($stats['total_shipping_cost'], 2) }}</strong></div>
        <div style="font-size: 12px;">Tax (0%): <strong>0.00</strong></div>
        <div style="font-size: 24px; font-weight: bold; color: #4f46e5; margin-top: 15px; border-top: 2px solid #4f46e5; display: inline-block; padding-top: 10px;">
            Total Due: {{ number_format($stats['total_shipping_cost'], 2) }} L.E
        </div>
    </div>

    <div class="footer">
        Thank you for choosing SwiftFlow Logistics!
    </div>
</body>
</html>
