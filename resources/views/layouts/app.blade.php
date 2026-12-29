<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Universitas Islam Nusantara — Portal Resmi Kampus')</title>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .material-symbols-outlined {
            display: inline-block;
            width: 1em;
            height: 1em;
            line-height: 1 !important;
            box-sizing: content-box;
            overflow: hidden;
            white-space: nowrap;
            direction: ltr;
            vertical-align: middle;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-light-background text-light-on-background font-body antialiased overflow-x-hidden">
    <div class="min-h-screen flex flex-col">
        {{-- Sticky Navbar Publik --}}
        <header x-data="{ mobileOpen: false }" class="sticky top-0 z-40 bg-light-surface border-b border-light-outline-variant">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 h-20 flex items-center justify-between gap-3 sm:gap-6">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-md bg-emerald-brand text-on-emerald-brand flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-headline-md" aria-hidden="true">school</span>
                    </div>
                    <div class="flex flex-col min-w-0">
                        <span class="font-title text-title-md text-light-on-surface leading-tight truncate">Universitas Islam Nusantara</span>
                        <span class="font-label text-label-sm text-light-on-surface-variant truncate">Ilmu • Iman • Amal</span>
                    </div>
                </a>

                {{-- Navigasi Desktop --}}
                <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-6">
                    <a href="{{ route('home') }}"
                       class="font-label text-label-lg transition-colors duration-state-change {{ request()->routeIs('home') ? 'text-light-primary' : 'text-light-on-surface-variant hover:text-light-primary' }}">
                        Beranda
                    </a>
                    <a href="{{ route('home') }}#sambutan" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change">
                        Profil
                    </a>
                    <a href="{{ route('home') }}#prodi" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change">
                        Program Studi
                    </a>
                    <a href="{{ route('home') }}#fasilitas" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change">
                        Fasilitas
                    </a>
                    <a href="{{ route('agenda.index') }}"
                       class="font-label text-label-lg transition-colors duration-state-change {{ request()->routeIs('agenda.*') ? 'text-light-primary' : 'text-light-on-surface-variant hover:text-light-primary' }}">
                        Agenda Kajian
                    </a>
                    <a href="{{ route('home') }}#berita" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change">
                        Berita
                    </a>
                </nav>

                {{-- Aksi Kanan & Toggle Mobile --}}
                <div class="flex items-center gap-2 shrink-0">
                    @auth
                        <x-button :href="route('admin.events.index')" variant="primary" class="hidden sm:inline-flex">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">dashboard</span>
                            <span>Panel Admin</span>
                        </x-button>
                    @else
                        <x-button :href="route('login')" variant="primary" class="hidden sm:inline-flex">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
                            <span>Login Admin</span>
                        </x-button>
                    @endauth

                    <button type="button"
                            @click="mobileOpen = !mobileOpen"
                            :aria-expanded="mobileOpen.toString()"
                            aria-label="Buka menu navigasi"
                            class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded bg-light-surface border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-title-lg" x-text="mobileOpen ? 'close' : 'menu'" aria-hidden="true">menu</span>
                    </button>
                </div>
            </div>

            {{-- Drawer Navigasi Mobile --}}
            <div x-show="mobileOpen"
                 x-cloak
                 x-transition:enter="transition ease-surface-enter duration-surface-enter"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-surface-exit duration-surface-exit"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 class="lg:hidden bg-light-surface border-t border-light-outline-variant px-4 py-4">
                <nav aria-label="Navigasi mobile" class="flex flex-col gap-1">
                    <a href="{{ route('home') }}" @click="mobileOpen = false"
                       class="px-3 py-2.5 rounded font-label text-label-lg {{ request()->routeIs('home') ? 'bg-light-primary-container text-light-on-primary-container' : 'text-light-on-surface-variant hover:bg-light-surface-container' }}">
                        Beranda
                    </a>
                    <a href="{{ route('home') }}#sambutan" @click="mobileOpen = false"
                       class="px-3 py-2.5 rounded font-label text-label-lg text-light-on-surface-variant hover:bg-light-surface-container">
                        Profil
                    </a>
                    <a href="{{ route('home') }}#prodi" @click="mobileOpen = false"
                       class="px-3 py-2.5 rounded font-label text-label-lg text-light-on-surface-variant hover:bg-light-surface-container">
                        Program Studi
                    </a>
                    <a href="{{ route('home') }}#fasilitas" @click="mobileOpen = false"
                       class="px-3 py-2.5 rounded font-label text-label-lg text-light-on-surface-variant hover:bg-light-surface-container">
                        Fasilitas
                    </a>
                    <a href="{{ route('agenda.index') }}" @click="mobileOpen = false"
                       class="px-3 py-2.5 rounded font-label text-label-lg {{ request()->routeIs('agenda.*') ? 'bg-light-primary-container text-light-on-primary-container' : 'text-light-on-surface-variant hover:bg-light-surface-container' }}">
                        Agenda Kajian
                    </a>
                    <a href="{{ route('home') }}#berita" @click="mobileOpen = false"
                       class="px-3 py-2.5 rounded font-label text-label-lg text-light-on-surface-variant hover:bg-light-surface-container">
                        Berita
                    </a>

                    <div class="pt-3 mt-2 border-t border-light-outline-variant">
                        @auth
                            <x-button :href="route('admin.events.index')" variant="primary" class="w-full">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">dashboard</span>
                                <span>Panel Admin</span>
                            </x-button>
                        @else
                            <x-button :href="route('login')" variant="primary" class="w-full">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
                                <span>Login Admin</span>
                            </x-button>
                        @endauth
                    </div>
                </nav>
            </div>
        </header>

        {{-- Flash Message Global --}}
        <x-flash-message class="max-w-7xl mx-auto px-4 sm:px-6 pt-4 w-full" />

        {{-- Konten Utama --}}
        <main class="flex-1">
            @yield('content')
        </main>

        {{-- Footer Lengkap Hijau Zamrud Tua --}}
        <footer class="bg-emerald-brand text-on-emerald-brand">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 py-12 sm:py-14 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10">
                <div class="lg:col-span-4 flex flex-col gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-md bg-on-emerald-brand/15 flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-headline-md text-on-emerald-brand" aria-hidden="true">school</span>
                        </div>
                        <span class="font-title text-title-lg text-on-emerald-brand">Universitas Islam Nusantara</span>
                    </div>
                    <p class="font-body text-body-sm text-on-emerald-brand/85 max-w-sm">
                        Perguruan tinggi Islam modern yang mengintegrasikan keunggulan akademik, riset ilmiah, dan pembinaan akhlak mulia.
                    </p>
                    <div class="flex items-center gap-3 pt-2">
                        <a href="#instagram" aria-label="Instagram Universitas Islam Nusantara" class="w-9 h-9 rounded-full bg-on-emerald-brand/15 flex items-center justify-center hover:bg-on-emerald-brand/25 transition-colors">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2Zm0 1.5A4.25 4.25 0 0 0 3.5 7.75v8.5a4.25 4.25 0 0 0 4.25 4.25h8.5a4.25 4.25 0 0 0 4.25-4.25v-8.5a4.25 4.25 0 0 0-4.25-4.25h-8.5ZM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10Zm0 1.5a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7Zm5.25-2.5a1 1 0 1 1 0 2 1 1 0 0 1 0-2Z"></path></svg>
                        </a>
                        <a href="#youtube" aria-label="YouTube Universitas Islam Nusantara" class="w-9 h-9 rounded-full bg-on-emerald-brand/15 flex items-center justify-center hover:bg-on-emerald-brand/25 transition-colors">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M21.58 7.19a2.75 2.75 0 0 0-1.94-1.94C17.93 4.8 12 4.8 12 4.8s-5.93 0-7.64.45A2.75 2.75 0 0 0 2.42 7.2 28.7 28.7 0 0 0 2 12a28.7 28.7 0 0 0 .42 4.81 2.75 2.75 0 0 0 1.94 1.94c1.71.45 7.64.45 7.64.45s5.93 0 7.64-.45a2.75 2.75 0 0 0 1.94-1.94A28.7 28.7 0 0 0 22 12a28.7 28.7 0 0 0-.42-4.81ZM10 15.2V8.8l5.5 3.2-5.5 3.2Z"></path></svg>
                        </a>
                        <a href="#linkedin" aria-label="LinkedIn Universitas Islam Nusantara" class="w-9 h-9 rounded-full bg-on-emerald-brand/15 flex items-center justify-center hover:bg-on-emerald-brand/25 transition-colors">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14Zm-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75ZM6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68Zm1.39 9.94v-8.37H5.5v8.37h2.77Z"></path></svg>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-3 flex flex-col gap-3">
                    <h3 class="font-title text-title-md text-on-emerald-brand">Tautan Cepat</h3>
                    <ul class="flex flex-col gap-2 text-on-emerald-brand/85">
                        <li><a href="{{ route('home') }}#sambutan" class="font-body text-body-sm hover:underline">Profil &amp; Sambutan Rektor</a></li>
                        <li><a href="{{ route('home') }}#visi-misi" class="font-body text-body-sm hover:underline">Visi, Misi &amp; Nilai Inti</a></li>
                        <li><a href="{{ route('home') }}#prodi" class="font-body text-body-sm hover:underline">Program Studi</a></li>
                        <li><a href="{{ route('home') }}#fasilitas" class="font-body text-body-sm hover:underline">Fasilitas Kampus</a></li>
                        <li><a href="{{ route('agenda.index') }}" class="font-body text-body-sm hover:underline">Agenda Kajian</a></li>
                        <li><a href="{{ route('home') }}#berita" class="font-body text-body-sm hover:underline">Berita &amp; Pengumuman</a></li>
                    </ul>
                </div>

                <div class="lg:col-span-5 flex flex-col gap-3">
                    <h3 class="font-title text-title-md text-on-emerald-brand">Kontak &amp; Alamat Kampus</h3>
                    <ul class="flex flex-col gap-3 text-on-emerald-brand/85">
                        <li class="flex items-start gap-2.5">
                            <span class="material-symbols-outlined text-title-md shrink-0 mt-0.5" aria-hidden="true">location_on</span>
                            <span class="font-body text-body-sm">Jl. Soekarno-Hatta No. 530, Sekejati, Kec. Buahbatu, Kota Bandung, Jawa Barat 40286</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">mail</span>
                            <span class="font-body text-body-sm">info@uin-nusantara.ac.id</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">call</span>
                            <span class="font-body text-body-sm tabular-nums">(022) 7509-655</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-on-emerald-brand/20">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 py-5 flex flex-col sm:flex-row items-center justify-between gap-3 text-center sm:text-left">
                    <p class="font-body text-body-sm text-on-emerald-brand/80">&copy; 2026 Universitas Islam Nusantara</p>
                    <p class="font-body text-body-sm text-on-emerald-brand/80">Portal Resmi Akademik &amp; Dakwah Kampus</p>
                </div>
            </div>
        </footer>
    </div>
    @stack('scripts')
</body>
</html>
