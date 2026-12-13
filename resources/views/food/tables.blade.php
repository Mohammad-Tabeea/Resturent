<x-layouts.app>

    <x-navbar />

    <section class="tables-page">

        <h1>Select a Table</h1>

        <form method="POST" action="{{ route('order.store') }}">
            @csrf

            <input type="hidden" name="type" value="table">

            @foreach($tables as $table)

                <label>
                    <input type="radio" name="table_id" value="{{ $table->id }}" required>
                    Table {{ $table->number }}
                </label>

            @endforeach

            <button type="submit">Confirm</button>
        </form>

    </section>

</x-layouts.app>