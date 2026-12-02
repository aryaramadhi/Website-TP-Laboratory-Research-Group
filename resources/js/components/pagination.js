function escapeHtml(value) {
    if (value === null || value === undefined) return '';
    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

export function getPageFromUrl(search = null) {
    const queryString = search !== null
        ? String(search)
        : (typeof window !== 'undefined' ? window.location.search : '');

    const params = new URLSearchParams(queryString);
    const parsed = Number.parseInt(params.get('page') || '', 10);
    return Number.isInteger(parsed) && parsed > 0 ? parsed : 1;
}

export function buildPageUrl(page, locationObj = null) {
    const targetLocation = locationObj || (typeof window !== 'undefined' ? window.location : null);
    const pathname = targetLocation?.pathname || '/';
    const search = targetLocation?.search || '';
    const hash = targetLocation?.hash || '';

    const params = new URLSearchParams(search);
    const safePage = Number.isInteger(page) && page > 1 ? page : 1;

    if (safePage <= 1) {
        params.delete('page');
    } else {
        params.set('page', String(safePage));
    }

    const queryString = params.toString();
    return `${pathname}${queryString ? `?${queryString}` : ''}${hash}`;
}

export function syncPageUrl(page, mode = 'push') {
    if (typeof window === 'undefined' || !window.history) return;

    const nextUrl = buildPageUrl(page, window.location);
    const currentUrl = `${window.location.pathname}${window.location.search}${window.location.hash}`;

    if (nextUrl === currentUrl) return;

    if (mode === 'replace') {
        window.history.replaceState({ page }, '', nextUrl);
    } else {
        window.history.pushState({ page }, '', nextUrl);
    }
}

export function extractPaginationMeta(response, fallbackPerPage = 5) {
    const meta = response && typeof response === 'object' && !Array.isArray(response)
        ? response.meta
        : null;

    if (!meta || typeof meta !== 'object') {
        return null;
    }

    const currentPage = Number.parseInt(meta.current_page, 10);
    const lastPage = Number.parseInt(meta.last_page, 10);
    const perPage = Number.parseInt(meta.per_page, 10);
    const total = Number.parseInt(meta.total, 10);
    const from = meta.from !== null && meta.from !== undefined ? Number.parseInt(meta.from, 10) : null;
    const to = meta.to !== null && meta.to !== undefined ? Number.parseInt(meta.to, 10) : null;

    return {
        currentPage: Number.isInteger(currentPage) && currentPage > 0 ? currentPage : 1,
        lastPage: Number.isInteger(lastPage) && lastPage > 0 ? lastPage : 1,
        perPage: Number.isInteger(perPage) && perPage > 0 ? perPage : fallbackPerPage,
        total: Number.isInteger(total) && total >= 0 ? total : 0,
        from: Number.isInteger(from) && from > 0 ? from : null,
        to: Number.isInteger(to) && to > 0 ? to : null,
    };
}

export function buildPageRange(currentPage, lastPage) {
    if (!Number.isInteger(lastPage) || lastPage <= 1) {
        return [];
    }

    if (lastPage <= 7) {
        return Array.from({ length: lastPage }, (_, index) => index + 1);
    }

    const pages = new Set([1, lastPage, currentPage - 1, currentPage, currentPage + 1]);
    if (currentPage <= 3) {
        pages.add(2);
        pages.add(3);
        pages.add(4);
    } else if (currentPage >= lastPage - 2) {
        pages.add(lastPage - 3);
        pages.add(lastPage - 2);
        pages.add(lastPage - 1);
    }

    const sorted = Array.from(pages)
        .filter((page) => page >= 1 && page <= lastPage)
        .sort((a, b) => a - b);

    const range = [];
    for (let i = 0; i < sorted.length; i += 1) {
        if (i > 0 && sorted[i] - sorted[i - 1] > 1) {
            range.push('ellipsis');
        }
        range.push(sorted[i]);
    }

    return range;
}

export function scrollCatalogIntoView(anchorEl) {
    if (typeof window === 'undefined' || !anchorEl || typeof anchorEl.getBoundingClientRect !== 'function') {
        return;
    }

    const reducedMotion = typeof window.matchMedia === 'function'
        && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const rect = anchorEl.getBoundingClientRect();
    const targetTop = Math.max(0, rect.top + window.scrollY - 96);

    window.scrollTo({
        top: targetTop,
        behavior: reducedMotion ? 'auto' : 'smooth',
    });
}

export function clearPagination(container) {
    if (!container) return;
    container.innerHTML = '';
    container.hidden = true;
}

export function renderPagination(container, meta, options = {}) {
    if (!container) return;

    const {
        ariaLabel = 'Navigasi halaman katalog',
        itemLabel = 'item',
        onPageChange = null,
    } = options;

    if (!meta || meta.lastPage <= 1 || meta.total <= meta.perPage) {
        clearPagination(container);
        return;
    }

    const { currentPage, lastPage, total, from, to } = meta;
    const range = buildPageRange(currentPage, lastPage);

    const prevIcon = '<svg class="catalog-pagination__icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12.5 15l-5-5 5-5"></path></svg>';
    const nextIcon = '<svg class="catalog-pagination__icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7.5 15l5-5-5-5"></path></svg>';

    const prevHtml = currentPage > 1
        ? `<a class="catalog-pagination__btn catalog-pagination__btn--nav" href="${escapeHtml(buildPageUrl(currentPage - 1))}" data-page="${currentPage - 1}" rel="prev" aria-label="Halaman sebelumnya">${prevIcon}<span class="catalog-pagination__nav-label">Sebelumnya</span></a>`
        : `<span class="catalog-pagination__btn catalog-pagination__btn--nav catalog-pagination__btn--disabled" aria-disabled="true">${prevIcon}<span class="catalog-pagination__nav-label">Sebelumnya</span></span>`;

    const nextHtml = currentPage < lastPage
        ? `<a class="catalog-pagination__btn catalog-pagination__btn--nav" href="${escapeHtml(buildPageUrl(currentPage + 1))}" data-page="${currentPage + 1}" rel="next" aria-label="Halaman berikutnya"><span class="catalog-pagination__nav-label">Berikutnya</span>${nextIcon}</a>`
        : `<span class="catalog-pagination__btn catalog-pagination__btn--nav catalog-pagination__btn--disabled" aria-disabled="true"><span class="catalog-pagination__nav-label">Berikutnya</span>${nextIcon}</span>`;

    const pagesHtml = range.map((entry) => {
        if (entry === 'ellipsis') {
            return '<li class="catalog-pagination__item"><span class="catalog-pagination__ellipsis" aria-hidden="true">&hellip;</span></li>';
        }

        if (entry === currentPage) {
            return `<li class="catalog-pagination__item"><span class="catalog-pagination__btn catalog-pagination__btn--active" aria-current="page">${entry}</span></li>`;
        }

        return `<li class="catalog-pagination__item"><a class="catalog-pagination__btn" href="${escapeHtml(buildPageUrl(entry))}" data-page="${entry}" aria-label="Halaman ${entry}">${entry}</a></li>`;
    }).join('');

    const summaryHtml = from && to
        ? `<p class="catalog-pagination__summary">Menampilkan ${from}-${to} dari ${total} ${escapeHtml(itemLabel)}</p>`
        : '';

    container.innerHTML = `
        <nav class="catalog-pagination__nav" aria-label="${escapeHtml(ariaLabel)}">
            <ul class="catalog-pagination__list">
                <li class="catalog-pagination__item">${prevHtml}</li>
                ${pagesHtml}
                <li class="catalog-pagination__item">${nextHtml}</li>
            </ul>
            ${summaryHtml}
        </nav>
    `;
    container.hidden = false;

    container.__onPageChange = typeof onPageChange === 'function' ? onPageChange : null;

    if (!container.dataset.boundPagination) {
        container.dataset.boundPagination = 'true';
        container.addEventListener('click', (event) => {
            if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
                return;
            }

            const link = event.target.closest('a[data-page]');
            if (!link || !container.contains(link)) return;

            const nextPage = Number.parseInt(link.dataset.page || '', 10);
            if (!Number.isInteger(nextPage) || nextPage < 1) return;

            event.preventDefault();
            if (typeof container.__onPageChange === 'function') {
                container.__onPageChange(nextPage);
            }
        });
    }
}

export default {
    getPageFromUrl,
    buildPageUrl,
    syncPageUrl,
    extractPaginationMeta,
    buildPageRange,
    scrollCatalogIntoView,
    clearPagination,
    renderPagination,
};
