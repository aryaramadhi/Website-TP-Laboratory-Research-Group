<x-modal id="site-footer-modal" class="admin-modal">
    <div class="modal__header">
        <h2 class="modal__title" id="site-footer-modal-modal-title">Pengaturan Footer</h2>
        <button type="button" class="modal__close" aria-label="Tutup" data-modal-close>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
    </div>

    <div class="modal__divider" aria-hidden="true"></div>

    <form class="modal__form admin-form" data-site-settings-form="footer" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="reset_logo" value="0" data-footer-reset-input>

        <div class="modal__body">
            <div class="form-field-error" id="site-footer-modal-general-error" role="alert" style="display: none; margin-bottom: 16px;">
                <svg class="form-error-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <span class="form-error-text"></span>
            </div>

            <div class="form-group">
                <label class="site-checkbox-label" for="site-footer-use-header-logo">
                    <input type="checkbox" id="site-footer-use-header-logo" name="use_header_logo" value="1" data-footer-use-header-checkbox>
                    <span>Gunakan Logo Header sebagai Logo Footer</span>
                </label>

                <div data-footer-custom-logo-group>
                    <label for="site-footer-logo-input" class="form-label">Logo Footer Khusus</label>
                    <div class="form-file-group">
                        <input
                            type="file"
                            id="site-footer-logo-input"
                            name="logo"
                            class="form-file-input"
                            accept=".jpg,.jpeg,.png,.webp,.svg,image/jpeg,image/png,image/webp,image/svg+xml"
                            data-site-file-input="footer-logo"
                        >
                        <div class="form-file-custom">
                            <span class="form-file-text" data-site-file-label="footer-logo">Pilih File</span>
                        </div>
                    </div>
                    <span class="form-helper-text">Format JPG, JPEG, PNG, WEBP, atau SVG aman. Maksimal 2 MB.</span>
                    <div class="form-field-error" id="site-footer-modal-logo-error" role="alert" style="display: none;">
                        <svg class="form-error-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                        <span class="form-error-text"></span>
                    </div>
                </div>

                <div class="form-image-preview site-preview-visible" data-footer-preview-box>
                    <img src="" alt="Preview Logo Footer" class="form-image-preview__thumb site-preview-thumb--logo" data-footer-preview-img hidden>
                    <span class="site-preview-fallback" data-footer-preview-fallback>TP Laboratory</span>
                    <div class="form-image-preview__info">
                        <span class="form-image-preview__filename" data-footer-preview-name>Mengikuti Logo Header</span>
                    </div>
                    <button type="button" class="form-image-preview__remove" data-footer-reset-btn aria-label="Hapus logo footer khusus" title="Hapus logo khusus" hidden>&times;</button>
                </div>
            </div>

            <div class="form-group">
                <div class="form-label-row">
                    <label for="site-footer-description" class="form-label" style="margin-bottom: 0;">Deskripsi Singkat TP Laboratory</label>
                    <span class="site-char-counter" data-footer-desc-counter>0 / 350</span>
                </div>
                <textarea
                    id="site-footer-description"
                    name="description"
                    class="form-textarea site-textarea--compact"
                    maxlength="350"
                    rows="3"
                    placeholder="Masukkan deskripsi singkat TP Laboratory..."
                    required
                ></textarea>
                <div class="form-field-error" id="site-footer-modal-description-error" role="alert" style="display: none;">
                    <svg class="form-error-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <span class="form-error-text"></span>
                </div>
            </div>

            <div class="form-group">
                <div class="form-label-row">
                    <label for="site-footer-address" class="form-label" style="margin-bottom: 0;">Alamat</label>
                    <span class="site-char-counter" data-footer-address-counter>0 / 250</span>
                </div>
                <textarea
                    id="site-footer-address"
                    name="address"
                    class="form-textarea site-textarea--compact"
                    maxlength="250"
                    rows="3"
                    placeholder="Masukkan alamat TP Laboratory..."
                    required
                ></textarea>
                <div class="form-field-error" id="site-footer-modal-address-error" role="alert" style="display: none;">
                    <svg class="form-error-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <span class="form-error-text"></span>
                </div>
            </div>

            <div class="form-group">
                <label for="site-footer-email" class="form-label">Email</label>
                <input
                    type="email"
                    id="site-footer-email"
                    name="email"
                    class="form-input"
                    placeholder="nama@institusi.ac.id"
                >
                <div class="form-field-error" id="site-footer-modal-email-error" role="alert" style="display: none;">
                    <svg class="form-error-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <span class="form-error-text"></span>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="site-footer-orcid" class="form-label">ORCID URL</label>
                    <input
                        type="url"
                        id="site-footer-orcid"
                        name="orcid_url"
                        class="form-input"
                        placeholder="https://orcid.org/..."
                    >
                    <div class="form-field-error" id="site-footer-modal-orcid-error" role="alert" style="display: none;">
                        <svg class="form-error-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                        <span class="form-error-text"></span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="site-footer-sinta" class="form-label">SINTA URL</label>
                    <input
                        type="url"
                        id="site-footer-sinta"
                        name="sinta_url"
                        class="form-input"
                        placeholder="https://sinta.kemdiktisaintek.go.id/..."
                    >
                    <div class="form-field-error" id="site-footer-modal-sinta-error" role="alert" style="display: none;">
                        <svg class="form-error-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                        <span class="form-error-text"></span>
                    </div>
                </div>
            </div>

            <div class="modal__actions">
                <button type="button" class="btn-modal-cancel" data-modal-close>Batal</button>
                <button type="submit" class="btn-modal-submit">Simpan</button>
            </div>
        </div>
    </form>
</x-modal>
