
@extends('layouts.admin')

@section('title', 'Production Schedules | Apex Furniture')

@section('content')

<div class="page-heading">
    <div>
        <h1>Production Schedules</h1>
        <p class="muted">Manage production assignments, deadlines and craftsman workloads.</p>
    </div>

    <a href="{{ route('admin.production-schedules.create') }}" class="btn btn-primary">
        + Create Schedule
    </a>
</div>

<div class="card">
    <form method="GET" action="{{ route('admin.production-schedules.index') }}">
        <div class="form-grid">
            <label>
                Search
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Order number or client name"
                >
            </label>

            <label>
                Schedule Status
                <select name="status">
                    <option value="">All Statuses</option>
                    <option value="scheduled" @selected(request('status') === 'scheduled')>Scheduled</option>
                    <option value="in_progress" @selected(request('status') === 'in_progress')>In Progress</option>
                    <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                    <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelled</option>
                </select>
            </label>
        </div>

        <button type="submit" class="btn btn-dark">Apply Filters</button>

        <a href="{{ route('admin.production-schedules.index') }}" class="btn btn-secondary">
            Reset
        </a>
    </form>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Order Number</th>
                    <th>Client</th>
                    <th>Assigned Craftsman</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Status</th>
                    <th>Scheduled By</th>
                </tr>
            </thead>

            <tbody>
                @forelse($schedules as $schedule)
                    <tr>
                        <td>
                            <strong>{{ $schedule->order->order_number }}</strong>
                        </td>

                        <td>
                            {{ $schedule->order->client?->user?->name ?? 'N/A' }}
                        </td>

                        <td>
                            {{ $schedule->craftsman?->name ?? 'Not assigned' }}
                        </td>

                        <td>
                            {{ $schedule->scheduled_start->format('d M Y, H:i') }}
                        </td>

                        <td>
                            {{ $schedule->scheduled_end->format('d M Y, H:i') }}
                        </td>

                        <td>
                            <span class="status
                                {{ $schedule->status === 'completed' ? 'active' :
                                   ($schedule->status === 'cancelled' ? 'inactive' : '') }}">
                                {{ ucwords(str_replace('_', ' ', $schedule->status)) }}
                            </span>
                        </td>

                        <td>
                            {{ $schedule->scheduler?->name ?? 'N/A' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; padding:30px;">
                            No production schedules found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $schedules->links() }}
    </div>
</div>

@endsection
