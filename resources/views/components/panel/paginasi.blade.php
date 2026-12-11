{{-- Paginasi token Tenun: info halaman + Sebelumnya/Berikutnya, query string terjaga. --}}
@if ($paginator->hasPages())
    <nav aria-label="Paginasi" class="flex flex-wrap items-center gap-2 text-sm" style="color: var(--teks);">
        <span>Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>
        @if ($paginator->onFirstPage())
            <span aria-disabled="true" class="inline-flex min-h-[44px] items-center rounded border px-4 opacity-50" style="border-color: var(--garis);">Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex min-h-[44px] items-center rounded border px-4 font-semibold underline underline-offset-4" style="border-color: var(--garis); color: var(--teks);">Sebelumnya</a>
        @endif
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex min-h-[44px] items-center rounded border px-4 font-semibold underline underline-offset-4" style="border-color: var(--garis); color: var(--teks);">Berikutnya</a>
        @else
            <span aria-disabled="true" class="inline-flex min-h-[44px] items-center rounded border px-4 opacity-50" style="border-color: var(--garis);">Berikutnya</span>
        @endif
    </nav>
@endif
