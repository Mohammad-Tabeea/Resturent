<x-layouts.app>
    <x-navbar />
    <main class="menu-page">
        <header class="menu-header"><span class="eyebrow">Something for every appetite</span><h1>Our menu</h1><p>Browse the dishes, find your favourite and make it yours.</p></header>
        <nav class="menu-filters" aria-label="Menu categories">
            <a href="{{ route('menu.index') }}" class="filter-btn active">All dishes</a>
            @foreach($categories as $category)
                <a href="{{ route('menu.category', $category->slug) }}" class="filter-btn">{{ $category->name }}</a>
            @endforeach
        </nav>
        <div class="menu-grid">
            @forelse($foods as $food)
                <article class="menu-card">
                    <div class="menu-img"><img src="{{ asset('storage/' . $food->image) }}" alt="{{ $food->name }}" loading="lazy"></div>
                    <div class="menu-content">
                        <h3>{{ $food->name }}</h3><p>{{ $food->description }}</p>
                        <div class="menu-footer">
                            @if($food->activeOffer)
                                <span class="price"><del>${{ number_format($food->price, 2) }}</del> <strong>${{ number_format($food->price * (1 - ($food->activeOffer->discount_percentage / 100)), 2) }}</strong><small>{{ rtrim(rtrim(number_format($food->activeOffer->discount_percentage, 2), '0'), '.') }}% OFF</small></span>
                            @else<span class="price">${{ number_format($food->price, 2) }}</span>@endif
                            <a href="{{ route('food.show', $food->id) }}" class="btn-view">View dish</a>
                        </div>
                        <form method="POST" action="{{ route('cart.add') }}" class="menu-add-form">@csrf<input type="hidden" name="food_id" value="{{ $food->id }}"><button type="submit">Add to basket</button></form>
                    </div>
                </article>
            @empty
                <div class="empty-state"><h2>Nothing on the menu just yet</h2><p>Please check back soon.</p></div>
            @endforelse
        </div>
        <div class="pagination">{{ $foods->links() }}</div>
    </main>
    <x-footer />
</x-layouts.app>