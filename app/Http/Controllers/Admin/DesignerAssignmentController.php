<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class DesignerAssignmentController extends Controller
{
    public function index()
    {
        $orders = Order::with([
            'client.user',
            'salesManager',
            'designer',
        ])
            ->whereIn('status', [
                'confirmed',
                'design',
                'design_approved',
            ])
            ->latest()
            ->paginate(15);

        $designers = User::where('role', 'designer')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.designer-assignments.index', compact(
            'orders',
            'designers'
        ));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'designer_id' => [
                'required',
                'exists:users,id',
            ],
        ]);

        $designer = User::whereKey($validated['designer_id'])
            ->where('role', 'designer')
            ->where('is_active', true)
            ->first();

        if (! $designer) {
            throw ValidationException::withMessages([
                'designer_id' => 'Please select an active Designer account.',
            ]);
        }

        if (! in_array($order->status, [
            'confirmed',
            'design',
        ], true)) {
            throw ValidationException::withMessages([
                'designer_id' => 'Only orders awaiting design work can be assigned or reassigned.',
            ]);
        }

        $order->update([
            'designer_id' => $designer->id,
        ]);

        return redirect()
            ->route('admin.designer-assignments.index')
            ->with('success', 'Designer assigned successfully.');
    }
}
