<?php

namespace Tests\Unit;

use App\Support\TextPreview;
use PHPUnit\Framework\TestCase;

class TextPreviewTest extends TestCase
{
    public function test_returns_empty_string_for_null_or_blank_input(): void
    {
        $this->assertSame('', TextPreview::format(null));
        $this->assertSame('', TextPreview::format(''));
        $this->assertSame('', TextPreview::format("   \n\t  "));
    }

    public function test_strips_gallery_markers_and_normalizes_whitespace(): void
    {
        $input = "Paragraf pertama.\n\n[[RESEARCH_IMAGES]]\n\nParagraf   kedua   [[NEWS_IMAGES]] dan [[ACHIEVEMENT_IMAGES]].";

        $this->assertSame(
            'Paragraf pertama. Paragraf kedua dan .',
            TextPreview::format($input)
        );
    }

    public function test_truncates_long_description_at_word_boundary_with_ellipsis(): void
    {
        $longText = str_repeat('Simulasi Building Integrated Photovoltaic pada gedung TILC UGM menghasilkan efisiensi tinggi. ', 8);

        $preview = TextPreview::format($longText, 120);

        $this->assertLessThanOrEqual(123, mb_strlen($preview, 'UTF-8'));
        $this->assertStringEndsWith('...', $preview);
        $this->assertStringStartsWith('Simulasi Building Integrated Photovoltaic', $preview);
    }
}
