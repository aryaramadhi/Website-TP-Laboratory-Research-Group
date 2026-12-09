export const DEFAULT_PREVIEW_MAX_LENGTH = 360;

/**
 * Strip internal gallery placement markers from raw CMS descriptions.
 */
export function stripGalleryMarkers(text) {
    if (typeof text !== 'string') return '';
    return text
        .replace(/\s*\[\[(?:RESEARCH|NEWS|ACHIEVEMENT)_IMAGES\]\]\s*/gi, ' ')
        .replace(/[ \t]{2,}/g, ' ')
        .trim();
}

/**
 * Format a full CMS description into a clean single-paragraph card preview.
 */
export function formatPreviewText(text, maxLength = DEFAULT_PREVIEW_MAX_LENGTH) {
    const normalized = stripGalleryMarkers(text).replace(/\s+/g, ' ').trim();
    if (!normalized || normalized.length <= maxLength) {
        return normalized;
    }

    const sliced = normalized.slice(0, maxLength);
    const lastSpace = sliced.lastIndexOf(' ');
    const base = lastSpace > Math.floor(maxLength * 0.6) ? sliced.slice(0, lastSpace) : sliced;
    return `${base.replace(/[,:;.\-–—\s]+$/, '')}...`;
}
