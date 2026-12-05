
@extends('layouts.admin')

@section('title', 'Edit Material | Apex Furniture')

@section('content')

<div class="page-heading">
    <div>
        <h1>Edit Material</h1>
        <p class="muted">Update material details, supplier information and stock thresholds.</p>
    </div>

    <a href="{{ route('admin.materials.index') }}" class="btn btn-secondary">
        Back to Materials
    </a>
</div>

<div class="card">

    <div style="margin-bottom:24px; padding:16px; background:#f3f4f6; border-radius:8px;">
        <strong>Material Reference:</strong>
        {{ $material->material_code }}
        <br>
        <span class="muted">
            Current Stock:
            {{ number_format((float) $material->quantity_in_stock, 2) }}
            {{ $material->unit_of_measurement }}
        </span>
    </div>

    <form method="POST" action="{{ route('admin.materials.update', $material) }}">
        @csrf
        @method('PUT')

        <h3>Material Information</h3>

        <div class="form-grid">

            <label>
                Material Name *
                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $material->name) }}"
                    required
                >
                @error('name')
                    <small class="error">{{ $message }}</small>
                @enderror
            </label>

            <label>
                Category *
                <select name="category" required>
                    @foreach(['Timber', 'Fabric', 'Metal', 'Glass', 'Hardware', 'Foam', 'Paint and Finishes', 'Adhesives', 'Other'] as $category)
                        <option
                            value="{{ $category }}"
                            {{ old('category', $material->category) === $category ? 'selected' : '' }}
                        >
                            {{ $category }}
                        </option>
                    @endforeach
                </select>
                @error('category')
                    <small class="error">{{ $message }}</small>
                @enderror
            </label>

            <label>
                Unit of Measurement *
                <select name="unit_of_measurement" required>
                    @foreach(['Pieces', 'Metres', 'Square Metres', 'Cubic Metres', 'Sheets', 'Kilograms', 'Litres', 'Rolls', 'Boxes', 'Sets'] as $unit)
                        <option
                            value="{{ $unit }}"
                            {{ old('unit_of_measurement', $material->unit_of_measurement) === $unit ? 'selected' : '' }}
                        >
                            {{ $unit }}
                        </option>
                    @endforeach
                </select>
                @error('unit_of_measurement')
                    <small class="error">{{ $message }}</small>
                @enderror
            </label>

        </div>

        <h3 style="margin-top:28px;">Stock Settings</h3>

        <div class="form-grid">

            <label>
                Minimum Stock Level *
                <input
                    type="number"
                    name="minimum_stock_level"
                    value="{{ old('minimum_stock_level', $material->minimum_stock_level) }}"
                    min="0"
                    step="0.01"
                    required
                >
                @error('minimum_stock_level')
                    <small class="error">{{ $message }}</small>
                @enderror
            </label>

            <label>
                Unit Cost (UGX) *
                <input
                    type="number"
                    name="unit_cost"
                    value="{{ old('unit_cost', $material->unit_cost) }}"
                    min="0"
                    step="0.01"
                    required
                >
                @error('unit_cost')
                    <small class="error">{{ $message }}</small>
                @enderror
            </label>

        </div>

        <p class="muted" style="margin-top:12px;">
            Current stock quantity is managed separately through stock transactions to maintain an accurate inventory history.
        </p>

        <h3 style="margin-top:28px;">Supplier Information</h3>

        <div class="form-grid">

            <label>
                Supplier Name
                <input
                    type="text"
                    name="supplier_name"
                    value="{{ old('supplier_name', $material->supplier_name) }}"
                >
                @error('supplier_name')
                    <small class="error">{{ $message }}</small>
                @enderror
            </label>

            <label>
                Supplier Contact
                <input
                    type="text"
                    name="supplier_contact"
                    value="{{ old('supplier_contact', $material->supplier_contact) }}"
                >
                @error('supplier_contact')
                    <small class="error">{{ $message }}</small>
                @enderror
            </label>

        </div>

        <label style="display:block; margin-top:20px;">
            Description
            <textarea
                name="description"
                rows="4"
            >{{ old('description', $material->description) }}</textarea>

            @error('description')
                <small class="error">{{ $message }}</small>
            @enderror
        </label>

        <div style="margin-top:26px; display:flex; gap:10px; flex-wrap:wrap;">

            <button type="submit" class="btn btn-primary">
                Update Material
            </button>

            <a href="{{ route('admin.materials.index') }}" class="btn btn-secondary">
                Cancel
            </a>

        </div>

    </form>

</div>

@endsection
