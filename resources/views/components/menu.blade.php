@props([
    'foodsAvailable',
    'categories'
])

<section class="menu-section">

    <h2 class="section-title">Our Menu</h2>

    <div class="menu-filters">

        <button
            class="filter-btn active"
            data-filter="all"
        >
            All
        </button>

        @foreach($categories as $category)
        <button
    class="filter-btn"
    data-filter="{{ \Illuminate\Support\Str::slug($category->name) }}"
    data-id="{{ $category->id }}"
>
    {{ $category->name }}
</button>
        @endforeach

    </div>

    <!-- Items -->
    <div class="menu-grid">

        @forelse($foodsAvailable as $food)

            <div
                class="menu-item"
                data-category="{{ \Illuminate\Support\Str::slug($food->category->name) }}"
            >

                @if($food->image)
                    <img
                        src="{{ asset('storage/' . $food->image) }}"
                        alt="{{ $food->name }}"
                        class="menu-image"
                    >
                @endif

                <h3>{{ $food->name }}</h3>

                <p>{{ $food->description }}</p>

                <span>
                    ${{ number_format($food->price, 2) }}
                </span>

            </div>

        @empty

            <div class="menu-empty">
                <h3>No menu items found</h3>
            </div>

        @endforelse

    </div>

    <!-- View More Button -->
    <div class="menu-actions">
        <a
            href="{{ route('menu.index') }}"
            id="view-more-btn"
            class=" btn-view"
        >
            View More
        </a>
    </div>

</section>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const buttons = document.querySelectorAll('.filter-btn');
    const items = document.querySelectorAll('.menu-item');
    const viewMoreBtn = document.getElementById('view-more-btn');

    let currentCategoryId = null;
    let currentSlug = 'all';

    buttons.forEach(button => {

        button.addEventListener('click', function () {

            buttons.forEach(btn => btn.classList.remove('active'));
            button.classList.add('active');

            currentSlug = button.dataset.filter;
            currentCategoryId = button.dataset.id || null;

            // تغيير الرابط
            if (currentSlug === 'all') {
                viewMoreBtn.href = '/menu';
            } else {
                viewMoreBtn.href = `/menu/category/${currentSlug}`;
            }

            // فلترة العرض
            items.forEach(item => {

                if (currentSlug === 'all') {
                    item.classList.remove('hide');
                    return;
                }

                const category = item.dataset.category;

                if (category === currentSlug) {
                    item.classList.remove('hide');
                } else {
                    item.classList.add('hide');
                }

            });

        });

    });

});
</script>