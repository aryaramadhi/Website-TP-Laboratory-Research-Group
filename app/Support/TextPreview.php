<?php

namespace App\Support;

class TextPreview
{
    public const DEFAULT_MAX_LENGTH = 360;

    /**
     * Format a full CMS description into a clean single-paragraph card preview.
     */
    public static function format(?string $text, int $maxLength = self::DEFAULT_MAX_LENGTH): string
    {
        if ($text === null || $text === '') {
            return '';
        }

        $withoutMarkers = preg_replace('/\s*\[\[(?:RESEARCH|NEWS|ACHIEVEMENT)_IMAGES\]\]\s*/i', ' ', $text) ?? $text;
        $normalized = trim((string) (preg_replace('/\s+/u', ' ', $withoutMarkers) ?? $withoutMarkers));

        if ($normalized === '' || mb_strlen($normalized, 'UTF-8') <= $maxLength) {
            return $normalized;
        }

        $sliced = mb_substr($normalized, 0, $maxLength, 'UTF-8');
        $lastSpace = mb_strrpos($sliced, ' ', 0, 'UTF-8');
        $base = ($lastSpace !== false && $lastSpace > (int) floor($maxLength * 0.6))
            ? mb_substr($sliced, 0, $lastSpace, 'UTF-8')
            : $sliced;

        return rtrim($base, ",:;.-–— \t\n\r\0\x0B") . '...';
    }
}
