@extends('layouts.admin')

@section('title', 'Tambah Agenda Kajian — Panel Admin UIN Nusantara')
@section('page-title', 'Tambah Agenda Kajian')
@section('page-subtitle', 'Lengkapi formulir berikut untuk menambahkan jadwal kajian atau kegiatan baru.')

@section('header-actions')
    <x-button :href="route('admin.events.index')" variant="outline-neutral">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
        <span>Kembali</span>
    </x-button>
@endsection

@section('content')
    <div class="bg-light-surface border border-light-outline-variant rounded-xl p-6 sm:p-8 max-w-3xl">
        <form method="POST" action="{{ route('admin.events.store') }}" class="flex flex-col gap-6">
            @csrf

            <x-admin.event-form-fields :event="$event" :categories="$categories" prefix="c" />

            <div class="pt-4 border-t border-light-outline-variant flex items-center justify-end gap-3">
                <x-button :href="route('admin.events.index')" variant="outline-neutral">
                    <span>Batal</span>
                </x-button>
                <x-button type="submit" variant="primary">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                    <span>Simpan Agenda</span>
                </x-button>
            </div>
        </form>
    </div>
@endsection
