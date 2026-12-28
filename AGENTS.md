# AGENTS.md - Panduan Agen AI
## Portal Universitas Berbasis Keagamaan (Universitas Islam Nusantara)

Dokumen ini menjadi aturan kerja utama bagi agen AI (Antigravity IDE / OpenCode) saat membantu merancang dan membangun proyek UAS Praktik IMK / Web ini.

## 1. Identitas Proyek
- **Mahasiswa:** Muhammad Fauzi
- **NIM:** C030325023
- **Nomor Project:** 6
- **Jenis Institusi:** Universitas Berbasis Keagamaan (nama fiktif: Universitas Islam Nusantara)
- **Modul Khusus:** Agenda Kajian dan Jadwal Kegiatan (`religious_events`)
- **Dokumen Acuan:** `docs/PRD.md` dan `docs/prompt-desain.md`

## 2. Tech Stack Wajib
- **Backend Framework:** Laravel 13
- **Templating:** Blade
- **Styling:** Tailwind CSS
- **Interaktivitas Ringan:** Alpine.js
- **Database Lokal:** MySQL
- **Database Online:** PostgreSQL (Supabase)
- **Deployment:** Vercel
- **Alat Bantu Wajib:** Google Stitch (desain & MCP), Antigravity IDE, OpenCode

## 3. Cakupan Fitur Wajib
### Fitur Publik (tanpa login)
1. Hero section dengan banner, tagline, dan tombol ajakan (CTA).
2. Sambutan Rektor.
3. Visi, Misi, dan nilai keagamaan kampus.
4. Daftar Fakultas & Program Studi.
5. Fasilitas Kampus.
6. Berita dan Pengumuman.
7. **Modul Khusus:** Agenda Kajian & Jadwal Kegiatan (tampil jadwal, filter kategori/tanggal, pencarian, dan detail kegiatan).
8. Footer (alamat, kontak, tautan cepat, media sosial, hak cipta).

### Fitur Admin (wajib login)
1. Autentikasi (Login & Logout).
2. Kelola konten dasar (Berita, Pengumuman, Program Studi, Fasilitas).
3. **CRUD penuh tabel `religious_events`** (Tambah, Lihat, Edit, Hapus agenda kajian dan kegiatan).

## 4. Struktur Tabel Utama (`religious_events`)
- `id` (BigInteger, Primary Key, Auto Increment)
- `title` (String - judul kajian/kegiatan)
- `speaker` (String - nama pemateri/ustadz/narasumber)
- `category` (String - Kajian Rutin, Seminar, Peringatan Hari Besar, dll.)
- `event_date` (Date - tanggal pelaksanaan)
- `start_time` (Time - jam mulai)
- `location` (String - Masjid Kampus, Auditorium, atau Online)
- `description` (Text - deskripsi kegiatan)
- `status` (Enum: `upcoming`, `ongoing`, `completed`)
- `created_at` & `updated_at` (Timestamp)

## 5. Aturan UI/UX & Responsivitas
- Wajib rapi, tidak terpotong, dan tidak memunculkan horizontal scroll pada lebar layar **360 px (Mobile)** dan **1366 px (Desktop)**.
- Gunakan nuansa visual universitas keagamaan yang bersih, tenang, dan profesional: hijau zamrud (emerald), aksen emas lembut (gold/amber), latar putih hangat/krem terang, dan teks gelap berkontras tinggi.
- Gunakan Bahasa Indonesia yang formal dan konsisten di seluruh antarmuka.
- Setiap halaman admin harus konsisten dengan gaya visual halaman publik (sidebar atau topbar sederhana, tabel rapi, badge status jelas).

## 6. Aturan Keamanan & Repositori
- **DILARANG** mengunggah file `.env`, API key (termasuk Google Stitch API key), password, atau kredensial database ke GitHub maupun ke dalam kode sumber.
- Gunakan `.env.example` tanpa nilai rahasia sebagai contoh konfigurasi.
- Pastikan seluruh route admin dilindungi middleware autentikasi.
- Gunakan validasi input Laravel, CSRF protection (`@csrf`), dan output escaping Blade (`{{ }}`) untuk mencegah celah keamanan dasar.

## 7. Gaya Kerja Agen
- Selalu baca `docs/PRD.md` sebelum membuat fitur atau halaman baru.
- Kerjakan perubahan secara bertahap per fitur/halaman agar mudah diuji dan dipahami mahasiswa.
- Hindari membuat kode yang terlalu rumit; gunakan pola standar Laravel, Blade component, dan utility class Tailwind CSS yang rapi.
- Setelah selesai membuat atau mengubah file, jelaskan secara singkat fungsi file dan bagian kode utamanya agar mahasiswa mampu menjelaskannya saat demo.
- Jangan menghapus atau menimpa kode/dokumen yang sudah berfungsi tanpa diminta.