@props(['foodsFeatured'])
<section class="featured-menu">
    <h2 class="section-title">Featured Dishes</h2>

    <div class="featured-grid">

        @foreach($foodsFeatured as $food)
            <div class="featured-card">
                <h3>🔥 {{ $food->name }}</h3>
                <p>{{ $food->description }}</p>
                <span>${{ number_format($food->price, 2) }}</span>
            </div>
        @endforeach

    </div>
</section>