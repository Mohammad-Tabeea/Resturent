<x-layouts.app>

    <x-navbar />

    <section class="offer-show">

        <div class="offer-container">

            @if($offer->image)
                <div class="offer-image">
                    <img
                        src="{{ asset('storage/' . $offer->image) }}"
                        alt="{{ $offer->title }}"
                    >
                </div>
            @endif

            <div class="offer-info">

                <h1>
                    {{ $offer->title }}
                </h1>

                <p class="offer-description">
                    {{ $offer->description }}
                </p>

                <div class="offer-discount">
                    {{ $offer->discount_percentage }}% OFF
                </div>

                <div class="offer-prices">

                    <span class="old-price">
                        ${{ number_format($offer->original_price, 2) }}
                    </span>

                    <span class="new-price">
                        ${{ number_format($offer->final_price, 2) }}
                    </span>

                </div>

                <h2>Included Foods</h2>

                <div class="foods-grid">

                    @foreach($offer->foods as $food)

                        <div class="food-card">

                            @if($food->image)
                                <img
                                    src="{{ asset('storage/' . $food->image) }}"
                                    alt="{{ $food->name }}"
                                >
                            @endif

                            <h3>
                                {{ $food->name }}
                            </h3>

                            <p>
                                {{ $food->description }}
                            </p>

                            <span>
                                ${{ number_format($food->price, 2) }}
                            </span>

                        </div>

                    @endforeach

                </div>

            </div>

        </div>

    </section>

</x-layouts.app>