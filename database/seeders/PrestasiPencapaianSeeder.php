<?php

namespace Database\Seeders;

use App\Models\PrestasiPencapaian;
use Illuminate\Database\Seeder;

class PrestasiPencapaianSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'nama_prestasi'      => 'Best Presenter SNTT 2024 Bidang Teknologi Panel Surya CPV oleh Mahasiswa Bimbingan Grup Riset',
                'penulis'            => 'Maulana Zakky Rosyidi, Raden Roro Wyne Ananda Desideria, dan Wildy Zhalifunnas (Pembimbing: Dr. Eng. Tika Erna Putri, S.Si., M.Sc.)',
                'gambar_utama'       => 'images/catalog/achievement/best-presenter-sntt-2024/main.jpg',
                'penyelenggara'      => 'Seminar Nasional Teknologi Terapan (SNTT) Sekolah Vokasi UGM',
                'tingkat'            => 'Nasional',
                'tahun_diperoleh'    => 2024,
                'deskripsi'          => "Tiga mahasiswa Program Studi Teknologi Rekayasa Elektro (TRE) Angkatan 2023 di bawah bimbingan Dr. Eng. Tika Erna Putri, S.Si., M.Sc., yakni Maulana Zakky Rosyidi, Raden Roro Wyne Ananda Desideria, dan Wildy Zhalifunnas, mempresentasikan hasil riset teknologi panel surya berbasis Concentrated Photovoltaic (CPV) pada Seminar Nasional Teknologi Terapan (SNTT) 2024 di Sekolah Vokasi UGM yang diikuti lebih dari 150 peserta nasional.\n\n[[ACHIEVEMENT_IMAGES]]\n\nSetelah menjalani magang riset sekitar enam bulan di grup penelitian bimbingan Dr. Eng. Tika Erna Putri, Maulana Zakky Rosyidi meraih gelar Best Presenter SNTT 2024 pada Symposia Sains dan Teknologi 3. Pencapaian ini bersumber dari publikasi resmi Program Studi TRE SV UGM tanggal 21 Oktober 2024 (tre.sv.ugm.ac.id).",
                'dokumentasi_bukti'  => null,
                'gambar_pendukung_1' => 'images/catalog/achievement/best-presenter-sntt-2024/support-1.jpg',
                'gambar_pendukung_2' => 'images/catalog/achievement/best-presenter-sntt-2024/support-2.jpg',
                'proyek_id'          => null,
                'created_at'         => '2024-10-21 09:00:00',
                'updated_at'         => '2024-10-21 09:00:00',
            ],
            [
                'nama_prestasi'      => 'Juara 1 EXPO Innovation Beyond Boundaries (EXPO TEDI) 2025 melalui Proyek Troubleshooting Peralatan Elektronik Rumah Tangga',
                'penulis'            => 'Tim Capstone Mahasiswa TRE SV UGM (Pembimbing: Dr. Eng. Tika Erna Putri, S.Si., M.Sc.)',
                'gambar_utama'       => 'images/catalog/achievement/juara-1-expo-tedi-2025/main.jpg',
                'penyelenggara'      => 'Departemen Teknik Elektro dan Informatika (DTEDI) Sekolah Vokasi UGM',
                'tingkat'            => 'Sekolah Vokasi / Departemen',
                'tahun_diperoleh'    => 2025,
                'deskripsi'          => "Empat mahasiswa Program Studi Teknologi Rekayasa Elektro (TRE) Sekolah Vokasi Universitas Gadjah Mada di bawah bimbingan Dr. Eng. Tika Erna Putri, S.Si., M.Sc. meraih Juara 1 pada EXPO Innovation Beyond Boundaries (EXPO TEDI) 2025 melalui proyek Capstone bertajuk Troubleshooting Peralatan Elektronik Rumah Tangga.\n\n[[ACHIEVEMENT_IMAGES]]\n\nDalam proyek tersebut, tim memeriksa, menganalisis, dan memperbaiki 50 unit peralatan elektronik rumah tangga dari berbagai kategori mulai dari kipas angin, mesin cuci, rice cooker, telepon genggam, hingga pendingin ruangan dengan metode troubleshooting terstruktur, serta menyusun analisis prospek layanan perbaikan perangkat elektronik. Sumber resmi: Program Studi TRE SV UGM tanggal 6 Desember 2025 (tre.sv.ugm.ac.id).",
                'dokumentasi_bukti'  => null,
                'gambar_pendukung_1' => 'images/catalog/achievement/juara-1-expo-tedi-2025/support-1.jpg',
                'gambar_pendukung_2' => 'images/catalog/achievement/juara-1-expo-tedi-2025/support-2.jpg',
                'proyek_id'          => null,
                'created_at'         => '2025-12-06 09:00:00',
                'updated_at'         => '2025-12-06 09:00:00',
            ],
        ];

        foreach ($items as $item) {
            $record = PrestasiPencapaian::firstOrNew(['nama_prestasi' => $item['nama_prestasi']]);
            // Use forceFill so official publication timestamps appear accurately on detail pages.
            $record->forceFill($item);
            $record->save();
        }
    }
}
