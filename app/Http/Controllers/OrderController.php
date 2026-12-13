<?php

namespace App\Http\Controllers;

use App\DTOs\OrderDTO;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function checkout()
    {
        return view('food.checkout');
    }

    public function store(Request $request)
    {
        // 🟡 حالة الطاولة: فقط حفظ بيانات مؤقتة
        if ($request->type === 'table') {

            session([
                'order_type' => 'table',
                'table_id' => null,
            ]);

            return redirect()->route('tables.select');
        }

        // 🟢 حالة delivery: إنشاء الطلب مباشرة
        $order = app(OrderService::class)->create(
            auth()->user(),
            OrderDTO::fromArray($request->all())
        );

        return redirect()->route('order.success', $order->id);
    }

    public function success(Order $order)
    {
        return view('food.order-success', compact('order'));
    }
}
