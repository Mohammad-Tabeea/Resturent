<?php

namespace App\Services;

use App\DTOs\OrderDTO;
use App\Events\OrderPlaced;
use App\Models\ActiveTableAssignment;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\RestaurantTable;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function create(User $user, OrderDTO $dto): Order
    {
        return DB::transaction(function () use ($user, $dto) {
            $cart = Cart::query()
                ->where('user_id', $user->id)
                ->with(['items.food.activeOffers', 'items.food.sizes', 'items.foodSize'])
                ->lockForUpdate()
                ->first();

            if (!$cart || $cart->items->isEmpty()) {
                throw ValidationException::withMessages(['cart' => 'Your cart is empty.']);
            }

            $table = null;
            if ($dto->type === 'dinein') {
                $table = RestaurantTable::query()
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->findOrFail($dto->table_id);

                if (ActiveTableAssignment::query()->where('restaurant_table_id', $table->id)->exists()) {
                    throw ValidationException::withMessages(['table_id' => 'This table is already occupied.']);
                }
            }

            $subtotal = 0.0;
            $discountTotal = 0.0;
            $pricedItems = [];

            foreach ($cart->items as $cartItem) {
                $food = $cartItem->food;
                if (!$food || !$food->is_available) {
                    throw ValidationException::withMessages(['cart' => 'A product in your cart is no longer available.']);
                }

                $size = $cartItem->foodSize;
                if ($size && (int) $size->food_id !== (int) $food->id) {
                    throw ValidationException::withMessages(['cart' => 'A selected size does not belong to its product.']);
                }

                $originalUnitPrice = (float) ($size?->price ?? $food->price);
                $offer = $food->activeOffer;
                $discountPercentage = $offer ? (float) $offer->discount_percentage : 0.0;
                $finalUnitPrice = round($originalUnitPrice * (1 - $discountPercentage / 100), 2);
                $lineOriginal = round($originalUnitPrice * $cartItem->quantity, 2);
                $lineFinal = round($finalUnitPrice * $cartItem->quantity, 2);
                $lineDiscount = round($lineOriginal - $lineFinal, 2);

                $subtotal += $lineOriginal;
                $discountTotal += $lineDiscount;
                $pricedItems[] = [
                    'cart_item' => $cartItem,
                    'food' => $food,
                    'size' => $size,
                    'offer' => $offer,
                    'original_unit_price' => $originalUnitPrice,
                    'discount_percentage' => $discountPercentage,
                    'final_unit_price' => $finalUnitPrice,
                    'line_total' => $lineFinal,
                    'line_discount' => $lineDiscount,
                ];
            }

            $deliveryFee = $dto->type === 'delivery' ? 200.00 : 0.00;
            $total = round($subtotal - $discountTotal + $deliveryFee, 2);

            $order = Order::create([
                'order_number' => 'ORD-' . Str::upper(Str::random(12)),
                'user_id' => $user->id,
                'customer_name' => $dto->customer_name,
                'customer_phone' => $dto->customer_phone,
                'type' => $dto->type,
                'status' => 'received',
                'payment_status' => 'unpaid',
                'payment_method' => 'cash',
                'restaurant_table_id' => $table?->id,
                'subtotal' => round($subtotal, 2),
                'discount_total' => round($discountTotal, 2),
                'delivery_fee' => $deliveryFee,
                'total' => $total,
                'delivery_address' => $dto->delivery_address,
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'from_status' => null,
                'to_status' => 'received',
                'changed_by' => $user->id,
                'metadata' => ['source' => 'checkout'],
                'created_at' => now(),
            ]);

            foreach ($pricedItems as $priced) {
                $item = $priced['cart_item'];
                $food = $priced['food'];
                $size = $priced['size'];
                $offer = $priced['offer'];

                $order->items()->create([
                    'food_id' => $food->id,
                    'food_size_id' => $size?->id,
                    'food_name_snapshot' => $food->name,
                    'size_name_snapshot' => $size?->name,
                    'customizations_snapshot' => $item->customizations,
                    'special_instructions' => $item->special_instructions,
                    'quantity' => $item->quantity,
                    'unit_price' => $priced['final_unit_price'],
                    'line_total' => $priced['line_total'],
                    'original_unit_price' => $priced['original_unit_price'],
                    'discount_amount' => $priced['line_discount'],
                    'offer_discount_percentage' => $priced['discount_percentage'],
                    'offer_id' => $offer?->id,
                    'offer_title_snapshot' => $offer?->title,
                ]);
            }

            if ($table) {
                ActiveTableAssignment::create([
                    'restaurant_table_id' => $table->id,
                    'order_id' => $order->id,
                    'assigned_by' => $user->id,
                    'assigned_at' => now(),
                ]);
            }

            $cart->items()->delete();

            $orderId = $order->id;
            DB::afterCommit(static function () use ($orderId): void {
                $placedOrder = Order::query()->with('user')->find($orderId);
                if ($placedOrder) {
                    OrderPlaced::dispatch($placedOrder);
                }
            });

            return $order->load('items');
        }, 3);
    }
}
