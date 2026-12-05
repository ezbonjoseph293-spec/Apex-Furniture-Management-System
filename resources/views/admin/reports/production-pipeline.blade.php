
@extends('layouts.admin')

@section('title', 'Production Pipeline Report')

@section('content')

<div class="page-heading">
    <div>
        <h1>Production Pipeline Report</h1>
        <p class="muted">Overview of orders across all production stages.</p>
    </div>
</div>

<div style="display:flex; gap:12px; margin-bottom:20px; flex-wrap:wrap;">

    <a href="{{ route('admin.reports.production-pipeline.export', ['format' => 'csv']) }}"
       class="btn btn-secondary">
        Download CSV
    </a>

    <a href="{{ route('admin.reports.production-pipeline.export', ['format' => 'xlsx']) }}"
       class="btn btn-secondary">
        Download Excel
    </a>

    <a href="{{ route('admin.reports.production-pipeline.print') }}"
    target="_blank"
    class="btn btn-secondary">
        Print / Save as PDF
    </a>

</div>


<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:18px; margin-bottom:20px;">

    <div class="card">
        <p class="muted">Total Orders</p>
        <h1>{{ $totalOrders }}</h1>
        <p class="muted">Across all order stages</p>
    </div>

    <div class="card">
        <p class="muted">Pipeline Order Value</p>
        <h1>UGX {{ number_format($totalValue, 0) }}</h1>
        <p class="muted">Excludes cancelled orders</p>
    </div>

</div>

<div class="card">
    <div class="page-heading">
        <div>
            <h2 style="font-size:19px;">Orders by Production Stage</h2>
            <p class="muted">Number and total value of orders at each stage.</p>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Production Stage</th>
                    <th>Number of Orders</th>
                    <th>Total Order Value</th>
                </tr>
            </thead>

            <tbody>
                @foreach($pipeline as $stage)
                    <tr>
                        <td>
                            <strong>
                                {{ ucwords(str_replace('_', ' ', $stage['status'])) }}
                            </strong>
                        </td>

                        <td>{{ $stage['total_orders'] }}</td>

                        <td>
                            UGX {{ number_format($stage['total_value'], 0) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
