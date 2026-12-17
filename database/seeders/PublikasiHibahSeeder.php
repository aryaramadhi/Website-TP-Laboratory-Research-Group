<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PublikasiHibahSeeder extends Seeder
{
    public function run(): void
    {
        $records = [
            [
                'publikasi_hibah_id'   => 16,
                'jenis'                => 'Publikasi Jurnal',
                'judul_karya_hibah'    => 'Solar Power Station For High-Powered Electronics',
                'penulis'              => 'Tika Erna Putri, Suhono Suhono, Rahmadi Putra Aji, Wahyu Waskito Aji',
                'nama_jurnal_skema'    => 'Jurnal Listrik, Instrumentasi, dan Elektronika Terapan (JULIET), Vol. 5, No. 1, hal. 46',
                'tahun'                => 2024,
                'deskripsi_pencapaian' => 'Pengembangan stasiun daya surya off-grid berkapasitas 1000 hingga 3000 VA dengan empat panel surya polikristalin 100 Wp di wilayah Yogyakarta yang menghasilkan sekitar 1 kWh pada hari cerah untuk menyuplai peralatan elektronik berdaya tinggi.',
                'tautan_eksternal'     => 'https://doi.org/10.22146/juliet.v5i1.90650',
                'proyek_id'            => null,
                'admin_id'             => 1,
                'created_at'           => '2026-12-02 15:24:35',
                'updated_at'           => '2026-12-02 15:24:35',
            ],
            [
                'publikasi_hibah_id'   => 17,
                'jenis'                => 'Publikasi Jurnal',
                'judul_karya_hibah'    => 'Performance Characteristics of Bifacial Dye-Sensitized Solar Cells with a V-Shaped Low-Concentrating Light System',
                'penulis'              => 'Tika E. Putri, Fadzai L. Chawarambwa, Min-Kyu Son, Pankaj Attri, Kunihiro Kamataki, Naho Itagaki, Kazunori Koga, Masaharu Shiratani',
                'nama_jurnal_skema'    => 'ACS Applied Energy Materials, Vol. 4, Issue 12, hal. 13410-13414',
                'tahun'                => 2021,
                'deskripsi_pencapaian' => 'Kajian kinerja sel surya bifacial Dye-Sensitized Solar Cells (DSSC) dengan sistem konsentrator cahaya rendah berbentuk V yang meningkatkan rapat daya keluaran dari 4,25 mW/cm2 menjadi 6,42 mW/cm2 (cermin datar) dan 24,31 mW/cm2 (cermin cekung), stabil pada 19,07 mW/cm2 pada jarak cermin optimal 1 cm.',
                'tautan_eksternal'     => 'https://doi.org/10.1021/acsaem.1c02774',
                'proyek_id'            => null,
                'admin_id'             => 1,
                'created_at'           => '2026-12-02 15:24:35',
                'updated_at'           => '2026-12-02 15:24:35',
            ],
        ];

        foreach ($records as $record) {
            DB::table('publikasi_hibah')->updateOrInsert(
                ['publikasi_hibah_id' => $record['publikasi_hibah_id']],
                $record
            );
        }
    }
}
