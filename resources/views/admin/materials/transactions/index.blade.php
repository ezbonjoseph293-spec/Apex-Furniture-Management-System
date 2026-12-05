
@extends('layouts.admin')

@section('title', 'Material Transaction History')

@section('content')

<div class="page-heading">
    <div>
        <h1>Stock Transaction History</h1>
        <p>Review all stock movements recorded for this material.</p>
    </div>

    <div class="actions">
        <a href="{{ route('admin.materials.index') }}" class="btn btn-secondary">
            Back to Materials
        </a>

        <a href="{{ route('admin.materials.transactions.create', $material) }}" class="btn btn-primary">
            Record Stock Movement
        </a>
    </div>
</div>

<div class="card">
    <h3>{{ $material->name }}</h3>

    <div class="form-grid">
        <div>
            <p><strong>Material Code</strong></p>
            <p>{{ $material->material_code }}</p>
        </div>

        <div>
            <p><strong>Category</strong></p>
            <p>{{ $material->category }}</p>
        </div>

        <div>
            <p><strong>Current Stock</strong></p>
            <p>{{ number_format((float) $material->quantity_in_stock, 2) }}
                {{ $material->unit_of_measurement }}
            </p>
        </div>

        <div>
            <p><strong>Minimum Stock Level</strong></p>
            <p>{{ number_format((float) $material->minimum_stock_level, 2) }}
                {{ $material->unit_of_measurement }}
            </p>
        </div>
    </div>
</div>

<div class="card">
    <form method="GET"
          action="{{ route('admin.materials.transactions.index', $material) }}"
          class="actions">

        <div>
            <label for="type">Transaction Type</label>
            <select name="type" id="type">
                <option value="">All Transactions</option>
                <option value="stock_in" {{ request('type') === 'stock_in' ? 'selected' : '' }}>
                    Stock In
                </option>
                <option value="stock_out" {{ request('type') === 'stock_out' ? 'selected' : '' }}>
                    Stock Out
                </option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Filter</button>

        <a href="{{ route('admin.materials.transactions.index', $material) }}"
           class="btn btn-secondary">
            Reset
        </a>
    </form>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Transaction</th>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Quantity</th>
                    <th>Previous Stock</th>
                    <th>New Stock</th>
                    <th>Reason</th>
                    <th>Recorded By</th>
                </tr>
            </thead>

            <tbody>
                @forelse($transactions as $transaction)
                    <tr>
                        <td>
                            <strong>{{ $transaction->transaction_number }}</strong>
                        </td>

                        <td>
                            {{ $transaction->created_at->format('d M Y') }}
                            <br>
                            <small>{{ $transaction->created_at->format('h:i A') }}</small>
                        </td>

                        <td>
                            @if($transaction->transaction_type === 'stock_in')
                                <span class="status status-active">Stock In</span>
                            @else
                                <span class="status status-inactive">Stock Out</span>
                            @endif
                        </td>

                        <td>
                            {{ number_format((float) $transaction->quantity, 2) }}
                            {{ $material->unit_of_measurement }}
                        </td>

                        <td>
                            {{ number_format((float) $transaction->previous_quantity, 2) }}
                        </td>

                        <td>
                            <strong>
                                {{ number_format((float) $transaction->new_quantity, 2) }}
                            </strong>
                        </td>

                        <td>
                            {{ $transaction->reason }}

                            @if($transaction->notes)
                                <br>
                                <small>{{ $transaction->notes }}</small>
                            @endif
                        </td>

                        <td>
                            {{ $transaction->user?->name ?? 'Unknown User' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 30px;">
                            No stock transactions have been recorded for this material yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 20px;">
        {{ $transactions->links() }}
    </div>
</div>

@endsection
