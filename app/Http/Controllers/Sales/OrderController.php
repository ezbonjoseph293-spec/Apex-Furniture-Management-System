<?php

namespace App\Http\Controllers\Sales;

use App\Services\MaterialAllocationService;
use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Order;
use App\Models\ProductLine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{

    // Display the Sales Manager dashboard.
    public function dashboard()
    {
        $totalOrders = Order::count();

        $pendingOrders = Order::where('status', 'pending')->count();

        $designOrders = Order::whereIn('status', [
            'confirmed',
            'design',
            'design_approved',
        ])->count();

        $productionOrders = Order::whereIn('status', [
            'in_production',
            'quality_check',
            'ready_for_delivery',
        ])->count();

        $completedOrders = Order::where('status', 'completed')->count();

        $overdueOrders = Order::whereDate(
            'required_delivery_date',
            '<',
            today()
        )
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->count();

        $recentOrders = Order::with('client.user')
            ->latest()
            ->take(8)
            ->get();

        $upcomingDeliveries = Order::with('client.user')
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->whereDate('required_delivery_date', '>=', today())
            ->orderBy('required_delivery_date')
            ->take(5)
            ->get();

        return view('dashboards.sales', compact(
            'totalOrders',
            'pendingOrders',
            'designOrders',
            'productionOrders',
            'completedOrders',
            'overdueOrders',
            'recentOrders',
            'upcomingDeliveries'
        ));
    }

    // Display all orders.
    public function index(Request $request)
    {
        $query = Order::with([
            'client.user',
            'salesManager',
            'items.productLine',
        ]);

        $query->when($request->filled('search'), function ($query) use ($request) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('client', function ($clientQuery) use ($search) {
                        $clientQuery->where('client_number', 'like', "%{$search}%")
                            ->orWhere('company_name', 'like', "%{$search}%")
                            ->orWhere('contact_person', 'like', "%{$search}%")
                            ->orWhereHas('user', function ($userQuery) use ($search) {
                                $userQuery->where('name', 'like', "%{$search}%")
                                    ->orWhere('email', 'like', "%{$search}%");
                            });
                    });
            });
        });

        $query->when($request->filled('status'), function ($query) use ($request) {
            $query->where('status', $request->status);
        });

        $orders = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $statuses = [
            'pending',
            'confirmed',
            'design',
            'design_approved',
            'in_production',
            'quality_check',
            'ready_for_delivery',
            'completed',
            'cancelled',
        ];

        return view('sales.orders.index', compact('orders', 'statuses'));
    }

   
    // Display a single order.
    public function show(Order $order)
    {
        $order->load([
            'client.user',
            'salesManager',
            'items.productLine.category',
            'productionSchedules',
            'statusHistories.changedBy',
            'orderRevisions.changedBy',
        ]);

       $statusTransitions = [
            'pending' => ['confirmed', 'cancelled'],
            'confirmed' => ['cancelled'],
            'design' => [],
            'design_approved' => [],
            'in_production' => [],
            'quality_check' => ['ready_for_delivery'],
            'ready_for_delivery' => ['completed'],
            'completed' => [],
            'cancelled' => [],
        ];

        $availableStatuses = $statusTransitions[$order->status] ?? [];

        return view('sales.orders.show', compact(
            'order',
            'availableStatuses'
        ));
    }


    // Display the order creation form.
    public function create()
    {
        $clients = Client::with('user')
            ->whereHas('user', function ($query) {
                $query->where('is_active', true);
            })
            ->orderBy('contact_person')
            ->get();

        $productLines = ProductLine::with('category')
            ->where('is_active', true)
            ->whereHas('category', function ($query) {
                $query->where('is_active', true);
            })
            ->orderBy('name')
            ->get();

        return view('sales.orders.create', compact(
            'clients',
            'productLines'
        ));
    }

    // Save a new order and its items.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => [
                'required',
                'exists:clients,id',
            ],

            'order_date' => [
                'required',
                'date',
            ],

            'required_delivery_date' => [
                'required',
                'date',
                'after_or_equal:order_date',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'items' => [
                'required',
                'array',
                'min:1',
            ],

            'items.*.product_line_id' => [
                'required',
                Rule::exists('product_lines', 'id')
                    ->where('is_active', true),
            ],

            'items.*.item_description' => [
                'required',
                'string',
                'max:255',
            ],

            'items.*.specifications' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
            ],

            'items.*.unit_price' => [
                'required',
                'numeric',
                'min:0',
            ],
        ]);

        $this->ensureActiveClient($validated['client_id']);
        $this->ensureActiveProductLines($validated['items']);

        // Generate a unique order number.
        do {
            $orderNumber = 'ORD-' . now()->format('Ymd') . '-'
                . strtoupper(Str::random(6));
        } while (Order::where('order_number', $orderNumber)->exists());

        DB::transaction(function () use ($validated, $orderNumber) {

            $totalAmount = 0;

            foreach ($validated['items'] as $item) {
                $totalAmount += $item['quantity'] * $item['unit_price'];
            }

            $order = Order::create([
                'order_number' => $orderNumber,
                'client_id' => $validated['client_id'],
                'sales_manager_id' => auth()->id(),
                'order_date' => $validated['order_date'],
                'required_delivery_date' => $validated['required_delivery_date'],
                'status' => 'pending',
                'total_amount' => $totalAmount,
                'notes' => $validated['notes'] ?? null,
            ]);

            $order->statusHistories()->create([
                'old_status' => null,
                'new_status' => 'pending',
                'changed_by' => auth()->id(),
                'reason' => 'Order created',
            ]);

            foreach ($validated['items'] as $item) {

                $lineTotal = $item['quantity'] * $item['unit_price'];

                $order->items()->create([
                    'product_line_id' => $item['product_line_id'],
                    'item_description' => $item['item_description'],
                    'specifications' => $item['specifications'] ?? null,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'line_total' => $lineTotal,
                ]);
            }
        });

        return redirect()
            ->route('sales.orders.index')
            ->with('success', "Order {$orderNumber} was created successfully.");
    }

    // Display the editing form for pending orders only.
    public function edit(Order $order)
    {
        abort_unless(
            $order->status === 'pending',
            403,
            'Only pending orders can be edited.'
        );

        $order->load('items.productLine');

        $clients = Client::with('user')
            ->whereHas('user', function ($query) {
                $query->where('is_active', true);
            })
            ->orderBy('contact_person')
            ->get();

        $productLines = ProductLine::with('category')
            ->where('is_active', true)
            ->whereHas('category', function ($query) {
                $query->where('is_active', true);
            })
            ->orderBy('name')
            ->get();

        return view('sales.orders.edit', compact(
            'order',
            'clients',
            'productLines'
        ));
    }

    
    // Update a pending order and record its revision history.
    public function update(Request $request, Order $order)
    {
        abort_unless(
            $order->status === 'pending',
            403,
            'Only pending orders can be edited.'
        );

        $validated = $request->validate([
            'client_id' => [
                'required',
                'exists:clients,id',
            ],

            'order_date' => [
                'required',
                'date',
            ],

            'required_delivery_date' => [
                'required',
                'date',
                'after_or_equal:order_date',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'reason' => [
                'required',
                'string',
                'max:2000',
            ],

            'items' => [
                'required',
                'array',
                'min:1',
            ],

            'items.*.product_line_id' => [
                'required',
                Rule::exists('product_lines', 'id')
                    ->where('is_active', true),
            ],

            'items.*.item_description' => [
                'required',
                'string',
                'max:255',
            ],

            'items.*.specifications' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
            ],

            'items.*.unit_price' => [
                'required',
                'numeric',
                'min:0',
            ],
        ]);

        $this->ensureActiveClient($validated['client_id']);
        $this->ensureActiveProductLines($validated['items']);

        DB::transaction(function () use ($validated, $order) {

            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->status !== 'pending') {
                abort(403, 'Only pending orders can be edited.');
            }

            // Capture the original order and items before editing.
            $lockedOrder->load('items');

            $oldValues = [
                'client_id' => $lockedOrder->client_id,
                'order_date' => $lockedOrder->order_date->format('Y-m-d'),
                'required_delivery_date' => $lockedOrder->required_delivery_date->format('Y-m-d'),
                'notes' => $lockedOrder->notes,
                'total_amount' => $lockedOrder->total_amount,
                'items' => $lockedOrder->items->map(function ($item) {
                    return [
                        'product_line_id' => $item->product_line_id,
                        'item_description' => $item->item_description,
                        'specifications' => $item->specifications,
                        'quantity' => $item->quantity,
                        'unit_price' => $item->unit_price,
                        'line_total' => $item->line_total,
                    ];
                })->values()->all(),
            ];

            $totalAmount = 0;

            foreach ($validated['items'] as $item) {
                $totalAmount += $item['quantity'] * $item['unit_price'];
            }

            $lockedOrder->update([
                'client_id' => $validated['client_id'],
                'order_date' => $validated['order_date'],
                'required_delivery_date' => $validated['required_delivery_date'],
                'total_amount' => $totalAmount,
                'notes' => $validated['notes'] ?? null,
            ]);

            // Replace existing items with the updated items.
            $lockedOrder->items()->delete();

            foreach ($validated['items'] as $item) {

                $lineTotal = $item['quantity'] * $item['unit_price'];

                $lockedOrder->items()->create([
                    'product_line_id' => $item['product_line_id'],
                    'item_description' => $item['item_description'],
                    'specifications' => $item['specifications'] ?? null,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'line_total' => $lineTotal,
                ]);
            }

            // Capture the updated order and items.
            $lockedOrder->load('items');

            $newValues = [
                'client_id' => $lockedOrder->client_id,
                'order_date' => $lockedOrder->order_date->format('Y-m-d'),
                'required_delivery_date' => $lockedOrder->required_delivery_date->format('Y-m-d'),
                'notes' => $lockedOrder->notes,
                'total_amount' => $lockedOrder->total_amount,
                'items' => $lockedOrder->items->map(function ($item) {
                    return [
                        'product_line_id' => $item->product_line_id,
                        'item_description' => $item->item_description,
                        'specifications' => $item->specifications,
                        'quantity' => $item->quantity,
                        'unit_price' => $item->unit_price,
                        'line_total' => $item->line_total,
                    ];
                })->values()->all(),
            ];

            // Save the revision history.
            $lockedOrder->orderRevisions()->create([
                'changed_by' => auth()->id(),
                'old_values' => $oldValues,
                'new_values' => $newValues,
                'reason' => $validated['reason'],
            ]);
        });

        return redirect()
            ->route('sales.orders.show', $order)
            ->with('success', "Order {$order->order_number} was updated successfully.");
    }



   
    public function updateStatus(
        Request $request,
        Order $order,
        MaterialAllocationService $materialAllocationService
    ) {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'confirmed',
                    'design',
                    'design_approved',
                    'in_production',
                    'quality_check',
                    'ready_for_delivery',
                    'completed',
                    'cancelled',
                ]),
            ],

            'reason' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        $allowedTransitions = [
            'pending' => ['confirmed', 'cancelled'],
            'confirmed' => ['cancelled'],
            'design' => [],
            'design_approved' => [],
            'in_production' => [],
            'quality_check' => ['ready_for_delivery'],
            'ready_for_delivery' => ['completed'],
            'completed' => [],
            'cancelled' => [],
        ];

        DB::transaction(function () use (
            $order,
            $validated,
            $allowedTransitions,
            $materialAllocationService
        ) {
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $oldStatus = $lockedOrder->status;
            $newStatus = $validated['status'];

            if (! in_array(
                $newStatus,
                $allowedTransitions[$oldStatus] ?? [],
                true
            )) {
                throw ValidationException::withMessages([
                    'status' => "The order cannot move from {$oldStatus} to {$newStatus}.",
                ]);
            }

            // Reserve materials before confirming an order.
            if ($oldStatus === 'pending' && $newStatus === 'confirmed') {
                $materialAllocationService->reserveForOrder($lockedOrder);
            }

            // Release unused reservations when cancelling an order.
            if ($newStatus === 'cancelled') {
                $materialAllocationService->releaseForOrder($lockedOrder);
            }

            $lockedOrder->update([
                'status' => $newStatus,
            ]);

            $lockedOrder->statusHistories()->create([
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'changed_by' => auth()->id(),
                'reason' => $validated['reason'] ?? null,
            ]);
        });

        return redirect()
            ->route('sales.orders.show', $order)
            ->with('success', 'Order status updated successfully.');
    }




    // Ensure the selected client has an active account.
    private function ensureActiveClient($clientId): void
    {
        $active = Client::whereKey($clientId)
            ->whereHas('user', function ($query) {
                $query->where('is_active', true);
            })
            ->exists();

        if (! $active) {
            throw ValidationException::withMessages([
                'client_id' => 'The selected client is inactive or unavailable.',
            ]);
        }
    }

    // Ensure all selected product lines and their categories are active.
    private function ensureActiveProductLines(array $items): void
    {
        $productLineIds = collect($items)
            ->pluck('product_line_id')
            ->unique()
            ->values();

        $activeCount = ProductLine::whereIn('id', $productLineIds)
            ->where('is_active', true)
            ->whereHas('category', function ($query) {
                $query->where('is_active', true);
            })
            ->count();

        if ($activeCount !== $productLineIds->count()) {
            throw ValidationException::withMessages([
                'items' => 'One or more selected product lines are inactive or unavailable.',
            ]);
        }
    }
}
