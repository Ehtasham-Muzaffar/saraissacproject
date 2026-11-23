{{--
    Store Header / Navigation Partial
    Sara & Issac — 2026 Luxury Editorial Edition
    Features: Smooth CSS Announcement Bar · Glassmorphic 3-Column Centered-Logo Header
              Architectural Shop Dropdown · Frosted Search Overlay · Mobile Drawer
--}}

{{-- ══════════════════════════════════════════════════════════════════ --}}
{{-- TOP ANNOUNCEMENT BAR (Refined Obsidian CSS Ticker)                --}}
{{-- ══════════════════════════════════════════════════════════════════ --}}
<div id="announcement-bar"
     class="bg-[#111111] text-[#FAF9F6]/85 border-b border-white/10 py-2.5 overflow-hidden select-none">
    <div class="ticker-wrapper text-[10px] sm:text-[11px] font-medium uppercase tracking-[0.22em]">
        @for($loopCopy = 0; $loopCopy < 2; $loopCopy++)
            <div class="flex items-center gap-10 px-5 whitespace-nowrap">
                <span>Complimentary Delivery Across Pakistan Above Rs. {{ number_format((float)\App\Models\Setting::get('free_shipping_threshold', 5000)) }}</span>
                <span class="text-[#B89B5E] text-[8px]">◆</span>
                <span>2026 Luxury Pret &amp; Fine Jewelry Collection</span>
                <span class="text-[#B89B5E] text-[8px]">◆</span>
                <span>Cash on Delivery &amp; Direct Atelier Concierge</span>
                <span class="text-[#B89B5E] text-[8px]">◆</span>
                <span>Same-Day Dispatch on Orders Confirmed Before 2 PM</span>
                <span class="text-[#B89B5E] text-[8px]">◆</span>
                <span>7-Day Seamless Exchange Guarantee</span>
                <span class="text-[#B89B5E] text-[8px]">◆</span>
            </div>
        @endfor
    </div>
</div>

{{-- ══════════════════════════════════════════════════════════════════ --}}
{{-- MAIN STICKY GLASSMORPHIC HEADER                                   --}}
{{-- ══════════════════════════════════════════════════════════════════ --}}
<header id="main-header"
        x-data="{ scrolled: false }"
        x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 24 }, { passive: true })"
        :class="scrolled ? 'bg-[#FAF9F6]/95 shadow-[0_1px_0_rgba(20,20,20,0.06)] py-3.5' : 'bg-[#FAF9F6]/85 py-4 lg:py-5'"
        class="sticky top-0 z-40 backdrop-blur-md border-b border-neutral-200/60 transition-all duration-300">

    <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-12">
        <div class="grid grid-cols-3 items-center gap-4">

            {{-- ══ LEFT: MOBILE HAMBURGER / DESKTOP NAVIGATION ═════════ --}}
            <div class="flex items-center">
                {{-- Mobile Hamburger --}}
                <button @click="mobileMenuOpen = true"
                        id="hamburger-btn"
                        class="lg:hidden -ml-2 w-10 h-10 flex items-center justify-center text-[#141414] hover:text-[#9A7B4F] transition-colors"
                        aria-label="Open menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 7.5h16.5M3.75 12h16.5M3.75 16.5h11"/>
                    </svg>
                </button>

                {{-- Desktop Primary Navigation --}}
                <nav class="hidden lg:flex items-center gap-8" aria-label="Primary navigation">
                    <a href="{{ route('store.home') }}"
                       class="editorial-nav-link {{ request()->routeIs('store.home') ? 'active' : '' }}">
                        Home
                    </a>

                    {{-- Shop with Architectural Dropdown --}}
                    <div class="relative py-1"
                         x-data="{ closeTimer: null }"
                         @mouseenter="clearTimeout(closeTimer); shopDropdownOpen = true"
                         @mouseleave="closeTimer = setTimeout(() => { shopDropdownOpen = false }, 120)"
                         @click.away="shopDropdownOpen = false"
                         @keydown.escape.window="shopDropdownOpen = false">
                        <button type="button"
                                @click="shopDropdownOpen = !shopDropdownOpen"
                                class="editorial-nav-link gap-1.5 {{ request()->routeIs('store.shop') ? 'active' : '' }}"
                                :aria-expanded="shopDropdownOpen"
                                aria-haspopup="true">
                            <span>Shop</span>
                            <svg class="w-3 h-3 transition-transform duration-300"
                                 :class="shopDropdownOpen ? 'rotate-180 text-[#9A7B4F]' : ''"
                                 fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        {{-- Seamless Hover Bridge + Dropdown Panel --}}
                        <div x-show="shopDropdownOpen"
                             x-cloak
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 translate-y-1.5"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 translate-y-1"
                             class="absolute top-full left-0 pt-3 w-72 z-50">
                            <div class="bg-[#FAF9F6] border border-neutral-200/90 shadow-[0_24px_48px_-16px_rgba(20,20,20,0.16)] p-3">

                                <p class="px-3 pt-1.5 pb-2 text-[10px] font-medium uppercase tracking-[0.22em] text-[#6E6D6B] border-b border-neutral-200/70 mb-2">
                                    Curated Editions
                                </p>

                                <a href="{{ route('store.shop') }}"
                                   @click="shopDropdownOpen = false"
                                   class="flex items-center justify-between px-3 py-2.5 text-[#141414] hover:bg-white hover:text-[#9A7B4F] transition-colors group">
                                    <div>
                                        <p class="text-xs font-medium uppercase tracking-[0.14em]">All Collections</p>
                                        <p class="text-[11px] text-[#6E6D6B] mt-0.5">Complete 2026 archive</p>
                                    </div>
                                    <svg class="w-3.5 h-3.5 text-[#6E6D6B] opacity-0 -translate-x-1 group-hover:opacity-100 group-hover:translate-x-0 group-hover:text-[#9A7B4F] transition-all" fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                                    </svg>
                                </a>

                                <a href="{{ route('store.shop', ['category' => 'clothes']) }}"
                                   @click="shopDropdownOpen = false"
                                   class="flex items-center justify-between px-3 py-2.5 text-[#141414] hover:bg-white hover:text-[#9A7B4F] transition-colors group">
                                    <div>
                                        <p class="text-xs font-medium uppercase tracking-[0.14em]">Clothes &amp; Pret</p>
                                        <p class="text-[11px] text-[#6E6D6B] mt-0.5">Silk formals, lawn &amp; couture</p>
                                    </div>
                                    <svg class="w-3.5 h-3.5 text-[#6E6D6B] opacity-0 -translate-x-1 group-hover:opacity-100 group-hover:translate-x-0 group-hover:text-[#9A7B4F] transition-all" fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                                    </svg>
                                </a>

                                <a href="{{ route('store.shop', ['category' => 'jewelry']) }}"
                                   @click="shopDropdownOpen = false"
                                   class="flex items-center justify-between px-3 py-2.5 text-[#141414] hover:bg-white hover:text-[#9A7B4F] transition-colors group">
                                    <div>
                                        <p class="text-xs font-medium uppercase tracking-[0.14em]">Fine Jewelry</p>
                                        <p class="text-[11px] text-[#6E6D6B] mt-0.5">Kundan, bridal sets &amp; heirloom pieces</p>
                                    </div>
                                    <svg class="w-3.5 h-3.5 text-[#6E6D6B] opacity-0 -translate-x-1 group-hover:opacity-100 group-hover:translate-x-0 group-hover:text-[#9A7B4F] transition-all" fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                                    </svg>
                                </a>

                                <div class="my-2 border-t border-neutral-200/70"></div>

                                <a href="{{ route('store.shop') }}?sort=new"
                                   @click="shopDropdownOpen = false"
                                   class="flex items-center justify-between px-3 py-2.5 text-[#9A7B4F] hover:bg-white transition-colors group">
                                    <div>
                                        <p class="text-xs font-medium uppercase tracking-[0.14em]">New Arrivals</p>
                                        <p class="text-[11px] text-[#6E6D6B] mt-0.5">Freshly unveiled pieces</p>
                                    </div>
                                    <span class="text-[10px] uppercase tracking-[0.2em] border border-[#B89B5E]/40 px-2 py-0.5">2026</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('store.about') }}"
                       class="editorial-nav-link {{ request()->routeIs('store.about') ? 'active' : '' }}">
                        Atelier
                    </a>

                    <a href="{{ route('store.contact') }}"
                       class="editorial-nav-link {{ request()->routeIs('store.contact') ? 'active' : '' }}">
                        Contact
                    </a>
                </nav>
            </div>

            {{-- ══ CENTER: MINIMALIST BRAND LOGO & WORDMARK ════════════ --}}
            <div class="flex justify-center">
                <a href="{{ route('store.home') }}"
                   id="site-logo"
                   class="inline-flex items-center gap-3 group"
                   aria-label="{{ \App\Models\Setting::get('site_title', 'Sara & Issac') }} Home">
                    <img src="{{ \App\Models\Setting::get('site_logo', '/images/meenu-logo.jpg') }}"
                         alt="{{ \App\Models\Setting::get('site_title', 'Sara & Issac') }}"
                         class="h-9 sm:h-10 w-auto object-contain rounded-[2px] transition-opacity duration-300 group-hover:opacity-85"
                         loading="eager"
                         onerror="this.src='/images/meenu-logo.jpg'">
                    <span class="hidden sm:flex flex-col leading-none">
                        <span class="font-heading text-xl md:text-2xl font-medium tracking-[0.12em] uppercase text-[#141414] group-hover:text-[#9A7B4F] transition-colors">
                            {{ \App\Models\Setting::get('site_title', 'Sara & Issac') }}
                        </span>
                        <span class="text-[9px] uppercase tracking-[0.28em] text-[#6E6D6B] mt-1">
                            Pret &amp; Fine Jewelry
                        </span>
                    </span>
                </a>
            </div>

            {{-- ══ RIGHT: MINIMALIST ACTION ICONS (1.25px Stroke) ══════ --}}
            <div class="flex items-center justify-end gap-1 sm:gap-2">

                {{-- Search Toggle --}}
                <button @click="searchOpen = !searchOpen"
                        id="search-toggle"
                        aria-label="Search products"
                        class="w-10 h-10 flex items-center justify-center text-[#141414] hover:text-[#9A7B4F] transition-colors">
                    <svg class="w-[19px] h-[19px]" fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7.5"/>
                        <path stroke-linecap="round" d="M20.5 20.5l-4.2-4.2"/>
                    </svg>
                </button>

                {{-- Account Icon --}}
                <a href="{{ auth()->check() ? (auth()->user()->isAdmin() ? route('dashboard') : route('profile')) : route('login') }}"
                   id="header-account"
                   aria-label="Account"
                   title="{{ auth()->check() ? 'My Account' : 'Sign In' }}"
                   class="hidden sm:flex w-10 h-10 items-center justify-center text-[#141414] hover:text-[#9A7B4F] transition-colors">
                    <svg class="w-[19px] h-[19px]" fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 7.5a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.25a7.5 7.5 0 0115 0"/>
                    </svg>
                </a>

                {{-- Slide-Over Shopping Bag --}}
                <a href="{{ route('store.cart') }}"
                   @click.prevent="sideCartOpen = true"
                   id="cart-icon"
                   class="relative flex items-center gap-1.5 h-10 px-2 text-[#141414] hover:text-[#9A7B4F] transition-colors"
                   aria-label="Shopping bag">
                    <svg class="w-[19px] h-[19px]" fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.5 7.5h11l1 12.5H5.5l1-12.5z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 7.5V6a3 3 0 016 0v1.5"/>
                    </svg>
                    <span x-text="cartCount"
                          x-show="cartCount > 0"
                          x-cloak
                          class="min-w-[18px] h-[18px] px-1 rounded-full bg-[#141414] text-[#FAF9F6] text-[10px] font-medium flex items-center justify-center leading-none">
                        0
                    </span>
                </a>
            </div>

        </div>
    </div>

    {{-- ══ EDITORIAL SEARCH OVERLAY ════════════════════════════════════ --}}
    <div x-show="searchOpen"
         x-cloak
         x-transition:enter="transition ease-out duration-250"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         @click.away="searchOpen = false"
         @keydown.escape.window="searchOpen = false"
         class="absolute top-full left-0 w-full bg-[#FAF9F6] border-b border-neutral-200/90 shadow-[0_24px_60px_-20px_rgba(20,20,20,0.16)] py-8 px-4 sm:px-6 z-50">
        <div class="max-w-3xl mx-auto" x-data="{ query: '', results: [], loading: false, fetchResults() {
                if(this.query.length < 2) { this.results = []; return; }
                this.loading = true;
                fetch('{{ route('store.shop') }}?q=' + encodeURIComponent(this.query), {
                    headers: { 'Accept': 'application/json' }
                })
                .then(res => res.json())
                .then(data => { this.results = data; this.loading = false; })
                .catch(() => this.loading = false);
            } }">
            <form action="{{ route('store.shop') }}" method="GET" class="flex items-center gap-4 border-b border-[#141414]/25 focus-within:border-[#141414] pb-3 transition-colors">
                <svg class="w-5 h-5 text-[#6E6D6B] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="7.5"/><path stroke-linecap="round" d="M20.5 20.5l-4.2-4.2"/>
                </svg>
                <input type="text"
                       name="q"
                       x-model="query"
                       @input.debounce.300ms="fetchResults"
                       id="search-input"
                       placeholder="Search couture, silk formals, kundan jewelry..."
                       autofocus
                       autocomplete="off"
                       class="flex-1 bg-transparent border-0 p-0 text-base sm:text-lg font-heading tracking-wide text-[#141414] placeholder-[#6E6D6B]/60 focus:ring-0 focus:outline-none">
                <button type="submit"
                        class="text-[11px] font-medium uppercase tracking-[0.2em] text-[#141414] hover:text-[#9A7B4F] px-3 py-1.5 transition-colors">
                    Search
                </button>
                <button type="button"
                        @click="searchOpen = false"
                        aria-label="Close search"
                        class="w-8 h-8 flex items-center justify-center text-[#6E6D6B] hover:text-[#141414] transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </form>

            {{-- Quick Search Suggestions & Live Results --}}
            <div class="mt-5">
                <div x-show="results.length === 0 && query.length < 2" class="flex flex-wrap items-center gap-2.5">
                    <span class="text-[10px] uppercase tracking-[0.22em] text-[#6E6D6B] mr-1">Trending Searches</span>
                    @foreach(['Bridal Jewelry', 'Silk Suits', 'Lawn Collection', 'Gold Bangles'] as $tag)
                        <a href="{{ route('store.shop') }}?q={{ urlencode($tag) }}"
                           class="text-xs px-3.5 py-1.5 border border-neutral-200/80 bg-white text-[#141414] hover:border-[#B89B5E] hover:text-[#9A7B4F] transition-colors">
                            {{ $tag }}
                        </a>
                    @endforeach
                </div>

                {{-- Live AJAX Search Results --}}
                <div x-show="query.length >= 2" x-cloak class="w-full bg-white border border-neutral-200/80 mt-2 overflow-hidden max-h-80 overflow-y-auto divide-y divide-neutral-100">
                    <div x-show="loading" class="p-5 text-center text-xs uppercase tracking-[0.2em] text-[#6E6D6B]">Searching archive...</div>
                    <div x-show="!loading && results.length === 0" class="p-5 text-center text-sm text-[#6E6D6B]">No matching pieces found.</div>

                    <template x-for="product in results" :key="product.id">
                        <a :href="product.url" class="flex items-center gap-4 p-3.5 hover:bg-[#FAF9F6] transition-colors group">
                            <img :src="product.image" class="w-12 h-16 object-cover bg-[#F3F1ED] flex-shrink-0">
                            <div class="flex-1 min-w-0">
                                <h4 class="text-sm font-medium text-[#141414] group-hover:text-[#9A7B4F] transition-colors truncate" x-text="product.name"></h4>
                                <p class="text-xs text-[#6E6D6B] mt-1">Rs. <span x-text="Number(product.price).toLocaleString()"></span></p>
                            </div>
                            <svg class="w-4 h-4 text-[#6E6D6B] group-hover:text-[#9A7B4F] transition-colors" fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                            </svg>
                        </a>
                    </template>
                </div>
            </div>
        </div>
    </div>
</header>

{{-- ══════════════════════════════════════════════════════════════════ --}}
{{-- MOBILE SLIDE-IN DRAWER MENU                                       --}}
{{-- ══════════════════════════════════════════════════════════════════ --}}
<div x-show="mobileMenuOpen"
     x-cloak
     x-transition:enter="transition-opacity ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @click="mobileMenuOpen = false"
     class="fixed inset-0 z-50 bg-[#141414]/45 backdrop-blur-sm lg:hidden">
</div>

<div x-show="mobileMenuOpen"
     x-cloak
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="-translate-x-full"
     x-transition:enter-end="translate-x-0"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="translate-x-0"
     x-transition:leave-end="-translate-x-full"
     @keydown.escape.window="mobileMenuOpen = false"
     class="fixed top-0 left-0 h-full w-80 max-w-[86vw] z-50 flex flex-col bg-[#FAF9F6] border-r border-neutral-200/80 shadow-2xl lg:hidden"
     role="dialog"
     aria-modal="true"
     aria-label="Navigation menu">

    {{-- Drawer Header --}}
    <div class="flex items-center justify-between px-6 py-5 border-b border-neutral-200/70">
        <a href="{{ route('store.home') }}"
           @click="mobileMenuOpen = false"
           class="flex items-center gap-3">
            <img src="{{ \App\Models\Setting::get('site_logo', '/images/meenu-logo.jpg') }}"
                 alt="{{ \App\Models\Setting::get('site_title', 'Sara & Issac') }}"
                 class="h-8 w-auto object-contain rounded-[2px]"
                 loading="lazy"
                 onerror="this.src='/images/meenu-logo.jpg'">
            <span class="font-heading text-lg font-medium tracking-[0.14em] uppercase text-[#141414]">
                {{ \App\Models\Setting::get('site_title', 'Sara & Issac') }}
            </span>
        </a>
        <button @click="mobileMenuOpen = false"
                aria-label="Close menu"
                class="w-9 h-9 flex items-center justify-center text-[#6E6D6B] hover:text-[#141414] transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- Drawer Links --}}
    <nav class="flex-1 overflow-y-auto px-6 py-6 divide-y divide-neutral-200/60">
        <a href="{{ route('store.home') }}"
           @click="mobileMenuOpen = false"
           class="flex items-center justify-between py-4 text-xs font-medium uppercase tracking-[0.2em] {{ request()->routeIs('store.home') ? 'text-[#9A7B4F]' : 'text-[#141414]' }}">
            <span>Home</span>
        </a>

        {{-- Shop Expandable --}}
        <div x-data="{ open: {{ request()->routeIs('store.shop') ? 'true' : 'false' }} }" class="py-1">
            <button @click="open = !open"
                    type="button"
                    class="w-full flex items-center justify-between py-3.5 text-xs font-medium uppercase tracking-[0.2em] {{ request()->routeIs('store.shop') ? 'text-[#9A7B4F]' : 'text-[#141414]' }}">
                <span>Shop Collections</span>
                <svg class="w-4 h-4 transition-transform duration-300" :class="open ? 'rotate-180 text-[#9A7B4F]' : 'text-[#6E6D6B]'" fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div x-show="open" x-collapse class="pb-3 pl-3 space-y-2.5 border-l border-[#B89B5E]/40 ml-1">
                <a href="{{ route('store.shop') }}" @click="mobileMenuOpen = false" class="block py-1.5 text-sm text-[#6E6D6B] hover:text-[#141414] transition-colors">All Products</a>
                <a href="{{ route('store.shop', ['category' => 'clothes']) }}" @click="mobileMenuOpen = false" class="block py-1.5 text-sm text-[#6E6D6B] hover:text-[#141414] transition-colors">Clothes &amp; Pret</a>
                <a href="{{ route('store.shop', ['category' => 'jewelry']) }}" @click="mobileMenuOpen = false" class="block py-1.5 text-sm text-[#6E6D6B] hover:text-[#141414] transition-colors">Handcrafted Jewelry</a>
                <a href="{{ route('store.shop') }}?sort=new" @click="mobileMenuOpen = false" class="block py-1.5 text-sm text-[#9A7B4F] hover:text-[#141414] transition-colors">New Arrivals 2026</a>
            </div>
        </div>

        <a href="{{ route('store.cart') }}"
           @click="mobileMenuOpen = false"
           class="flex items-center justify-between py-4 text-xs font-medium uppercase tracking-[0.2em] {{ request()->routeIs('store.cart') ? 'text-[#9A7B4F]' : 'text-[#141414]' }}">
            <span>Shopping Bag</span>
            <span x-show="cartCount > 0" x-text="cartCount" class="text-[11px] text-[#9A7B4F]"></span>
        </a>

        <a href="{{ route('store.about') }}"
           @click="mobileMenuOpen = false"
           class="flex items-center justify-between py-4 text-xs font-medium uppercase tracking-[0.2em] {{ request()->routeIs('store.about') ? 'text-[#9A7B4F]' : 'text-[#141414]' }}">
            <span>Our Atelier</span>
        </a>

        <a href="{{ route('store.contact') }}"
           @click="mobileMenuOpen = false"
           class="flex items-center justify-between py-4 text-xs font-medium uppercase tracking-[0.2em] {{ request()->routeIs('store.contact') ? 'text-[#9A7B4F]' : 'text-[#141414]' }}">
            <span>Contact</span>
        </a>

        <a href="{{ route('store.faq') }}"
           @click="mobileMenuOpen = false"
           class="flex items-center justify-between py-4 text-xs font-medium uppercase tracking-[0.2em] text-[#141414]">
            <span>Client Care &amp; FAQs</span>
        </a>

        <a href="{{ auth()->check() ? (auth()->user()->isAdmin() ? route('dashboard') : route('profile')) : route('login') }}"
           @click="mobileMenuOpen = false"
           class="flex items-center justify-between py-4 text-xs font-medium uppercase tracking-[0.2em] text-[#6E6D6B]">
            <span>{{ auth()->check() ? 'My Account' : 'Sign In' }}</span>
        </a>
    </nav>

    {{-- Drawer Footer --}}
    <div class="px-6 py-6 border-t border-neutral-200/70 bg-[#F3F1ED] space-y-4">
        <a href="{{ \App\Models\Setting::getWhatsAppLink('Hi! I\'d like to know more about your products.') }}"
           target="_blank"
           rel="noopener"
           @click="mobileMenuOpen = false"
           class="btn-obsidian w-full py-3.5 text-[11px]">
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
            </svg>
            <span>WhatsApp Concierge</span>
        </a>
        <p class="text-center text-[10px] uppercase tracking-[0.2em] text-[#6E6D6B]">
            © {{ date('Y') }} {{ \App\Models\Setting::get('site_title', 'Sara & Issac') }}
        </p>
    </div>
</div>
