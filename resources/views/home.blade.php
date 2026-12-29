@extends('layouts.app')

@section('title', 'Universitas Islam Nusantara — Portal Resmi Kampus')

@section('content')
    {{-- 1. Hero Section --}}
    <section id="beranda" class="relative overflow-hidden bg-emerald-brand">
        <img src="{{ asset('images/campus-asset-01.jpg') }}"
             alt="Gedung kampus dan masjid Universitas Islam Nusantara"
             class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-emerald-brand/80" aria-hidden="true"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 py-16 sm:py-24 lg:py-28">
            <div class="max-w-3xl flex flex-col gap-5 sm:gap-6">
                @if ($totalUpcoming > 0)
                    <a href="{{ route('agenda.index', ['status' => 'upcoming']) }}"
                       class="inline-flex items-center gap-2 self-start px-3.5 py-1.5 rounded-full bg-on-emerald-brand/15 border border-on-emerald-brand/25 text-on-emerald-brand font-label text-label-sm hover:bg-on-emerald-brand/25 transition-colors">
                        <span class="w-2 h-2 rounded-full bg-warm-gold shrink-0" aria-hidden="true"></span>
                        <span class="tabular-nums">{{ $totalUpcoming }} Agenda Kajian Mendatang Tersedia</span>
                    </a>
                @endif

                <h1 class="font-display text-display-lg-mobile sm:text-display-lg text-on-emerald-brand text-balance">
                    Membangun Generasi Unggul, Berakhlak, dan Berwawasan Global
                </h1>

                <p class="font-body text-body-md sm:text-body-lg text-on-emerald-brand/90 max-w-2xl text-pretty">
                    Universitas Islam Nusantara memadukan tradisi keilmuan Islam yang otentik dengan riset dan teknologi modern untuk melahirkan cendekiawan berintegritas.
                </p>

                <div class="flex flex-wrap items-center gap-3 sm:gap-4 pt-2">
                    <x-button :href="route('agenda.index')" variant="accent" class="px-6 py-3">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">event_note</span>
                        <span>Lihat Agenda Kajian</span>
                    </x-button>
                    <x-button href="#prodi" variant="outline-light" class="px-6 py-3">
                        <span>Program Studi</span>
                    </x-button>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Sambutan Rektor --}}
    <section id="sambutan" class="bg-light-surface py-14 sm:py-16 lg:py-20 border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <div class="lg:col-span-4">
                    <img src="{{ asset('images/campus-asset-02.jpg') }}"
                         alt="Foto formal Rektor Universitas Islam Nusantara, Prof. Dr. KH. Ahmad Fauzan, M.Ag."
                         class="w-full max-w-sm mx-auto aspect-[3/4] object-cover rounded-xl border border-light-outline-variant">
                </div>
                <div class="lg:col-span-8 flex flex-col gap-4 sm:gap-5">
                    <h2 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-light-on-surface text-balance">
                        Sambutan Rektor
                    </h2>
                    <p class="font-body text-body-md sm:text-body-lg text-light-on-surface-variant text-pretty">
                        Assalamu'alaikum Warahmatullahi Wabarakatuh. Selamat datang di portal resmi Universitas Islam Nusantara. Kami hadir sebagai rumah ilmu yang menyatukan kedalaman spiritualitas Islam dengan kecakapan akademik abad ke-21.
                    </p>
                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty max-w-prose">
                        Melalui kurikulum terintegrasi, riset kolaboratif, serta pembinaan karakter di lingkungan kampus yang kondusif, kami terus berikhtiar mencetak lulusan yang siap berkontribusi nyata bagi umat, bangsa, dan peradaban dunia.
                    </p>
                    <div class="pt-3 border-t border-light-outline-variant flex flex-col gap-1">
                        <span class="font-title text-title-lg text-light-on-surface">Prof. Dr. KH. Ahmad Fauzan, M.Ag.</span>
                        <span class="font-body text-body-sm text-light-primary">Rektor Universitas Islam Nusantara</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Visi, Misi & Nilai Inti Kampus --}}
    <section id="visi-misi" class="bg-light-background py-14 sm:py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col gap-8 sm:gap-10">
            <div class="max-w-2xl flex flex-col gap-2">
                <h2 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-light-on-surface">
                    Visi, Misi &amp; Nilai Inti Kampus
                </h2>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Landasan arah pengembangan tridarma perguruan tinggi menuju universitas riset Islam berdaya saing internasional.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                <article class="lg:col-span-5 bg-emerald-brand text-on-emerald-brand rounded-lg p-6 sm:p-8 flex flex-col justify-between gap-6">
                    <div class="flex flex-col gap-4">
                        <div class="w-12 h-12 rounded-md bg-on-emerald-brand/15 flex items-center justify-center">
                            <span class="material-symbols-outlined text-headline-md text-on-emerald-brand" aria-hidden="true">visibility</span>
                        </div>
                        <h3 class="font-headline text-headline-md text-on-emerald-brand">Visi Utama</h3>
                        <p class="font-body text-body-md sm:text-body-lg text-on-emerald-brand/95 text-pretty">
                            Menjadi universitas Islam terkemuka di Asia Tenggara pada tahun 2035 yang unggul dalam integrasi ilmu pengetahuan, teknologi, dan nilai-nilai keislaman rahmatan lil 'alamin.
                        </p>
                    </div>
                    <div class="pt-4 border-t border-on-emerald-brand/20">
                        <span class="font-label text-label-sm text-on-emerald-brand/80">Pilar Pengembangan 2025–2035</span>
                    </div>
                </article>

                <article class="lg:col-span-7 bg-light-surface border border-light-outline-variant rounded-lg p-6 sm:p-8 flex flex-col gap-5">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">flag</span>
                        </div>
                        <h3 class="font-headline text-headline-md text-light-on-surface">Misi Universitas</h3>
                    </div>
                    <ul class="flex flex-col gap-4">
                        @foreach ([
                            'Menyelenggarakan pendidikan tinggi berkualitas yang mengintegrasikan sains modern dan khazanah keislaman.',
                            'Mengembangkan riset inovatif dan publikasi ilmiah bereputasi yang berdampak bagi kesejahteraan masyarakat.',
                            'Melaksanakan pengabdian masyarakat berbasis dakwah bil-hal dan pemberdayaan ekonomi umat.',
                            'Membangun jejaring kemitraan akademik nasional dan internasional yang berkelanjutan.',
                        ] as $misi)
                            <li class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-light-primary text-title-lg shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                                <span class="font-body text-body-md text-light-on-surface-variant">{{ $misi }}</span>
                            </li>
                        @endforeach
                    </ul>
                </article>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
                <article class="bg-light-surface border border-light-outline-variant rounded-lg p-6 flex items-start gap-4 h-full">
                    <div class="w-11 h-11 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu_book</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <h3 class="font-title text-title-lg text-light-on-surface">Ilmu</h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant">Penalaran kritis, literasi riset, dan penguasaan keilmuan lintas disiplin.</p>
                    </div>
                </article>

                <article class="bg-light-surface border border-light-outline-variant rounded-lg p-6 flex items-start gap-4 h-full">
                    <div class="w-11 h-11 rounded-md bg-warm-gold-soft text-on-warm-gold-soft flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">auto_awesome</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <h3 class="font-title text-title-lg text-light-on-surface">Iman</h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant">Keteguhan akidah, akhlakul karimah, dan integritas moral dalam setiap langkah.</p>
                    </div>
                </article>

                <article class="bg-light-surface border border-light-outline-variant rounded-lg p-6 flex items-start gap-4 h-full">
                    <div class="w-11 h-11 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">volunteer_activism</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <h3 class="font-title text-title-lg text-light-on-surface">Amal</h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant">Pengabdian nyata, kepedulian sosial, dan kemanfaatan bagi sesama.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    {{-- 4. Highlight Modul Khusus: Agenda Kajian & Jadwal Kegiatan (Dinamis dari MySQL) --}}
    <section id="agenda" class="bg-light-surface py-14 sm:py-16 lg:py-20 border-y border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col gap-8 sm:gap-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div class="max-w-2xl flex flex-col gap-2">
                    <h2 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-light-on-surface">
                        Agenda Kajian &amp; Jadwal Kegiatan
                    </h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Ikuti kajian keislaman rutin, seminar akademik, dan peringatan hari besar Islam di lingkungan kampus.
                    </p>
                </div>
                <x-button :href="route('agenda.index')" variant="outline" class="shrink-0 self-start md:self-auto">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">calendar_month</span>
                    <span>Lihat Semua Agenda</span>
                </x-button>
            </div>

            @if ($highlightEvents->isEmpty())
                <div class="bg-light-background border border-light-outline-variant rounded-lg p-10 text-center flex flex-col items-center gap-2">
                    <span class="material-symbols-outlined text-headline-lg text-light-outline" aria-hidden="true">event_busy</span>
                    <p class="font-title text-title-md text-light-on-surface">Belum ada agenda kajian yang dijadwalkan.</p>
                    <p class="font-body text-body-sm text-light-on-surface-variant">Silakan periksa kembali secara berkala untuk jadwal terbaru.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 items-stretch">
                    @foreach ($highlightEvents as $event)
                        <x-agenda-card :event="$event" :compact="true" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- 5. Program Studi Unggulan --}}
    <section id="prodi" class="bg-light-background py-14 sm:py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col gap-8 sm:gap-10">
            <div class="max-w-2xl flex flex-col gap-2">
                <h2 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-light-on-surface">Program Studi Unggulan</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Pilihan program sarjana terakreditasi yang memadukan kompetensi profesional dan nilai keislaman.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 items-stretch">
                @foreach ([
                    [
                        'icon' => 'cast_for_education',
                        'name' => 'Pendidikan Agama Islam',
                        'faculty' => 'Fakultas Tarbiyah & Keguruan',
                        'desc' => 'Menyiapkan pendidik dan pengembang kurikulum pendidikan Islam yang adaptif terhadap teknologi pembelajaran.',
                    ],
                    [
                        'icon' => 'account_balance',
                        'name' => 'Ekonomi Syariah',
                        'faculty' => 'Fakultas Ekonomi & Bisnis Islam',
                        'desc' => 'Mempelajari keuangan syariah, perbankan Islam, dan kewirausahaan beretika untuk industri global.',
                    ],
                    [
                        'icon' => 'balance',
                        'name' => 'Hukum Keluarga Islam',
                        'faculty' => 'Fakultas Syariah & Hukum',
                        'desc' => 'Mengkaji fiqih munakahat, peradilan agama, dan hukum perdata Islam secara komprehensif.',
                    ],
                    [
                        'icon' => 'terminal',
                        'name' => 'Teknik Informatika',
                        'faculty' => 'Fakultas Sains & Teknologi',
                        'desc' => 'Mengembangkan rekayasa perangkat lunak, kecerdasan buatan, dan sistem informasi berbasis etika digital.',
                    ],
                ] as $prodi)
                    <article class="bg-light-surface border border-light-outline-variant rounded-lg p-6 flex flex-col justify-between gap-5 h-full">
                        <div class="flex flex-col gap-4">
                            <div class="w-12 h-12 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center">
                                <span class="material-symbols-outlined text-headline-md" aria-hidden="true">{{ $prodi['icon'] }}</span>
                            </div>
                            <header class="flex flex-col gap-1">
                                <h3 class="font-title text-title-lg text-light-on-surface">{{ $prodi['name'] }}</h3>
                                <p class="font-body text-body-sm text-light-primary">{{ $prodi['faculty'] }}</p>
                            </header>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $prodi['desc'] }}</p>
                        </div>
                        <footer class="pt-4 border-t border-light-outline-variant">
                            <a href="{{ route('agenda.index', ['category' => 'Seminar']) }}"
                               class="inline-flex items-center gap-1 font-label text-label-lg text-light-primary hover:underline">
                                <span>Agenda Fakultas</span>
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                            </a>
                        </footer>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. Fasilitas Kampus --}}
    <section id="fasilitas" class="bg-light-surface py-14 sm:py-16 lg:py-20 border-y border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col gap-8 sm:gap-10">
            <div class="max-w-2xl flex flex-col gap-2">
                <h2 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-light-on-surface">Fasilitas Kampus</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Sarana penunjang akademik, ibadah, dan kehidupan mahasiswa yang nyaman dan modern.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 items-stretch">
                @foreach ([
                    [
                        'img' => 'images/campus-asset-03.jpg',
                        'alt' => 'Masjid Kampus Al-Hikmah',
                        'title' => 'Masjid Kampus',
                        'desc' => 'Pusat ibadah, kajian keislaman, dan pembinaan rohani sivitas akademika.',
                    ],
                    [
                        'img' => 'images/campus-asset-04.jpg',
                        'alt' => 'Perpustakaan Digital Universitas Islam Nusantara',
                        'title' => 'Perpustakaan Digital',
                        'desc' => 'Koleksi puluhan ribu kitab klasik, jurnal internasional, dan ruang baca tenang.',
                    ],
                    [
                        'img' => 'images/campus-asset-05.jpg',
                        'alt' => 'Laboratorium Terpadu Sains dan Informatika',
                        'title' => 'Laboratorium Terpadu',
                        'desc' => 'Fasilitas riset komputasi, bahasa, dan perbankan syariah berstandar industri.',
                    ],
                    [
                        'img' => 'images/campus-asset-06.jpg',
                        'alt' => "Asrama Mahasiswa Ma'had Al-Jami'ah",
                        'title' => 'Asrama Mahasiswa',
                        'desc' => "Hunian Ma'had Al-Jami'ah yang aman dengan program pembinaan bahasa dan tahfidz.",
                    ],
                ] as $facility)
                    <article class="bg-light-background border border-light-outline-variant rounded-lg overflow-hidden flex flex-col h-full">
                        <img src="{{ asset($facility['img']) }}" alt="{{ $facility['alt'] }}" class="w-full aspect-[4/3] object-cover">
                        <div class="p-5 flex flex-col gap-1.5">
                            <h3 class="font-title text-title-lg text-light-on-surface">{{ $facility['title'] }}</h3>
                            <p class="font-body text-body-sm text-light-on-surface-variant">{{ $facility['desc'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. Berita & Pengumuman --}}
    <section id="berita" class="bg-light-background py-14 sm:py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col gap-8 sm:gap-10">
            <div class="max-w-2xl flex flex-col gap-2">
                <h2 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-light-on-surface">Berita &amp; Pengumuman</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Kabar kegiatan sivitas akademika dan informasi resmi biro akademik universitas.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-8 grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
                    @foreach ([
                        [
                            'img' => 'images/campus-asset-07.jpg',
                            'alt' => 'Wisuda Sarjana ke-24 Universitas Islam Nusantara',
                            'date' => '24 Desember 2026',
                            'title' => 'Wisuda ke-24 Kukuhkan 640 Lulusan Berpredikat Cumlaude',
                            'desc' => 'Prosesi wisuda berlangsung khidmat di Auditorium Utama dengan pesan pengabdian masyarakat.',
                        ],
                        [
                            'img' => 'images/campus-asset-08.jpg',
                            'alt' => 'Tim Riset Mahasiswa Raih Hibah Nasional',
                            'date' => '19 Desember 2026',
                            'title' => 'Tim Riset Teknik Informatika Raih Hibah Inovasi Digital',
                            'desc' => 'Aplikasi pembelajaran bahasa Arab berbasis AI karya mahasiswa lolos pendanaan nasional.',
                        ],
                        [
                            'img' => 'images/campus-asset-09.jpg',
                            'alt' => 'Simposium Internasional Pendidikan Islam',
                            'date' => '12 Desember 2026',
                            'title' => 'Kerja Sama Pertukaran Mahasiswa dengan 4 Universitas ASEAN',
                            'desc' => 'Penandatanganan nota kesepahaman membuka peluang riset dan kuliah lintas negara.',
                        ],
                    ] as $news)
                        <article class="group bg-light-surface border border-light-outline-variant rounded-lg overflow-hidden flex flex-col hover:border-light-primary transition-colors duration-state-change h-full">
                            <img src="{{ asset($news['img']) }}" alt="{{ $news['alt'] }}" class="w-full aspect-[16/9] object-cover">
                            <div class="p-5 flex flex-col gap-2 flex-1">
                                <span class="font-label text-label-sm text-light-primary tabular-nums">{{ $news['date'] }}</span>
                                <h3 class="font-title text-title-md text-light-on-surface group-hover:text-light-primary transition-colors">{{ $news['title'] }}</h3>
                                <p class="font-body text-body-sm text-light-on-surface-variant">{{ $news['desc'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>

                <aside class="lg:col-span-4 bg-light-surface border border-light-outline-variant rounded-lg p-6 flex flex-col gap-5">
                    <div class="flex items-center justify-between gap-2 pb-3 border-b border-light-outline-variant">
                        <h3 class="font-title text-title-lg text-light-on-surface">Pengumuman Akademik</h3>
                        <span class="material-symbols-outlined text-title-lg text-light-primary" aria-hidden="true">campaign</span>
                    </div>
                    <ul class="flex flex-col divide-y divide-light-outline-variant">
                        @foreach ([
                            ['meta' => '27 Des 2026 • BAAK', 'title' => 'Jadwal Pengisian KRS Semester Genap 2026/2027'],
                            ['meta' => '22 Des 2026 • Kemahasiswaan', 'title' => 'Pembukaan Pendaftaran Beasiswa Tahfidz & Prestasi'],
                            ['meta' => '15 Des 2026 • LPPM', 'title' => 'Pengumpulan Laporan Akhir KKN Tematik Gelombang II'],
                            ['meta' => '10 Des 2026 • Pascasarjana', 'title' => 'Penerimaan Mahasiswa Baru Magister Studi Islam'],
                        ] as $item)
                            <li class="py-3.5 first:pt-0 last:pb-0 flex flex-col gap-1">
                                <span class="font-label text-label-sm text-light-secondary tabular-nums">{{ $item['meta'] }}</span>
                                <p class="font-title text-title-md text-light-on-surface">{{ $item['title'] }}</p>
                            </li>
                        @endforeach
                    </ul>
                </aside>
            </div>
        </div>
    </section>
@endsection
