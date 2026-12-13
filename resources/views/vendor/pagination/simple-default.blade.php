@if ($paginator->hasPages())
    <nav class="pagination-wrapper">
        <ul class="pagination">

            {{-- Previous --}}
            @if ($paginator->onFirstPage())
                <li class="disabled">‹</li>
            @else
                <li>
                    <a href="{{ $paginator->previousPageUrl() }}">‹</a>
                </li>
            @endif

            {{-- Pages --}}
            @foreach ($paginator->links()->elements[0] ?? [] as $page => $url)
                <li class="{{ $page == $paginator->currentPage() ? 'active' : '' }}">
                    <a href="{{ $url }}">{{ $page }}</a>
                </li>
            @endforeach

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <li>
                    <a href="{{ $paginator->nextPageUrl() }}">›</a>
                </li>
            @else
                <li class="disabled">›</li>
            @endif

        </ul>
    </nav>
@endif