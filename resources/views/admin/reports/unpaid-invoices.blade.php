
@extends('layouts.admin')

@section('title', 'Unpaid Invoices Report')

@section('content')

<div class="page-heading">
    <div>
        <h1>Unpaid Invoices Report</h1>
        <p class="muted">Monitor outstanding client payments and overdue invoices.</p>
    </div>
</div>


<div style="display:flex; gap:12px; margin-bottom:20px; flex-wrap:wrap;">

    <a href="{{ route('admin.reports.unpaid-invoices.export', ['format' => 'csv']) }}"
       class="btn btn-secondary">
        Download CSV
    </a>

    <a href="{{ route('admin.reports.unpaid-invoices.export', ['format' => 'xlsx']) }}"
       class="btn btn-secondary">
        Download Excel
    </a>

    <a href="{{ route('admin.reports.unpaid-invoices.print') }}"
    target="_blank"
    class="btn btn-secondary">
        Print / Save as PDF
    </a>


</div>



<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:18px; margin-bottom:20px;">

    <div class="card">
        <p class="muted">Outstanding Invoices</p>
        <h1>{{ $totalInvoices }}</h1>
        <p class="muted">Unpaid, partially paid and overdue</p>
    </div>

    <div class="card">
        <p class="muted">Total Outstanding Balance</p>
        <h1>UGX {{ number_format($totalOutstanding, 0) }}</h1>
        <p class="muted">Amount still owed by clients</p>
    </div>

</div>

<div class="card">
    <div class="page-heading">
        <div>
            <h2 style="font-size:19px;">Outstanding Invoice Details</h2>
            <p class="muted">Invoices with remaining balances.</p>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Invoice Number</th>
                    <th>Client</th>
                    <th>Order Number</th>
                    <th>Due Date</th>
                    <th>Status</th>
                    <th>Invoice Total</th>
                    <th>Amount Paid</th>
                    <th>Outstanding</th>
                </tr>
            </thead>

            <tbody>
                @forelse($invoices as $invoice)
                    <tr>
                        <td>
                            <strong>{{ $invoice->invoice_number }}</strong>
                        </td>

                        <td>{{ $invoice->client?->user?->name ?? 'N/A' }}</td>

                        <td>{{ $invoice->order?->order_number ?? 'N/A' }}</td>

                        <td>{{ $invoice->due_date->format('d M Y') }}</td>

                        <td>
                            <span class="status">
                                {{ ucwords(str_replace('_', ' ', $invoice->status)) }}
                            </span>
                        </td>

                        <td>UGX {{ number_format($invoice->total_amount, 0) }}</td>

                        <td>UGX {{ number_format($invoice->amount_paid, 0) }}</td>

                        <td>
                            <strong>
                                UGX {{ number_format($invoice->balance, 0) }}
                            </strong>
                        </td>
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
    </div>
</div>

@endsection
