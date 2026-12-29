@extends('layouts.admin')

@section('title', 'Kelola Agenda Kajian — Panel Admin UIN Nusantara')
@section('page-title', 'Kelola Agenda Kajian')
@section('page-subtitle', 'Manajemen jadwal kajian rutin, seminar, tabligh akbar, dan peringatan hari besar Islam.')

@section('header-actions')
    <x-button type="button"
              variant="accent"
              @click="$dispatch('open-event-modal', { mode: 'create' })">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
        <span>Tambah Agenda</span>
    </x-button>
@endsection

@php
    $hasModalErrors = $errors->any() && in_array(old('_form_mode'), ['create', 'edit'], true);
    $initialMode = $hasModalErrors ? old('_form_mode') : 'create';
    $initialAction = ($initialMode === 'edit' && old('_event_id'))
        ? route('admin.events.update', ['religiousEvent' => old('_event_id')])
        : route('admin.events.store');
@endphp

@section('content')
    <div x-data="{
            modalOpen: {{ $hasModalErrors ? 'true' : 'false' }},
            mode: @js($initialMode),
            formAction: @js($initialAction),
            eventId: @js(old('_event_id', '')),
            form: {
                title: @js(old('title', '')),
                speaker: @js(old('speaker', '')),
                category: @js(old('category', '')),
                event_date: @js(old('event_date', '')),
                start_time: @js(old('start_time', '')),
                location: @js(old('location', '')),
                status: @js(old('status', 'upcoming')),
                description: @js(old('description', '')),
            },
            deleteOpen: false,
            deleteAction: '',
            deleteTitle: '',
            openCreate() {
                this.mode = 'create';
                this.eventId = '';
                this.formAction = @js(route('admin.events.store'));
                this.form = {
                    title: '',
                    speaker: '',
                    category: '',
                    event_date: '',
                    start_time: '',
                    location: '',
                    status: 'upcoming',
                    description: '',
                };
                this.modalOpen = true;
            },
            openEdit(eventData) {
                this.mode = 'edit';
                this.eventId = eventData.id;
                this.formAction = eventData.updateUrl;
                this.form = {
                    title: eventData.title,
                    speaker: eventData.speaker,
                    category: eventData.category,
                    event_date: eventData.event_date,
                    start_time: eventData.start_time,
                    location: eventData.location,
                    status: eventData.status,
                    description: eventData.description,
                };
                this.modalOpen = true;
            },
            confirmDelete(action, title) {
                this.deleteAction = action;
                this.deleteTitle = title;
                this.deleteOpen = true;
            }
        }"
         @open-event-modal.window="$event.detail.mode === 'edit' ? openEdit($event.detail.event) : openCreate()"
         @keydown.escape.window="modalOpen = false; deleteOpen = false"
         class="flex flex-col gap-6">

        {{-- 4 Kartu Ringkasan Statistik --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <article class="bg-light-surface border border-light-outline-variant rounded-lg p-5 flex items-center justify-between gap-4">
                <div class="flex flex-col gap-1">
                    <span class="font-label text-label-sm text-light-outline">Total Agenda</span>
                    <span class="font-headline text-headline-md text-light-on-surface tabular-nums">{{ $stats['total'] }}</span>
                </div>
                <div class="w-11 h-11 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">event_note</span>
                </div>
            </article>

            <article class="bg-light-surface border border-light-outline-variant rounded-lg p-5 flex items-center justify-between gap-4">
                <div class="flex flex-col gap-1">
                    <span class="font-label text-label-sm text-light-outline">Mendatang</span>
                    <span class="font-headline text-headline-md text-light-on-surface tabular-nums">{{ $stats['upcoming'] }}</span>
                </div>
                <div class="w-11 h-11 rounded-md bg-success-container text-on-success-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">upcoming</span>
                </div>
            </article>

            <article class="bg-light-surface border border-light-outline-variant rounded-lg p-5 flex items-center justify-between gap-4">
                <div class="flex flex-col gap-1">
                    <span class="font-label text-label-sm text-light-outline">Berlangsung</span>
                    <span class="font-headline text-headline-md text-light-on-surface tabular-nums">{{ $stats['ongoing'] }}</span>
                </div>
                <div class="w-11 h-11 rounded-md bg-warm-gold-soft text-on-warm-gold-soft flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">sensors</span>
                </div>
            </article>

            <article class="bg-light-surface border border-light-outline-variant rounded-lg p-5 flex items-center justify-between gap-4">
                <div class="flex flex-col gap-1">
                    <span class="font-label text-label-sm text-light-outline">Selesai</span>
                    <span class="font-headline text-headline-md text-light-on-surface tabular-nums">{{ $stats['completed'] }}</span>
                </div>
                <div class="w-11 h-11 rounded-md bg-light-surface-container text-light-on-surface-variant flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">task_alt</span>
                </div>
            </article>
        </div>

        {{-- Bar Pencarian & Filter --}}
        <form method="GET" action="{{ route('admin.events.index') }}"
              class="bg-light-surface border border-light-outline-variant rounded-lg p-4 flex flex-col lg:flex-row items-stretch lg:items-center gap-3">
            <div class="relative flex-1">
                <span class="material-symbols-outlined text-title-md text-light-outline absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                <input name="q"
                       type="search"
                       aria-label="Cari agenda kajian"
                       value="{{ $filters['q'] ?? '' }}"
                       placeholder="Cari judul kajian, pemateri, atau lokasi..."
                       class="w-full pl-10 pr-4 py-2 rounded border border-light-outline-variant bg-light-background font-body text-body-sm text-light-on-surface placeholder:text-light-outline focus:outline-none focus:ring-2 focus:ring-light-primary/30 focus:border-light-primary">
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <select name="category" aria-label="Filter kategori"
                        class="px-3.5 py-2 rounded border border-light-outline-variant bg-light-background font-body text-body-sm text-light-on-surface focus:outline-none focus:ring-2 focus:ring-light-primary/30 focus:border-light-primary">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>{{ $category }}</option>
                    @endforeach
                </select>

                <select name="status" aria-label="Filter status"
                        class="px-3.5 py-2 rounded border border-light-outline-variant bg-light-background font-body text-body-sm text-light-on-surface focus:outline-none focus:ring-2 focus:ring-light-primary/30 focus:border-light-primary">
                    <option value="">Semua Status</option>
                    <option value="upcoming" @selected(($filters['status'] ?? '') === 'upcoming')>Mendatang</option>
                    <option value="ongoing" @selected(($filters['status'] ?? '') === 'ongoing')>Berlangsung</option>
                    <option value="completed" @selected(($filters['status'] ?? '') === 'completed')>Selesai</option>
                </select>

                <div class="flex items-center gap-2">
                    <x-button type="submit" variant="primary" class="flex-1 sm:flex-none px-4 py-2 text-label-sm">
                        <span>Filter</span>
                    </x-button>
                    @if (!empty($filters['q']) || !empty($filters['category']) || !empty($filters['status']))
                        <a href="{{ route('admin.events.index') }}" class="px-3 py-2 font-label text-label-sm text-light-primary hover:underline whitespace-nowrap">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>

        {{-- Tabel Data Desktop --}}
        <div class="hidden md:block bg-light-surface border border-light-outline-variant rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-light-surface-container-low border-b border-light-outline-variant">
                            <th class="px-4 py-3.5 font-label text-label-sm text-light-on-surface-variant">No</th>
                            <th class="px-4 py-3.5 font-label text-label-sm text-light-on-surface-variant">Judul Kajian</th>
                            <th class="px-4 py-3.5 font-label text-label-sm text-light-on-surface-variant">Pemateri</th>
                            <th class="px-4 py-3.5 font-label text-label-sm text-light-on-surface-variant">Kategori</th>
                            <th class="px-4 py-3.5 font-label text-label-sm text-light-on-surface-variant">Tanggal &amp; Jam</th>
                            <th class="px-4 py-3.5 font-label text-label-sm text-light-on-surface-variant">Lokasi</th>
                            <th class="px-4 py-3.5 font-label text-label-sm text-light-on-surface-variant">Status</th>
                            <th class="px-4 py-3.5 font-label text-label-sm text-light-on-surface-variant text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @forelse ($events as $index => $event)
                            @php
                                $eventPayload = [
                                    'id' => $event->id,
                                    'title' => $event->title,
                                    'speaker' => $event->speaker,
                                    'category' => $event->category,
                                    'event_date' => $event->event_date?->format('Y-m-d') ?? '',
                                    'start_time' => $event->timeInputValue(),
                                    'location' => $event->location,
                                    'status' => $event->status,
                                    'description' => $event->description,
                                    'updateUrl' => route('admin.events.update', $event),
                                ];
                            @endphp
                            <tr class="hover:bg-light-surface-container-low transition-colors">
                                <td class="px-4 py-4 font-body text-body-sm text-light-on-surface-variant tabular-nums">
                                    {{ $events->firstItem() + $index }}
                                </td>
                                <td class="px-4 py-4">
                                    <a href="{{ route('agenda.show', $event) }}" target="_blank" rel="noopener"
                                       class="font-title text-title-md text-light-on-surface hover:text-light-primary transition-colors">
                                        {{ $event->title }}
                                    </a>
                                </td>
                                <td class="px-4 py-4 font-body text-body-sm text-light-on-surface-variant">{{ $event->speaker }}</td>
                                <td class="px-4 py-4 font-body text-body-sm text-light-on-surface-variant whitespace-nowrap">{{ $event->category }}</td>
                                <td class="px-4 py-4 font-body text-body-sm text-light-on-surface-variant tabular-nums whitespace-nowrap">
                                    {{ $event->shortDate() }} • {{ substr($event->timeInputValue(), 0, 5) }}
                                </td>
                                <td class="px-4 py-4 font-body text-body-sm text-light-on-surface-variant">{{ $event->location }}</td>
                                <td class="px-4 py-4"><x-status-badge :status="$event->status" /></td>
                                <td class="px-4 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <button type="button"
                                                @click="openEdit(@js($eventPayload))"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded border border-light-primary/30 bg-light-surface text-light-primary font-label text-label-sm hover:bg-light-primary-container transition-colors cursor-pointer">
                                            <span class="material-symbols-outlined text-label-lg" aria-hidden="true">edit</span>
                                            <span>Edit</span>
                                        </button>
                                        <button type="button"
                                                @click="confirmDelete(@js(route('admin.events.destroy', $event)), @js($event->title))"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded border border-error/30 bg-light-surface text-error font-label text-label-sm hover:bg-red-50 transition-colors cursor-pointer">
                                            <span class="material-symbols-outlined text-label-lg" aria-hidden="true">delete</span>
                                            <span>Hapus</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center gap-2">
                                        <span class="material-symbols-outlined text-headline-lg text-light-outline" aria-hidden="true">event_busy</span>
                                        <p class="font-title text-title-md text-light-on-surface">Belum ada data agenda kajian</p>
                                        <p class="font-body text-body-sm text-light-on-surface-variant">Klik tombol "Tambah Agenda" untuk menambahkan kegiatan baru.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Daftar Kartu Mobile (< md) agar rapi di 360px --}}
        <div class="md:hidden flex flex-col gap-4">
            @forelse ($events as $event)
                @php
                    $eventPayload = [
                        'id' => $event->id,
                        'title' => $event->title,
                        'speaker' => $event->speaker,
                        'category' => $event->category,
                        'event_date' => $event->event_date?->format('Y-m-d') ?? '',
                        'start_time' => $event->timeInputValue(),
                        'location' => $event->location,
                        'status' => $event->status,
                        'description' => $event->description,
                        'updateUrl' => route('admin.events.update', $event),
                    ];
                @endphp
                <article class="bg-light-surface border border-light-outline-variant rounded-lg p-4 flex flex-col gap-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <x-category-badge :category="$event->category" />
                        <x-status-badge :status="$event->status" />
                    </div>
                    <div class="flex flex-col gap-1">
                        <h2 class="font-title text-title-md text-light-on-surface">{{ $event->title }}</h2>
                        <p class="font-body text-body-sm text-light-on-surface-variant">{{ $event->speaker }}</p>
                        <p class="font-body text-body-sm text-light-on-surface-variant tabular-nums">
                            {{ $event->shortDate() }} • {{ $event->formattedTime() }}
                        </p>
                        <p class="font-body text-body-sm text-light-on-surface-variant">{{ $event->location }}</p>
                    </div>
                    <div class="pt-3 border-t border-light-outline-variant flex items-center gap-2">
                        <button type="button"
                                @click="openEdit(@js($eventPayload))"
                                class="flex-1 inline-flex items-center justify-center gap-1 px-3 py-2 rounded border border-light-primary/30 bg-light-surface text-light-primary font-label text-label-sm hover:bg-light-primary-container">
                            <span class="material-symbols-outlined text-label-lg" aria-hidden="true">edit</span>
                            <span>Edit</span>
                        </button>
                        <button type="button"
                                @click="confirmDelete(@js(route('admin.events.destroy', $event)), @js($event->title))"
                                class="flex-1 inline-flex items-center justify-center gap-1 px-3 py-2 rounded border border-error/30 bg-light-surface text-error font-label text-label-sm hover:bg-red-50">
                            <span class="material-symbols-outlined text-label-lg" aria-hidden="true">delete</span>
                            <span>Hapus</span>
                        </button>
                    </div>
                </article>
            @empty
                <div class="bg-light-surface border border-light-outline-variant rounded-lg p-8 text-center flex flex-col items-center gap-2">
                    <span class="material-symbols-outlined text-headline-lg text-light-outline" aria-hidden="true">event_busy</span>
                    <p class="font-title text-title-md text-light-on-surface">Belum ada data agenda kajian</p>
                </div>
            @endforelse
        </div>

        {{ $events->links('components.pagination') }}

        {{-- Modal Tambah / Edit Agenda Kajian (Alpine.js) --}}
        <div x-show="modalOpen"
             x-cloak
             role="dialog"
             aria-modal="true"
             aria-labelledby="event-modal-title"
             class="fixed inset-0 z-50 bg-light-on-surface/50 flex items-center justify-center p-4">
            <div @click.outside="modalOpen = false"
                 class="bg-light-surface border border-light-outline-variant rounded-xl w-full max-w-2xl p-5 sm:p-8 flex flex-col gap-5 max-h-[90vh] overflow-y-auto">
                <div class="flex items-start justify-between gap-3 pb-3 border-b border-light-outline-variant">
                    <div class="flex flex-col gap-0.5">
                        <h2 id="event-modal-title"
                            class="font-headline text-headline-md text-light-on-surface"
                            x-text="mode === 'edit' ? 'Edit Agenda Kajian' : 'Tambah Agenda Kajian'">
                            Tambah Agenda Kajian
                        </h2>
                        <p class="font-body text-body-sm text-light-on-surface-variant">
                            Lengkapi detail jadwal kegiatan keislaman untuk ditampilkan di portal publik.
                        </p>
                    </div>
                    <button type="button"
                            @click="modalOpen = false"
                            aria-label="Tutup modal"
                            class="w-9 h-9 rounded flex items-center justify-center text-light-outline hover:bg-light-surface-container shrink-0 cursor-pointer">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
                    </button>
                </div>

                @if ($hasModalErrors)
                    <div role="alert" class="px-4 py-3 rounded-lg bg-red-50 border border-error/30 text-error font-body text-body-sm">
                        <p class="font-label text-label-sm mb-1">Periksa kembali input Anda:</p>
                        <ul class="list-disc pl-5 space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" :action="formAction" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @csrf
                    <template x-if="mode === 'edit'">
                        <input type="hidden" name="_method" value="PUT">
                    </template>
                    <input type="hidden" name="_form_mode" :value="mode">
                    <input type="hidden" name="_event_id" :value="eventId">

                    <div class="sm:col-span-2 flex flex-col gap-1.5">
                        <label for="m-title" class="font-label text-label-sm text-light-on-surface">Judul Kajian <span class="text-error">*</span></label>
                        <input id="m-title" name="title" type="text" required x-model="form.title"
                               placeholder="Contoh: Seminar Nasional Ekonomi Syariah"
                               class="w-full px-3.5 py-2.5 rounded border border-light-outline-variant bg-light-background font-body text-body-md text-light-on-surface focus:outline-none focus:ring-2 focus:ring-light-primary/30 focus:border-light-primary">
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="m-speaker" class="font-label text-label-sm text-light-on-surface">Pemateri / Ustadz <span class="text-error">*</span></label>
                        <input id="m-speaker" name="speaker" type="text" required x-model="form.speaker"
                               placeholder="Nama ustadz atau narasumber"
                               class="w-full px-3.5 py-2.5 rounded border border-light-outline-variant bg-light-background font-body text-body-md text-light-on-surface focus:outline-none focus:ring-2 focus:ring-light-primary/30 focus:border-light-primary">
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="m-category" class="font-label text-label-sm text-light-on-surface">Kategori <span class="text-error">*</span></label>
                        <select id="m-category" name="category" required x-model="form.category"
                                class="w-full px-3.5 py-2.5 rounded border border-light-outline-variant bg-light-background font-body text-body-md text-light-on-surface focus:outline-none focus:ring-2 focus:ring-light-primary/30 focus:border-light-primary">
                            <option value="">Pilih kategori...</option>
                            @foreach (\App\Models\ReligiousEvent::CATEGORIES as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="m-event_date" class="font-label text-label-sm text-light-on-surface">Tanggal Pelaksanaan <span class="text-error">*</span></label>
                        <input id="m-event_date" name="event_date" type="date" required x-model="form.event_date"
                               class="w-full px-3.5 py-2.5 rounded border border-light-outline-variant bg-light-background font-body text-body-md text-light-on-surface tabular-nums focus:outline-none focus:ring-2 focus:ring-light-primary/30 focus:border-light-primary">
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="m-start_time" class="font-label text-label-sm text-light-on-surface">Jam Mulai <span class="text-error">*</span></label>
                        <input id="m-start_time" name="start_time" type="time" required x-model="form.start_time"
                               class="w-full px-3.5 py-2.5 rounded border border-light-outline-variant bg-light-background font-body text-body-md text-light-on-surface tabular-nums focus:outline-none focus:ring-2 focus:ring-light-primary/30 focus:border-light-primary">
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="m-location" class="font-label text-label-sm text-light-on-surface">Lokasi / Link Online <span class="text-error">*</span></label>
                        <input id="m-location" name="location" type="text" required x-model="form.location"
                               placeholder="Masjid Kampus / Auditorium / Zoom"
                               class="w-full px-3.5 py-2.5 rounded border border-light-outline-variant bg-light-background font-body text-body-md text-light-on-surface focus:outline-none focus:ring-2 focus:ring-light-primary/30 focus:border-light-primary">
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="m-status" class="font-label text-label-sm text-light-on-surface">Status Kegiatan <span class="text-error">*</span></label>
                        <select id="m-status" name="status" required x-model="form.status"
                                class="w-full px-3.5 py-2.5 rounded border border-light-outline-variant bg-light-background font-body text-body-md text-light-on-surface focus:outline-none focus:ring-2 focus:ring-light-primary/30 focus:border-light-primary">
                            <option value="upcoming">Mendatang (upcoming)</option>
                            <option value="ongoing">Berlangsung (ongoing)</option>
                            <option value="completed">Selesai (completed)</option>
                        </select>
                    </div>

                    <div class="sm:col-span-2 flex flex-col gap-1.5">
                        <label for="m-description" class="font-label text-label-sm text-light-on-surface">Deskripsi Kegiatan <span class="text-error">*</span></label>
                        <textarea id="m-description" name="description" rows="4" required x-model="form.description"
                                  placeholder="Tuliskan ringkasan materi dan informasi peserta..."
                                  class="w-full px-3.5 py-2.5 rounded border border-light-outline-variant bg-light-background font-body text-body-md text-light-on-surface focus:outline-none focus:ring-2 focus:ring-light-primary/30 focus:border-light-primary"></textarea>
                    </div>

                    <div class="sm:col-span-2 pt-4 border-t border-light-outline-variant flex items-center justify-end gap-3">
                        <x-button type="button" variant="outline-neutral" @click="modalOpen = false">
                            <span>Batal</span>
                        </x-button>
                        <x-button type="submit" variant="primary">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                            <span x-text="mode === 'edit' ? 'Simpan Perubahan' : 'Simpan Agenda'">Simpan</span>
                        </x-button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Konfirmasi Hapus --}}
        <div x-show="deleteOpen"
             x-cloak
             role="dialog"
             aria-modal="true"
             aria-labelledby="delete-modal-title"
             class="fixed inset-0 z-50 bg-light-on-surface/50 flex items-center justify-center p-4">
            <div @click.outside="deleteOpen = false"
                 class="bg-light-surface border border-light-outline-variant rounded-xl w-full max-w-md p-6 flex flex-col gap-4">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-full bg-red-50 text-error flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">warning</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <h2 id="delete-modal-title" class="font-title text-title-lg text-light-on-surface">Hapus Agenda Kajian?</h2>
                        <p class="font-body text-body-sm text-light-on-surface-variant">
                            Anda yakin ingin menghapus agenda <span class="font-semibold text-light-on-surface" x-text="deleteTitle"></span>? Tindakan ini tidak dapat dibatalkan.
                        </p>
                    </div>
                </div>

                <div class="pt-3 border-t border-light-outline-variant flex items-center justify-end gap-3">
                    <x-button type="button" variant="outline-neutral" @click="deleteOpen = false">
                        <span>Batal</span>
                    </x-button>
                    <form method="POST" :action="deleteAction">
                        @csrf
                        @method('DELETE')
                        <x-button type="submit" variant="danger">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                            <span>Ya, Hapus</span>
                        </x-button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
