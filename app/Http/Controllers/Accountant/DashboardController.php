<?php

namespace App\Http\Controllers\Accountant;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $invoices = Invoice::where('status', '!=', 'cancelled')
            ->withSum('payments', 'amount')
            ->get();

        $totalInvoiced = (float) $invoices->sum('total_amount');

        $totalReceived = (float) $invoices->sum(
            fn ($invoice) => (float) $invoice->payments_sum_amount
        );

        $outstandingBalance = max(0, $totalInvoiced - $totalReceived);

        $overdueInvoices = Invoice::where('status', '!=', 'cancelled')
            ->whereIn('status', ['unpaid', 'partially_paid', 'overdue'])
            ->whereDate('due_date', '<', today())
            ->count();

        $totalInvoices = $invoices->count();

        $recentPayments = Payment::with([
                'invoice.client.user',
                'receiver',
            ])
            ->latest('payment_date')
            ->take(8)
            ->get();

        $recentInvoices = Invoice::with([
                'client.user',
                'order',
                'payments',
            ])
            ->latest()
            ->take(8)
            ->get();

        return view('dashboards.accountant', compact(
            'totalInvoiced',
            'totalReceived',
            'outstandingBalance',
            'overdueInvoices',
            'totalInvoices',
            'recentPayments',
            'recentInvoices'
        ));
    }
}
