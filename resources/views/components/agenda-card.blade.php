@props(['event', 'compact' => false])

<article class="bg-light-surface border border-light-outline-variant rounded-lg {{ $compact ? 'p-5' : 'p-6' }} flex flex-col justify-between gap-4 h-full hover:border-light-primary transition-colors duration-state-change">
    <div class="flex flex-col gap-3.5">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <x-category-badge :category="$event->category" />
            <x-status-badge :status="$event->status" />
        </div>

        <header class="flex flex-col gap-1.5">
            <h3 class="font-title {{ $compact ? 'text-title-md' : 'text-title-lg' }} text-light-on-surface">
                <a href="{{ route('agenda.show', $event) }}" class="hover:text-light-primary transition-colors">
                    {{ $event->title }}
                </a>
            </h3>
            <p class="font-body text-body-sm text-light-on-surface-variant flex items-center gap-1.5">
                <span class="material-symbols-outlined text-title-md text-light-primary shrink-0" aria-hidden="true">person</span>
                <span>{{ $event->speaker }}</span>
            </p>
        </header>

        <div class="flex flex-col gap-2 pt-2 border-t border-light-outline-variant/60 text-light-on-surface-variant">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-title-md text-light-primary shrink-0" aria-hidden="true">schedule</span>
                <span class="font-body text-body-sm tabular-nums">{{ $event->shortDate() }} • {{ $event->formattedTime() }}</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-title-md text-light-primary shrink-0" aria-hidden="true">{{ $event->isOnline() ? 'videocam' : 'location_on' }}</span>
                <span class="font-body text-body-sm">{{ $event->location }}</span>
            </div>
        </div>
    </div>

    <footer class="pt-3 border-t border-light-outline-variant">
        <a href="{{ route('agenda.show', $event) }}"
           class="inline-flex items-center justify-center gap-2 w-full px-4 py-2 rounded border border-light-primary text-light-primary bg-light-surface font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
            <span>Lihat Detail</span>
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
        </a>
    </footer>
</article>
