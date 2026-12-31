@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Pagination">
        @if (! $paginator->onFirstPage())<a class="text-link" rel="prev" href="{{ $paginator->previousPageUrl() }}">{{ __('pagination.previous') }}</a>@endif
        @if ($paginator->hasMorePages())<a class="text-link" rel="next" href="{{ $paginator->nextPageUrl() }}">{{ __('pagination.next') }}</a>@endif
    </nav>
@endif
