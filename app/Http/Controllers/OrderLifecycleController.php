<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderTransitionRequest;
use App\Models\Order;
use App\Services\OrderLifecycleService;
use Illuminate\Http\Request;

class OrderLifecycleController extends Controller
{
    public function transition(
        OrderTransitionRequest $request,
        Order $order,
        OrderLifecycleService $service
    ) {
        $service->transition(
            $order,
            $request->user(),
            $request->validated('status'),
            $request->validated('reason')
        );

        return back()->with('success', 'Order status updated successfully.');
    }

    public function complete(
        Request $request,
        Order $order,
        OrderLifecycleService $service
    ) {
        $service->completeWithCashPayment($order, $request->user());

        return back()->with('success', 'Cash payment recorded and order completed.');
    }

    public function cancel(
        Request $request,
        Order $order,
        OrderLifecycleService $service
    ) {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $service->cancel($order, $request->user(), $validated['reason']);

        return back()->with('success', 'Order cancelled successfully.');
    }
}
