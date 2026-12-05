
@extends('layouts.admin')

@section('title', 'Product Lines | Apex Furniture')

@section('content')

<div class="page-heading">
    <div>
        <h1>Product Lines</h1>
        <p class="muted">Manage the furniture products and custom interior solutions offered by the company.</p>
    </div>

    <a href="{{ route('admin.product-lines.create') }}" class="btn btn-primary">
        + Add Product Line
    </a>
</div>

<div class="card">

    <form method="GET" action="{{ route('admin.product-lines.index') }}">

        <div class="form-grid">

            <label>
                Search
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Product line, description or category"
                >
            </label>

            <label>
                Category
                <select name="category_id">
                    <option value="">All Categories</option>

                    @foreach($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            {{ request('category_id') == $category->id ? 'selected' : '' }}
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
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

        <a href="{{ route('admin.product-lines.index') }}" class="btn btn-secondary">
            Clear
        </a>

    </form>

</div>

<div class="card">

    <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:18px;">
        <h3 style="margin:0;">All Product Lines</h3>
        <span class="muted">{{ $productLines->total() }} product line(s) found</span>
    </div>

    <div class="table-wrap">

        <table>
            <thead>
                <tr>
                    <th>Product Line</th>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($productLines as $productLine)

                    <tr>

                        <td>
                            <strong>{{ $productLine->name }}</strong><br>
                            <span class="muted">{{ $productLine->slug }}</span>
                        </td>

                        <td>
                            {{ $productLine->category->name }}
                        </td>

                        <td>
                            {{ $productLine->description ?: '—' }}
                        </td>

                        <td>
                            @if($productLine->is_active)
                                <span class="status active">Active</span>
                            @else
                                <span class="status inactive">Inactive</span>
                            @endif
                        </td>

                        <td>
                            <div class="actions">

                                <a
                                    href="{{ route('admin.product-lines.edit', $productLine) }}"
                                    class="btn btn-secondary"
                                >
                                    Edit
                                </a>

                                <form
                                    method="POST"
                                    action="{{ route('admin.product-lines.toggle-status', $productLine) }}"
                                    onsubmit="return confirm('Change this product line status?')"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button
                                        type="submit"
                                        class="btn {{ $productLine->is_active ? 'btn-danger' : 'btn-primary' }}"
                                    >
                                        {{ $productLine->is_active ? 'Deactivate' : 'Activate' }}
                                    </button>

                                </form>

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" style="text-align:center; padding:30px;">
                            No product lines found.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    </div>

    <div class="pagination">
        {{ $productLines->links() }}
    </div>

</div>

@endsection
