<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\BeritaIsu;
use App\Models\PrestasiPencapaian;
use App\Models\ProyekRiset;
use App\Models\PublikasiHibah;
use Database\Seeders\LocalPaginationDummySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LocalPaginationDummySeederTest extends TestCase
{
    use RefreshDatabase;

    protected Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Admin::create([
            'email'        => 'admin@tplab.com',
            'password'     => Hash::make('password123'),
            'nama_lengkap' => 'Administrator Utama',
            'status_akses' => true,
        ]);
    }

    public function test_seeder_does_not_run_outside_local_environment()
    {
        $this->app['env'] = 'production';

        (new LocalPaginationDummySeeder())->run();

        $this->assertSame(0, ProyekRiset::count());
        $this->assertSame(0, PublikasiHibah::count());
        $this->assertSame(0, BeritaIsu::count());
        $this->assertSame(0, PrestasiPencapaian::count());
    }

    public function test_seeder_preserves_existing_data_targets_ten_per_catalog_and_is_idempotent()
    {
        for ($i = 1; $i <= 4; $i++) {
            ProyekRiset::create([
                'judul_penelitian_simulasi' => 'Data Utama Riset ' . $i,
                'deskripsi_singkat'         => 'Deskripsi utama ' . $i,
                'tanggal_mulai'             => '2026-01-0' . $i,
                'status_proyek'             => 'Selesai',
                'admin_id'                  => $this->admin->admin_id,
            ]);
        }

        for ($i = 1; $i <= 2; $i++) {
            PublikasiHibah::create([
                'judul_karya_hibah' => 'Data Utama Publikasi ' . $i,
                'tahun'             => 2025 + $i,
                'admin_id'          => $this->admin->admin_id,
            ]);

            BeritaIsu::create([
                'judul_berita' => 'Data Utama Berita ' . $i,
                'admin_id'     => $this->admin->admin_id,
            ]);

            PrestasiPencapaian::create([
                'nama_prestasi'   => 'Data Utama Prestasi ' . $i,
                'tahun_diperoleh' => 2025,
            ]);
        }

        $previousEnv = $this->app['env'];
        $this->app['env'] = 'local';

        try {
            $seeder = new LocalPaginationDummySeeder();
            $seeder->run();
            $seeder->run();
        } finally {
            $this->app['env'] = $previousEnv;
        }

        $this->assertSame(10, ProyekRiset::count());
        $this->assertSame(10, PublikasiHibah::count());
        $this->assertSame(10, BeritaIsu::count());
        $this->assertSame(10, PrestasiPencapaian::count());

        $this->assertDatabaseHas('proyek_riset', ['judul_penelitian_simulasi' => 'Data Utama Riset 1']);
        $this->assertDatabaseHas('publikasi_hibah', ['judul_karya_hibah' => 'Data Utama Publikasi 1']);
        $this->assertDatabaseHas('berita_isu', ['judul_berita' => 'Data Utama Berita 1']);
        $this->assertDatabaseHas('prestasi_pencapaian', ['nama_prestasi' => 'Data Utama Prestasi 1']);
    }
}
