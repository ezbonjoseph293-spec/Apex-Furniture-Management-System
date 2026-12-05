<?php

namespace App\Http\Controllers\Designer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DesignerController extends Controller
{
    public function dashboard(Request $request)
    {
        $designer = $request->user();

        $orders = $designer->designerOrders()
            ->with([
                'client.user',
                'salesManager',
                'items.productLine.category',
                'orderRevisions.changedBy',
                'designFiles.uploader',
            ])
            ->whereIn('status', [
                'confirmed',
                'design',
                'design_approved',
            ])
            ->latest('created_at')
            ->paginate(10);

        return view('dashboards.designer', compact(
            'designer',
            'orders'
        ));
    }
}
