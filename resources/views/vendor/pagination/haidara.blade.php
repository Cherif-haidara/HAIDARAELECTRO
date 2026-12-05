@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination des résultats">
        <div class="promo-pagination-list">

            @if ($paginator->onFirstPage())
                <span class="page-disabled" aria-disabled="true">‹</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Page précédente">‹</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="page-disabled">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="page-current" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" aria-label="Page {{ $page }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Page suivante">›</a>
            @else
                <span class="page-disabled" aria-disabled="true">›</span>
            @endif

        </div>
    </nav>
@endif
