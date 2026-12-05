<?php

namespace App\Http\Controllers\Accountant;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    public function store(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'amount' => [
                'required',
                'numeric',
                'gt:0',
                'decimal:0,2',
            ],

            'payment_method' => [
                'required',
                'in:cash,bank_transfer,mobile_money,card,other',
            ],

            'transaction_reference' => [
                'nullable',
                'string',
                'max:255',
            ],

            'payment_date' => [
                'required',
                'date',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        DB::transaction(function () use ($validated, $invoice, $request) {

            $lockedInvoice = Invoice::whereKey($invoice->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (in_array($lockedInvoice->status, ['paid', 'cancelled'])) {
                throw ValidationException::withMessages([
                    'amount' => 'This invoice cannot receive additional payments.',
                ]);
            }

            $amountPaid = (float) $lockedInvoice->payments()->sum('amount');

            $balance = max(
                0,
                (float) $lockedInvoice->total_amount - $amountPaid
            );

            $paymentAmount = (float) $validated['amount'];

            if ($paymentAmount > $balance) {
                throw ValidationException::withMessages([
                    'amount' => 'The payment exceeds the outstanding invoice balance of UGX '
                        . number_format($balance) . '.',
                ]);
            }

            Payment::create([
                'payment_reference' => 'PAY-'
                    . now()->format('Ymd')
                    . '-'
                    . Str::upper(Str::random(6)),

                'invoice_id' => $lockedInvoice->id,

                'received_by' => $request->user()->id,

                'amount' => $paymentAmount,

                'payment_method' => $validated['payment_method'],

                'transaction_reference' => $validated['transaction_reference'] ?? null,

                'payment_date' => $validated['payment_date'],

                'notes' => $validated['notes'] ?? null,
            ]);

            $newAmountPaid = $amountPaid + $paymentAmount;

            $newBalance = max(
                0,
                (float) $lockedInvoice->total_amount - $newAmountPaid
            );

            if ($newBalance <= 0) {
                $newStatus = 'paid';
            } elseif ($lockedInvoice->due_date->isPast()) {
                $newStatus = 'overdue';
            } else {
                $newStatus = 'partially_paid';
            }

            $lockedInvoice->update([
                'status' => $newStatus,
            ]);
        });

        return redirect()
            ->route('accountant.invoices.show', $invoice)
            ->with('success', 'Payment recorded successfully.');
    }

    public function receipt(Payment $payment)
    {
        $payment->load([
            'invoice.client.user',
            'invoice.order',
            'receiver',
        ]);

        return view('accountant.payments.receipt', compact('payment'));
    }

}