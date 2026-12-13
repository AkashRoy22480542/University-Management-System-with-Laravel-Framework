@if ($paginator->hasPages())
    <div class="pagination">
        <span>Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }} · {{ $paginator->total() }} records</span>
        <div>
            @if (! $paginator->onFirstPage())
                <a class="btn ghost small" href="{{ $paginator->previousPageUrl() }}">Previous</a>
            @endif
            @if ($paginator->hasMorePages())
                <a class="btn ghost small" href="{{ $paginator->nextPageUrl() }}">Next</a>
            @endif
        </div>
    </div>
@endif
