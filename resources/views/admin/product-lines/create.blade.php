
@extends('layouts.admin')

@section('title', 'Add Product Line | Apex Furniture')

@section('content')

<div class="page-heading">
    <div>
        <h1>Add Product Line</h1>
        <p class="muted">Register a new furniture product or interior solution.</p>
    </div>

    <a href="{{ route('admin.product-lines.index') }}" class="btn btn-secondary">
        Back to Product Lines
    </a>
</div>

<div class="card">

    <form method="POST" action="{{ route('admin.product-lines.store') }}">
        @csrf

        <div class="form-grid">

            <label>
                Product Category *
                <select name="category_id" required>
                    <option value="">Select Category</option>

                    @foreach($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}
                        >
                            {{ $category->name }}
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
                    value="{{ old('name') }}"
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
            >{{ old('description') }}</textarea>

            @error('description')
                <small class="error">{{ $message }}</small>
            @enderror
        </label>

        {{-- Material Requirements --}}
        <div style="margin-top:30px;">
            <h2>Material Requirements</h2>

            <p class="muted">
                Specify the materials and quantities required to manufacture one unit of this product line.
            </p>

            <div id="material-requirements">

                @php
                    $oldMaterials = old('materials', []);
                @endphp

                @forelse($oldMaterials as $index => $material)
                    <div class="material-row">
                        <div>
                            <label>Material *</label>

                            <select name="materials[{{ $index }}][material_id]" required>
                                <option value="">Select Material</option>

                                @foreach($materials as $availableMaterial)
                                    <option
                                        value="{{ $availableMaterial->id }}"
                                        {{ ($material['material_id'] ?? '') == $availableMaterial->id ? 'selected' : '' }}
                                    >
                                        {{ $availableMaterial->name }}
                                        ({{ $availableMaterial->unit_of_measurement }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label>Quantity Required *</label>

                            <input
                                type="number"
                                name="materials[{{ $index }}][quantity_required]"
                                value="{{ $material['quantity_required'] ?? '' }}"
                                min="0.01"
                                step="0.01"
                                placeholder="e.g. 2.50"
                                required
                            >
                        </div>

                        <button type="button" class="btn btn-secondary remove-material">
                            Remove
                        </button>
                    </div>
                @empty
                    {{-- JavaScript adds material rows here --}}
                @endforelse

            </div>

            @error('materials')
                <small class="error">{{ $message }}</small>
            @enderror

            @foreach($errors->getMessages() as $key => $messages)
                @if(str_starts_with($key, 'materials.'))
                    <small class="error">{{ $messages[0] }}</small>
                @endif
            @endforeach

            <button type="button" id="add-material" class="btn btn-secondary" style="margin-top:12px;">
                + Add Material
            </button>
        </div>

        <div style="margin-top:24px; display:flex; gap:10px; flex-wrap:wrap;">
            <button type="submit" class="btn btn-primary">
                Save Product Line
            </button>

            <a href="{{ route('admin.product-lines.index') }}" class="btn btn-secondary">
                Cancel
            </a>
        </div>

    </form>

</div>

<style>
    .material-row {
        display: grid;
        grid-template-columns: minmax(0, 2fr) minmax(0, 1fr) auto;
        gap: 15px;
        align-items: end;
        padding: 15px;
        margin-top: 12px;
        border: 1px solid #e5eaf0;
        border-radius: 8px;
    }

    .material-row label {
        display: block;
        margin-bottom: 7px;
    }

    .material-row select,
    .material-row input {
        width: 100%;
    }

    @media (max-width: 650px) {
        .material-row {
            grid-template-columns: 1fr;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const container = document.getElementById('material-requirements');
        const addButton = document.getElementById('add-material');

        let materialIndex = {{ count(old('materials', [])) }};

        const materialOptions = `
            <option value="">Select Material</option>
            @foreach($materials as $material)
                <option value="{{ $material->id }}">
                    {{ $material->name }} ({{ $material->unit_of_measurement }})
                </option>
            @endforeach
        `;

        function addMaterialRow() {
            const row = document.createElement('div');

            row.className = 'material-row';

            row.innerHTML = `
                <div>
                    <label>Material *</label>
                    <select name="materials[${materialIndex}][material_id]" required>
                        ${materialOptions}
                    </select>
                </div>

                <div>
                    <label>Quantity Required *</label>
                    <input
                        type="number"
                        name="materials[${materialIndex}][quantity_required]"
                        min="0.01"
                        step="0.01"
                        placeholder="e.g. 2.50"
                        required
                    >
                </div>

                <button type="button" class="btn btn-secondary remove-material">
                    Remove
                </button>
            `;

            container.appendChild(row);
            materialIndex++;
        }

        addButton.addEventListener('click', addMaterialRow);

        container.addEventListener('click', function (event) {
            if (event.target.classList.contains('remove-material')) {
                event.target.closest('.material-row').remove();
            }
        });
    });
</script>

@endsection
