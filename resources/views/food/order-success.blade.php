<x-layouts.app>
    <x-navbar />
    <main class="success-page">
        <section class="success-card">
            <div class="success-mark"><i class="fa fa-check"></i></div>
            <span class="eyebrow">Thank you for choosing Foodia</span>
            <h1>Your order is in.</h1>
            <p>We've received your order and sent it to the kitchen.</p>
            <div class="success-order-number"><span>ORDER NUMBER</span><strong>#{{ $order->id }}</strong></div>
            <div class="success-status"><span>Current status</span><strong>{{ str_replace('_', ' ', ucfirst($order->status)) }}</strong></div>
            <a href="{{ route('home') }}" class="btn-view">Back to Foodia</a>
        </section>
    </main>
    <x-footer />
</x-layouts.app>