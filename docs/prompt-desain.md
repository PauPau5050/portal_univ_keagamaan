# Prompt Desain UI/UX (Google Stitch)
## Portal Universitas Islam Nusantara (Project 6 - Universitas Berbasis Keagamaan)

Dokumen ini menyimpan prompt terstruktur untuk menghasilkan desain antarmuka portal web menggunakan **Google Stitch**, diturunkan langsung dari `docs/PRD.md`.

---

## 1. Sistem Desain Umum (Berlaku untuk Semua Halaman)
- **Gaya Visual:** Modern, akademis, bersih, islami dan ramah pengguna (bukan desain kuno atau terlalu ramai ornamen).
- **Palet Warna:**
  - Warna Utama (Primary): Hijau Zamrud Tua (`#065F46`)
  - Warna Sekunder: Hijau Zamrud Sedang (`#047857`)
  - Warna Aksen: Emas Hangat (`#D97706`) untuk tombol penting, garis aksen, dan highlight
  - Latar Utama: Putih bersih (`#FFFFFF`) dan Putih Hangat/Abu sangat muda (`#F8FAFC`)
  - Teks Utama: Abu gelap (`#1E293B`), Teks Sekunder: Abu netral (`#64748B`)
- **Tipografi:** Sans-serif modern yang mudah dibaca (misal: Plus Jakarta Sans atau Inter).
- **Bahasa Antarmuka:** Bahasa Indonesia.
- **Responsivitas:** Layout wajib mendukung tampilan **Desktop (1366 px)** dan **Mobile (360 px)** dengan rapi.

---

## 2. Prompt 1 - Halaman Utama / Beranda Publik (Desktop & Mobile)

Buatkan desain halaman beranda (landing page) portal resmi universitas berbasis keagamaan bernama "Universitas Islam Nusantara" dalam Bahasa Indonesia.

Gaya visual: modern, akademis, bersih, dan islami yang elegan. Gunakan warna utama hijau zamrud tua (#065F46), aksen emas hangat (#D97706), latar putih dan abu sangat muda (#F8FAFC), dengan teks gelap yang mudah dibaca dan tipografi Plus Jakarta Sans.

Susun halaman secara berurutan dari atas ke bawah:
1. Navbar sticky berisi logo + nama "Universitas Islam Nusantara", menu navigasi (Beranda, Profil, Program Studi, Fasilitas, Agenda Kajian, Berita), dan tombol "Login Admin" di kanan.
2. Hero Section dengan foto/ilustrasi gedung kampus atau masjid universitas bernuansa tenang, overlay hijau gelap transparan, headline besar "Membangun Generasi Unggul, Berakhlak, dan Berwawasan Global", subjudul singkat, dan 2 tombol CTA ("Lihat Agenda Kajian" warna emas dan "Program Studi" outline putih).
3. Section Sambutan Rektor dengan tata letak 2 kolom: foto formal Rektor di kiri (sudut membulat) dan teks sambutan singkat + nama dan jabatan di kanan.
4. Section Visi & Misi dengan tampilan card rapi yang menonjolkan visi utama dan daftar poin misi beserta 3 nilai inti kampus (Ilmu, Iman, Amal).
5. Section Program Studi berupa grid 3-4 card fakultas/prodi (misalnya Pendidikan Agama Islam, Ekonomi Syariah, Hukum Keluarga Islam, Teknik Informatika) dengan ikon sederhana dan tautan detail.
6. Section Fasilitas Kampus berupa grid kartu bergambar (Masjid Kampus, Perpustakaan Digital, Laboratorium Terpadu, Asrama Mahasiswa).
7. Section Highlight Modul Khusus "Agenda Kajian & Jadwal Kegiatan" yang menampilkan 3-4 kartu kajian terbaru lengkap dengan badge kategori (Kajian Rutin, Seminar, Peringatan Hari Besar), badge status (Mendatang / Berlangsung / Selesai), judul kajian, nama pemateri/ustadz, tanggal & jam, serta lokasi, ditambah tombol "Lihat Semua Agenda".
8. Section Berita & Pengumuman dengan layout 2 area: daftar 3 kartu berita terbaru bergambar dan daftar ringkas pengumuman resmi akademik di samping atau bawahnya.
9. Footer lengkap berwarna hijau zamrud tua berisi logo, deskripsi singkat, alamat kampus, email & telepon, tautan cepat, ikon media sosial, dan teks hak cipta "2026 Universitas Islam Nusantara".

Pastikan desain terlihat rapi di lebar desktop 1366px dan mudah menyesuaikan ke layar mobile 360px.

---

## 3. Prompt 2 - Halaman Agenda Kajian & Jadwal Kegiatan (Publik)

Buatkan desain halaman publik "Agenda Kajian & Jadwal Kegiatan" untuk portal Universitas Islam Nusantara dalam Bahasa Indonesia, dengan konsistensi warna hijau zamrud tua (#065F46), aksen emas (#D97706), dan latar #F8FAFC.

Komponen yang wajib ada:
1. Navbar dan Footer sama seperti halaman Beranda.
2. Header halaman singkat dengan judul "Agenda Kajian & Jadwal Kegiatan" dan deskripsi singkat.
3. Bar pencarian dan filter yang bersih: kolom pencarian judul/pemateri, dropdown filter Kategori (Semua, Kajian Rutin, Seminar, Peringatan Hari Besar), dropdown Status (Semua, Mendatang, Berlangsung, Selesai), dan filter Tanggal.
4. Daftar Agenda Kajian dalam grid kartu rapi (3 kolom di desktop 1366px, 1 kolom di mobile 360px). Setiap kartu memuat: badge kategori, badge status berwarna (Mendatang hijau muda, Berlangsung amber, Selesai abu-abu), judul kajian, nama pemateri/ustadz, ikon + tanggal & jam, ikon + lokasi (Masjid Kampus / Auditorium / Online), dan tombol "Lihat Detail".
5. Pagination sederhana di bagian bawah daftar.

---

## 4. Prompt 3 - Halaman Detail Agenda Kajian (Publik)

Buatkan desain halaman Detail Agenda Kajian untuk portal Universitas Islam Nusantara dalam Bahasa Indonesia, konsisten dengan warna hijau zamrud tua (#065F46) dan aksen emas (#D97706).

Komponen yang wajib ada:
1. Breadcrumb navigasi (Beranda > Agenda Kajian > Detail Kajian).
2. Banner header atau card utama berisi badge kategori, badge status, dan judul besar kajian.
3. Tata letak 2 kolom di desktop (menumpuk rapi di mobile):
   - Kolom kiri (utama): deskripsi lengkap kegiatan, topik bahasan, dan informasi tambahan peserta.
   - Kolom kanan (sidebar ringkas): kartu info jadwal berisi Nama Pemateri/Ustadz, Tanggal Pelaksanaan, Jam Mulai, dan Lokasi/Link Online, ditambah tombol "Kembali ke Daftar Agenda".

---

## 5. Prompt 4 - Halaman Login Admin & Dashboard CRUD `religious_events`

Buatkan desain panel admin untuk portal Universitas Islam Nusantara dalam Bahasa Indonesia, dengan gaya bersih, minimalis, dan konsisten memakai hijau zamrud tua (#065F46) dan aksen emas (#D97706).

Buat dua tampilan:
1. Halaman Login Admin: card putih terpusat di atas latar hijau sangat muda, berisi logo Universitas Islam Nusantara, judul "Login Panel Admin", input Email, input Password, checkbox Ingat Saya, tombol "Masuk" hijau zamrud, dan tautan kembali ke Beranda.
2. Halaman Dashboard CRUD Agenda Kajian (`religious_events`):
   - Sidebar kiri berwarna hijau zamrud tua dengan menu: Dashboard, Berita, Pengumuman, Program Studi, Fasilitas, Agenda Kajian (aktif), dan Logout.
   - Area konten kanan: header judul "Kelola Agenda Kajian", 3 kartu statistik kecil (Total Agenda, Mendatang, Selesai), bar pencarian + filter status, dan tombol "+ Tambah Agenda" berwarna emas.
   - Tabel data rapi dengan kolom: No, Judul Kajian, Pemateri, Kategori, Tanggal & Jam, Lokasi, Status (badge warna), dan Aksi (tombol Edit & Hapus).
   - Sertakan contoh tampilan form/modal "Tambah / Edit Agenda Kajian" dengan field: Judul Kajian, Pemateri, Kategori, Tanggal, Jam Mulai, Lokasi, Status (upcoming/ongoing/completed), dan Deskripsi, plus tombol "Simpan" dan "Batal".

---

## 6. Log Revisi Desain di Google Stitch

- **Revisi 1:** Memperbaiki ketidaksesuaian nama pada foto Sambutan Rektor, memperjelas badge kategori dan status (Mendatang, Berlangsung, Selesai) serta info pemateri/jadwal/lokasi pada kartu Agenda Kajian, merapikan tampilan mobile 360 px, dan menyeragamkan Bahasa Indonesia.
  - Revisi 1: Tolong perbaiki dan perkuat tampilan halaman publik:
1. Pada section Sambutan Rektor di Beranda (desktop dan mobile), ganti foto rektor dengan foto formal tanpa papan nama yang berbeda, atau selaraskan nama pada keterangan dengan yang ada di foto agar konsisten sebagai Prof. Dr. KH. Ahmad Fauzan, M.Ag.
2. Pada section Agenda Kajian di Beranda maupun halaman Daftar Agenda Kajian, pastikan setiap kartu menampilkan badge kategori (Kajian Rutin / Seminar / Peringatan Hari Besar), badge status berwarna jelas (Mendatang = hijau, Berlangsung = emas/amber, Selesai = abu-abu), nama pemateri/ustadz, tanggal & jam, dan lokasi dengan kontras teks yang mudah dibaca.
3. Pastikan versi Mobile (360px) untuk halaman Beranda dan Agenda Kajian menumpuk 1 kolom rapi tanpa teks terpotong, dengan menu navigasi model hamburger, serta seluruh teks dan tombol memakai Bahasa Indonesia yang konsisten.

- **Revisi 2:** Melengkapi kolom tabel CRUD `religious_events` (termasuk tombol Edit/Hapus), melengkapi field form Tambah/Edit (status `upcoming/ongoing/completed` dan deskripsi), serta menyeragamkan warna hijau zamrud `#065F46` dan aksen emas `#D97706` di halaman publik dan admin.
  - Revisi 2: Tolong sempurnakan tampilan halaman Login Admin dan Dashboard CRUD Kelola Agenda Kajian (religious_events):
1. Pastikan tabel data memuat kolom lengkap: No, Judul Kajian, Pemateri, Kategori, Tanggal & Jam, Lokasi, Status (badge warna), dan Aksi (tombol Edit dan Hapus yang jelas).
2. Pastikan form/modal "Tambah / Edit Agenda Kajian" memiliki seluruh field sesuai struktur data: Judul Kajian, Pemateri, Kategori, Tanggal, Jam Mulai, Lokasi, Status (upcoming, ongoing, completed), dan Deskripsi, beserta tombol "Simpan" berwarna hijau zamrud (#065F46) dan tombol "Batal".
3. Seragamkan warna utama hijau zamrud tua (#065F46) dan aksen emas hangat (#D97706) di seluruh halaman Login Admin, Dashboard, dan halaman publik, serta pastikan seluruh label dalam Bahasa Indonesia.