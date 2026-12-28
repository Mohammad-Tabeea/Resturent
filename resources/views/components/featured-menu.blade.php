@props(['foodsFeatured'])
<section class="featured-menu">
    <div class="section-intro"><span class="eyebrow">A few favourites</span><h2 class="section-title">Featured dishes</h2><p>Some of the dishes that make a meal worth slowing down for.</p></div>
    <div class="featured-grid">
        @forelse($foodsFeatured as $food)
            <article class="featured-card">
                @if($food->image)<img src="{{ asset('storage/' . $food->image) }}" alt="{{ $food->name }}" loading="lazy">@endif
                <div class="featured-card-body"><h3>{{ $food->name }}</h3><p>{{ $food->description }}</p><div class="featured-card-footer">
                    @if($food->activeOffer)<span><del>${{ number_format($food->price, 2) }}</del> <strong>${{ number_format($food->price * (1 - ($food->activeOffer->discount_percentage / 100)), 2) }}</strong></span>
                    @else<span>${{ number_format($food->price, 2) }}</span>@endif
                    <a href="{{ route('food.show', $food->id) }}">Discover dish <span aria-hidden="true">→</span></a>
                </div></div>
            </article>
        @empty
            <p class="empty-state">Featured dishes will appear here.</p>
        @endforelse
    </div>
</section>