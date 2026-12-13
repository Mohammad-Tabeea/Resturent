@props(['foodsOffers'])

<section class="offers">

    <div class="section-title">
        <h2>Special Offers</h2>
        <p>Delicious meals with amazing discounts</p>
    </div>

    <div class="offer-grid">

        @forelse($foodsOffers as $offer)

            <div class="offer-card">

                @if($offer->image)
                    <img src="{{ asset('storage/' . $offer->image) }}" alt="{{ $offer->title }}">
                @endif

                <h3>
                    {{ $offer->title }}
                </h3>

                <p>
                    {{ $offer->description }}
                </p>

                <div class="offer-foods">

                    <strong>Includes:</strong>

                    <ul>
                        @foreach($offer->foods as $food)
                            <li>
                                {{ $food->name }}
                            </li>
                        @endforeach
                    </ul>

                </div>

                <div class="offer-prices">

                    <span class="old-price">
                        ${{ number_format($offer->original_price, 2) }}
                    </span>

                    <span class="new-price">
                        ${{ number_format($offer->final_price, 2) }}
                    </span>

                </div>

                <div class="offer-discount">
                    {{ $offer->discount_percentage }}% OFF
                </div>
                <a href="{{ route('offers.show', $offer->id) }}" class="offer-btn">
                    View Offer
                </a>
            </div>

        @empty

            <div class="empty-state">
                <h3>No offers available right now.</h3>
            </div>

        @endforelse

    </div>

</section>