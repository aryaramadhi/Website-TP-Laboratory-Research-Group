@props([
    'title' => null,
    'subtitle' => null,
    'image' => null,
    'slides' => null,
    'bannerPage' => null,
])

@if ($title)
    @php
        $bannerLabels = [
            'riset' => 'Hero Katalog Riset',
            'publikasi' => 'Hero Publikasi',
            'berita' => 'Hero Berita',
            'prestasi' => 'Hero Prestasi',
        ];
        $isEditableBanner = $bannerPage && isset($bannerLabels[$bannerPage]);
        $bannerImageUrl = $isEditableBanner
            ? ($siteSettings['hero_banners'][$bannerPage]['effective_image_url'] ?? ($image ? asset($image) : ''))
            : ($image ? asset($image) : '');
        $editLabel = $isEditableBanner ? 'Edit ' . $bannerLabels[$bannerPage] : null;
    @endphp

    <section
        {{ $attributes->class(['hero', 'hero--banner']) }}
        style="{{ $bannerImageUrl ? "background-image: url('" . $bannerImageUrl . "');" : '' }}"
        @if ($isEditableBanner) data-hero-banner-page="{{ $bannerPage }}" @endif
    >
        <div class="hero__overlay"></div>

        @if ($isEditableBanner)
            <button
                type="button"
                class="site-edit-btn site-edit-btn--hero"
                data-site-settings-open="hero-banner"
                data-banner-page="{{ $bannerPage }}"
                aria-label="{{ $editLabel }}"
                title="{{ $editLabel }}"
                data-tooltip="{{ $editLabel }}"
            >
                <svg class="site-edit-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path>
                    <path d="M15 5l4 4"></path>
                </svg>
            </button>
        @endif

        <div class="hero__container">
            <div class="hero__text">
                @if ($subtitle)
                    <span class="hero__subtitle">{{ $subtitle }}</span>
                @endif
                <h1 class="hero__title">{{ $title }}</h1>
            </div>
        </div>
    </section>
@else
    @php
        $slidesList = $slides ?? ($siteSettings['hero_slides'] ?? []);
        $totalSlides = count($slidesList);
    @endphp

    <section {{ $attributes->class('hero') }} data-hero-slider aria-roledescription="carousel" aria-label="Hero Slider">
        <button
            type="button"
            class="site-edit-btn site-edit-btn--hero"
            data-site-settings-open="hero-slider"
            aria-label="Edit Hero Slider Home"
            title="Edit Hero Slider Home"
            data-tooltip="Edit Hero Slider Home"
        >
            <svg class="site-edit-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path>
                <path d="M15 5l4 4"></path>
            </svg>
        </button>

        <div class="hero__track" data-slider-track>
            @foreach ($slidesList as $index => $slide)
                @php
                    $slideImgUrl = $slide['image_url'] ?? asset($slide['image'] ?? 'images/home/hero-bg.jpg');
                    $ctaHref = !empty($slide['cta_url']) ? url($slide['cta_url']) : null;
                @endphp
                <div
                    class="hero__slide {{ $index === 0 ? 'hero__slide--active' : '' }}"
                    style="background-image: url('{{ $slideImgUrl }}');"
                    role="group"
                    aria-roledescription="slide"
                    aria-label="Slide {{ $index + 1 }} dari {{ $totalSlides }}"
                    data-slide-index="{{ $index }}"
                >
                    <div class="hero__overlay"></div>
                    <div class="hero__container">
                        <div class="hero__text">
                            <span class="hero__subtitle" data-slide-subtitle @if (empty($slide['subtitle'])) hidden @endif>{{ $slide['subtitle'] ?? '' }}</span>
                            <h2 class="hero__title" data-slide-title>{{ $slide['title'] ?? '' }}</h2>
                            <p class="hero__desc" data-slide-desc @if (empty($slide['description'])) hidden @endif>{{ $slide['description'] ?? '' }}</p>
                        </div>
                        @if (!empty($slide['cta']) && $ctaHref)
                            <div class="hero__action">
                                <a href="{{ $ctaHref }}" class="hero__cta">
                                    {{ $slide['cta'] }}
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <button type="button" class="hero__control hero__control--prev" aria-label="Slide sebelumnya" data-slider-prev>
            <img src="{{ asset('images/icons/hero-prev.png') }}" alt="" class="hero__control-icon" aria-hidden="true">
        </button>

        <button type="button" class="hero__control hero__control--next" aria-label="Slide selanjutnya" data-slider-next>
            <img src="{{ asset('images/icons/hero-next.png') }}" alt="" class="hero__control-icon" aria-hidden="true">
        </button>

        <div class="hero__pagination" data-slider-dots role="tablist" aria-label="Slide pagination">
            @foreach ($slidesList as $index => $slide)
                <button
                    type="button"
                    class="hero__dot {{ $index === 0 ? 'hero__dot--active' : '' }}"
                    role="tab"
                    aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                    aria-label="Ke slide {{ $index + 1 }}"
                    data-slide="{{ $index }}"
                ></button>
            @endforeach
        </div>
    </section>
@endif
