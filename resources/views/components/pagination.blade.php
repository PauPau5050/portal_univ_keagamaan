@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-2">
        <p class="font-body text-body-sm text-light-on-surface-variant tabular-nums">
            Menampilkan <span class="font-semibold text-light-on-surface">{{ $paginator->firstItem() }}</span>–<span class="font-semibold text-light-on-surface">{{ $paginator->lastItem() }}</span>
            dari <span class="font-semibold text-light-on-surface">{{ $paginator->total() }}</span> data
        </p>

        <div class="flex flex-wrap items-center justify-center gap-1.5">
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center gap-1 px-3 py-2 rounded border border-light-outline-variant bg-light-surface-container text-light-outline font-label text-label-sm cursor-not-allowed">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
                    <span>Sebelumnya</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}"
                   class="inline-flex items-center gap-1 px-3 py-2 rounded border border-light-outline-variant bg-light-surface text-light-on-surface font-label text-label-sm hover:border-light-primary hover:text-light-primary transition-colors">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
                    <span>Sebelumnya</span>
                </a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-2.5 py-2 font-body text-body-sm text-light-outline">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page"
                                  class="inline-flex items-center justify-center min-w-9 h-9 px-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-sm tabular-nums">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}"
                               class="inline-flex items-center justify-center min-w-9 h-9 px-2.5 rounded border border-light-outline-variant bg-light-surface text-light-on-surface font-label text-label-sm tabular-nums hover:border-light-primary hover:text-light-primary transition-colors">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}"
                   class="inline-flex items-center gap-1 px-3 py-2 rounded border border-light-outline-variant bg-light-surface text-light-on-surface font-label text-label-sm hover:border-light-primary hover:text-light-primary transition-colors">
                    <span>Berikutnya</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
                </a>
            @else
                <span class="inline-flex items-center gap-1 px-3 py-2 rounded border border-light-outline-variant bg-light-surface-container text-light-outline font-label text-label-sm cursor-not-allowed">
                    <span>Berikutnya</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
                </span>
            @endif
        </div>
    </nav>
@endif
