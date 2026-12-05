<?php

namespace App\Http\Controllers\Craftsman;


use App\Models\Material;
use App\Models\MaterialTransaction;
use App\Models\OrderMaterialAllocation;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ProductionSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CraftsmanController extends Controller
{
    public function dashboard(Request $request)
    {
        $craftsman = $request->user();

        $schedules = $craftsman->productionSchedules()
            ->with([
                'order.client.user',
                'order.items.productLine.category',
                'order.materialAllocations.material',
                'scheduler',
            ])
            ->latest('scheduled_start')
            ->paginate(10);

        return view('dashboards.craftsman', compact(
            'craftsman',
            'schedules'
        ));
    }

    public function updateProductionStatus(
        Request $request,
        ProductionSchedule $schedule
    ) {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['in_progress', 'completed']),
            ],
        ]);

        if ($schedule->craftsman_id !== $request->user()->id) {
            abort(403, 'You are not authorized to update this assignment.');
        }

        DB::transaction(function () use ($schedule, $validated) {

            $lockedSchedule = ProductionSchedule::whereKey($schedule->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedSchedule->craftsman_id !== auth()->id()) {
                abort(403);
            }

            $order = Order::whereKey($lockedSchedule->order_id)
                ->lockForUpdate()
                ->firstOrFail();

            $oldScheduleStatus = $lockedSchedule->status;
            $newScheduleStatus = $validated['status'];

            if (
                $oldScheduleStatus === 'scheduled'
                && $newScheduleStatus === 'in_progress'
            ) {
                if ($order->status !== 'design_approved') {
                    throw ValidationException::withMessages([
                        'status' => 'This order is not ready for production.',
                    ]);
                }

                $newOrderStatus = 'in_production';
            } elseif (
                $oldScheduleStatus === 'in_progress'
                && $newScheduleStatus === 'completed'
            ) {
                if ($order->status !== 'in_production') {
                    throw ValidationException::withMessages([
                        'status' => 'This order cannot be submitted for quality inspection.',
                    ]);
                }

                $newOrderStatus = 'quality_check';
            } else {
                throw ValidationException::withMessages([
                    'status' => 'This production status transition is not allowed.',
                ]);
            }

            $lockedSchedule->update([
                'status' => $newScheduleStatus,
            ]);

            $oldOrderStatus = $order->status;

            $order->update([
                'status' => $newOrderStatus,
            ]);

            $order->statusHistories()->create([
                'old_status' => $oldOrderStatus,
                'new_status' => $newOrderStatus,
                'changed_by' => auth()->id(),
                'reason' => $newScheduleStatus === 'in_progress'
                    ? 'Craftsman started production.'
                    : 'Craftsman completed production and submitted the order for quality inspection.',
            ]);
        });

        return redirect()
            ->route('craftsman.dashboard')
            ->with('success', 'Production status updated successfully.');
    }


    public function consumeMaterial(
        Request $request,
        ProductionSchedule $schedule,
        OrderMaterialAllocation $allocation
    ) {
        $validated = $request->validate([
            'quantity' => [
                'required',
                'numeric',
                'gt:0',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        DB::transaction(function () use (
            $request,
            $schedule,
            $allocation,
            $validated
        ) {
            $lockedSchedule = ProductionSchedule::whereKey($schedule->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedSchedule->craftsman_id !== $request->user()->id) {
                abort(403);
            }

            if ($lockedSchedule->status !== 'in_progress') {
                throw ValidationException::withMessages([
                    'quantity' => 'Materials can only be consumed during active production.',
                ]);
            }

            $order = Order::whereKey($lockedSchedule->order_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->status !== 'in_production') {
                throw ValidationException::withMessages([
                    'quantity' => 'This order is not currently in production.',
                ]);
            }

            $lockedAllocation = OrderMaterialAllocation::whereKey($allocation->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedAllocation->order_id !== $order->id) {
                abort(403);
            }

            if (! in_array($lockedAllocation->status, [
                'reserved',
                'partially_consumed',
            ], true)) {
                throw ValidationException::withMessages([
                    'quantity' => 'This material allocation is no longer available.',
                ]);
            }

            $material = Material::whereKey($lockedAllocation->material_id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $material->is_active) {
                throw ValidationException::withMessages([
                    'quantity' => 'This material is inactive.',
                ]);
            }

            $quantity = round((float) $validated['quantity'], 2);

            $allocated = (float) $lockedAllocation->quantity_allocated;
            $consumed = (float) $lockedAllocation->quantity_consumed;

            $remaining = round($allocated - $consumed, 2);

            if ($quantity > $remaining) {
                throw ValidationException::withMessages([
                    'quantity' => "You can only consume {$remaining} more units of this allocated material.",
                ]);
            }

            $previousStock = (float) $material->quantity_in_stock;

            if ($quantity > $previousStock) {
                throw ValidationException::withMessages([
                    'quantity' => 'Insufficient physical stock available.',
                ]);
            }

            $newStock = round($previousStock - $quantity, 2);
            $newConsumed = round($consumed + $quantity, 2);

            $material->update([
                'quantity_in_stock' => $newStock,
            ]);

            $lockedAllocation->update([
                'quantity_consumed' => $newConsumed,
                'status' => $newConsumed >= $allocated
                    ? 'consumed'
                    : 'partially_consumed',
            ]);

            MaterialTransaction::create([
                'material_id' => $material->id,
                'user_id' => $request->user()->id,
                'transaction_number' => 'TRX-' . strtoupper(Str::random(10)),
                'transaction_type' => 'stock_out',
                'quantity' => $quantity,
                'previous_quantity' => $previousStock,
                'new_quantity' => $newStock,
                'reason' => "Production material consumption for order {$order->order_number}",
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('craftsman.dashboard')
            ->with('success', 'Material consumption recorded successfully.');
    }

}
