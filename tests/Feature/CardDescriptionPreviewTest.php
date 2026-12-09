<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class CardDescriptionPreviewTest extends TestCase
{
    public function test_research_card_renders_preview_while_preserving_full_data_attributes(): void
    {
        $longDescription = str_repeat('Penelitian BIPV pada gedung TILC UGM untuk analisis energi surya. ', 12) . '[[RESEARCH_IMAGES]] Akhir kalimat lengkap.';

        $html = Blade::render(
            '<x-research-card id="1" title="Riset BIPV" image="images/research/research-1.jpg" :excerpt="$excerpt" :content="$content" href="/riset/1" />',
            [
                'excerpt' => $longDescription,
                'content' => $longDescription,
            ]
        );

        $this->assertStringContainsString('class="research-card__excerpt"', $html);
        $this->assertStringContainsString('Lihat Detail Riset', $html);
        $this->assertStringContainsString('data-item-description="' . e($longDescription) . '"', $html);
        $this->assertStringContainsString('data-item-excerpt="' . e($longDescription) . '"', $html);
        $this->assertDoesNotMatchRegularExpression('/<p class="research-card__excerpt">\s*[^<]*Akhir kalimat lengkap/', $html);
    }

    public function test_news_card_renders_preview_and_keeps_read_more_outside_clamped_paragraph(): void
    {
        $longContent = str_repeat('Kegiatan seminar nasional energi terbarukan di Yogyakarta berlangsung sukses. ', 12);

        $html = Blade::render(
            '<x-news-card id="2" title="Seminar BIPV" image="images/news/news-1.jpg" :excerpt="$excerpt" :content="$content" :read-more="true" action-text="Lihat Detail Berita" href="/berita/2" />',
            [
                'excerpt' => $longContent,
                'content' => $longContent,
            ]
        );

        $this->assertStringContainsString('class="news-card__excerpt"', $html);
        $this->assertStringContainsString('Lihat Detail Berita', $html);
        $this->assertStringContainsString('data-item-content="' . e($longContent) . '"', $html);
        $this->assertMatchesRegularExpression('/<\/p>\s*<a href="\/berita\/2" class="news-card__more">/', $html);
    }

    public function test_achievement_card_renders_preview_while_preserving_full_description_attribute(): void
    {
        $longDescription = str_repeat('Penghargaan inovasi sistem pemantauan panel surya tingkat nasional. ', 12) . '[[ACHIEVEMENT_IMAGES]]';

        $html = Blade::render(
            '<x-achievement-card id="3" title="Juara Nasional" image="images/home/achievement-1.jpg" :description="$description" :content="$description" href="/prestasi/3" />',
            [
                'description' => $longDescription,
            ]
        );

        $this->assertStringContainsString('class="achievement-card__description"', $html);
        $this->assertStringContainsString('data-item-description="' . e($longDescription) . '"', $html);
        $this->assertStringNotContainsString('[[ACHIEVEMENT_IMAGES]]</p>', $html);
    }
}
