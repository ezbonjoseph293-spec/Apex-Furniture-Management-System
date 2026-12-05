<?php

namespace App\Http\Controllers\Accountant;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class InvoiceController extends Controller
{
    /**
     * Display invoices with search and status filtering.
     */
    public function index(Request $request)
    {
        $query = Invoice::with([
            'order',
            'client.user',
            'creator',
            'payments',
        ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhereHas('client', function ($clientQuery) use ($search) {
                        $clientQuery->where('client_number', 'like', "%{$search}%")
                            ->orWhere('contact_person', 'like', "%{$search}%")
                            ->orWhereHas('user', function ($userQuery) use ($search) {
                                $userQuery->where('name', 'like', "%{$search}%");
                            });
                    })
                    ->orWhereHas('order', function ($orderQuery) use ($search) {
                        $orderQuery->where('order_number', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $invoices = $query->latest()->paginate(15)->withQueryString();

        return view('accountant.invoices.index', compact('invoices'));
    }

    /**
     * Show orders that can be invoiced.
     */
    public function create()
    {
        $orders = Order::with('client.user')
            ->whereIn('status', [
                'confirmed',
                'design',
                'design_approved',
                'in_production',
                'quality_check',
                'ready_for_delivery',
                'completed',
            ])
            ->whereDoesntHave('invoices')
            ->latest()
            ->paginate(15);

        return view('accountant.invoices.create', compact('orders'));
    }

    /**
     * Generate an invoice from an existing order.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => [
                'required',
                'integer',
                'exists:orders,id',
            ],
            'issue_date' => [
                'required',
                'date',
            ],
            'due_date' => [
                'required',
                'date',
                'after_or_equal:issue_date',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        $invoice = DB::transaction(function () use ($validated, $request) {

            $order = Order::whereKey($validated['order_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (in_array($order->status, ['pending', 'cancelled'])) {
                throw ValidationException::withMessages([
                    'order_id' => 'This order is not eligible for invoicing.',
                ]);
            }

            if ($order->invoices()->exists()) {
                throw ValidationException::withMessages([
                    'order_id' => 'An invoice already exists for this order.',
                ]);
            }

            if ((float) $order->total_amount <= 0) {
                throw ValidationException::withMessages([
                    'order_id' => 'The order must have a valid amount before invoicing.',
                ]);
            }

            return Invoice::create([
                'invoice_number' => 'INV-'
                    . now()->format('Ymd')
                    . '-'
                    . Str::upper(Str::random(6)),

                'order_id' => $order->id,
                'client_id' => $order->client_id,
                'created_by' => $request->user()->id,

                'issue_date' => $validated['issue_date'],
                'due_date' => $validated['due_date'],

                'total_amount' => $order->total_amount,
                'status' => 'unpaid',

                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('accountant.invoices.show', $invoice)
            ->with('success', 'Invoice generated successfully.');
    }

    /**
     * Display invoice details and payment history.
     */
    public function show(Invoice $invoice)
    {
        $invoice->load([
            'order.items.productLine',
            'client.user',
            'creator',
            'payments.receiver',
        ]);

        return view('accountant.invoices.show', compact('invoice'));
    }
}
