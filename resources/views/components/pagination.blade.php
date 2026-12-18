@if ($paginator->hasPages())
    <div class="pagination-wrap">
        <div>
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data
        </div>
        <div class="pagination-links">
            @if ($paginator->onFirstPage())
                <span class="page-btn disabled">&lsaquo; Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="page-btn">&lsaquo; Sebelumnya</a>
            @endif

            @for ($page = 1; $page <= $paginator->lastPage(); $page++)
                @if ($page === $paginator->currentPage())
                    <span class="page-btn active">{{ $page }}</span>
                @else
                    <a href="{{ $paginator->url($page) }}" class="page-btn">{{ $page }}</a>
                @endif
            @endfor

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="page-btn">Berikutnya &rsaquo;</a>
            @else
                <span class="page-btn disabled">Berikutnya &rsaquo;</span>
            @endif
        </div>
    </div>
@endif
