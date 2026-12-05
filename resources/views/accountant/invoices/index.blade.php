
@extends('layouts.accountant')

@section('title', 'Manage Invoices | Apex Furniture')

@section('page-heading', 'Manage Invoices')

@push('styles')
<style>
    .page-intro {
        margin-bottom: 22px;
    }

    .muted {
        color: #737b8c;
        font-size: 14px;
        margin: 0;
    }

    .actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 22px;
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

    .btn:hover {
        opacity: 0.9;
    }

    .panel {
        background: white;
        padding: 22px;
        border-radius: 9px;
        border: 1px solid #e9edf3;
        margin-bottom: 20px;
    }

    .filters {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    input, select {
        padding: 11px;
        border: 1px solid #d9deea;
        border-radius: 6px;
        font-size: 13px;
        background: white;
    }

    input {
        flex: 1;
        min-width: 220px;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1050px;
    }

    th, td {
        padding: 14px 12px;
        text-align: left;
        border-bottom: 1px solid #edf0f5;
        font-size: 13px;
        white-space: nowrap;
    }

    th {
        color: #687286;
        background: #f8f9fc;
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

    .view-link {
        color: #2457a6;
        text-decoration: none;
        font-weight: 600;
    }

    .view-link:hover {
        text-decoration: underline;
    }

    .empty {
        text-align: center;
        padding: 35px;
        color: #737b8c;
    }

    .pagination {
        margin-top: 20px;
    }

    .alert-success {
        background: #e6f6ec;
        color: #187342;
        border: 1px solid #c7ead4;
        padding: 14px 16px;
        border-radius: 7px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    @media (max-width: 650px) {
        .filters {
            flex-direction: column;
        }

        .filters input,
        .filters select,
        .filters button,
        .filters a {
            width: 100%;
        }

        .panel {
            padding: 16px;
        }
    }
</style>
@endpush

@section('content')

<div class="page-intro">
    <p class="muted">
        Manage customer invoices and track outstanding balances.
    </p>
</div>

<div class="actions">
    <a href="{{ route('accountant.invoices.create') }}" class="btn btn-primary">
        + Generate Invoice
    </a>
</div>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="panel">
    <form method="GET"
          action="{{ route('accountant.invoices.index') }}"
          class="filters">

        <input
            type="text"
            name="search"
            placeholder="Search invoice, order or client..."
            value="{{ request('search') }}"
        >

        <select name="status">
            <option value="">All Invoice Statuses</option>

            @foreach(['unpaid', 'partially_paid', 'paid', 'overdue', 'cancelled'] as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>
                    {{ ucwords(str_replace('_', ' ', $status)) }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="btn btn-primary">
            Search
        </button>

        <a href="{{ route('accountant.invoices.index') }}" class="btn btn-secondary">
            Reset
        </a>

    </form>
</div>

<div class="panel">

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Invoice Number</th>
                    <th>Client</th>
                    <th>Order Number</th>
                    <th>Issue Date</th>
                    <th>Due Date</th>
                    <th>Total (UGX)</th>
                    <th>Amount Paid</th>
                    <th>Balance</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($invoices as $invoice)
                    <tr>
                        <td>{{ $invoice->invoice_number }}</td>

                        <td>
                            {{ $invoice->client->user->name ?? $invoice->client->contact_person }}
                        </td>

                        <td>{{ $invoice->order->order_number }}</td>

                        <td>{{ $invoice->issue_date->format('d M Y') }}</td>

                        <td>{{ $invoice->due_date->format('d M Y') }}</td>

                        <td>{{ number_format((float) $invoice->total_amount) }}</td>

                        <td>{{ number_format($invoice->amount_paid) }}</td>

                        <td>{{ number_format($invoice->balance) }}</td>

                        <td>
                            <span class="status {{ $invoice->status }}">
                                {{ str_replace('_', ' ', $invoice->status) }}
                            </span>
                        </td>

                        <td>
                            <a href="{{ route('accountant.invoices.show', $invoice) }}"
                               class="view-link">
                                View
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="empty">
                            No invoices found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $invoices->links() }}
    </div>

</div>

@endsection
