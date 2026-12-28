<x-layouts.app>
    <x-navbar />
    <main class="tables-page">
        <header class="menu-header">
            <h1>Choose your table</h1>
            <p>Select the table that suits your group.</p>
        </header>
        <form method="POST" action="{{ route('order.store') }}">
            @csrf
            <input type="hidden" name="type" value="table">
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:12px">
                @foreach($tables as $table)
                    <label style="display:flex;align-items:center;gap:12px;margin:0">
                        <input type="radio" name="table_id" value="{{ $table->id }}" required>
                        <span><strong>Table {{ $table->number }}</strong><small style="display:block;color:var(--ui-muted)">{{ $table->capacity }} seats</small></span>
                    </label>
                @endforeach
            </div>
            <button type="submit">Continue</button>
        </form>
    </main>
    <x-footer />
</x-layouts.app>