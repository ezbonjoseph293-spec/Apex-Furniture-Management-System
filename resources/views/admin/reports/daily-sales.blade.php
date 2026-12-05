
@extends('layouts.admin')

@section('title', 'Daily Sales Report')

@section('content')

<div class="page-heading">
    <div>
        <h1>Daily Sales Report</h1>
        <p class="muted">Review orders and sales recorded on a selected date.</p>
    </div>
</div>


<div class="card" style="margin-bottom:20px;">
    <form method="GET" action="{{ route('admin.reports.daily-sales') }}"
          style="display:flex; gap:15px; align-items:end; flex-wrap:wrap;">

        <div>
            <label for="date">Select Date</label>
            <input
                type="date"
                name="date"
                id="date"
                value="{{ $date }}"
                required
            >
        </div>

        <button type="submit" class="btn btn-primary">
            Generate Report
        </button>

        <a href="{{ route('admin.reports.daily-sales.export', ['format' => 'csv', 'date' => $date]) }}"
           class="btn btn-secondary">
            Download CSV
        </a>

        <a href="{{ route('admin.reports.daily-sales.export', ['format' => 'xlsx', 'date' => $date]) }}"
           class="btn btn-secondary">
            Download Excel
        </a>

        <a href="{{ route('admin.reports.daily-sales.print', ['date' => $date]) }}"
        target="_blank"
        class="btn btn-secondary">
            Print / Save as PDF
        </a>

    </form>
</div>


<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:18px; margin-bottom:20px;">

    <div class="card">
        <p class="muted">Orders Recorded</p>
        <h1>{{ $totalOrders }}</h1>
        <p class="muted">Orders placed on {{ \Carbon\Carbon::parse($date)->format('d M Y') }}</p>
    </div>

    <div class="card">
        <p class="muted">Total Sales</p>
        <h1>UGX {{ number_format($totalSales, 0) }}</h1>
        <p class="muted">Excludes cancelled orders</p>
    </div>

</div>

<div class="card">
    <div class="page-heading">
        <div>
            <h2 style="font-size:19px;">Order Details</h2>
            <p class="muted">
                Sales activity for {{ \Carbon\Carbon::parse($date)->format('d F Y') }}.
            </p>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Order Number</th>
                    <th>Client</th>
                    <th>Sales Manager</th>
                    <th>Order Date</th>
                    <th>Delivery Date</th>
                    <th>Status</th>
                    <th>Order Value</th>
                </tr>
            </thead>

            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>
                            <strong>{{ $order->order_number }}</strong>
                        </td>

                        <td>
                            {{ $order->client?->user?->name ?? 'N/A' }}
                        </td>

                        <td>
                            {{ $order->salesManager?->name ?? 'N/A' }}
                        </td>

                        <td>{{ $order->order_date->format('d M Y') }}</td>

                        <td>{{ $order->required_delivery_date->format('d M Y') }}</td>

                        <td>
                            <span class="status">
                                {{ ucwords(str_replace('_', ' ', $order->status)) }}
                            </span>
                        </td>

                        <td>
                            UGX {{ number_format($order->total_amount, 0) }}
                        </td>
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
    </div>
</div>

@endsection
