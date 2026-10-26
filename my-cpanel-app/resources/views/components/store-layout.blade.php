<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ mobileMenuOpen: false, searchOpen: false, cartCount: 0 }">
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
    @endphp
    <title>{{ $title ?? $defaultMetaTitle }}</title>
    <meta name="description" content="{{ $metaDescription ?? $defaultMetaDesc }}">
    <meta name="keywords" content="{{ $defaultKeywords }}">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="{{ $title ?? $defaultMetaTitle }}">
    <meta property="og:description" content="{{ $metaDescription ?? $defaultMetaDesc }}">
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

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Alpine.js CDN --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- Scripts & Styles --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Custom Store Styles (First Luxury Version: Dark Charcoal & Gold) --}}
    <style>
        :root {
            --color-primary: #1C1917; /* Deep charcoal primary */
            --color-gold: #E5D3B3;    
            --color-maroon: #292524;  /* Deep charcoal secondary */
        }
        .font-heading { font-family: 'Playfair Display', Georgia, serif; }
        .font-display { font-family: 'Cinzel', serif; }
        .font-body   { font-family: 'Inter', 'Plus Jakarta Sans', sans-serif; }

        @keyframes ticker {
            0%   { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }
        .ticker-animate { animation: ticker 22s linear infinite; white-space: nowrap; }

        .nav-link-animated {
            position: relative;
            padding-bottom: 2px;
        }
        .nav-link-animated::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0;
            width: 0; height: 2px;
            background: var(--color-gold);
            transition: width 0.3s ease;
            border-radius: 2px;
        }
        .nav-link-animated:hover::after,
        .nav-link-animated.active::after { width: 100%; }

        .btn-gold {
            background: linear-gradient(135deg, #E5D3B3 0%, #F5E8D3 50%, #E5D3B3 100%);
            background-size: 200% auto;
            color: #1C1917;
            transition: background-position 0.4s ease, transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-gold:hover {
            background-position: right center;
            transform: translateY(-1px);
            box-shadow: 0 8px 30px rgba(229, 211, 179, 0.35);
        }

        .product-card { transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .product-card:hover { transform: translateY(-6px); box-shadow: 0 20px 60px rgba(0,0,0,0.13); }
        .product-card:hover .card-image { transform: scale(1.05); }
        .card-image { transition: transform 0.5s ease; }

        .card-overlay {
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .product-card:hover .card-overlay { opacity: 1; }

        [x-cloak] { display: none !important; }

        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #1C1917; }
        ::-webkit-scrollbar-thumb { background: #E5D3B3; border-radius: 3px; }

        .wa-btn { animation: waPulse 2.5s ease-in-out infinite; }
        @keyframes waPulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(37,211,102,0.5); }
            50%       { box-shadow: 0 0 0 10px rgba(37,211,102,0); }
        }

        @keyframes slideReveal {
            from { opacity: 0; transform: translateY(28px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .scroll-reveal { opacity: 0; }
        .scroll-reveal.revealed { animation: slideReveal 0.6s ease forwards; }
    </style>

    {{ $head ?? '' }}
</head>
<body class="font-body antialiased bg-[#1C1917] text-white overflow-x-hidden">

    @include('partials.store-header')

    <main id="main-content">
        {{ $slot }}
    </main>

    @include('partials.store-footer')

    {{-- Floating WhatsApp Button --}}
    <a href="https://wa.me/{{ \App\Models\Setting::get('contact_whatsapp', '923117263637') }}?text=Hello!%20I%20found%20your%20store%20and%20I%27d%20like%20to%20inquire%20about%20your%20products."
       target="_blank"
       rel="noopener noreferrer"
       id="whatsapp-float"
       aria-label="Chat with us on WhatsApp"
       class="wa-btn fixed bottom-6 right-6 z-50 flex items-center justify-center w-14 h-14 rounded-full shadow-lg transition-transform hover:scale-110"
       style="background:#25D366;">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-7 h-7 fill-white">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
        </svg>
    </a>

    {{-- Back to Top --}}
    <button id="back-to-top"
            onclick="window.scrollTo({top:0,behavior:'smooth'})"
            aria-label="Back to top"
            class="fixed bottom-24 right-6 z-40 w-10 h-10 rounded-full text-[#1C1917] bg-[#E5D3B3] shadow-lg flex items-center justify-center opacity-0 pointer-events-none transition-all duration-300 hover:scale-105">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="18 15 12 9 6 15"></polyline>
        </svg>
    </button>

    <script>
        const backToTop = document.getElementById('back-to-top');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 400) {
                backToTop.style.opacity = '1';
                backToTop.style.pointerEvents = 'auto';
            } else {
                backToTop.style.opacity = '0';
                backToTop.style.pointerEvents = 'none';
            }
        });

        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry, i) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.classList.add('revealed');
                    }, i * 80);
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

        document.querySelectorAll('.scroll-reveal').forEach(el => revealObserver.observe(el));
    </script>
    @stack('scripts')
</body>
</html>
