<x-layouts.app>
<x-navbar />
<section class="cart-page">
<h1>Your Cart</h1>
@if($cart && $cart->items->count())
@php($cartTotal=0)
<table class="cart-table">
<thead><tr><th>Food</th><th>Price</th><th>Qty</th><th>Total</th><th>Action</th></tr></thead>
<tbody>
@foreach($cart->items as $item)
@php
$basePrice=(float)($item->foodSize?->price ?? $item->food->price);
$offer=$item->food->activeOffer;
$discount=$offer ? (float)$offer->discount_percentage : 0;
$finalPrice=round($basePrice*(1-$discount/100),2);
$lineTotal=round($finalPrice*$item->quantity,2);
$cartTotal+=$lineTotal;
@endphp
<tr>
<td>{{ $item->food->name }} @if($item->foodSize) — {{ $item->foodSize->name }} @endif</td>
<td>
@if($offer)
<del>\${{ number_format($basePrice,2) }}</del>
<strong>\${{ number_format($finalPrice,2) }}</strong>
<small>{{ number_format($discount,0) }}% OFF</small>
@else
\${{ number_format($basePrice,2) }}
@endif
</td>
<td>{{ $item->quantity }}</td><td>\${{ number_format($lineTotal,2) }}</td>
<td><form method="POST" action="{{ route('cart.remove',$item->id) }}">@csrf @method('DELETE')<button>Remove</button></form></td>
</tr>
@endforeach
</tbody>
</table>
<p class="cart-total">Total: \${{ number_format($cartTotal,2) }}</p>
<a href="{{ route('checkout') }}" class="btn">Checkout</a>
@else
<p>Your cart is empty</p>
@endif
</section>
</x-layouts.app>
