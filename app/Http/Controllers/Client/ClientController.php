<?php

namespace App\Http\Controllers\Client;

use App\Models\Payment;
use App\Http\Controllers\Controller;
use App\Models\DesignFile;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ClientController extends Controller
{
    /**
     * Display the authenticated client's dashboard.
     */
    

/**
 * Display the authenticated client's dashboard.
 */
    public function dashboard(Request $request)
    {
        $user = $request->user();

        $client = $user->client;

        abort_unless($client, 403, 'Client profile not found.');

        $orders = $client->orders()
            ->with([
                'salesManager',
                'designer',
                'items.productLine.category',
                'designFiles.uploader',
                'designFiles.reviewer',
                'statusHistories.changedBy',
                'invoices.payments.receiver',
            ])
            ->latest('created_at')
            ->paginate(10);

        // Retrieve only invoices belonging to this authenticated client.
        $invoices = $client->invoices()
            ->with([
                'payments.receiver',
                'order',
            ])
            ->latest('created_at')
            ->get();

        // Exclude cancelled invoices from financial summaries.
        $activeInvoices = $invoices->where('status', '!=', 'cancelled');

        $totalInvoiced = (float) $activeInvoices->sum('total_amount');

        $totalReceived = (float) $activeInvoices->sum(
            fn ($invoice) => $invoice->amount_paid
        );

        $outstandingBalance = (float) $activeInvoices->sum(
            fn ($invoice) => $invoice->balance
        );

        return view('dashboards.client', compact(
            'client',
            'orders',
            'invoices',
            'totalInvoiced',
            'totalReceived',
            'outstandingBalance'
        ));
    }



    /**
     * Approve a submitted design or request revisions.
     */
    public function reviewDesign(Request $request, DesignFile $designFile)
    {
        $validated = $request->validate([
            'decision' => [
                'required',
                'in:approved,rejected',
            ],
            'review_notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        $client = $request->user()->client;

        abort_unless($client, 403, 'Client profile not found.');

        DB::transaction(function () use (
            $designFile,
            $client,
            $request,
            $validated
        ) {
            $file = DesignFile::whereKey($designFile->id)
                ->lockForUpdate()
                ->firstOrFail();

            $order = Order::whereKey($file->order_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Ensure this design belongs to the authenticated client.
            if ($order->client_id !== $client->id) {
                abort(404);
            }

            if ($file->status !== 'submitted') {
                throw ValidationException::withMessages([
                    'decision' => 'Only submitted designs can be reviewed.',
                ]);
            }

            if ($order->status !== 'design') {
                throw ValidationException::withMessages([
                    'decision' => 'This order is not currently awaiting design approval.',
                ]);
            }

            $decision = $validated['decision'];

            $file->update([
                'status' => $decision,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
                'approved_at' => $decision === 'approved' ? now() : null,
                'review_notes' => $validated['review_notes'] ?? null,
            ]);

            if ($decision === 'approved') {
                $order->update([
                    'status' => 'design_approved',
                ]);

                $order->statusHistories()->create([
                    'old_status' => 'design',
                    'new_status' => 'design_approved',
                    'changed_by' => $request->user()->id,
                    'reason' => 'Client approved design revision '
                        . $file->revision_number . '.',
                ]);
            }
        });

        return redirect()
            ->route('client.dashboard')
            ->with(
                'success',
                $validated['decision'] === 'approved'
                    ? 'Design approved successfully.'
                    : 'Design changes requested successfully.'
            );
    }


    /**
     * Display a payment receipt belonging to the authenticated client.
     */
    public function receipt(Request $request, Payment $payment)
    {
        $client = $request->user()->client;

        abort_unless($client, 403, 'Client profile not found.');

        // Verify that this payment belongs to the authenticated client.
        $payment->load([
            'invoice.client.user',
            'invoice.order',
            'receiver',
        ]);

        abort_unless(
            $payment->invoice->client_id === $client->id,
            404
        );

        return view('client.payments.receipt', compact('payment'));
    }

}
