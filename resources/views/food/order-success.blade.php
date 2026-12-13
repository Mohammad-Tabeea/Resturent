<x-layouts.app>

<x-navbar />

<section class="success-page">

    <h1>Order Placed Successfully 🎉</h1>

    <p>Your order number is:</p>

    <h2>#{{ $order->id }}</h2>

    <p>Status: {{ $order->status }}</p>

    <a href="{{ route('home') }}">Back Home</a>

</section>

</x-layouts.app>