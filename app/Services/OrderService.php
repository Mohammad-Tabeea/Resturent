<?php

namespace App\Services;

use App\DTOs\OrderDTO;
use App\Models\Order;
use App\Models\User;
use Exception;

class OrderService
{
    public function create(User $user, OrderDTO $dto)
    {
        $order = Order::create([
            'user_id' => $user->id,
            'type' => $dto->type,
            'restaurant_table_id' => $dto->table_id ?? null,
            'status' => 'pending',
        ]);

        // 🟢 DELIVERY فقط
        if ($dto->type === 'delivery') {

            $cart = $user->cart()->with('items.food')->first();

            if (! $cart || $cart->items->isEmpty()) {
                throw new Exception('Cart is empty');
            }

            $total = 0;

            foreach ($cart->items as $item) {

                $order->items()->create([
                    'food_id' => $item->food_id,
                    'quantity' => $item->quantity,
                    'price' => $item->food->price,
                ]);

                $total += $item->quantity * $item->food->price;
            }

            $order->update(['total' => $total]);

            $cart->items()->delete();
        }

        return $order;
    }
}
