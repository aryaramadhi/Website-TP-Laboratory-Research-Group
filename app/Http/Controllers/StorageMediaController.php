<?php

namespace App\Http\Controllers;

use App\Models\MediaFile;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class StorageMediaController extends Controller
{
    /**
     * Serve uploaded public disk or database-backed media files at /storage/{path}.
     */
    public function show(string $path): Response
    {
        $cleanPath = $this->sanitizeRelativePath($path);
        if ($cleanPath === null) {
            abort(404);
        }

        $disk = Storage::disk('public');
        if ($disk->exists($cleanPath)) {
            $contents = $disk->get($cleanPath);
            if ($contents !== null) {
                $mimeType = $disk->mimeType($cleanPath) ?: $this->guessMimeType($cleanPath);

                return response($contents, 200, [
                    'Content-Type' => $mimeType,
                    'Cache-Control' => 'public, max-age=31536000',
                ]);
            }
        }

        $mediaFile = MediaFile::findByPath($cleanPath);
        if ($mediaFile) {
            $binary = base64_decode($mediaFile->contents, true);
            if ($binary !== false) {
                return response($binary, 200, [
                    'Content-Type' => $mediaFile->mime_type ?: $this->guessMimeType($cleanPath),
                    'Cache-Control' => 'public, max-age=31536000',
                ]);
            }
        }

        abort(404);
    }

    protected function sanitizeRelativePath(string $path): ?string
    {
        $trimmed = trim(str_replace('\\', '/', $path), '/');
        if ($trimmed === '' || str_contains($trimmed, "\0")) {
            return null;
        }

        $segments = explode('/', $trimmed);
        foreach ($segments as $segment) {
            if ($segment === '' || $segment === '.' || $segment === '..') {
                return null;
            }
        }

        return implode('/', $segments);
    }

    protected function guessMimeType(string $path): string
    {
        return match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml',
            'pdf' => 'application/pdf',
            default => 'application/octet-stream',
        };
    }
}
