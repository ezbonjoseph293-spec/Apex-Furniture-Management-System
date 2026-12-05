<?php

namespace App\Http\Controllers\Designer;

use App\Http\Controllers\Controller;
use App\Models\DesignFile;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DesignFileController extends Controller
{
    /**
     * Upload a new design file for an assigned order.
     */
    public function store(Request $request, Order $order)
    {
        abort_unless(
            $order->designer_id === $request->user()->id,
            404
        );

        if (! in_array($order->status, ['confirmed', 'design'], true)) {
            return back()->withErrors([
                'design_file' => 'Design uploads are not allowed for this order at its current stage.',
            ]);
        }

        $validated = $request->validate([
            'design_file' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png,webp',
                'max:20480',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        $uploadedFile = $request->file('design_file');

        $filePath = $uploadedFile->store(
            "design-files/orders/{$order->id}",
            'public'
        );

        try {
            DB::transaction(function () use (
                $order,
                $request,
                $uploadedFile,
                $filePath,
                $validated
            ) {
                $lockedOrder = Order::whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $nextRevision = ((int) $lockedOrder->designFiles()
                    ->max('revision_number')) + 1;

                DesignFile::create([
                    'order_id' => $lockedOrder->id,
                    'uploaded_by' => $request->user()->id,
                    'original_name' => $uploadedFile->getClientOriginalName(),
                    'file_path' => $filePath,
                    'file_type' => strtolower(
                        $uploadedFile->getClientOriginalExtension()
                    ),
                    'revision_number' => $nextRevision,
                    'status' => 'draft',
                    'notes' => $validated['notes'] ?? null,
                ]);
            });
        } catch (\Throwable $exception) {
            Storage::disk('public')->delete($filePath);

            throw $exception;
        }

        return back()->with(
            'success',
            'Design uploaded successfully as a new revision.'
        );
    }

    /**
     * Submit a draft design for client review.
     */
    public function submit(Request $request, DesignFile $designFile)
    {
        abort_unless(
            $designFile->order->designer_id === $request->user()->id,
            404
        );

        if ($designFile->status !== 'draft') {
            return back()->withErrors([
                'design_file' => 'Only draft designs can be submitted.',
            ]);
        }

        if (! in_array($designFile->order->status, [
            'confirmed',
            'design',
        ], true)) {
            return back()->withErrors([
                'design_file' => 'This order is not currently accepting design submissions.',
            ]);
        }

        DB::transaction(function () use ($designFile) {
            $file = DesignFile::whereKey($designFile->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($file->status !== 'draft') {
                abort(403, 'This design has already been submitted.');
            }

            $file->update([
                'status' => 'submitted',
                'submitted_at' => now(),
            ]);

            $order = Order::whereKey($file->order_id)
                ->lockForUpdate()
                ->firstOrFail();


            if (! in_array($order->status, ['confirmed', 'design'], true)) {
                abort(403, 'This order is no longer accepting design submissions.');
            }

            if ($order->status === 'confirmed') {
                $order->update([
                    'status' => 'design',
                ]);

                $order->statusHistories()->create([
                    'old_status' => 'confirmed',
                    'new_status' => 'design',
                    'changed_by' => $file->uploaded_by,
                    'reason' => 'Designer submitted a design for client review.',
                ]);
            }
        });

        return back()->with(
            'success',
            'Design submitted successfully for client review.'
        );
    }
}
