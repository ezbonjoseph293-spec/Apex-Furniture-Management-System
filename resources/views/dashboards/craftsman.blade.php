
@extends('layouts.craftsman')

@section('title', 'Craftsman Dashboard | Apex Furniture')

@section('page-heading', 'Craftsman Dashboard')

@push('styles')
<style>
    .page-heading {
        margin-bottom: 25px;
    }

    .page-heading h2 {
        margin: 0 0 8px;
        font-size: 25px;
    }

    .muted {
        color: #718096;
        font-size: 14px;
    }

    .summary-card {
        background: white;
        border: 1px solid #e5eaf0;
        border-radius: 9px;
        padding: 22px;
        margin-bottom: 25px;
    }

    .summary-card h3 {
        margin: 0 0 8px;
        font-size: 14px;
        color: #718096;
    }

    .summary-card strong {
        font-size: 28px;
        color: #172337;
    }

    .assignment-card {
        background: white;
        border: 1px solid #e5eaf0;
        border-radius: 9px;
        margin-bottom: 22px;
        overflow: hidden;
    }

    .assignment-header {
        padding: 20px;
        border-bottom: 1px solid #edf0f4;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .assignment-header h3 {
        margin: 0;
        font-size: 17px;
    }

    .assignment-body {
        padding: 20px;
    }

    .status {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        background: #e8efff;
        color: #3156a3;
    }

    .status-in_progress {
        background: #fff3cd;
        color: #856404;
    }

    .status-completed {
        background: #e8f7ed;
        color: #176b36;
    }

    .details-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 18px;
        margin-bottom: 22px;
    }

    .detail-label {
        color: #718096;
        font-size: 12px;
        margin-bottom: 6px;
    }

    .detail-value {
        font-size: 14px;
        font-weight: 600;
    }

    .section-title {
        font-size: 15px;
        margin: 23px 0 12px;
    }

    .item-card {
        border: 1px solid #edf0f4;
        border-radius: 7px;
        padding: 15px;
        margin-bottom: 12px;
    }

    .item-card h4 {
        margin: 0 0 9px;
        font-size: 14px;
    }

    .item-card p {
        margin: 6px 0;
        font-size: 13px;
        color: #64748b;
        line-height: 1.5;
    }

    .material-card {
        border: 1px solid #e5eaf0;
        background: #fbfcfd;
        border-radius: 7px;
        padding: 16px;
        margin-bottom: 13px;
    }

    .material-card h4 {
        margin: 0 0 10px;
        font-size: 14px;
    }

    .material-card p {
        margin: 6px 0;
        font-size: 13px;
        color: #64748b;
    }

    .form-group {
        margin: 14px 0;
    }

    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .form-control {
        width: 100%;
        padding: 10px 11px;
        border: 1px solid #dce2e9;
        border-radius: 6px;
        font-family: Arial, sans-serif;
        font-size: 13px;
    }

    .form-control:focus {
        outline: none;
        border-color: #bd9145;
    }

    .btn {
        display: inline-block;
        border: none;
        padding: 10px 15px;
        border-radius: 5px;
        color: white;
        cursor: pointer;
        font-size: 13px;
    }

    .btn-primary {
        background: #1d4ed8;
    }

    .btn-success {
        background: #198754;
    }

    .btn:hover {
        opacity: .9;
    }

    .empty-state {
        background: white;
        border: 1px solid #e5eaf0;
        padding: 45px 20px;
        text-align: center;
        border-radius: 9px;
    }

    .empty-state h3 {
        margin-top: 0;
    }

    .pagination {
        margin: 25px 0;
    }

    @media (max-width: 600px) {
        .assignment-header {
            align-items: flex-start;
        }

        .assignment-body {
            padding: 16px;
        }
    }
</style>
@endpush

@section('content')

<div class="page-heading">
    <h2>Welcome, {{ $craftsman->name }}</h2>
    <p class="muted">
        View your production assignments, update progress and record material consumption.
    </p>
</div>

<div class="summary-card">
    <h3>My Production Assignments</h3>
    <strong>{{ $schedules->total() }}</strong>
    <p class="muted">Production schedules assigned to your account.</p>
</div>

@if ($schedules->isEmpty())

    <div class="empty-state">
        <h3>No Production Assignments</h3>
        <p class="muted">
            You currently have no production assignments.
        </p>
    </div>

@else

    @foreach ($schedules as $schedule)

        <section class="assignment-card">

            <div class="assignment-header">
                <div>
                    <h3>Order: {{ $schedule->order->order_number }}</h3>
                    <p class="muted" style="margin:7px 0 0;">
                        Client:
                        {{ $schedule->order->client->user->name ?? 'N/A' }}
                    </p>
                </div>

                <span class="status status-{{ $schedule->status }}">
                    {{ ucwords(str_replace('_', ' ', $schedule->status)) }}
                </span>
            </div>

            <div class="assignment-body">

                <div class="details-grid">

                    <div>
                        <div class="detail-label">Scheduled Start</div>
                        <div class="detail-value">
                            {{ $schedule->scheduled_start->format('d M Y, H:i') }}
                        </div>
                    </div>

                    <div>
                        <div class="detail-label">Expected Completion</div>
                        <div class="detail-value">
                            {{ $schedule->scheduled_end->format('d M Y, H:i') }}
                        </div>
                    </div>

                    <div>
                        <div class="detail-label">Schedule Status</div>
                        <div class="detail-value">
                            {{ ucfirst(str_replace('_', ' ', $schedule->status)) }}
                        </div>
                    </div>

                </div>

                @if ($schedule->status === 'scheduled')

                    <form method="POST"
                          action="{{ route('craftsman.schedules.update-status', $schedule) }}">

                        @csrf
                        @method('PATCH')

                        <input type="hidden" name="status" value="in_progress">

                        <button type="submit" class="btn btn-primary">
                            Start Production
                        </button>

                    </form>

                @elseif ($schedule->status === 'in_progress')

                    <form method="POST"
                          action="{{ route('craftsman.schedules.update-status', $schedule) }}">

                        @csrf
                        @method('PATCH')

                        <input type="hidden" name="status" value="completed">

                        <button type="submit" class="btn btn-success">
                            Complete Production
                        </button>

                    </form>

                @elseif ($schedule->status === 'completed')

                    <p class="muted">
                        Production completed. Awaiting quality inspection.
                    </p>

                @endif

                <h4 class="section-title">Order Items</h4>

                @forelse ($schedule->order->items as $item)

                    <div class="item-card">
                        <h4>{{ $item->item_description }}</h4>

                        <p>
                            <strong>Product Line:</strong>
                            {{ $item->productLine->name }}
                        </p>

                        <p>
                            <strong>Quantity:</strong>
                            {{ $item->quantity }}
                        </p>

                        <p>
                            <strong>Specifications:</strong>
                            {{ $item->specifications ?: 'No additional specifications' }}
                        </p>
                    </div>

                @empty

                    <p class="muted">No order items recorded.</p>

                @endforelse

                <h4 class="section-title">Reserved Materials & Consumption</h4>

                @forelse ($schedule->order->materialAllocations as $allocation)

                    @php
                        $remaining = (float) $allocation->quantity_allocated
                            - (float) $allocation->quantity_consumed;
                    @endphp

                    <div class="material-card">

                        <h4>{{ $allocation->material->name }}</h4>

                        <p>
                            <strong>Allocated:</strong>
                            {{ $allocation->quantity_allocated }}
                            {{ $allocation->material->unit_of_measurement }}
                        </p>

                        <p>
                            <strong>Consumed:</strong>
                            {{ $allocation->quantity_consumed }}
                            {{ $allocation->material->unit_of_measurement }}
                        </p>

                        <p>
                            <strong>Remaining:</strong>
                            {{ number_format($remaining, 2) }}
                            {{ $allocation->material->unit_of_measurement }}
                        </p>

                        <p>
                            <strong>Status:</strong>
                            {{ ucfirst(str_replace('_', ' ', $allocation->status)) }}
                        </p>

                        @if (
                            $schedule->status === 'in_progress'
                            && in_array($allocation->status, ['reserved', 'partially_consumed'])
                            && $remaining > 0
                        )

                            <form method="POST"
                                  action="{{ route('craftsman.materials.consume', [$schedule, $allocation]) }}">

                                @csrf

                                <div class="form-group">
                                    <label>Quantity to consume</label>

                                    <input
                                        type="number"
                                        name="quantity"
                                        class="form-control"
                                        min="0.01"
                                        max="{{ $remaining }}"
                                        step="0.01"
                                        required
                                    >
                                </div>

                                <div class="form-group">
                                    <label>Notes (optional)</label>

                                    <textarea
                                        name="notes"
                                        rows="2"
                                        class="form-control"
                                    ></textarea>
                                </div>

                                <button type="submit" class="btn btn-primary">
                                    Record Material Consumption
                                </button>

                            </form>

                        @endif

                    </div>

                @empty

                    <p class="muted">No material allocations found.</p>

                @endforelse

            </div>

        </section>

    @endforeach

    <div class="pagination">
        {{ $schedules->links() }}
    </div>

@endif

@endsection
