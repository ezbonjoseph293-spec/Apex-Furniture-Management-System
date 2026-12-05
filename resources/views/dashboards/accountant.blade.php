
@extends('layouts.accountant')

@section('title', 'Accountant Dashboard | Apex Furniture')

@section('page-heading', 'Accountant Dashboard')

@push('styles')
<style>
    .welcome {
        margin-bottom: 25px;
    }

    .welcome h2 {
        margin: 0 0 7px;
        font-size: 25px;
    }

    .muted {
        color: #737b8c;
        font-size: 14px;
    }

    .stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: white;
        padding: 22px;
        border-radius: 9px;
        border: 1px solid #e9edf3;
    }

    .stat-card p {
        margin: 0 0 12px;
        color: #737b8c;
        font-size: 13px;
    }

    .stat-card h2 {
        margin: 0;
        font-size: 23px;
        color: #243b64;
    }

    .stat-card.overdue h2 {
        color: #b42318;
    }

    .actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }

    .btn {
        display: inline-block;
        padding: 11px 16px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-primary {
        background: #243b64;
        color: white;
    }

    .btn-secondary {
        background: white;
        color: #243b64;
        border: 1px solid #dce2ec;
    }

    .panel {
        background: white;
        border: 1px solid #e9edf3;
        border-radius: 9px;
        padding: 22px;
        margin-bottom: 22px;
    }

    .panel h3 {
        margin: 0 0 20px;
        font-size: 17px;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 750px;
    }

    th, td {
        padding: 14px 12px;
        border-bottom: 1px solid #edf0f5;
        text-align: left;
        font-size: 13px;
    }

    th {
        background: #f8f9fc;
        color: #687286;
        font-weight: 600;
    }

    .status {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .paid {
        background: #dcf5e7;
        color: #187342;
    }

    .unpaid, .overdue {
        background: #ffe3e3;
        color: #b42318;
    }

    .partially_paid {
        background: #e5efff;
        color: #2457a6;
    }

    .cancelled {
        background: #eceef2;
        color: #606777;
    }

    .view-link {
        color: #2457a6;
        text-decoration: none;
        font-weight: 600;
    }

    .view-link:hover {
        text-decoration: underline;
    }

    .empty {
        padding: 25px;
        text-align: center;
        color: #737b8c;
    }

    @media (max-width: 1100px) {
        .stats {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 550px) {
        .stats {
            grid-template-columns: 1fr;
        }

        .panel {
            padding: 16px;
        }
    }
</style>
@endpush

@section('content')

<div class="welcome">
    <h2>Welcome, {{ auth()->user()->name }}</h2>
    <p class="muted">
        Monitor invoices, payments and outstanding financial obligations.
    </p>
</div>

<section class="stats">

    <div class="stat-card">
        <p>Total Invoiced</p>
        <h2>UGX {{ number_format($totalInvoiced) }}</h2>
    </div>

    <div class="stat-card">
        <p>Payments Received</p>
        <h2>UGX {{ number_format($totalReceived) }}</h2>
    </div>

    <div class="stat-card">
        <p>Outstanding Balance</p>
        <h2>UGX {{ number_format($outstandingBalance) }}</h2>
    </div>

    <div class="stat-card overdue">
        <p>Overdue Invoices</p>
        <h2>{{ number_format($overdueInvoices) }}</h2>
    </div>

</section>

<div class="actions">
    <a href="{{ route('accountant.invoices.create') }}" class="btn btn-primary">
        Create Invoice
    </a>

    <a href="{{ route('accountant.invoices.index') }}" class="btn btn-secondary">
        Manage Invoices
    </a>
</div>

<section class="panel">
    <h3>Recent Payments</h3>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Payment Reference</th>
                    <th>Client</th>
                    <th>Invoice</th>
                    <th>Date</th>
                    <th>Amount (UGX)</th>
                    <th>Method</th>
                    <th>Receipt</th>
                </tr>
            </thead>

            <tbody>
                @forelse($recentPayments as $payment)
                    <tr>
                        <td>{{ $payment->payment_reference }}</td>

                        <td>
                            {{ $payment->invoice->client->user->name
                                ?? $payment->invoice->client->contact_person
                                ?? 'N/A' }}
                        </td>

                        <td>{{ $payment->invoice->invoice_number }}</td>

                        <td>{{ $payment->payment_date->format('d M Y') }}</td>

                        <td>{{ number_format((float) $payment->amount) }}</td>

                        <td>
                            {{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}
                        </td>

                        <td>
                            <a href="{{ route('accountant.payments.receipt', $payment) }}"
                               class="view-link" target="_blank">
                                View Receipt
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty">
                            No payments have been recorded yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<section class="panel">
    <h3>Recent Invoices</h3>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Invoice Number</th>
                    <th>Client</th>
                    <th>Order Number</th>
                    <th>Issue Date</th>
                    <th>Total (UGX)</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($recentInvoices as $invoice)
                    <tr>
                        <td>{{ $invoice->invoice_number }}</td>

                        <td>
                            {{ $invoice->client->user->name
                                ?? $invoice->client->contact_person
                                ?? 'N/A' }}
                        </td>

                        <td>{{ $invoice->order->order_number }}</td>

                        <td>{{ $invoice->issue_date->format('d M Y') }}</td>

                        <td>{{ number_format((float) $invoice->total_amount) }}</td>

                        <td>
                            <span class="status {{ $invoice->status }}">
                                {{ str_replace('_', ' ', $invoice->status) }}
                            </span>
                        </td>

                        <td>
                            <a href="{{ route('accountant.invoices.show', $invoice) }}"
                               class="view-link">
                                View Invoice
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty">
                            No invoices have been created yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

@endsection
