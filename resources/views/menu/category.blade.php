<x-layouts.app>
    <x-navbar />
    <main class="menu-page">
        <header class="menu-header">
            <h1>{{ $category->name }}</h1>
            <p>Explore the dishes in this collection.</p>
        </header>
        <nav class="menu-filters" aria-label="Menu categories">
            <a href="{{ route('menu.index') }}" class="filter-btn">All dishes</a>
            @foreach($categories as $cat)
                <a href="{{ route('menu.category', $cat->slug) }}" class="filter-btn {{ $cat->id === $category->id ? 'active' : '' }}">{{ $cat->name }}</a>
            @endforeach
        </nav>
        <div class="menu-grid">
            @forelse($foods as $food)
                <article class="menu-card">
                    <div class="menu-img"><img src="{{ asset('storage/' . $food->image) }}" alt="{{ $food->name }}" loading="lazy"></div>
                    <div class="menu-content">
                        <h3>{{ $food->name }}</h3>
                        <p>{{ $food->description }}</p>
                        <div class="menu-footer">
                            @if($food->activeOffer)
                                <span class="price"><del>${{ number_format($food->price, 2) }}</del> <strong>${{ number_format($food->price * (1 - ($food->activeOffer->discount_percentage / 100)), 2) }}</strong> <small>{{ rtrim(rtrim(number_format($food->activeOffer->discount_percentage, 2), '0'), '.') }}% OFF</small></span>
                            @else
                                <span class="price">${{ number_format($food->price, 2) }}</span>
                            @endif
                            <a href="{{ route('food.show', $food->id) }}" class="btn-view">View dish</a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="empty-state">There are no dishes in this category yet.</div>
            @endforelse
        </div>
        <div class="pagination-wrapper">{{ $foods->links() }}</div>
    </main>
    <x-footer />
</x-layouts.app>