import { apiClient, extractData } from './client.js';

export async function getSiteSettings(options = {}) {
    return apiClient.get('/site-settings', options);
}

export async function updateHeaderSettings(formData, options = {}) {
    return apiClient.post('/site-settings/header', formData, options);
}

export async function updateFooterSettings(formData, options = {}) {
    return apiClient.post('/site-settings/footer', formData, options);
}

export async function updateHeroSliderSettings(formData, options = {}) {
    return apiClient.post('/site-settings/hero-slider', formData, options);
}

export async function updateHeroBannerSettings(page, formData, options = {}) {
    return apiClient.post(`/site-settings/hero-banner/${encodeURIComponent(page)}`, formData, options);
}

export { extractData };
