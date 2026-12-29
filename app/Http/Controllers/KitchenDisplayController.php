<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\View\View;

class KitchenDisplayController extends Controller
{
    public function index(): View
    {
        $orders = Order::query()
            ->with(['items', 'table', 'deliveryAssignment.courier'])
            ->whereIn('status', ['received', 'preparing', 'ready'])
            ->orderBy('created_at')
            ->get();

        return view('dashboard.kitchen', [
            'ordersByStatus' => $orders->groupBy('status'),
            'lastUpdated' => now(),
        ]);
    }
}
