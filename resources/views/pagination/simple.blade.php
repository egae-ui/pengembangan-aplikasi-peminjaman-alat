@if ($paginator->hasPages())
    <div class="pagination">
        @if ($paginator->onFirstPage())
            <span class="disabled">&lsaquo; Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}">&lsaquo; Sebelumnya</a>
        @endif

        <span class="info">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}">Berikutnya &rsaquo;</a>
        @else
            <span class="disabled">Berikutnya &rsaquo;</span>
        @endif
    </div>
@endif
