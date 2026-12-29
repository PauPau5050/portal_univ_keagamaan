@props(['event' => null, 'categories' => [], 'prefix' => 'f'])

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div class="sm:col-span-2 flex flex-col gap-1.5">
        <label for="{{ $prefix }}-title" class="font-label text-label-sm text-light-on-surface">
            Judul Kajian <span class="text-error">*</span>
        </label>
        <input id="{{ $prefix }}-title"
               name="title"
               type="text"
               required
               value="{{ old('title', $event?->title) }}"
               placeholder="Contoh: Seminar Nasional Ekonomi Syariah"
               class="w-full px-3.5 py-2.5 rounded border bg-light-background font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:outline-none focus:ring-2 focus:ring-light-primary/30 focus:border-light-primary {{ $errors->has('title') ? 'border-error' : 'border-light-outline-variant' }}">
        @error('title')
            <p class="font-body text-body-sm text-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="{{ $prefix }}-speaker" class="font-label text-label-sm text-light-on-surface">
            Pemateri / Ustadz <span class="text-error">*</span>
        </label>
        <input id="{{ $prefix }}-speaker"
               name="speaker"
               type="text"
               required
               value="{{ old('speaker', $event?->speaker) }}"
               placeholder="Nama ustadz atau narasumber"
               class="w-full px-3.5 py-2.5 rounded border bg-light-background font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:outline-none focus:ring-2 focus:ring-light-primary/30 focus:border-light-primary {{ $errors->has('speaker') ? 'border-error' : 'border-light-outline-variant' }}">
        @error('speaker')
            <p class="font-body text-body-sm text-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="{{ $prefix }}-category" class="font-label text-label-sm text-light-on-surface">
            Kategori <span class="text-error">*</span>
        </label>
        <select id="{{ $prefix }}-category"
                name="category"
                required
                class="w-full px-3.5 py-2.5 rounded border bg-light-background font-body text-body-md text-light-on-surface focus:outline-none focus:ring-2 focus:ring-light-primary/30 focus:border-light-primary {{ $errors->has('category') ? 'border-error' : 'border-light-outline-variant' }}">
            <option value="">Pilih kategori...</option>
            @foreach ($categories as $category)
                <option value="{{ $category }}" @selected(old('category', $event?->category) === $category)>{{ $category }}</option>
            @endforeach
        </select>
        @error('category')
            <p class="font-body text-body-sm text-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="{{ $prefix }}-event_date" class="font-label text-label-sm text-light-on-surface">
            Tanggal Pelaksanaan <span class="text-error">*</span>
        </label>
        <input id="{{ $prefix }}-event_date"
               name="event_date"
               type="date"
               required
               value="{{ old('event_date', $event?->event_date?->format('Y-m-d')) }}"
               class="w-full px-3.5 py-2.5 rounded border bg-light-background font-body text-body-md text-light-on-surface tabular-nums focus:outline-none focus:ring-2 focus:ring-light-primary/30 focus:border-light-primary {{ $errors->has('event_date') ? 'border-error' : 'border-light-outline-variant' }}">
        @error('event_date')
            <p class="font-body text-body-sm text-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="{{ $prefix }}-start_time" class="font-label text-label-sm text-light-on-surface">
            Jam Mulai <span class="text-error">*</span>
        </label>
        <input id="{{ $prefix }}-start_time"
               name="start_time"
               type="time"
               required
               value="{{ old('start_time', $event?->timeInputValue()) }}"
               class="w-full px-3.5 py-2.5 rounded border bg-light-background font-body text-body-md text-light-on-surface tabular-nums focus:outline-none focus:ring-2 focus:ring-light-primary/30 focus:border-light-primary {{ $errors->has('start_time') ? 'border-error' : 'border-light-outline-variant' }}">
        @error('start_time')
            <p class="font-body text-body-sm text-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="{{ $prefix }}-location" class="font-label text-label-sm text-light-on-surface">
            Lokasi / Link Online <span class="text-error">*</span>
        </label>
        <input id="{{ $prefix }}-location"
               name="location"
               type="text"
               required
               value="{{ old('location', $event?->location) }}"
               placeholder="Masjid Kampus / Auditorium / Zoom"
               class="w-full px-3.5 py-2.5 rounded border bg-light-background font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:outline-none focus:ring-2 focus:ring-light-primary/30 focus:border-light-primary {{ $errors->has('location') ? 'border-error' : 'border-light-outline-variant' }}">
        @error('location')
            <p class="font-body text-body-sm text-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="{{ $prefix }}-status" class="font-label text-label-sm text-light-on-surface">
            Status Kegiatan <span class="text-error">*</span>
        </label>
        <select id="{{ $prefix }}-status"
                name="status"
                required
                class="w-full px-3.5 py-2.5 rounded border bg-light-background font-body text-body-md text-light-on-surface focus:outline-none focus:ring-2 focus:ring-light-primary/30 focus:border-light-primary {{ $errors->has('status') ? 'border-error' : 'border-light-outline-variant' }}">
            <option value="upcoming" @selected(old('status', $event?->status ?? 'upcoming') === 'upcoming')>Mendatang (upcoming)</option>
            <option value="ongoing" @selected(old('status', $event?->status) === 'ongoing')>Berlangsung (ongoing)</option>
            <option value="completed" @selected(old('status', $event?->status) === 'completed')>Selesai (completed)</option>
        </select>
        @error('status')
            <p class="font-body text-body-sm text-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="sm:col-span-2 flex flex-col gap-1.5">
        <label for="{{ $prefix }}-description" class="font-label text-label-sm text-light-on-surface">
            Deskripsi Kegiatan <span class="text-error">*</span>
        </label>
        <textarea id="{{ $prefix }}-description"
                  name="description"
                  rows="4"
                  required
                  placeholder="Tuliskan ringkasan materi dan informasi peserta..."
                  class="w-full px-3.5 py-2.5 rounded border bg-light-background font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:outline-none focus:ring-2 focus:ring-light-primary/30 focus:border-light-primary {{ $errors->has('description') ? 'border-error' : 'border-light-outline-variant' }}">{{ old('description', $event?->description) }}</textarea>
        @error('description')
            <p class="font-body text-body-sm text-error">{{ $message }}</p>
        @enderror
    </div>
</div>
