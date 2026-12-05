
@extends('layouts.admin')

@section('title', 'Materials | Apex Furniture')

@section('content')

<div class="page-heading">
    <div>
        <h1>Inventory Materials</h1>
        <p class="muted">Monitor material quantities, costs, suppliers and stock levels.</p>
    </div>

    <a href="{{ route('admin.materials.create') }}" class="btn btn-primary">
        + Register Material
    </a>
</div>

<div class="grid" style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:16px; margin-bottom:22px;">

    <div class="card">
        <p class="muted">Total Materials</p>
        <h2>{{ $totalMaterials }}</h2>
    </div>

    <div class="card">
        <p class="muted">Low Stock Materials</p>
        <h2 style="color:#dc2626;">{{ $lowStockCount }}</h2>
    </div>

</div>

<div class="card">

    <form method="GET" action="{{ route('admin.materials.index') }}">

        <div class="form-grid">

            <label>
                Search Materials
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Material name, code, category or supplier"
                >
            </label>

            <label>
                Category
                <select name="category">
                    <option value="">All Categories</option>

                    @foreach($categories as $category)
                        <option
                            value="{{ $category }}"
                            {{ request('category') === $category ? 'selected' : '' }}
                        >
                            {{ $category }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label>
                Stock Level
                <select name="stock_status">
                    <option value="">All Stock Levels</option>
                    <option value="low" {{ request('stock_status') === 'low' ? 'selected' : '' }}>
                        Low Stock
                    </option>
                    <option value="available" {{ request('stock_status') === 'available' ? 'selected' : '' }}>
                        Sufficient Stock
                    </option>
                </select>
            </label>

            <label>
                Status
                <select name="status">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>
                        Active
                    </option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>
                        Inactive
                    </option>
                </select>
            </label>

        </div>

        <button type="submit" class="btn btn-dark">Apply Filters</button>

        <a href="{{ route('admin.materials.index') }}" class="btn btn-secondary">
            Clear
        </a>

    </form>

</div>

<div class="card">

    <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:18px;">
        <h3 style="margin:0;">Registered Materials</h3>
        <span class="muted">{{ $materials->total() }} material(s) found</span>
    </div>

    <div class="table-wrap">

        <table>
            <thead>
                <tr>
                    <th>Material</th>
                    <th>Category</th>
                    <th>Stock Quantity</th>
                    <th>Minimum Level</th>
                    <th>Unit Cost (UGX)</th>
                    <th>Stock Status</th>
                    <th>Account Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($materials as $material)

                    <tr>

                        <td>
                            <strong>{{ $material->name }}</strong><br>
                            <span class="muted">{{ $material->material_code }}</span>
                        </td>

                        <td>{{ $material->category }}</td>

                        <td>
                            {{ number_format((float) $material->quantity_in_stock, 2) }}
                            {{ $material->unit_of_measurement }}
                        </td>

                        <td>
                            {{ number_format((float) $material->minimum_stock_level, 2) }}
                            {{ $material->unit_of_measurement }}
                        </td>

                        <td>{{ number_format((float) $material->unit_cost, 0) }}</td>

                        <td>
                            @if($material->isLowStock())
                                <span class="status inactive">Low Stock</span>
                            @else
                                <span class="status active">Sufficient</span>
                            @endif
                        </td>

                        <td>
                            @if($material->is_active)
                                <span class="status active">Active</span>
                            @else
                                <span class="status inactive">Inactive</span>
                            @endif
                        </td>

                        <td>
                           
                            <div class="actions">

                                <a
                                    href="{{ route('admin.materials.edit', $material) }}"
                                    class="btn btn-secondary"
                                >
                                    Edit
                                </a>

                                <a
                                    href="{{ route('admin.materials.transactions.create', $material) }}"
                                    class="btn btn-primary"
                                >
                                    Stock Movement
                                </a>

                                <a
                                    href="{{ route('admin.materials.transactions.index', $material) }}"
                                    class="btn btn-secondary"
                                >
                                    History
                                </a>

                                <form
                                    method="POST"
                                    action="{{ route('admin.materials.toggle-status', $material) }}"
                                    onsubmit="return confirm('Change this material status?')"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button
                                        type="submit"
                                        class="btn {{ $material->is_active ? 'btn-danger' : 'btn-primary' }}"
                                    >
                                        {{ $material->is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8" style="text-align:center; padding:30px;">
                            No materials have been registered yet.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    </div>

    <div class="pagination">
        {{ $materials->links() }}
    </div>

</div>

@endsection
