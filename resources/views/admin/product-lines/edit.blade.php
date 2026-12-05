
@extends('layouts.admin')

@section('title', 'Edit Product Line | Apex Furniture')

@section('content')

@php
    $materialRows = old('materials');

    if (!is_array($materialRows)) {
        $materialRows = $productLine->materials->map(function ($material) {
            return [
                'material_id' => $material->id,
                'quantity_required' => $material->pivot->quantity_required,
            ];
        })->toArray();
    }

    if (empty($materialRows)) {
        $materialRows = [
            ['material_id' => '', 'quantity_required' => '']
        ];
    }
@endphp

<div class="page-heading">
    <div>
        <h1>Edit Product Line</h1>
        <p class="muted">Update the product line's details and required materials.</p>
    </div>

    <a href="{{ route('admin.product-lines.index') }}" class="btn btn-secondary">
        Back to Product Lines
    </a>
</div>

<div class="card">

    <form method="POST" action="{{ route('admin.product-lines.update', $productLine) }}">
        @csrf
        @method('PUT')

        <div class="form-grid">

            <label>
                Product Category *
                <select name="category_id" required>
                    <option value="">Select Category</option>

                    @foreach($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            {{ old('category_id', $productLine->category_id) == $category->id ? 'selected' : '' }}
                        >
                            {{ $category->name }}
                            {{ !$category->is_active ? '(Inactive)' : '' }}
                        </option>
                    @endforeach
                </select>

                @error('category_id')
                    <small class="error">{{ $message }}</small>
                @enderror
            </label>

            <label>
                Product Line Name *
                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $productLine->name) }}"
                    placeholder="e.g. Executive Office Desks"
                    required
                >

                @error('name')
                    <small class="error">{{ $message }}</small>
                @enderror
            </label>

        </div>

        <label style="display:block; margin-top:18px;">
            Description
            <textarea
                name="description"
                rows="5"
                placeholder="Describe the products or solutions included in this product line..."
            >{{ old('description', $productLine->description) }}</textarea>

            @error('description')
                <small class="error">{{ $message }}</small>
            @enderror
        </label>

        <div style="margin-top:30px; border-top:1px solid #e5e7eb; padding-top:22px;">

            <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:16px;">
                <div>
                    <h3 style="margin:0 0 5px;">Material Requirements</h3>
                    <p class="muted" style="margin:0;">
                        Specify the materials and quantities required to produce one unit of this product line.
                    </p>
                </div>

                <button type="button" class="btn btn-secondary" id="add-material">
                    + Add Material
                </button>
            </div>

            <div id="material-rows">

                @foreach($materialRows as $index => $row)
                    <div class="material-row" style="display:grid; grid-template-columns: minmax(180px, 2fr) minmax(120px, 1fr) auto; gap:12px; align-items:end; margin-bottom:14px;">

                        <label>
                            Material
                            <select name="materials[{{ $index }}][material_id]">
                                <option value="">Select Material</option>

                                @foreach($materials as $material)
                                    <option
                                        value="{{ $material->id }}"
                                        {{ (string)($row['material_id'] ?? '') === (string)$material->id ? 'selected' : '' }}
                                    >
                                        {{ $material->material_code }} - {{ $material->name }}
                                        {{ !$material->is_active ? '(Inactive)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </label>

                        <label>
                            Quantity Required
                            <input
                                type="number"
                                name="materials[{{ $index }}][quantity_required]"
                                value="{{ $row['quantity_required'] ?? '' }}"
                                min="0.01"
                                step="0.01"
                                placeholder="e.g. 2"
                            >
                        </label>

                        <button
                            type="button"
                            class="btn btn-secondary remove-material"
                            style="margin-bottom:2px;"
                        >
                            Remove
                        </button>

                    </div>
                @endforeach

            </div>

            @if($errors->has('materials') || $errors->has('materials.*.material_id') || $errors->has('materials.*.quantity_required'))
                <small class="error">
                    Please check the material requirements. Each selected material needs a valid quantity.
                </small>
            @endif

            @foreach($errors->getMessages() as $key => $messages)
                @if(str_starts_with($key, 'materials.'))
                    <small class="error" style="display:block;">
                        {{ $messages[0] }}
                    </small>
                @endif
            @endforeach

            <p class="muted" style="font-size:13px; margin-top:12px;">
                You can leave the material list empty if this product line does not yet have defined material requirements.
            </p>

        </div>

        <div style="margin-top:28px; display:flex; gap:10px; flex-wrap:wrap;">
            <button type="submit" class="btn btn-primary">
                Update Product Line
            </button>

            <a href="{{ route('admin.product-lines.index') }}" class="btn btn-secondary">
                Cancel
            </a>
        </div>

    </form>

</div>

<template id="material-template">
    <div class="material-row" style="display:grid; grid-template-columns: minmax(180px, 2fr) minmax(120px, 1fr) auto; gap:12px; align-items:end; margin-bottom:14px;">

        <label>
            Material
            <select name="materials[__INDEX__][material_id]">
                <option value="">Select Material</option>

                @foreach($materials as $material)
                    @if($material->is_active)
                        <option value="{{ $material->id }}">
                            {{ $material->material_code }} - {{ $material->name }}
                        </option>
                    @endif
                @endforeach
            </select>
        </label>

        <label>
            Quantity Required
            <input
                type="number"
                name="materials[__INDEX__][quantity_required]"
                min="0.01"
                step="0.01"
                placeholder="e.g. 2"
            >
        </label>

        <button
            type="button"
            class="btn btn-secondary remove-material"
            style="margin-bottom:2px;"
        >
            Remove
        </button>

    </div>
</template>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const container = document.getElementById('material-rows');
        const addButton = document.getElementById('add-material');
        const template = document.getElementById('material-template');

        let nextIndex = {{ count($materialRows) }};

        addButton.addEventListener('click', function () {
            const html = template.innerHTML.replace(/__INDEX__/g, nextIndex);

            container.insertAdjacentHTML('beforeend', html);

            nextIndex++;
        });

        container.addEventListener('click', function (event) {
            if (event.target.classList.contains('remove-material')) {
                const rows = container.querySelectorAll('.material-row');

                if (rows.length > 1) {
                    event.target.closest('.material-row').remove();
                } else {
                    const row = event.target.closest('.material-row');
                    row.querySelector('select').value = '';
                    row.querySelector('input').value = '';
                }
            }
        });
    });
</script>

<style>
    @media (max-width: 650px) {
        .material-row {
            grid-template-columns: 1fr !important;
            gap: 8px !important;
            padding: 14px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
        }

        .material-row button {
            width: fit-content;
        }
    }
</style>

@endsection
