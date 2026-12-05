
@extends('layouts.admin')

@section('title', 'Register Material | Apex Furniture')

@section('content')

<div class="page-heading">
    <div>
        <h1>Register Material</h1>
        <p class="muted">Add a new raw material or resource to company inventory.</p>
    </div>

    <a href="{{ route('admin.materials.index') }}" class="btn btn-secondary">
        Back to Materials
    </a>
</div>

<div class="card">

    <form method="POST" action="{{ route('admin.materials.store') }}">
        @csrf

        <h3>Material Information</h3>

        <div class="form-grid">

            <label>
                Material Name *
                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="e.g. Mahogany Timber"
                    required
                >
                @error('name')
                    <small class="error">{{ $message }}</small>
                @enderror
            </label>

            <label>
                Category *
                <select name="category" required>
                    <option value="">Select Category</option>

                    @foreach(['Timber', 'Fabric', 'Metal', 'Glass', 'Hardware', 'Foam', 'Paint and Finishes', 'Adhesives', 'Other'] as $category)
                        <option value="{{ $category }}" {{ old('category') === $category ? 'selected' : '' }}>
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
                    <option value="">Select Unit</option>

                    @foreach(['Pieces', 'Metres', 'Square Metres', 'Cubic Metres', 'Sheets', 'Kilograms', 'Litres', 'Rolls', 'Boxes', 'Sets'] as $unit)
                        <option value="{{ $unit }}" {{ old('unit_of_measurement') === $unit ? 'selected' : '' }}>
                            {{ $unit }}
                        </option>
                    @endforeach
                </select>
                @error('unit_of_measurement')
                    <small class="error">{{ $message }}</small>
                @enderror
            </label>

        </div>

        <h3 style="margin-top:28px;">Initial Stock Information</h3>

        <div class="form-grid">

            <label>
                Initial Quantity *
                <input
                    type="number"
                    name="quantity_in_stock"
                    value="{{ old('quantity_in_stock', 0) }}"
                    min="0"
                    step="0.01"
                    required
                >
                @error('quantity_in_stock')
                    <small class="error">{{ $message }}</small>
                @enderror
            </label>

            <label>
                Minimum Stock Level *
                <input
                    type="number"
                    name="minimum_stock_level"
                    value="{{ old('minimum_stock_level', 0) }}"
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
                    value="{{ old('unit_cost') }}"
                    min="0"
                    step="0.01"
                    placeholder="e.g. 150000"
                    required
                >
                @error('unit_cost')
                    <small class="error">{{ $message }}</small>
                @enderror
            </label>

        </div>

        <h3 style="margin-top:28px;">Supplier Information</h3>

        <div class="form-grid">

            <label>
                Supplier Name
                <input
                    type="text"
                    name="supplier_name"
                    value="{{ old('supplier_name') }}"
                    placeholder="Supplier or company name"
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
                    value="{{ old('supplier_contact') }}"
                    placeholder="Phone number or email"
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
                placeholder="Additional material details..."
            >{{ old('description') }}</textarea>

            @error('description')
                <small class="error">{{ $message }}</small>
            @enderror
        </label>

        <div style="margin-top:26px; display:flex; gap:10px; flex-wrap:wrap;">

            <button type="submit" class="btn btn-primary">
                Register Material
            </button>

            <a href="{{ route('admin.materials.index') }}" class="btn btn-secondary">
                Cancel
            </a>

        </div>

    </form>

</div>

@endsection
