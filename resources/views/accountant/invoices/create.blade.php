
@extends('layouts.accountant')

@section('title', 'Generate Invoice | Apex Furniture')

@section('page-heading', 'Generate Invoice')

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

    .panel {
        background: white;
        padding: 25px;
        border-radius: 9px;
        border: 1px solid #e9edf3;
        margin-bottom: 20px;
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

    .form-group {
        margin-bottom: 22px;
    }

    .form-group > label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        font-size: 14px;
    }

    input:not([type="radio"]), textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #d9deea;
        border-radius: 6px;
        font-size: 14px;
        font-family: inherit;
    }

    textarea {
        min-height: 100px;
        resize: vertical;
    }

    .hint {
        margin: 7px 0 12px;
        color: #737b8c;
        font-size: 13px;
    }

    .error {
        color: #b42318;
        font-size: 13px;
        margin-top: 6px;
    }

    .validation-panel {
        border: 1px solid #f2caca;
        background: #fff7f7;
        color: #b42318;
    }

    .validation-panel ul {
        margin-bottom: 0;
        padding-left: 22px;
    }

    .order-card {
        border: 1px solid #e2e7ef;
        border-radius: 8px;
        padding: 16px;
        margin-bottom: 12px;
        transition: border-color 0.2s, background 0.2s;
    }

    .order-card:has(input:checked) {
        border-color: #243b64;
        background: #f7f9fc;
    }

    .order-card label {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        cursor: pointer;
        margin: 0;
    }

    .order-card input {
        width: auto;
        margin-top: 4px;
        accent-color: #243b64;
    }

    .order-info {
        flex: 1;
        font-weight: normal;
        line-height: 1.8;
        font-size: 13px;
    }

    .order-info strong {
        color: #202534;
    }

    .empty {
        padding: 35px 20px;
        text-align: center;
        color: #737b8c;
    }

    .empty h3 {
        color: #243b64;
        margin-top: 0;
    }

    .actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .pagination {
        margin-top: 18px;
    }

    @media (max-width: 600px) {
        .panel {
            padding: 17px;
        }
    }
</style>
@endpush

@section('content')

<div class="page-intro">
    <p class="muted">
        Create an invoice for an eligible customer order.
    </p>
</div>

@if($errors->any())
    <div class="panel validation-panel">
        <strong>Please correct the following:</strong>

        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="panel">

    @if($orders->count() > 0)

        <form method="POST" action="{{ route('accountant.invoices.store') }}">
            @csrf

            <div class="form-group">
                <label>Select Order</label>

                <p class="hint">
                    Only eligible orders without an existing invoice are displayed.
                </p>

                @foreach($orders as $order)

                    <div class="order-card">
                        <label>
                            <input
                                type="radio"
                                name="order_id"
                                value="{{ $order->id }}"
                                required
                                @checked(old('order_id') == $order->id)
                            >

                            <div class="order-info">
                                <strong>{{ $order->order_number }}</strong><br>

                                Client:
                                {{ $order->client->user->name ?? $order->client->contact_person }}<br>

                                Order Date:
                                {{ $order->order_date->format('d M Y') }}<br>

                                Required Delivery:
                                {{ $order->required_delivery_date->format('d M Y') }}<br>

                                Order Status:
                                {{ ucwords(str_replace('_', ' ', $order->status)) }}<br>

                                <strong>
                                    Total: UGX {{ number_format((float) $order->total_amount) }}
                                </strong>
                            </div>
                        </label>
                    </div>

                @endforeach

                @error('order_id')
                    <div class="error">{{ $message }}</div>
                @enderror

                <div class="pagination">
                    {{ $orders->links() }}
                </div>
            </div>

            <div class="form-group">
                <label for="issue_date">Invoice Issue Date</label>

                <input
                    type="date"
                    id="issue_date"
                    name="issue_date"
                    value="{{ old('issue_date', now()->format('Y-m-d')) }}"
                    required
                >

                @error('issue_date')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="due_date">Payment Due Date</label>

                <input
                    type="date"
                    id="due_date"
                    name="due_date"
                    value="{{ old('due_date') }}"
                    min="{{ now()->format('Y-m-d') }}"
                    required
                >

                @error('due_date')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="notes">Invoice Notes (Optional)</label>

                <textarea
                    id="notes"
                    name="notes"
                    placeholder="Additional payment instructions or invoice notes..."
                >{{ old('notes') }}</textarea>

                @error('notes')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-primary">
                    Generate Invoice
                </button>

                <a href="{{ route('accountant.invoices.index') }}"
                   class="btn btn-secondary">
                    Cancel
                </a>
            </div>

        </form>

    @else

        <div class="empty">
            <h3>No Eligible Orders</h3>
            <p>There are currently no orders available for invoicing.</p>

            <a href="{{ route('accountant.invoices.index') }}"
               class="btn btn-secondary">
                Return to Invoices
            </a>
        </div>

    @endif

</div>

@endsection
