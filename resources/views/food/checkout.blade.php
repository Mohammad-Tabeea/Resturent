<x-layouts.app>

<x-navbar />

<section class="checkout-page">

    <h1>Checkout</h1>

    <form method="POST" action="{{ route('order.store') }}">
        @csrf

        <h3>Select Order Type</h3>

        <label>
            <input type="radio" name="type" value="delivery" checked>
            Delivery 🚚
        </label>

        <label>
            <input type="radio" name="type" value="table">
            Eat in Restaurant 🍽️
        </label>

        <button type="submit">Continue</button>
    </form>

</section>

</x-layouts.app>