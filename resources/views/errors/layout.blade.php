<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('description', 'TP Laboratory Research Group adalah kelompok riset terapan di bidang energi terbarukan yang berfokus pada teknologi Building-Integrated Photovoltaics (BIPV).')">
    <title>@yield('title', 'Pemberitahuan | TP Laboratory')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css'])
    @else
        <style>
            * { box-sizing: border-box; margin: 0; padding: 0; }
            body { min-height: 100vh; display: flex; flex-direction: column; font-family: 'Nunito', system-ui, sans-serif; color: #1c1c1b; background: #f1f1ea; }
            .error-main { flex: 1 0 auto; display: flex; align-items: center; justify-content: center; padding: 48px 24px; }
            .error-section { width: 100%; max-width: 620px; }
            .error-card { background: #ffffff; border: 1px solid #cbcbc5; border-radius: 24px; padding: 40px 32px; text-align: center; display: flex; flex-direction: column; align-items: center; }
            .error-card__code { font-size: 14px; font-weight: 700; color: #58492d; background: #f1f1ea; border-radius: 999px; padding: 4px 14px; margin-bottom: 14px; }
            .error-card__title { font-size: 28px; font-weight: 700; margin-bottom: 12px; }
            .error-card__message { font-size: 16px; line-height: 1.65; color: #656565; margin-bottom: 28px; }
            .button { display: inline-flex; align-items: center; justify-content: center; background: #a98e5c; color: #ffffff; border-radius: 12px; padding: 12px 24px; font-weight: 700; text-decoration: none; }
        </style>
    @endif
</head>
<body class="error-body" data-page="error">
    <x-navbar />

    <main class="main error-main">
        <section class="error-section" aria-labelledby="error-page-title">
            <div class="error-card">
                @yield('icon')

                <span class="error-card__code">Error @yield('code')</span>

                <h1 class="error-card__title" id="error-page-title">
                    @yield('heading')
                </h1>

                <p class="error-card__message">
                    @yield('message')
                </p>

                <div class="error-card__actions">
                    <a href="{{ url('/') }}" class="button error-card__btn">
                        <span>Kembali ke Beranda</span>
                    </a>
                </div>
            </div>
        </section>
    </main>

    <x-footer />

    <script>
        (function () {
            const toggle = document.querySelector('[data-nav-toggle]');
            const menu = document.querySelector('[data-nav-menu]');
            if (!toggle || !menu) {
                return;
            }
            toggle.addEventListener('click', function () {
                const isOpen = menu.classList.toggle('navbar__nav--open');
                toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });
        })();
    </script>
</body>
</html>
