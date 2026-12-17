<x-modal id="site-hero-banner-modal" class="admin-modal">
    <div class="modal__header">
        <h2 class="modal__title" id="site-hero-banner-modal-modal-title" data-banner-modal-title>Pengaturan Hero Banner</h2>
        <button type="button" class="modal__close" aria-label="Tutup" data-modal-close>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
    </div>

    <div class="modal__divider" aria-hidden="true"></div>

    <form class="modal__form admin-form" data-site-settings-form="hero-banner" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="banner_page" value="" data-banner-page-input>
        <input type="hidden" name="reset_image" value="0" data-banner-reset-input>

        <div class="modal__body">
            <div class="form-field-error" id="site-hero-banner-modal-general-error" role="alert" style="display: none; margin-bottom: 16px;">
                <svg class="form-error-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <span class="form-error-text"></span>
            </div>

            <div class="form-group">
                <label for="site-banner-source-select" class="form-label">Sumber Gambar Hero Banner</label>
                <div class="form-select-group">
                    <select id="site-banner-source-select" name="source" class="form-select" data-banner-source-select>
                        <option value="home" data-banner-home-option>Mengikuti slide Home yang sesuai</option>
                        <option value="custom">Menggunakan gambar khusus halaman</option>
                    </select>
                    <svg class="form-select-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </div>
                <span class="form-helper-text" data-banner-preview-status></span>
            </div>

            <div class="form-group" data-banner-custom-upload-group hidden>
                <label for="site-banner-image-input" class="form-label">Gambar Khusus Halaman</label>
                <div class="form-file-group">
                    <input
                        type="file"
                        id="site-banner-image-input"
                        name="image"
                        class="form-file-input"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        data-banner-file-input
                    >
                    <div class="form-file-custom">
                        <span class="form-file-text" data-banner-file-label>Pilih File</span>
                    </div>
                </div>
                <span class="form-helper-text">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB, minimal 640x360 px (rasio 16:9 direkomendasikan).</span>

                <div class="form-field-error" id="site-hero-banner-modal-image-error" role="alert" style="display: none;">
                    <svg class="form-error-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <span class="form-error-text"></span>
                </div>
            </div>

            <div class="form-group">
                <span class="form-label">Preview Gambar</span>
                <div class="form-image-preview site-preview-visible">
                    <img src="" alt="Preview Hero Banner" class="form-image-preview__thumb site-preview-thumb--banner" data-banner-preview-img>
                    <div class="form-image-preview__info">
                        <span class="form-image-preview__filename" data-banner-preview-name></span>
                    </div>
                </div>
            </div>

            <div class="modal__actions">
                <button type="button" class="btn-modal-delete" data-banner-reset-btn hidden>Reset</button>
                <button type="button" class="btn-modal-cancel" data-modal-close>Batal</button>
                <button type="submit" class="btn-modal-submit">Simpan</button>
            </div>
        </div>
    </form>
</x-modal>
