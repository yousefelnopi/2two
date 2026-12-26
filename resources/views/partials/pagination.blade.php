@if ($paginator->hasPages())
    <nav class="pager">
        @if (! $paginator->onFirstPage())
            <a class="btn ghost" href="{{ $paginator->previousPageUrl() }}">السابق</a>
        @endif
        <span>{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
        @if ($paginator->hasMorePages())
            <a class="btn ghost" href="{{ $paginator->nextPageUrl() }}">التالي</a>
        @endif
    </nav>
@endif
