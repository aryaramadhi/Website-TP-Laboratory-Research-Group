@php
    $sliderItems = $siteSettings['hero_slides'] ?? [];
@endphp

<x-modal id="site-hero-slider-modal" class="admin-modal">
    <div class="modal__header">
        <h2 class="modal__title" id="site-hero-slider-modal-modal-title">Pengaturan Hero Slider Home</h2>
        <button type="button" class="modal__close" aria-label="Tutup" data-modal-close>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
    </div>

    <div class="modal__divider" aria-hidden="true"></div>

    <form class="modal__form admin-form" data-site-settings-form="hero-slider" enctype="multipart/form-data" novalidate>
        <div class="modal__body">
            <div class="form-field-error" id="site-hero-slider-modal-general-error" role="alert" style="display: none; margin-bottom: 16px;">
                <svg class="form-error-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <span class="form-error-text"></span>
            </div>

            <div class="site-slide-tabs" role="tablist" aria-label="Pilih Slide Hero Home">
                @foreach ($sliderItems as $idx => $slide)
                    <button
                        type="button"
                        class="site-slide-tab {{ $idx === 0 ? 'is-active' : '' }}"
                        role="tab"
                        aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                        data-slide-tab="{{ $idx }}"
                    >
                        Slide {{ $idx + 1 }}
                    </button>
                @endforeach
            </div>

            @foreach ($sliderItems as $idx => $slide)
                <div
                    class="site-slide-panel"
                    role="tabpanel"
                    data-slide-panel="{{ $idx }}"
                    @if ($idx !== 0) hidden @endif
                >
                    <input type="hidden" name="slides[{{ $idx }}][reset_image]" value="0" data-slide-reset-input="{{ $idx }}">

                    <div class="form-group">
                        <label for="site-slide-{{ $idx }}-image" class="form-label">Gambar Slide {{ $idx + 1 }}</label>
                        <div class="form-file-group">
                            <input
                                type="file"
                                id="site-slide-{{ $idx }}-image"
                                name="slides[{{ $idx }}][image]"
                                class="form-file-input"
                                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                data-slide-file-input="{{ $idx }}"
                            >
                            <div class="form-file-custom">
                                <span class="form-file-text" data-slide-file-label="{{ $idx }}">Pilih File</span>
                            </div>
                        </div>
                        <span class="form-helper-text">
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB, minimal 640x360 px (rasio 16:9 direkomendasikan).
                            @if (($slide['key'] ?? null) === 'riset')
                                Gambar ini menjadi default Hero Banner halaman Katalog Riset.
                            @elseif (($slide['key'] ?? null) === 'publikasi')
                                Gambar ini menjadi default Hero Banner halaman Publikasi.
                            @elseif (($slide['key'] ?? null) === 'berita')
                                Gambar ini menjadi default Hero Banner halaman Berita.
                            @elseif (($slide['key'] ?? null) === 'prestasi')
                                Gambar ini menjadi default Hero Banner halaman Prestasi &amp; Pencapaian.
                            @endif
                        </span>

                        <div class="form-image-preview site-preview-visible">
                            <img
                                src="{{ $slide['image_url'] ?? '' }}"
                                alt="Preview Gambar Slide {{ $idx + 1 }}"
                                class="form-image-preview__thumb site-preview-thumb--banner"
                                data-slide-preview-img="{{ $idx }}"
                            >
                            <div class="form-image-preview__info">
                                <span class="form-image-preview__filename" data-slide-preview-name="{{ $idx }}">{{ basename((string) ($slide['image'] ?? '')) }}</span>
                            </div>
                            <button
                                type="button"
                                class="form-image-preview__remove"
                                data-slide-reset-btn="{{ $idx }}"
                                aria-label="Reset gambar Slide {{ $idx + 1 }} ke default"
                                title="Reset gambar ke default"
                                @if (empty($slide['has_custom_image'])) hidden @endif
                            >&times;</button>
                        </div>

                        <div class="form-field-error" id="site-hero-slider-modal-slide-{{ $idx }}-image-error" role="alert" style="display: none;">
                            <svg class="form-error-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                            <span class="form-error-text"></span>
                        </div>
                    </div>

                    @if ($idx === 0)
                        <div class="form-group">
                            <label for="site-slide-{{ $idx }}-subtitle" class="form-label">Subjudul Slide {{ $idx + 1 }}</label>
                            <input
                                type="text"
                                id="site-slide-{{ $idx }}-subtitle"
                                name="slides[{{ $idx }}][subtitle]"
                                class="form-input"
                                maxlength="120"
                                placeholder="Masukkan subjudul..."
                            >
                        </div>
                    @endif

                    <div class="form-group">
                        <label for="site-slide-{{ $idx }}-title" class="form-label">Judul Slide {{ $idx + 1 }}</label>
                        <input
                            type="text"
                            id="site-slide-{{ $idx }}-title"
                            name="slides[{{ $idx }}][title]"
                            class="form-input"
                            maxlength="120"
                            placeholder="Masukkan judul slide..."
                            required
                        >
                        <div class="form-field-error" id="site-hero-slider-modal-slide-{{ $idx }}-title-error" role="alert" style="display: none;">
                            <svg class="form-error-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                            <span class="form-error-text"></span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="site-slide-{{ $idx }}-description" class="form-label">Deskripsi Slide {{ $idx + 1 }}</label>
                        <textarea
                            id="site-slide-{{ $idx }}-description"
                            name="slides[{{ $idx }}][description]"
                            class="form-textarea site-textarea--compact"
                            maxlength="300"
                            rows="3"
                            placeholder="Masukkan deskripsi singkat slide..."
                        ></textarea>
                        <div class="form-field-error" id="site-hero-slider-modal-slide-{{ $idx }}-description-error" role="alert" style="display: none;">
                            <svg class="form-error-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                            <span class="form-error-text"></span>
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="modal__actions">
                <button type="button" class="btn-modal-cancel" data-modal-close>Batal</button>
                <button type="submit" class="btn-modal-submit">Simpan</button>
            </div>
        </div>
    </form>
</x-modal>
