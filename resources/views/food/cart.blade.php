<x-layouts.app>

<x-navbar />

<section class="cart-page">

    <h1>Your Cart</h1>

    @if($cart && $cart->items->count())

        <table class="cart-table">

            <thead>
                <tr>
                    <th>Food</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                @foreach($cart->items as $item)
                    <tr>
                        <td>{{ $item->food->name }}</td>
                        <td>${{ $item->food->price }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>${{ $item->quantity * $item->food->price }}</td>

                        <td>
                            <form method="POST" action="{{ route('cart.remove', $item->id) }}">
                                @csrf
                                @method('DELETE')
                                <button>Remove</button>
                            </form>
                        </td>
                    </tr>
                @endforeach

            </tbody>

        </table>

        <a href="{{ route('checkout') }}" class="btn">
            Checkout
        </a>

    @else
        <p>Your cart is empty</p>
    @endif

</section>

</x-layouts.app>