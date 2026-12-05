
@extends('layouts.admin')

@section('title', 'Product Categories | Apex Furniture')

@section('content')

<div class="page-heading">
    <div>
        <h1>Product Categories</h1>
        <p class="muted">Organize and manage furniture and interior product categories.</p>
    </div>

    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
        + Add Category
    </a>
</div>

<div class="card">
    <form method="GET" action="{{ route('admin.categories.index') }}">
        <div class="form-grid">
            <label>
                Search Categories
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search by category name or description"
                >
            </label>

            <label>
                Status
                <select name="status">
                    <option value="">All Categories</option>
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
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Clear</a>
    </form>
</div>

<div class="card">

    <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:18px;">
        <h3 style="margin:0;">All Categories</h3>
        <span class="muted">{{ $categories->total() }} category(s) found</span>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Product Lines</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td>
                            <strong>{{ $category->name }}</strong><br>
                            <span class="muted">{{ $category->slug }}</span>
                        </td>

                        <td>
                            {{ $category->description ?: '—' }}
                        </td>

                        <td>{{ $category->product_lines_count }}</td>

                        <td>
                            @if($category->is_active)
                                <span class="status active">Active</span>
                            @else
                                <span class="status inactive">Inactive</span>
                            @endif
                        </td>

                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.categories.edit', $category) }}"
                                   class="btn btn-secondary">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('admin.categories.toggle-status', $category) }}"
                                      onsubmit="return confirm('Change this category status?')">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="btn {{ $category->is_active ? 'btn-danger' : 'btn-primary' }}">
                                        {{ $category->is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center; padding:30px;">
                            No product categories found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $categories->links() }}
    </div>

</div>

@endsection
