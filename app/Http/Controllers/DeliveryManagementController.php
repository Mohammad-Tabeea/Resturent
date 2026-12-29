<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssignDeliveryRequest;
use App\Models\Order;
use App\Models\User;
use App\Services\DeliveryAssignmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DeliveryManagementController extends Controller
{
    public function index(): View
    {
        $orders = Order::query()
            ->where('type', 'delivery')
            ->with(['user', 'deliveryAssignment.courier'])
            ->latest()
            ->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        abort_unless($order->type === 'delivery', 404);

        $order->load([
            'user',
            'items.food',
            'deliveryAssignment.courier',
            'deliveryAssignment.assignedBy',
            'statusHistory.actor',
        ]);

        $couriers = User::query()
            ->where('status', 'active')
            ->whereHas('roles', fn ($query) => $query->where('name', 'delivery'))
            ->orderBy('name')
            ->get(['id', 'name', 'last_name', 'phone']);

        return view('admin.orders.show', compact('order', 'couriers'));
    }

    public function assign(
        AssignDeliveryRequest $request,
        Order $order,
        DeliveryAssignmentService $service
    ): RedirectResponse {
        $courier = User::query()->findOrFail($request->validated('courier_user_id'));

        $service->assign($order, $courier, $request->user());

        return back()->with('success', 'Delivery courier assigned successfully.');
    }
}
