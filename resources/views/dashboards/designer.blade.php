
@extends('layouts.designer')

@section('title', 'Designer Dashboard | Apex Furniture')

@section('page-heading', 'Designer Dashboard')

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
        border-radius: 9px;
        padding: 22px;
        margin-bottom: 28px;
        border: 1px solid #e5eaf0;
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

    .order-card {
        background: white;
        border: 1px solid #e5eaf0;
        border-radius: 9px;
        margin-bottom: 22px;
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
        display: inline-block;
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
        margin: 22px 0 12px;
    }

    .item {
        padding: 16px;
        border: 1px solid #edf0f4;
        border-radius: 7px;
        margin-bottom: 12px;
    }

    .item h4 {
        margin: 0 0 10px;
    }

    .item p {
        margin: 6px 0;
        font-size: 13px;
        color: #64748b;
        line-height: 1.5;
    }

    .revision {
        border-left: 3px solid #bd9145;
        padding: 12px 14px;
        margin-bottom: 12px;
        background: #f8fafc;
        font-size: 13px;
    }

    .revision p {
        margin: 7px 0;
        color: #64748b;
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

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: 600;
    }

    .form-control {
        width: 100%;
        padding: 11px;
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
        padding: 10px 16px;
        border-radius: 5px;
        color: white;
        cursor: pointer;
        font-size: 13px;
        text-decoration: none;
    }

    .btn-primary {
        background: #1d4ed8;
    }

    .btn-success {
        background: #198754;
    }

    .btn-primary:hover,
    .btn-success:hover {
        opacity: .9;
    }

    .document-link {
        display: inline-block;
        margin-top: 8px;
        color: #1d4ed8;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }

    .document-link:hover {
        text-decoration: underline;
    }

    .alert {
        padding: 13px 15px;
        border-radius: 6px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .alert-success {
        background: #e8f7ed;
        color: #176b36;
    }

    .alert-danger {
        background: #fdecec;
        color: #a42626;
    }

    .pagination {
        margin: 25px 0;
    }

    @media (max-width: 600px) {
        .order-header {
            align-items: flex-start;
        }

        .order-body {
            padding: 16px;
        }
    }
</style>
@endpush

@section('content')

<div class="page-heading">
    <h2>Welcome, {{ $designer->name }}</h2>
    <p class="muted">
        Review your assigned orders, client requirements and design revisions.
    </p>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        {{ $errors->first() }}
    </div>
@endif

<div class="summary-card">
    <h3>Assigned Orders</h3>
    <strong>{{ $orders->total() }}</strong>
    <p class="muted">Orders assigned to your account.</p>
</div>

<h2 class="section-title">My Assigned Orders</h2>

@forelse($orders as $order)

    <div class="order-card">

        <div class="order-header">
            <div>
                <h3>{{ $order->order_number }}</h3>
                <span class="muted">
                    Client: {{ $order->client?->user?->name ?? 'N/A' }}
                </span>
            </div>

            <span class="status">
                {{ ucwords(str_replace('_', ' ', $order->status)) }}
            </span>
        </div>

        <div class="order-body">

            <div class="details-grid">

                <div>
                    <div class="detail-label">Order Date</div>
                    <div class="detail-value">
                        {{ $order->order_date?->format('d M Y') ?? 'N/A' }}
                    </div>
                </div>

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
                    <div class="detail-label">Order Total</div>
                    <div class="detail-value">
                        UGX {{ number_format((float) $order->total_amount) }}
                    </div>
                </div>

            </div>

            <h4 class="section-title">Product Requirements</h4>

            @forelse($order->items as $item)

                <div class="item">
                    <h4>{{ $item->productLine?->name ?? 'Product' }}</h4>

                    <p>
                        <strong>Quantity:</strong>
                        {{ $item->quantity }}
                    </p>

                    <p>
                        <strong>Description:</strong>
                        {{ $item->item_description ?: 'No description provided.' }}
                    </p>

                    <p>
                        <strong>Specifications:</strong>
                        {{ $item->specifications ?: 'No additional specifications.' }}
                    </p>
                </div>

            @empty
                <p class="muted">No product items recorded.</p>
            @endforelse

            <h4 class="section-title">Order Revision History</h4>

            @forelse($order->orderRevisions as $revision)

                <div class="revision">
                    <strong>
                        Updated by: {{ $revision->changedBy?->name ?? 'Unknown' }}
                    </strong>

                    <p>
                        {{ $revision->reason ?: 'No revision reason provided.' }}
                    </p>

                    <span class="muted">
                        {{ $revision->created_at?->format('d M Y, H:i') }}
                    </span>
                </div>

            @empty
                <p class="muted">No revisions have been recorded for this order.</p>
            @endforelse

            <h4 class="section-title">Design Documents & Revisions</h4>

            <div class="item">

                <form method="POST"
                      action="{{ route('designer.design-files.store', $order) }}"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="form-group">
                        <label>Upload Blueprint / Design</label>

                        <input
                            type="file"
                            name="design_file"
                            class="form-control"
                            accept=".pdf,.jpg,.jpeg,.png,.webp"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Design Notes</label>

                        <textarea
                            name="notes"
                            rows="3"
                            maxlength="2000"
                            class="form-control"
                            placeholder="Describe this design revision..."
                        ></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Upload Design
                    </button>

                    <p class="muted">
                        Accepted formats: PDF, JPG, PNG and WEBP.
                        Maximum size: 20 MB.
                    </p>

                </form>

            </div>

            @forelse($order->designFiles as $designFile)

                <div class="item">

                    <h4>Design Revision {{ $designFile->revision_number }}</h4>

                    <p>
                        <strong>Status:</strong>
                        {{ ucfirst($designFile->status) }}
                    </p>

                    <p>
                        <strong>File:</strong>
                        {{ $designFile->original_name }}
                    </p>

                    <p>
                        <strong>Uploaded by:</strong>
                        {{ $designFile->uploader?->name ?? 'Unknown' }}
                    </p>

                    <p>
                        <strong>Uploaded:</strong>
                        {{ $designFile->created_at?->format('d M Y, H:i') }}
                    </p>

                    @if($designFile->notes)
                        <p>
                            <strong>Notes:</strong>
                            {{ $designFile->notes }}
                        </p>
                    @endif

                    <a
                        href="{{ asset('storage/' . $designFile->file_path) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="document-link"
                    >
                        View / Download Design
                    </a>

                    @if($designFile->status === 'draft')

                        <form
                            method="POST"
                            action="{{ route('designer.design-files.submit', $designFile) }}"
                            style="margin-top: 15px;"
                        >

                            @csrf
                            @method('PATCH')

                            <button type="submit" class="btn btn-success">
                                Submit for Client Review
                            </button>

                        </form>

                    @endif

                </div>

            @empty
                <p class="muted">
                    No design documents uploaded for this order yet.
                </p>
            @endforelse

        </div>

    </div>

@empty

    <div class="empty-state">
        <h3>No Assigned Orders</h3>
        <p class="muted">
            You currently have no orders assigned to you.
            Contact the Administrator if you are expecting an assignment.
        </p>
    </div>

@endforelse

<div class="pagination">
    {{ $orders->links() }}
</div>

@endsection
