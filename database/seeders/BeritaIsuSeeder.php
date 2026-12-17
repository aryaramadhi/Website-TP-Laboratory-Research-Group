<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BeritaIsuSeeder extends Seeder
{
    public function run(): void
    {
        $records = [
            [
                'berita_id'           => 13,
                'judul_berita'        => 'AgriPV: Menyatukan Sawah, Ternak, dan Sinar Surya sebagai Inovasi Energi Bersih untuk Pertanian dan Peternakan Indonesia',
                'penulis'             => 'Program Studi Teknologi Rekayasa Elektro (TRE) SV UGM',
                'tanggal_rilis'       => '2025-10-28',
                'isi_artikel_ringkas' => "Artikel resmi Program Studi Teknologi Rekayasa Elektro (TRE) Sekolah Vokasi UGM pada 28 Oktober 2025 ini membahas konsep Agrivoltaics (AgriPV), yakni penggunaan ganda lahan pertanian dan peternakan untuk budidaya pangan sekaligus pembangkitan listrik tenaga surya. Di Jepang, sistem solar sharing farm berkembang sejak 2013 dengan lebih dari 2.000 lokasi beroperasi, sementara laboratorium AgriPV di Jerman berkapasitas 194 kWp menunjukkan tanaman tetap tumbuh pada 80 hingga 90 persen produktivitas normal.\n\n[[NEWS_IMAGES]]\n\nPusat Studi Energi UGM mencatat potensi AgriPV Indonesia mencapai 150 GWp apabila 5 persen lahan pertanian produktif dimanfaatkan secara terintegrasi tanpa mengganggu hasil panen. Mendukung pengembangan tersebut, kelompok riset TP Laboratory melalui Laboratorium Teknik Tenaga Listrik (TTL) Prodi TRE SV UGM di bawah bimbingan Dr. Eng. Tika Erna Putri mengembangkan riset AgriPV dengan konsentrator untuk penyiraman tanaman cabai berbasis IoT serta pengelolaan energi dan kebersihan kandang ayam petelur. Sumber artikel: tre.sv.ugm.ac.id.",
                'gambar_pendukung'    => 'images/catalog/news/agripv/main.jpg',
                'gambar_pendukung_1'  => 'images/catalog/news/agripv/support-1.jpg',
                'gambar_pendukung_2'  => 'images/catalog/news/agripv/support-2.jpg',
                'topik_utama'         => 'AgriPV & Energi Terbarukan',
                'admin_id'            => 1,
                'created_at'          => '2026-12-02 15:24:36',
                'updated_at'          => '2026-12-02 15:24:36',
            ],
            [
                'berita_id'           => 14,
                'judul_berita'        => 'Building Integrated Photovoltaic (BIPV): Menyatukan Estetika Bangunan dan Sinar Surya sebagai Inovasi Mandiri Energi Hemat Lahan',
                'penulis'             => 'Program Studi Teknologi Rekayasa Elektro (TRE) SV UGM',
                'tanggal_rilis'       => '2025-11-04',
                'isi_artikel_ringkas' => "Artikel resmi Program Studi Teknologi Rekayasa Elektro (TRE) Sekolah Vokasi UGM pada 4 November 2025 ini mengulas Building Integrated Photovoltaic (BIPV), yaitu sistem fotovoltaik yang terintegrasi langsung menggantikan elemen bangunan seperti atap, kaca fasad, dan dinding. BIPV memberikan fungsi ganda sebagai pembangkit energi bersih sekaligus elemen arsitektural yang mengoptimalkan luas permukaan gedung.\n\n[[NEWS_IMAGES]]\n\nDi Indonesia, penerapan BIPV mulai tumbuh melalui proyek gedung modern termasuk pembangunan gedung berteknologi BIPV oleh PT PP (Persero) Tbk di Ibu Kota Nusantara, meskipun masih menghadapi tantangan biaya investasi awal dan standarisasi integrasi struktur. Sebagai kontribusi riset terapan, kelompok riset TP Laboratory melalui Laboratorium Teknik Tenaga Listrik (TTL) Prodi TRE SV UGM di bawah bimbingan Dr. Eng. Tika Erna Putri melaksanakan kajian desain dan analisis ekonomi BIPV untuk Gedung Teaching Industry Learning Center (TILC) UGM. Sumber artikel: tre.sv.ugm.ac.id.",
                'gambar_pendukung'    => 'images/catalog/research/bipv/main.jpg',
                'gambar_pendukung_1'  => 'images/catalog/news/bipv/support-1.jpg',
                'gambar_pendukung_2'  => 'images/catalog/news/bipv/support-2.jpg',
                'topik_utama'         => 'Teknologi BIPV',
                'admin_id'            => 1,
                'created_at'          => '2026-12-02 15:24:36',
                'updated_at'          => '2026-12-02 15:24:36',
            ],
        ];

        foreach ($records as $record) {
            DB::table('berita_isu')->updateOrInsert(
                ['berita_id' => $record['berita_id']],
                $record
            );
        }
    }
}
