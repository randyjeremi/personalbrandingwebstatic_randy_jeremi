{{-- Pagination untuk halaman publik & admin. Dipakai lewat {{ $items->links() }}. --}}
@if ($paginator->hasPages())
    <nav class="pagination" role="navigation" aria-label="Pagination">
        @if ($paginator->onFirstPage())
            <span class="pagination__item is-disabled" aria-disabled="true">&larr;</span>
        @else
            <a class="pagination__item" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="@lang('pagination.previous')">&larr;</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="pagination__item is-disabled">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="pagination__item is-active" aria-current="page">{{ $page }}</span>
                    @else
                        <a class="pagination__item" href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a class="pagination__item" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="@lang('pagination.next')">&rarr;</a>
        @else
            <span class="pagination__item is-disabled" aria-disabled="true">&rarr;</span>
        @endif
    </nav>
@endif
