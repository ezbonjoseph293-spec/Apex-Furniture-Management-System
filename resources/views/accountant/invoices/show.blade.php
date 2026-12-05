
@extends('layouts.accountant')

@section('title', $invoice->invoice_number . ' | Apex Furniture')

@section('page-heading', 'Invoice Details')

@push('styles')
<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 22px;
    }

    .muted {
        color: #737b8c;
        font-size: 13px;
    }

    .panel {
        background: white;
        padding: 24px;
        border-radius: 9px;
        border: 1px solid #e9edf3;
        margin-bottom: 20px;
    }

    .panel h3 {
        margin-top: 0;
        font-size: 17px;
    }

    .btn {
        display: inline-block;
        padding: 11px 16px;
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

    .btn-success {
        background: #187342;
        color: white;
    }

    .status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .unpaid {
        background: #fff1d6;
        color: #996400;
    }

    .partially_paid {
        background: #e5efff;
        color: #2457a6;
    }

    .paid {
        background: #dcf5e7;
        color: #187342;
    }

    .overdue {
        background: #ffe3e3;
        color: #b42318;
    }

    .cancelled {
        background: #eceef2;
        color: #606777;
    }

    .details-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 25px;
    }

    .detail {
        margin-bottom: 15px;
    }

    .detail-label {
        display: block;
        color: #737b8c;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .detail-value {
        font-weight: 600;
        font-size: 14px;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
    }

    .summary-card {
        background: #f8f9fc;
        padding: 18px;
        border-radius: 8px;
    }

    .summary-card p {
        color: #737b8c;
        font-size: 13px;
        margin: 0 0 8px;
    }

    .summary-card h2 {
        margin: 0;
        font-size: 21px;
        color: #243b64;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    input, select, textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #d9deea;
        border-radius: 6px;
        font-size: 13px;
        font-family: inherit;
    }

    textarea {
        min-height: 85px;
        resize: vertical;
    }

    .error {
        color: #b42318;
        font-size: 12px;
        margin-top: 6px;
    }

    .alert {
        padding: 14px 16px;
        border-radius: 7px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .alert-success {
        background: #dcf5e7;
        color: #187342;
    }

    .alert-error {
        background: #ffe3e3;
        color: #b42318;
    }

    .alert-error ul {
        margin-bottom: 0;
        padding-left: 20px;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    th, td {
        padding: 14px 12px;
        text-align: left;
        border-bottom: 1px solid #edf0f5;
        font-size: 12px;
    }

    th {
        background: #f8f9fc;
        color: #687286;
        font-weight: 600;
    }

    .empty {
        text-align: center;
        padding: 25px;
        color: #737b8c;
    }

    .company-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 15px;
    }

    .company-heading h2 {
        margin: 0 0 6px;
    }

    .divider {
        border: 0;
        border-top: 1px solid #edf0f5;
        margin: 22px 0;
    }

    @media (max-width: 750px) {
        .details-grid,
        .summary-grid,
        .form-grid {
            grid-template-columns: 1fr;
        }

        .panel {
            padding: 17px;
        }
    }

    @media print {
        body {
            background: white;
        }

        .no-print,
        .sidebar,
        .topbar {
            display: none !important;
        }

        .main-content,
        .content,
        .panel {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            box-shadow: none !important;
            border: none !important;
        }

        .panel {
            page-break-inside: avoid;
        }
    }
</style>
@endpush

@section('content')

<div class="page-header">
    <div>
        <h2 style="margin: 0 0 6px;">{{ $invoice->invoice_number }}</h2>
        <p class="muted">View invoice information and manage customer payments.</p>
    </div>

    <div class="no-print" style="display: flex; gap: 10px; flex-wrap: wrap;">
        <a href="{{ route('accountant.invoices.index') }}" class="btn btn-secondary">
            Back to Invoices
        </a>

        <button onclick="window.print()" class="btn btn-primary">
            Print Invoice
        </button>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-error">
        <strong>Please correct the following:</strong>

        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="panel">

    <div class="company-heading">
        <div>
            <h2>Apex Furniture</h2>
            <p class="muted">Commercial Order & Production Management</p>
        </div>

        <span class="status {{ $invoice->status }}">
            {{ str_replace('_', ' ', $invoice->status) }}
        </span>
    </div>

    <hr class="divider">

    <div class="details-grid">

        <div>
            <h3>Invoice Information</h3>

            <div class="detail">
                <span class="detail-label">Invoice Number</span>
                <span class="detail-value">{{ $invoice->invoice_number }}</span>
            </div>

            <div class="detail">
                <span class="detail-label">Issue Date</span>
                <span class="detail-value">{{ $invoice->issue_date->format('d M Y') }}</span>
            </div>

            <div class="detail">
                <span class="detail-label">Due Date</span>
                <span class="detail-value">{{ $invoice->due_date->format('d M Y') }}</span>
            </div>

            <div class="detail">
                <span class="detail-label">Prepared By</span>
                <span class="detail-value">{{ $invoice->creator->name ?? 'N/A' }}</span>
            </div>
        </div>

        <div>
            <h3>Client Information</h3>

            <div class="detail">
                <span class="detail-label">Client Name</span>
                <span class="detail-value">
                    {{ $invoice->client->user->name ?? $invoice->client->contact_person }}
                </span>
            </div>

            <div class="detail">
                <span class="detail-label">Client Number</span>
                <span class="detail-value">{{ $invoice->client->client_number }}</span>
            </div>

            <div class="detail">
                <span class="detail-label">Order Number</span>
                <span class="detail-value">{{ $invoice->order->order_number }}</span>
            </div>

            <div class="detail">
                <span class="detail-label">Order Status</span>
                <span class="detail-value">
                    {{ ucwords(str_replace('_', ' ', $invoice->order->status)) }}
                </span>
            </div>
        </div>

    </div>

</div>

<div class="panel">
    <h3>Payment Summary</h3>

    <div class="summary-grid">

        <div class="summary-card">
            <p>Invoice Total</p>
            <h2>UGX {{ number_format((float) $invoice->total_amount) }}</h2>
        </div>

        <div class="summary-card">
            <p>Amount Paid</p>
            <h2>UGX {{ number_format($invoice->amount_paid) }}</h2>
        </div>

        <div class="summary-card">
            <p>Outstanding Balance</p>
            <h2>UGX {{ number_format($invoice->balance) }}</h2>
        </div>

    </div>

    @if($invoice->notes)
        <div style="margin-top: 20px;">
            <strong>Invoice Notes</strong>
            <p class="muted">{{ $invoice->notes }}</p>
        </div>
    @endif
</div>

<div class="panel">
    <h3>Payment History</h3>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Payment Reference</th>
                    <th>Date</th>
                    <th>Amount (UGX)</th>
                    <th>Method</th>
                    <th>Transaction Reference</th>
                    <th>Received By</th>
                    <th>Receipt</th>
                </tr>
            </thead>

            <tbody>
                @forelse($invoice->payments as $payment)
                    <tr>
                        <td>{{ $payment->payment_reference }}</td>

                        <td>{{ $payment->payment_date->format('d M Y H:i') }}</td>

                        <td>{{ number_format((float) $payment->amount) }}</td>

                        <td>
                            {{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}
                        </td>

                        <td>{{ $payment->transaction_reference ?: 'N/A' }}</td>

                        <td>{{ $payment->receiver->name ?? 'N/A' }}</td>

                        <td class="no-print">
                            <a
                                href="{{ route('accountant.payments.receipt', $payment) }}"
                                class="btn btn-primary"
                                target="_blank"
                            >
                                View Receipt
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty">
                            No payments have been recorded for this invoice.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(!in_array($invoice->status, ['paid', 'cancelled']) && $invoice->balance > 0)

    <div class="panel no-print">

        <h3>Record a Payment</h3>

        <p class="muted">
            Record a deposit, partial payment or final payment against this invoice.
        </p>

        <form
            method="POST"
            action="{{ route('accountant.invoices.payments.store', $invoice) }}"
        >
            @csrf

            <div class="form-grid">

                <div class="form-group">
                    <label for="amount">Payment Amount (UGX)</label>

                    <input
                        type="number"
                        name="amount"
                        id="amount"
                        min="0.01"
                        max="{{ $invoice->balance }}"
                        step="0.01"
                        value="{{ old('amount') }}"
                        required
                    >

                    <small class="muted">
                        Outstanding balance: UGX {{ number_format($invoice->balance) }}
                    </small>

                    @error('amount')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="payment_method">Payment Method</label>

                    <select name="payment_method" id="payment_method" required>
                        <option value="">Select payment method</option>

                        @foreach(['cash', 'bank_transfer', 'mobile_money', 'card', 'other'] as $method)
                            <option
                                value="{{ $method }}"
                                @selected(old('payment_method') === $method)
                            >
                                {{ ucwords(str_replace('_', ' ', $method)) }}
                            </option>
                        @endforeach
                    </select>

                    @error('payment_method')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="transaction_reference">Transaction Reference (Optional)</label>

                    <input
                        type="text"
                        name="transaction_reference"
                        id="transaction_reference"
                        value="{{ old('transaction_reference') }}"
                        maxlength="255"
                    >

                    @error('transaction_reference')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="payment_date">Payment Date</label>

                    <input
                        type="datetime-local"
                        name="payment_date"
                        id="payment_date"
                        value="{{ old('payment_date', now()->format('Y-m-d\TH:i')) }}"
                        required
                    >

                    @error('payment_date')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="form-group">
                <label for="notes">Payment Notes (Optional)</label>

                <textarea
                    name="notes"
                    id="notes"
                    maxlength="2000"
                >{{ old('notes') }}</textarea>

                @error('notes')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-success">
                Record Payment
            </button>

        </form>

    </div>

@endif

@endsection
