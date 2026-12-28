<x-layouts.app>
    <x-navbar />
    <main class="food-show">
        <div class="food-container">
            <div class="food-image"><img src="{{ asset('storage/' . $food->image) }}" alt="{{ $food->name }}"></div>
            <section class="food-details">
                <span class="eyebrow">From the Foodia kitchen</span>
                <h1>{{ $food->name }}</h1>
                <p class="desc">{{ $food->description }}</p>
                <div class="food-info">
                    <div><span class="label">Price</span>
                        @if($food->activeOffer)
                            <span class="value"><del>${{ number_format($food->price, 2) }}</del> <strong>${{ number_format($food->price * (1 - ($food->activeOffer->discount_percentage / 100)), 2) }}</strong><small>{{ rtrim(rtrim(number_format($food->activeOffer->discount_percentage, 2), '0'), '.') }}% OFF</small></span>
                        @else<span class="value">${{ number_format($food->price, 2) }}</span>@endif
                    </div>
                    <div><span class="label">Energy</span><span class="value">{{ $food->calories }} kcal</span></div>
                    <div><span class="label">Preparation</span><span class="value">{{ $food->preparation_time }} min</span></div>
                    @if($food->sizes->isNotEmpty())
                        <div class="food-sizes"><span class="label">Available sizes</span>
                            @foreach($food->sizes as $size)
                                <div class="size-price"><span>{{ $size->name }}</span>
                                    @if($food->activeOffer)<span><del>${{ number_format($size->price, 2) }}</del> <strong>${{ number_format($size->price * (1 - ($food->activeOffer->discount_percentage / 100)), 2) }}</strong></span>
                                    @else<span>${{ number_format($size->price, 2) }}</span>@endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
                <a href="{{ route('menu.index') }}" class="back-btn">← Back to the menu</a>
            </section>
        </div>
    </main>
    <x-footer />
</x-layouts.app>