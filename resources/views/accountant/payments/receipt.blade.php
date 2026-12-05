
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Receipt | Apex Furniture</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 35px 20px;
            font-family: Arial, sans-serif;
            background: #f3f5f9;
            color: #202534;
        }

        .receipt {
            max-width: 760px;
            margin: auto;
            padding: 45px;
            background: white;
            border: 1px solid #e5e8ef;
            border-radius: 10px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
            padding-bottom: 25px;
            border-bottom: 2px solid #243b64;
        }

        h1, h2, p {
            margin-top: 0;
        }

        .company {
            color: #243b64;
            font-size: 25px;
            margin-bottom: 8px;
        }

        .muted {
            color: #737b8c;
            font-size: 13px;
        }

        .receipt-title {
            text-align: right;
        }

        .receipt-title h2 {
            margin-bottom: 8px;
            color: #243b64;
        }

        .section {
            margin-top: 30px;
        }

        .section h3 {
            font-size: 15px;
            color: #243b64;
            padding-bottom: 10px;
            border-bottom: 1px solid #e9edf3;
        }

        .details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .detail-label {
            display: block;
            margin-bottom: 6px;
            color: #737b8c;
            font-size: 12px;
        }

        .detail-value {
            font-size: 14px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .amount-box {
            margin-top: 30px;
            padding: 25px;
            background: #f3f6fb;
            border-radius: 8px;
            text-align: center;
        }

        .amount-box p {
            margin-bottom: 8px;
            color: #737b8c;
        }

        .amount {
            color: #187342;
            font-size: 30px;
            font-weight: 700;
        }

        .footer {
            margin-top: 35px;
            padding-top: 20px;
            border-top: 1px solid #e9edf3;
            text-align: center;
        }

        .actions {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin: 25px auto;
            max-width: 760px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 12px 18px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-primary {
            background: #243b64;
            color: white;
        }

        .btn-secondary {
            background: #e5e9f1;
            color: #26344c;
        }

        @media (max-width: 550px) {
            .receipt {
                padding: 25px 18px;
            }

            .details {
                grid-template-columns: 1fr;
            }

            .receipt-title {
                text-align: left;
            }
        }

        @media print {
            @page {
                size: A4;
                margin: 15mm;
            }

            body {
                padding: 0;
                background: white;
            }

            .receipt {
                max-width: none;
                border: none;
                border-radius: 0;
                padding: 10px;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>

<div class="receipt">

    <div class="header">
        <div>
            <h1 class="company">Apex Furniture</h1>
            <p class="muted">Commercial Order & Production Management</p>
        </div>

        <div class="receipt-title">
            <h2>PAYMENT RECEIPT</h2>
            <strong>{{ $payment->payment_reference }}</strong>
        </div>
    </div>

    <div class="section">
        <h3>Payment Information</h3>

        <div class="details">
            <div>
                <span class="detail-label">Receipt Number</span>
                <span class="detail-value">{{ $payment->payment_reference }}</span>
            </div>

            <div>
                <span class="detail-label">Payment Date</span>
                <span class="detail-value">
                    {{ $payment->payment_date->format('d M Y, H:i') }}
                </span>
            </div>

            <div>
                <span class="detail-label">Payment Method</span>
                <span class="detail-value">
                    {{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}
                </span>
            </div>

            <div>
                <span class="detail-label">Transaction Reference</span>
                <span class="detail-value">
                    {{ $payment->transaction_reference ?: 'N/A' }}
                </span>
            </div>
        </div>
    </div>

    <div class="section">
        <h3>Client Information</h3>

        <div class="details">
            <div>
                <span class="detail-label">Client Name</span>
                <span class="detail-value">
                    {{ $payment->invoice->client->user->name ?? $payment->invoice->client->contact_person ?? 'N/A' }}
                </span>
            </div>

            <div>
                <span class="detail-label">Client Number</span>
                <span class="detail-value">
                    {{ $payment->invoice->client->client_number ?? 'N/A' }}
                </span>
            </div>
        </div>
    </div>

    <div class="section">
        <h3>Invoice and Order Information</h3>

        <div class="details">
            <div>
                <span class="detail-label">Invoice Number</span>
                <span class="detail-value">
                    {{ $payment->invoice->invoice_number }}
                </span>
            </div>

            <div>
                <span class="detail-label">Order Number</span>
                <span class="detail-value">
                    {{ $payment->invoice->order->order_number ?? 'N/A' }}
                </span>
            </div>

            <div>
                <span class="detail-label">Invoice Total</span>
                <span class="detail-value">
                    UGX {{ number_format((float) $payment->invoice->total_amount) }}
                </span>
            </div>

            <div>
                <span class="detail-label">Received By</span>
                <span class="detail-value">
                    {{ $payment->receiver->name ?? 'N/A' }}
                </span>
            </div>
        </div>
    </div>

    <div class="amount-box">
        <p>Amount Received</p>
        <div class="amount">
            UGX {{ number_format((float) $payment->amount) }}
        </div>
    </div>

    @if($payment->notes)
        <div class="section">
            <h3>Payment Notes</h3>
            <p>{{ $payment->notes }}</p>
        </div>
    @endif

    <div class="footer">
        <strong>Thank you for your payment.</strong>
        <p class="muted">
            This receipt confirms that the payment above was recorded by Apex Furniture.
        </p>
    </div>

</div>

<div class="actions no-print">
    <button onclick="window.print()" class="btn btn-primary">
        Print Receipt
    </button>

    <a href="{{ route('accountant.invoices.show', $payment->invoice) }}"
       class="btn btn-secondary">
        Back to Invoice
    </a>
</div>

</body>
</html>
