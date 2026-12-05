<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function dailySales(Request $request)
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date'],
        ]);

        $date = $validated['date'] ?? today()->toDateString();

        $orders = Order::with([
            'client.user',
            'salesManager',
        ])
            ->whereDate('order_date', $date)
            ->orderByDesc('created_at')
            ->get();

        $totalOrders = $orders->count();

        $totalSales = $orders
            ->where('status', '!=', 'cancelled')
            ->sum('total_amount');

        return view('admin.reports.daily-sales', compact(
            'date',
            'orders',
            'totalOrders',
            'totalSales'
        ));
    }


    public function printDailySales(Request $request)
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date'],
        ]);

        $date = $validated['date'] ?? today()->toDateString();

        $orders = Order::with([
            'client.user',
            'salesManager',
        ])
            ->whereDate('order_date', $date)
            ->orderByDesc('created_at')
            ->get();

        $totalOrders = $orders->count();

        $totalSales = $orders
            ->where('status', '!=', 'cancelled')
            ->sum('total_amount');

        return view('admin.reports.print-daily-sales', compact(
            'date',
            'orders',
            'totalOrders',
            'totalSales'
        ));
    }



    public function exportDailySales(Request $request, string $format)
    {
        abort_unless(in_array($format, ['csv', 'xlsx']), 404);

        $validated = $request->validate([
            'date' => ['nullable', 'date'],
        ]);

        $date = $validated['date'] ?? today()->toDateString();

        $orders = Order::with([
            'client.user',
            'salesManager',
        ])
            ->whereDate('order_date', $date)
            ->orderByDesc('created_at')
            ->get();

        $rows = [
            [
                'Order Number',
                'Client',
                'Sales Manager',
                'Order Date',
                'Delivery Date',
                'Status',
                'Order Value (UGX)',
            ],
        ];

        foreach ($orders as $order) {
            $rows[] = [
                $order->order_number,
                $order->client?->user?->name ?? 'N/A',
                $order->salesManager?->name ?? 'N/A',
                $order->order_date->format('d M Y'),
                $order->required_delivery_date->format('d M Y'),
                ucwords(str_replace('_', ' ', $order->status)),
                (float) $order->total_amount,
            ];
        }

        return $this->downloadReport(
            $rows,
            "daily-sales-{$date}",
            $format
        );
    }


    private function downloadReport(array $rows, string $filename, string $format)
    {
        if ($format === 'csv') {
            return response()->streamDownload(function () use ($rows) {
                $output = fopen('php://output', 'w');

                // UTF-8 BOM for spreadsheet compatibility.
                fwrite($output, "\xEF\xBB\xBF");

                foreach ($rows as $row) {
                    fputcsv($output, $row);
                }

                fclose($output);
            }, $filename . '.csv', [
                'Content-Type' => 'text/csv; charset=UTF-8',
            ]);
        }

        $filePath = tempnam(sys_get_temp_dir(), 'apex_report_');

        $zip = new \ZipArchive();

       if ($zip->open(
            $filePath,
            \ZipArchive::CREATE | \ZipArchive::OVERWRITE
        ) !== true) {
            unlink($filePath);
            abort(500, 'Unable to generate Excel report.');
        }

        $sheetRows = '';

        foreach ($rows as $rowIndex => $row) {
            $excelRow = $rowIndex + 1;
            $sheetRows .= '<row r="' . $excelRow . '">';

            foreach ($row as $columnIndex => $value) {
                $column = '';
                $number = $columnIndex + 1;

                while ($number > 0) {
                    $remainder = ($number - 1) % 26;
                    $column = chr(65 + $remainder) . $column;
                    $number = intdiv($number - 1, 26);
                }

                $cell = $column . $excelRow;

                if (is_numeric($value)) {
                    $sheetRows .= '<c r="' . $cell . '"><v>'
                        . $value . '</v></c>';
                } else {
                    $escaped = htmlspecialchars(
                        (string) $value,
                        ENT_XML1 | ENT_COMPAT,
                        'UTF-8'
                    );

                    $sheetRows .= '<c r="' . $cell . '" t="inlineStr">'
                        . '<is><t xml:space="preserve">'
                        . $escaped
                        . '</t></is></c>';
                }
            }

            $sheetRows .= '</row>';
        }

        $zip->addFromString(
            '[Content_Types].xml',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '</Types>'
        );

        $zip->addFromString(
            '_rels/.rels',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>'
        );

        $zip->addFromString(
            'xl/workbook.xml',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
            . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="Daily Sales" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>'
        );

        $zip->addFromString(
            'xl/_rels/workbook.xml.rels',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '</Relationships>'
        );

        $zip->addFromString(
            'xl/worksheets/sheet1.xml',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetData>' . $sheetRows . '</sheetData>'
            . '</worksheet>'
        );

        $zip->close();

    // Remove any accidental output before sending the Excel file.
    if (ob_get_level() > 0 && ob_get_length() > 0) {
        ob_clean();
    }

    return response()
        ->download($filePath, $filename . '.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])
        ->deleteFileAfterSend(true);
        }



    public function productionPipeline()
    {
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

        $pipelineData = Order::selectRaw('
                status,
                COUNT(*) as total_orders,
                SUM(total_amount) as total_value
            ')
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        $pipeline = collect($statuses)->map(function ($status) use ($pipelineData) {
            $data = $pipelineData->get($status);

            return [
                'status' => $status,
                'total_orders' => $data->total_orders ?? 0,
                'total_value' => $data->total_value ?? 0,
            ];
        });

        $totalOrders = $pipeline->sum('total_orders');

        $totalValue = $pipeline
            ->where('status', '!=', 'cancelled')
            ->sum('total_value');

        return view('admin.reports.production-pipeline', compact(
            'pipeline',
            'totalOrders',
            'totalValue'
        ));
    }

    public function printProductionPipeline()
    {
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

        $pipelineData = Order::selectRaw('
                status,
                COUNT(*) as total_orders,
                SUM(total_amount) as total_value
            ')
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        $pipeline = collect($statuses)->map(function ($status) use ($pipelineData) {
            $data = $pipelineData->get($status);

            return [
                'status' => $status,
                'total_orders' => $data->total_orders ?? 0,
                'total_value' => $data->total_value ?? 0,
            ];
        });

        $totalOrders = $pipeline->sum('total_orders');

        $totalValue = $pipeline
            ->where('status', '!=', 'cancelled')
            ->sum('total_value');

        return view('admin.reports.print-production-pipeline', compact(
            'pipeline',
            'totalOrders',
            'totalValue'
        ));
    }


    public function exportProductionPipeline(string $format)
    {
        abort_unless(in_array($format, ['csv', 'xlsx']), 404);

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

        $pipelineData = Order::selectRaw('
                status,
                COUNT(*) as total_orders,
                SUM(total_amount) as total_value
            ')
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        $rows = [
            ['Production Stage', 'Total Orders', 'Total Order Value (UGX)'],
        ];

        foreach ($statuses as $status) {
            $data = $pipelineData->get($status);

            $rows[] = [
                ucwords(str_replace('_', ' ', $status)),
                (int) ($data->total_orders ?? 0),
                (float) ($data->total_value ?? 0),
            ];
        }

        return $this->downloadReport(
            $rows,
            'production-pipeline',
            $format
        );
    }



    public function unpaidInvoices()
    {
        $invoices = Invoice::with([
            'client.user',
            'order',
            'payments',
        ])
            ->whereIn('status', [
                'unpaid',
                'partially_paid',
                'overdue',
            ])
            ->orderBy('due_date')
            ->get();

        $totalInvoices = $invoices->count();

        $totalOutstanding = $invoices->sum(
            fn ($invoice) => $invoice->balance
        );

        return view('admin.reports.unpaid-invoices', compact(
            'invoices',
            'totalInvoices',
            'totalOutstanding'
        ));
    }


    public function printUnpaidInvoices()
    {
        $invoices = Invoice::with([
            'client.user',
            'order',
            'payments',
        ])
            ->whereIn('status', [
                'unpaid',
                'partially_paid',
                'overdue',
            ])
            ->orderBy('due_date')
            ->get();

        $totalInvoices = $invoices->count();

        $totalOutstanding = $invoices->sum(
            fn ($invoice) => $invoice->balance
        );

        return view('admin.reports.print-unpaid-invoices', compact(
            'invoices',
            'totalInvoices',
            'totalOutstanding'
        ));
    }




    public function exportUnpaidInvoices(string $format)
    {
        abort_unless(in_array($format, ['csv', 'xlsx']), 404);

        $invoices = Invoice::with([
            'client.user',
            'order',
            'payments',
        ])
            ->whereIn('status', [
                'unpaid',
                'partially_paid',
                'overdue',
            ])
            ->orderBy('due_date')
            ->get();

        $rows = [
            [
                'Invoice Number',
                'Client',
                'Order Number',
                'Issue Date',
                'Due Date',
                'Status',
                'Invoice Total (UGX)',
                'Amount Paid (UGX)',
                'Outstanding Balance (UGX)',
            ],
        ];

        foreach ($invoices as $invoice) {
            $rows[] = [
                $invoice->invoice_number,
                $invoice->client?->user?->name ?? 'N/A',
                $invoice->order?->order_number ?? 'N/A',
                $invoice->issue_date,
                $invoice->due_date,
                ucwords(str_replace('_', ' ', $invoice->status)),
                (float) $invoice->total_amount,
                (float) $invoice->amount_paid,
                (float) $invoice->balance,
            ];
        }

        return $this->downloadReport(
            $rows,
            'unpaid-invoices',
            $format
        );
    }

    public function monthlyRevenue(Request $request)
    {
        $validated = $request->validate([
            'year' => ['nullable', 'integer', 'min:2000', 'max:' . today()->year],
        ]);

        $year = $validated['year'] ?? today()->year;

        $revenueData = Payment::selectRaw('
                MONTH(payment_date) as month,
                COUNT(*) as total_payments,
                SUM(amount) as total_revenue
            ')
            ->whereYear('payment_date', $year)
            ->groupByRaw('MONTH(payment_date)')
            ->get()
            ->keyBy('month');

        $monthlyRevenue = collect(range(1, 12))->map(function ($month) use ($revenueData) {
            $data = $revenueData->get($month);

            return [
                'month' => \Carbon\Carbon::create()->month($month)->format('F'),
                'total_payments' => $data->total_payments ?? 0,
                'total_revenue' => $data->total_revenue ?? 0,
            ];
        });

        $totalRevenue = $monthlyRevenue->sum('total_revenue');
        $totalPayments = $monthlyRevenue->sum('total_payments');

        return view('admin.reports.monthly-revenue', compact(
            'year',
            'monthlyRevenue',
            'totalRevenue',
            'totalPayments'
        ));
    }


    public function printMonthlyRevenue(Request $request)
    {
        $validated = $request->validate([
            'year' => ['nullable', 'integer', 'min:2000', 'max:' . today()->year],
        ]);

        $year = $validated['year'] ?? today()->year;

        $revenueData = Payment::selectRaw('
                MONTH(payment_date) as month,
                COUNT(*) as total_payments,
                SUM(amount) as total_revenue
            ')
            ->whereYear('payment_date', $year)
            ->groupByRaw('MONTH(payment_date)')
            ->get()
            ->keyBy('month');

        $monthlyRevenue = collect(range(1, 12))->map(function ($month) use ($revenueData) {
            $data = $revenueData->get($month);

            return [
                'month' => \Carbon\Carbon::create()->month($month)->format('F'),
                'total_payments' => $data->total_payments ?? 0,
                'total_revenue' => $data->total_revenue ?? 0,
            ];
        });

        $totalRevenue = $monthlyRevenue->sum('total_revenue');
        $totalPayments = $monthlyRevenue->sum('total_payments');

        return view('admin.reports.print-monthly-revenue', compact(
            'year',
            'monthlyRevenue',
            'totalRevenue',
            'totalPayments'
        ));
    }


    public function exportMonthlyRevenue(Request $request, string $format)
    {
        abort_unless(in_array($format, ['csv', 'xlsx']), 404);

        $validated = $request->validate([
            'year' => ['nullable', 'integer', 'min:2000', 'max:' . today()->year],
        ]);

        $year = $validated['year'] ?? today()->year;

        $revenueData = Payment::selectRaw('
                MONTH(payment_date) as month,
                COUNT(*) as total_payments,
                SUM(amount) as total_revenue
            ')
            ->whereYear('payment_date', $year)
            ->groupByRaw('MONTH(payment_date)')
            ->get()
            ->keyBy('month');

        $rows = [
            ['Month', 'Total Payments', 'Total Revenue (UGX)'],
        ];

        foreach (range(1, 12) as $month) {
            $data = $revenueData->get($month);

            $rows[] = [
                \Carbon\Carbon::create()->month($month)->format('F'),
                (int) ($data->total_payments ?? 0),
                (float) ($data->total_revenue ?? 0),
            ];
        }

        return $this->downloadReport(
            $rows,
            "monthly-revenue-{$year}",
            $format
        );
    }



}
