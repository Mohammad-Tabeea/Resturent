<x-layouts.app>
    <x-navbar />
    <main class="checkout-page">
        <h1>Complete your order</h1>
        @if ($errors->any())
            <div class="alert alert-danger" style="max-width:760px;margin:0 auto 18px"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <form method="POST" action="{{ route('order.store') }}">
            @csrf
            <h3>01 — Your details</h3>
            <label for="customer_name">Full name
                <input id="customer_name" type="text" name="customer_name" value="{{ old('customer_name', auth()->user()->name) }}" autocomplete="name" required>
            </label>
            <label for="customer_phone">Phone number
                <input id="customer_phone" type="tel" name="customer_phone" value="{{ old('customer_phone', auth()->user()->phone) }}" autocomplete="tel" required>
            </label>
            <h3>02 — How would you like to enjoy your meal?</h3>
            <p class="text-muted" style="font-size:12px;margin:0 0 12px">Delivery fee: 200 SYP for delivery orders. Dine-in orders have no delivery fee.</p>
            <div style="display:flex;gap:12px;flex-wrap:wrap">
                <label style="display:flex;align-items:center;gap:9px;padding:13px 16px;border:1px solid var(--ui-line);border-radius:12px"><input type="radio" name="type" value="delivery" {{ old('type', $selectedType) === 'delivery' ? 'checked' : '' }}> Delivery</label>
                <label style="display:flex;align-items:center;gap:9px;padding:13px 16px;border:1px solid var(--ui-line);border-radius:12px"><input type="radio" name="type" value="dinein" {{ old('type', $selectedType) === 'dinein' ? 'checked' : '' }}> Dine in</label>
            </div>
            <label id="deliveryAddressField" for="delivery_address">Delivery address
                <textarea id="delivery_address" name="delivery_address" autocomplete="street-address" placeholder="Street, building, floor...">{{ old('delivery_address', auth()->user()->address) }}</textarea>
            </label>
            <label id="tableSelectionField" for="table_id">Choose your table
                <select id="table_id" name="table_id">
                    <option value="">Select a table for dine-in</option>
                    @foreach ($tables as $table)
                        <option value="{{ $table->id }}" @selected(old('table_id', $selectedTableId) == $table->id)>{{ $table->name }} · {{ $table->capacity }} seats</option>
                    @endforeach
                </select>
            </label>
            <div style="padding-top:18px;border-top:1px solid var(--ui-line);margin-top:24px">
                <button type="submit">Place order</button>
                <p style="font-size:11px;margin:12px 0 0">Payment is collected in cash according to your order type.</p>
            </div>
        </form>
    </main>
    <x-footer />
    <script>
        (() => {
            const radios = document.querySelectorAll('input[name="type"]');
            const addressField = document.getElementById('deliveryAddressField');
            const tableField = document.getElementById('tableSelectionField');
            const address = document.getElementById('delivery_address');
            const table = document.getElementById('table_id');
            const sync = () => {
                const type = document.querySelector('input[name="type"]:checked')?.value || 'delivery';
                const delivery = type === 'delivery';
                addressField.hidden = !delivery;
                tableField.hidden = delivery;
                address.required = delivery;
                table.required = !delivery;
            };
            radios.forEach(radio => radio.addEventListener('change', sync));
            sync();
        })();
    </script>
</x-layouts.app>
