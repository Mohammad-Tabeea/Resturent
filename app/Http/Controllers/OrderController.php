<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderRequest;
use App\Models\Order;
use App\Models\RestaurantTable;
use App\Services\OrderService;

class OrderController extends Controller
{
    public function checkout()
    {
        $tables = RestaurantTable::query()
            ->where('is_active', true)
            ->whereDoesntHave('activeAssignment')
            ->orderBy('name')
            ->get();

        return view('food.checkout', compact('tables'));
    }

    public function store(OrderRequest $request, OrderService $service)
    {
        $order = $service->create(
            $request->user(),
            \App\DTOs\OrderDTO::fromArray($request->validated())
        );

        return redirect()->route('order.success', $order->id);
    }

    public function success(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);

        return view('food.order-success', compact('order'));
    }
}
