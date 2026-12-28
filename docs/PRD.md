# Product Requirements Document (PRD)
## Portal Resmi Universitas Berbasis Keagamaan (Universitas Islam Nusantara)

**Nama Mahasiswa:** Muhammad Fauzi  
**Nim:** C030325023
**Nomor Project:** 6  
**Mata Kuliah:** Praktik IMK / Web (Semester III)  

---

## 1. Tujuan Proyek
Membangun portal web resmi untuk Universitas Berbasis Keagamaan yang informatif, responsif (mendukung layar 360px mobile dan 1366px desktop), serta dilengkapi modul khusus **Agenda Kajian dan Jadwal Kegiatan** keagamaan kampus.

## 2. Fitur Publik (Pengunjung Umum)
Pengunjung dapat mengakses seluruh informasi tanpa perlu login:
1. **Hero Section:** Banner utama universitas, tagline, dan tombol navigasi cepat (CTA).
2. **Sambutan Rektor:** Foto, nama, dan pesan sambutan pimpinan universitas.
3. **Visi & Misi:** Informasi visi, misi, dan nilai-nilai keagamaan universitas.
4. **Program Studi:** Daftar fakultas dan program studi yang tersedia.
5. **Fasilitas Kampus:** Informasi fasilitas (masjid kampus, perpustakaan, laboratorium, asrama, dll.).
6. **Berita & Pengumuman:** Daftar berita terbaru dan pengumuman resmi akademik/kampus.
7. **Modul Khusus — Agenda Kajian & Jadwal Kegiatan:**
   - Menampilkan daftar kajian rutin, tablig akbar, seminar keagamaan, dan jadwal kegiatan kampus.
   - Dilengkapi informasi: judul kajian, pemateri/ustadz, tanggal & waktu, lokasi/link, kategori, dan status kegiatan.
   - Fitur filter/pencarian sederhana berdasarkan kategori atau tanggal.
8. **Footer:** Alamat kampus, kontak, tautan cepat, media sosial, dan hak cipta.

## 3. Fitur Admin (Panel Manajemen)
Admin dapat mengelola konten melalui dashboard setelah login:
1. **Autentikasi:** Login dan Logout admin.
2. **Manajemen Konten Dasar:** Kelola Berita, Pengumuman, Program Studi, dan Fasilitas.
3. **CRUD Modul Khusus (`religious_events`):**
   - **Create:** Menambah agenda kajian/kegiatan baru.
   - **Read:** Melihat daftar seluruh agenda kajian.
   - **Update:** Mengedit informasi jadwal, pemateri, lokasi, atau status kegiatan.
   - **Delete:** Menghapus agenda kajian yang sudah tidak relevan.

## 4. Hak Akses (Role & Permissions)
| Role | Akses Halaman Publik | Akses Dashboard Admin | CRUD `religious_events` |
| :--- | :---: | :---: | :---: |
| **Pengunjung (Guest)** | Ya (Baca saja) | Tidak | Tidak |
| **Admin** | Ya | Ya (Wajib Login) | Ya (Penuh) |

## 5. Struktur Data Utama (`religious_events`)
Tabel utama untuk modul khusus Agenda Kajian dan Jadwal Kegiatan:
- `id`: BigInteger (Primary Key, Auto Increment)
- `title`: String (Judul kajian / kegiatan)
- `speaker`: String (Nama pemateri / narasumber)
- `category`: String (Kategori: Kajian Rutin, Seminar, Peringatan Hari Besar, dll.)
- `event_date`: Date (Tanggal pelaksanaan)
- `start_time`: Time (Jam mulai)
- `location`: String (Lokasi: Masjid Kampus, Auditorium, atau Online)
- `description`: Text (Deskripsi lengkap kegiatan)
- `status`: Enum (`upcoming`, `ongoing`, `completed`)
- `created_at` & `updated_at`: Timestamp

## 6. Kriteria Selesai (Definition of Done)
- Seluruh fitur dasar portal dan modul khusus `religious_events` tampil sesuai desain.
- Tampilan responsif dan rapi pada ukuran layar **360 px (Mobile)** dan **1366 px (Desktop)**.
- Menggunakan stack: Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal), serta PostgreSQL (Supabase) & Vercel untuk versi online.
- Seluruh dokumen (`PRD.md`, `AGENTS.md`, prompt, dan folder `design/`) tersimpan rapi di repositori GitHub tanpa menyertakan file `.env` atau API key.