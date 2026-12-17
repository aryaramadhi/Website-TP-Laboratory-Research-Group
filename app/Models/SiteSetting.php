<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class SiteSetting extends Model
{
    protected $table = 'site_settings';

    protected $fillable = [
        'key',
        'value',
    ];

    /** @var array<string, mixed>|null */
    private static ?array $cachedStructured = null;

    public const BANNER_PAGES = ['riset', 'publikasi', 'berita', 'prestasi'];

    public const BANNER_SOURCE_LABELS = [
        'riset'     => 'Slide Katalog Riset pada Home',
        'publikasi' => 'Slide Publikasi pada Home',
        'berita'    => 'Slide Berita pada Home',
        'prestasi'  => 'Slide Prestasi pada Home',
    ];

    public const DEFAULT_FOOTER_DESCRIPTION = 'TP Laboratory adalah kelompok riset terapan di bidang energi terbarukan (fokus pada teknologi Building-Integrated Photovoltaics / BIPV dan panel surya) di bawah bimbingan Dr.Eng. Tika Erna Putri.';

    public const DEFAULT_FOOTER_ADDRESS = "Departemen Teknik Elektro dan Informatika (DTEDI), Sekolah Vokasi UGM\nJl. Yacaranda, Sekip Unit IV, Bulaksumur, Yogyakarta 55281";

    public const DEFAULT_FOOTER_EMAIL = 'tika.erna.p@mail.ugm.ac.id';

    public const DEFAULT_FOOTER_ORCID_URL = 'https://orcid.org/0000-0001-9687-1115';

    public const DEFAULT_FOOTER_SINTA_URL = 'https://sinta.kemdiktisaintek.go.id/authors/profile/6670581';

    /**
     * @return list<array<string, mixed>>
     */
    public static function defaultHeroSlides(): array
    {
        return [
            [
                'index'         => 0,
                'key'           => 'home',
                'label'         => 'Beranda',
                'default_image' => 'images/home/hero-bg.jpg',
                'image'         => 'images/home/hero-bg.jpg',
                'subtitle'      => 'Selamat Datang di',
                'title'         => 'TP Laboratory',
                'description'   => '',
                'cta'           => null,
                'cta_url'       => null,
            ],
            [
                'index'         => 1,
                'key'           => 'riset',
                'label'         => 'Katalog Riset',
                'default_image' => 'images/research/hero-bg.jpg',
                'image'         => 'images/research/hero-bg.jpg',
                'subtitle'      => '',
                'title'         => 'Katalog Riset',
                'description'   => 'Telusuri penelitian yang sedang dan telah diselesaikan oleh grup kami.',
                'cta'           => 'Kunjungi Katalog Riset',
                'cta_url'       => '/riset',
            ],
            [
                'index'         => 2,
                'key'           => 'publikasi',
                'label'         => 'Publikasi',
                'default_image' => 'images/publication/hero-bg.jpg',
                'image'         => 'images/publication/hero-bg.jpg',
                'subtitle'      => '',
                'title'         => 'Publikasi',
                'description'   => 'Beberapa artikel jurnal dari hasil riset TP Laboratory yang dikelompokkan per tahun.',
                'cta'           => 'Kunjungi Publikasi',
                'cta_url'       => '/publikasi',
            ],
            [
                'index'         => 3,
                'key'           => 'berita',
                'label'         => 'Berita',
                'default_image' => 'images/news/hero-bg.jpg',
                'image'         => 'images/news/hero-bg.jpg',
                'subtitle'      => '',
                'title'         => 'Berita',
                'description'   => 'Kabar terbaru mengenai kegiatan, seminar, kolaborasi, dan perkembangan di bidang energi terbarukan.',
                'cta'           => 'Baca Berita',
                'cta_url'       => '/berita',
            ],
            [
                'index'         => 4,
                'key'           => 'prestasi',
                'label'         => 'Prestasi & Pencapaian',
                'default_image' => 'images/achievements/hero-bg.jpg',
                'image'         => 'images/achievements/hero-bg.jpg',
                'subtitle'      => '',
                'title'         => 'Prestasi & Pencapaian',
                'description'   => 'Penghargaan, hibah, dan capaian tim TP Laboratory di tingkat nasional maupun internasional.',
                'cta'           => 'Lihat Prestasi',
                'cta_url'       => '/prestasi',
            ],
        ];
    }

    public static function formatAssetUrl(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        $trimmed = trim($path);
        if ($trimmed === '') {
            return null;
        }

        if (str_starts_with($trimmed, '/images/') || str_starts_with($trimmed, '/storage/')) {
            return $trimmed;
        }

        if (str_starts_with($trimmed, 'images/') || str_starts_with($trimmed, 'storage/')) {
            return '/' . $trimmed;
        }

        return '/storage/' . ltrim($trimmed, '/');
    }

    public static function sanitizeExternalUrl(?string $url): ?string
    {
        if (!$url) {
            return null;
        }

        $trimmed = trim($url);
        if ($trimmed === '' || preg_match('/[\x00-\x1F\x7F<>"\'`\s]/', $trimmed)) {
            return null;
        }

        if (str_starts_with($trimmed, '//')) {
            return null;
        }

        $scheme = strtolower((string) parse_url($trimmed, PHP_URL_SCHEME));
        if (!in_array($scheme, ['http', 'https'], true)) {
            return null;
        }

        return filter_var($trimmed, FILTER_VALIDATE_URL) ? $trimmed : null;
    }

    public static function sanitizeEmail(?string $email): ?string
    {
        if (!$email) {
            return null;
        }

        $trimmed = trim($email);
        if ($trimmed === '') {
            return null;
        }

        return filter_var($trimmed, FILTER_VALIDATE_EMAIL) ? $trimmed : null;
    }

    /**
     * @return array<string, mixed>
     */
    public static function getStructured(): array
    {
        if (self::$cachedStructured !== null) {
            return self::$cachedStructured;
        }

        $rows = [];
        try {
            if (Schema::hasTable('site_settings')) {
                $rows = self::query()->pluck('value', 'key')->all();
            }
        } catch (\Throwable) {
            $rows = [];
        }

        $hasKey = static fn (string $key): bool => array_key_exists($key, $rows);

        $headerLogoPath = self::normalizePathOrNull($rows['header_logo'] ?? null);
        $headerLogoUrl = self::formatAssetUrl($headerLogoPath);

        $footerUseHeaderLogo = $hasKey('footer_use_header_logo')
            ? ($rows['footer_use_header_logo'] === '1' || $rows['footer_use_header_logo'] === 'true')
            : true;
        $footerLogoPath = self::normalizePathOrNull($rows['footer_logo'] ?? null);
        $footerLogoUrl = self::formatAssetUrl($footerLogoPath);
        $effectiveFooterLogoUrl = (!$footerUseHeaderLogo && $footerLogoUrl)
            ? $footerLogoUrl
            : ($headerLogoUrl ?: $footerLogoUrl);

        $footerDescription = $hasKey('footer_description')
            ? (string) ($rows['footer_description'] ?? '')
            : self::DEFAULT_FOOTER_DESCRIPTION;
        if (trim($footerDescription) === '') {
            $footerDescription = self::DEFAULT_FOOTER_DESCRIPTION;
        }

        $footerAddress = $hasKey('footer_address')
            ? trim((string) ($rows['footer_address'] ?? ''))
            : self::DEFAULT_FOOTER_ADDRESS;
        if ($footerAddress === '') {
            $footerAddress = self::DEFAULT_FOOTER_ADDRESS;
        }

        $footerEmailRaw = $hasKey('footer_email')
            ? ($rows['footer_email'] ?? null)
            : self::DEFAULT_FOOTER_EMAIL;
        $footerEmail = self::sanitizeEmail($footerEmailRaw);

        $footerOrcidRaw = $hasKey('footer_orcid_url')
            ? ($rows['footer_orcid_url'] ?? null)
            : self::DEFAULT_FOOTER_ORCID_URL;
        $footerOrcidUrl = self::sanitizeExternalUrl($footerOrcidRaw);

        $footerSintaRaw = $hasKey('footer_sinta_url')
            ? ($rows['footer_sinta_url'] ?? null)
            : self::DEFAULT_FOOTER_SINTA_URL;
        $footerSintaUrl = self::sanitizeExternalUrl($footerSintaRaw);

        $storedSlides = [];
        if (!empty($rows['hero_slides'])) {
            $decoded = json_decode((string) $rows['hero_slides'], true);
            if (is_array($decoded)) {
                $storedSlides = $decoded;
            }
        }

        $storedByKey = [];
        foreach ($storedSlides as $storedSlide) {
            if (is_array($storedSlide) && !empty($storedSlide['key']) && is_string($storedSlide['key'])) {
                $storedByKey[$storedSlide['key']] = $storedSlide;
            }
        }

        $heroSlides = [];
        $slidesByKey = [];
        foreach (self::defaultHeroSlides() as $index => $defaultSlide) {
            $slideKey = $defaultSlide['key'];
            $override = $storedByKey[$slideKey]
                ?? (isset($storedSlides[$index]) && is_array($storedSlides[$index]) ? $storedSlides[$index] : []);

            $imagePath = self::normalizePathOrNull($override['image'] ?? null) ?? $defaultSlide['default_image'];
            $isCustomImage = $imagePath !== $defaultSlide['default_image'];
            $title = array_key_exists('title', $override) && trim((string) $override['title']) !== ''
                ? trim((string) $override['title'])
                : $defaultSlide['title'];
            $subtitle = array_key_exists('subtitle', $override)
                ? trim((string) ($override['subtitle'] ?? ''))
                : $defaultSlide['subtitle'];
            $description = array_key_exists('description', $override)
                ? trim((string) ($override['description'] ?? ''))
                : $defaultSlide['description'];

            $slideData = [
                'index'            => $index,
                'key'              => $slideKey,
                'label'            => $defaultSlide['label'],
                'default_image'    => $defaultSlide['default_image'],
                'image'            => $imagePath,
                'image_url'        => self::formatAssetUrl($imagePath),
                'has_custom_image' => $isCustomImage,
                'subtitle'         => $subtitle,
                'title'            => $title,
                'description'      => $description,
                'cta'              => $defaultSlide['cta'],
                'cta_url'          => $defaultSlide['cta_url'],
            ];

            $heroSlides[] = $slideData;
            $slidesByKey[$slideKey] = $slideData;
        }

        $heroBanners = [];
        foreach (self::BANNER_PAGES as $page) {
            $sourceKey = "hero_banner_{$page}_source";
            $imageKey = "hero_banner_{$page}_image";

            $matchedSlide = $slidesByKey[$page] ?? $heroSlides[0];
            $homeImagePath = $matchedSlide['image'];
            $homeImageUrl = $matchedSlide['image_url'];

            $rawSource = $rows[$sourceKey] ?? 'home';
            $customImagePath = self::normalizePathOrNull($rows[$imageKey] ?? null);
            $source = ($rawSource === 'custom' && $customImagePath !== null) ? 'custom' : 'home';
            $customImageUrl = self::formatAssetUrl($customImagePath);

            $heroBanners[$page] = [
                'page'                => $page,
                'source'              => $source,
                'home_slide_key'      => $matchedSlide['key'],
                'home_slide_index'    => $matchedSlide['index'],
                'home_slide_number'   => $matchedSlide['index'] + 1,
                'home_slide_label'    => self::BANNER_SOURCE_LABELS[$page] ?? ('Slide ' . ($matchedSlide['index'] + 1) . ' pada Home'),
                'custom_image'        => $customImagePath,
                'custom_image_url'    => $customImageUrl,
                'home_image'          => $homeImagePath,
                'home_image_url'      => $homeImageUrl,
                'effective_image'     => $source === 'custom' && $customImagePath ? $customImagePath : $homeImagePath,
                'effective_image_url' => $source === 'custom' && $customImageUrl ? $customImageUrl : $homeImageUrl,
            ];
        }

        self::$cachedStructured = [
            'header' => [
                'logo_path' => $headerLogoPath,
                'logo_url'  => $headerLogoUrl,
            ],
            'footer' => [
                'logo_path'          => $footerLogoPath,
                'logo_url'           => $footerLogoUrl,
                'use_header_logo'    => $footerUseHeaderLogo,
                'effective_logo_url' => $effectiveFooterLogoUrl,
                'description'        => $footerDescription,
                'address'            => $footerAddress,
                'email'              => $footerEmail,
                'orcid_url'          => $footerOrcidUrl,
                'sinta_url'          => $footerSintaUrl,
            ],
            'hero_slides'  => $heroSlides,
            'hero_banners' => $heroBanners,
        ];

        return self::$cachedStructured;
    }

    public static function clearCache(): void
    {
        self::$cachedStructured = null;
    }

    public static function setSetting(string $key, ?string $value): void
    {
        self::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
        self::$cachedStructured = null;
    }

    /**
     * Collect all currently stored uploaded paths so shared files are never deleted prematurely.
     *
     * @return list<string>
     */
    public static function allReferencedUploadedPaths(): array
    {
        $paths = [];
        $rows = self::query()->pluck('value', 'key')->all();

        foreach (['header_logo', 'footer_logo'] as $key) {
            $path = self::normalizePathOrNull($rows[$key] ?? null);
            if ($path !== null) {
                $paths[] = $path;
            }
        }

        foreach (self::BANNER_PAGES as $page) {
            $path = self::normalizePathOrNull($rows["hero_banner_{$page}_image"] ?? null);
            if ($path !== null) {
                $paths[] = $path;
            }
        }

        if (!empty($rows['hero_slides'])) {
            $slides = json_decode((string) $rows['hero_slides'], true);
            if (is_array($slides)) {
                foreach ($slides as $slide) {
                    $path = self::normalizePathOrNull($slide['image'] ?? null);
                    if ($path !== null) {
                        $paths[] = $path;
                    }
                }
            }
        }

        return array_values(array_unique($paths));
    }

    protected static function normalizePathOrNull(mixed $value): ?string
    {
        if (!is_string($value)) {
            return null;
        }
        $trimmed = trim($value);
        return $trimmed !== '' ? $trimmed : null;
    }
}
