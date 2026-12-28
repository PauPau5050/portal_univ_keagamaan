# Dokumentasi Ekspor Desain Google Stitch
## Portal Universitas Islam Nusantara — Project 6

Folder ini menyimpan seluruh hasil ekspor versi akhir dari proyek Google Stitch **"Portal Universitas Islam Nusantara - Project 6"** (`projects/12452270525448962974`).

> **Status Ekspor: Selesai 100% (Langsung dari MCP Google Stitch)**  
> Seluruh komponen berikut berhasil diunduh langsung dari server MCP Google Stitch menggunakan strategi pengunduhan berurutan (satu panggilan per giliran), tanpa rekonstruksi manual/fallback:
> - **1 Design System** (`DESIGN.md`, `design-tokens.json`, `design-system.raw.json`, `tailwind.config.js`, `tokens.css`) + **4 komponen HTML kanonik** (`design/components/`).
> - **9 halaman HTML desain** (`design/screens/`).
> - **1 thumbnail proyek** (`design/assets/project-thumbnail.png`, 2560×1600 PNG) serta **9 aset gambar unik** (`design/assets/campus-asset-01.jpg` s.d. `campus-asset-09.jpg`) yang diekstrak dari gambar base64 di Beranda Publik.

---

## 1. Ringkasan Design System

- **Nama Design System:** Universitas Islam Nusantara - Design System
- **Asset Resource:** `assets/canvas_node_node_12104725337081886380`
- **Gaya Visual:** Modern, akademis, bersih, tenang, dan elegan bernuansa islami.
- **Bahasa Antarmuka:** Bahasa Indonesia formal (sopan, akademis, dan mengayomi).

### Palet Warna Utama

| Peran / Token | Kode Hex | Teks di Atasnya | Penggunaan |
| :--- | :---: | :---: | :--- |
| **Emerald Brand** (`emerald-brand` / `light.primary`) | `#065F46` | `#FFFFFF` | Warna utama institusi, aksen navigasi, tombol primer, header, sidebar admin, dan footer |
| **Warm Gold** (`warm-gold`) | `#D97706` | `#181C1A` | Aksen emas hangat untuk tombol CTA utama (hero, tambah agenda), highlight kategori, dan aksen penting |
| **Warm Gold Soft** (`warm-gold-soft`) | `#FEF3C7` | `#78350F` | Latar badge status *Mendatang* / peringatan lembut |
| **Success** (`success`) | `#047857` | `#FFFFFF` | Indikator aktif / *Sedang Berlangsung* |
| **Success Container** (`success-container`) | `#D1FAE5` | `#064E3B` | Latar badge *Berlangsung* / aksen hijau muda |
| **Warning** (`warning`) | `#B45309` | `#FFFFFF` | Indikator perhatian |
| **Error** (`error`) | `#BA1A1A` | `#FFFFFF` | Indikator kesalahan / aksi hapus |
| **Background Light** (`light.background`) | `#F8FAFC` | `#0F172A` | Latar belakang utama halaman publik |
| **Surface** (`light.surface`) | `#FFFFFF` | `#0F172A` | Latar kartu, panel, modal, dan form |
| **Surface Container** (`light.surface-container`) | `#F1F5F9` | `#475569` | Latar badge *Selesai* dan kontainer sekunder |
| **Outline Variant** (`light.outline-variant`) | `#CBD5E1` | — | Garis tepi halus 1px pada kartu dan pemisah |

### Tipografi

- **Font Utama:** `Plus Jakarta Sans` (display, heading, body, dan label)
- **Font Teknis / Tabular:** `Fragment Mono` (`mono-sm`)
- **Skala Utama:**
  - `display-lg`: 48px / 56px (Bold, `-0.75px`) — Mobile: 32px / 40px
  - `headline-lg`: 34px / 42px (Bold, `-0.4px`) — Mobile: 26px / 34px
  - `headline-md`: 24px / 32px (Bold, `-0.2px`)
  - `title-lg`: 20px / 28px (SemiBold, `-0.1px`)
  - `title-md`: 16px / 24px (SemiBold)
  - `body-lg`: 17px / 27px (Regular)
  - `body-md`: 15px / 24px (Regular)
  - `body-sm`: 13px / 20px (Regular)
  - `label-lg`: 14px / 20px (SemiBold)
  - `label-sm`: 12px / 16px (SemiBold)

### Layout, Radius, dan Gerak

- **Grid Desktop:** Fixed max-width `max-w-7xl` (1280px terpusat di viewport 1366px).
- **Grid Mobile:** Single-column fluid (360px–390px) dengan margin horizontal 16px.
- **Border Radius:** `sm` 6px, `DEFAULT` 8px, `md` 12px, `lg` 16px, `xl` 24px, `full` 9999px.
- **Motion:** `state-change` 150ms `ease-out`, `surface-enter` 250ms `cubic-bezier(0.2, 0, 0, 1)`, `surface-exit` 150ms `cubic-bezier(0.3, 0, 1, 1)`.

---

## 2. File Design System & Konfigurasi

| File | Sumber | Deskripsi |
| :--- | :---: | :--- |
| `DESIGN.md` | MCP Stitch (`list_design_systems`) | Dokumentasi lengkap Design System langsung dari Google Stitch (`designMd`) |
| `design-tokens.json` | MCP Stitch (`list_design_systems`) | Token warna, tipografi, radius, spasi, dan definisi komponen hasil parsing `manifestJson` |
| `design-system.raw.json` | MCP Stitch (`list_design_systems`) | Respons JSON mentah Design System dari MCP Stitch |
| `tailwind.config.js` | Diturunkan dari token Stitch | Referensi konfigurasi Tailwind CSS (`#065F46`, `#D97706`, Plus Jakarta Sans) |
| `tokens.css` | Diturunkan dari token Stitch | Referensi CSS Custom Properties (`:root`) dari token Stitch |
| `stitch-manifest.json` | Metadata proyek Stitch | Metadata proyek beserta ID resource, ukuran file, sumber ekspor, dan daftar aset gambar |
| `components/badge.html` | MCP Stitch (`list_design_systems`) | Komponen HTML kanonik Badge (`badge-numeric`, `badge-dot`, `badge-status-*`) |
| `components/button.html` | MCP Stitch (`list_design_systems`) | Komponen HTML kanonik Button (`button-primary`, `button-accent`, `button-primary-disabled`, `button-icon`, `button-with-icon`) |
| `components/card.html` | MCP Stitch (`list_design_systems`) | Komponen HTML kanonik Card (`card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`) |
| `components/typography.html` | MCP Stitch (`list_design_systems`) | Komponen HTML kanonik Typography (`typography-display`, `typography-body`, `typography-label`) |

---

## 3. Daftar 9 Halaman HTML yang Diekspor

| No | Halaman | Perangkat & Ukuran | File HTML | Ukuran File | Sumber & Status |
| :---: | :--- | :---: | :--- | :---: | :---: |
| 1 | Beranda Publik (Desktop) | Desktop (1366 × 5090) | `screens/01-beranda-publik-desktop.html` | 10,1 MB | Diunduh langsung dari MCP Stitch (`download_file`) |
| 2 | Beranda Publik (Mobile) | Mobile (390 × 7705) | `screens/02-beranda-publik-mobile.html` | 10,1 MB | Diunduh langsung dari MCP Stitch (`download_file`) |
| 3 | Agenda Kajian & Jadwal Kegiatan (Desktop) | Desktop (1366 × 1748) | `screens/03-agenda-kajian-desktop.html` | 44,7 KB | Diunduh langsung dari MCP Stitch (`download_file`) |
| 4 | Agenda Kajian & Jadwal Kegiatan (Mobile) | Mobile (390 × 2796) | `screens/04-agenda-kajian-mobile.html` | 36,0 KB | Diunduh langsung dari MCP Stitch (`download_file`) |
| 5 | Detail Agenda Kajian (Desktop) | Desktop (1366 × 1862) | `screens/05-detail-agenda-kajian-desktop.html` | 29,5 KB | Diunduh langsung dari MCP Stitch (`download_file`) |
| 6 | Detail Agenda Kajian (Mobile) | Mobile (390 × 1999) | `screens/06-detail-agenda-kajian-mobile.html` | 23,1 KB | Diunduh langsung dari MCP Stitch (`download_file`) |
| 7 | Login Panel Admin | Desktop (1366 × 1024) | `screens/07-login-panel-admin.html` | 11,9 KB | Diunduh langsung dari MCP Stitch (`download_file`) |
| 8 | Dashboard CRUD Agenda Kajian | Desktop (1366 × 1024) | `screens/08-dashboard-crud-agenda-kajian.html` | 36,7 KB | Diunduh langsung dari MCP Stitch (`download_file`) |
| 9 | Modal Tambah / Edit Agenda Kajian | Desktop (1366 × 1024) | `screens/09-modal-tambah-edit-agenda-kajian.html` | 12,9 KB | Diunduh langsung dari MCP Stitch (`download_file`) |

> **Catatan Screenshot per Layar:** Respons `get_screen` dan `list_screens` dari MCP Stitch mengembalikan `screenshot: {}` (tidak ada resource file screenshot terpisah per layar pada proyek ini), sehingga gambar yang tersedia dari API adalah thumbnail proyek (`assets/project-thumbnail.png`) serta 9 gambar JPEG yang tertanam di dalam HTML Beranda Publik.

---

## 4. Aset Gambar (`design/assets/`)

Seluruh file berikut adalah aset asli dari proyek Google Stitch. Sembilan gambar kampus (`campus-asset-01.jpg` s.d. `09.jpg`) diekstrak dari `data:image/jpeg;base64,...` pada `01-beranda-publik-desktop.html` dan `02-beranda-publik-mobile.html` tanpa mengubah file HTML aslinya.

| File | Jenis & Ukuran | Keterangan (`alt` text) |
| :--- | :---: | :--- |
| `assets/project-thumbnail.png` | PNG 2560×1600 (141 KB) | Thumbnail proyek Stitch (tampilan *Login Panel Admin*) |
| `assets/campus-asset-01.jpg` | JPEG (858 KB) | Gedung kampus dan masjid Universitas Islam Nusantara |
| `assets/campus-asset-02.jpg` | JPEG (639 KB) | Foto formal Rektor Universitas Islam Nusantara, Prof. Dr. KH. Ahmad Fauzan, M.Ag. |
| `assets/campus-asset-03.jpg` | JPEG (819 KB) | Masjid Kampus Al-Hikmah |
| `assets/campus-asset-04.jpg` | JPEG (892 KB) | Perpustakaan Digital Universitas Islam Nusantara |
| `assets/campus-asset-05.jpg` | JPEG (885 KB) | Laboratorium Terpadu Sains dan Informatika |
| `assets/campus-asset-06.jpg` | JPEG (994 KB) | Asrama Mahasiswa Ma'had Al-Jami'ah |
| `assets/campus-asset-07.jpg` | JPEG (892 KB) | Wisuda Sarjana ke-24 Universitas Islam Nusantara |
| `assets/campus-asset-08.jpg` | JPEG (779 KB) | Tim Riset Mahasiswa Raih Hibah Nasional |
| `assets/campus-asset-09.jpg` | JPEG (790 KB) | Simposium Internasional Pendidikan Islam |

---

## 5. Keamanan Repositori

Sesuai `AGENTS.md`, seluruh file di folder `design/` telah diperiksa dan **tidak mengandung** file `.env`, API key Google Stitch, password, maupun kredensial database apa pun (pola yang sempat terdeteksi oleh regex otomatis hanya berada di dalam substring acak data biner base64 JPEG; 0 temuan di luar blok gambar base64).
