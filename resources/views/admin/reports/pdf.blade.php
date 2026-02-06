<!DOCTYPE html>
<html>
<head>
    <title>Daily Report</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f2f2f2; font-size: 10px; text-transform: uppercase; border-bottom: 2px solid #ddd; }
        .header { text-align: center; margin-bottom: 40px; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #aaa; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Courier Management System</h1>
        <h2>Daily Performance Report</h2>
        <p>Generated on: {{ now()->format('M d, Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Shipment Count</th>
                <th>Revenue (L.E)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($dailyStats as $stat)
                <tr>
                    <td>{{ $stat->date }}</td>
                    <td>{{ $stat->shipments }}</td>
                    <td>{{ number_format($stat->revenue, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        &copy; 2024 Courier Management System - All Rights Reserved.
    </div>
</body>
</html>
