<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\MaterialTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class MaterialTransactionController extends Controller
{
    public function index(Request $request, Material $material)
    {
        $transactions = $material->transactions()
            ->with('user')
            ->when($request->type, function ($query, $type) {
                if (in_array($type, ['stock_in', 'stock_out'], true)) {
                    $query->where('transaction_type', $type);
                }
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.materials.transactions.index', compact(
            'material',
            'transactions'
        ));
    }

    public function create(Material $material)
    {
        return view('admin.materials.transactions.create', compact('material'));
    }

    public function store(Request $request, Material $material)
    {
        $validated = $request->validate([
            'transaction_type' => [
                'required',
                'in:stock_in,stock_out',
            ],
            'quantity' => [
                'required',
                'numeric',
                'gt:0',
            ],
            'reason' => [
                'required',
                'string',
                'max:255',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        DB::transaction(function () use ($validated, $material) {

            $lockedMaterial = Material::whereKey($material->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!$lockedMaterial->is_active) {
                throw ValidationException::withMessages([
                    'transaction_type' => 'Stock movements cannot be recorded for an inactive material.',
                ]);
            }

            $previousQuantity = (float) $lockedMaterial->quantity_in_stock;
            $transactionQuantity = (float) $validated['quantity'];

            if ($validated['transaction_type'] === 'stock_out') {

                if ($transactionQuantity > $previousQuantity) {
                    throw ValidationException::withMessages([
                        'quantity' => 'Insufficient stock. Available quantity: ' . number_format($previousQuantity, 2),
                    ]);
                }

                $newQuantity = $previousQuantity - $transactionQuantity;

            } else {

                $newQuantity = $previousQuantity + $transactionQuantity;
            }

            $newQuantity = round($newQuantity, 2);

            $lockedMaterial->update([
                'quantity_in_stock' => $newQuantity,
            ]);

            MaterialTransaction::create([
                'material_id' => $lockedMaterial->id,
                'user_id' => auth()->id(),
                'transaction_number' => 'TRX-' . strtoupper(Str::random(10)),
                'transaction_type' => $validated['transaction_type'],
                'quantity' => $transactionQuantity,
                'previous_quantity' => $previousQuantity,
                'new_quantity' => $newQuantity,
                'reason' => $validated['reason'],
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('admin.materials.transactions.index', $material)
            ->with('success', 'Stock transaction recorded successfully.');
    }
}
