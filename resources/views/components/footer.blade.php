@php
    $footer = $siteSettings['footer'] ?? [];
    $footerLogoUrl = $footer['effective_logo_url'] ?? null;
    $footerDescription = $footer['description'] ?? \App\Models\SiteSetting::DEFAULT_FOOTER_DESCRIPTION;
    $footerAddress = trim((string) ($footer['address'] ?? \App\Models\SiteSetting::DEFAULT_FOOTER_ADDRESS));
    if ($footerAddress === '') {
        $footerAddress = \App\Models\SiteSetting::DEFAULT_FOOTER_ADDRESS;
    }
    $footerEmail = $footer['email'] ?? null;
    $footerOrcidUrl = $footer['orcid_url'] ?? null;
    $footerSintaUrl = $footer['sinta_url'] ?? null;
@endphp

<footer class="footer" data-site-footer>
    <div class="footer__container">
        <button
            type="button"
            class="site-edit-btn site-edit-btn--footer"
            data-site-settings-open="footer"
            aria-label="Edit Footer"
            title="Edit Footer"
            data-tooltip="Edit Footer"
        >
            <svg class="site-edit-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path>
                <path d="M15 5l4 4"></path>
            </svg>
        </button>

        <div class="footer__main">
            <div class="footer__col footer__col--brand">
                <div class="footer__brand-identity" data-site-footer-brand>
                    @if ($footerLogoUrl)
                        <img src="{{ $footerLogoUrl }}" alt="TP Laboratory" class="footer__brand-logo" data-site-footer-logo>
                    @else
                        <h2 class="footer__brand-title" data-site-footer-title>TP Laboratory</h2>
                    @endif
                </div>

                <p class="footer__brand-desc" data-site-footer-desc>{{ $footerDescription }}</p>

                <p class="footer__brand-address" data-site-footer-address>{{ $footerAddress }}</p>
            </div>

            <div class="footer__col footer__col--nav">
                <div class="footer__heading-group">
                    <h3 class="footer__heading">NAVIGASI</h3>
                    <div class="footer__heading-bar" aria-hidden="true"></div>
                </div>

                <ul class="footer__nav-list">
                    <li class="footer__nav-item">
                        <a href="{{ url('/') }}" class="footer__nav-link">
                            <img src="{{ asset('images/icons/nav-chevron.png') }}" alt="" class="footer__nav-icon" aria-hidden="true">
                            <span>Beranda</span>
                        </a>
                    </li>
                    <li class="footer__nav-item">
                        <a href="{{ url('/riset') }}" class="footer__nav-link">
                            <img src="{{ asset('images/icons/nav-chevron.png') }}" alt="" class="footer__nav-icon" aria-hidden="true">
                            <span>Katalog Riset</span>
                        </a>
                    </li>
                    <li class="footer__nav-item">
                        <a href="{{ url('/publikasi') }}" class="footer__nav-link">
                            <img src="{{ asset('images/icons/nav-chevron.png') }}" alt="" class="footer__nav-icon" aria-hidden="true">
                            <span>Publikasi</span>
                        </a>
                    </li>
                    <li class="footer__nav-item">
                        <a href="{{ url('/berita') }}" class="footer__nav-link">
                            <img src="{{ asset('images/icons/nav-chevron.png') }}" alt="" class="footer__nav-icon" aria-hidden="true">
                            <span>Berita</span>
                        </a>
                    </li>
                    <li class="footer__nav-item">
                        <a href="{{ url('/prestasi') }}" class="footer__nav-link">
                            <img src="{{ asset('images/icons/nav-chevron.png') }}" alt="" class="footer__nav-icon" aria-hidden="true">
                            <span>Prestasi &amp; Pencapaian</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="footer__col footer__col--contact">
                <div class="footer__heading-group">
                    <h3 class="footer__heading">KONTAK</h3>
                    <div class="footer__heading-bar" aria-hidden="true"></div>
                </div>

                <ul class="footer__contact-list" data-site-footer-contacts>
                    <li class="footer__contact-item" data-site-footer-email-item @if (!$footerEmail) hidden @endif>
                        <img src="{{ asset('images/icons/mail.png') }}" alt="" class="footer__contact-icon" aria-hidden="true">
                        <a href="{{ $footerEmail ? 'mailto:' . $footerEmail : '#' }}" class="footer__contact-link" data-site-footer-email-link>
                            {{ $footerEmail ?? '' }}
                        </a>
                    </li>

                    <li class="footer__contact-item" data-site-footer-orcid-item @if (!$footerOrcidUrl) hidden @endif>
                        <span class="footer__profile-badge footer__profile-badge--orcid" aria-hidden="true">iD</span>
                        <a
                            href="{{ $footerOrcidUrl ?? '#' }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="footer__contact-link footer__contact-link--external"
                            data-site-footer-orcid-link
                        >
                            <span>ORCID</span>
                            <svg class="footer__external-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                                <polyline points="15 3 21 3 21 9"></polyline>
                                <line x1="10" y1="14" x2="21" y2="3"></line>
                            </svg>
                        </a>
                    </li>

                    <li class="footer__contact-item" data-site-footer-sinta-item @if (!$footerSintaUrl) hidden @endif>
                        <span class="footer__profile-badge footer__profile-badge--sinta" aria-hidden="true">S</span>
                        <a
                            href="{{ $footerSintaUrl ?? '#' }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="footer__contact-link footer__contact-link--external"
                            data-site-footer-sinta-link
                        >
                            <span>SINTA</span>
                            <svg class="footer__external-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                                <polyline points="15 3 21 3 21 9"></polyline>
                                <line x1="10" y1="14" x2="21" y2="3"></line>
                            </svg>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="footer__divider" aria-hidden="true"></div>

    <div class="footer__bottom">
        <p class="footer__copyright">
            &copy; 2026 TP Laboratory Research Group. All Rights Reserved.
        </p>
    </div>
</footer>
