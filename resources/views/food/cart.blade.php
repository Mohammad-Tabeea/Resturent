<x-layouts.app>
    <x-navbar />
    <main class="cart-page">
        <h1>Your basket</h1>
        @if($cart && $cart->items->count())
            @php($cartTotal = 0)
            <div style="max-width:1100px;margin:0 auto">
                <table class="cart-table">
                    <thead><tr><th>Dish</th><th>Unit price</th><th>Quantity</th><th>Line total</th><th></th></tr></thead>
                    <tbody>
                    @foreach($cart->items as $item)
                        @php
                            $basePrice = (float) ($item->foodSize?->price ?? $item->food->price);
                            $offer = $item->food->activeOffer;
                            $discount = $offer ? (float) $offer->discount_percentage : 0;
                            $finalPrice = round($basePrice * (1 - $discount / 100), 2);
                            $lineTotal = round($finalPrice * $item->quantity, 2);
                            $cartTotal += $lineTotal;
                        @endphp
                        <tr>
                            <td><strong>{{ $item->food->name }}</strong>@if($item->foodSize)<div class="text-muted small">{{ $item->foodSize->name }}</div>@endif</td>
                            <td>@if($offer)<del>${{ number_format($basePrice, 2) }}</del> <strong>${{ number_format($finalPrice, 2) }}</strong><div><small>{{ number_format($discount, 0) }}% offer</small></div>@else${{ number_format($basePrice, 2) }}@endif</td>
                            <td>{{ $item->quantity }}</td>
                            <td><strong>${{ number_format($lineTotal, 2) }}</strong></td>
                            <td><form method="POST" action="{{ route('cart.remove', $item->id) }}">@csrf @method('DELETE')<button type="submit" aria-label="Remove {{ $item->food->name }}">Remove</button></form></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                <p class="cart-total">Subtotal <span>${{ number_format($cartTotal, 2) }}</span></p>
                <div style="display:flex;justify-content:flex-end;gap:12px;flex-wrap:wrap">
                    <a href="{{ route('menu.index') }}" class="btn-view" style="background:transparent;color:var(--ui-ink)">Continue browsing</a>
                    <a href="{{ route('checkout') }}" class="btn">Continue to checkout</a>
                </div>
            </div>
        @else
            <div class="empty-state" style="max-width:600px;margin:auto;background:var(--ui-surface);border:1px solid var(--ui-line);border-radius:20px">
                <h2>Your basket is waiting</h2>
                <p>Choose something delicious and it will appear here.</p>
                <a href="{{ route('menu.index') }}" class="btn-view">Explore the menu</a>
            </div>
        @endif
    </main>
    <x-footer />
</x-layouts.app>