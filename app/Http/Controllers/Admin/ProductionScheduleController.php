<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ProductionSchedule;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProductionScheduleController extends Controller
{
    public function index(Request $request)
    {
        $schedules = ProductionSchedule::with([
            'order.client.user',
            'craftsman',
            'scheduler',
        ])
            ->when($request->search, function ($query, $search) {
                $query->whereHas('order', function ($q) use ($search) {
                    $q->where('order_number', 'like', "%{$search}%")
                        ->orWhereHas('client.user', function ($clientQuery) use ($search) {
                            $clientQuery->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest('scheduled_start')
            ->paginate(15)
            ->withQueryString();

        return view('admin.production-schedules.index', compact('schedules'));
    }

    public function availability(Request $request)
    {
        $validated = $request->validate([
            'scheduled_start' => ['required', 'date'],
            'scheduled_end' => [
                'required',
                'date',
                'after:scheduled_start',
            ],
        ]);

        $craftsmen = \App\Models\User::query()
            ->where('role', 'craftsman')
            ->where('is_active', true)
            ->withCount([
                'productionSchedules as conflicting_schedules_count' => function ($query) use ($validated) {
                    $query
                        ->whereNotIn('status', ['cancelled', 'completed'])
                        ->where('scheduled_start', '<', $validated['scheduled_end'])
                        ->where('scheduled_end', '>', $validated['scheduled_start']);
                },
            ])
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json([
            'craftsmen' => $craftsmen->map(function ($craftsman) {
                return [
                    'id' => $craftsman->id,
                    'name' => $craftsman->name,
                    'conflicting_schedules' => $craftsman->conflicting_schedules_count,
                    'available' => $craftsman->conflicting_schedules_count === 0,
                ];
            }),
        ]);
    }


    public function create()
    {
        $orders = Order::with('client.user')
            ->where('status', 'design_approved')
            ->whereDoesntHave('productionSchedules', function ($query) {
                $query->whereNotIn('status', ['cancelled', 'completed']);
            })
            ->orderByDesc('created_at')
            ->get();

        $craftsmen = User::where('role', 'craftsman')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.production-schedules.create', compact(
            'orders',
            'craftsmen'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => [
                'required',
                'exists:orders,id',
            ],
            'craftsman_id' => [
                'required',
                'exists:users,id',
            ],
            'scheduled_start' => [
                'required',
                'date',
            ],
            'scheduled_end' => [
                'required',
                'date',
                'after:scheduled_start',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        DB::transaction(function () use ($validated) {

            $craftsman = User::whereKey($validated['craftsman_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($craftsman->role !== 'craftsman' || ! $craftsman->is_active) {
                throw ValidationException::withMessages([
                    'craftsman_id' => 'Please select an active craftsman.',
                ]);
            }

            $order = Order::whereKey($validated['order_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->status !== 'design_approved') {
                throw ValidationException::withMessages([
                    'order_id' => 'Only orders with approved designs can be scheduled.',
                ]);
            }

            $existingSchedule = ProductionSchedule::where('order_id', $order->id)
                ->whereNotIn('status', ['cancelled', 'completed'])
                ->exists();

            if ($existingSchedule) {
                throw ValidationException::withMessages([
                    'order_id' => 'This order already has an active production schedule.',
                ]);
            }

            $hasOverlap = ProductionSchedule::where('craftsman_id', $craftsman->id)
                ->whereNotIn('status', ['cancelled', 'completed'])
                ->where('scheduled_start', '<', $validated['scheduled_end'])
                ->where('scheduled_end', '>', $validated['scheduled_start'])
                ->exists();

            if ($hasOverlap) {
                throw ValidationException::withMessages([
                    'craftsman_id' => 'This craftsman already has a production assignment during the selected period.',
                ]);
            }

            ProductionSchedule::create([
                'order_id' => $order->id,
                'scheduled_by' => auth()->id(),
                'craftsman_id' => $craftsman->id,
                'scheduled_start' => $validated['scheduled_start'],
                'scheduled_end' => $validated['scheduled_end'],
                'status' => 'scheduled',
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('admin.production-schedules.index')
            ->with('success', 'Production schedule created and craftsman assigned successfully.');
    }
}
