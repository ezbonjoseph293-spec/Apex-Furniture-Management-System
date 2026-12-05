
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Production Pipeline Report | Apex Furniture</title>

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
        <p>Production Pipeline Report</p>
    </div>

    <div class="report-title">
        <h2>Production Pipeline Report</h2>
        <p>Overview of orders across all production stages</p>
        <p>Generated On: {{ now()->format('d F Y, h:i A') }}</p>
    </div>

    <div class="summary">
        <div class="summary-card">
            <p>Total Orders</p>
            <h3>{{ $totalOrders }}</h3>
        </div>

        <div class="summary-card">
            <p>Pipeline Order Value</p>
            <h3>UGX {{ number_format($totalValue, 0) }}</h3>
        </div>
    </div>

    <h3>Orders by Production Stage</h3>

    <table>
        <thead>
            <tr>
                <th>Production Stage</th>
                <th>Number of Orders</th>
                <th>Total Order Value (UGX)</th>
            </tr>
        </thead>

        <tbody>
            @foreach($pipeline as $stage)
                <tr>
                    <td>
                        {{ ucwords(str_replace('_', ' ', $stage['status'])) }}
                    </td>

                    <td>{{ $stage['total_orders'] }}</td>

                    <td>{{ number_format($stage['total_value'], 0) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Apex Custom Furniture & Commercial Interiors Ltd |
        Production Pipeline Report
    </div>

</body>
</html>
