<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use RuntimeException;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    public function test_unmatched_web_route_renders_custom_404_page_with_home_link(): void
    {
        $response = $this->get('/halaman-yang-tidak-ada');

        $response->assertStatus(404);
        $response->assertSee('Halaman Tidak Ditemukan');
        $response->assertSee('Error 404');
        $response->assertSee('Kembali ke Beranda');
        $response->assertSee('href="'.url('/').'"', false);
    }

    public function test_internal_server_error_renders_custom_500_page_with_home_link(): void
    {
        config()->set('app.debug', false);

        Route::get('/__test-internal-error', function (): void {
            throw new RuntimeException('Simulated internal failure');
        });

        $response = $this->get('/__test-internal-error');

        $response->assertStatus(500);
        $response->assertSee('Gangguan Internal Server');
        $response->assertSee('Error 500');
        $response->assertSee('Kembali ke Beranda');
        $response->assertSee('href="'.url('/').'"', false);
    }

    public function test_unmatched_api_route_still_returns_json_404(): void
    {
        $response = $this->get('/api/endpoint-yang-tidak-ada');

        $response->assertStatus(404);
        $response->assertJsonStructure(['message']);
    }

    public function test_api_internal_server_error_still_returns_json_500(): void
    {
        config()->set('app.debug', false);

        Route::get('/api/__test-internal-error', function (): void {
            throw new RuntimeException('Simulated API failure');
        });

        $response = $this->get('/api/__test-internal-error');

        $response->assertStatus(500);
        $response->assertJsonStructure(['message']);
    }

    public function test_detail_pages_include_home_link_in_error_state(): void
    {
        foreach (['/riset/999999', '/berita/999999', '/prestasi/999999'] as $path) {
            $response = $this->get($path);

            $response->assertStatus(200);
            $response->assertSee('card-error-state__actions');
            $response->assertSee('Kembali ke Beranda');
            $response->assertSee('href="'.url('/').'"', false);
        }
    }
}
