<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class CartController extends Controller
{
    public function index() {
        $cart=auth()->user()->cart()->with(['items.food.activeOffers','items.foodSize'])->first();
        return view('food.cart',compact('cart'));
    }
    public function add(Request $request) {
        $data=$request->validate(['food_id'=>['required','integer','exists:foods,id']]);
        $cart=auth()->user()->cart()->firstOrCreate([]);
        $item=$cart->items()->where('food_id',$data['food_id'])->whereNull('food_size_id')
            ->whereNull('customizations')->whereNull('special_instructions')->first();
        if($item) $item->increment('quantity');
        else $cart->items()->create(['food_id'=>$data['food_id'],'quantity'=>1]);
        return back();
    }
    public function remove(int $id) {
        $cart=auth()->user()->cart()->first();
        if($cart) $cart->items()->whereKey($id)->delete();
        return back();
    }
}
