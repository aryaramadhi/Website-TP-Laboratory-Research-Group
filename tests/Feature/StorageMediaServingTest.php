<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\BeritaIsu;
use App\Models\MediaFile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class StorageMediaServingTest extends TestCase
{
    use RefreshDatabase;

    protected Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        $this->admin = Admin::create([
            'email' => 'admin@tplab.com',
            'password' => Hash::make('password123'),
            'nama_lengkap' => 'Administrator Utama',
            'status_akses' => true,
        ]);

        Sanctum::actingAs($this->admin, ['*']);
    }

    public function test_uploaded_news_image_is_persisted_and_served_via_storage_route(): void
    {
        $file = UploadedFile::fake()->image('uploaded-news.png', 320, 240);

        $response = $this->post('/api/berita-isu', [
            'judul_berita' => 'Berita Upload Test',
            'penulis' => 'Anin',
            'tanggal_rilis' => '2026-12-09',
            'isi_artikel_ringkas' => 'Konten berita upload.',
            'image' => $file,
        ]);

        $response->assertStatus(201);

        $berita = BeritaIsu::firstOrFail();
        $this->assertStringStartsWith('news/', $berita->gambar_pendukung);
        $this->assertEquals('/storage/' . $berita->gambar_pendukung, $berita->image_url);

        Storage::disk('public')->assertExists($berita->gambar_pendukung);
        $this->assertDatabaseHas('media_files', ['path' => $berita->gambar_pendukung]);

        // Serve from disk when present
        $serveRes = $this->get($berita->image_url);
        $serveRes->assertStatus(200);
        $this->assertStringStartsWith('image/', (string) $serveRes->headers->get('Content-Type'));

        // Simulate ephemeral disk loss or missing symlink: remove from public disk and verify DB fallback serves it
        Storage::disk('public')->delete($berita->gambar_pendukung);
        Storage::disk('public')->assertMissing($berita->gambar_pendukung);

        $fallbackServeRes = $this->get($berita->image_url);
        $fallbackServeRes->assertStatus(200);
        $this->assertStringStartsWith('image/', (string) $fallbackServeRes->headers->get('Content-Type'));
        $this->assertNotEmpty($fallbackServeRes->getContent());
    }

    public function test_updating_and_deleting_news_updates_and_cleans_media_files(): void
    {
        $firstFile = UploadedFile::fake()->image('first.jpg', 200, 200);

        $createRes = $this->post('/api/berita-isu', [
            'judul_berita' => 'Berita Awal',
            'penulis' => 'Anin',
            'image' => $firstFile,
        ]);
        $createRes->assertStatus(201);

        $berita = BeritaIsu::firstOrFail();
        $firstPath = $berita->gambar_pendukung;
        $this->assertDatabaseHas('media_files', ['path' => $firstPath]);

        $secondFile = UploadedFile::fake()->image('second.png', 240, 240);
        $updateRes = $this->post('/api/berita-isu/' . $berita->berita_id, [
            '_method' => 'PUT',
            'image' => $secondFile,
        ]);
        $updateRes->assertStatus(200);

        $berita->refresh();
        $secondPath = $berita->gambar_pendukung;
        $this->assertNotEquals($firstPath, $secondPath);
        $this->assertDatabaseMissing('media_files', ['path' => $firstPath]);
        $this->assertDatabaseHas('media_files', ['path' => $secondPath]);

        $this->get('/storage/' . $firstPath)->assertStatus(404);
        $this->get('/storage/' . $secondPath)->assertStatus(200);

        $this->delete('/api/berita-isu/' . $berita->berita_id)->assertStatus(200);
        $this->assertDatabaseMissing('media_files', ['path' => $secondPath]);
        $this->get('/storage/' . $secondPath)->assertStatus(404);
    }

    public function test_upload_auto_creates_media_files_table_when_missing(): void
    {
        Schema::dropIfExists('media_files');
        $this->assertFalse(Schema::hasTable('media_files'));

        $file = UploadedFile::fake()->image('auto-table.jpg', 200, 200);
        $response = $this->post('/api/berita-isu', [
            'judul_berita' => 'Berita Auto Table',
            'penulis' => 'Anin',
            'image' => $file,
        ]);

        $response->assertStatus(201);
        $this->assertTrue(Schema::hasTable('media_files'));

        $berita = BeritaIsu::firstOrFail();
        $this->assertNotNull(MediaFile::findByPath($berita->gambar_pendukung));

        Storage::disk('public')->delete($berita->gambar_pendukung);
        $this->get($berita->image_url)->assertStatus(200);
    }

    public function test_storage_route_blocks_path_traversal(): void
    {
        $this->get('/storage/../.env')->assertStatus(404);
        $this->get('/storage/news/../../.env')->assertStatus(404);
    }
}
