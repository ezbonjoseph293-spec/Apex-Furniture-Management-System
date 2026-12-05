<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\MaterialTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MaterialController extends Controller
{
    public function index(Request $request)
    {
        $materials = Material::query()
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('material_code', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%")
                        ->orWhere('supplier_name', 'like', "%{$search}%");
                });
            })
            ->when($request->category, function ($query, $category) {
                $query->where('category', $category);
            })
            ->when($request->status, function ($query, $status) {
                if (in_array($status, ['active', 'inactive'], true)) {
                    $query->where('is_active', $status === 'active');
                }
            })
            ->when($request->stock_status, function ($query, $status) {
                if ($status === 'low') {
                    $query->whereColumn('quantity_in_stock', '<=', 'minimum_stock_level');
                } elseif ($status === 'available') {
                    $query->whereColumn('quantity_in_stock', '>', 'minimum_stock_level');
                }
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Material::select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $totalMaterials = Material::count();

        $lowStockCount = Material::whereColumn(
            'quantity_in_stock',
            '<=',
            'minimum_stock_level'
        )->where('is_active', true)->count();

        return view('admin.materials.index', compact(
            'materials',
            'categories',
            'totalMaterials',
            'lowStockCount'
        ));
    }

    public function create()
    {
        return view('admin.materials.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'unit_of_measurement' => ['required', 'string', 'max:50'],
            'quantity_in_stock' => ['required', 'numeric', 'min:0'],
            'minimum_stock_level' => ['required', 'numeric', 'min:0'],
            'unit_cost' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:2000'],
            'supplier_name' => ['nullable', 'string', 'max:255'],
            'supplier_contact' => ['nullable', 'string', 'max:100'],
        ]);

        $material = DB::transaction(function () use ($validated) {

            $openingQuantity = round((float) $validated['quantity_in_stock'], 2);

            $material = Material::create([
                ...$validated,
                'quantity_in_stock' => $openingQuantity,
                'material_code' => $this->generateMaterialCode(),
                'is_active' => true,
            ]);

            if ($openingQuantity > 0) {
                MaterialTransaction::create([
                    'material_id' => $material->id,
                    'user_id' => auth()->id(),
                    'transaction_number' => 'TRX-' . strtoupper(Str::random(10)),
                    'transaction_type' => 'stock_in',
                    'quantity' => $openingQuantity,
                    'previous_quantity' => 0,
                    'new_quantity' => $openingQuantity,
                    'reason' => 'Opening Stock',
                    'notes' => 'Initial stock recorded during material registration.',
                ]);
            }

            return $material;
        });

        return redirect()->route('admin.materials.index')
            ->with('success', 'Material registered successfully. Reference: ' . $material->material_code);
    }

    public function edit(Material $material)
    {
        return view('admin.materials.edit', compact('material'));
    }

    public function update(Request $request, Material $material)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'unit_of_measurement' => ['required', 'string', 'max:50'],
            'minimum_stock_level' => ['required', 'numeric', 'min:0'],
            'unit_cost' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:2000'],
            'supplier_name' => ['nullable', 'string', 'max:255'],
            'supplier_contact' => ['nullable', 'string', 'max:100'],
        ]);

        $material->update($validated);

        return redirect()->route('admin.materials.index')
            ->with('success', 'Material details updated successfully.');
    }

    public function toggleStatus(Material $material)
    {
        $material->update([
            'is_active' => !$material->is_active,
        ]);

        return back()->with(
            'success',
            $material->is_active
                ? 'Material activated successfully.'
                : 'Material deactivated successfully.'
        );
    }

    private function generateMaterialCode(): string
    {
        do {
            $code = 'MAT-' . strtoupper(substr(
                bin2hex(random_bytes(4)),
                0,
                8
            ));
        } while (Material::where('material_code', $code)->exists());

        return $code;
    }
}
