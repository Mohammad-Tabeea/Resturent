<x-layouts.app>
    <x-navbar />
    <main class="offer-show">
        <div class="offer-container">
            @if($offer->image)
                <div class="offer-image"><img src="{{ asset('storage/' . $offer->image) }}" alt="{{ $offer->title }}"></div>
            @endif
            <section class="offer-info">
                <span class="offer-discount">{{ rtrim(rtrim(number_format($offer->discount_percentage, 2), '0'), '.') }}% off</span>
                <h1 style="margin-top:18px">{{ $offer->title }}</h1>
                <p class="offer-description">{{ $offer->description }}</p>
                <div class="offer-prices">
                    <span class="old-price">${{ number_format($offer->original_price, 2) }}</span>
                    <span class="new-price">${{ number_format($offer->final_price, 2) }}</span>
                </div>
                <h2 style="font-size:25px;margin:30px 0 18px">Part of this offer</h2>
                <div class="foods-grid menu-grid">
                    @foreach($offer->foods as $food)
                        <article class="menu-card">
                            @if($food->image)<img src="{{ asset('storage/' . $food->image) }}" alt="{{ $food->name }}" loading="lazy">@endif
                            <div class="menu-content">
                                <h3>{{ $food->name }}</h3>
                                <p>{{ $food->description }}</p>
                                <span class="price">${{ number_format($food->price, 2) }}</span>
                                <a class="back-btn" href="{{ route('food.show', $food->id) }}">View dish</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        </div>
    </main>
    <x-footer />
</x-layouts.app>