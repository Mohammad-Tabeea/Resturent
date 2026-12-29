<x-layouts.app>
    <x-navbar />
    <main class="tables-page">
        <header class="menu-header">
            <h1>Available tables</h1>
            <p>Choose an available table, then complete your dine-in order at checkout.</p>
        </header>
        @if($tables->isEmpty())
            <div class="text-center" style="padding:42px 18px">
                <h3>No tables available right now</h3>
                <p style="color:var(--ui-muted)">Please check again shortly or choose delivery instead.</p>
                <a class="btn" href="{{ route('checkout') }}">Continue to checkout</a>
            </div>
        @else
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:16px">
                @foreach($tables as $table)
                    <article style="border:1px solid var(--ui-line);border-radius:16px;padding:20px;background:#fff">
                        <div style="font-size:12px;color:var(--ui-muted);text-transform:uppercase;letter-spacing:.08em">Available</div>
                        <h3 style="margin:8px 0">{{ $table->name }}</h3>
                        <p style="color:var(--ui-muted);margin:0 0 16px">{{ $table->capacity }} seats</p>
                        <a class="btn" href="{{ route('checkout', ['type' => 'dinein', 'table_id' => $table->id]) }}">Choose this table</a>
                    </article>
                @endforeach
            </div>
        @endif
    </main>
    <x-footer />
</x-layouts.app>
