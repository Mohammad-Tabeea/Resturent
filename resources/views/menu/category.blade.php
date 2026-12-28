<x-layouts.app>

    <x-navbar />

    <section class="menu-page">

        <h1 class="menu-title">
            {{ $category->name }}
        </h1>

        <div class="menu-filters">

            <a href="{{ route('menu.index') }}" class="filter-btn">
                All
            </a>

            @foreach($categories as $cat)
                <a href="{{ route('menu.category', $cat->slug) }}" class="filter-btn">
                    {{ $cat->name }}
                </a>
            @endforeach

        </div>

        <div class="menu-grid">

            @foreach($foods as $food)

                <div class="menu-card">

                    <img src="{{ asset('storage/' . $food->image) }}" class="menu-img" alt="{{ $food->name }}">

                    <h3>{{ $food->name }}</h3>

                    <p>{{ $food->description }}</p>



                    <!-- زر View مضاف فقط -->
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
                    </div>

                </div>

            @endforeach

        </div>

        <div class="pagination-wrapper">
            {{ $foods->links() }}
        </div>

    </section>

</x-layouts.app>