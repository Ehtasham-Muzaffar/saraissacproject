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
        $canonicalHost = preg_replace('/^www\./i', '', request()->getHost());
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

    {{-- Google Fonts: Luxury Editorial Pairing (Cormorant Garamond + Plus Jakarta Sans) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    {{-- Preload Largest Contentful Paint (LCP) Hero Banner --}}
    <link rel="preload" as="image" href="/images/hero-banner-new.webp?v=2" type="image/webp" fetchpriority="high">

    {{-- Alpine.js Collapse Plugin + Alpine.js Core --}}
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- Vite compiled CSS & JS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{ $head ?? '' }}
</head>

<body class="storefront-body font-body antialiased bg-[#FAF9F6] text-[#141414] overflow-x-hidden selection:bg-[#B89B5E]/25 selection:text-[#141414]">

    @include('partials.store-header')

    <main id="main-content" class="min-h-[60vh]">
        @yield('content', $slot ?? '')
    </main>

    @include('partials.store-footer')

    {{-- ══════════════════════════════════════════════════════════════ --}}
    {{-- FLOATING WHATSAPP CONCIERGE FAB                               --}}
    {{-- ══════════════════════════════════════════════════════════════ --}}
    <a href="{{ \App\Models\Setting::getWhatsAppLink('Hello! I found your store and I\'d like to inquire about a product.') }}"
       target="_blank"
       rel="noopener noreferrer"
       id="whatsapp-fab"
       aria-label="Chat with our atelier concierge on WhatsApp"
       class="fixed bottom-6 right-6 z-40 group flex items-center gap-2.5 bg-[#141414] text-[#FAF9F6] border border-white/15 pl-4 pr-4 sm:pr-5 h-12 rounded-full shadow-lg shadow-black/15 hover:bg-[#9A7B4F] hover:border-[#9A7B4F] transition-all duration-300">
        <span class="relative flex h-2 w-2">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-400"></span>
        </span>
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-4 h-4 fill-current">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
        </svg>
        <span class="hidden sm:inline text-[11px] font-medium uppercase tracking-[0.18em]">Concierge</span>
    </a>

    {{-- Side Cart Drawer --}}
    @include('partials.side-cart')

    {{-- Back to Top --}}
    <button id="back-to-top"
            onclick="window.scrollTo({top:0,behavior:'smooth'})"
            aria-label="Back to top"
            class="fixed bottom-20 right-6 z-40 w-10 h-10 rounded-full bg-white/90 backdrop-blur-md text-[#141414] border border-neutral-200/80 shadow-sm flex items-center justify-center opacity-0 pointer-events-none transition-all duration-300 hover:bg-[#141414] hover:text-[#FAF9F6] hover:border-[#141414]">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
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
                if (data.success) {
                    window.dispatchEvent(new CustomEvent('cart-updated', { detail: { count: data.cartCount } }));
                    const drawer = document.getElementById('cart-drawer-content');
                    if (drawer) {
                        drawer.innerHTML = data.cartHtml;
                    }
                }
            })
            .catch(err => console.error('Error updating cart:', err));
        };

        /* ── Back to Top ──────────────────── */
        const btt = document.getElementById('back-to-top');
        if (btt) {
            window.addEventListener('scroll', () => {
                btt.style.opacity = window.scrollY > 450 ? '1' : '0';
                btt.style.pointerEvents = window.scrollY > 450 ? 'auto' : 'none';
            }, { passive: true });
        }

        /* ── Scroll Reveal Observer ───────── */
        (function initScrollReveal() {
            const elements = document.querySelectorAll('.scroll-reveal');
            if (!('IntersectionObserver' in window)) {
                elements.forEach(el => el.classList.add('revealed'));
                return;
            }
            const revealObs = new IntersectionObserver((entries) => {
                entries.forEach((entry, i) => {
                    if (entry.isIntersecting) {
                        setTimeout(() => entry.target.classList.add('revealed'), Math.min(i * 70, 280));
                        revealObs.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.06, rootMargin: '0px 0px -30px 0px' });

            elements.forEach(el => revealObs.observe(el));
        })();
    </script>

    @stack('scripts')
</body>
</html>
