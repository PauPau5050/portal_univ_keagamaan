@extends('layouts.app')

@section('title', $event->title.' — Agenda Kajian UIN Nusantara')

@section('content')
    {{-- Breadcrumb & Banner Header --}}
    <section class="bg-light-surface border-b border-light-outline-variant py-8 sm:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col gap-6">
            <nav aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-1.5 font-label text-label-sm text-light-on-surface-variant">
                    <li><a href="{{ route('home') }}" class="hover:text-light-primary transition-colors">Beranda</a></li>
                    <li aria-hidden="true"><span class="material-symbols-outlined text-title-md text-light-outline">chevron_right</span></li>
                    <li><a href="{{ route('agenda.index') }}" class="hover:text-light-primary transition-colors">Agenda Kajian</a></li>
                    <li aria-hidden="true"><span class="material-symbols-outlined text-title-md text-light-outline">chevron_right</span></li>
                    <li aria-current="page" class="text-light-primary">Detail Kajian</li>
                </ol>
            </nav>

            <div class="bg-emerald-brand text-on-emerald-brand rounded-xl p-6 sm:p-8 lg:p-10 flex flex-col gap-4">
                <div class="flex flex-wrap items-center gap-2.5">
                    <x-category-badge :category="$event->category" :inverted="true" />
                    <x-status-badge :status="$event->status" />
                </div>
                <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-on-emerald-brand max-w-4xl text-balance">
                    {{ $event->title }}
                </h1>
                <p class="font-body text-body-md sm:text-body-lg text-on-emerald-brand/90 max-w-3xl text-pretty">
                    Bersama {{ $event->speaker }} • {{ $event->formattedFullDate() }} pukul {{ $event->formattedTime() }}
                </p>
            </div>
        </div>
    </section>

    {{-- Konten Utama & Sidebar Jadwal --}}
    <section class="py-8 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col gap-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                {{-- Kolom Kiri: Deskripsi & Info Peserta --}}
                <div class="lg:col-span-8 flex flex-col gap-6">
                    <article class="bg-light-surface border border-light-outline-variant rounded-lg p-6 sm:p-8 flex flex-col gap-4">
                        <h2 class="font-headline text-headline-md text-light-on-surface">Deskripsi Kegiatan</h2>
                        <div class="font-body text-body-md text-light-on-surface-variant leading-relaxed whitespace-pre-line max-w-prose">
                            {{ $event->description }}
                        </div>
                    </article>

                    <article class="bg-light-surface border border-light-outline-variant rounded-lg p-6 sm:p-8 flex flex-col gap-4">
                        <h2 class="font-headline text-headline-md text-light-on-surface">Informasi Tambahan Peserta</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="bg-light-background border border-light-outline-variant rounded-md p-4 flex items-start gap-3">
                                <span class="material-symbols-outlined text-title-lg text-light-primary shrink-0" aria-hidden="true">groups</span>
                                <div class="flex flex-col gap-1">
                                    <span class="font-title text-title-md text-light-on-surface">Terbuka untuk Umum</span>
                                    <span class="font-body text-body-sm text-light-on-surface-variant">Mahasiswa, dosen, peneliti, dan masyarakat umum tanpa biaya pendaftaran.</span>
                                </div>
                            </div>
                            <div class="bg-light-background border border-light-outline-variant rounded-md p-4 flex items-start gap-3">
                                <span class="material-symbols-outlined text-title-lg text-warm-gold shrink-0" aria-hidden="true">workspace_premium</span>
                                <div class="flex flex-col gap-1">
                                    <span class="font-title text-title-md text-light-on-surface">E-Sertifikat &amp; Materi</span>
                                    <span class="font-body text-body-sm text-light-on-surface-variant">Peserta yang mengisi daftar hadir memperoleh e-sertifikat dan ringkasan materi kajian.</span>
                                </div>
                            </div>
                        </div>
                        <p class="font-body text-body-sm text-light-on-surface-variant">
                            Harap hadir 15 menit sebelum acara dimulai dengan mengenakan pakaian rapi dan sopan. Informasi lebih lanjut: <span class="font-label text-label-sm text-light-primary">kajian@uin-nusantara.ac.id</span>.
                        </p>
                    </article>
                </div>

                {{-- Kolom Kanan: Sidebar Sticky Jadwal --}}
                <aside class="lg:col-span-4 lg:sticky lg:top-28">
                    <div class="bg-light-surface border border-light-outline-variant rounded-lg p-6 flex flex-col gap-5">
                        <div class="pb-3 border-b border-light-outline-variant flex items-center justify-between gap-2">
                            <h2 class="font-title text-title-lg text-light-on-surface">Informasi Jadwal</h2>
                            <span class="material-symbols-outlined text-title-lg text-light-primary" aria-hidden="true">event_available</span>
                        </div>

                        <dl class="flex flex-col gap-4">
                            <div class="flex items-start gap-3">
                                <div class="w-9 h-9 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">person</span>
                                </div>
                                <div class="flex flex-col gap-0.5 min-w-0">
                                    <dt class="font-label text-label-sm text-light-outline">Pemateri / Ustadz</dt>
                                    <dd class="font-title text-title-md text-light-on-surface">{{ $event->speaker }}</dd>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <div class="w-9 h-9 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">calendar_today</span>
                                </div>
                                <div class="flex flex-col gap-0.5">
                                    <dt class="font-label text-label-sm text-light-outline">Tanggal Pelaksanaan</dt>
                                    <dd class="font-title text-title-md text-light-on-surface tabular-nums">{{ $event->formattedFullDate() }}</dd>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <div class="w-9 h-9 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">schedule</span>
                                </div>
                                <div class="flex flex-col gap-0.5">
                                    <dt class="font-label text-label-sm text-light-outline">Jam Mulai</dt>
                                    <dd class="font-title text-title-md text-light-on-surface tabular-nums">{{ $event->formattedTime() }}</dd>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <div class="w-9 h-9 rounded-md bg-warm-gold-soft text-on-warm-gold-soft flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $event->isOnline() ? 'videocam' : 'location_on' }}</span>
                                </div>
                                <div class="flex flex-col gap-0.5 min-w-0">
                                    <dt class="font-label text-label-sm text-light-outline">Lokasi / Media</dt>
                                    <dd class="font-title text-title-md text-light-on-surface">{{ $event->location }}</dd>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <div class="w-9 h-9 rounded-md bg-light-surface-container text-light-on-surface-variant flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">info</span>
                                </div>
                                <div class="flex flex-col gap-1">
                                    <dt class="font-label text-label-sm text-light-outline">Status Kegiatan</dt>
                                    <dd><x-status-badge :status="$event->status" /></dd>
                                </div>
                            </div>
                        </dl>

                        <div class="pt-4 border-t border-light-outline-variant flex flex-col gap-3">
                            <x-button :href="route('agenda.index')" variant="outline" class="w-full py-3">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                                <span>Kembali ke Daftar Agenda</span>
                            </x-button>
                        </div>
                    </div>
                </aside>
            </div>

            {{-- Agenda Terkait --}}
            @if ($relatedEvents->isNotEmpty())
                <div class="pt-8 border-t border-light-outline-variant flex flex-col gap-6">
                    <div class="flex flex-wrap items-end justify-between gap-3">
                        <h2 class="font-headline text-headline-md text-light-on-surface">Agenda Kajian Terkait</h2>
                        <a href="{{ route('agenda.index') }}" class="inline-flex items-center gap-1 font-label text-label-lg text-light-primary hover:underline">
                            <span>Lihat Semua</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
                        @foreach ($relatedEvents as $related)
                            <x-agenda-card :event="$related" :compact="true" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
