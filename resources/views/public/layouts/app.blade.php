<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- SEO meta tags --}}
    <title>@yield('seo_title', config('app.name'))</title>
    <meta name="description" content="@yield('seo_description', '')">
    <meta name="keywords"    content="@yield('seo_keywords', '')">

    {{-- Open Graph --}}
    <meta property="og:title"       content="@yield('seo_title', config('app.name'))">
    <meta property="og:description" content="@yield('seo_description', '')">
    <meta property="og:image"       content="@yield('og_image', '')">
    <meta property="og:type"        content="article">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,600;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --teal-50:  #e4f5f2;
            --teal-100: #b3e4dc;
            --teal-600: #0f7b6c;
            --teal-700: #0a6358;
            --teal-900: #042e28;

            --neutral-50:  #f8f7f4;
            --neutral-100: #efefeb;
            --neutral-200: #ddddd8;
            --neutral-400: #9a9a94;
            --neutral-600: #5a5a55;
            --neutral-800: #2c2c28;
            --neutral-900: #181815;

            --accent: #0f7b6c;
            --accent-hover: #0a6358;
            --accent-light: #e4f5f2;

            --font-display: 'Lora', Georgia, serif;
            --font-body: 'DM Sans', system-ui, sans-serif;

            --max-w: 1100px;
            --gutter: clamp(1rem, 4vw, 2rem);
        }

        html { font-size: 16px; }

        body {
            font-family: var(--font-body);
            background: var(--neutral-50);
            color: var(--neutral-800);
            line-height: 1.65;
            -webkit-font-smoothing: antialiased;
        }

        a { color: inherit; text-decoration: none; }
        img { display: block; max-width: 100%; height: auto; }

        /* ── HEADER ── */
        .site-header {
            background: #fff;
            border-bottom: 1px solid var(--neutral-200);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-inner {
            max-width: var(--max-w);
            margin: 0 auto;
            padding: 0 var(--gutter);
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .site-logo {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .site-logo .logo-mark {
            width: 34px;
            height: 34px;
            background: var(--accent);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .site-logo .logo-mark svg {
            width: 18px;
            height: 18px;
            fill: none;
            stroke: #fff;
            stroke-width: 2;
            stroke-linecap: round;
        }

        .site-logo .logo-text {
            font-family: var(--font-display);
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--neutral-900);
            letter-spacing: -0.01em;
        }

        .header-tag {
            font-size: 0.7rem;
            font-weight: 500;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--accent);
            background: var(--accent-light);
            padding: 3px 8px;
            border-radius: 4px;
        }

        /* ── MAIN WRAPPER ── */
        .site-main {
            max-width: var(--max-w);
            margin: 0 auto;
            padding: 2.5rem var(--gutter) 4rem;
        }

        /* ── FOOTER ── */
        .site-footer {
            border-top: 1px solid var(--neutral-200);
            background: #fff;
            padding: 2rem var(--gutter);
            text-align: center;
        }

        .footer-inner {
            max-width: var(--max-w);
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.4rem;
        }

        .footer-name {
            font-family: var(--font-display);
            font-weight: 600;
            font-size: 0.95rem;
            color: var(--neutral-800);
        }

        .footer-copy {
            font-size: 0.8rem;
            color: var(--neutral-400);
        }
    </style>

    @stack('styles')
</head>
<body>

    <header class="site-header">
        <div class="header-inner">
            <a href="{{ route('news.index') }}" class="site-logo">
                <div class="logo-mark">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2v20M2 12h20" />
                    </svg>
                </div>
                <span class="logo-text">{{ config('app.name') }}</span>
            </a>
            <span class="header-tag">Medical News</span>
        </div>
    </header>

    <main class="site-main">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="footer-inner">
            <span class="footer-name">{{ config('app.name') }}</span>
            <span class="footer-copy">&copy; {{ date('Y') }} — All rights reserved</span>
        </div>
    </footer>

</body>
</html>
