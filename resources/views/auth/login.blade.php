@extends('layouts.guest')

@section('title', 'Login Panel Admin — Universitas Islam Nusantara')

@section('content')
    <div x-data="{ showPassword: false }" class="w-full max-w-md bg-light-surface border border-light-outline-variant rounded-xl p-6 sm:p-8 flex flex-col gap-6">
        {{-- Logo & Brand --}}
        <div class="flex flex-col items-center text-center gap-3">
            <div class="w-12 h-12 rounded-lg bg-emerald-brand text-on-emerald-brand flex items-center justify-center">
                <span class="material-symbols-outlined text-headline-md" aria-hidden="true">school</span>
            </div>
            <div class="flex flex-col items-center gap-1.5">
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-warm-gold-soft text-on-warm-gold-soft font-label text-label-sm">
                    Universitas Islam Nusantara
                </span>
                <h1 class="font-headline text-headline-md text-light-on-surface">Login Panel Admin</h1>
                <p class="font-body text-body-sm text-light-on-surface-variant">
                    Masuk untuk mengelola jadwal dan agenda kajian kampus.
                </p>
            </div>
        </div>

        {{-- Form Login --}}
        <form method="POST" action="{{ route('login.attempt') }}" class="flex flex-col gap-4">
            @csrf

            <div class="flex flex-col gap-1.5">
                <label for="email" class="font-label text-label-sm text-light-on-surface">Email</label>
                <div class="relative">
                    <span class="material-symbols-outlined text-title-md text-light-outline absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">mail</span>
                    <input id="email"
                           name="email"
                           type="email"
                           autocomplete="email"
                           autofocus
                           required
                           value="{{ old('email') }}"
                           placeholder="admin@uin-nusantara.ac.id"
                           class="w-full pl-10 pr-4 py-2.5 rounded border bg-light-background font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:outline-none focus:ring-2 focus:ring-light-primary/30 focus:border-light-primary {{ $errors->has('email') ? 'border-error' : 'border-light-outline-variant' }}">
                </div>
                @error('email')
                    <p class="font-body text-body-sm text-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="password" class="font-label text-label-sm text-light-on-surface">Password</label>
                <div class="relative">
                    <span class="material-symbols-outlined text-title-md text-light-outline absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">lock</span>
                    <input id="password"
                           name="password"
                           :type="showPassword ? 'text' : 'password'"
                           autocomplete="current-password"
                           required
                           placeholder="Masukkan kata sandi"
                           class="w-full pl-10 pr-11 py-2.5 rounded border bg-light-background font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:outline-none focus:ring-2 focus:ring-light-primary/30 focus:border-light-primary {{ $errors->has('password') ? 'border-error' : 'border-light-outline-variant' }}">
                    <button type="button"
                            @click="showPassword = !showPassword"
                            :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                            class="absolute right-2.5 top-1/2 -translate-y-1/2 text-light-outline hover:text-light-on-surface p-1 cursor-pointer">
                        <span class="material-symbols-outlined text-title-md" x-text="showPassword ? 'visibility_off' : 'visibility'" aria-hidden="true">visibility</span>
                    </button>
                </div>
                @error('password')
                    <p class="font-body text-body-sm text-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between gap-2 pt-1">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox"
                           name="remember"
                           value="1"
                           @checked(old('remember'))
                           class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
                    <span class="font-body text-body-sm text-light-on-surface-variant">Ingat Saya</span>
                </label>
            </div>

            <x-button type="submit" variant="primary" class="w-full py-3 mt-1">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
                <span>Masuk</span>
            </x-button>
        </form>

        <div class="pt-4 border-t border-light-outline-variant text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center justify-center gap-1.5 font-label text-label-lg text-light-primary hover:underline">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Beranda</span>
            </a>
        </div>
    </div>
@endsection
