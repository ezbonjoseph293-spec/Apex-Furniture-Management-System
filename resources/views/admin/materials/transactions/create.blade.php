
@extends('layouts.admin')

@section('title', 'Record Stock Movement')

@section('content')

<div class="page-heading">
    <div>
        <h1>Record Stock Movement</h1>
        <p>Register a stock addition or deduction.</p>
    </div>

    <a href="{{ route('admin.materials.transactions.index', $material) }}"
       class="btn btn-secondary">
        Back to Transaction History
    </a>
</div>

<div class="card">
    <h3>Material Information</h3>

    <div class="form-grid">
        <div>
            <label>Material</label>
            <p><strong>{{ $material->name }}</strong></p>
        </div>

        <div>
            <label>Material Code</label>
            <p>{{ $material->material_code }}</p>
        </div>

        <div>
            <label>Current Stock</label>
            <p>
                <strong>
                    {{ number_format((float) $material->quantity_in_stock, 2) }}
                    {{ $material->unit_of_measurement }}
                </strong>
            </p>
        </div>

        <div>
            <label>Minimum Stock Level</label>
            <p>
                {{ number_format((float) $material->minimum_stock_level, 2) }}
                {{ $material->unit_of_measurement }}
            </p>
        </div>
    </div>
</div>

<div class="card">
    <form method="POST"
          action="{{ route('admin.materials.transactions.store', $material) }}">

        @csrf

        <div class="form-grid">

            <div>
                <label for="transaction_type">Transaction Type *</label>

                <select name="transaction_type" id="transaction_type" required>
                    <option value="">Select transaction type</option>

                    <option value="stock_in"
                        {{ old('transaction_type') === 'stock_in' ? 'selected' : '' }}>
                        Stock In — Add Material
                    </option>

                    <option value="stock_out"
                        {{ old('transaction_type') === 'stock_out' ? 'selected' : '' }}>
                        Stock Out — Deduct Material
                    </option>
                </select>

                @error('transaction_type')
                    <small style="color: #dc2626;">{{ $message }}</small>
                @enderror
            </div>

            <div>
                <label for="quantity">Quantity *</label>

                <input type="number"
                       name="quantity"
                       id="quantity"
                       value="{{ old('quantity') }}"
                       min="0.01"
                       step="0.01"
                       placeholder="Enter quantity"
                       required>

                @error('quantity')
                    <small style="color: #dc2626;">{{ $message }}</small>
                @enderror
            </div>

            <div>
                <label for="reason">Reason for Transaction *</label>

                <select name="reason" id="reason" required>
                    <option value="">Select reason</option>

                    <option value="Purchase from supplier" {{ old('reason') === 'Purchase from supplier' ? 'selected' : '' }}>
                        Purchase from Supplier
                    </option>

                    <option value="New stock delivery" {{ old('reason') === 'New stock delivery' ? 'selected' : '' }}>
                        New Stock Delivery
                    </option>

                    <option value="Production usage" {{ old('reason') === 'Production usage' ? 'selected' : '' }}>
                        Production Usage
                    </option>

                    <option value="Damaged materials" {{ old('reason') === 'Damaged materials' ? 'selected' : '' }}>
                        Damaged Materials
                    </option>

                    <option value="Stock correction" {{ old('reason') === 'Stock correction' ? 'selected' : '' }}>
                        Stock Correction
                    </option>

                    <option value="Other" {{ old('reason') === 'Other' ? 'selected' : '' }}>
                        Other
                    </option>
                </select>

                @error('reason')
                    <small style="color: #dc2626;">{{ $message }}</small>
                @enderror
            </div>

            <div>
                <label for="notes">Additional Notes</label>

                <textarea name="notes"
                          id="notes"
                          rows="4"
                          placeholder="Optional transaction details">{{ old('notes') }}</textarea>

                @error('notes')
                    <small style="color: #dc2626;">{{ $message }}</small>
                @enderror
            </div>

        </div>

        <div class="actions" style="margin-top: 25px;">
            <button type="submit" class="btn btn-primary">
                Record Stock Movement
            </button>

            <a href="{{ route('admin.materials.transactions.index', $material) }}"
               class="btn btn-secondary">
                Cancel
            </a>
        </div>

    </form>
</div>

@endsection
