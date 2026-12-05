
@extends('layouts.sales')

@section('title', 'Sales Manager Dashboard | Apex Furniture')

@section('content')

<div class="page-heading">
    <div>
        <h1>Sales Manager Dashboard</h1>
        <p class="muted">Monitor customer orders, production progress and delivery deadlines.</p>
    </div>

    <a href="{{ route('sales.orders.create') }}" class="btn btn-primary">
        Create New Order
    </a>
</div>

{{-- Order Summary --}}
<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(190px, 1fr)); gap:18px; margin-bottom:25px;">

    @foreach([
        ['Total Orders', $totalOrders],
        ['Pending Orders', $pendingOrders],
        ['In Design', $designOrders],
        ['In Production', $productionOrders],
        ['Completed Orders', $completedOrders],
        ['Overdue Orders', $overdueOrders],
    ] as [$label, $value])

        <div class="card" style="margin-bottom:0;">
            <p class="muted" style="margin:0 0 12px;">{{ $label }}</p>
            <h2 style="font-size:30px; margin:0;">{{ $value }}</h2>
        </div>

    @endforeach

</div>

{{-- Recent Orders --}}
<div class="card">
    <div class="page-heading" style="margin-bottom:18px;">
        <div>
            <h2 style="font-size:20px; margin:0 0 5px;">Recent Orders</h2>
            <p class="muted" style="margin:0;">The latest customer orders recorded in the system.</p>
        </div>

        <a href="{{ route('sales.orders.index') }}" class="btn btn-secondary">
            View All Orders
        </a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Order Number</th>
                    <th>Client</th>
                    <th>Order Date</th>
                    <th>Delivery Date</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($recentOrders as $order)
                    <tr>
                        <td><strong>{{ $order->order_number }}</strong></td>
                        <td>{{ $order->client->user->name ?? 'N/A' }}</td>
                        <td>{{ $order->order_date->format('d M Y') }}</td>
                        <td>{{ $order->required_delivery_date->format('d M Y') }}</td>
                        <td>{{ number_format($order->total_amount, 2) }}</td>
                        <td>
                            <span class="status
                                @if($order->status === 'pending') status-pending
                                @elseif($order->status === 'confirmed') status-confirmed
                                @elseif(in_array($order->status, ['design', 'design_approved'])) status-design
                                @elseif(in_array($order->status, ['in_production', 'quality_check', 'ready_for_delivery'])) status-production
                                @elseif($order->status === 'completed') status-completed
                                @elseif($order->status === 'cancelled') status-cancelled
                                @endif">
                                {{ ucwords(str_replace('_', ' ', $order->status)) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('sales.orders.show', $order) }}" class="btn btn-secondary">
                                View
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; padding:25px;">
                            No orders have been recorded yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Upcoming Deliveries --}}
<div class="card">
    <h2 style="font-size:20px; margin:0 0 5px;">Upcoming Deliveries</h2>
    <p class="muted" style="margin:0 0 18px;">
        Orders approaching their required delivery dates.
    </p>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Order Number</th>
                    <th>Client</th>
                    <th>Required Delivery</th>
                    <th>Days Remaining</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($upcomingDeliveries as $order)
                    <tr>
                        <td>{{ $order->order_number }}</td>
                        <td>{{ $order->client->user->name ?? 'N/A' }}</td>
                        <td>{{ $order->required_delivery_date->format('d M Y') }}</td>
                        <td>
                            {{ (int) today()->diffInDays($order->required_delivery_date, false) }}
                        </td>
                        <td>
                            {{ ucwords(str_replace('_', ' ', $order->status)) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center; padding:25px;">
                            No upcoming deliveries.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
