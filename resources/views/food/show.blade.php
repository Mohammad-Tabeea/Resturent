<x-layouts.app>

    <x-navbar />

    <section class="food-show">

        <div class="food-container">

            {{-- Image --}}
            <div class="food-image">
                <img src="{{ asset('storage/' . $food->image) }}" alt="{{ $food->name }}">
            </div>

            {{-- Details --}}
            <div class="food-details">

                <h1>{{ $food->name }}</h1>

                <p class="desc">
                    {{ $food->description }}
                </p>

                <div class="food-info">

                    <div>
                        <span class="label">Price</span>
                        <span class="value">${{ number_format($food->price, 2) }}</span>
                    </div>

                    <div>
                        <span class="label">Calories</span>
                        <span class="value">{{ $food->calories }} kcal</span>
                    </div>

                    <div>
                        <span class="label">Prep Time</span>
                        <span class="value">{{ $food->preparation_time }} min</span>
                    </div>

                </div>

                <a href="{{ route('menu.index') }}" class="back-btn">
                    ← Back to Menu
                </a>

            </div>

        </div>

    </section>

</x-layouts.app>