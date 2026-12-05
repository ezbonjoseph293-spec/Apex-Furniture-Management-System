
@extends('layouts.admin')

@section('title', 'Monthly Revenue Report')

@section('content')

<div class="page-heading">
    <div>
        <h1>Monthly Revenue Report</h1>
        <p class="muted">Review payments received by the company throughout the year.</p>
    </div>
</div>


<div class="card" style="margin-bottom:20px;">
    <form method="GET" action="{{ route('admin.reports.monthly-revenue') }}"
          style="display:flex; gap:15px; align-items:end; flex-wrap:wrap;">

        <div>
            <label for="year">Select Year</label>
            <select name="year" id="year">
                @for($option = today()->year; $option >= 2000; $option--)
                    <option value="{{ $option }}" {{ (int) $year === $option ? 'selected' : '' }}>
                        {{ $option }}
                    </option>
                @endfor
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            Generate Report
        </button>

        <a href="{{ route('admin.reports.monthly-revenue.export', ['format' => 'csv', 'year' => $year]) }}"
           class="btn btn-secondary">
            Download CSV
        </a>

        <a href="{{ route('admin.reports.monthly-revenue.export', ['format' => 'xlsx', 'year' => $year]) }}"
           class="btn btn-secondary">
            Download Excel
        </a>

        <a href="{{ route('admin.reports.monthly-revenue.print', ['year' => $year]) }}"
        target="_blank"
        class="btn btn-secondary">
            Print / Save as PDF
        </a>

    </form>
</div>


<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:18px; margin-bottom:20px;">

    <div class="card">
        <p class="muted">Total Revenue</p>
        <h1>UGX {{ number_format($totalRevenue, 0) }}</h1>
        <p class="muted">Payments received in {{ $year }}</p>
    </div>

    <div class="card">
        <p class="muted">Total Payments</p>
        <h1>{{ $totalPayments }}</h1>
        <p class="muted">Recorded payment transactions</p>
    </div>

</div>

<div class="card">
    <div class="page-heading">
        <div>
            <h2 style="font-size:19px;">Monthly Revenue Breakdown</h2>
            <p class="muted">Revenue received during each month of {{ $year }}.</p>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Month</th>
                    <th>Number of Payments</th>
                    <th>Revenue Received</th>
                </tr>
            </thead>

            <tbody>
                @foreach($monthlyRevenue as $month)
                    <tr>
                        <td><strong>{{ $month['month'] }}</strong></td>

                        <td>{{ $month['total_payments'] }}</td>

                        <td>
                            UGX {{ number_format($month['total_revenue'], 0) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>

            <tfoot>
                <tr>
                    <th>Total</th>
                    <th>{{ $totalPayments }}</th>
                    <th>UGX {{ number_format($totalRevenue, 0) }}</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

@endsection
