<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SiteSettingsTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsAdmin(): Admin
    {
        $admin = Admin::create([
            'email'        => 'admin@tplab.com',
            'password'     => Hash::make('password123'),
            'nama_lengkap' => 'Admin Test',
            'peran'        => 'Admin',
            'status_akses' => 1,
        ]);

        Sanctum::actingAs($admin);

        return $admin;
    }

    protected function setUp(): void
    {
        parent::setUp();
        SiteSetting::clearCache();
    }

    public function test_public_can_read_default_site_settings_without_sensitive_fields(): void
    {
        $response = $this->getJson('/api/site-settings');

        $response->assertOk()
            ->assertJsonPath('data.header.logo_url', null)
            ->assertJsonPath('data.footer.use_header_logo', true)
            ->assertJsonPath('data.footer.address', SiteSetting::DEFAULT_FOOTER_ADDRESS)
            ->assertJsonPath('data.footer.orcid_url', SiteSetting::DEFAULT_FOOTER_ORCID_URL)
            ->assertJsonPath('data.footer.sinta_url', SiteSetting::DEFAULT_FOOTER_SINTA_URL)
            ->assertJsonPath('data.hero_banners.riset.source', 'home')
            ->assertJsonPath('data.hero_banners.publikasi.source', 'home')
            ->assertJsonPath('data.hero_banners.berita.source', 'home')
            ->assertJsonPath('data.hero_banners.prestasi.source', 'home');

        $this->assertCount(5, $response->json('data.hero_slides'));
        $this->assertStringNotContainsString('password', json_encode($response->json('data')));
    }

    public function test_guest_and_non_admin_cannot_modify_site_settings(): void
    {
        $this->postJson('/api/site-settings/header', ['reset_logo' => true])->assertUnauthorized();
        $this->postJson('/api/site-settings/footer', ['description' => 'Test'])->assertUnauthorized();
        $this->postJson('/api/site-settings/hero-slider', ['slides' => []])->assertUnauthorized();
        $this->postJson('/api/site-settings/hero-banner/riset', ['source' => 'home'])->assertUnauthorized();

        $user = User::factory()->create();
        $this->actingAs($user, 'sanctum');

        $this->postJson('/api/site-settings/header', ['reset_logo' => true])->assertForbidden();
        $this->postJson('/api/site-settings/footer', ['description' => 'Test'])->assertForbidden();
        $this->postJson('/api/site-settings/hero-banner/riset', ['source' => 'home'])->assertForbidden();
    }

    public function test_admin_can_upload_and_reset_header_logo_and_rejects_malicious_svg(): void
    {
        Storage::fake('public');
        $this->actingAsAdmin();

        $badSvg = UploadedFile::fake()->createWithContent(
            'evil.svg',
            '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'
        );
        $this->post('/api/site-settings/header', ['logo' => $badSvg], ['Accept' => 'application/json'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['logo']);

        $onclickSvg = UploadedFile::fake()->createWithContent(
            'onclick.svg',
            '<svg xmlns="http://www.w3.org/2000/svg" onload="alert(1)"><rect width="10" height="10"/></svg>'
        );
        $this->post('/api/site-settings/header', ['logo' => $onclickSvg], ['Accept' => 'application/json'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['logo']);

        $png = UploadedFile::fake()->image('header-logo.png', 240, 80);
        $res = $this->post('/api/site-settings/header', ['logo' => $png], ['Accept' => 'application/json']);
        $res->assertOk();

        $logoPath = $res->json('data.header.logo_path');
        $this->assertNotNull($logoPath);
        Storage::disk('public')->assertExists($logoPath);
        $this->assertSame('/storage/' . $logoPath, $res->json('data.footer.effective_logo_url'));

        $resetRes = $this->post('/api/site-settings/header', ['reset_logo' => '1'], ['Accept' => 'application/json']);
        $resetRes->assertOk()
            ->assertJsonPath('data.header.logo_path', null)
            ->assertJsonPath('data.header.logo_url', null);
        Storage::disk('public')->assertMissing($logoPath);
    }

    public function test_admin_can_update_footer_with_custom_logo_and_validations(): void
    {
        Storage::fake('public');
        $this->actingAsAdmin();

        $this->postJson('/api/site-settings/footer', [
            'description' => 'Deskripsi valid',
            'address'     => '',
        ])->assertStatus(422)->assertJsonValidationErrors(['address']);

        $this->postJson('/api/site-settings/footer', [
            'description' => str_repeat('a', 351),
            'address'     => str_repeat('b', 251),
            'email'       => 'invalid-email',
            'orcid_url'   => 'javascript:alert(1)',
            'sinta_url'   => 'data:text/html,xss',
        ])->assertStatus(422)->assertJsonValidationErrors([
            'description',
            'address',
            'email',
            'orcid_url',
            'sinta_url',
        ]);

        $headerLogo = UploadedFile::fake()->image('h-logo.png', 200, 60);
        $headerRes = $this->post('/api/site-settings/header', ['logo' => $headerLogo], ['Accept' => 'application/json']);
        $headerRes->assertOk();

        $footerLogo = UploadedFile::fake()->image('f-logo.png', 220, 70);
        $footerRes = $this->post('/api/site-settings/footer', [
            'use_header_logo' => '0',
            'logo'            => $footerLogo,
            'description'     => 'Deskripsi baru TP Laboratory untuk riset energi surya.',
            'address'         => "Gedung TILC Sekolah Vokasi UGM\nYogyakarta",
            'email'           => 'tplab@ugm.ac.id',
            'orcid_url'       => 'https://orcid.org/0000-0001-9687-1115',
            'sinta_url'       => 'https://sinta.kemdiktisaintek.go.id/authors/profile/6670581',
        ], ['Accept' => 'application/json']);

        $footerRes->assertOk()
            ->assertJsonPath('data.footer.use_header_logo', false)
            ->assertJsonPath('data.footer.description', 'Deskripsi baru TP Laboratory untuk riset energi surya.')
            ->assertJsonPath('data.footer.address', "Gedung TILC Sekolah Vokasi UGM\nYogyakarta")
            ->assertJsonPath('data.footer.email', 'tplab@ugm.ac.id');

        $this->assertNotSame(
            $footerRes->json('data.header.logo_url'),
            $footerRes->json('data.footer.effective_logo_url')
        );
        Storage::disk('public')->assertExists($footerRes->json('data.footer.logo_path'));
    }

    public function test_hero_slider_and_hero_banner_home_fallback_and_custom_override(): void
    {
        Storage::fake('public');
        $this->actingAsAdmin();

        $slidesPayload = [];
        foreach (SiteSetting::defaultHeroSlides() as $idx => $s) {
            $slidesPayload[$idx] = [
                'title'       => $s['title'],
                'subtitle'    => $s['subtitle'],
                'description' => $s['description'],
                'reset_image' => '0',
            ];
        }

        // Oversized (> 2 MB) hero banner image and fake image rejected
        $oversizedBanner = UploadedFile::fake()->image('huge.jpg', 1280, 720)->size(2050);
        $this->post('/api/site-settings/hero-banner/riset', [
            'source' => 'custom',
            'image'  => $oversizedBanner,
        ], ['Accept' => 'application/json'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['image']);

        $fakeImage = UploadedFile::fake()->createWithContent('fake.jpg', 'not-a-real-jpeg-binary');
        $this->post('/api/site-settings/hero-banner/riset', [
            'source' => 'custom',
            'image'  => $fakeImage,
        ], ['Accept' => 'application/json'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['image']);

        // Small image rejected
        $tooSmall = UploadedFile::fake()->image('small.jpg', 300, 200);
        $slidesPayload[0]['image'] = $tooSmall;
        $this->post('/api/site-settings/hero-slider', ['slides' => $slidesPayload], ['Accept' => 'application/json'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['slides.0.image']);

        // Valid 16:9 image on Slide 1 updates Home and all pages following Home
        $homeImg1 = UploadedFile::fake()->image('home-slide-1.jpg', 1280, 720);
        $slidesPayload[0]['image'] = $homeImg1;
        $slidesPayload[0]['title'] = 'TP Laboratory Research';
        $sliderRes = $this->post('/api/site-settings/hero-slider', ['slides' => $slidesPayload], ['Accept' => 'application/json']);
        $sliderRes->assertOk()
            ->assertJsonPath('data.hero_slides.0.title', 'TP Laboratory Research');

        $homeSlide1Path = $sliderRes->json('data.hero_slides.0.image');
        $homeSlide1Url = '/storage/' . $homeSlide1Path;
        Storage::disk('public')->assertExists($homeSlide1Path);
        $this->assertSame($homeSlide1Url, $sliderRes->json('data.hero_banners.riset.effective_image_url'));
        $this->assertSame($homeSlide1Url, $sliderRes->json('data.hero_banners.publikasi.effective_image_url'));

        // Custom banner on Katalog Riset isolates riset from subsequent Home changes
        $customRiset = UploadedFile::fake()->image('riset-custom.jpg', 1280, 720);
        $bannerRes = $this->post('/api/site-settings/hero-banner/riset', [
            'source' => 'custom',
            'image'  => $customRiset,
        ], ['Accept' => 'application/json']);
        $bannerRes->assertOk()
            ->assertJsonPath('data.hero_banners.riset.source', 'custom');
        $customRisetPath = $bannerRes->json('data.hero_banners.riset.custom_image');
        Storage::disk('public')->assertExists($customRisetPath);

        // Change Home Slide 1 again: publikasi follows new Home, riset stays custom
        $homeImg2 = UploadedFile::fake()->image('home-slide-1-v2.jpg', 1280, 720);
        $slidesPayload[0]['image'] = $homeImg2;
        $sliderRes2 = $this->post('/api/site-settings/hero-slider', ['slides' => $slidesPayload], ['Accept' => 'application/json']);
        $sliderRes2->assertOk();

        $homeSlide1PathV2 = $sliderRes2->json('data.hero_slides.0.image');
        $this->assertSame('/storage/' . $homeSlide1PathV2, $sliderRes2->json('data.hero_banners.publikasi.effective_image_url'));
        $this->assertSame('/storage/' . $customRisetPath, $sliderRes2->json('data.hero_banners.riset.effective_image_url'));
        Storage::disk('public')->assertMissing($homeSlide1Path);

        // Reset riset back to Home: deletes custom file, keeps Home image intact
        $resetBanner = $this->post('/api/site-settings/hero-banner/riset', [
            'source'      => 'home',
            'reset_image' => '1',
        ], ['Accept' => 'application/json']);
        $resetBanner->assertOk()
            ->assertJsonPath('data.hero_banners.riset.source', 'home')
            ->assertJsonPath('data.hero_banners.riset.effective_image_url', '/storage/' . $homeSlide1PathV2);
        Storage::disk('public')->assertMissing($customRisetPath);
        Storage::disk('public')->assertExists($homeSlide1PathV2);
    }

    public function test_public_pages_render_three_column_footer_with_navigation_address_and_orcid_sinta(): void
    {
        foreach (['/', '/riset', '/publikasi', '/berita', '/prestasi'] as $url) {
            $res = $this->get($url);
            $res->assertOk();
            $res->assertDontSee('tel:+6285228799047', false);
            $res->assertSee('NAVIGASI', false);
            $res->assertSee('Katalog Riset', false);
            $res->assertSee('Prestasi &amp; Pencapaian', false);
            $res->assertSee('Jl. Yacaranda, Sekip Unit IV, Bulaksumur, Yogyakarta 55281', false);
            $res->assertSee('https://orcid.org/0000-0001-9687-1115', false);
            $res->assertSee('https://sinta.kemdiktisaintek.go.id/authors/profile/6670581', false);
        }
    }
}
