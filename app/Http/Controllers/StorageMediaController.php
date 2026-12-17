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
                $mimeType = strtolower(pathinfo($cleanPath, PATHINFO_EXTENSION)) === 'svg'
                    ? 'image/svg+xml'
                    : ($disk->mimeType($cleanPath) ?: $this->guessMimeType($cleanPath));

                return $this->mediaResponse($contents, $mimeType, $cleanPath);
            }
        }

        $mediaFile = MediaFile::findByPath($cleanPath);
        if ($mediaFile) {
            $binary = base64_decode($mediaFile->contents, true);
            if ($binary !== false) {
                $mimeType = strtolower(pathinfo($cleanPath, PATHINFO_EXTENSION)) === 'svg'
                    ? 'image/svg+xml'
                    : ($mediaFile->mime_type ?: $this->guessMimeType($cleanPath));

                return $this->mediaResponse($binary, $mimeType, $cleanPath);
            }
        }

        abort(404);
    }

    protected function mediaResponse(string $contents, string $mimeType, string $cleanPath): Response
    {
        $headers = [
            'Content-Type' => $mimeType,
            'Cache-Control' => 'public, max-age=31536000',
            'X-Content-Type-Options' => 'nosniff',
        ];

        if ($mimeType === 'image/svg+xml' || strtolower(pathinfo($cleanPath, PATHINFO_EXTENSION)) === 'svg') {
            $headers['Content-Security-Policy'] = "default-src 'none'; style-src 'unsafe-inline'; sandbox";
        }

        return response($contents, 200, $headers);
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
