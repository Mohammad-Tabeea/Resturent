<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceDeskController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $canManageAll = $user->hasAnyRole(['admin', 'manager']);

        $readyDineInOrders = collect();
        if ($canManageAll || $user->hasRole('waiter')) {
            $readyDineInOrders = Order::query()
                ->with(['items', 'table'])
                ->where('type', 'dinein')
                ->where('status', 'ready')
                ->orderBy('updated_at')
                ->get();
        }

        $paymentOrders = collect();
        if ($canManageAll || $user->hasRole('cashier')) {
            $paymentOrders = Order::query()
                ->with(['items', 'table', 'deliveryAssignment.courier'])
                ->whereIn('status', ['served', 'delivered'])
                ->where('payment_status', 'unpaid')
                ->whereDoesntHave('payment')
                ->orderBy('updated_at')
                ->get();
        }

        return view('dashboard.service-desk', compact('readyDineInOrders', 'paymentOrders', 'canManageAll'));
    }
}
