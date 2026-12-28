<x-layouts.app>


    <x-navbar />

    <section class="menu-page">

        {{-- Header --}}
        <div class="menu-header">
            <h1>Our Menu</h1>
            <p>Fresh food made with love</p>
        </div>

        {{-- Categories --}}
        <div class="menu-filters">

            <a href="{{ route('menu.index') }}"
                class="filter-btn {{ request()->routeIs('menu.index') ? 'active' : '' }}">
                All
            </a>

            @foreach($categories as $category)
                <a href="{{ route('menu.category', $category->slug) }}" class="filter-btn">
                    {{ $category->name }}
                </a>
            @endforeach

        </div>

        {{-- Grid --}}
        <div class="menu-grid">

            @forelse($foods as $food)

                <div class="menu-card">

                    <div class="menu-img">
                        <img src="{{ asset('storage/' . $food->image) }}" alt="{{ $food->name }}">
                    </div>

                    <div class="menu-content">

                        <h3>{{ $food->name }}</h3>

                        <p>{{ $food->description }}</p>

                        <div class="menu-footer">
                            @if($food->activeOffer)
                                <span class="price">
                                    <del>${{ number_format($food->price, 2) }}</del>
                                    <strong>${{ number_format($food->price * (1 - ($food->activeOffer->discount_percentage / 100)), 2) }}</strong>
                                    <small>{{ rtrim(rtrim(number_format($food->activeOffer->discount_percentage, 2), '0'), '.') }}% OFF</small>
                                </span>
                            @else
                                <span class="price">${{ number_format($food->price, 2) }}</span>
                            @endif

                            <a href="{{ route('food.show', $food->id) }}" class="btn-view">
                                View
                            </a>

                            <form method="POST" action="{{ route('cart.add') }}">
                                @csrf
                                <input type="hidden" name="food_id" value="{{ $food->id }}">
                                <button>Add to Cart</button>
                            </form>
                        </div>

                    </div>

                </div>

            @empty
                <div class="empty-state">
                    No food found 😢
                </div>
            @endforelse

        </div>

        {{-- Pagination --}}
        <div class="pagination">
            {{ $foods->links() }}
        </div>

    </section>

</x-layouts.app>