
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Sales Report | Apex Furniture</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            color: #222;
            margin: 35px;
            font-size: 13px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #222;
            padding-bottom: 18px;
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 22px;
            margin: 0 0 8px;
        }

        .header p {
            margin: 4px 0;
            color: #555;
        }

        .report-title {
            text-align: center;
            margin-bottom: 25px;
        }

        .report-title h2 {
            margin-bottom: 6px;
        }

        .summary {
            display: flex;
            gap: 20px;
            margin-bottom: 25px;
        }

        .summary-card {
            flex: 1;
            border: 1px solid #ccc;
            padding: 15px;
        }

        .summary-card p {
            color: #666;
            margin: 0 0 8px;
        }

        .summary-card h3 {
            margin: 0;
            font-size: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px 8px;
            text-align: left;
        }

        th {
            background: #eee;
            font-weight: bold;
        }

        .section-title {
            margin-top: 25px;
        }

        .footer {
            margin-top: 35px;
            border-top: 1px solid #ccc;
            padding-top: 12px;
            text-align: center;
            color: #666;
            font-size: 11px;
        }

        .no-print {
            margin-bottom: 25px;
            text-align: right;
        }

        .print-button {
            background: #222;
            color: white;
            border: none;
            padding: 11px 18px;
            cursor: pointer;
            border-radius: 4px;
        }

        @page {
            size: A4 landscape;
            margin: 12mm;
        }

        @media print {
            body {
                margin: 0;
            }

            .no-print {
                display: none;
            }

            th {
                background: #eee !important;
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>

    <div class="no-print">
        <button class="print-button" onclick="window.print()">
            Print / Save as PDF
        </button>
    </div>

    <div class="header">
        <h1>Apex Custom Furniture & Commercial Interiors Ltd</h1>
        <p>Commercial Order & Production Management System</p>
        <p>Daily Sales Report</p>
    </div>

    <div class="report-title">
        <h2>Daily Sales Report</h2>
        <p>
            Reporting Date:
            {{ \Carbon\Carbon::parse($date)->format('d F Y') }}
        </p>
        <p>
            Generated On:
            {{ now()->format('d F Y, h:i A') }}
        </p>
    </div>

    <div class="summary">
        <div class="summary-card">
            <p>Orders Recorded</p>
            <h3>{{ $totalOrders }}</h3>
        </div>

        <div class="summary-card">
            <p>Total Sales</p>
            <h3>UGX {{ number_format($totalSales, 0) }}</h3>
        </div>
    </div>

    <h3 class="section-title">Order Details</h3>

    <table>
        <thead>
            <tr>
                <th>Order Number</th>
                <th>Client</th>
                <th>Sales Manager</th>
                <th>Order Date</th>
                <th>Delivery Date</th>
                <th>Status</th>
                <th>Order Value (UGX)</th>
            </tr>
        </thead>

        <tbody>
            @forelse($orders as $order)
                <tr>
                    <td>{{ $order->order_number }}</td>
                    <td>{{ $order->client?->user?->name ?? 'N/A' }}</td>
                    <td>{{ $order->salesManager?->name ?? 'N/A' }}</td>
                    <td>{{ $order->order_date->format('d M Y') }}</td>
                    <td>{{ $order->required_delivery_date->format('d M Y') }}</td>
                    <td>{{ ucwords(str_replace('_', ' ', $order->status)) }}</td>
                    <td>{{ number_format($order->total_amount, 0) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">
                        No orders were recorded on this date.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Apex Custom Furniture & Commercial Interiors Ltd |
        Daily Sales Report
    </div>

</body>
</html>
