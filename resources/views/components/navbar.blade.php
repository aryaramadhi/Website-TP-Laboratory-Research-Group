@php
    $headerLogoUrl = $siteSettings['header']['logo_url'] ?? null;
@endphp

<header class="navbar">
    <div class="navbar__container">
        <div class="navbar__brand-wrap">
            <a href="{{ url('/') }}" class="navbar__brand" data-site-header-brand>
                @if ($headerLogoUrl)
                    <img src="{{ $headerLogoUrl }}" alt="TP Laboratory" class="navbar__brand-logo" data-site-header-logo>
                @else
                    <span class="navbar__brand-text" data-site-header-text>TP Laboratory</span>
                @endif
            </a>

            <button
                type="button"
                class="site-edit-btn site-edit-btn--header"
                data-site-settings-open="header"
                aria-label="Edit Header"
                title="Edit Header"
                data-tooltip="Edit Header"
            >
                <svg class="site-edit-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path>
                    <path d="M15 5l4 4"></path>
                </svg>
            </button>
        </div>

        <button type="button" class="navbar__toggle" aria-label="Toggle navigation" aria-expanded="false" data-nav-toggle>
            <span class="navbar__toggle-bar"></span>
            <span class="navbar__toggle-bar"></span>
            <span class="navbar__toggle-bar"></span>
        </button>

        <nav class="navbar__nav" data-nav-menu>
            <ul class="navbar__list">
                <li class="navbar__item">
                    <a href="{{ url('/') }}" class="navbar__link {{ request()->is('/') ? 'navbar__link--active' : '' }}">Beranda</a>
                </li>
                <li class="navbar__item">
                    <a href="{{ url('/riset') }}" class="navbar__link {{ request()->is('riset*') ? 'navbar__link--active' : '' }}">Katalog Riset</a>
                </li>
                <li class="navbar__item">
                    <a href="{{ url('/publikasi') }}" class="navbar__link {{ request()->is('publikasi*') ? 'navbar__link--active' : '' }}">Publikasi</a>
                </li>
                <li class="navbar__item">
                    <a href="{{ url('/berita') }}" class="navbar__link {{ request()->is('berita*') ? 'navbar__link--active' : '' }}">Berita</a>
                </li>
                <li class="navbar__item">
                    <a href="{{ url('/prestasi') }}" class="navbar__link {{ request()->is('prestasi*') ? 'navbar__link--active' : '' }}">Prestasi &amp; Pencapaian</a>
                </li>
            </ul>

            <div class="navbar__actions">
                <button type="button" class="navbar__user-btn" aria-label="Profil Pengguna" aria-haspopup="true" aria-expanded="false" data-profile-toggle>
                    <img src="{{ asset('images/icons/user.png') }}" alt="User" class="navbar__user-icon">
                </button>
                <x-profile-dropdown />
            </div>
        </nav>
    </div>
</header>
