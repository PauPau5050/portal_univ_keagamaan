@extends('layouts.app')

@section('title', 'Agenda Kajian & Jadwal Kegiatan — Universitas Islam Nusantara')

@section('content')
    {{-- Header Halaman --}}
    <section class="bg-light-surface border-b border-light-outline-variant py-8 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col gap-4">
            <nav aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-1.5 font-label text-label-sm text-light-on-surface-variant">
                    <li><a href="{{ route('home') }}" class="hover:text-light-primary transition-colors">Beranda</a></li>
                    <li aria-hidden="true"><span class="material-symbols-outlined text-title-md text-light-outline">chevron_right</span></li>
                    <li aria-current="page" class="text-light-primary">Agenda Kajian</li>
                </ol>
            </nav>

            <div class="max-w-3xl flex flex-col gap-2">
                <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-light-on-surface">
                    Agenda Kajian &amp; Jadwal Kegiatan
                </h1>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Temukan jadwal kajian rutin, seminar akademik, tabligh akbar, dan peringatan hari besar Islam di Universitas Islam Nusantara.
                </p>
            </div>
        </div>
    </section>

    {{-- Filter & Daftar Agenda --}}
    <section class="py-8 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col gap-6">
            {{-- Form Pencarian & Filter Server-side --}}
            <form method="GET" action="{{ route('agenda.index') }}"
                  class="bg-light-surface border border-light-outline-variant rounded-lg p-4 sm:p-5">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-4 items-end">
                    <div class="lg:col-span-4 flex flex-col gap-1.5">
                        <label for="q" class="font-label text-label-sm text-light-on-surface-variant">Cari Judul, Pemateri, atau Lokasi</label>
                        <div class="relative">
                            <span class="material-symbols-outlined text-title-md text-light-outline absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                            <input id="q"
                                   name="q"
                                   type="search"
                                   value="{{ $filters['q'] ?? '' }}"
                                   placeholder="Ketik kata kunci pencarian..."
                                   class="w-full pl-10 pr-4 py-2.5 rounded border border-light-outline-variant bg-light-background font-body text-body-sm text-light-on-surface placeholder:text-light-outline focus:outline-none focus:ring-2 focus:ring-light-primary/30 focus:border-light-primary">
                        </div>
                    </div>

                    <div class="lg:col-span-3 flex flex-col gap-1.5">
                        <label for="category" class="font-label text-label-sm text-light-on-surface-variant">Kategori</label>
                        <select id="category"
                                name="category"
                                class="w-full px-3.5 py-2.5 rounded border border-light-outline-variant bg-light-background font-body text-body-sm text-light-on-surface focus:outline-none focus:ring-2 focus:ring-light-primary/30 focus:border-light-primary">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>{{ $category }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="lg:col-span-2 flex flex-col gap-1.5">
                        <label for="status" class="font-label text-label-sm text-light-on-surface-variant">Status</label>
                        <select id="status"
                                name="status"
                                class="w-full px-3.5 py-2.5 rounded border border-light-outline-variant bg-light-background font-body text-body-sm text-light-on-surface focus:outline-none focus:ring-2 focus:ring-light-primary/30 focus:border-light-primary">
                            <option value="">Semua Status</option>
                            <option value="upcoming" @selected(($filters['status'] ?? '') === 'upcoming')>Mendatang</option>
                            <option value="ongoing" @selected(($filters['status'] ?? '') === 'ongoing')>Berlangsung</option>
                            <option value="completed" @selected(($filters['status'] ?? '') === 'completed')>Selesai</option>
                        </select>
                    </div>

                    <div class="lg:col-span-2 flex flex-col gap-1.5">
                        <label for="date" class="font-label text-label-sm text-light-on-surface-variant">Tanggal</label>
                        <input id="date"
                               name="date"
                               type="date"
                               value="{{ $filters['date'] ?? '' }}"
                               class="w-full px-3 py-2.5 rounded border border-light-outline-variant bg-light-background font-body text-body-sm text-light-on-surface tabular-nums focus:outline-none focus:ring-2 focus:ring-light-primary/30 focus:border-light-primary">
                    </div>

                    <div class="lg:col-span-1 flex">
                        <x-button type="submit" variant="primary" class="w-full px-4 py-2.5">
                            <span>Cari</span>
                        </x-button>
                    </div>
                </div>
            </form>

            {{-- Ringkasan Hasil & Reset Filter --}}
            <div class="flex flex-wrap items-center justify-between gap-3">
                <p class="font-body text-body-sm text-light-on-surface-variant tabular-nums">
                    Ditemukan <span class="font-semibold text-light-on-surface">{{ $events->total() }}</span> agenda kajian
                    @if (!empty($filters['q']))
                        untuk kata kunci "<span class="font-semibold text-light-on-surface">{{ $filters['q'] }}</span>"
                    @endif
                </p>

                @if ($hasActiveFilters)
                    <a href="{{ route('agenda.index') }}" class="inline-flex items-center gap-1 font-label text-label-sm text-light-primary hover:underline">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">refresh</span>
                        <span>Reset Filter</span>
                    </a>
                @endif
            </div>

            {{-- Grid Daftar Agenda --}}
            @if ($events->isEmpty())
                <div class="bg-light-surface border border-light-outline-variant rounded-lg p-10 sm:p-12 text-center flex flex-col items-center gap-3">
                    <span class="material-symbols-outlined text-headline-lg text-light-outline" aria-hidden="true">event_busy</span>
                    <h2 class="font-title text-title-lg text-light-on-surface">Tidak ada agenda yang sesuai</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant max-w-md">
                        Coba ubah kata kunci pencarian, kategori, status, atau tanggal pelaksanaan untuk melihat agenda lainnya.
                    </p>
                    @if ($hasActiveFilters)
                        <x-button :href="route('agenda.index')" variant="outline" class="mt-2">
                            <span>Tampilkan Semua Agenda</span>
                        </x-button>
                    @endif
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
                    @foreach ($events as $event)
                        <x-agenda-card :event="$event" />
                    @endforeach
                </div>

                {{ $events->links('components.pagination') }}
            @endif
        </div>
    </section>
@endsection
