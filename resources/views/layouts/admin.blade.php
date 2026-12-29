<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Admin — UIN Nusantara')</title>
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
</head>
<body class="bg-light-background text-light-on-background font-body antialiased overflow-x-hidden">
    <div x-data="{ sidebarOpen: false }" class="min-h-screen flex flex-col lg:flex-row">
        {{-- Sidebar Kiri Hijau Zamrud Tua --}}
        <aside class="lg:w-64 bg-emerald-brand text-on-emerald-brand flex flex-col justify-between shrink-0">
            <div class="flex flex-col">
                <div class="px-5 py-5 border-b border-on-emerald-brand/15 flex items-center justify-between gap-3">
                    <a href="{{ route('admin.events.index') }}" class="flex items-center gap-3 min-w-0">
                        <div class="w-9 h-9 rounded-md bg-on-emerald-brand/15 flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-title-lg text-on-emerald-brand" aria-hidden="true">school</span>
                        </div>
                        <div class="flex flex-col min-w-0">
                            <span class="font-title text-title-md text-on-emerald-brand leading-tight">Panel Admin</span>
                            <span class="font-label text-label-sm text-on-emerald-brand/75">UIN Nusantara</span>
                        </div>
                    </a>

                    <button type="button"
                            @click="sidebarOpen = !sidebarOpen"
                            :aria-expanded="sidebarOpen.toString()"
                            aria-label="Buka menu admin"
                            class="lg:hidden w-9 h-9 rounded bg-on-emerald-brand/15 flex items-center justify-center hover:bg-on-emerald-brand/25 transition-colors">
                        <span class="material-symbols-outlined text-title-lg" x-text="sidebarOpen ? 'close' : 'menu'" aria-hidden="true">menu</span>
                    </button>
                </div>

                {{-- Menu Navigasi Sidebar --}}
                <nav aria-label="Navigasi Admin"
                     :class="sidebarOpen ? 'flex' : 'hidden lg:flex'"
                     class="flex-col gap-1 p-3">
                    <a href="{{ route('admin.events.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded font-label text-label-lg transition-colors {{ request()->routeIs('admin.events.*') ? 'bg-light-surface text-light-primary' : 'text-on-emerald-brand/85 hover:bg-on-emerald-brand/10' }}">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">event_note</span>
                        <span>Agenda Kajian</span>
                    </a>
                    <a href="{{ route('agenda.index') }}" target="_blank" rel="noopener"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded font-label text-label-lg text-on-emerald-brand/85 hover:bg-on-emerald-brand/10 transition-colors">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">open_in_new</span>
                        <span>Lihat Portal Publik</span>
                    </a>

                    <div class="lg:hidden pt-3 mt-2 border-t border-on-emerald-brand/15">
                        <p class="px-3.5 pb-2 font-body text-body-sm text-on-emerald-brand/75 truncate">
                            {{ auth()->user()->name }}
                        </p>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded font-label text-label-lg text-on-emerald-brand/90 hover:bg-on-emerald-brand/10 transition-colors">
                                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">logout</span>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </nav>
            </div>

            {{-- Info Pengguna & Logout Desktop --}}
            <div class="hidden lg:flex flex-col gap-2 p-3 border-t border-on-emerald-brand/15">
                <div class="px-3.5 py-2 flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-full bg-on-emerald-brand/15 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">admin_panel_settings</span>
                    </div>
                    <div class="min-w-0">
                        <p class="font-label text-label-sm text-on-emerald-brand truncate">{{ auth()->user()->name }}</p>
                        <p class="font-body text-[11px] text-on-emerald-brand/75 truncate">{{ auth()->user()->email }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded font-label text-label-lg text-on-emerald-brand/90 hover:bg-on-emerald-brand/10 transition-colors cursor-pointer">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">logout</span>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Area Konten Kanan --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-light-surface border-b border-light-outline-variant px-4 sm:px-6 py-4 flex flex-wrap items-center justify-between gap-4">
                <div class="flex flex-col gap-0.5 min-w-0">
                    <h1 class="font-headline text-headline-md text-light-on-surface">@yield('page-title', 'Panel Admin')</h1>
                    @hasSection('page-subtitle')
                        <p class="font-body text-body-sm text-light-on-surface-variant">@yield('page-subtitle')</p>
                    @endif
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    @yield('header-actions')
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 flex flex-col gap-6 min-w-0">
                <x-flash-message />
                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
