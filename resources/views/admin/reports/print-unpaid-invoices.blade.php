
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unpaid Invoices Report | Apex Furniture</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            color: #222;
            margin: 30px;
            font-size: 12px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #222;
            padding-bottom: 18px;
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 21px;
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
            font-size: 19px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 9px 7px;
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
            size: A4 landscape;
            margin: 10mm;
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
        <p>Unpaid Invoices Report</p>
    </div>

    <div class="report-title">
        <h2>Unpaid Invoices Report</h2>
        <p>Outstanding client payments and overdue invoices</p>
        <p>Generated On: {{ now()->format('d F Y, h:i A') }}</p>
    </div>

    <div class="summary">
        <div class="summary-card">
            <p>Outstanding Invoices</p>
            <h3>{{ $totalInvoices }}</h3>
        </div>

        <div class="summary-card">
            <p>Total Outstanding Balance</p>
            <h3>UGX {{ number_format($totalOutstanding, 0) }}</h3>
        </div>
    </div>

    <h3>Outstanding Invoice Details</h3>

    <table>
        <thead>
            <tr>
                <th>Invoice Number</th>
                <th>Client</th>
                <th>Order Number</th>
                <th>Due Date</th>
                <th>Status</th>
                <th>Invoice Total (UGX)</th>
                <th>Amount Paid (UGX)</th>
                <th>Outstanding (UGX)</th>
            </tr>
        </thead>

        <tbody>
            @forelse($invoices as $invoice)
                <tr>
                    <td>{{ $invoice->invoice_number }}</td>
                    <td>{{ $invoice->client?->user?->name ?? 'N/A' }}</td>
                    <td>{{ $invoice->order?->order_number ?? 'N/A' }}</td>
                    <td>{{ $invoice->due_date->format('d M Y') }}</td>
                    <td>{{ ucwords(str_replace('_', ' ', $invoice->status)) }}</td>
                    <td>{{ number_format($invoice->total_amount, 0) }}</td>
                    <td>{{ number_format($invoice->amount_paid, 0) }}</td>
                    <td>{{ number_format($invoice->balance, 0) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center;">
                        There are currently no outstanding invoices.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Apex Custom Furniture & Commercial Interiors Ltd |
        Unpaid Invoices Report
    </div>

</body>
</html>
