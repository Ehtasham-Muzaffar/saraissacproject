{{--
    Store Header / Navigation Partial
    Sara & Issac — Emerald Green + Gold Edition (2026)
    Features: Announcement ticker · Sticky glassmorphism nav · Shop dropdown
              Search modal · Cart badge · Full-screen mobile slide-in drawer
--}}

{{-- ════════════════════════════════════════════════ --}}
{{-- TOP ANNOUNCEMENT BAR (Marquee)                  --}}
{{-- ════════════════════════════════════════════════ --}}
<div id="announcement-bar"
     class="py-2.5 text-xs font-semibold text-white overflow-hidden"
     style="background: linear-gradient(90deg, #064E3B 0%, #047857 45%, #064E3B 100%);">
    <marquee behavior="scroll" direction="left" scrollamount="5" onmouseover="this.stop()" onmouseout="this.start()">
        <span class="inline-flex items-center gap-8 px-8">
            <span class="inline-flex items-center gap-2">
                <svg class="w-3.5 h-3.5 text-yellow-300" fill="currentColor" viewBox="0 0 24 24"><path d="M5 8h2l1-4H4L5 8zm0 0h14l-2 11H7L5 8zm5 4h4"/></svg>
                Free Shipping on orders above <strong>Rs. 5,000</strong>
            </span>
            <span class="text-yellow-400 font-bold">✦</span>
            <span class="inline-flex items-center gap-2">
                <svg class="w-3.5 h-3.5 text-yellow-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3l14 9-14 9V3z"/></svg>
                New <strong>2026 Collections</strong> Now Available
            </span>
            <span class="text-yellow-400 font-bold">✦</span>
            <span class="inline-flex items-center gap-2">
                <svg class="w-3.5 h-3.5 text-yellow-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                Cash on Delivery &amp; <strong>Easypaisa</strong> Accepted
            </span>
            <span class="text-yellow-400 font-bold">✦</span>
            <span class="inline-flex items-center gap-2">
                <svg class="w-3.5 h-3.5 text-yellow-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                Easy Returns within <strong>7 Days</strong>
            </span>
            <span class="text-yellow-400 font-bold">✦</span>
            <span class="inline-flex items-center gap-2">
                <svg class="w-3.5 h-3.5 text-yellow-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Same-Day Dispatch on orders before <strong>2 PM</strong>
            </span>
            <span class="text-yellow-400 font-bold">✦</span>
        </span>
    </marquee>
</div>

{{-- ════════════════════════════════════════════════ --}}
{{-- MAIN STICKY HEADER                              --}}
{{-- ════════════════════════════════════════════════ --}}
<header id="main-header"
        x-data="{ scrolled: false }"
        x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 30 }, { passive: true })"
        :class="scrolled ? 'shadow-md py-3' : 'py-4 border-b border-gray-100'"
        class="sticky top-0 z-40 header-glass transition-all duration-300">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between gap-4">

            {{-- ══ LOGO ══════════════════════════════════════════════ --}}
            <a href="{{ route('store.home') }}"
               id="site-logo"
               class="flex-shrink-0 flex items-center gap-2 group"
               aria-label="{{ \App\Models\Setting::get('site_title', 'Sara & Issac') }} Home">
                <img src="{{ \App\Models\Setting::get('site_logo', '/images/meenu-logo.jpg') }}"
                     alt="{{ \App\Models\Setting::get('site_title', 'Sara & Issac') }}"
                     class="h-12 w-auto object-contain transition-transform duration-300 group-hover:scale-105"
                     loading="eager"
                     onerror="this.src='/images/meenu-logo.jpg'">
            </a>

            {{-- ══ DESKTOP NAVIGATION ═════════════════════════════════ --}}
            <nav class="hidden lg:flex items-center gap-8" aria-label="Primary navigation">

                <a href="{{ route('store.home') }}"
                   class="nav-link {{ request()->routeIs('store.home') ? 'active' : '' }}">
                    Home
                </a>

                {{-- Shop with Dropdown --}}
                <div class="relative"
                     @mouseenter="shopDropdownOpen = true"
                     @mouseleave="shopDropdownOpen = false">
                    <button class="nav-link flex items-center gap-1 {{ request()->routeIs('store.shop') ? 'active' : '' }}"
                            aria-expanded="shopDropdownOpen"
                            aria-haspopup="true">
                        Shop
                        <svg class="w-3.5 h-3.5 mt-0.5 transition-transform duration-200"
                             :class="shopDropdownOpen ? 'rotate-180' : ''"
                             fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    {{-- Dropdown Panel --}}
                    <div x-show="shopDropdownOpen"
                         x-cloak
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         class="shop-dropdown absolute top-full left-1/2 -translate-x-1/2 mt-3 z-50 py-2">

                        {{-- All Products --}}
                        <a href="{{ route('store.shop') }}"
                           class="flex items-center gap-3 px-5 py-3 hover:bg-emerald-50 transition-colors group rounded-lg">
                            <span class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 transition-transform group-hover:scale-110"
                                  style="background: #ECFDF5;">
                                <svg class="w-5 h-5" fill="none" stroke="#064E3B" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/>
                                </svg>
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-gray-800 group-hover:text-emerald-700 transition-colors">All Products</p>
                                <p class="text-xs text-gray-400">Browse everything</p>
                            </div>
                        </a>

                        {{-- Clothes --}}
                        <a href="{{ route('store.shop', ['category' => 'clothes']) }}"
                           class="flex items-center gap-3 px-5 py-3 hover:bg-emerald-50 transition-colors group rounded-lg">
                            <span class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 transition-transform group-hover:scale-110"
                                  style="background: #F0FDF4;">
                                <svg class="w-5 h-5" fill="none" stroke="#16A34A" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456z"/>
                                </svg>
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-gray-800 group-hover:text-emerald-700 transition-colors">Clothes</p>
                                <p class="text-xs text-gray-400">Lawn, silk, couture</p>
                            </div>
                        </a>

                        {{-- Jewelry --}}
                        <a href="{{ route('store.shop', ['category' => 'jewelry']) }}"
                           class="flex items-center gap-3 px-5 py-3 hover:bg-emerald-50 transition-colors group rounded-lg">
                            <span class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 transition-transform group-hover:scale-110"
                                  style="background: #FBF5D8;">
                                <svg class="w-5 h-5" fill="none" stroke="#B8960E" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>
                                </svg>
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-gray-800 group-hover:text-emerald-700 transition-colors">Jewelry</p>
                                <p class="text-xs text-gray-400">Kundan, gold, bridal sets</p>
                            </div>
                        </a>

                        <div class="mx-4 my-1.5 border-t border-gray-100"></div>

                        {{-- New Arrivals --}}
                        <a href="{{ route('store.shop') }}?sort=new"
                           class="flex items-center gap-3 px-5 py-3 hover:bg-emerald-50 transition-colors group rounded-lg">
                            <span class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 transition-transform group-hover:scale-110"
                                  style="background: #FFF7ED;">
                                <svg class="w-5 h-5" fill="none" stroke="#C2410C" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456"/>
                                </svg>
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-gray-800 group-hover:text-emerald-700 transition-colors">New Arrivals</p>
                                <p class="text-xs text-gray-400">2026 collections</p>
                            </div>
                        </a>
                    </div>
                </div>

                <a href="{{ route('store.about') }}"
                   class="nav-link {{ request()->routeIs('store.about') ? 'active' : '' }}">
                    About Us
                </a>

                <a href="{{ route('store.contact') }}"
                   class="nav-link {{ request()->routeIs('store.contact') ? 'active' : '' }}">
                    Contact
                </a>
            </nav>

            {{-- ══ ACTION ICONS ═══════════════════════════════════════ --}}
            <div class="flex items-center gap-1">

                {{-- Search Button --}}
                <button @click="searchOpen = !searchOpen"
                        id="search-toggle"
                        aria-label="Search products"
                        class="w-9 h-9 flex items-center justify-center rounded-full text-gray-500 hover:text-emerald-700 hover:bg-emerald-50 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
                    </svg>
                </button>

                {{-- Cart with Badge --}}
                <a href="#"
                   @click.prevent="sideCartOpen = true"
                   id="cart-icon"
                   class="relative w-9 h-9 flex items-center justify-center rounded-full text-gray-500 hover:text-emerald-700 hover:bg-emerald-50 transition-all"
                   aria-label="Shopping cart">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/>
                    </svg>
                    {{-- Cart count badge --}}
                    <span x-text="cartCount"
                          x-show="cartCount > 0"
                          x-cloak
                          class="absolute -top-1 -right-1 text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center text-white"
                          style="background: var(--c-emerald); font-size: 10px;">
                        0
                    </span>
                </a>

                {{-- Phone / Call Us (desktop) --}}
                <a href="{{ route('store.contact') }}"
                   id="header-contact"
                   aria-label="Contact us"
                   title="Contact Us"
                   class="hidden sm:flex w-9 h-9 items-center justify-center rounded-full text-gray-500 hover:text-emerald-700 hover:bg-emerald-50 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                </a>

                {{-- Mobile Hamburger --}}
                <button @click="mobileMenuOpen = true"
                        id="hamburger-btn"
                        class="lg:hidden ml-1 w-9 h-9 flex items-center justify-center rounded-full text-gray-500 hover:text-emerald-700 hover:bg-emerald-50 transition-all"
                        aria-label="Open menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- ══ SEARCH MODAL DROPDOWN ══════════════════════════════════════ --}}
    <div x-show="searchOpen"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         @click.away="searchOpen = false"
         @keydown.escape.window="searchOpen = false"
         class="absolute top-full left-0 w-full bg-white border-b border-gray-200 shadow-xl py-5 px-4 z-50">
        <div class="max-w-2xl mx-auto" x-data="{ query: '', results: [], loading: false, fetchResults() { 
                if(this.query.length < 2) { this.results = []; return; }
                this.loading = true;
                fetch('{{ route('store.shop') }}?q=' + encodeURIComponent(this.query), {
                    headers: { 'Accept': 'application/json' }
                })
                .then(res => res.json())
                .then(data => { this.results = data; this.loading = false; })
                .catch(() => this.loading = false);
            } }">
            <form action="{{ route('store.shop') }}" method="GET" class="flex items-center gap-3">
                <div class="flex-1 relative">
                    <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4.5 h-4.5 text-gray-400 w-5 h-5 pointer-events-none"
                         fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
                    </svg>
                    <input type="text"
                           name="q"
                           x-model="query"
                           @input.debounce.300ms="fetchResults"
                           id="search-input"
                           placeholder="Search clothes, jewelry, collections..."
                           autofocus
                           autocomplete="off"
                           class="w-full pl-12 pr-4 py-3.5 rounded-xl border-2 border-gray-200 text-gray-800 placeholder-gray-400 focus:border-emerald-600 focus:outline-none transition-colors text-sm">
                </div>
                <button type="submit"
                        class="btn-gold px-6 py-3.5 rounded-xl text-sm font-bold uppercase tracking-wide flex-shrink-0">
                    Search
                </button>
                <button type="button"
                        @click="searchOpen = false"
                        class="w-10 h-10 rounded-full flex items-center justify-center text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition-all flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </form>
            {{-- Quick search tags & Results --}}
            <div class="relative mt-3">
                <div x-show="results.length === 0 && query.length < 2" class="flex flex-wrap gap-2">
                    <span class="text-xs text-gray-400 mr-1 mt-1">Popular:</span>
                    @foreach(['Bridal Jewelry', 'Silk Suits', 'Lawn Collection', 'Gold Bangles'] as $tag)
                        <a href="{{ route('store.shop') }}?q={{ urlencode($tag) }}"
                           class="text-xs px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 hover:bg-emerald-100 transition-colors font-medium">
                            {{ $tag }}
                        </a>
                    @endforeach
                </div>
                
                {{-- Live Search Results --}}
                <div x-show="query.length >= 2" x-cloak class="w-full bg-white rounded-xl border border-gray-100 shadow-lg mt-2 overflow-hidden max-h-80 overflow-y-auto">
                    <div x-show="loading" class="p-4 text-center text-sm text-gray-500">Searching...</div>
                    <div x-show="!loading && results.length === 0" class="p-4 text-center text-sm text-gray-500">No products found.</div>
                    
                    <template x-for="product in results" :key="product.id">
                        <a :href="product.url" class="flex items-center gap-4 p-3 hover:bg-gray-50 transition-colors border-b border-gray-50 last:border-0">
                            <img :src="product.image" class="w-12 h-14 object-cover rounded-lg bg-gray-100">
                            <div>
                                <h4 class="text-sm font-semibold text-gray-900 line-clamp-1" x-text="product.name"></h4>
                                <p class="text-xs font-bold text-emerald-700 mt-0.5">Rs. <span x-text="product.price.toLocaleString()"></span></p>
                            </div>
                        </a>
                    </template>
                </div>
            </div>
        </div>
    </div>
</header>

{{-- ════════════════════════════════════════════════════════════════════ --}}
{{-- MOBILE SLIDE-IN DRAWER MENU                                        --}}
{{-- ════════════════════════════════════════════════════════════════════ --}}
{{-- Backdrop --}}
<div x-show="mobileMenuOpen"
     x-cloak
     x-transition:enter="transition-opacity ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @click="mobileMenuOpen = false"
     class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm lg:hidden">
</div>

{{-- Drawer Panel --}}
<div x-show="mobileMenuOpen"
     x-cloak
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 -translate-x-full"
     x-transition:enter-end="opacity-100 translate-x-0"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100 translate-x-0"
     x-transition:leave-end="opacity-0 -translate-x-full"
     @keydown.escape.window="mobileMenuOpen = false"
     class="fixed top-0 left-0 h-full w-80 max-w-[85vw] z-50 flex flex-col overflow-hidden shadow-2xl lg:hidden"
     style="background: white;"
     role="dialog"
     aria-modal="true"
     aria-label="Navigation menu">

    {{-- Drawer Header --}}
    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100"
         style="background: var(--c-emerald);">
        <a href="{{ route('store.home') }}"
           @click="mobileMenuOpen = false"
           class="flex items-center gap-2">
            <img src="{{ \App\Models\Setting::get('site_logo', '/images/meenu-logo.jpg') }}"
                 alt="{{ \App\Models\Setting::get('site_title', 'Sara & Issac') }}"
                 class="h-10 w-auto object-contain rounded"
                 loading="lazy"
                 onerror="this.src='/images/meenu-logo.jpg'">
        </a>
        <button @click="mobileMenuOpen = false"
                aria-label="Close menu"
                class="w-9 h-9 rounded-full flex items-center justify-center text-white/80 hover:text-white hover:bg-white/10 transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- Drawer Nav Links --}}
    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1">

        <a href="{{ route('store.home') }}"
           @click="mobileMenuOpen = false"
           class="flex items-center gap-3 px-4 py-3.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('store.home') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-gray-700 hover:bg-gray-50' }}">
            <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('store.home') ? 'text-emerald-600' : 'text-gray-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            Home
        </a>

        {{-- Shop Expandable --}}
        <div x-data="{ open: {{ request()->routeIs('store.shop') ? 'true' : 'false' }} }">
            <button @click="open = !open"
                    class="w-full flex items-center justify-between gap-3 px-4 py-3.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('store.shop') ? 'bg-emerald-50 text-emerald-700' : 'text-gray-700 hover:bg-gray-50' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('store.shop') ? 'text-emerald-600' : 'text-gray-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    Shop
                </span>
                <svg class="w-4 h-4 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div x-show="open" x-collapse class="pl-4 mt-1 space-y-1">
                <a href="{{ route('store.shop') }}"
                   @click="mobileMenuOpen = false"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm text-gray-600 hover:bg-emerald-50 hover:text-emerald-700 transition-all">
                    <span class="text-base">🛍️</span> All Products
                </a>
                <a href="{{ route('store.shop', ['category' => 'clothes']) }}"
                   @click="mobileMenuOpen = false"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm text-gray-600 hover:bg-emerald-50 hover:text-emerald-700 transition-all">
                    <span class="text-base">👘</span> Clothes &amp; Apparel
                </a>
                <a href="{{ route('store.shop', ['category' => 'jewelry']) }}"
                   @click="mobileMenuOpen = false"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm text-gray-600 hover:bg-emerald-50 hover:text-emerald-700 transition-all">
                    <span class="text-base">💎</span> Handcrafted Jewelry
                </a>
                <a href="{{ route('store.shop') }}?sort=new"
                   @click="mobileMenuOpen = false"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm text-gray-600 hover:bg-emerald-50 hover:text-emerald-700 transition-all">
                    <span class="text-base">🆕</span> New Arrivals
                </a>
            </div>
        </div>

        <a href="{{ route('store.cart') }}"
           @click="mobileMenuOpen = false"
           class="flex items-center gap-3 px-4 py-3.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('store.cart') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-gray-700 hover:bg-gray-50' }}">
            <svg class="w-5 h-5 flex-shrink-0 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/>
            </svg>
            My Cart
        </a>

        <a href="{{ route('store.about') }}"
           @click="mobileMenuOpen = false"
           class="flex items-center gap-3 px-4 py-3.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('store.about') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-gray-700 hover:bg-gray-50' }}">
            <svg class="w-5 h-5 flex-shrink-0 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            About Us
        </a>

        <a href="{{ route('store.contact') }}"
           @click="mobileMenuOpen = false"
           class="flex items-center gap-3 px-4 py-3.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('store.contact') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-gray-700 hover:bg-gray-50' }}">
            <svg class="w-5 h-5 flex-shrink-0 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            Contact Us
        </a>

        <a href="{{ route('store.faq') }}"
           @click="mobileMenuOpen = false"
           class="flex items-center gap-3 px-4 py-3.5 rounded-xl font-medium text-sm text-gray-700 hover:bg-gray-50 transition-all">
            <svg class="w-5 h-5 flex-shrink-0 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            FAQs
        </a>
    </nav>

    {{-- Drawer Footer --}}
    <div class="px-5 py-5 border-t border-gray-100 space-y-3">
        {{-- WhatsApp CTA --}}
        <a href="https://wa.me/{{ \App\Models\Setting::get('contact_whatsapp', '923117263637') }}?text=Hi!%20I%27d%20like%20to%20know%20more%20about%20your%20products."
           target="_blank"
           rel="noopener"
           @click="mobileMenuOpen = false"
           class="flex items-center justify-center gap-2.5 w-full py-3.5 rounded-xl text-sm font-bold text-white transition-all hover:opacity-90 hover:scale-[1.02]"
           style="background: #25D366;">
            <svg class="w-5 h-5 fill-white" viewBox="0 0 24 24">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
            </svg>
            Chat with us on WhatsApp
        </a>

        {{-- Social icons --}}
        <div class="flex items-center justify-center gap-3 pt-1">
            <a href="#" aria-label="Instagram" class="w-9 h-9 rounded-full flex items-center justify-center bg-gray-100 hover:bg-pink-100 text-gray-500 hover:text-pink-600 transition-all hover:scale-110">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
            </a>
            <a href="#" aria-label="Facebook" class="w-9 h-9 rounded-full flex items-center justify-center bg-gray-100 hover:bg-blue-100 text-gray-500 hover:text-blue-600 transition-all hover:scale-110">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
            </a>
            <a href="#" aria-label="TikTok" class="w-9 h-9 rounded-full flex items-center justify-center bg-gray-100 hover:bg-gray-800 text-gray-500 hover:text-white transition-all hover:scale-110">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.34 6.34 0 00-.79-.05A6.34 6.34 0 003.15 15.3a6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.34-6.34V9a8.19 8.19 0 004.78 1.52V7.07a4.85 4.85 0 01-1.02-.38z"/></svg>
            </a>
        </div>

        <p class="text-center text-xs text-gray-400 pt-1">© {{ date('Y') }} Sara &amp; Issac. All rights reserved.</p>
    </div>
</div>
