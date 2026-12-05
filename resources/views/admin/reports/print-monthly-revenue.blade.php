
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Revenue Report | Apex Furniture</title>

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
            padding: 11px;
            text-align: left;
        }

        th {
            background: #eee;
        }

        tfoot th {
            background: #ddd;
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
            size: A4 portrait;
            margin: 15mm;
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

            tfoot th {
                background: #ddd !important;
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
        <p>Monthly Revenue Report</p>
    </div>

    <div class="report-title">
        <h2>Monthly Revenue Report — {{ $year }}</h2>
        <p>Payments received throughout the selected year</p>
        <p>Generated On: {{ now()->format('d F Y, h:i A') }}</p>
    </div>

    <div class="summary">
        <div class="summary-card">
            <p>Total Revenue</p>
            <h3>UGX {{ number_format($totalRevenue, 0) }}</h3>
        </div>

        <div class="summary-card">
            <p>Total Payments</p>
            <h3>{{ $totalPayments }}</h3>
        </div>
    </div>

    <h3>Monthly Revenue Breakdown</h3>

    <table>
        <thead>
            <tr>
                <th>Month</th>
                <th>Number of Payments</th>
                <th>Revenue Received (UGX)</th>
            </tr>
        </thead>

        <tbody>
            @foreach($monthlyRevenue as $month)
                <tr>
                    <td>{{ $month['month'] }}</td>
                    <td>{{ $month['total_payments'] }}</td>
                    <td>{{ number_format($month['total_revenue'], 0) }}</td>
                </tr>
            @endforeach
        </tbody>

        <tfoot>
            <tr>
                <th>Total</th>
                <th>{{ $totalPayments }}</th>
                <th>{{ number_format($totalRevenue, 0) }}</th>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        Apex Custom Furniture & Commercial Interiors Ltd |
        Monthly Revenue Report
    </div>

</body>
</html>
