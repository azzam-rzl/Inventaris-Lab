@if ($items->hasPages())
    <nav class="app-pagination d-flex flex-wrap align-items-center justify-content-between gap-2" aria-label="Halaman data">
        <p class="mb-0 text-body-secondary">Halaman {{ $items->currentPage() }} dari {{ $items->lastPage() }}</p>
        <div class="d-flex flex-wrap gap-2">
            @if ($items->previousPageUrl())
                <a class="btn btn-sm btn-outline-secondary" href="{{ $items->previousPageUrl() }}" rel="prev">Sebelumnya</a>
            @endif
            @if ($items->nextPageUrl())
                <a class="btn btn-sm btn-outline-secondary" href="{{ $items->nextPageUrl() }}" rel="next">Berikutnya</a>
            @endif
        </div>
    </nav>
@endif
