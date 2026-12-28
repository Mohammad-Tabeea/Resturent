<x-layouts.app>
<x-navbar />
<section class="checkout-page">
    <h1>Checkout</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('order.store') }}">
        @csrf
        <h3>Customer details</h3>
        <label>Name <input type="text" name="customer_name" value="{{ old('customer_name', auth()->user()->name) }}" required></label>
        <label>Phone <input type="text" name="customer_phone" value="{{ old('customer_phone', auth()->user()->phone) }}" required></label>

        <h3>Order type</h3>
        <p class="text-muted">Delivery fee: 200 SYP (delivery orders only).</p>
        <label><input type="radio" name="type" value="delivery" {{ old('type', 'delivery') === 'delivery' ? 'checked' : '' }}> Delivery</label>
        <label><input type="radio" name="type" value="dinein" {{ old('type') === 'dinein' ? 'checked' : '' }}> Dine in</label>

        <label>Delivery address
            <textarea name="delivery_address">{{ old('delivery_address', auth()->user()->address) }}</textarea>
        </label>

        <label>Restaurant table
            <select name="table_id">
                <option value="">Select a table for dine-in</option>
                @foreach ($tables as $table)
                    <option value="{{ $table->id }}" @selected(old('table_id') == $table->id)>{{ $table->name }} ({{ $table->capacity }} seats)</option>
                @endforeach
            </select>
        </label>

        <button type="submit">Place order</button>
    </form>
</section>
</x-layouts.app>
