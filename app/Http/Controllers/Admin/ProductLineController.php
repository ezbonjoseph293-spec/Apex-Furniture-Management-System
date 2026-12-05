<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\Material;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ProductLine;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductLineController extends Controller
{
    public function index(Request $request)
    {
        $productLines = ProductLine::with('category')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhereHas('category', function ($category) use ($search) {
                            $category->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->when($request->category_id, function ($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->when($request->status, function ($query, $status) {
                if (in_array($status, ['active', 'inactive'], true)) {
                    $query->where(
                        'is_active',
                        $status === 'active'
                    );
                }
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('admin.product-lines.index', compact(
            'productLines',
            'categories'
        ));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        $materials = Material::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.product-lines.create', compact(
            'categories',
            'materials'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => [
                'required',
                'exists:categories,id',
                Rule::exists('categories', 'id')->where('is_active', true),
            ],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],

            'materials' => ['nullable', 'array'],
            'materials.*.material_id' => [
                'required',
                'distinct',
                Rule::exists('materials', 'id')->where('is_active', true),
            ],
            'materials.*.quantity_required' => [
                'required',
                'numeric',
                'min:0.01',
            ],
        ]);

        DB::transaction(function () use ($validated) {

            $productLine = ProductLine::create([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'slug' => $this->generateSlug($validated['name']),
                'description' => $validated['description'] ?? null,
                'is_active' => true,
            ]);

            $materialRequirements = [];

            foreach ($validated['materials'] ?? [] as $material) {
                $materialRequirements[$material['material_id']] = [
                    'quantity_required' => $material['quantity_required'],
                ];
            }

            $productLine->materials()->sync($materialRequirements);
        });

        return redirect()->route('admin.product-lines.index')
            ->with('success', 'Product line created successfully.');
    }

    public function edit(ProductLine $productLine)
    {
        $categories = Category::orderBy('name')->get();

        $productLine->load('materials');

        $materials = Material::where('is_active', true)
            ->orWhereHas('productLines', function ($query) use ($productLine) {
                $query->where('product_lines.id', $productLine->id);
            })
            ->orderBy('name')
            ->get();

        return view('admin.product-lines.edit', compact(
            'productLine',
            'categories',
            'materials'
        ));
    }

   
    public function update(Request $request, ProductLine $productLine)
    {
        $validated = $request->validate([
            'category_id' => [
                'required',
                'exists:categories,id',
            ],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],

            'materials' => ['nullable', 'array'],
            'materials.*.material_id' => [
                'required',
                'distinct',
                'exists:materials,id',
            ],
            'materials.*.quantity_required' => [
                'required',
                'numeric',
                'min:0.01',
            ],
        ]);

        DB::transaction(function () use ($validated, $productLine) {

            $productLine->update([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'slug' => $this->generateSlug(
                    $validated['name'],
                    $productLine->id
                ),
                'description' => $validated['description'] ?? null,
            ]);

            $materialRequirements = [];

            foreach ($validated['materials'] ?? [] as $material) {
                $materialRequirements[$material['material_id']] = [
                    'quantity_required' => $material['quantity_required'],
                ];
            }

            $productLine->materials()->sync($materialRequirements);
        });

        return redirect()->route('admin.product-lines.index')
            ->with('success', 'Product line updated successfully.');
    }


    public function toggleStatus(ProductLine $productLine)
    {
        $productLine->update([
            'is_active' => !$productLine->is_active,
        ]);

        return back()->with(
            'success',
            $productLine->is_active
                ? 'Product line activated successfully.'
                : 'Product line deactivated successfully.'
        );
    }

    private function generateSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (
            ProductLine::where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter++;
        }

        return $slug;
    }
}
