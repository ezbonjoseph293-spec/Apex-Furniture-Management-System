
@extends('layouts.sales')

@section('title', 'Order Management | Apex Furniture')

@section('content')

<div class="page-heading">
    <div>
        <h1>Order Management</h1>
        <p class="muted">View, search and monitor customer orders.</p>
    </div>

    <a href="{{ route('sales.orders.create') }}" class="btn btn-primary">+ Create New Order</a>
</div>

<div class="card">

    <form method="GET" action="{{ route('sales.orders.index') }}">

        <div class="form-grid">

            <label>
                Search Orders
                <input
                    type="text"
                    name="search"
                    placeholder="Order number, client name, email..."
                    value="{{ request('search') }}"
                >
            </label>

            <label>
                Order Status
                <select name="status">
                    <option value="">All Statuses</option>

                    @foreach($statuses as $status)
                        <option
                            value="{{ $status }}"
                            {{ request('status') === $status ? 'selected' : '' }}
                        >
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>
            </label>

        </div>

        <div class="actions">
            <button type="submit" class="btn btn-dark">Apply Filters</button>

            <a href="{{ route('sales.orders.index') }}"
               class="btn btn-secondary">
                Clear Filters
            </a>
        </div>

    </form>

</div>

<div class="card">

    <div class="page-heading">
        <div>
            <h2 style="margin: 0;">All Orders</h2>
            <p class="muted">
                {{ $orders->total() }} order(s) found
            </p>
        </div>
    </div>

    <div class="table-wrap">

        <table>
            <thead>
                <tr>
                    <th>Order Number</th>
                    <th>Client</th>
                    <th>Order Date</th>
                    <th>Delivery Date</th>
                    <th>Items</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                    <th>Sales Manager</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($orders as $order)

                    <tr>
                        <td>
                            <strong>{{ $order->order_number }}</strong>
                        </td>

                        <td>
                            {{ $order->client->user->name ?? $order->client->contact_person }}
                            <br>
                            <span class="muted">
                                {{ $order->client->client_number }}
                            </span>
                        </td>

                        <td>
                            {{ $order->order_date->format('d M Y') }}
                        </td>

                        <td>
                            {{ $order->required_delivery_date->format('d M Y') }}
                        </td>

                        <td>
                            {{ $order->items->count() }}
                        </td>

                        <td>
                            UGX {{ number_format((float) $order->total_amount, 2) }}
                        </td>

                        <td>
                            <span class="status status-{{ $order->status }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>

                        <td>
                            {{ $order->salesManager->name ?? 'N/A' }}
                        </td>

                        <td>
                            <a href="{{ route('sales.orders.show', $order) }}"
                            class="btn btn-secondary">
                                View Details
                            </a>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="9" style="text-align: center; padding: 35px;">
                            <strong>No orders found.</strong>
                            <p class="muted">
                                Orders will appear here once they have been registered.
                            </p>
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    </div>

    <div class="pagination">
        {{ $orders->links() }}
    </div>

</div>

@endsection
