<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\BeritaIsu;
use App\Models\PrestasiPencapaian;
use App\Models\ProyekRiset;
use App\Models\PublikasiHibah;
use Illuminate\Database\Seeder;

class LocalPaginationDummySeeder extends Seeder
{
    public const DUMMY_PREFIX = 'Dummy Pengujian Pagination - ';
    public const TARGET_TOTAL = 10;

    public function run(): void
    {
        if (!app()->environment('local')) {
            $this->command?->warn('LocalPaginationDummySeeder dilewati karena APP_ENV bukan local.');
            return;
        }

        $adminId = Admin::query()->orderBy('admin_id')->value('admin_id');
        if (!$adminId) {
            $this->command?->error('Data admin tidak ditemukan. Jalankan AdminSeeder terlebih dahulu sebelum menjalankan seeder ini.');
            return;
        }

        $insertedResearch = $this->seedToTarget(
            ProyekRiset::class,
            'judul_penelitian_simulasi',
            $this->researchDefinitions($adminId)
        );

        $insertedPublications = $this->seedToTarget(
            PublikasiHibah::class,
            'judul_karya_hibah',
            $this->publicationDefinitions($adminId)
        );

        $insertedNews = $this->seedToTarget(
            BeritaIsu::class,
            'judul_berita',
            $this->newsDefinitions($adminId)
        );

        $insertedAchievements = $this->seedToTarget(
            PrestasiPencapaian::class,
            'nama_prestasi',
            $this->achievementDefinitions()
        );

        $this->command?->info(sprintf(
            'LocalPaginationDummySeeder selesai. Ditambahkan: Riset=%d, Publikasi=%d, Berita=%d, Prestasi=%d.',
            $insertedResearch,
            $insertedPublications,
            $insertedNews,
            $insertedAchievements
        ));
    }

    /**
     * @param class-string<\Illuminate\Database\Eloquent\Model> $modelClass
     * @param array<int, array<string, mixed>> $definitions
     */
    private function seedToTarget(string $modelClass, string $titleColumn, array $definitions): int
    {
        $existingRealCount = $modelClass::query()
            ->where($titleColumn, 'not like', self::DUMMY_PREFIX . '%')
            ->count();

        $targetDummyCount = max(0, self::TARGET_TOTAL - $existingRealCount);
        $selected = array_slice($definitions, 0, $targetDummyCount);
        $inserted = 0;

        foreach ($selected as $attributes) {
            $exists = $modelClass::query()
                ->where($titleColumn, $attributes[$titleColumn])
                ->exists();

            if ($exists) {
                continue;
            }

            // Use forceFill so staggered timestamps keep existing main records at the top of page 1.
            $record = new $modelClass();
            $record->forceFill($attributes);
            $record->save();
            $inserted++;
        }

        return $inserted;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function researchDefinitions(int $adminId): array
    {
        return [
            [
                'judul_penelitian_simulasi' => self::DUMMY_PREFIX . 'Riset 01: Optimasi Konsentrator Cahaya CPV pada Sistem AgriPV Aeroponik',
                'penulis'                   => 'Tim Pengujian Lokal TP Laboratory',
                'deskripsi_singkat'         => "Data simulasi pengujian pagination untuk katalog riset TP Laboratory. Kajian ini memodelkan integrasi Concentrated Photovoltaic (CPV) dengan reflektor datar dan cekung pada rak budidaya aeroponik tanaman hortikultura.\n\n[[RESEARCH_IMAGES]]\n\nPengujian skenario iradiansi harian diukur bersama konsumsi daya pompa kabut bertekanan rendah serta pengendalian jadwal penyiraman otomatis berbasis logika fuzzy agar kestabilan suhu modul surya dan kelembapan akar tetap terjaga sepanjang hari.",
                'dokumentasi_visual_utama'  => 'images/research/research-1.jpg',
                'gambar_pendukung_1'        => 'images/research/detail-thumb-1.jpg',
                'gambar_pendukung_2'        => 'images/research/detail-thumb-2.jpg',
                'tanggal_mulai'             => '2025-09-18',
                'tanggal_selesai'           => null,
                'status_proyek'             => 'Sedang Berjalan',
                'admin_id'                  => $adminId,
                'created_at'                => '2025-10-08 09:00:00',
                'updated_at'                => '2025-10-08 09:00:00',
            ],
            [
                'judul_penelitian_simulasi' => self::DUMMY_PREFIX . 'Riset 02: Pemodelan Fasad Vertikal BIPV dan Evaluasi Kelayakan Ekonomi Gedung Kampus',
                'penulis'                   => 'Tim Pengujian Lokal TP Laboratory',
                'deskripsi_singkat'         => "Data simulasi pengujian pagination untuk katalog riset TP Laboratory. Penelitian ini membandingkan konfigurasi modul Building Integrated Photovoltaic (BIPV) pada orientasi fasad timur, barat, dan permukaan atap datar menggunakan data cuaca tahunan wilayah tropis.\n\n[[RESEARCH_IMAGES]]\n\nSelain estimasi produksi energi listrik tahunan, model pengujian juga menghitung proyeksi biaya investasi, periode pengembalian modal, dan sensitivitas tarif listrik terhadap nilai bersih investasi jangka panjang.",
                'dokumentasi_visual_utama'  => 'images/research/research-2.jpg',
                'gambar_pendukung_1'        => 'images/research/detail-thumb-1.jpg',
                'gambar_pendukung_2'        => 'images/research/detail-thumb-2.jpg',
                'tanggal_mulai'             => '2025-08-12',
                'tanggal_selesai'           => '2025-10-01',
                'status_proyek'             => 'Selesai',
                'admin_id'                  => $adminId,
                'created_at'                => '2025-10-07 09:00:00',
                'updated_at'                => '2025-10-07 09:00:00',
            ],
            [
                'judul_penelitian_simulasi' => self::DUMMY_PREFIX . 'Riset 03: Pendinginan Pasif Modul Panel Surya Menggunakan Transpirasi Vegetasi AgriPV',
                'penulis'                   => 'Tim Pengujian Lokal TP Laboratory',
                'deskripsi_singkat'         => 'Data simulasi pengujian pagination. Eksperimen ini memantau perbedaan suhu permukaan belakang panel surya yang terpasang di atas lahan vegetasi hortikultura dibandingkan instalasi di atas permukaan perkerasan beton pada jam puncak radiasi matahari.',
                'dokumentasi_visual_utama'  => 'images/research/detail-featured.jpg',
                'gambar_pendukung_1'        => null,
                'gambar_pendukung_2'        => null,
                'tanggal_mulai'             => '2025-07-20',
                'tanggal_selesai'           => null,
                'status_proyek'             => 'Sedang Berjalan',
                'admin_id'                  => $adminId,
                'created_at'                => '2025-10-06 09:00:00',
                'updated_at'                => '2025-10-06 09:00:00',
            ],
            [
                'judul_penelitian_simulasi' => self::DUMMY_PREFIX . 'Riset 04: Pemetaan Dampak Bayangan Dinamis Vegetasi dan Hotspot pada Array Fotovoltaik',
                'penulis'                   => 'Tim Pengujian Lokal TP Laboratory',
                'deskripsi_singkat'         => "Data simulasi pengujian pagination. Studi ini mengevaluasi penurunan arus dan tegangan keluaran akibat bayangan parsial dedaunan yang bergerak tertiup angin pada rangkaian seri maupun paralel modul fotovoltaik skala laboratorium.\n\nPengamatan kurva daya dilakukan untuk merancang skema bypass diode dan perangkat peraga pembelajaran energi terbarukan bagi mahasiswa teknik elektro terapan.",
                'dokumentasi_visual_utama'  => 'images/home/research-1.jpg',
                'gambar_pendukung_1'        => 'images/research/detail-thumb-1.jpg',
                'gambar_pendukung_2'        => 'images/research/detail-thumb-2.jpg',
                'tanggal_mulai'             => '2025-06-15',
                'tanggal_selesai'           => '2025-09-25',
                'status_proyek'             => 'Selesai',
                'admin_id'                  => $adminId,
                'created_at'                => '2025-10-05 09:00:00',
                'updated_at'                => '2025-10-05 09:00:00',
            ],
            [
                'judul_penelitian_simulasi' => self::DUMMY_PREFIX . 'Riset 05: Sistem Pemantauan IoT Berdaya Rendah untuk Irigasi Aeroponik Tenaga Surya',
                'penulis'                   => 'Tim Pengujian Lokal TP Laboratory',
                'deskripsi_singkat'         => 'Data simulasi pengujian pagination. Perancangan node sensor suhu, kelembapan media, dan debit nutrisi berbasis mikrokontroler hemat daya yang ditenagai panel surya kecil dengan skema penjadwalan tidur adaptif untuk menjaga ketahanan baterai saat cuaca mendung.',
                'dokumentasi_visual_utama'  => 'images/home/research-2.jpg',
                'gambar_pendukung_1'        => null,
                'gambar_pendukung_2'        => null,
                'tanggal_mulai'             => '2025-05-10',
                'tanggal_selesai'           => null,
                'status_proyek'             => 'Sedang Berjalan',
                'admin_id'                  => $adminId,
                'created_at'                => '2025-10-04 09:00:00',
                'updated_at'                => '2025-10-04 09:00:00',
            ],
            [
                'judul_penelitian_simulasi' => self::DUMMY_PREFIX . 'Riset 06: Karakterisasi Beban Puncak Inverter pada Solar Power Station Off-Grid',
                'penulis'                   => 'Tim Pengujian Lokal TP Laboratory',
                'deskripsi_singkat'         => "Data simulasi pengujian pagination. Pengujian ini mengukur efisiensi konversi inverter gelombang sinus murni dan profil arus awal baterai ketika menyuplai perangkat elektronik rumah tangga berdaya tinggi secara mandiri di luar jaringan PLN.\n\n[[RESEARCH_IMAGES]]\n\nData pengujian digunakan untuk menyusun panduan kapasitas minimal modul surya polikristalin, ukuran bank baterai, serta skenario manajemen beban harian yang aman.",
                'dokumentasi_visual_utama'  => 'images/research/research-1.jpg',
                'gambar_pendukung_1'        => 'images/research/detail-thumb-1.jpg',
                'gambar_pendukung_2'        => 'images/research/detail-thumb-2.jpg',
                'tanggal_mulai'             => '2025-04-03',
                'tanggal_selesai'           => '2025-08-30',
                'status_proyek'             => 'Selesai',
                'admin_id'                  => $adminId,
                'created_at'                => '2025-10-03 09:00:00',
                'updated_at'                => '2025-10-03 09:00:00',
            ],
            [
                'judul_penelitian_simulasi' => self::DUMMY_PREFIX . 'Riset 07: Evaluasi Sudut Kemiringan Reflektor V-Shaped untuk Modul Bifacial Skala Mini',
                'penulis'                   => 'Tim Pengujian Lokal TP Laboratory',
                'deskripsi_singkat'         => 'Data simulasi pengujian pagination. Pengukuran intensitas pantulan cahaya pada variasi sudut reflektor dan jarak permukaan cermin untuk meningkatkan perolehan daya pada sel surya bifacial tanpa memicu kenaikan temperatur berlebih.',
                'dokumentasi_visual_utama'  => 'images/research/research-2.jpg',
                'gambar_pendukung_1'        => null,
                'gambar_pendukung_2'        => null,
                'tanggal_mulai'             => '2025-03-14',
                'tanggal_selesai'           => '2025-07-19',
                'status_proyek'             => 'Selesai',
                'admin_id'                  => $adminId,
                'created_at'                => '2025-10-02 09:00:00',
                'updated_at'                => '2025-10-02 09:00:00',
            ],
            [
                'judul_penelitian_simulasi' => self::DUMMY_PREFIX . 'Riset 08: Integrasi Pemanenan Air Hujan pada Struktur Mounting Elevated AgriPV',
                'penulis'                   => 'Tim Pengujian Lokal TP Laboratory',
                'deskripsi_singkat'         => 'Data simulasi pengujian pagination. Perancangan talang pengarah air hujan di tepi bawah modul panel surya miring untuk memasok tangki cadangan air irigasi tanaman sekaligus mengurangi limpasan erosi di lahan pertanian terpadu.',
                'dokumentasi_visual_utama'  => 'images/research/detail-featured.jpg',
                'gambar_pendukung_1'        => null,
                'gambar_pendukung_2'        => null,
                'tanggal_mulai'             => '2025-02-05',
                'tanggal_selesai'           => null,
                'status_proyek'             => 'Sedang Berjalan',
                'admin_id'                  => $adminId,
                'created_at'                => '2025-10-01 09:00:00',
                'updated_at'                => '2025-10-01 09:00:00',
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function publicationDefinitions(int $adminId): array
    {
        return [
            [
                'jenis'                => 'Publikasi Simulasi (Pengujian)',
                'judul_karya_hibah'    => self::DUMMY_PREFIX . 'Publikasi Simulasi 01: Evaluasi Kinerja Sistem Mounting AgriPV di Iklim Tropis',
                'penulis'              => 'Tim Pengujian Lokal TP Laboratory',
                'nama_jurnal_skema'    => 'Simulasi Katalog Internal TP Laboratory (Data Pengujian)',
                'tahun'                => 2025,
                'deskripsi_pencapaian' => 'Entri publikasi simulasi untuk pengujian pagination katalog Publikasi. Bukan sitasi jurnal ilmiah nyata.',
                'tautan_eksternal'     => null,
                'proyek_id'            => null,
                'admin_id'             => $adminId,
                'created_at'           => '2025-10-08 09:00:00',
                'updated_at'           => '2025-10-08 09:00:00',
            ],
            [
                'jenis'                => 'Publikasi Simulasi (Pengujian)',
                'judul_karya_hibah'    => self::DUMMY_PREFIX . 'Publikasi Simulasi 02: Analisis Potensi BIPV Fasad Vertikal pada Bangunan Pendidikan',
                'penulis'              => 'Tim Pengujian Lokal TP Laboratory',
                'nama_jurnal_skema'    => 'Simulasi Katalog Internal TP Laboratory (Data Pengujian)',
                'tahun'                => 2025,
                'deskripsi_pencapaian' => 'Entri publikasi simulasi untuk pengujian pagination katalog Publikasi. Bukan sitasi jurnal ilmiah nyata.',
                'tautan_eksternal'     => null,
                'proyek_id'            => null,
                'admin_id'             => $adminId,
                'created_at'           => '2025-10-07 09:00:00',
                'updated_at'           => '2025-10-07 09:00:00',
            ],
            [
                'jenis'                => 'Publikasi Simulasi (Pengujian)',
                'judul_karya_hibah'    => self::DUMMY_PREFIX . 'Publikasi Simulasi 03: Kendali Irigasi Aeroponik Berbasis Logika Fuzzy dan IoT',
                'penulis'              => 'Tim Pengujian Lokal TP Laboratory',
                'nama_jurnal_skema'    => 'Simulasi Katalog Internal TP Laboratory (Data Pengujian)',
                'tahun'                => 2025,
                'deskripsi_pencapaian' => 'Entri publikasi simulasi untuk pengujian pagination katalog Publikasi. Bukan sitasi jurnal ilmiah nyata.',
                'tautan_eksternal'     => null,
                'proyek_id'            => null,
                'admin_id'             => $adminId,
                'created_at'           => '2025-10-06 09:00:00',
                'updated_at'           => '2025-10-06 09:00:00',
            ],
            [
                'jenis'                => 'Publikasi Simulasi (Pengujian)',
                'judul_karya_hibah'    => self::DUMMY_PREFIX . 'Publikasi Simulasi 04: Pengaruh Bayangan Parsial Vegetasi terhadap Kurva Daya Modul PV',
                'penulis'              => 'Tim Pengujian Lokal TP Laboratory',
                'nama_jurnal_skema'    => 'Simulasi Katalog Internal TP Laboratory (Data Pengujian)',
                'tahun'                => 2024,
                'deskripsi_pencapaian' => 'Entri publikasi simulasi untuk pengujian pagination katalog Publikasi. Bukan sitasi jurnal ilmiah nyata.',
                'tautan_eksternal'     => null,
                'proyek_id'            => null,
                'admin_id'             => $adminId,
                'created_at'           => '2025-10-05 09:00:00',
                'updated_at'           => '2025-10-05 09:00:00',
            ],
            [
                'jenis'                => 'Publikasi Simulasi (Pengujian)',
                'judul_karya_hibah'    => self::DUMMY_PREFIX . 'Publikasi Simulasi 05: Perancangan Reflektor Cahaya Rendah pada Modul Surya Polikristalin',
                'penulis'              => 'Tim Pengujian Lokal TP Laboratory',
                'nama_jurnal_skema'    => 'Simulasi Katalog Internal TP Laboratory (Data Pengujian)',
                'tahun'                => 2024,
                'deskripsi_pencapaian' => 'Entri publikasi simulasi untuk pengujian pagination katalog Publikasi. Bukan sitasi jurnal ilmiah nyata.',
                'tautan_eksternal'     => null,
                'proyek_id'            => null,
                'admin_id'             => $adminId,
                'created_at'           => '2025-10-04 09:00:00',
                'updated_at'           => '2025-10-04 09:00:00',
            ],
            [
                'jenis'                => 'Publikasi Simulasi (Pengujian)',
                'judul_karya_hibah'    => self::DUMMY_PREFIX . 'Publikasi Simulasi 06: Manajemen Energi Baterai untuk Stasiun Daya Surya Off-Grid',
                'penulis'              => 'Tim Pengujian Lokal TP Laboratory',
                'nama_jurnal_skema'    => 'Simulasi Katalog Internal TP Laboratory (Data Pengujian)',
                'tahun'                => 2024,
                'deskripsi_pencapaian' => 'Entri publikasi simulasi untuk pengujian pagination katalog Publikasi. Bukan sitasi jurnal ilmiah nyata.',
                'tautan_eksternal'     => null,
                'proyek_id'            => null,
                'admin_id'             => $adminId,
                'created_at'           => '2025-10-03 09:00:00',
                'updated_at'           => '2025-10-03 09:00:00',
            ],
            [
                'jenis'                => 'Publikasi Simulasi (Pengujian)',
                'judul_karya_hibah'    => self::DUMMY_PREFIX . 'Publikasi Simulasi 07: Pemantauan Mikroklimat Tanaman di Bawah Naungan Panel Surya',
                'penulis'              => 'Tim Pengujian Lokal TP Laboratory',
                'nama_jurnal_skema'    => 'Simulasi Katalog Internal TP Laboratory (Data Pengujian)',
                'tahun'                => 2023,
                'deskripsi_pencapaian' => 'Entri publikasi simulasi untuk pengujian pagination katalog Publikasi. Bukan sitasi jurnal ilmiah nyata.',
                'tautan_eksternal'     => null,
                'proyek_id'            => null,
                'admin_id'             => $adminId,
                'created_at'           => '2025-10-02 09:00:00',
                'updated_at'           => '2025-10-02 09:00:00',
            ],
            [
                'jenis'                => 'Publikasi Simulasi (Pengujian)',
                'judul_karya_hibah'    => self::DUMMY_PREFIX . 'Publikasi Simulasi 08: Modul Praktikum Karakterisasi Sel Surya dan Konsentrator Optik',
                'penulis'              => 'Tim Pengujian Lokal TP Laboratory',
                'nama_jurnal_skema'    => 'Simulasi Katalog Internal TP Laboratory (Data Pengujian)',
                'tahun'                => 2023,
                'deskripsi_pencapaian' => 'Entri publikasi simulasi untuk pengujian pagination katalog Publikasi. Bukan sitasi jurnal ilmiah nyata.',
                'tautan_eksternal'     => null,
                'proyek_id'            => null,
                'admin_id'             => $adminId,
                'created_at'           => '2025-10-01 09:00:00',
                'updated_at'           => '2025-10-01 09:00:00',
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function newsDefinitions(int $adminId): array
    {
        return [
            [
                'judul_berita'        => self::DUMMY_PREFIX . 'Berita 01: Simulasi Pengujian Lapangan Struktur Mounting AgriPV Berbasis Pendinginan Pasif',
                'penulis'             => 'Tim Pengujian Lokal TP Laboratory',
                'tanggal_rilis'       => '2025-10-08',
                'isi_artikel_ringkas' => "Artikel simulasi pengujian pagination untuk halaman Katalog Berita TP Laboratory. Kegiatan uji coba pemasangan struktur mounting elevated AgriPV dilaksanakan untuk memeriksa kestabilan mekanis, sudut kemiringan modul fotovoltaik, dan ruang tumbuh tanaman hortikultura di bawah panel surya.\n\n[[NEWS_IMAGES]]\n\nSelain pengukuran suhu modul secara berkala menggunakan sensor digital, tim pengujian juga mencatat tingkat kelembapan tanah serta efektivitas distribusi cahaya tersaring pada berbagai waktu pengamatan dari pagi hingga sore hari.",
                'gambar_pendukung'    => 'images/news/news-1.jpg',
                'gambar_pendukung_1'  => 'images/news/detail-thumb-1.jpg',
                'gambar_pendukung_2'  => 'images/news/detail-thumb-2.jpg',
                'topik_utama'         => 'AgriPV (Simulasi)',
                'admin_id'            => $adminId,
                'created_at'          => '2025-10-08 09:00:00',
                'updated_at'          => '2025-10-08 09:00:00',
            ],
            [
                'judul_berita'        => self::DUMMY_PREFIX . 'Berita 02: Evaluasi Model 3D Potensi BIPV Atap dan Fasad Gedung Pendidikan',
                'penulis'             => 'Tim Pengujian Lokal TP Laboratory',
                'tanggal_rilis'       => '2025-10-07',
                'isi_artikel_ringkas' => "Artikel simulasi pengujian pagination untuk halaman Katalog Berita TP Laboratory. Diskusi teknis kelompok riset membahas integrasi model tiga dimensi bangunan dengan peta radiasi surya lokal untuk menilai area fasad vertikal dan atap yang paling potensial dipasang modul BIPV.\n\n[[NEWS_IMAGES]]\n\nHasil diskusi menyoroti pentingnya keselarasan antara estetika arsitektur, kompatibilitas sistem kelistrikan gedung, serta perhitungan efisiensi jangka panjang sebelum tahap implementasi fisik dilakukan.",
                'gambar_pendukung'    => 'images/news/news-2.jpg',
                'gambar_pendukung_1'  => 'images/news/detail-thumb-1.jpg',
                'gambar_pendukung_2'  => 'images/news/detail-thumb-2.jpg',
                'topik_utama'         => 'BIPV (Simulasi)',
                'admin_id'            => $adminId,
                'created_at'          => '2025-10-07 09:00:00',
                'updated_at'          => '2025-10-07 09:00:00',
            ],
            [
                'judul_berita'        => self::DUMMY_PREFIX . 'Berita 03: Kalibrasi Sensor Iradiansi dan Suhu Permukaan Modul Surya di Laboratorium',
                'penulis'             => 'Tim Pengujian Lokal TP Laboratory',
                'tanggal_rilis'       => '2025-10-06',
                'isi_artikel_ringkas' => 'Artikel simulasi pengujian pagination. Proses kalibrasi sensor iradiansi matahari, termokopel permukaan modul, dan alat ukur arus DC dilakukan secara rutin guna memastikan akurasi pencatatan data eksperimen fotovoltaik sepanjang semester berjalan.',
                'gambar_pendukung'    => 'images/news/detail-featured.jpg',
                'gambar_pendukung_1'  => null,
                'gambar_pendukung_2'  => null,
                'topik_utama'         => 'Laboratorium (Simulasi)',
                'admin_id'            => $adminId,
                'created_at'          => '2025-10-06 09:00:00',
                'updated_at'          => '2025-10-06 09:00:00',
            ],
            [
                'judul_berita'        => self::DUMMY_PREFIX . 'Berita 04: Pengujian Node Sensor IoT Berdaya Surya untuk Irigasi Aeroponik',
                'penulis'             => 'Tim Pengujian Lokal TP Laboratory',
                'tanggal_rilis'       => '2025-10-05',
                'isi_artikel_ringkas' => "Artikel simulasi pengujian pagination. Uji ketahanan perangkat pemantau irigasi aeroponik berbasis IoT menargetkan keandalan pengiriman data kelembapan ruang akar, tegangan baterai, dan status pompa kabut melalui jaringan lokal.\n\nSkema pengendalian otomatis dirancang agar sistem tetap bekerja stabil ketika intensitas matahari menurun pada musim hujan.",
                'gambar_pendukung'    => 'images/home/news-1.jpg',
                'gambar_pendukung_1'  => 'images/news/detail-thumb-1.jpg',
                'gambar_pendukung_2'  => 'images/news/detail-thumb-2.jpg',
                'topik_utama'         => 'IoT & Aeroponik (Simulasi)',
                'admin_id'            => $adminId,
                'created_at'          => '2025-10-05 09:00:00',
                'updated_at'          => '2025-10-05 09:00:00',
            ],
            [
                'judul_berita'        => self::DUMMY_PREFIX . 'Berita 05: Kajian Awal Penggunaan Reflektor Cermin Datar pada Panel Surya Skala Mini',
                'penulis'             => 'Tim Pengujian Lokal TP Laboratory',
                'tanggal_rilis'       => '2025-10-04',
                'isi_artikel_ringkas' => 'Artikel simulasi pengujian pagination. Pengamatan variasi sudut reflektor cermin datar bertujuan membandingkan peningkatan daya keluaran sesaat dengan kenaikan suhu operasional panel surya di lingkungan uji terbuka.',
                'gambar_pendukung'    => 'images/home/news-2.jpg',
                'gambar_pendukung_1'  => null,
                'gambar_pendukung_2'  => null,
                'topik_utama'         => 'CPV (Simulasi)',
                'admin_id'            => $adminId,
                'created_at'          => '2025-10-04 09:00:00',
                'updated_at'          => '2025-10-04 09:00:00',
            ],
            [
                'judul_berita'        => self::DUMMY_PREFIX . 'Berita 06: Sosialisasi Perangkat Peraga Dampak Shading Vegetasi pada Panel Surya',
                'penulis'             => 'Tim Pengujian Lokal TP Laboratory',
                'tanggal_rilis'       => '2025-10-03',
                'isi_artikel_ringkas' => "Artikel simulasi pengujian pagination. Perangkat peraga edukasi fotovoltaik dikembangkan untuk memperlihatkan secara langsung perubahan kurva arus dan tegangan ketika sebagian sel surya tertutup bayangan daun maupun batang.\n\n[[NEWS_IMAGES]]\n\nMelalui demonstrasi visual ini, mahasiswa dapat memahami pentingnya penempatan lokasi instalasi PLTS yang bebas hambatan bayangan serta peran dioda pengaman pada rangkaian modul.",
                'gambar_pendukung'    => 'images/news/news-1.jpg',
                'gambar_pendukung_1'  => 'images/news/detail-thumb-1.jpg',
                'gambar_pendukung_2'  => 'images/news/detail-thumb-2.jpg',
                'topik_utama'         => 'Edukasi Energi (Simulasi)',
                'admin_id'            => $adminId,
                'created_at'          => '2025-10-03 09:00:00',
                'updated_at'          => '2025-10-03 09:00:00',
            ],
            [
                'judul_berita'        => self::DUMMY_PREFIX . 'Berita 07: Pemeriksaan Kinerja Lampu Jalan Tenaga Surya pada Skenario Pengabdian Masyarakat',
                'penulis'             => 'Tim Pengujian Lokal TP Laboratory',
                'tanggal_rilis'       => '2025-10-02',
                'isi_artikel_ringkas' => 'Artikel simulasi pengujian pagination. Evaluasi berkala terhadap kapasitas pengisian baterai, kecerahan lampu LED DC, dan ketahanan kontroler pengisian dilakukan sebagai bagian dari dokumentasi perawatan sistem penerangan tenaga surya mandiri.',
                'gambar_pendukung'    => 'images/news/news-2.jpg',
                'gambar_pendukung_1'  => null,
                'gambar_pendukung_2'  => null,
                'topik_utama'         => 'Pengabdian (Simulasi)',
                'admin_id'            => $adminId,
                'created_at'          => '2025-10-02 09:00:00',
                'updated_at'          => '2025-10-02 09:00:00',
            ],
            [
                'judul_berita'        => self::DUMMY_PREFIX . 'Berita 08: Persiapan Pengujian Beban Rumah Tangga pada Prototipe Solar Power Station',
                'penulis'             => 'Tim Pengujian Lokal TP Laboratory',
                'tanggal_rilis'       => '2025-10-01',
                'isi_artikel_ringkas' => 'Artikel simulasi pengujian pagination. Skenario uji coba pengoperasian peralatan dapur listrik pada stasiun daya surya off-grid disiapkan untuk memetakan profil konsumsi watt-jam harian serta kestabilan tegangan keluaran AC.',
                'gambar_pendukung'    => 'images/news/detail-featured.jpg',
                'gambar_pendukung_1'  => null,
                'gambar_pendukung_2'  => null,
                'topik_utama'         => 'PLTS Off-Grid (Simulasi)',
                'admin_id'            => $adminId,
                'created_at'          => '2025-10-01 09:00:00',
                'updated_at'          => '2025-10-01 09:00:00',
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function achievementDefinitions(): array
    {
        return [
            [
                'nama_prestasi'      => self::DUMMY_PREFIX . 'Prestasi 01: Simulasi Pengujian Prototipe AgriPV Berbasis CPV',
                'penulis'            => 'Tim Pengujian Lokal TP Laboratory',
                'gambar_utama'       => 'images/home/achievement-1.jpg',
                'penyelenggara'      => 'Simulasi Pengujian Lokal TP Laboratory',
                'tingkat'            => 'Pengujian Lokal',
                'tahun_diperoleh'    => 2025,
                'deskripsi'          => "Data dummy pengujian pagination untuk katalog Prestasi & Pencapaian (bukan klaim penghargaan nyata). Entri ini memverifikasi tampilan kartu grid 3 kolom, pemotongan deskripsi 3 baris, serta navigasi menuju halaman detail lengkap.\n\n[[ACHIEVEMENT_IMAGES]]\n\nPada halaman detail, seluruh paragraf penjelasan simulasi prototipe AgriPV dan galeri dua gambar pendukung harus tampil utuh tanpa terpotong.",
                'dokumentasi_bukti'  => null,
                'gambar_pendukung_1' => 'images/achievements/detail-thumb-1.jpg',
                'gambar_pendukung_2' => 'images/achievements/detail-thumb-2.jpg',
                'proyek_id'          => null,
                'created_at'         => '2025-10-08 09:00:00',
                'updated_at'         => '2025-10-08 09:00:00',
            ],
            [
                'nama_prestasi'      => self::DUMMY_PREFIX . 'Prestasi 02: Simulasi Verifikasi Desain BIPV Gedung Kampus',
                'penulis'            => 'Tim Pengujian Lokal TP Laboratory',
                'gambar_utama'       => 'images/home/achievement-2.jpg',
                'penyelenggara'      => 'Simulasi Pengujian Lokal TP Laboratory',
                'tingkat'            => 'Pengujian Lokal',
                'tahun_diperoleh'    => 2025,
                'deskripsi'          => "Data dummy pengujian pagination untuk katalog Prestasi & Pencapaian (bukan klaim penghargaan nyata). Digunakan untuk memverifikasi konsistensi tinggi kartu dan lencana tahun pada grid prestasi.\n\nKonten simulasi ini mengilustrasikan ringkasan evaluasi fasad fotovoltaik terintegrasi bangunan dan analisis potensi energi tahunan.",
                'dokumentasi_bukti'  => null,
                'gambar_pendukung_1' => 'images/achievements/detail-thumb-1.jpg',
                'gambar_pendukung_2' => 'images/achievements/detail-thumb-2.jpg',
                'proyek_id'          => null,
                'created_at'         => '2025-10-07 09:00:00',
                'updated_at'         => '2025-10-07 09:00:00',
            ],
            [
                'nama_prestasi'      => self::DUMMY_PREFIX . 'Prestasi 03: Simulasi Capaian Monitoring IoT Aeroponik',
                'penulis'            => 'Tim Pengujian Lokal TP Laboratory',
                'gambar_utama'       => 'images/achievements/award.jpg',
                'penyelenggara'      => 'Simulasi Pengujian Lokal TP Laboratory',
                'tingkat'            => 'Pengujian Lokal',
                'tahun_diperoleh'    => 2025,
                'deskripsi'          => 'Data dummy pengujian pagination (bukan penghargaan nyata). Mensimulasikan pencapaian uji coba node sensor irigasi aeroponik berdaya panel surya pada katalog prestasi.',
                'dokumentasi_bukti'  => null,
                'gambar_pendukung_1' => null,
                'gambar_pendukung_2' => null,
                'proyek_id'          => null,
                'created_at'         => '2025-10-06 09:00:00',
                'updated_at'         => '2025-10-06 09:00:00',
            ],
            [
                'nama_prestasi'      => self::DUMMY_PREFIX . 'Prestasi 04: Simulasi Uji Reflektor Cahaya Rendah PV',
                'penulis'            => 'Tim Pengujian Lokal TP Laboratory',
                'gambar_utama'       => 'images/achievements/detail-featured.jpg',
                'penyelenggara'      => 'Simulasi Pengujian Lokal TP Laboratory',
                'tingkat'            => 'Pengujian Lokal',
                'tahun_diperoleh'    => 2025,
                'deskripsi'          => 'Data dummy pengujian pagination (bukan penghargaan nyata). Menguji penataan kartu ke-6 pada halaman pertama katalog prestasi dengan batas 6 item per halaman.',
                'dokumentasi_bukti'  => null,
                'gambar_pendukung_1' => null,
                'gambar_pendukung_2' => null,
                'proyek_id'          => null,
                'created_at'         => '2025-10-05 09:00:00',
                'updated_at'         => '2025-10-05 09:00:00',
            ],
            [
                'nama_prestasi'      => self::DUMMY_PREFIX . 'Prestasi 05: Simulasi Perangkat Peraga Shading Panel Surya',
                'penulis'            => 'Tim Pengujian Lokal TP Laboratory',
                'gambar_utama'       => 'images/home/achievement-1.jpg',
                'penyelenggara'      => 'Simulasi Pengujian Lokal TP Laboratory',
                'tingkat'            => 'Pengujian Lokal',
                'tahun_diperoleh'    => 2024,
                'deskripsi'          => "Data dummy pengujian pagination halaman kedua (bukan penghargaan nyata). Memastikan perpindahan ke ?page=2 menampilkan sisa 4 kartu prestasi secara rapi dan responsif.\n\n[[ACHIEVEMENT_IMAGES]]\n\nHalaman detail memuat deskripsi simulasi lengkap perangkat peraga bayangan vegetasi untuk pembelajaran energi terbarukan.",
                'dokumentasi_bukti'  => null,
                'gambar_pendukung_1' => 'images/achievements/detail-thumb-1.jpg',
                'gambar_pendukung_2' => 'images/achievements/detail-thumb-2.jpg',
                'proyek_id'          => null,
                'created_at'         => '2025-10-04 09:00:00',
                'updated_at'         => '2025-10-04 09:00:00',
            ],
            [
                'nama_prestasi'      => self::DUMMY_PREFIX . 'Prestasi 06: Simulasi Uji Stasiun Daya Surya Off-Grid',
                'penulis'            => 'Tim Pengujian Lokal TP Laboratory',
                'gambar_utama'       => 'images/home/achievement-2.jpg',
                'penyelenggara'      => 'Simulasi Pengujian Lokal TP Laboratory',
                'tingkat'            => 'Pengujian Lokal',
                'tahun_diperoleh'    => 2024,
                'deskripsi'          => 'Data dummy pengujian pagination halaman kedua (bukan penghargaan nyata). Mensimulasikan dokumentasi uji kestabilan suplai daya inverter pada beban elektronik rumah tangga.',
                'dokumentasi_bukti'  => null,
                'gambar_pendukung_1' => null,
                'gambar_pendukung_2' => null,
                'proyek_id'          => null,
                'created_at'         => '2025-10-03 09:00:00',
                'updated_at'         => '2025-10-03 09:00:00',
            ],
            [
                'nama_prestasi'      => self::DUMMY_PREFIX . 'Prestasi 07: Simulasi Evaluasi Lampu Jalan Tenaga Surya',
                'penulis'            => 'Tim Pengujian Lokal TP Laboratory',
                'gambar_utama'       => 'images/achievements/award.jpg',
                'penyelenggara'      => 'Simulasi Pengujian Lokal TP Laboratory',
                'tingkat'            => 'Pengujian Lokal',
                'tahun_diperoleh'    => 2024,
                'deskripsi'          => 'Data dummy pengujian pagination halaman kedua (bukan penghargaan nyata). Mensimulasikan pencatatan performa operasional lampu jalan energi surya mandiri.',
                'dokumentasi_bukti'  => null,
                'gambar_pendukung_1' => null,
                'gambar_pendukung_2' => null,
                'proyek_id'          => null,
                'created_at'         => '2025-10-02 09:00:00',
                'updated_at'         => '2025-10-02 09:00:00',
            ],
            [
                'nama_prestasi'      => self::DUMMY_PREFIX . 'Prestasi 08: Simulasi Integrasi Pendinginan Termal Modul PV',
                'penulis'            => 'Tim Pengujian Lokal TP Laboratory',
                'gambar_utama'       => 'images/achievements/detail-featured.jpg',
                'penyelenggara'      => 'Simulasi Pengujian Lokal TP Laboratory',
                'tingkat'            => 'Pengujian Lokal',
                'tahun_diperoleh'    => 2024,
                'deskripsi'          => 'Data dummy pengujian pagination halaman kedua (bukan penghargaan nyata). Melengkapi tepat 10 data uji pada katalog Prestasi & Pencapaian untuk memvalidasi tombol sebelumnya dan berikutnya.',
                'dokumentasi_bukti'  => null,
                'gambar_pendukung_1' => null,
                'gambar_pendukung_2' => null,
                'proyek_id'          => null,
                'created_at'         => '2025-10-01 09:00:00',
                'updated_at'         => '2025-10-01 09:00:00',
            ],
        ];
    }
}
