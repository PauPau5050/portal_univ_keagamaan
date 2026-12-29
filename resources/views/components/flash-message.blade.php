@if (session('success') || session('error') || session('info'))
    <div {{ $attributes->merge(['class' => 'flex flex-col gap-3']) }}>
        @if (session('success'))
            <div x-data="{ show: true }" x-show="show" x-cloak role="alert"
                 class="flex items-start justify-between gap-3 px-4 py-3 rounded-lg bg-success-container border border-success/30 text-on-success-container font-body text-body-sm">
                <div class="flex items-start gap-2.5">
                    <span class="material-symbols-outlined text-title-md text-success shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" @click="show = false" aria-label="Tutup notifikasi" class="text-on-success-container/70 hover:text-on-success-container shrink-0">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div x-data="{ show: true }" x-show="show" x-cloak role="alert"
                 class="flex items-start justify-between gap-3 px-4 py-3 rounded-lg bg-red-50 border border-error/30 text-error font-body text-body-sm">
                <div class="flex items-start gap-2.5">
                    <span class="material-symbols-outlined text-title-md text-error shrink-0 mt-0.5" aria-hidden="true">error</span>
                    <span>{{ session('error') }}</span>
                </div>
                <button type="button" @click="show = false" aria-label="Tutup notifikasi" class="text-error/70 hover:text-error shrink-0">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
                </button>
            </div>
        @endif

        @if (session('info'))
            <div x-data="{ show: true }" x-show="show" x-cloak role="status"
                 class="flex items-start justify-between gap-3 px-4 py-3 rounded-lg bg-warm-gold-soft border border-warm-gold/30 text-on-warm-gold-soft font-body text-body-sm">
                <div class="flex items-start gap-2.5">
                    <span class="material-symbols-outlined text-title-md text-warm-gold shrink-0 mt-0.5" aria-hidden="true">info</span>
                    <span>{{ session('info') }}</span>
                </div>
                <button type="button" @click="show = false" aria-label="Tutup notifikasi" class="text-on-warm-gold-soft/70 hover:text-on-warm-gold-soft shrink-0">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
                </button>
            </div>
        @endif
    </div>
@endif
