
@extends('layouts.admin')

@section('title', 'Add Category | Apex Furniture')

@section('content')

<div class="page-heading">
    <div>
        <h1>Add Product Category</h1>
        <p class="muted">Create a new category for organizing furniture products.</p>
    </div>

    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
        Back to Categories
    </a>
</div>

<div class="card">

    <form method="POST" action="{{ route('admin.categories.store') }}">
        @csrf

        <label>
            Category Name *
            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                required
                maxlength="255"
                placeholder="e.g. Office Furniture"
            >
        </label>

        <label>
            Description
            <textarea
                name="description"
                maxlength="2000"
                placeholder="Describe the products covered by this category..."
            >{{ old('description') }}</textarea>
        </label>

        <button type="submit" class="btn btn-primary">
            Create Category
        </button>

        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

@endsection
