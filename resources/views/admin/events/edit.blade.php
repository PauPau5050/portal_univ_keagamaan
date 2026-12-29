@extends('layouts.admin')

@section('title', 'Edit Agenda Kajian — Panel Admin UIN Nusantara')
@section('page-title', 'Edit Agenda Kajian')
@section('page-subtitle', 'Perbarui informasi jadwal, pemateri, lokasi, atau status kegiatan.')

@section('header-actions')
    <x-button :href="route('admin.events.index')" variant="outline-neutral">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
        <span>Kembali</span>
    </x-button>
@endsection

@section('content')
    <div class="bg-light-surface border border-light-outline-variant rounded-xl p-6 sm:p-8 max-w-3xl">
        <form method="POST" action="{{ route('admin.events.update', $event) }}" class="flex flex-col gap-6">
            @csrf
            @method('PUT')

            <x-admin.event-form-fields :event="$event" :categories="$categories" prefix="e" />

            <div class="pt-4 border-t border-light-outline-variant flex items-center justify-end gap-3">
                <x-button :href="route('admin.events.index')" variant="outline-neutral">
                    <span>Batal</span>
                </x-button>
                <x-button type="submit" variant="primary">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                    <span>Simpan Perubahan</span>
                </x-button>
            </div>
        </form>
    </div>
@endsection
