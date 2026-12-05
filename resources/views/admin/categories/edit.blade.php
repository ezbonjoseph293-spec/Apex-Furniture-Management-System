
@extends('layouts.admin')

@section('title', 'Edit Category | Apex Furniture')

@section('content')

<div class="page-heading">
    <div>
        <h1>Edit Product Category</h1>
        <p class="muted">Update category information.</p>
    </div>

    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
        Back to Categories
    </a>
</div>

<div class="card">

    <form method="POST" action="{{ route('admin.categories.update', $category) }}">
        @csrf
        @method('PUT')

        <label>
            Category Name *
            <input
                type="text"
                name="name"
                value="{{ old('name', $category->name) }}"
                required
                maxlength="255"
            >
        </label>

        <label>
            Description
            <textarea
                name="description"
                maxlength="2000"
                placeholder="Describe this category..."
            >{{ old('description', $category->description) }}</textarea>
        </label>

        <button type="submit" class="btn btn-primary">
            Save Changes
        </button>

        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

@endsection
