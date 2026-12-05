<?php

namespace App\Services;

use App\Models\Material;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MaterialAllocationService
{
    /**
     * Calculate and reserve all materials required by an order.
     */
    public function reserveForOrder(Order $order): void
    {
        $order->load('items.productLine.materials');

        $requirements = [];

        foreach ($order->items as $item) {
            $productLine = $item->productLine;

            if (! $productLine || $productLine->materials->isEmpty()) {
                throw ValidationException::withMessages([
                    'status' => "The product line '{$item->item_description}' has no material requirements defined. Configure its materials before confirming this order.",
                ]);
            }

            foreach ($productLine->materials as $material) {
                $materialId = $material->id;

                $requiredQuantity =
                    (float) $material->pivot->quantity_required
                    * (int) $item->quantity;

                $requirements[$materialId] =
                    ($requirements[$materialId] ?? 0)
                    + $requiredQuantity;
            }
        }

        if (empty($requirements)) {
            throw ValidationException::withMessages([
                'status' => 'No material requirements were found for this order.',
            ]);
        }

        ksort($requirements);

        // Lock materials in a consistent order to prevent
        // concurrent orders from reserving the same stock.
        $materials = Material::whereIn('id', array_keys($requirements))
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        foreach ($requirements as $materialId => $requiredQuantity) {
            $material = $materials->get($materialId);

            if (! $material || ! $material->is_active) {
                throw ValidationException::withMessages([
                    'status' => 'One of the required materials is inactive or unavailable.',
                ]);
            }

            // Calculate stock already reserved by other active orders.
            $reservedQuantity = DB::table('order_material_allocations')
                ->where('material_id', $materialId)
                ->whereIn('status', [
                    'reserved',
                    'partially_consumed',
                ])
                ->sum(DB::raw('quantity_allocated - quantity_consumed'));

            $availableQuantity =
                (float) $material->quantity_in_stock
                - (float) $reservedQuantity;

            $requiredQuantity = round($requiredQuantity, 2);

            if ($availableQuantity < $requiredQuantity) {
                throw ValidationException::withMessages([
                    'status' => "Insufficient stock for {$material->name}. Required: {$requiredQuantity}; Available: " . round($availableQuantity, 2) . '.',
                ]);
            }
        }

        // All materials are available. Create the reservations.
        foreach ($requirements as $materialId => $requiredQuantity) {
            $order->materialAllocations()->create([
                'material_id' => $materialId,
                'quantity_allocated' => round($requiredQuantity, 2),
                'quantity_consumed' => 0,
                'status' => 'reserved',
                'allocated_by' => auth()->id(),
            ]);
        }
    }

    /**
     * Release unused material reservations when an order is cancelled.
     */
    public function releaseForOrder(Order $order): void
    {
        $allocations = $order->materialAllocations()
            ->whereIn('status', [
                'reserved',
                'partially_consumed',
            ])
            ->lockForUpdate()
            ->get();

        foreach ($allocations as $allocation) {
            $allocation->update([
                'status' => 'released',
                'released_at' => now(),
            ]);
        }
    }
}
