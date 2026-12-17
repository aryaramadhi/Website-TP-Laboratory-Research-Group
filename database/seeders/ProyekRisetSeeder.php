<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProyekRisetSeeder extends Seeder
{
    public function run(): void
    {
        $records = [
            [
                'proyek_id'                 => 19,
                'judul_penelitian_simulasi' => 'Pemanfaatan Concentrated Photovoltaic (CPV) pada Sistem Agri-PV Berbasis Aeroponik untuk Tanaman Cabai (Capsicum frutescens)',
                'penulis'                   => 'Faizal Azmi Nurwardani (Pembimbing: Dr. Eng. Tika Erna Putri, S.Si., M.Sc.)',
                'deskripsi_singkat'         => "Penelitian ini mengintegrasikan sistem Concentrated Photovoltaic (CPV) dengan konsep Agri-PV berbasis aeroponik untuk mendukung budidaya tanaman cabai (Capsicum frutescens) pada Program Studi Teknologi Rekayasa Elektro Sekolah Vokasi Universitas Gadjah Mada. Sistem dirancang agar pemanfaatan lahan pertanian berjalan selaras dengan pembangkitan energi listrik tenaga surya yang dilengkapi kendali penyiraman otomatis.\n\n[[RESEARCH_IMAGES]]\n\nHasil pengujian menunjukkan sistem CPV menghasilkan energi rata-rata sebesar 150,19 Wh per hari dibandingkan panel surya konvensional tanpa konsentrator sebesar 136,67 Wh per hari. Sistem irigasi aeroponik berbasis Fuzzy Logic Controller (FLC) bekerja optimal pada interval penyiraman 80 menit. Untuk pengembangan skala lebih besar, studi ini mencatat kebutuhan minimal 2 modul CPV dengan estimasi energi harian 300,38 Wh serta estimasi biaya instalasi sebesar Rp 2.766.000,00.",
                'dokumentasi_visual_utama'  => 'images/catalog/research/agripv/main.jpg',
                'gambar_pendukung_1'        => 'images/catalog/research/agripv/support-1.jpg',
                'gambar_pendukung_2'        => 'images/catalog/research/agripv/support-2.jpg',
                'tanggal_mulai'             => '2025-07-01',
                'tanggal_selesai'           => '2025-09-01',
                'status_proyek'             => 'Selesai',
                'admin_id'                  => 1,
                'created_at'                => '2026-12-02 15:24:35',
                'updated_at'                => '2026-12-02 15:24:35',
            ],
            [
                'proyek_id'                 => 20,
                'judul_penelitian_simulasi' => 'Simulasi dan Analisis Potensi Penerapan Building Integrated Photovoltaic (BIPV) Horizontal dan Vertikal dengan Metode Net Present Value (NPV) pada Gedung Teaching Industry Learning Center (TILC) UGM',
                'penulis'                   => 'Muhammad Daffa Alzurra (Pembimbing: Dr. Eng. Tika Erna Putri, S.Si., M.Sc.)',
                'deskripsi_singkat'         => "Penelitian ini memodelkan potensi energi listrik surya untuk penerapan Building Integrated Photovoltaic (BIPV) horizontal dan vertikal pada Gedung Teaching Industry Learning Center (TILC) Sekolah Vokasi Universitas Gadjah Mada menggunakan perangkat lunak Rhinoceros dan Grasshopper dengan data iklim EnergyPlus Weather (EPW) wilayah Yogyakarta.\n\n[[RESEARCH_IMAGES]]\n\nHasil pemodelan menunjukkan potensi produksi energi tahunan tertinggi berasal dari fasad timur dan barat sekitar 320 MWh per tahun serta atap sebesar 297,40 MWh per tahun, yang mampu memenuhi lebih dari 90 persen kebutuhan energi tahunan gedung sebesar 321,77 MWh. Analisis kelayakan finansial metode Net Present Value (NPV) untuk masa operasi 30 tahun menunjukkan sistem belum layak pada tarif Rp 441 per kWh, namun layak pada tarif Rp 925 per kWh dengan skenario atap memberikan keuntungan bersih tertinggi.",
                'dokumentasi_visual_utama'  => 'images/catalog/research/bipv/main.jpg',
                'gambar_pendukung_1'        => 'images/catalog/research/bipv/support-1.jpg',
                'gambar_pendukung_2'        => 'images/catalog/research/bipv/support-2.jpg',
                'tanggal_mulai'             => '2025-07-01',
                'tanggal_selesai'           => '2025-09-01',
                'status_proyek'             => 'Selesai',
                'admin_id'                  => 1,
                'created_at'                => '2026-12-02 15:24:35',
                'updated_at'                => '2026-12-02 15:24:35',
            ],
        ];

        foreach ($records as $record) {
            DB::table('proyek_riset')->updateOrInsert(
                ['proyek_id' => $record['proyek_id']],
                $record
            );
        }
    }
}
