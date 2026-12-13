<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = auth()->user()
            ->cart()
            ->with('items.food')
            ->first();

        return view('food.cart', compact('cart'));
    }

    public function add(Request $request)
    {
        $cart = auth()->user()->cart()->firstOrCreate([]);

        $item = $cart->items()->where('food_id', $request->food_id)->first();

        if ($item) {
            $item->increment('quantity');
        } else {
            $cart->items()->create([
                'food_id' => $request->food_id,
                'quantity' => 1,
            ]);
        }

        return back();
    }

    public function remove($id)
    {
        auth()->user()
            ->cart()
            ->first()
            ->items()
            ->where('id', $id)
            ->delete();

        return back();
    }
}
