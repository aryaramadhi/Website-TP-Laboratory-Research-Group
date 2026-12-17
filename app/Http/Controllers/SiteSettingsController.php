<?php

namespace App\Http\Controllers;

use App\Models\MediaFile;
use App\Models\SiteSetting;
use DOMDocument;
use DOMElement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SiteSettingsController extends Controller
{
    private const LOGO_MAX_KB = 2048;

    private const HERO_MAX_KB = 2048;

    private const HERO_MIN_WIDTH = 640;

    private const HERO_MIN_HEIGHT = 360;

    public function index(): JsonResponse
    {
        return response()->json([
            'message' => 'Pengaturan website berhasil diambil.',
            'data'    => SiteSetting::getStructured(),
        ], 200);
    }

    public function updateHeader(Request $request): JsonResponse
    {
        if (!$this->isAuthorizedAdmin($request)) {
            return $this->forbiddenResponse();
        }

        $resetLogo = $request->boolean('reset_logo');
        if (!$resetLogo && $request->file('logo') instanceof UploadedFile) {
            $this->validateLogoUpload($request, 'logo');
        }

        $current = SiteSetting::getStructured();
        $oldPath = $current['header']['logo_path'];
        $newPath = null;

        try {
            if ($request->hasFile('logo') && !$resetLogo) {
                $newPath = $this->storePublicFile($request->file('logo'), 'site-settings/header');
            }

            DB::transaction(function () use ($resetLogo, $newPath, $oldPath): void {
                if ($resetLogo) {
                    SiteSetting::setSetting('header_logo', null);
                } elseif ($newPath !== null) {
                    SiteSetting::setSetting('header_logo', $newPath);
                } else {
                    SiteSetting::setSetting('header_logo', $oldPath);
                }
            });
        } catch (\Throwable $e) {
            if ($newPath !== null) {
                $this->deleteUploadedFileIfUnreferenced($newPath);
            }
            throw $e;
        }

        if ($oldPath !== null && ($resetLogo || ($newPath !== null && $newPath !== $oldPath))) {
            $this->deleteUploadedFileIfUnreferenced($oldPath);
        }

        return response()->json([
            'message' => 'Pengaturan Header berhasil disimpan.',
            'data'    => SiteSetting::getStructured(),
        ], 200);
    }

    public function updateFooter(Request $request): JsonResponse
    {
        if (!$this->isAuthorizedAdmin($request)) {
            return $this->forbiddenResponse();
        }

        $validated = $request->validate([
            'use_header_logo' => 'nullable|boolean',
            'reset_logo'      => 'nullable|boolean',
            'description'     => 'required|string|max:350',
            'address'         => 'required|string|max:250',
            'email'           => 'nullable|email:rfc|max:255',
            'orcid_url'       => ['nullable', 'string', 'max:255', $this->safeUrlRule()],
            'sinta_url'       => ['nullable', 'string', 'max:255', $this->safeUrlRule()],
        ], [
            'description.required' => 'Deskripsi singkat TP Laboratory wajib diisi.',
            'description.max'      => 'Deskripsi singkat maksimal 350 karakter.',
            'address.required'     => 'Alamat TP Laboratory wajib diisi.',
            'address.max'          => 'Alamat maksimal 250 karakter.',
            'email.email'          => 'Format alamat email tidak valid.',
        ]);

        $useHeaderLogo = $request->boolean('use_header_logo');
        $resetLogo = $request->boolean('reset_logo');

        if (!$useHeaderLogo && !$resetLogo && $request->file('logo') instanceof UploadedFile) {
            $this->validateLogoUpload($request, 'logo');
        }

        $current = SiteSetting::getStructured();
        $oldFooterLogo = $current['footer']['logo_path'];
        $newFooterLogo = null;

        try {
            if (!$useHeaderLogo && !$resetLogo && $request->hasFile('logo')) {
                $newFooterLogo = $this->storePublicFile($request->file('logo'), 'site-settings/footer');
            }

            DB::transaction(function () use ($validated, $useHeaderLogo, $resetLogo, $newFooterLogo, $oldFooterLogo): void {
                SiteSetting::setSetting('footer_use_header_logo', $useHeaderLogo ? '1' : '0');

                if ($resetLogo || $useHeaderLogo) {
                    SiteSetting::setSetting('footer_logo', null);
                } elseif ($newFooterLogo !== null) {
                    SiteSetting::setSetting('footer_logo', $newFooterLogo);
                } else {
                    SiteSetting::setSetting('footer_logo', $oldFooterLogo);
                }

                SiteSetting::setSetting('footer_description', trim((string) $validated['description']));
                SiteSetting::setSetting('footer_address', trim((string) ($validated['address'] ?? '')));
                SiteSetting::setSetting('footer_email', SiteSetting::sanitizeEmail($validated['email'] ?? null));
                SiteSetting::setSetting('footer_orcid_url', SiteSetting::sanitizeExternalUrl($validated['orcid_url'] ?? null));
                SiteSetting::setSetting('footer_sinta_url', SiteSetting::sanitizeExternalUrl($validated['sinta_url'] ?? null));
            });
        } catch (\Throwable $e) {
            if ($newFooterLogo !== null) {
                $this->deleteUploadedFileIfUnreferenced($newFooterLogo);
            }
            throw $e;
        }

        if ($oldFooterLogo !== null && ($resetLogo || $useHeaderLogo || ($newFooterLogo !== null && $newFooterLogo !== $oldFooterLogo))) {
            $this->deleteUploadedFileIfUnreferenced($oldFooterLogo);
        }

        return response()->json([
            'message' => 'Pengaturan Footer berhasil disimpan.',
            'data'    => SiteSetting::getStructured(),
        ], 200);
    }

    public function updateHeroSlider(Request $request): JsonResponse
    {
        if (!$this->isAuthorizedAdmin($request)) {
            return $this->forbiddenResponse();
        }

        $defaults = SiteSetting::defaultHeroSlides();
        $slideCount = count($defaults);

        $rules = [
            'slides' => 'required|array',
        ];
        $messages = [];

        for ($i = 0; $i < $slideCount; $i++) {
            $slideNumber = $i + 1;
            $rules["slides.{$i}.title"] = 'required|string|max:120';
            $rules["slides.{$i}.subtitle"] = 'nullable|string|max:120';
            $rules["slides.{$i}.description"] = 'nullable|string|max:300';
            $rules["slides.{$i}.reset_image"] = 'nullable|boolean';
            $rules["slides.{$i}.image"] = 'nullable|image|mimes:jpg,jpeg,png,webp|mimetypes:image/jpeg,image/png,image/webp|max:' . self::HERO_MAX_KB
                . '|dimensions:min_width=' . self::HERO_MIN_WIDTH . ',min_height=' . self::HERO_MIN_HEIGHT;

            $messages["slides.{$i}.title.required"] = "Judul Slide {$slideNumber} wajib diisi.";
            $messages["slides.{$i}.title.max"] = "Judul Slide {$slideNumber} maksimal 120 karakter.";
            $messages["slides.{$i}.description.max"] = "Deskripsi Slide {$slideNumber} maksimal 300 karakter.";
            $messages["slides.{$i}.image.image"] = "File Slide {$slideNumber} harus berupa gambar yang valid.";
            $messages["slides.{$i}.image.mimes"] = "Gambar Slide {$slideNumber} harus berformat JPG, JPEG, PNG, atau WEBP.";
            $messages["slides.{$i}.image.mimetypes"] = "Gambar Slide {$slideNumber} harus berformat JPG, JPEG, PNG, atau WEBP.";
            $messages["slides.{$i}.image.max"] = 'Ukuran gambar maksimal 2 MB.';
            $messages["slides.{$i}.image.dimensions"] = "Resolusi gambar Slide {$slideNumber} terlalu kecil (minimal 640x360 piksel; rasio 16:9 direkomendasikan).";
        }

        $validated = $request->validate($rules, $messages);

        $current = SiteSetting::getStructured();
        $existingSlides = $current['hero_slides'];
        $newlyUploaded = [];
        $replacedPaths = [];
        $updatedSlides = [];

        try {
            for ($i = 0; $i < $slideCount; $i++) {
                $existing = $existingSlides[$i];
                $default = $defaults[$i];
                $input = $validated['slides'][$i] ?? [];
                $resetImage = filter_var($input['reset_image'] ?? false, FILTER_VALIDATE_BOOLEAN);
                $uploadedFile = $request->file("slides.{$i}.image");

                $imagePath = $existing['image'];
                if ($resetImage) {
                    if ($existing['image'] !== $default['default_image']) {
                        $replacedPaths[] = $existing['image'];
                    }
                    $imagePath = $default['default_image'];
                } elseif ($uploadedFile instanceof UploadedFile) {
                    $storedPath = $this->storePublicFile($uploadedFile, 'site-settings/hero-slider');
                    $newlyUploaded[] = $storedPath;
                    if ($existing['image'] !== $default['default_image']) {
                        $replacedPaths[] = $existing['image'];
                    }
                    $imagePath = $storedPath;
                }

                $updatedSlides[] = [
                    'key'         => $default['key'],
                    'image'       => $imagePath,
                    'subtitle'    => array_key_exists('subtitle', $input)
                        ? trim((string) ($input['subtitle'] ?? ''))
                        : $existing['subtitle'],
                    'title'       => trim((string) $input['title']),
                    'description' => trim((string) ($input['description'] ?? '')),
                ];
            }

            DB::transaction(function () use ($updatedSlides): void {
                SiteSetting::setSetting('hero_slides', json_encode($updatedSlides, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
            });
        } catch (\Throwable $e) {
            foreach ($newlyUploaded as $path) {
                $this->deleteUploadedFileIfUnreferenced($path);
            }
            throw $e;
        }

        foreach ($replacedPaths as $oldPath) {
            $this->deleteUploadedFileIfUnreferenced($oldPath);
        }

        return response()->json([
            'message' => 'Pengaturan Hero Slider Home berhasil disimpan.',
            'data'    => SiteSetting::getStructured(),
        ], 200);
    }

    public function updateHeroBanner(Request $request, string $page): JsonResponse
    {
        if (!$this->isAuthorizedAdmin($request)) {
            return $this->forbiddenResponse();
        }

        if (!in_array($page, SiteSetting::BANNER_PAGES, true)) {
            return response()->json([
                'message' => 'Halaman Hero Banner tidak valid.',
            ], 404);
        }

        $validated = $request->validate([
            'source'      => 'required|in:home,custom',
            'reset_image' => 'nullable|boolean',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|mimetypes:image/jpeg,image/png,image/webp|max:' . self::HERO_MAX_KB
                . '|dimensions:min_width=' . self::HERO_MIN_WIDTH . ',min_height=' . self::HERO_MIN_HEIGHT,
        ], [
            'source.required'  => 'Sumber gambar Hero Banner wajib dipilih.',
            'source.in'        => 'Pilihan sumber gambar tidak valid.',
            'image.image'      => 'File harus berupa gambar yang valid.',
            'image.mimes'      => 'Gambar harus berformat JPG, JPEG, PNG, atau WEBP.',
            'image.mimetypes'  => 'Gambar harus berformat JPG, JPEG, PNG, atau WEBP.',
            'image.max'        => 'Ukuran gambar maksimal 2 MB.',
            'image.dimensions' => 'Resolusi gambar terlalu kecil (minimal 640x360 piksel; rasio 16:9 direkomendasikan).',
        ]);

        $current = SiteSetting::getStructured();
        $banner = $current['hero_banners'][$page];
        $oldCustomPath = $banner['custom_image'];

        $source = $validated['source'];
        $resetImage = $request->boolean('reset_image');
        if ($resetImage) {
            $source = 'home';
        }

        $uploadedFile = $request->file('image');

        if ($source === 'custom' && !$uploadedFile && !$oldCustomPath) {
            throw ValidationException::withMessages([
                'image' => ['Unggah gambar khusus halaman terlebih dahulu atau pilih mengikuti gambar Home.'],
            ]);
        }

        $newCustomPath = null;
        try {
            if ($source === 'custom' && $uploadedFile instanceof UploadedFile) {
                $newCustomPath = $this->storePublicFile($uploadedFile, "site-settings/hero-banners/{$page}");
            }

            DB::transaction(function () use ($page, $source, $newCustomPath, $oldCustomPath): void {
                $sourceKey = "hero_banner_{$page}_source";
                $imageKey = "hero_banner_{$page}_image";

                if ($source === 'home') {
                    SiteSetting::setSetting($sourceKey, 'home');
                    SiteSetting::setSetting($imageKey, null);
                } else {
                    SiteSetting::setSetting($sourceKey, 'custom');
                    SiteSetting::setSetting($imageKey, $newCustomPath ?? $oldCustomPath);
                }
            });
        } catch (\Throwable $e) {
            if ($newCustomPath !== null) {
                $this->deleteUploadedFileIfUnreferenced($newCustomPath);
            }
            throw $e;
        }

        if ($oldCustomPath !== null && ($source === 'home' || ($newCustomPath !== null && $newCustomPath !== $oldCustomPath))) {
            $this->deleteUploadedFileIfUnreferenced($oldCustomPath);
        }

        return response()->json([
            'message' => 'Pengaturan Hero Banner berhasil disimpan.',
            'data'    => SiteSetting::getStructured(),
        ], 200);
    }

    private function isAuthorizedAdmin(Request $request): bool
    {
        return (bool) $request->user()?->admin_id;
    }

    private function forbiddenResponse(): JsonResponse
    {
        return response()->json([
            'message' => 'Akses ditolak. Identitas admin tidak valid.',
        ], 403);
    }

    private function safeUrlRule(): \Closure
    {
        return static function (string $attribute, mixed $value, \Closure $fail): void {
            if ($value === null || trim((string) $value) === '') {
                return;
            }
            if (SiteSetting::sanitizeExternalUrl((string) $value) === null) {
                $fail('Tautan harus berupa URL http:// atau https:// yang valid.');
            }
        };
    }

    private function validateLogoUpload(Request $request, string $field): void
    {
        $file = $request->file($field);
        if (!$file instanceof UploadedFile) {
            return;
        }

        $ext = strtolower($file->getClientOriginalExtension());
        if ($ext === 'svg') {
            $request->validate([
                $field => 'file|mimes:svg|mimetypes:image/svg+xml,text/plain,text/xml,application/xml|max:' . self::LOGO_MAX_KB,
            ], [
                "{$field}.mimes"     => 'Format gambar harus JPG, JPEG, PNG, WEBP, atau SVG.',
                "{$field}.mimetypes" => 'Format gambar harus JPG, JPEG, PNG, WEBP, atau SVG.',
                "{$field}.max"       => 'Ukuran gambar maksimal 2 MB.',
            ]);
            $this->assertSafeSvg($file, $field);
            return;
        }

        $request->validate([
            $field => 'image|mimes:jpg,jpeg,png,webp|mimetypes:image/jpeg,image/png,image/webp|max:' . self::LOGO_MAX_KB,
        ], [
            "{$field}.image"     => 'File harus berupa gambar yang valid.',
            "{$field}.mimes"     => 'Format gambar harus JPG, JPEG, PNG, WEBP, atau SVG.',
            "{$field}.mimetypes" => 'Format gambar harus JPG, JPEG, PNG, WEBP, atau SVG.',
            "{$field}.max"       => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }

    private function assertSafeSvg(UploadedFile $file, string $field): void
    {
        $raw = @file_get_contents($file->getRealPath());
        if ($raw === false || trim($raw) === '') {
            throw ValidationException::withMessages([
                $field => ['File SVG tidak dapat dibaca atau kosong.'],
            ]);
        }

        if (preg_match('/<!ENTITY|<!DOCTYPE/i', $raw)) {
            throw ValidationException::withMessages([
                $field => ['File SVG mengandung deklarasi XML yang tidak diizinkan.'],
            ]);
        }

        $dom = new DOMDocument();
        $loaded = @$dom->loadXML($raw, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        if (!$loaded || !$dom->documentElement || strtolower($dom->documentElement->localName) !== 'svg') {
            throw ValidationException::withMessages([
                $field => ['File SVG tidak valid.'],
            ]);
        }

        $forbiddenTags = ['script', 'foreignobject', 'iframe', 'object', 'embed', 'applet', 'meta', 'link', 'base'];
        foreach ($dom->getElementsByTagName('*') as $node) {
            if (!$node instanceof DOMElement) {
                continue;
            }
            if (in_array(strtolower($node->localName), $forbiddenTags, true)) {
                throw ValidationException::withMessages([
                    $field => ['File SVG mengandung elemen berbahaya dan ditolak.'],
                ]);
            }

            if ($node->hasAttributes()) {
                foreach ($node->attributes as $attr) {
                    $attrName = strtolower($attr->nodeName);
                    $attrVal = trim($attr->nodeValue);
                    if (str_starts_with($attrName, 'on')) {
                        throw ValidationException::withMessages([
                            $field => ['File SVG mengandung atribut event script yang tidak diizinkan.'],
                        ]);
                    }
                    if (preg_match('/^\s*(javascript|vbscript|data\s*:\s*text\/html)/i', $attrVal)) {
                        throw ValidationException::withMessages([
                            $field => ['File SVG mengandung skema tautan yang tidak diizinkan.'],
                        ]);
                    }
                }
            }
        }
    }

    private function storePublicFile(UploadedFile $file, string $directory): string
    {
        $cleanDir = trim($directory, '/');
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'png');
        $fileName = Str::random(32) . '.' . $ext;
        $relativePath = ($cleanDir !== '' ? $cleanDir . '/' : '') . $fileName;

        $realPath = $file->getRealPath();
        $rawContents = ($realPath && is_readable($realPath)) ? @file_get_contents($realPath) : false;
        $mimeType = $ext === 'svg'
            ? 'image/svg+xml'
            : ($file->getMimeType() ?: $file->getClientMimeType() ?: 'application/octet-stream');

        $storedOnDisk = false;
        try {
            $stored = $file->storeAs($cleanDir, $fileName, 'public');
            if (is_string($stored) && $stored !== '') {
                $relativePath = $stored;
                $storedOnDisk = true;
            }
        } catch (\Throwable) {
            $storedOnDisk = false;
        }

        $storedInDb = false;
        if ($rawContents !== false) {
            try {
                MediaFile::storeContent($relativePath, $mimeType, $rawContents);
                $storedInDb = true;
            } catch (\Throwable) {
                $storedInDb = false;
            }
        }

        if (!$storedOnDisk && !$storedInDb) {
            throw ValidationException::withMessages([
                'image' => ['Gagal menyimpan file gambar ke storage.'],
            ]);
        }

        return $relativePath;
    }

    private function deleteUploadedFileIfUnreferenced(string $path): void
    {
        $clean = ltrim(trim($path), '/');
        if (!str_starts_with($clean, 'site-settings/')) {
            return;
        }

        $referenced = SiteSetting::allReferencedUploadedPaths();
        if (in_array($clean, $referenced, true)) {
            return;
        }

        if (Storage::disk('public')->exists($clean)) {
            Storage::disk('public')->delete($clean);
        }

        MediaFile::deleteByPath($clean);
    }
}
