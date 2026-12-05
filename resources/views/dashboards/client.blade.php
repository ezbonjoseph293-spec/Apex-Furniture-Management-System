
@extends('layouts.client')

@section('title', 'Client Dashboard | Apex Furniture')
@section('page-title', 'My Dashboard')

@push('styles')
<style>
    .container {
        max-width: 1250px;
        margin: 0 auto;
    }

    .heading {
        margin-bottom: 25px;
    }

    .heading h2 {
        margin: 0 0 8px;
        font-size: 25px;
    }

    .muted {
        color: #718096;
        font-size: 13px;
    }

    .alert {
        padding: 13px 16px;
        border-radius: 6px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .success {
        background: #e8f7ed;
        color: #176b36;
    }

    .error {
        background: #fdecec;
        color: #a42626;
    }

    .summary {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 18px;
        margin-bottom: 30px;
    }

    .summary-card {
        background: white;
        border: 1px solid #e5eaf0;
        border-radius: 9px;
        padding: 22px;
    }

    .summary-card p {
        margin: 0 0 10px;
        color: #718096;
        font-size: 13px;
    }

    .summary-card strong {
        font-size: 27px;
    }

    .financial-section {
        margin-bottom: 35px;
    }

    .financial-summary {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 18px;
        margin-bottom: 25px;
    }

    .financial-card {
        background: white;
        border: 1px solid #e5eaf0;
        border-radius: 9px;
        padding: 22px;
    }

    .financial-card p {
        margin: 0 0 10px;
        color: #718096;
        font-size: 13px;
    }

    .financial-card strong {
        font-size: 23px;
        overflow-wrap: anywhere;
    }

    .financial-panel {
        background: white;
        border: 1px solid #e5eaf0;
        border-radius: 9px;
        padding: 22px;
        margin-bottom: 20px;
    }

    .financial-panel h3 {
        margin: 0 0 18px;
        font-size: 17px;
    }

    .invoice-card {
        border: 1px solid #edf0f4;
        border-radius: 7px;
        padding: 18px;
        margin-bottom: 15px;
    }

    .invoice-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 15px;
    }

    .invoice-header h4 {
        margin: 0;
    }

    .invoice-status {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        background: #e8efff;
        color: #3156a3;
        font-size: 11px;
        font-weight: bold;
    }

    .invoice-details {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 16px;
        margin-bottom: 15px;
    }

    .invoice-details p {
        margin: 5px 0 0;
        font-weight: 600;
        font-size: 14px;
    }

    .payment-table-wrapper {
        overflow-x: auto;
    }

    .payment-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 600px;
    }

    .payment-table th,
    .payment-table td {
        padding: 13px 12px;
        text-align: left;
        border-bottom: 1px solid #edf0f4;
        font-size: 13px;
    }

    .payment-table th {
        color: #718096;
        font-weight: 600;
        background: #f8fafc;
    }

    .receipt-link {
        display: inline-block;
        color: #1d4ed8;
        font-weight: 600;
        text-decoration: none;
    }

    .receipt-link:hover {
        text-decoration: underline;
    }

    .financial-empty {
        color: #718096;
        font-size: 13px;
        padding: 15px 0;
    }

    .order-card {
        background: white;
        border: 1px solid #e5eaf0;
        border-radius: 9px;
        margin-bottom: 25px;
        overflow: hidden;
    }

    .order-header {
        padding: 20px;
        border-bottom: 1px solid #edf0f4;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .order-header h3 {
        margin: 0 0 7px;
        font-size: 17px;
    }

    .status {
        background: #e8efff;
        color: #3156a3;
        padding: 7px 11px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
    }

    .order-body {
        padding: 20px;
    }

    .details-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 18px;
        margin-bottom: 25px;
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
        margin: 25px 0 13px;
    }

    .item,
    .design-card {
        border: 1px solid #edf0f4;
        border-radius: 7px;
        padding: 16px;
        margin-bottom: 12px;
    }

    .item h4,
    .design-card h4 {
        margin: 0 0 10px;
    }

    .item p,
    .design-card p {
        font-size: 13px;
        color: #64748b;
        margin: 7px 0;
    }

    .design-status {
        display: inline-block;
        background: #f1f5f9;
        color: #475569;
        border-radius: 20px;
        padding: 5px 9px;
        font-size: 11px;
        font-weight: bold;
    }

    .design-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 15px;
    }

    .button {
        display: inline-block;
        border: none;
        border-radius: 5px;
        padding: 10px 14px;
        color: white;
        text-decoration: none;
        cursor: pointer;
        font-size: 13px;
    }

    .button-primary {
        background: #1d4ed8;
    }

    .button-success {
        background: #198754;
    }

    .button-danger {
        background: #dc3545;
    }

    textarea {
        width: 100%;
        padding: 11px;
        border: 1px solid #dce2e9;
        border-radius: 5px;
        resize: vertical;
        font-family: inherit;
        margin-top: 10px;
    }

    .review-form {
        border-top: 1px solid #edf0f4;
        padding-top: 15px;
        margin-top: 15px;
    }

    .empty-state {
        background: white;
        border: 1px solid #e5eaf0;
        border-radius: 9px;
        padding: 45px 20px;
        text-align: center;
    }

    .pagination {
        margin: 25px 0;
    }

    @media (max-width: 600px) {
        .financial-panel {
            padding: 16px;
        }

        .order-body {
            padding: 16px;
        }

        .order-header {
            padding: 16px;
        }

        .heading h2 {
            font-size: 22px;
        }
    }
</style>
@endpush

@section('content')

<div class="container">

    <div class="heading">
        <h2>Welcome, {{ $client->user->name }}</h2>
        <p class="muted">
            Track your furniture orders, review designs and monitor project progress.
        </p>
    </div>

    @if(session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert error">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="summary">

        <div class="summary-card">
            <p>Total Orders</p>
            <strong>{{ $client->orders()->count() }}</strong>
        </div>

        <div class="summary-card">
            <p>Orders Awaiting Design Approval</p>
            <strong>
                {{ $client->orders()->where('status', 'design')->count() }}
            </strong>
        </div>

        <div class="summary-card">
            <p>Completed Orders</p>
            <strong>
                {{ $client->orders()->where('status', 'completed')->count() }}
            </strong>
        </div>

    </div>

    <!-- Financial Overview -->
    <section class="financial-section">

        <h2 class="section-title">My Financial Overview</h2>

        <div class="financial-summary">

            <div class="financial-card">
                <p>Total Invoiced</p>
                <strong>
                    UGX {{ number_format($totalInvoiced) }}
                </strong>
            </div>

            <div class="financial-card">
                <p>Total Paid</p>
                <strong style="color:#198754;">
                    UGX {{ number_format($totalReceived) }}
                </strong>
            </div>

            <div class="financial-card">
                <p>Outstanding Balance</p>
                <strong style="color:#dc3545;">
                    UGX {{ number_format($outstandingBalance) }}
                </strong>
            </div>

        </div>

        <!-- Invoice History -->
        <div class="financial-panel">

            <h3>My Invoices</h3>

            @forelse($invoices as $invoice)

                <div class="invoice-card">

                    <div class="invoice-header">

                        <div>
                            <h4>{{ $invoice->invoice_number }}</h4>

                            <span class="muted">
                                Order: {{ $invoice->order->order_number ?? 'N/A' }}
                            </span>
                        </div>

                        <span class="invoice-status">
                            {{ strtoupper(str_replace('_', ' ', $invoice->status)) }}
                        </span>

                    </div>

                    <div class="invoice-details">

                        <div>
                            <span class="detail-label">Invoice Date</span>
                            <p>
                                {{ $invoice->issue_date?->format('d M Y') ?? 'N/A' }}
                            </p>
                        </div>

                        <div>
                            <span class="detail-label">Due Date</span>
                            <p>
                                {{ $invoice->due_date?->format('d M Y') ?? 'N/A' }}
                            </p>
                        </div>

                        <div>
                            <span class="detail-label">Invoice Amount</span>
                            <p>
                                UGX {{ number_format((float) $invoice->total_amount) }}
                            </p>
                        </div>

                        <div>
                            <span class="detail-label">Amount Paid</span>
                            <p style="color:#198754;">
                                UGX {{ number_format((float) $invoice->amount_paid) }}
                            </p>
                        </div>

                        <div>
                            <span class="detail-label">Remaining Balance</span>
                            <p style="color:#dc3545;">
                                UGX {{ number_format((float) $invoice->balance) }}
                            </p>
                        </div>

                    </div>

                    <h4 class="section-title">Payments for This Invoice</h4>

                    @if($invoice->payments->isNotEmpty())

                        <div class="payment-table-wrapper">

                            <table class="payment-table">

                                <thead>
                                    <tr>
                                        <th>Payment Reference</th>
                                        <th>Date</th>
                                        <th>Method</th>
                                        <th>Amount</th>
                                        <th>Receipt</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @foreach($invoice->payments as $payment)

                                        <tr>
                                            <td>{{ $payment->payment_reference }}</td>

                                            <td>
                                                {{ $payment->payment_date?->format('d M Y') ?? 'N/A' }}
                                            </td>

                                            <td>
                                                {{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}
                                            </td>

                                            <td>
                                                UGX {{ number_format((float) $payment->amount) }}
                                            </td>

                                            <td>
                                                <a
                                                    href="{{ route('client.payments.receipt', $payment) }}"
                                                    target="_blank"
                                                    class="receipt-link"
                                                >
                                                    View Receipt
                                                </a>
                                            </td>
                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                    @else

                        <p class="financial-empty">
                            No payments have been recorded for this invoice yet.
                        </p>

                    @endif

                </div>

            @empty

                <p class="financial-empty">
                    You don't have any invoices yet.
                </p>

            @endforelse

        </div>

    </section>

    <h2 class="section-title">My Orders</h2>

    @forelse($orders as $order)

        <div class="order-card">

            <div class="order-header">

                <div>
                    <h3>{{ $order->order_number }}</h3>

                    <span class="muted">
                        Order Date:
                        {{ $order->order_date?->format('d M Y') ?? 'N/A' }}
                    </span>
                </div>

                <span class="status">
                    {{ ucwords(str_replace('_', ' ', $order->status)) }}
                </span>

            </div>

            <div class="order-body">

                <div class="details-grid">

                    <div>
                        <div class="detail-label">Required Delivery</div>
                        <div class="detail-value">
                            {{ $order->required_delivery_date?->format('d M Y') ?? 'N/A' }}
                        </div>
                    </div>

                    <div>
                        <div class="detail-label">Sales Manager</div>
                        <div class="detail-value">
                            {{ $order->salesManager?->name ?? 'N/A' }}
                        </div>
                    </div>

                    <div>
                        <div class="detail-label">Assigned Designer</div>
                        <div class="detail-value">
                            {{ $order->designer?->name ?? 'Not assigned' }}
                        </div>
                    </div>

                    <div>
                        <div class="detail-label">Order Total</div>
                        <div class="detail-value">
                            UGX {{ number_format((float) $order->total_amount) }}
                        </div>
                    </div>

                </div>

                <h4 class="section-title">Ordered Products</h4>

                @forelse($order->items as $item)

                    <div class="item">

                        <h4>{{ $item->productLine?->name ?? 'Product' }}</h4>

                        <p>
                            <strong>Quantity:</strong>
                            {{ $item->quantity }}
                        </p>

                        <p>
                            <strong>Description:</strong>
                            {{ $item->item_description ?: 'Not provided' }}
                        </p>

                        <p>
                            <strong>Specifications:</strong>
                            {{ $item->specifications ?: 'Not provided' }}
                        </p>

                    </div>

                @empty

                    <p class="muted">No product items recorded.</p>

                @endforelse

                <h4 class="section-title">Design Documents & Approval</h4>

                @forelse($order->designFiles as $designFile)

                    <div class="design-card">

                        <h4>
                            Design Revision {{ $designFile->revision_number }}
                        </h4>

                        <span class="design-status">
                            {{ strtoupper($designFile->status) }}
                        </span>

                        <p>
                            <strong>File:</strong>
                            {{ $designFile->original_name }}
                        </p>

                        <p>
                            <strong>Designer:</strong>
                            {{ $designFile->uploader?->name ?? 'Unknown' }}
                        </p>

                        <p>
                            <strong>Uploaded:</strong>
                            {{ $designFile->created_at?->format('d M Y, H:i') }}
                        </p>

                        @if($designFile->notes)
                            <p>
                                <strong>Designer Notes:</strong>
                                {{ $designFile->notes }}
                            </p>
                        @endif

                        @if($designFile->review_notes)
                            <p>
                                <strong>Client Feedback:</strong>
                                {{ $designFile->review_notes }}
                            </p>
                        @endif

                        <a
                            href="{{ asset('storage/' . $designFile->file_path) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="button button-primary"
                        >
                            View / Download Design
                        </a>

                        @if($designFile->status === 'submitted' && $order->status === 'design')

                            <form
                                method="POST"
                                action="{{ route('client.design-files.review', $designFile) }}"
                                class="review-form"
                            >

                                @csrf
                                @method('PATCH')

                                <label>
                                    <strong>Review Comments (Optional)</strong>
                                </label>

                                <textarea
                                    name="review_notes"
                                    rows="3"
                                    maxlength="2000"
                                    placeholder="Enter approval comments or requested design changes..."
                                ></textarea>

                                <div class="design-actions">

                                    <button
                                        type="submit"
                                        name="decision"
                                        value="approved"
                                        class="button button-success"
                                    >
                                        Approve Design
                                    </button>

                                    <button
                                        type="submit"
                                        name="decision"
                                        value="rejected"
                                        class="button button-danger"
                                    >
                                        Request Changes
                                    </button>

                                </div>

                            </form>

                        @elseif($designFile->status === 'approved')

                            <p style="color:#198754;font-weight:bold;">
                                Design approved by client.

                                @if($designFile->approved_at)
                                    <br>
                                    <small>
                                        {{ $designFile->approved_at->format('d M Y, H:i') }}
                                    </small>
                                @endif
                            </p>

                        @elseif($designFile->status === 'rejected')

                            <p style="color:#dc3545;font-weight:bold;">
                                Changes requested. Awaiting a revised design.
                            </p>

                        @endif

                    </div>

                @empty

                    <p class="muted">
                        No design documents have been submitted for this order yet.
                    </p>

                @endforelse

                <h4 class="section-title">Order Status History</h4>

                @forelse($order->statusHistories as $history)

                    <div class="item">

                        <p>
                            <strong>
                                {{ ucwords(str_replace('_', ' ', $history->old_status ?? 'New')) }}
                                →
                                {{ ucwords(str_replace('_', ' ', $history->new_status)) }}
                            </strong>
                        </p>

                        <p>
                            {{ $history->reason ?: 'Status updated.' }}
                        </p>

                        <p class="muted">
                            {{ $history->changedBy?->name ?? 'System' }}
                            ·
                            {{ $history->created_at?->format('d M Y, H:i') }}
                        </p>

                    </div>

                @empty

                    <p class="muted">No status history recorded.</p>

                @endforelse

            </div>

        </div>

    @empty

        <div class="empty-state">
            <h3>No Orders Yet</h3>
            <p class="muted">
                You have no orders associated with your account.
            </p>
        </div>

    @endforelse

    <div class="pagination">
        {{ $orders->links() }}
    </div>

</div>

@endsection
