<x-modal id="site-header-modal" class="admin-modal">
    <div class="modal__header">
        <h2 class="modal__title" id="site-header-modal-modal-title">Pengaturan Header</h2>
        <button type="button" class="modal__close" aria-label="Tutup" data-modal-close>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
    </div>

    <div class="modal__divider" aria-hidden="true"></div>

    <form class="modal__form admin-form" data-site-settings-form="header" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="reset_logo" value="0" data-header-reset-input>

        <div class="modal__body">
            <div class="form-field-error" id="site-header-modal-general-error" role="alert" style="display: none; margin-bottom: 16px;">
                <svg class="form-error-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <span class="form-error-text"></span>
            </div>

            <div class="form-group">
                <label for="site-header-logo-input" class="form-label">Logo Header</label>
                <div class="form-file-group">
                    <input
                        type="file"
                        id="site-header-logo-input"
                        name="logo"
                        class="form-file-input"
                        accept=".jpg,.jpeg,.png,.webp,.svg,image/jpeg,image/png,image/webp,image/svg+xml"
                        data-site-file-input="header-logo"
                    >
                    <div class="form-file-custom">
                        <span class="form-file-text" data-site-file-label="header-logo">Pilih File</span>
                    </div>
                </div>
                <span class="form-helper-text">Format JPG, JPEG, PNG, WEBP, atau SVG aman. Maksimal 2 MB. Kosongkan untuk menampilkan teks TP Laboratory.</span>

                <div class="form-image-preview site-preview-visible" data-header-preview-box>
                    <img src="" alt="Preview Logo Header" class="form-image-preview__thumb site-preview-thumb--logo" data-header-preview-img hidden>
                    <span class="site-preview-fallback" data-header-preview-fallback>TP Laboratory</span>
                    <div class="form-image-preview__info">
                        <span class="form-image-preview__filename" data-header-preview-name>Menggunakan teks default</span>
                    </div>
                </div>

                <div class="form-field-error" id="site-header-modal-logo-error" role="alert" style="display: none;">
                    <svg class="form-error-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <span class="form-error-text"></span>
                </div>
            </div>

            <div class="modal__actions">
                <button type="button" class="btn-modal-delete" data-header-reset-btn hidden>Reset</button>
                <button type="button" class="btn-modal-cancel" data-modal-close>Batal</button>
                <button type="submit" class="btn-modal-submit">Simpan</button>
            </div>
        </div>
    </form>
</x-modal>
