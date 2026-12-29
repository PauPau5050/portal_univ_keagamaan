<?php

namespace Database\Seeders;

use App\Models\ReligiousEvent;
use Illuminate\Database\Seeder;

class ReligiousEventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $events = [
            [
                'title' => "Tafsir Tematik: Etika Keilmuan dalam Al-Qur'an",
                'speaker' => 'Ustadz Dr. H. Ridwan Kamil, Lc.',
                'category' => 'Kajian Rutin',
                'event_date' => '2026-12-28',
                'start_time' => '09:00:00',
                'location' => 'Masjid Kampus Al-Hikmah',
                'description' => "Kajian tafsir tematik yang mengulas prinsip adab, integritas, dan tanggung jawab ilmuwan Muslim menurut Al-Qur'an. Terbuka bagi seluruh mahasiswa, dosen, dan tenaga kependidikan Universitas Islam Nusantara serta dilengkapi sesi diskusi interaktif.",
                'status' => ReligiousEvent::STATUS_ONGOING,
            ],
            [
                'title' => 'Seminar Nasional Ekonomi Syariah & Fintech Halal',
                'speaker' => 'Prof. Dr. Hj. Siti Aminah, M.E.',
                'category' => 'Seminar',
                'event_date' => '2027-01-04',
                'start_time' => '13:00:00',
                'location' => 'Auditorium Utama Gedung A',
                'description' => 'Perkembangan ekosistem keuangan digital di Indonesia menuntut kesiapan akademisi, praktisi, dan mahasiswa untuk memahami inovasi layanan berbasis syariah secara mendalam. Seminar ini membahas kepatuhan syariah transaksi elektronik, transformasi fintech halal, serta pemberdayaan UMKM melalui wakaf produktif.',
                'status' => ReligiousEvent::STATUS_UPCOMING,
            ],
            [
                'title' => "Peringatan Isra Mi'raj & Doa Bersama Sivitas",
                'speaker' => 'KH. M. Luthfi Hakim, M.A.',
                'category' => 'Peringatan Hari Besar',
                'event_date' => '2027-01-16',
                'start_time' => '19:30:00',
                'location' => 'Masjid Kampus Al-Hikmah',
                'description' => "Peringatan hari besar Islam Isra Mi'raj Nabi Muhammad SAW yang diisi dengan pembacaan sholawat, tausiyah kebangsaan dan spiritualitas sholat di era modern, serta doa bersama untuk keberkahan sivitas akademika dan bangsa Indonesia.",
                'status' => ReligiousEvent::STATUS_UPCOMING,
            ],
            [
                'title' => 'Kuliah Umum: Fiqih Muamalah Kontemporer',
                'speaker' => 'Dr. H. Farhan Mubarok, M.H.I.',
                'category' => 'Seminar',
                'event_date' => '2027-01-22',
                'start_time' => '10:00:00',
                'location' => 'Online (Zoom & YouTube)',
                'description' => 'Kuliah umum daring yang mengkaji penerapan akad-akad muamalah dalam perdagangan elektronik, ekonomi kreatif, dan investasi digital masa kini. Tautan ruang Zoom dan siaran langsung YouTube tersedia bagi peserta yang mendaftar.',
                'status' => ReligiousEvent::STATUS_UPCOMING,
            ],
            [
                'title' => "Kajian Kitab Adabul 'Alim wal Muta'allim",
                'speaker' => 'Ustadz Ahmad Syauqi, M.Pd.I.',
                'category' => 'Kajian Rutin',
                'event_date' => '2026-12-21',
                'start_time' => '16:00:00',
                'location' => 'Masjid Kampus Al-Hikmah',
                'description' => "Pembahasan rutin kitab klasik karya KH. Hasyim Asy'ari tentang akhlak seorang penuntut ilmu dan pendidik dalam menjaga kemurnian niat, menghormati guru, serta mengamalkan ilmu secara konsisten.",
                'status' => ReligiousEvent::STATUS_COMPLETED,
            ],
            [
                'title' => "Tahsinul Qira'ah & Bimbingan Tajwid",
                'speaker' => 'Ustadzah Hj. Nurul Hidayah, M.Ag.',
                'category' => 'Kajian Rutin',
                'event_date' => '2026-12-14',
                'start_time' => '07:30:00',
                'location' => 'Online (Zoom)',
                'description' => "Kelas bimbingan praktis makharijul huruf, sifatul huruf, dan hukum bacaan tajwid untuk meningkatkan kualitas bacaan Al-Qur'an mahasiswa lintas program studi secara bertahap.",
                'status' => ReligiousEvent::STATUS_COMPLETED,
            ],
            [
                'title' => 'Tabligh Akbar Menyambut Semester Genap 2026/2027',
                'speaker' => 'Prof. Dr. KH. Ahmad Fauzan, M.Ag.',
                'category' => 'Tabligh Akbar',
                'event_date' => '2027-02-01',
                'start_time' => '08:00:00',
                'location' => 'Auditorium Utama Gedung A',
                'description' => 'Tabligh akbar pembukaan semester genap yang mengajak seluruh sivitas akademika meneguhkan semangat Ilmu, Iman, dan Amal dalam menghadapi tantangan akademik dan sosial tahun 2027.',
                'status' => ReligiousEvent::STATUS_UPCOMING,
            ],
            [
                'title' => 'Kajian Subuh: Spiritualitas Mahasiswa di Era Digital',
                'speaker' => 'Ustadz Muhammad Rafiq, Lc., M.Ag.',
                'category' => 'Kajian Rutin',
                'event_date' => '2027-01-09',
                'start_time' => '05:15:00',
                'location' => 'Masjid Kampus Al-Hikmah',
                'description' => 'Refleksi pagi bagi mahasiswa penghuni Ma\'had Al-Jami\'ah dan masyarakat sekitar mengenai keseimbangan ibadah, kesehatan mental, dan etika bermedia sosial.',
                'status' => ReligiousEvent::STATUS_UPCOMING,
            ],
            [
                'title' => 'Seminar Moderasi Beragama & Kerukunan Kampus',
                'speaker' => 'Dr. H. Zainal Arifin, M.Si.',
                'category' => 'Seminar',
                'event_date' => '2027-01-29',
                'start_time' => '09:00:00',
                'location' => 'Aula Fakultas Tarbiyah',
                'description' => 'Forum diskusi ilmiah lintas fakultas membahas nilai-nilai Islam rahmatan lil \'alamin, toleransi beragama, serta penguatan dialog akademik yang santun dan inklusif.',
                'status' => ReligiousEvent::STATUS_UPCOMING,
            ],
            [
                'title' => 'Kajian Fiqih Ibadah Praktis: Panduan Thaharah & Sholat',
                'speaker' => 'Ustadz H. Abdul Karim, M.H.I.',
                'category' => 'Kajian Rutin',
                'event_date' => '2026-12-07',
                'start_time' => '15:45:00',
                'location' => 'Masjid Kampus Al-Hikmah',
                'description' => 'Pembahasan sistematis dan tanya jawab seputar persoalan fiqih thaharah dan sholat dalam aktivitas perkuliahan sehari-hari, termasuk rukhsah saat safar dan kegiatan lapangan.',
                'status' => ReligiousEvent::STATUS_COMPLETED,
            ],
        ];

        foreach ($events as $event) {
            ReligiousEvent::updateOrCreate(
                [
                    'title' => $event['title'],
                    'event_date' => $event['event_date'],
                ],
                $event
            );
        }
    }
}
