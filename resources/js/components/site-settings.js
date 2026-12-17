import { ApiError, extractData } from '../api/client.js';
import {
    getSiteSettings,
    updateHeaderSettings,
    updateFooterSettings,
    updateHeroSliderSettings,
    updateHeroBannerSettings,
} from '../api/site-settings.js';
import {
    openModal,
    closeModal,
    clearModalErrors,
    clearFieldError,
    showFieldError,
    showModalGeneralError,
} from './modal.js';

const MAX_IMAGE_BYTES = 2 * 1024 * 1024;
const HERO_MIN_WIDTH = 640;
const HERO_MIN_HEIGHT = 360;

const LOGO_ALLOWED_EXTS = ['jpg', 'jpeg', 'png', 'webp', 'svg'];
const LOGO_ALLOWED_MIMES = ['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml'];
const HERO_ALLOWED_EXTS = ['jpg', 'jpeg', 'png', 'webp'];
const HERO_ALLOWED_MIMES = ['image/jpeg', 'image/png', 'image/webp'];

const BANNER_MODAL_TITLES = {
    riset: 'Pengaturan Hero Katalog Riset',
    publikasi: 'Pengaturan Hero Publikasi',
    berita: 'Pengaturan Hero Berita',
    prestasi: 'Pengaturan Hero Prestasi',
};

const BANNER_SOURCE_LABELS = {
    riset: 'Slide Katalog Riset pada Home',
    publikasi: 'Slide Publikasi pada Home',
    berita: 'Slide Berita pada Home',
    prestasi: 'Slide Prestasi pada Home',
};

let currentSettings = null;
let toastTimer = null;
const objectUrls = new Set();

function trackObjectUrl(url) {
    if (url) {
        objectUrls.add(url);
    }
    return url;
}

function revokeAllObjectUrls() {
    objectUrls.forEach((url) => {
        try {
            URL.revokeObjectURL(url);
        } catch {}
    });
    objectUrls.clear();
}

function getFileExtension(file) {
    if (!file || typeof file.name !== 'string') return '';
    const parts = file.name.toLowerCase().split('.');
    return parts.length > 1 ? parts.pop() : '';
}

function extractFilename(pathOrUrl) {
    if (!pathOrUrl || typeof pathOrUrl !== 'string') return '';
    const clean = pathOrUrl.split('?')[0].split('#')[0];
    const parts = clean.split('/');
    return parts[parts.length - 1] || clean;
}

function isValidSafeHttpUrl(raw) {
    if (!raw || typeof raw !== 'string') return true;
    const trimmed = raw.trim();
    if (!trimmed) return true;
    if (/[\x00-\x1F\x7F<>"'`\s]/.test(trimmed)) return false;
    if (/^(javascript|vbscript|data):/i.test(trimmed) || trimmed.startsWith('//')) return false;
    try {
        const parsed = new URL(trimmed);
        return parsed.protocol === 'http:' || parsed.protocol === 'https:';
    } catch {
        return false;
    }
}

function isValidEmail(raw) {
    if (!raw || typeof raw !== 'string') return true;
    const trimmed = raw.trim();
    if (!trimmed) return true;
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(trimmed);
}

function validateLogoFile(file) {
    return new Promise((resolve) => {
        if (!file) {
            resolve({ valid: true, message: null, previewUrl: null });
            return;
        }

        const ext = getFileExtension(file);
        const mime = (file.type || '').toLowerCase();
        if (!LOGO_ALLOWED_EXTS.includes(ext) || (mime && !LOGO_ALLOWED_MIMES.includes(mime))) {
            resolve({ valid: false, message: 'Format gambar harus JPG, JPEG, PNG, WEBP, atau SVG.', previewUrl: null });
            return;
        }

        if (file.size > MAX_IMAGE_BYTES) {
            resolve({ valid: false, message: 'Ukuran gambar maksimal 2 MB.', previewUrl: null });
            return;
        }

        const previewUrl = trackObjectUrl(URL.createObjectURL(file));
        const img = new Image();
        img.onload = () => resolve({ valid: true, message: null, previewUrl });
        img.onerror = () => resolve({ valid: false, message: 'File tidak dapat dibaca sebagai gambar yang valid.', previewUrl: null });
        img.src = previewUrl;
    });
}

function validateHeroImageFile(file) {
    return new Promise((resolve) => {
        if (!file) {
            resolve({ valid: true, message: null, previewUrl: null });
            return;
        }

        const ext = getFileExtension(file);
        const mime = (file.type || '').toLowerCase();
        if (!HERO_ALLOWED_EXTS.includes(ext) || (mime && !HERO_ALLOWED_MIMES.includes(mime))) {
            resolve({ valid: false, message: 'Format gambar harus JPG, JPEG, PNG, atau WEBP.', previewUrl: null });
            return;
        }

        if (file.size > MAX_IMAGE_BYTES) {
            resolve({ valid: false, message: 'Ukuran gambar maksimal 2 MB.', previewUrl: null });
            return;
        }

        const previewUrl = trackObjectUrl(URL.createObjectURL(file));
        const img = new Image();
        img.onload = () => {
            if (img.naturalWidth < HERO_MIN_WIDTH || img.naturalHeight < HERO_MIN_HEIGHT) {
                resolve({
                    valid: false,
                    message: `Resolusi gambar terlalu kecil (${img.naturalWidth}x${img.naturalHeight}px). Minimal ${HERO_MIN_WIDTH}x${HERO_MIN_HEIGHT} piksel; rasio 16:9 direkomendasikan.`,
                    previewUrl: null,
                });
                return;
            }
            resolve({ valid: true, message: null, previewUrl });
        };
        img.onerror = () => {
            resolve({ valid: false, message: 'File tidak dapat dibaca sebagai gambar yang valid.', previewUrl: null });
        };
        img.src = previewUrl;
    });
}

function showToast(message, isError = false) {
    const toast = document.getElementById('site-settings-toast');
    if (!toast || !message) return;

    toast.textContent = message;
    toast.classList.toggle('site-toast--error', Boolean(isError));
    toast.hidden = false;
    toast.removeAttribute('hidden');

    if (toastTimer) {
        clearTimeout(toastTimer);
    }
    toastTimer = setTimeout(() => {
        toast.hidden = true;
        toast.setAttribute('hidden', '');
    }, 4000);
}

function readInitialSettings() {
    const scriptEl = document.getElementById('site-settings-initial-data');
    if (!scriptEl) return null;
    try {
        const parsed = JSON.parse(scriptEl.textContent || '{}');
        return parsed && typeof parsed === 'object' ? parsed : null;
    } catch {
        return null;
    }
}

async function ensureLatestSettings() {
    try {
        const response = await getSiteSettings();
        const data = extractData(response);
        if (data && typeof data === 'object') {
            currentSettings = data;
            return currentSettings;
        }
    } catch {
        // Fall back to initial SSR payload when offline or transient failure occurs.
    }
    if (!currentSettings) {
        currentSettings = readInitialSettings();
    }
    return currentSettings;
}

function closeOtherOpenModals(exceptId) {
    document.querySelectorAll('[data-modal]').forEach((modal) => {
        if (!modal.hidden && modal.id !== exceptId) {
            closeModal(modal);
        }
    });
}

function applySettingsToDom(settings) {
    if (!settings || typeof settings !== 'object') return;
    currentSettings = settings;

    const brandLink = document.querySelector('[data-site-header-brand]');
    if (brandLink && settings.header) {
        brandLink.innerHTML = '';
        if (settings.header.logo_url) {
            const img = document.createElement('img');
            img.src = settings.header.logo_url;
            img.alt = 'TP Laboratory';
            img.className = 'navbar__brand-logo';
            img.setAttribute('data-site-header-logo', '');
            brandLink.appendChild(img);
        } else {
            const span = document.createElement('span');
            span.className = 'navbar__brand-text';
            span.setAttribute('data-site-header-text', '');
            span.textContent = 'TP Laboratory';
            brandLink.appendChild(span);
        }
    }

    if (settings.footer) {
        const footerBrand = document.querySelector('[data-site-footer-brand]');
        if (footerBrand) {
            footerBrand.innerHTML = '';
            if (settings.footer.effective_logo_url) {
                const img = document.createElement('img');
                img.src = settings.footer.effective_logo_url;
                img.alt = 'TP Laboratory';
                img.className = 'footer__brand-logo';
                img.setAttribute('data-site-footer-logo', '');
                footerBrand.appendChild(img);
            } else {
                const h2 = document.createElement('h2');
                h2.className = 'footer__brand-title';
                h2.setAttribute('data-site-footer-title', '');
                h2.textContent = 'TP Laboratory';
                footerBrand.appendChild(h2);
            }
        }

        const descEl = document.querySelector('[data-site-footer-desc]');
        if (descEl) {
            descEl.textContent = settings.footer.description || '';
        }

        const addressEl = document.querySelector('[data-site-footer-address]');
        if (addressEl) {
            addressEl.textContent = (settings.footer.address || '').trim();
        }

        const emailItem = document.querySelector('[data-site-footer-email-item]');
        const emailLink = document.querySelector('[data-site-footer-email-link]');
        if (emailItem && emailLink) {
            const email = (settings.footer.email || '').trim();
            if (email) {
                emailLink.href = `mailto:${email}`;
                emailLink.textContent = email;
                emailItem.hidden = false;
            } else {
                emailLink.href = '#';
                emailLink.textContent = '';
                emailItem.hidden = true;
            }
        }

        const orcidItem = document.querySelector('[data-site-footer-orcid-item]');
        const orcidLink = document.querySelector('[data-site-footer-orcid-link]');
        if (orcidItem && orcidLink) {
            const orcid = (settings.footer.orcid_url || '').trim();
            if (orcid && isValidSafeHttpUrl(orcid)) {
                orcidLink.href = orcid;
                orcidItem.hidden = false;
            } else {
                orcidLink.href = '#';
                orcidItem.hidden = true;
            }
        }

        const sintaItem = document.querySelector('[data-site-footer-sinta-item]');
        const sintaLink = document.querySelector('[data-site-footer-sinta-link]');
        if (sintaItem && sintaLink) {
            const sinta = (settings.footer.sinta_url || '').trim();
            if (sinta && isValidSafeHttpUrl(sinta)) {
                sintaLink.href = sinta;
                sintaItem.hidden = false;
            } else {
                sintaLink.href = '#';
                sintaItem.hidden = true;
            }
        }
    }

    if (Array.isArray(settings.hero_slides)) {
        settings.hero_slides.forEach((slide, idx) => {
            const slideEl = document.querySelector(`[data-hero-slider] [data-slide-index="${idx}"]`);
            if (!slideEl) return;

            if (slide.image_url) {
                slideEl.style.backgroundImage = `url('${slide.image_url}')`;
            }

            const subtitleEl = slideEl.querySelector('[data-slide-subtitle]');
            if (subtitleEl) {
                const sub = (slide.subtitle || '').trim();
                subtitleEl.textContent = sub;
                subtitleEl.hidden = sub === '';
            }

            const titleEl = slideEl.querySelector('[data-slide-title]');
            if (titleEl) {
                titleEl.textContent = slide.title || '';
            }

            const descEl = slideEl.querySelector('[data-slide-desc]');
            if (descEl) {
                const desc = (slide.description || '').trim();
                descEl.textContent = desc;
                descEl.hidden = desc === '';
            }
        });
    }

    if (settings.hero_banners) {
        document.querySelectorAll('[data-hero-banner-page]').forEach((section) => {
            const page = section.dataset.heroBannerPage;
            const banner = settings.hero_banners[page];
            if (banner && banner.effective_image_url) {
                section.style.backgroundImage = `url('${banner.effective_image_url}')`;
            }
        });
    }
}

function updateHeaderPreview(modal, { url, label, showReset }) {
    const img = modal.querySelector('[data-header-preview-img]');
    const fallback = modal.querySelector('[data-header-preview-fallback]');
    const nameEl = modal.querySelector('[data-header-preview-name]');
    const resetBtn = modal.querySelector('[data-header-reset-btn]');

    if (url) {
        if (img) {
            img.src = url;
            img.hidden = false;
        }
        if (fallback) fallback.hidden = true;
    } else {
        if (img) {
            img.src = '';
            img.hidden = true;
        }
        if (fallback) fallback.hidden = false;
    }

    if (nameEl) nameEl.textContent = label;
    if (resetBtn) resetBtn.hidden = !showReset;
}

function populateHeaderModal(settings) {
    const modal = document.getElementById('site-header-modal');
    if (!modal || !settings?.header) return;

    clearModalErrors(modal);
    revokeAllObjectUrls();

    const fileInput = modal.querySelector('#site-header-logo-input');
    const fileLabel = modal.querySelector('[data-site-file-label="header-logo"]');
    const resetInput = modal.querySelector('[data-header-reset-input]');

    if (fileInput) fileInput.value = '';
    if (fileLabel) fileLabel.textContent = 'Pilih File';
    if (resetInput) resetInput.value = '0';

    const existingUrl = settings.header.logo_url || null;
    updateHeaderPreview(modal, {
        url: existingUrl,
        label: existingUrl ? extractFilename(existingUrl) : 'Menggunakan teks default',
        showReset: Boolean(existingUrl),
    });
}

function updateFooterPreview(modal, settings, previewOverrideUrl = null) {
    const useHeaderCheckbox = modal.querySelector('[data-footer-use-header-checkbox]');
    const customLogoGroup = modal.querySelector('[data-footer-custom-logo-group]');
    const fileInput = modal.querySelector('#site-footer-logo-input');
    const resetInput = modal.querySelector('[data-footer-reset-input]');
    const img = modal.querySelector('[data-footer-preview-img]');
    const fallback = modal.querySelector('[data-footer-preview-fallback]');
    const nameEl = modal.querySelector('[data-footer-preview-name]');
    const resetBtn = modal.querySelector('[data-footer-reset-btn]');

    const useHeader = Boolean(useHeaderCheckbox?.checked);
    if (customLogoGroup) {
        customLogoGroup.hidden = useHeader;
    }

    const headerLogoUrl = settings?.header?.logo_url || null;
    const savedFooterLogoUrl = settings?.footer?.logo_url || null;
    const isReset = resetInput?.value === '1';
    const selectedFile = !useHeader && fileInput?.files?.[0] ? fileInput.files[0] : null;

    let displayUrl = null;
    let label = 'Menggunakan teks default';
    let showReset = false;

    if (useHeader) {
        displayUrl = headerLogoUrl;
        label = headerLogoUrl ? `Logo Header (${extractFilename(headerLogoUrl)})` : 'Mengikuti Logo Header (teks default)';
    } else if (selectedFile && previewOverrideUrl) {
        displayUrl = previewOverrideUrl;
        label = selectedFile.name;
        showReset = true;
    } else if (!isReset && savedFooterLogoUrl) {
        displayUrl = savedFooterLogoUrl;
        label = extractFilename(savedFooterLogoUrl);
        showReset = true;
    } else if (headerLogoUrl) {
        displayUrl = headerLogoUrl;
        label = `Fallback ke Logo Header (${extractFilename(headerLogoUrl)})`;
    }

    if (displayUrl) {
        if (img) {
            img.src = displayUrl;
            img.hidden = false;
        }
        if (fallback) fallback.hidden = true;
    } else {
        if (img) {
            img.src = '';
            img.hidden = true;
        }
        if (fallback) fallback.hidden = false;
    }

    if (nameEl) nameEl.textContent = label;
    if (resetBtn) resetBtn.hidden = !showReset;
}

function updateFooterCharCounters(modal) {
    const descInput = modal.querySelector('#site-footer-description');
    const addrInput = modal.querySelector('#site-footer-address');
    const descCounter = modal.querySelector('[data-footer-desc-counter]');
    const addrCounter = modal.querySelector('[data-footer-address-counter]');

    if (descInput && descCounter) {
        const len = descInput.value.length;
        descCounter.textContent = `${len} / 350`;
        descCounter.classList.toggle('is-near-limit', len >= 320);
    }

    if (addrInput && addrCounter) {
        const len = addrInput.value.length;
        addrCounter.textContent = `${len} / 250`;
        addrCounter.classList.toggle('is-near-limit', len >= 225);
    }
}

function populateFooterModal(settings) {
    const modal = document.getElementById('site-footer-modal');
    if (!modal || !settings?.footer) return;

    clearModalErrors(modal);
    revokeAllObjectUrls();

    const f = settings.footer;
    const useHeaderCheckbox = modal.querySelector('[data-footer-use-header-checkbox]');
    const fileInput = modal.querySelector('#site-footer-logo-input');
    const fileLabel = modal.querySelector('[data-site-file-label="footer-logo"]');
    const resetInput = modal.querySelector('[data-footer-reset-input]');
    const descInput = modal.querySelector('#site-footer-description');
    const addrInput = modal.querySelector('#site-footer-address');
    const emailInput = modal.querySelector('#site-footer-email');
    const orcidInput = modal.querySelector('#site-footer-orcid');
    const sintaInput = modal.querySelector('#site-footer-sinta');

    if (useHeaderCheckbox) useHeaderCheckbox.checked = Boolean(f.use_header_logo);
    if (fileInput) fileInput.value = '';
    if (fileLabel) fileLabel.textContent = 'Pilih File';
    if (resetInput) resetInput.value = '0';
    if (descInput) descInput.value = f.description || '';
    if (addrInput) addrInput.value = f.address || '';
    if (emailInput) emailInput.value = f.email || '';
    if (orcidInput) orcidInput.value = f.orcid_url || '';
    if (sintaInput) sintaInput.value = f.sinta_url || '';

    updateFooterPreview(modal, settings);
    updateFooterCharCounters(modal);
}

function activateSlideTab(modal, targetIndex) {
    modal.querySelectorAll('[data-slide-tab]').forEach((tab) => {
        const isActive = Number(tab.dataset.slideTab) === targetIndex;
        tab.classList.toggle('is-active', isActive);
        tab.setAttribute('aria-selected', isActive ? 'true' : 'false');
    });

    modal.querySelectorAll('[data-slide-panel]').forEach((panel) => {
        const isMatch = Number(panel.dataset.slidePanel) === targetIndex;
        panel.hidden = !isMatch;
    });
}

function populateHeroSliderModal(settings) {
    const modal = document.getElementById('site-hero-slider-modal');
    if (!modal || !Array.isArray(settings?.hero_slides)) return;

    clearModalErrors(modal);
    revokeAllObjectUrls();

    settings.hero_slides.forEach((slide, idx) => {
        const previewImg = modal.querySelector(`[data-slide-preview-img="${idx}"]`);
        const previewName = modal.querySelector(`[data-slide-preview-name="${idx}"]`);
        const fileInput = modal.querySelector(`[data-slide-file-input="${idx}"]`);
        const fileLabel = modal.querySelector(`[data-slide-file-label="${idx}"]`);
        const resetInput = modal.querySelector(`[data-slide-reset-input="${idx}"]`);
        const resetBtn = modal.querySelector(`[data-slide-reset-btn="${idx}"]`);
        const subtitleInput = modal.querySelector(`#site-slide-${idx}-subtitle`);
        const titleInput = modal.querySelector(`#site-slide-${idx}-title`);
        const descInput = modal.querySelector(`#site-slide-${idx}-description`);

        if (previewImg) previewImg.src = slide.image_url || '';
        if (previewName) previewName.textContent = extractFilename(slide.image_url || slide.image || '');
        if (fileInput) fileInput.value = '';
        if (fileLabel) fileLabel.textContent = 'Pilih File';
        if (resetInput) resetInput.value = '0';
        if (resetBtn) resetBtn.hidden = !slide.has_custom_image;
        if (subtitleInput) subtitleInput.value = slide.subtitle || '';
        if (titleInput) titleInput.value = slide.title || '';
        if (descInput) descInput.value = slide.description || '';
    });

    activateSlideTab(modal, 0);
}

function updateHeroBannerPreview(modal, settings, page, previewOverrideUrl = null) {
    const banner = settings?.hero_banners?.[page];
    if (!banner) return;

    const sourceLabel = banner.home_slide_label || BANNER_SOURCE_LABELS[page] || 'Slide Home';
    const slideNumber = banner.home_slide_number ? ` (Slide ${banner.home_slide_number})` : '';
    const homeOption = modal.querySelector('[data-banner-home-option]');
    if (homeOption) {
        homeOption.textContent = `Mengikuti ${sourceLabel}${slideNumber}`;
    }

    const source = modal.querySelector('[data-banner-source-select]')?.value || 'home';
    const uploadGroup = modal.querySelector('[data-banner-custom-upload-group]');
    const fileInput = modal.querySelector('[data-banner-file-input]');
    const resetInput = modal.querySelector('[data-banner-reset-input]');
    const resetBtn = modal.querySelector('[data-banner-reset-btn]');
    const previewImg = modal.querySelector('[data-banner-preview-img]');
    const previewName = modal.querySelector('[data-banner-preview-name]');
    const statusText = modal.querySelector('[data-banner-preview-status]');

    if (uploadGroup) uploadGroup.hidden = source !== 'custom';

    const selectedFile = source === 'custom' && fileInput?.files?.[0] ? fileInput.files[0] : null;
    const isReset = resetInput?.value === '1';

    if (source === 'home') {
        if (previewImg) previewImg.src = banner.home_image_url || '';
        if (previewName) previewName.textContent = `${extractFilename(banner.home_image_url || '')} (${sourceLabel})`;
        if (statusText) statusText.textContent = `Sumber gambar: ${sourceLabel}.`;
        if (resetBtn) resetBtn.hidden = true;
    } else if (selectedFile && previewOverrideUrl) {
        if (previewImg) previewImg.src = previewOverrideUrl;
        if (previewName) previewName.textContent = selectedFile.name;
        if (statusText) statusText.textContent = `Sumber gambar: Gambar khusus halaman (berbeda dari ${sourceLabel}).`;
        if (resetBtn) resetBtn.hidden = false;
    } else if (!isReset && banner.custom_image_url) {
        if (previewImg) previewImg.src = banner.custom_image_url;
        if (previewName) previewName.textContent = extractFilename(banner.custom_image_url);
        if (statusText) statusText.textContent = `Sumber gambar: Gambar khusus halaman (berbeda dari ${sourceLabel}).`;
        if (resetBtn) resetBtn.hidden = false;
    } else {
        if (previewImg) previewImg.src = banner.home_image_url || '';
        if (previewName) previewName.textContent = `${extractFilename(banner.home_image_url || '')} (${sourceLabel})`;
        if (statusText) statusText.textContent = `Unggah gambar khusus untuk mengganti ${sourceLabel} (maksimal 2 MB).`;
        if (resetBtn) resetBtn.hidden = true;
    }
}

function populateHeroBannerModal(settings, page) {
    const modal = document.getElementById('site-hero-banner-modal');
    if (!modal || !settings?.hero_banners?.[page]) return;

    clearModalErrors(modal);
    revokeAllObjectUrls();

    const banner = settings.hero_banners[page];
    const titleEl = modal.querySelector('[data-banner-modal-title]');
    const pageInput = modal.querySelector('[data-banner-page-input]');
    const resetInput = modal.querySelector('[data-banner-reset-input]');
    const fileInput = modal.querySelector('[data-banner-file-input]');
    const fileLabel = modal.querySelector('[data-banner-file-label]');
    const sourceSelect = modal.querySelector('[data-banner-source-select]');

    if (titleEl) titleEl.textContent = BANNER_MODAL_TITLES[page] || 'Pengaturan Hero Banner';
    if (pageInput) pageInput.value = page;
    if (resetInput) resetInput.value = '0';
    if (fileInput) fileInput.value = '';
    if (fileLabel) fileLabel.textContent = 'Pilih File';
    if (sourceSelect) {
        sourceSelect.value = (banner.source === 'custom' && banner.custom_image_url) ? 'custom' : 'home';
    }

    updateHeroBannerPreview(modal, settings, page);
}

function handleApiErrors(err, modal, modalId, fieldMap = {}) {
    if (err instanceof ApiError) {
        if (err.status === 401 || err.status === 403) {
            showModalGeneralError(modal, modalId, err.data?.message || 'Sesi admin tidak valid. Silakan masuk kembali.');
            return;
        }
        if (err.status === 422 && err.data?.errors) {
            let firstFocused = false;
            Object.entries(err.data.errors).forEach(([key, messages]) => {
                const msg = Array.isArray(messages) ? messages[0] : String(messages);
                const mapped = fieldMap[key];
                if (mapped) {
                    const input = modal.querySelector(mapped.input);
                    showFieldError(input || modal, mapped.errorId, msg);
                    if (mapped.onError) mapped.onError();
                    if (!firstFocused && input?.focus) {
                        input.focus();
                        firstFocused = true;
                    }
                } else {
                    showModalGeneralError(modal, modalId, msg);
                }
            });
            return;
        }
        showModalGeneralError(modal, modalId, err.data?.message || err.message || 'Gagal menyimpan pengaturan.');
        return;
    }
    showModalGeneralError(modal, modalId, 'Terjadi kesalahan jaringan. Silakan coba lagi.');
}

async function submitHeaderForm(form) {
    const modal = form.closest('[data-modal]');
    const modalId = modal.id;
    clearModalErrors(modal);

    const fileInput = form.querySelector('#site-header-logo-input');
    const resetInput = form.querySelector('[data-header-reset-input]');
    const file = fileInput?.files?.[0] || null;

    if (file && resetInput?.value !== '1') {
        const check = await validateLogoFile(file);
        if (!check.valid) {
            showFieldError(fileInput, 'site-header-modal-logo-error', check.message);
            return;
        }
    }

    const formData = new FormData();
    formData.append('reset_logo', resetInput?.value === '1' ? '1' : '0');
    if (file && resetInput?.value !== '1') {
        formData.append('logo', file);
    }

    const submitBtn = form.querySelector('.btn-modal-submit');
    const originalText = submitBtn?.textContent || 'Simpan';
    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Menyimpan...';
    }

    try {
        const res = await updateHeaderSettings(formData);
        const updated = extractData(res);
        applySettingsToDom(updated);
        closeModal(modal);
        showToast(res?.message || 'Pengaturan Header berhasil disimpan.');
    } catch (err) {
        handleApiErrors(err, modal, modalId, {
            logo: { input: '#site-header-logo-input', errorId: 'site-header-modal-logo-error' },
        });
    } finally {
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
        }
    }
}

async function submitFooterForm(form) {
    const modal = form.closest('[data-modal]');
    const modalId = modal.id;
    clearModalErrors(modal);

    const useHeader = Boolean(form.querySelector('[data-footer-use-header-checkbox]')?.checked);
    const resetInput = form.querySelector('[data-footer-reset-input]');
    const fileInput = form.querySelector('#site-footer-logo-input');
    const descInput = form.querySelector('#site-footer-description');
    const addrInput = form.querySelector('#site-footer-address');
    const emailInput = form.querySelector('#site-footer-email');
    const orcidInput = form.querySelector('#site-footer-orcid');
    const sintaInput = form.querySelector('#site-footer-sinta');

    let hasError = false;
    const descVal = (descInput?.value || '').trim();
    const addrVal = (addrInput?.value || '').trim();
    const emailVal = (emailInput?.value || '').trim();
    const orcidVal = (orcidInput?.value || '').trim();
    const sintaVal = (sintaInput?.value || '').trim();

    if (!descVal) {
        showFieldError(descInput, 'site-footer-modal-description-error', 'Deskripsi singkat TP Laboratory wajib diisi.');
        hasError = true;
    } else if (descVal.length > 350) {
        showFieldError(descInput, 'site-footer-modal-description-error', 'Deskripsi singkat maksimal 350 karakter.');
        hasError = true;
    }

    if (!addrVal) {
        showFieldError(addrInput, 'site-footer-modal-address-error', 'Alamat TP Laboratory wajib diisi.');
        hasError = true;
    } else if (addrVal.length > 250) {
        showFieldError(addrInput, 'site-footer-modal-address-error', 'Alamat maksimal 250 karakter.');
        hasError = true;
    }

    if (emailVal && !isValidEmail(emailVal)) {
        showFieldError(emailInput, 'site-footer-modal-email-error', 'Format alamat email tidak valid.');
        hasError = true;
    }

    if (orcidVal && !isValidSafeHttpUrl(orcidVal)) {
        showFieldError(orcidInput, 'site-footer-modal-orcid-error', 'ORCID harus berupa URL http:// atau https:// yang valid.');
        hasError = true;
    }

    if (sintaVal && !isValidSafeHttpUrl(sintaVal)) {
        showFieldError(sintaInput, 'site-footer-modal-sinta-error', 'SINTA harus berupa URL http:// atau https:// yang valid.');
        hasError = true;
    }

    const file = !useHeader && fileInput?.files?.[0] ? fileInput.files[0] : null;
    if (file && resetInput?.value !== '1') {
        const check = await validateLogoFile(file);
        if (!check.valid) {
            showFieldError(fileInput, 'site-footer-modal-logo-error', check.message);
            hasError = true;
        }
    }

    if (hasError) return;

    const formData = new FormData();
    formData.append('use_header_logo', useHeader ? '1' : '0');
    formData.append('reset_logo', resetInput?.value === '1' ? '1' : '0');
    formData.append('description', descVal);
    formData.append('address', addrVal);
    formData.append('email', emailVal);
    formData.append('orcid_url', orcidVal);
    formData.append('sinta_url', sintaVal);
    if (file && resetInput?.value !== '1') {
        formData.append('logo', file);
    }

    const submitBtn = form.querySelector('.btn-modal-submit');
    const originalText = submitBtn?.textContent || 'Simpan';
    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Menyimpan...';
    }

    try {
        const res = await updateFooterSettings(formData);
        const updated = extractData(res);
        applySettingsToDom(updated);
        closeModal(modal);
        showToast(res?.message || 'Pengaturan Footer berhasil disimpan.');
    } catch (err) {
        handleApiErrors(err, modal, modalId, {
            logo: { input: '#site-footer-logo-input', errorId: 'site-footer-modal-logo-error' },
            description: { input: '#site-footer-description', errorId: 'site-footer-modal-description-error' },
            address: { input: '#site-footer-address', errorId: 'site-footer-modal-address-error' },
            email: { input: '#site-footer-email', errorId: 'site-footer-modal-email-error' },
            orcid_url: { input: '#site-footer-orcid', errorId: 'site-footer-modal-orcid-error' },
            sinta_url: { input: '#site-footer-sinta', errorId: 'site-footer-modal-sinta-error' },
        });
    } finally {
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
        }
    }
}

async function submitHeroSliderForm(form) {
    const modal = form.closest('[data-modal]');
    const modalId = modal.id;
    clearModalErrors(modal);

    const panels = Array.from(form.querySelectorAll('[data-slide-panel]'));
    const formData = new FormData();
    const fieldMap = {};

    for (const panel of panels) {
        const idx = Number(panel.dataset.slidePanel);
        const titleInput = panel.querySelector(`#site-slide-${idx}-title`);
        const subtitleInput = panel.querySelector(`#site-slide-${idx}-subtitle`);
        const descInput = panel.querySelector(`#site-slide-${idx}-description`);
        const fileInput = panel.querySelector(`[data-slide-file-input="${idx}"]`);
        const resetInput = panel.querySelector(`[data-slide-reset-input="${idx}"]`);

        fieldMap[`slides.${idx}.title`] = {
            input: `#site-slide-${idx}-title`,
            errorId: `site-hero-slider-modal-slide-${idx}-title-error`,
            onError: () => activateSlideTab(modal, idx),
        };
        fieldMap[`slides.${idx}.description`] = {
            input: `#site-slide-${idx}-description`,
            errorId: `site-hero-slider-modal-slide-${idx}-description-error`,
            onError: () => activateSlideTab(modal, idx),
        };
        fieldMap[`slides.${idx}.image`] = {
            input: `#site-slide-${idx}-image`,
            errorId: `site-hero-slider-modal-slide-${idx}-image-error`,
            onError: () => activateSlideTab(modal, idx),
        };

        const titleVal = (titleInput?.value || '').trim();
        if (!titleVal) {
            activateSlideTab(modal, idx);
            showFieldError(titleInput, `site-hero-slider-modal-slide-${idx}-title-error`, `Judul Slide ${idx + 1} wajib diisi.`);
            titleInput?.focus();
            return;
        }

        const file = fileInput?.files?.[0] || null;
        if (file && resetInput?.value !== '1') {
            const check = await validateHeroImageFile(file);
            if (!check.valid) {
                activateSlideTab(modal, idx);
                showFieldError(fileInput, `site-hero-slider-modal-slide-${idx}-image-error`, check.message);
                return;
            }
            formData.append(`slides[${idx}][image]`, file);
        }

        formData.append(`slides[${idx}][title]`, titleVal);
        if (subtitleInput) {
            formData.append(`slides[${idx}][subtitle]`, (subtitleInput.value || '').trim());
        }
        formData.append(`slides[${idx}][description]`, (descInput?.value || '').trim());
        formData.append(`slides[${idx}][reset_image]`, resetInput?.value === '1' ? '1' : '0');
    }

    const submitBtn = form.querySelector('.btn-modal-submit');
    const originalText = submitBtn?.textContent || 'Simpan';
    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Menyimpan...';
    }

    try {
        const res = await updateHeroSliderSettings(formData);
        const updated = extractData(res);
        applySettingsToDom(updated);
        closeModal(modal);
        showToast(res?.message || 'Pengaturan Hero Slider Home berhasil disimpan.');
    } catch (err) {
        handleApiErrors(err, modal, modalId, fieldMap);
    } finally {
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
        }
    }
}

async function submitHeroBannerForm(form) {
    const modal = form.closest('[data-modal]');
    const modalId = modal.id;
    clearModalErrors(modal);

    const page = form.querySelector('[data-banner-page-input]')?.value || '';
    const source = form.querySelector('[data-banner-source-select]')?.value || 'home';
    const resetInput = form.querySelector('[data-banner-reset-input]');
    const fileInput = form.querySelector('[data-banner-file-input]');
    const file = source === 'custom' && fileInput?.files?.[0] ? fileInput.files[0] : null;
    const existingCustom = currentSettings?.hero_banners?.[page]?.custom_image_url || null;

    if (source === 'custom' && !file && (!existingCustom || resetInput?.value === '1')) {
        showFieldError(
            fileInput,
            'site-hero-banner-modal-image-error',
            'Unggah gambar khusus halaman terlebih dahulu atau pilih mengikuti gambar Home.'
        );
        return;
    }

    if (file) {
        const check = await validateHeroImageFile(file);
        if (!check.valid) {
            showFieldError(fileInput, 'site-hero-banner-modal-image-error', check.message);
            return;
        }
    }

    const formData = new FormData();
    formData.append('source', source);
    formData.append('reset_image', resetInput?.value === '1' ? '1' : '0');
    if (file) {
        formData.append('image', file);
    }

    const submitBtn = form.querySelector('.btn-modal-submit');
    const originalText = submitBtn?.textContent || 'Simpan';
    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Menyimpan...';
    }

    try {
        const res = await updateHeroBannerSettings(page, formData);
        const updated = extractData(res);
        applySettingsToDom(updated);
        closeModal(modal);
        showToast(res?.message || 'Pengaturan Hero Banner berhasil disimpan.');
    } catch (err) {
        handleApiErrors(err, modal, modalId, {
            image: { input: '#site-banner-image-input', errorId: 'site-hero-banner-modal-image-error' },
        });
    } finally {
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
        }
    }
}

export function initSiteSettings() {
    currentSettings = readInitialSettings();

    document.addEventListener('click', async (e) => {
        const trigger = e.target.closest('[data-site-settings-open]');
        if (trigger) {
            if (!document.body.classList.contains('is-admin')) {
                return;
            }
            e.preventDefault();
            e.stopPropagation();

            const target = trigger.dataset.siteSettingsOpen;
            const settings = await ensureLatestSettings();
            if (!settings) return;

            if (target === 'header') {
                closeOtherOpenModals('site-header-modal');
                populateHeaderModal(settings);
                openModal('site-header-modal');
            } else if (target === 'footer') {
                closeOtherOpenModals('site-footer-modal');
                populateFooterModal(settings);
                openModal('site-footer-modal');
            } else if (target === 'hero-slider') {
                closeOtherOpenModals('site-hero-slider-modal');
                populateHeroSliderModal(settings);
                openModal('site-hero-slider-modal');
            } else if (target === 'hero-banner') {
                const page = trigger.dataset.bannerPage;
                if (!page) return;
                closeOtherOpenModals('site-hero-banner-modal');
                populateHeroBannerModal(settings, page);
                openModal('site-hero-banner-modal');
            }
            return;
        }

        const slideTab = e.target.closest('[data-slide-tab]');
        if (slideTab) {
            const modal = slideTab.closest('#site-hero-slider-modal');
            if (modal) {
                activateSlideTab(modal, Number(slideTab.dataset.slideTab));
            }
            return;
        }

        const headerResetBtn = e.target.closest('[data-header-reset-btn]');
        if (headerResetBtn) {
            const modal = document.getElementById('site-header-modal');
            if (!modal) return;
            const fileInput = modal.querySelector('#site-header-logo-input');
            const fileLabel = modal.querySelector('[data-site-file-label="header-logo"]');
            const resetInput = modal.querySelector('[data-header-reset-input]');
            if (fileInput) fileInput.value = '';
            if (fileLabel) fileLabel.textContent = 'Pilih File';
            if (resetInput) resetInput.value = '1';
            clearFieldError(fileInput, 'site-header-modal-logo-error');
            updateHeaderPreview(modal, {
                url: null,
                label: 'Akan direset ke teks TP Laboratory',
                showReset: false,
            });
            return;
        }

        const footerResetBtn = e.target.closest('[data-footer-reset-btn]');
        if (footerResetBtn) {
            const modal = document.getElementById('site-footer-modal');
            if (!modal) return;
            const fileInput = modal.querySelector('#site-footer-logo-input');
            const fileLabel = modal.querySelector('[data-site-file-label="footer-logo"]');
            const resetInput = modal.querySelector('[data-footer-reset-input]');
            if (fileInput) fileInput.value = '';
            if (fileLabel) fileLabel.textContent = 'Pilih File';
            if (resetInput) resetInput.value = '1';
            clearFieldError(fileInput, 'site-footer-modal-logo-error');
            updateFooterPreview(modal, currentSettings);
            return;
        }

        const slideResetBtn = e.target.closest('[data-slide-reset-btn]');
        if (slideResetBtn) {
            const idx = Number(slideResetBtn.dataset.slideResetBtn);
            const modal = document.getElementById('site-hero-slider-modal');
            if (!modal) return;
            const slide = currentSettings?.hero_slides?.[idx];
            const fileInput = modal.querySelector(`[data-slide-file-input="${idx}"]`);
            const fileLabel = modal.querySelector(`[data-slide-file-label="${idx}"]`);
            const resetInput = modal.querySelector(`[data-slide-reset-input="${idx}"]`);
            const previewImg = modal.querySelector(`[data-slide-preview-img="${idx}"]`);
            const previewName = modal.querySelector(`[data-slide-preview-name="${idx}"]`);
            if (fileInput) fileInput.value = '';
            if (fileLabel) fileLabel.textContent = 'Pilih File';
            if (resetInput) resetInput.value = '1';
            if (slide?.default_image) {
                const defaultUrl = `/${slide.default_image.replace(/^\/+/, '')}`;
                if (previewImg) previewImg.src = defaultUrl;
                if (previewName) previewName.textContent = extractFilename(defaultUrl);
            }
            slideResetBtn.hidden = true;
            clearFieldError(fileInput, `site-hero-slider-modal-slide-${idx}-image-error`);
            return;
        }

        const bannerResetBtn = e.target.closest('[data-banner-reset-btn]');
        if (bannerResetBtn) {
            const modal = document.getElementById('site-hero-banner-modal');
            if (!modal) return;
            const page = modal.querySelector('[data-banner-page-input]')?.value || '';
            const sourceSelect = modal.querySelector('[data-banner-source-select]');
            const fileInput = modal.querySelector('[data-banner-file-input]');
            const fileLabel = modal.querySelector('[data-banner-file-label]');
            const resetInput = modal.querySelector('[data-banner-reset-input]');
            if (fileInput) fileInput.value = '';
            if (fileLabel) fileLabel.textContent = 'Pilih File';
            if (resetInput) resetInput.value = '1';
            if (sourceSelect) sourceSelect.value = 'home';
            clearFieldError(fileInput, 'site-hero-banner-modal-image-error');
            updateHeroBannerPreview(modal, currentSettings, page);
        }
    });

    document.addEventListener('change', async (e) => {
        const headerLogoInput = e.target.closest('[data-site-file-input="header-logo"]');
        if (headerLogoInput) {
            const modal = document.getElementById('site-header-modal');
            const file = headerLogoInput.files?.[0] || null;
            const fileLabel = modal?.querySelector('[data-site-file-label="header-logo"]');
            const resetInput = modal?.querySelector('[data-header-reset-input]');
            clearFieldError(headerLogoInput, 'site-header-modal-logo-error');

            if (!file) return;
            const check = await validateLogoFile(file);
            if (!check.valid) {
                headerLogoInput.value = '';
                if (fileLabel) fileLabel.textContent = 'Pilih File';
                showFieldError(headerLogoInput, 'site-header-modal-logo-error', check.message);
                return;
            }

            if (resetInput) resetInput.value = '0';
            if (fileLabel) fileLabel.textContent = file.name;
            updateHeaderPreview(modal, {
                url: check.previewUrl,
                label: file.name,
                showReset: true,
            });
            return;
        }

        const footerUseHeader = e.target.closest('[data-footer-use-header-checkbox]');
        if (footerUseHeader) {
            const modal = document.getElementById('site-footer-modal');
            if (modal) updateFooterPreview(modal, currentSettings);
            return;
        }

        const footerLogoInput = e.target.closest('[data-site-file-input="footer-logo"]');
        if (footerLogoInput) {
            const modal = document.getElementById('site-footer-modal');
            const file = footerLogoInput.files?.[0] || null;
            const fileLabel = modal?.querySelector('[data-site-file-label="footer-logo"]');
            const resetInput = modal?.querySelector('[data-footer-reset-input]');
            clearFieldError(footerLogoInput, 'site-footer-modal-logo-error');

            if (!file) return;
            const check = await validateLogoFile(file);
            if (!check.valid) {
                footerLogoInput.value = '';
                if (fileLabel) fileLabel.textContent = 'Pilih File';
                showFieldError(footerLogoInput, 'site-footer-modal-logo-error', check.message);
                return;
            }

            if (resetInput) resetInput.value = '0';
            if (fileLabel) fileLabel.textContent = file.name;
            updateFooterPreview(modal, currentSettings, check.previewUrl);
            return;
        }

        const slideFileInput = e.target.closest('[data-slide-file-input]');
        if (slideFileInput) {
            const idx = Number(slideFileInput.dataset.slideFileInput);
            const modal = document.getElementById('site-hero-slider-modal');
            const file = slideFileInput.files?.[0] || null;
            const fileLabel = modal?.querySelector(`[data-slide-file-label="${idx}"]`);
            const previewImg = modal?.querySelector(`[data-slide-preview-img="${idx}"]`);
            const previewName = modal?.querySelector(`[data-slide-preview-name="${idx}"]`);
            const resetInput = modal?.querySelector(`[data-slide-reset-input="${idx}"]`);
            const resetBtn = modal?.querySelector(`[data-slide-reset-btn="${idx}"]`);
            clearFieldError(slideFileInput, `site-hero-slider-modal-slide-${idx}-image-error`);

            if (!file) return;
            const check = await validateHeroImageFile(file);
            if (!check.valid) {
                slideFileInput.value = '';
                if (fileLabel) fileLabel.textContent = 'Pilih File';
                showFieldError(slideFileInput, `site-hero-slider-modal-slide-${idx}-image-error`, check.message);
                return;
            }

            if (resetInput) resetInput.value = '0';
            if (fileLabel) fileLabel.textContent = file.name;
            if (previewImg && check.previewUrl) previewImg.src = check.previewUrl;
            if (previewName) previewName.textContent = file.name;
            if (resetBtn) resetBtn.hidden = false;
            return;
        }

        const bannerSelect = e.target.closest('[data-banner-source-select]');
        if (bannerSelect) {
            const modal = document.getElementById('site-hero-banner-modal');
            const page = modal?.querySelector('[data-banner-page-input]')?.value || '';
            const resetInput = modal?.querySelector('[data-banner-reset-input]');
            if (bannerSelect.value === 'custom' && resetInput) {
                resetInput.value = '0';
            }
            clearFieldError(modal?.querySelector('[data-banner-file-input]'), 'site-hero-banner-modal-image-error');
            if (modal) updateHeroBannerPreview(modal, currentSettings, page);
            return;
        }

        const bannerFileInput = e.target.closest('[data-banner-file-input]');
        if (bannerFileInput) {
            const modal = document.getElementById('site-hero-banner-modal');
            const page = modal?.querySelector('[data-banner-page-input]')?.value || '';
            const file = bannerFileInput.files?.[0] || null;
            const fileLabel = modal?.querySelector('[data-banner-file-label]');
            const resetInput = modal?.querySelector('[data-banner-reset-input]');
            clearFieldError(bannerFileInput, 'site-hero-banner-modal-image-error');

            if (!file) return;
            const check = await validateHeroImageFile(file);
            if (!check.valid) {
                bannerFileInput.value = '';
                if (fileLabel) fileLabel.textContent = 'Pilih File';
                showFieldError(bannerFileInput, 'site-hero-banner-modal-image-error', check.message);
                return;
            }

            if (resetInput) resetInput.value = '0';
            if (fileLabel) fileLabel.textContent = file.name;
            updateHeroBannerPreview(modal, currentSettings, page, check.previewUrl);
        }
    });

    document.addEventListener('input', (e) => {
        if (e.target.matches('#site-footer-description, #site-footer-address')) {
            const modal = document.getElementById('site-footer-modal');
            if (modal) updateFooterCharCounters(modal);
        }
    });

    document.addEventListener('submit', async (e) => {
        const form = e.target.closest('[data-site-settings-form]');
        if (!form) return;

        e.preventDefault();
        if (!document.body.classList.contains('is-admin')) {
            return;
        }

        const formType = form.dataset.siteSettingsForm;
        if (formType === 'header') {
            await submitHeaderForm(form);
        } else if (formType === 'footer') {
            await submitFooterForm(form);
        } else if (formType === 'hero-slider') {
            await submitHeroSliderForm(form);
        } else if (formType === 'hero-banner') {
            await submitHeroBannerForm(form);
        }
    });
}
