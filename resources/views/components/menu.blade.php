@props(['foodsAvailable', 'categories'])
<section class="menu-section" id="menu">
    <div class="section-intro"><span class="eyebrow">From our kitchen</span><h2 class="section-title">Explore the menu</h2><p>Find something you'll want to come back for.</p></div>
    <div class="menu-filters" aria-label="Filter menu by category">
        <button type="button" class="filter-btn active" data-filter="all">Everything</button>
        @foreach($categories as $category)
            <button type="button" class="filter-btn" data-filter="{{ \Illuminate\Support\Str::slug($category->name) }}">{{ $category->name }}</button>
        @endforeach
    </div>
    <div class="menu-grid">
        @forelse($foodsAvailable as $food)
            <article class="menu-item menu-card" data-category="{{ \Illuminate\Support\Str::slug($food->category->name ?? '') }}">
                @if($food->image)<div class="menu-img"><img src="{{ asset('storage/' . $food->image) }}" alt="{{ $food->name }}" loading="lazy"></div>@endif
                <div class="menu-content"><h3>{{ $food->name }}</h3><p>{{ $food->description }}</p><div class="menu-footer">
                    @if($food->activeOffer)<span class="price"><del>${{ number_format($food->price, 2) }}</del> <strong>${{ number_format($food->price * (1 - ($food->activeOffer->discount_percentage / 100)), 2) }}</strong><small>{{ rtrim(rtrim(number_format($food->activeOffer->discount_percentage, 2), '0'), '.') }}% OFF</small></span>
                    @else<span class="price">${{ number_format($food->price, 2) }}</span>@endif
                    <a href="{{ route('food.show', $food->id) }}" class="btn-view">View dish</a>
                </div></div>
            </article>
        @empty
            <div class="empty-state"><h3>No dishes available right now</h3><p>Please check back soon.</p></div>
        @endforelse
    </div>
    <div class="menu-actions"><a href="{{ route('menu.index') }}" class="btn-view">View full menu</a></div>
</section>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const buttons = document.querySelectorAll('.menu-section .filter-btn');
    const items = document.querySelectorAll('.menu-section .menu-item');
    buttons.forEach(button => button.addEventListener('click', function () {
        buttons.forEach(item => item.classList.toggle('active', item === button));
        const filter = button.dataset.filter;
        items.forEach(item => item.classList.toggle('hide', filter !== 'all' && item.dataset.category !== filter));
    }));
});
</script>