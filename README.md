# Portal Universitas Islam Nusantara (Project 6)

Aplikasi portal web resmi universitas berbasis keagamaan (**Universitas Islam Nusantara**) yang dilengkapi modul khusus **Agenda Kajian dan Jadwal Kegiatan** (`religious_events`) serta Panel Admin untuk pengelolaan jadwal kajian secara penuh (CRUD).

Proyek ini dibangun untuk memenuhi Tugas / UAS Praktik IMK & Pemrograman Web Semester III.

- **Mahasiswa:** Muhammad Fauzi
- **NIM:** C030325023
- **Nomor Project:** 6
- **Mata Kuliah:** Praktik IMK / Web (Semester III)

---

## Fitur Utama

### Halaman Publik (Tanpa Login)
1. **Beranda Publik (`/`)**
   - Hero section dengan banner kampus, tagline, indikator jumlah agenda mendatang, dan tombol ajakan (CTA).
   - Sambutan Rektor, Visi & Misi, serta 3 nilai inti kampus (**Ilmu, Iman, Amal**).
   - Highlight **Agenda Kajian & Jadwal Kegiatan** dinamis langsung dari database MySQL.
   - Daftar Program Studi unggulan, Fasilitas Kampus, Berita & Pengumuman Akademik, serta Footer lengkap.
2. **Daftar Agenda Kajian (`/agenda`)**
   - Pencarian berdasarkan judul kajian, nama pemateri/ustadz, atau lokasi.
   - Filter berdasarkan **kategori**, **status** (`upcoming`, `ongoing`, `completed`), dan **tanggal pelaksanaan**.
   - Pagination rapi dengan `withQueryString()` agar filter tetap aktif saat berpindah halaman, serta tampilan *empty state* saat tidak ada hasil yang cocok.
3. **Detail Agenda Kajian (`/agenda/{id}`)**
   - Banner header kegiatan, kategori, badge status, deskripsi lengkap, informasi peserta, serta sidebar jadwal sticky (pemateri, tanggal Bahasa Indonesia lengkap, jam mulai, lokasi/daring).
   - Daftar **Agenda Kajian Terkait** dan tombol kembali ke daftar agenda.

### Panel Admin (Wajib Login)
1. **Autentikasi Aman (`/login` & `/logout`)**
   - Halaman login dengan fitur tampil/sembunyi kata sandi (Alpine.js), opsi *Ingat Saya*, regenerasi sesi saat login, serta logout aman (`POST` + `@csrf`).
   - Seluruh route `/admin/*` dilindungi middleware `auth` sehingga pengunjung belum login otomatis diarahkan ke halaman login.
2. **Dashboard Statistik & Daftar Agenda (`/admin/events`)**
   - 4 kartu ringkasan jumlah agenda: **Total**, **Mendatang**, **Berlangsung**, dan **Selesai**.
   - Bar pencarian serta filter kategori dan status.
   - Tampilan **tabel responsif** di desktop dan **kartu responsif** di mobile (mendukung lebar layar **360 px** dan **1366 px** tanpa horizontal scroll).
3. **CRUD Lengkap `religious_events`**
   - **Tambah & Edit** melalui **Modal Alpine.js** langsung di dashboard maupun melalui halaman form mandiri (`/admin/events/create` dan `/admin/events/{id}/edit`).
   - **Validasi server-side** menggunakan `ReligiousEventRequest` dengan pesan error Bahasa Indonesia, mempertahankan nilai input lama (`old()`), serta membuka kembali modal secara otomatis bila terjadi kesalahan validasi.
   - **Hapus** menggunakan modal konfirmasi hapus sebelum mengirim request `DELETE` dengan CSRF protection.
   - Flash message notifikasi sukses/error pada setiap aksi.

---

## Teknologi yang Digunakan

| Komponen | Teknologi |
| :--- | :--- |
| **Backend Framework** | Laravel 13 (`v13.49.0`) |
| **Bahasa & Runtime** | PHP `8.3` |
| **Templating** | Blade (Layout & Komponen reusable) |
| **Styling** | Tailwind CSS `v4` (`@tailwindcss/vite`) |
| **Interaktivitas Ringan** | Alpine.js |
| **Asset Bundler** | Vite `v8` + `laravel-vite-plugin` `v3` |
| **Tipografi** | Plus Jakarta Sans & Fragment Mono |
| **Database Lokal** | MySQL `8.4` (Laragon) |
| **Pengujian** | PHPUnit `12` (SQLite `:memory:`) |
| **Desain UI/UX** | Google Stitch (Hijau Zamrud `#065F46`, Emas Hangat `#D97706`) |

---

## Struktur Tabel `religious_events`

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `BIGINT` (PK, AI) | Identifier unik agenda kajian |
| `title` | `VARCHAR(255)` | Judul kajian atau kegiatan |
| `speaker` | `VARCHAR(255)` | Nama pemateri / ustadz / narasumber |
| `category` | `VARCHAR(255)` (Indexed) | Kategori (`Kajian Rutin`, `Seminar`, `Peringatan Hari Besar`, `Tabligh Akbar`, `Kuliah Umum`) |
| `event_date` | `DATE` (Indexed) | Tanggal pelaksanaan |
| `start_time` | `TIME` | Jam mulai kegiatan |
| `location` | `VARCHAR(255)` | Lokasi kampus atau tautan daring (Online/Zoom/YouTube) |
| `description` | `TEXT` | Deskripsi lengkap materi & informasi kegiatan |
| `status` | `ENUM` (Indexed) | `upcoming`, `ongoing`, atau `completed` (default: `upcoming`) |
| `created_at`, `updated_at` | `TIMESTAMP` | Waktu pembuatan & pembaruan data |

---

## Arsitektur Singkat Aplikasi

```text
portal_univ_keagamaan/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── HomeController.php             # Beranda Publik
│   │   │   ├── AgendaController.php           # Daftar & Detail Agenda Publik
│   │   │   ├── AuthController.php             # Login & Logout Admin
│   │   │   └── Admin/
│   │   │       └── ReligiousEventController.php # Dashboard & CRUD religious_events
│   │   └── Requests/
│   │       └── ReligiousEventRequest.php      # Validasi Form Bahasa Indonesia
│   └── Models/
│       ├── ReligiousEvent.php                 # Model, helper format tanggal/jam, scopeFilter
│       └── User.php                           # Model autentikasi admin
├── database/
│   ├── factories/ReligiousEventFactory.php
│   ├── migrations/2026_12_28_000001_create_religious_events_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php                 # Akun admin demo + pemanggilan seeder agenda
│       └── ReligiousEventSeeder.php           # 10 data agenda kajian idempoten
├── public/images/                             # Aset gambar campus-asset-01.jpg s.d. 09.jpg
├── resources/
│   ├── css/app.css                            # Konfigurasi token Tailwind CSS v4 (Stitch)
│   ├── js/app.js                              # Inisialisasi Alpine.js
│   └── views/
│       ├── layouts/                           # app, admin, guest
│       ├── components/                        # button, status-badge, category-badge, agenda-card, dll.
│       ├── home.blade.php                     # Beranda Publik
│       ├── agenda/                            # index & show
│       ├── auth/login.blade.php               # Login Panel Admin
│       └── admin/events/                      # index (modal CRUD), create, edit
├── routes/web.php                             # Route publik, auth, & admin
├── tests/Feature/PortalAndAgendaTest.php      # Feature Test publik, auth, CRUD & validasi
├── design/                                    # Ekspor Design System & 9 layar Google Stitch
├── docs/                                      # PRD & prompt desain
└── AGENTS.md                                  # Panduan pengembangan proyek
```

---

## Panduan Instalasi & Menjalankan di Lokal (Laragon)

### Prasyarat
- **PHP >= 8.3** (dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `intl`, `fileinfo`, `xml`, `curl`, `gd`, dan `zip` untuk Composer)
- **Composer 2**
- **Node.js & npm**
- **MySQL 8.x** (Laragon berjalan di port `3306`)

### Langkah Instalasi

1. **Clone repositori**
   ```powershell
   git clone https://github.com/PauPau5050/portal_univ_keagamaan.git
   cd portal_univ_keagamaan
   ```

2. **Instal dependensi PHP (Composer)**
   ```powershell
   composer install
   ```
   > *Catatan Laragon:* Jika ekstensi `zip` belum aktif di `php.ini` Laragon, jalankan sementara dengan:
   > `C:\laragon\bin\php\php-8.3.37-Win32-vs16-x64\php.exe -d extension=zip C:\laragon\bin\composer\composer.phar install`

3. **Salin konfigurasi environment & buat Application Key**
   ```powershell
   copy .env.example .env
   php artisan key:generate
   ```

4. **Buat database MySQL & sesuaikan `.env`**
   Buat database bernama `portal_univ_keagamaan` (`utf8mb4_unicode_ci`), lalu pastikan bagian database pada `.env` sesuai:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=portal_univ_keagamaan
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Jalankan migrasi & seeder**
   ```powershell
   php artisan migrate --seed
   ```
   Perintah ini membuat seluruh tabel yang dibutuhkan (termasuk `religious_events`), **1 akun admin demo**, dan **10 agenda kajian contoh**.

6. **Instal dependensi frontend & build aset Vite**
   ```powershell
   npm install
   npm run build
   ```
   > **Penting:** Folder `public/build/` diabaikan oleh Git (`.gitignore`), sehingga `npm install && npm run build` **wajib dijalankan** agar styling Tailwind CSS v4, Alpine.js, dan font (`Plus Jakarta Sans` & `Fragment Mono`) tampil dengan benar.

7. **Jalankan server pengembangan lokal**
   ```powershell
   php artisan serve
   ```
   Atau dengan path PHP Laragon secara eksplisit:
   ```powershell
   C:\laragon\bin\php\php-8.3.37-Win32-vs16-x64\php.exe artisan serve
   ```

### Daftar URL Lokal
| Halaman | URL |
| :--- | :--- |
| Beranda Publik | `http://127.0.0.1:8000` |
| Daftar Agenda Kajian | `http://127.0.0.1:8000/agenda` |
| Detail Agenda | `http://127.0.0.1:8000/agenda/1` |
| Login Panel Admin | `http://127.0.0.1:8000/login` |
| Dashboard CRUD Admin | `http://127.0.0.1:8000/admin/events` |

---

## Akun Admin Demo Lokal

Akun ini dibuat otomatis oleh `DatabaseSeeder` khusus untuk pengujian lokal:

- **Email:** `admin@uin-nusantara.ac.id`
- **Password default lokal:** `password` *(dapat diubah melalui variabel `ADMIN_DEMO_EMAIL` dan `ADMIN_DEMO_PASSWORD` di file `.env` lokal sebelum menjalankan seeder)*

> **Keamanan:** Jangan gunakan kredensial demo pada lingkungan produksi dan jangan pernah meng-commit file `.env` ke repositori.

---

## Menjalankan Pengujian Otomatis

Pengujian menggunakan database SQLite in-memory (`phpunit.xml`) sehingga tidak memengaruhi data MySQL lokal:

```powershell
php artisan test
```

Jika `php` belum ditambahkan ke PATH global Windows:

```powershell
C:\laragon\bin\php\php-8.3.37-Win32-vs16-x64\php.exe vendor\phpunit\phpunit\phpunit --testdox
```

Cakupan `tests/Feature/PortalAndAgendaTest.php` meliputi:
- Beranda publik tampil normal (`200`) dengan agenda dinamis & aset gambar.
- Daftar agenda mendukung pencarian (`q`), filter kategori, dan filter status.
- Halaman detail agenda menampilkan detail kegiatan & agenda terkait.
- Proteksi middleware `auth` mengarahkan tamu (`guest`) ke `/login`.
- Login dengan kredensial valid/salah serta proses logout aman.
- Siklus penuh CRUD (`Create`, `Read`, `Update`, `Delete`) tabel `religious_events`.
- Penolakan validasi saat input wajib kosong atau status tidak valid.

---

## Keamanan Repositori

File dan folder sensitif/hasil build berikut sudah dikecualikan di `.gitignore` dan tidak boleh di-commit:
- `.env` (berisi `APP_KEY` dan kredensial lokal)
- `/vendor`
- `/node_modules`
- `/public/build`
- `database/*.sqlite*`
- Konfigurasi IDE/MCP lokal dan API key eksternal

---

## Lisensi & Atribusi

Dibuat untuk keperluan akademik Praktik IMK / Web — Universitas Islam Nusantara (fiktif, Project 6).
