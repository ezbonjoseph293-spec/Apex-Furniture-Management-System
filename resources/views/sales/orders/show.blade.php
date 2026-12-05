
@extends('layouts.sales')

@section('title', 'Order Details | ' . $order->order_number)

@section('content')


<div class="page-heading">
    <div>
        <h1>Order Details</h1>
        <p class="muted">{{ $order->order_number }}</p>
    </div>

    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        @if($order->status === 'pending')
            <a href="{{ route('sales.orders.edit', $order) }}"
               class="btn btn-primary">
                Edit Order
            </a>
        @endif

        <a href="{{ route('sales.orders.index') }}" class="btn btn-secondary">
            Back to Orders
        </a>
    </div>
</div>


@if(count($availableStatuses) > 0)
    <div class="card">
        <h2>Update Order Status</h2>

        <p class="muted">
            Current status: <strong>{{ ucwords(str_replace('_', ' ', $order->status)) }}</strong>
        </p>

        <form action="{{ route('sales.orders.update-status', $order) }}"
              method="POST">
            @csrf
            @method('PATCH')

            <div class="form-group">
                <label for="status">New Status</label>

                <select name="status" id="status" required>
                    <option value="">Select next status</option>

                    @foreach($availableStatuses as $status)
                        <option value="{{ $status }}"
                            {{ old('status') === $status ? 'selected' : '' }}>
                            {{ ucwords(str_replace('_', ' ', $status)) }}
                        </option>
                    @endforeach
                </select>

                @error('status')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="reason">Reason / Notes (Optional)</label>

                <textarea name="reason"
                          id="reason"
                          rows="3"
                          maxlength="2000"
                          placeholder="Explain why this status is changing...">{{ old('reason') }}</textarea>

                @error('reason')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Update Status
            </button>
        </form>
    </div>
@endif




<div class="card">
    <div class="details-header">
        <div>
            <span class="muted">Order Number</span>
            <h2>{{ $order->order_number }}</h2>
        </div>

        <span class="status status-{{ $order->status }}">
            {{ ucfirst($order->status) }}
        </span>
    </div>

    <div class="details-grid">
        <div>
            <span class="detail-label">Client</span>
            <strong>{{ $order->client->user->name ?? $order->client->contact_person }}</strong>
        </div>

        <div>
            <span class="detail-label">Client Number</span>
            <strong>{{ $order->client->client_number }}</strong>
        </div>

        <div>
            <span class="detail-label">Company</span>
            <strong>{{ $order->client->company_name ?? 'Individual Client' }}</strong>
        </div>

        <div>
            <span class="detail-label">Phone</span>
            <strong>{{ $order->client->phone ?? 'Not provided' }}</strong>
        </div>

        <div>
            <span class="detail-label">Order Date</span>
            <strong>{{ $order->order_date->format('d M Y') }}</strong>
        </div>

        <div>
            <span class="detail-label">Required Delivery Date</span>
            <strong>{{ $order->required_delivery_date->format('d M Y') }}</strong>
        </div>

        <div>
            <span class="detail-label">Sales Manager</span>
            <strong>{{ $order->salesManager->name ?? 'N/A' }}</strong>
        </div>

        <div>
            <span class="detail-label">Date Registered</span>
            <strong>{{ $order->created_at->format('d M Y, h:i A') }}</strong>
        </div>
    </div>

    @if($order->notes)
        <div class="notes-section">
            <span class="detail-label">Order Notes</span>
            <p>{{ $order->notes }}</p>
        </div>
    @endif
</div>

{{-- Order Status History --}}
<div class="card">
    <h2>Order Status History</h2>

    @if($order->statusHistories->isNotEmpty())
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Date & Time</th>
                        <th>Previous Status</th>
                        <th>New Status</th>
                        <th>Changed By</th>
                        <th>Reason</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($order->statusHistories as $history)
                        <tr>
                            <td>
                                {{ $history->created_at->format('d M Y, h:i A') }}
                            </td>

                            <td>
                                {{ $history->old_status
                                    ? ucwords(str_replace('_', ' ', $history->old_status))
                                    : 'Initial Status' }}
                            </td>

                            <td>
                                <span class="status status-{{ $history->new_status }}">
                                    {{ ucwords(str_replace('_', ' ', $history->new_status)) }}
                                </span>
                            </td>

                            <td>
                                {{ $history->changedBy->name ?? 'Unknown' }}
                            </td>

                            <td>
                                {{ $history->reason ?: 'No reason provided' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="muted">No status history available for this order.</p>
    @endif
</div>



{{-- Order Revision History --}}
<div class="card">
    <h2>Order Revision History</h2>

    @if($order->orderRevisions->isNotEmpty())
        @foreach($order->orderRevisions as $revision)
            <div style="border: 1px solid #e5eaf0; border-radius: 8px; padding: 20px; margin-bottom: 20px;">

                <div style="margin-bottom: 18px;">
                    <strong>
                        Revision recorded:
                        {{ $revision->created_at->format('d M Y, h:i A') }}
                    </strong>

                    <p class="muted" style="margin: 6px 0;">
                        Changed by: {{ $revision->changedBy->name ?? 'Unknown' }}
                    </p>

                    <p style="margin: 6px 0;">
                        <strong>Reason:</strong>
                        {{ $revision->reason ?: 'No reason provided' }}
                    </p>
                </div>

                <div class="details-grid">

                    {{-- Previous Details --}}
                    <div>
                        <h3 style="margin-top: 0;">Previous Details</h3>

                        <p>
                            <strong>Order Total:</strong><br>
                            UGX {{ number_format((float) ($revision->old_values['total_amount'] ?? 0), 2) }}
                        </p>

                        @foreach($revision->old_values['items'] ?? [] as $item)
                            <div style="border-top: 1px solid #e5eaf0; padding: 12px 0;">
                                <strong>{{ $item['item_description'] }}</strong>

                                <p class="muted">
                                    Quantity: {{ $item['quantity'] }}<br>
                                    Unit Price: UGX {{ number_format((float) $item['unit_price'], 2) }}<br>
                                    Line Total: UGX {{ number_format((float) $item['line_total'], 2) }}
                                </p>

                                <p>
                                    {{ $item['specifications'] ?: 'No specifications provided' }}
                                </p>
                            </div>
                        @endforeach
                    </div>

                    {{-- Updated Details --}}
                    <div>
                        <h3 style="margin-top: 0;">Updated Details</h3>

                        <p>
                            <strong>Order Total:</strong><br>
                            UGX {{ number_format((float) ($revision->new_values['total_amount'] ?? 0), 2) }}
                        </p>

                        @foreach($revision->new_values['items'] ?? [] as $item)
                            <div style="border-top: 1px solid #e5eaf0; padding: 12px 0;">
                                <strong>{{ $item['item_description'] }}</strong>

                                <p class="muted">
                                    Quantity: {{ $item['quantity'] }}<br>
                                    Unit Price: UGX {{ number_format((float) $item['unit_price'], 2) }}<br>
                                    Line Total: UGX {{ number_format((float) $item['line_total'], 2) }}
                                </p>

                                <p>
                                    {{ $item['specifications'] ?: 'No specifications provided' }}
                                </p>
                            </div>
                        @endforeach
                    </div>

                </div>
            </div>
        @endforeach
    @else
        <p class="muted">No revisions have been recorded for this order.</p>
    @endif
</div>




<div class="card">
    <h2>Ordered Products</h2>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Product Line</th>
                    <th>Description</th>
                    <th>Specifications</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Line Total</th>
                </tr>
            </thead>

            <tbody>
                @foreach($order->items as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>
                            {{ $item->productLine->name ?? 'N/A' }}
                            <br>
                            <span class="muted">
                                {{ $item->productLine->category->name ?? '' }}
                            </span>
                        </td>

                        <td>{{ $item->item_description }}</td>

                        <td>
                            {{ $item->specifications ?: 'No specifications provided' }}
                        </td>

                        <td>{{ $item->quantity }}</td>

                        <td>
                            UGX {{ number_format((float) $item->unit_price, 2) }}
                        </td>

                        <td>
                            <strong>
                                UGX {{ number_format((float) $item->line_total, 2) }}
                            </strong>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="total-section">
        <span>Order Total</span>
        <strong>
            UGX {{ number_format((float) $order->total_amount, 2) }}
        </strong>
    </div>
</div>

@if($order->productionSchedules->isNotEmpty())
    <div class="card">
        <h2>Production Schedules</h2>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Scheduled Start</th>
                        <th>Scheduled End</th>
                        <th>Status</th>
                        <th>Notes</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($order->productionSchedules as $schedule)
                        <tr>
                            <td>{{ $schedule->scheduled_start->format('d M Y, h:i A') }}</td>
                            <td>{{ $schedule->scheduled_end->format('d M Y, h:i A') }}</td>
                            <td>{{ ucfirst($schedule->status) }}</td>
                            <td>{{ $schedule->notes ?: 'N/A' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

<style>
    .details-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding-bottom: 20px;
        border-bottom: 1px solid #e5eaf0;
        margin-bottom: 24px;
    }

    .details-header h2 {
        margin: 6px 0 0;
        font-size: 21px;
    }

    .details-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 25px;
    }

    .detail-label {
        display: block;
        color: #718096;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .details-grid strong {
        display: block;
        color: #26364a;
        font-size: 14px;
    }

    .notes-section {
        border-top: 1px solid #e5eaf0;
        margin-top: 25px;
        padding-top: 20px;
    }

    .notes-section p {
        margin: 0;
        white-space: pre-line;
    }

    .total-section {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 30px;
        border-top: 1px solid #e5eaf0;
        padding-top: 20px;
        margin-top: 20px;
        font-weight: 600;
    }

    .total-section strong {
        color: #a67c32;
        font-size: 21px;
    }

    @media (max-width: 650px) {
        .details-grid {
            grid-template-columns: 1fr;
            gap: 18px;
        }

        .details-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .total-section {
            justify-content: space-between;
            gap: 10px;
        }
    }
</style>

@endsection
