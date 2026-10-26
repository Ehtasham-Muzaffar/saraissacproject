<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      @cart-updated.window="cartCount = $event.detail.count"
      x-data="{
          mobileMenuOpen: false,
          searchOpen: false,
          cartCount: {{ count(session('cart', [])) }},
          shopDropdownOpen: false,
          sideCartOpen: false
      }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- SEO Meta --}}
    @php
        $siteTitle = \App\Models\Setting::get('site_title', 'Sara & Issac');
        $siteTagline = \App\Models\Setting::get('site_tagline', 'Luxury Pret & Handcrafted Jewelry');
        $defaultMetaTitle = \App\Models\Setting::get('meta_title', $siteTitle . ' — ' . $siteTagline);
        $defaultMetaDesc = \App\Models\Setting::get('meta_description', 'Discover premium Pakistani clothing and exquisite handcrafted jewelry. Free shipping across Pakistan on orders above Rs. 5,000.');
        $defaultKeywords = \App\Models\Setting::get('meta_keywords', 'Pakistani fashion, luxury clothes, jewelry Pakistan, premium clothing, Sara Issac, bridal jewelry');
        $customFavicon = \App\Models\Setting::get('site_favicon');
        $gaId = \App\Models\Setting::get('google_analytics_id');
    @endphp
    <title>@yield('title', $title ?? $defaultMetaTitle)</title>
    <meta name="description" content="@yield('meta_description', $metaDescription ?? $defaultMetaDesc)">
    <meta name="keywords" content="@yield('meta_keywords', $defaultKeywords)">
    <meta name="robots" content="index, follow">
    <meta name="google-site-verification" content="google0212a8a33be736b6">
    <meta property="og:title" content="@yield('title', $title ?? $defaultMetaTitle)">
    <meta property="og:description" content="@yield('meta_description', $metaDescription ?? $defaultMetaDesc)">
    <meta property="og:type" content="website">
    @php
        $canonicalHost = request()->getHost();
        $isLiveDomain = !in_array($canonicalHost, ['localhost', '127.0.0.1']);
        $canonicalScheme = $isLiveDomain ? 'https://' : (request()->isSecure() ? 'https://' : 'http://');
        if (request()->is('/')) {
            $canonicalUrl = $canonicalScheme . $canonicalHost . '/';
        } else {
            $canonicalUrl = $canonicalScheme . $canonicalHost . '/' . ltrim(request()->path(), '/');
        }
    @endphp
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">

    {{-- Favicons --}}
    @if($customFavicon)
        <link rel="icon" href="{{ $customFavicon }}">
        <link rel="shortcut icon" href="{{ $customFavicon }}">
        <link rel="apple-touch-icon" href="{{ $customFavicon }}">
    @else
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
        <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
        <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">
    @endif

    @if($gaId)
        <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $gaId }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '{{ $gaId }}');
        </script>
    @endif

    {{-- Google Fonts: Preconnect & Non-Blocking Asynchronous Loading --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    </noscript>

    {{-- Preload Largest Contentful Paint (LCP) Hero Banner --}}
    <link rel="preload" as="image" href="/images/hero-banner-new.webp" type="image/webp" fetchpriority="high">

    {{-- Alpine.js CDN --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- Vite compiled CSS & JS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- ================================================================ --}}
    {{-- SARA & ISSAC DESIGN SYSTEM — EMERALD + GOLD 2026 EDITION        --}}
    {{-- ================================================================ --}}
    <style>
        /* ── Design Tokens ─────────────────────────────────────────── */
        :root {
            --c-emerald:     #064E3B;
            --c-emerald-mid: #047857;
            --c-emerald-lt:  #ECFDF5;
            --c-gold:        #D4AF37;
            --c-gold-lt:     #FBF5D8;
            --c-gold-dk:     #9a7a22;
            --c-white:       #FFFFFF;
            --c-offwhite:    #F9FAFB;
            --c-gray:        #6B7280;
            --c-dark:        #111827;
            --c-border:      #E5E7EB;
            --shadow-card:   0 2px 16px rgba(0,0,0,0.07), 0 1px 4px rgba(0,0,0,0.04);
            --shadow-hover:  0 12px 40px rgba(6,78,59,0.14), 0 2px 8px rgba(6,78,59,0.06);
            --transition:    0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* ── Font Utilities ─────────────────────────────────────────── */
        .font-heading  { font-family: 'Playfair Display', Georgia, serif; }
        .font-display  { font-family: 'Cinzel', serif; }
        .font-body     { font-family: 'Inter', 'Plus Jakarta Sans', sans-serif; }

        /* ── Announcement Ticker ────────────────────────────────────── */
        @keyframes ticker {
            0%   { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }
        .ticker-animate { animation: ticker 32s linear infinite; white-space: nowrap; }

        /* ── Nav Link Underline Animation ───────────────────────────── */
        .nav-link {
            position: relative;
            padding-bottom: 3px;
            font-size: 0.875rem;
            font-weight: 500;
            color: #374151;
            transition: color var(--transition);
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0;
            width: 0; height: 2px;
            background: var(--c-gold);
            border-radius: 2px;
            transition: width var(--transition);
        }
        .nav-link:hover,
        .nav-link.active        { color: var(--c-emerald); }
        .nav-link:hover::after,
        .nav-link.active::after { width: 100%; }

        /* ── Buttons ────────────────────────────────────────────────── */
        .btn-gold {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #D4AF37 0%, #f0d060 50%, #D4AF37 100%);
            background-size: 200% auto;
            color: var(--c-emerald);
            font-weight: 700;
            letter-spacing: 0.06em;
            border: none;
            cursor: pointer;
            transition: background-position 0.5s ease, transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-gold:hover {
            background-position: right center;
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(212,175,55,0.45);
        }

        .btn-emerald {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--c-emerald);
            color: #ffffff;
            font-weight: 700;
            letter-spacing: 0.05em;
            border: 2px solid var(--c-emerald);
            cursor: pointer;
            transition: background var(--transition), color var(--transition), transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-emerald:hover {
            background: #053d2e;
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(6,78,59,0.35);
        }

        .btn-outline-emerald {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: transparent;
            color: white;
            font-weight: 700;
            letter-spacing: 0.05em;
            border: 2px solid rgba(255,255,255,0.85);
            cursor: pointer;
            transition: background var(--transition), color var(--transition), transform 0.2s ease;
        }
        .btn-outline-emerald:hover {
            background: white;
            color: var(--c-emerald);
            transform: translateY(-2px);
        }

        /* ── Product Cards ──────────────────────────────────────────── */
        .product-card {
            transition: transform var(--transition), box-shadow var(--transition), border-color var(--transition);
        }
        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-hover);
            border-color: var(--c-gold) !important;
        }
        .product-card:hover .card-image { transform: scale(1.06); }
        .card-image { transition: transform 0.55s cubic-bezier(0.4, 0, 0.2, 1); }
        .card-overlay {
            opacity: 0;
            transition: opacity var(--transition);
        }
        .product-card:hover .card-overlay { opacity: 1; }

        /* ── WhatsApp Button Pulse ──────────────────────────────────── */
        @keyframes waPulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(37,211,102,0.55); }
            60%       { box-shadow: 0 0 0 14px rgba(37,211,102,0); }
        }
        .wa-fab { animation: waPulse 2.8s ease-in-out infinite; }

        /* ── Scroll Reveal ──────────────────────────────────────────── */
        @keyframes slideReveal {
            from { opacity: 0; transform: translateY(32px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .scroll-reveal { opacity: 0; }
        .scroll-reveal.revealed { animation: slideReveal 0.65s cubic-bezier(0.4,0,0.2,1) forwards; }

        /* ── Slow Ken Burns Zoom (Hero image) ──────────────────────── */
        @keyframes slowZoom {
            from { transform: scale(1); }
            to   { transform: scale(1.08); }
        }
        .hero-zoom { animation: slowZoom 22s ease-in-out infinite alternate; }

        /* ── Category Card Hover ────────────────────────────────────── */
        .cat-card { transition: transform var(--transition), box-shadow var(--transition); }
        .cat-card:hover { transform: translateY(-6px); }
        .cat-card .cat-image { transition: transform 0.7s ease; }
        .cat-card:hover .cat-image { transform: scale(1.08); }

        /* ── Gold Divider Rule ──────────────────────────────────────── */
        .gold-rule {
            width: 64px; height: 3px;
            background: linear-gradient(90deg, var(--c-gold), #f0d060, var(--c-gold));
            border-radius: 9999px;
            margin: 0 auto;
        }

        /* ── Scrollbar ──────────────────────────────────────────────── */
        ::-webkit-scrollbar       { width: 6px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: var(--c-gold); border-radius: 3px; }

        /* ── Hide until Alpine loads ────────────────────────────────── */
        [x-cloak] { display: none !important; }

        /* ── Trust Badge ────────────────────────────────────────────── */
        .trust-badge {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
            padding: 1.75rem 1.25rem;
            border-radius: 1.25rem;
            background: white;
            box-shadow: var(--shadow-card);
            text-align: center;
            transition: box-shadow var(--transition), transform var(--transition);
            border: 1px solid #f0f0f0;
        }
        .trust-badge:hover {
            box-shadow: 0 8px 32px rgba(6,78,59,0.12);
            transform: translateY(-4px);
        }

        /* ── Footer Links ───────────────────────────────────────────── */
        .footer-link {
            color: rgba(255,255,255,0.55);
            font-size: 0.875rem;
            transition: color 0.25s ease, padding-left 0.25s ease;
            display: inline-block;
        }
        .footer-link:hover { color: var(--c-gold); padding-left: 4px; }

        /* ── Glassmorphism Header ───────────────────────────────────── */
        .header-glass {
            background: rgba(255,255,255,0.97);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }

        /* ── Shop Dropdown ──────────────────────────────────────────── */
        .shop-dropdown {
            min-width: 200px;
            background: white;
            border-radius: 1rem;
            box-shadow: 0 20px 60px rgba(0,0,0,0.12);
            border: 1px solid var(--c-border);
        }

        /* ── Newsletter Input Focus ─────────────────────────────────── */
        .newsletter-input:focus {
            outline: none;
            border-color: var(--c-gold) !important;
            box-shadow: 0 0 0 3px rgba(212,175,55,0.2);
        }

        /* ── Hero CTA pulse ─────────────────────────────────────────── */
        @keyframes ctaPulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(212,175,55,0.5); }
            50%       { box-shadow: 0 0 0 12px rgba(212,175,55,0); }
        }
        .cta-pulse:hover { animation: ctaPulse 1.8s ease-in-out 3; }
        /* Animations */
        @keyframes shine {
            100% { left: 125%; }
        }
        .animate-shine { animation: shine 1.5s infinite; }
    </style>

    {{ $head ?? '' }}
</head>

<body class="font-body antialiased bg-white text-gray-800 overflow-x-hidden">

    @include('partials.store-header')

    <main id="main-content">
        @yield('content', $slot ?? '')
    </main>

    @include('partials.store-footer')

    {{-- ════════════════════════════════ --}}
    {{-- FLOATING WHATSAPP FAB BUTTON    --}}
    {{-- ════════════════════════════════ --}}
    <a href="{{ \App\Models\Setting::getWhatsAppLink('Hello! I found your store and I\'d like to inquire about a product.') }}"
       target="_blank"
       rel="noopener noreferrer"
       id="whatsapp-fab"
       aria-label="Chat with us on WhatsApp"
       class="wa-fab fixed bottom-6 right-6 z-50 flex items-center justify-center w-14 h-14 rounded-full shadow-xl transition-transform hover:scale-110"
       style="background:#25D366;">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-7 h-7 fill-white">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
        </svg>
    </a>

    {{-- Side Cart --}}
    @include('partials.side-cart')

    {{-- Back to Top --}}
    <button id="back-to-top"
            onclick="window.scrollTo({top:0,behavior:'smooth'})"
            aria-label="Back to top"
            class="fixed bottom-24 right-6 z-40 w-10 h-10 rounded-full shadow-lg flex items-center justify-center opacity-0 pointer-events-none transition-all duration-300 hover:scale-110"
            style="background: var(--c-emerald); color: white;">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="18 15 12 9 6 15"></polyline>
        </svg>
    </button>

    <script>
        /* ── Cart AJAX ────────────────────── */
        window.updateCart = function(form) {
            const formData = new FormData(form);
            const data = Object.fromEntries(formData.entries());
            
            fetch(form.action, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    window.dispatchEvent(new CustomEvent('cart-updated', { detail: { count: data.cartCount } }));
                    document.getElementById('cart-drawer-content').innerHTML = data.cartHtml;
                }
            })
            .catch(err => console.error('Error updating cart:', err));
        };

        /* ── Back to Top ──────────────────── */
        const btt = document.getElementById('back-to-top');
        window.addEventListener('scroll', () => {
            btt.style.opacity       = window.scrollY > 450 ? '1' : '0';
            btt.style.pointerEvents = window.scrollY > 450 ? 'auto' : 'none';
        }, { passive: true });

        /* ── Scroll Reveal Observer ───────── */
        const revealObs = new IntersectionObserver((entries) => {
            entries.forEach((entry, i) => {
                if (entry.isIntersecting) {
                    setTimeout(() => entry.target.classList.add('revealed'), i * 90);
                    revealObs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });

        document.querySelectorAll('.scroll-reveal').forEach(el => revealObs.observe(el));
    </script>

    @stack('scripts')
</body>
</html>
