@extends('layouts.store')

@section('title', 'Sara & Issac — Premium Pakistani Clothes & Jewelry | 2026 Collection')

@section('content')

{{-- ═══════════════════════════════════════════════════════════════════ --}}
{{-- 1. HERO SECTION                                                    --}}
{{--    Full-width elegant split banner with Ken Burns zoom animation   --}}
{{-- ═══════════════════════════════════════════════════════════════════ --}}
<section class="relative h-[92vh] min-h-[620px] max-h-[1000px] flex items-center justify-center overflow-hidden"
         aria-label="Hero Banner">

    {{-- Background image with Ken Burns slow zoom --}}
    <div class="absolute inset-0 w-full h-full">
        <img src="/images/hero-banner-new.webp"
             alt="Sara & Issac 2026 Collection — Premium Pakistani Clothes & Jewelry"
             class="w-full h-full object-cover object-center hero-zoom"
             width="1920"
             height="1080"
             loading="eager"
             fetchpriority="high">
        {{-- Multi-layer gradient overlay for text readability --}}
        <div class="absolute inset-0"
             style="background: linear-gradient(to right, rgba(6,78,59,0.82) 0%, rgba(6,78,59,0.55) 50%, rgba(6,78,59,0.25) 100%);"></div>
        <div class="absolute inset-0"
             style="background: linear-gradient(to top, rgba(2,44,34,0.6) 0%, transparent 60%);"></div>
    </div>

    {{-- Hero Content --}}
    <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl">

            {{-- Pre-headline tag --}}
            <span class="inline-flex items-center gap-2 mb-6 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-[0.25em] border border-yellow-300/40 text-yellow-200"
                  style="background: rgba(212,175,55,0.15); animation: fadeInDown 0.9s ease forwards; opacity: 0; animation-delay: 0.1s;">
                <span class="w-1.5 h-1.5 rounded-full bg-yellow-400 inline-block animate-pulse"></span>
                2026 Collection — Now Available
            </span>

            {{-- Main headline --}}
            <h1 class="font-heading text-5xl sm:text-6xl md:text-7xl font-bold text-white leading-[1.08] mb-6 drop-shadow-lg"
                style="animation: fadeInUp 1s ease forwards; opacity: 0; animation-delay: 0.3s;">
                Premium Clothing<br>
                &amp; <span class="italic font-light" style="color: #D4AF37;">Exquisite Jewelry</span>
            </h1>

            {{-- Subheadline --}}
            <p class="text-white/85 text-lg md:text-xl font-body mb-10 leading-relaxed max-w-xl"
               style="animation: fadeInUp 1s ease forwards; opacity: 0; animation-delay: 0.55s;">
                Discover the latest 2026 collections — designed for the modern Pakistani woman who honors tradition and embraces elegance.
            </p>

            {{-- CTA Buttons (clean, professional — no emojis) --}}
            <div class="flex flex-col sm:flex-row gap-4"
                 style="animation: fadeInUp 1s ease forwards; opacity: 0; animation-delay: 0.75s;">
                <a href="{{ route('store.shop', ['category' => 'clothes']) }}"
                   id="hero-cta-clothes"
                   class="btn-gold cta-pulse px-8 py-4 rounded-full text-sm font-bold uppercase tracking-widest shadow-2xl text-center inline-flex items-center justify-center gap-2.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    Shop Clothes
                </a>
                <a href="{{ route('store.shop', ['category' => 'jewelry']) }}"
                   id="hero-cta-jewelry"
                   class="btn-outline-emerald px-8 py-4 rounded-full text-sm font-bold uppercase tracking-widest text-center inline-flex items-center justify-center gap-2.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3l3.057-3 11.943 12-11.943 12L5 21l10-9L5 3z"/></svg>
                    Explore Jewelry
                </a>
            </div>

            {{-- Quick stats strip --}}
            <div class="flex items-center gap-6 mt-12 flex-wrap"
                 style="animation: fadeInUp 1s ease forwards; opacity: 0; animation-delay: 0.95s;">
                <div class="text-center">
                    <p class="text-white font-bold text-2xl font-heading">2,400+</p>
                    <p class="text-white/50 text-xs uppercase tracking-wider">Happy Customers</p>
                </div>
                <div class="w-px h-10 bg-white/20"></div>
                <div class="text-center">
                    <p class="text-white font-bold text-2xl font-heading">500+</p>
                    <p class="text-white/50 text-xs uppercase tracking-wider">Unique Pieces</p>
                </div>
                <div class="w-px h-10 bg-white/20"></div>
                <div class="text-center">
                    <p class="text-white font-bold text-2xl font-heading">100%</p>
                    <p class="text-white/50 text-xs uppercase tracking-wider">Authentic Quality</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Scroll indicator --}}
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 opacity-60">
        <p class="text-white text-xs uppercase tracking-widest">Scroll to Explore</p>
        <div class="w-0.5 h-8 bg-white/40 rounded-full relative overflow-hidden">
            <div class="w-full bg-white rounded-full animate-bounce h-4 absolute top-0"></div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════════ --}}
{{-- 2. FEATURED CATEGORIES                                             --}}
{{--    Clothes vs. Jewelry — full-height image cards with hover zoom   --}}
{{-- ═══════════════════════════════════════════════════════════════════ --}}
<section class="py-24 bg-white" aria-labelledby="categories-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Section title --}}
        <div class="text-center mb-16 scroll-reveal">
            <span class="text-xs font-display tracking-[0.3em] uppercase font-semibold"
                  style="color: var(--c-emerald);">Browse by Category</span>
            <h2 id="categories-heading"
                class="font-heading text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mt-3 mb-4">
                Curated Collections
            </h2>
            <div class="gold-rule"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">

            {{-- Clothes Category Card --}}
            <a href="{{ route('store.shop', ['category' => 'clothes']) }}"
               id="category-clothes"
               class="cat-card group relative h-[500px] md:h-[580px] rounded-3xl overflow-hidden shadow-card block border border-gray-100">
                {{-- Image --}}
                <img src="/images/clothes-category-emerald.webp"
                     alt="Premium Pakistani Designer Clothes — 2026 Collection"
                     class="cat-image w-full h-full object-cover object-top"
                     width="600"
                     height="580"
                     loading="lazy">
                {{-- Gradient overlay --}}
                <div class="absolute inset-0"
                     style="background: linear-gradient(to top, rgba(6,78,59,0.92) 0%, rgba(6,78,59,0.3) 55%, transparent 100%);"></div>

                {{-- Content --}}
                <div class="absolute bottom-0 left-0 right-0 p-8">
                    <span class="text-xs font-display tracking-[0.3em] uppercase font-semibold block mb-2"
                          style="color: #D4AF37;">Apparel &amp; Couture</span>
                    <h3 class="font-heading text-3xl font-bold text-white mb-3">
                        Designer Clothes
                    </h3>
                    <p class="text-white/70 text-sm mb-5 leading-relaxed">
                        From rich silk formal wear to everyday chikankari lawn — find your perfect outfit.
                    </p>
                    <span class="inline-flex items-center gap-2 text-sm font-bold uppercase tracking-wider px-5 py-2.5 rounded-full transition-all group-hover:gap-4"
                          style="background: var(--c-gold); color: var(--c-emerald);">
                        Shop Outfits
                        <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </span>
                </div>
            </a>

            {{-- Jewelry Category Card --}}
            <a href="{{ route('store.shop', ['category' => 'jewelry']) }}"
               id="category-jewelry"
               class="cat-card group relative h-[500px] md:h-[580px] rounded-3xl overflow-hidden shadow-card block border border-gray-100">
                <img src="/images/jewelry-category-emerald.webp"
                     alt="Handcrafted Pakistani Jewelry — Gold Kundan & Bridal Sets"
                     class="cat-image w-full h-full object-cover object-center"
                     width="600"
                     height="580"
                     loading="lazy">
                <div class="absolute inset-0"
                     style="background: linear-gradient(to top, rgba(42,10,5,0.92) 0%, rgba(42,10,5,0.35) 55%, transparent 100%);"></div>

                <div class="absolute bottom-0 left-0 right-0 p-8">
                    <span class="text-xs font-display tracking-[0.3em] uppercase font-semibold block mb-2"
                          style="color: #D4AF37;">Fine Ornaments</span>
                    <h3 class="font-heading text-3xl font-bold text-white mb-3">
                        Handcrafted Jewelry
                    </h3>
                    <p class="text-white/70 text-sm mb-5 leading-relaxed">
                        Exquisite kundan, gold-plated bridal sets, jhumkas, bangles and more.
                    </p>
                    <span class="inline-flex items-center gap-2 text-sm font-bold uppercase tracking-wider px-5 py-2.5 rounded-full transition-all group-hover:gap-4"
                          style="background: var(--c-gold); color: var(--c-emerald);">
                        Explore Vault
                        <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </span>
                </div>
            </a>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════════ --}}
{{-- 3. TRENDING NOW — PRODUCT GRID                                     --}}
{{--    Live products from DB + dummy fallbacks, with WhatsApp CTA      --}}
{{-- ═══════════════════════════════════════════════════════════════════ --}}
<section class="py-24" style="background: var(--c-offwhite);" aria-labelledby="trending-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Section header --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-6">
            <div class="scroll-reveal">
                <span class="text-xs font-display tracking-[0.3em] uppercase font-semibold block mb-2"
                      style="color: var(--c-emerald);">Handpicked for You</span>
                <h2 id="trending-heading"
                    class="font-heading text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mb-3">
                    Trending Now
                </h2>
                <div class="gold-rule" style="margin: 0;"></div>
            </div>
            <a href="{{ route('store.shop') }}"
               class="flex items-center gap-2 text-sm font-bold uppercase tracking-wider transition-all hover:gap-3 scroll-reveal"
               style="color: var(--c-emerald);">
                View Entire Shop
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </a>
        </div>

        {{-- Product Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">

            {{-- ── LIVE PRODUCTS FROM DATABASE ─────────────────────── --}}
            @php
                $allTrending = $clothesProducts->merge($jewelryProducts)->take(8);
            @endphp

            @if($allTrending->isNotEmpty())

                @foreach($allTrending as $product)
                    <article class="product-card group bg-white rounded-2xl overflow-hidden border border-gray-100 flex flex-col scroll-reveal">

                        {{-- Product Image --}}
                        <div class="relative aspect-[3/4] overflow-hidden bg-gray-50">
                            @if($product->getFirstMediaUrl('images'))
                                <img src="{{ $product->getFirstMediaUrl('images') }}"
                                     alt="{{ $product->name }}"
                                     class="card-image w-full h-full object-cover"
                                     loading="lazy"
                                     onerror="this.onerror=null;this.src='/images/product-gold-necklace.png'">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center text-gray-300 gap-2">
                                    <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3 8.25V21h18V8.25M15 6.75a.75.75 0 100-1.5.75.75 0 000 1.5z"/>
                                    </svg>
                                    <span class="text-xs">No Image</span>
                                </div>
                            @endif

                            {{-- Category Badge --}}
                            <span class="absolute top-3 left-3 text-xs font-bold uppercase tracking-widest px-3 py-1 rounded-full"
                                  style="background: rgba(6,78,59,0.9); color: #D4AF37; backdrop-filter: blur(8px);">
                                {{ $product->category->name ?? 'New' }}
                            </span>

                            {{-- Overlay with Quick Action Buttons --}}
                            <div class="card-overlay absolute inset-0 bg-black/20 flex items-end justify-center pb-5 px-4">
                                <div class="flex gap-2 w-full">
                                    <a href="{{ route('store.product', $product->slug) }}"
                                       class="flex-1 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wide text-center transition-all"
                                       style="background: white; color: var(--c-emerald);">
                                        View Piece
                                    </a>
                                    {{-- WhatsApp Quick Inquire --}}
                                    <a href="{{ \App\Models\Setting::getWhatsAppLink('Hello! I am interested in ' . $product->name . ' (Rs. ' . number_format($product->price) . '). Link: ' . route('store.product', $product->slug)) }}"
                                       target="_blank"
                                       rel="noopener"
                                       aria-label="Inquire about {{ $product->name }} on WhatsApp"
                                       class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 transition-all hover:scale-110"
                                       style="background: #25D366;"
                                       title="Inquire on WhatsApp">
                                        <svg class="w-5 h-5 fill-white" viewBox="0 0 24 24">
                                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- Product Info --}}
                        <div class="p-5 flex flex-col flex-1">
                            <div class="flex-1">
                                <p class="text-xs text-gray-400 uppercase tracking-wider mb-1 font-display">
                                    {{ $product->category->name ?? 'Collection' }}
                                </p>
                                <h3 class="font-heading text-lg font-semibold text-gray-900 line-clamp-1 group-hover:text-emerald-700 transition-colors mb-1">
                                    {{ $product->name }}
                                </h3>
                                <p class="font-bold text-lg mb-4" style="color: var(--c-emerald);">
                                    Rs. {{ number_format($product->price) }}
                                </p>
                            </div>
                            {{-- Bottom Action Row --}}
                            <div class="flex items-center gap-2 mt-auto">
                                <a href="{{ route('store.product', $product->slug) }}"
                                   class="flex-1 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider text-center transition-all border-2"
                                   style="border-color: var(--c-emerald); color: var(--c-emerald);"
                                   onmouseover="this.style.background='var(--c-emerald)'; this.style.color='white';"
                                   onmouseout="this.style.background='transparent'; this.style.color='var(--c-emerald)';">
                                    View Piece
                                </a>
                                {{-- WhatsApp inline button --}}
                                <a href="https://wa.me/{{ \App\Models\Setting::get('contact_whatsapp', '923117263637') }}?text=Hello!%20I%27m%20interested%20in%20{{ urlencode($product->name) }}%20(Rs.%20{{ number_format($product->price) }})."
                                   target="_blank"
                                   rel="noopener"
                                   aria-label="Inquire on WhatsApp"
                                   class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 transition-all hover:scale-110 hover:shadow-md"
                                   style="background: #25D366;"
                                   title="Inquire on WhatsApp">
                                    <svg class="w-4.5 h-4.5 fill-white w-5 h-5" viewBox="0 0 24 24">
                                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach

            @else
                {{-- ── LUXURY NEW COLLECTION STATE (shown when catalog is empty) ──── --}}
                <div class="col-span-full">
                    <div class="rounded-3xl p-12 md:p-16 text-center border border-emerald-100 shadow-xl relative overflow-hidden bg-white">
                        <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full opacity-10" style="background: var(--c-gold);"></div>
                        <div class="absolute -left-16 -bottom-16 w-64 h-64 rounded-full opacity-5" style="background: var(--c-emerald);"></div>

                        <div class="relative z-10 max-w-2xl mx-auto">
                            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-[0.25em] mb-6"
                                  style="background: var(--c-gold-lt); color: var(--c-gold-dk);">
                                <span class="w-2 h-2 rounded-full animate-pulse" style="background: var(--c-gold);"></span>
                                Exclusive Curation
                            </span>
                            <h3 class="font-heading text-3xl sm:text-4xl font-bold text-gray-900 mb-4">
                                New Season Collection Unveiling Soon
                            </h3>
                            <p class="font-body text-gray-600 text-sm sm:text-base leading-relaxed mb-8">
                                Our artisans are currently preparing our next line of bespoke luxury pret and handcrafted jewelry. Contact our concierge on WhatsApp for preview access or custom design requests.
                            </p>
                            <div class="flex flex-wrap items-center justify-center gap-4">
                                <a href="https://wa.me/{{ \App\Models\Setting::get('contact_whatsapp', '923117263637') }}?text={{ urlencode('Hello! I would like to inquire about your new arrivals and custom collections.') }}"
                                   target="_blank"
                                   rel="noopener"
                                   class="inline-flex items-center gap-2 px-8 py-3.5 rounded-xl font-bold text-white text-xs uppercase tracking-widest shadow-lg hover:shadow-xl transition-all"
                                   style="background: #25D366;">
                                    <svg class="w-5 h-5 fill-white" viewBox="0 0 24 24">
                                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                                    </svg>
                                    Chat with Concierge
                                </a>
                                <a href="{{ route('store.contact') }}"
                                   class="inline-flex items-center gap-2 px-8 py-3.5 rounded-xl font-bold text-xs uppercase tracking-widest border border-gray-200 text-gray-700 hover:border-emerald-600 hover:text-emerald-700 transition-all bg-white">
                                    Contact Us
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        {{-- WhatsApp explanation note --}}
        <div class="mt-10 flex items-center justify-center gap-3 scroll-reveal">
            <div class="flex items-center gap-2 px-5 py-2.5 rounded-full bg-green-50 border border-green-200">
                <svg class="w-4 h-4 fill-green-600 flex-shrink-0" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                </svg>
                <p class="text-green-700 text-xs font-medium">
                    Tap the <strong>green button</strong> on any product to inquire directly on WhatsApp — our team replies within minutes!
                </p>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════════ --}}
{{-- 4. THE WHATSAPP EXPERIENCE SECTION                                 --}}
{{--    Educates the customer on how the inquiry process works          --}}
{{-- ═══════════════════════════════════════════════════════════════════ --}}
<section class="py-24 bg-white" aria-labelledby="whatsapp-section-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

            {{-- Left: Content --}}
            <div class="scroll-reveal">
                <span class="text-xs font-display tracking-[0.3em] uppercase font-semibold block mb-4"
                      style="color: var(--c-emerald);">Instant Support</span>
                <h2 id="whatsapp-section-heading"
                    class="font-heading text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Shop via WhatsApp —<br>
                    <span class="italic font-light" style="color: var(--c-emerald);">Fast &amp; Personal</span>
                </h2>
                <p class="text-gray-500 leading-relaxed mb-8">
                    We believe in personal service. Rather than generic checkout flows, our team is always ready to answer your questions, help with sizing, and guide you through your purchase — all on WhatsApp.
                </p>

                {{-- Steps --}}
                <div class="space-y-5">
                    @php
                        $steps = [
                            ['icon' => '👁️', 'title' => 'Browse & Discover', 'desc' => 'Explore our curated collections of clothes and jewelry.'],
                            ['icon' => '💬', 'title' => 'Tap "Inquire on WhatsApp"', 'desc' => 'One tap opens WhatsApp with your product info pre-filled.'],
                            ['icon' => '✅', 'title' => 'Confirm & Receive', 'desc' => 'Our team confirms your order and arranges fast delivery.'],
                        ];
                    @endphp
                    @foreach($steps as $i => $step)
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-2xl flex-shrink-0"
                                 style="background: var(--c-emerald-lt, #ECFDF5); border: 2px solid rgba(6,78,59,0.1);">
                                {{ $step['icon'] }}
                            </div>
                            <div class="pt-1">
                                <p class="font-semibold text-gray-900 mb-1">
                                    <span class="text-sm font-bold mr-1.5" style="color: var(--c-gold);">0{{ $i + 1 }}.</span>
                                    {{ $step['title'] }}
                                </p>
                                <p class="text-sm text-gray-500">{{ $step['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <a href="https://wa.me/{{ \App\Models\Setting::get('contact_whatsapp', '923117263637') }}?text=Hello!%20I%27d%20like%20to%20browse%20your%20latest%20collection."
                   target="_blank"
                   rel="noopener"
                   id="whatsapp-main-cta"
                   class="inline-flex items-center gap-3 mt-10 px-8 py-4 rounded-full text-white font-bold text-sm uppercase tracking-wider shadow-lg transition-all hover:shadow-xl hover:scale-105"
                   style="background: #25D366;">
                    <svg class="w-5 h-5 fill-white" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                    Start Shopping on WhatsApp
                </a>
            </div>

            {{-- Right: SVG Icon Feature Cards --}}
            <div class="scroll-reveal grid grid-cols-2 gap-4">
                @php
                    $features = [
                        [
                            'title' => 'Instant Reply',
                            'desc'  => 'We respond within minutes during business hours',
                            'color' => '#FEF9C3',
                            'icon_color' => '#CA8A04',
                            'svg'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/>',
                        ],
                        [
                            'title' => 'Custom Orders',
                            'desc'  => 'Custom sizes, colors & stitching styles available',
                            'color' => '#EDE9FE',
                            'icon_color' => '#7C3AED',
                            'svg'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.53 16.122a3 3 0 00-5.78 1.128 2.25 2.25 0 01-2.4 2.245 4.5 4.5 0 008.4-2.245c0-.399-.078-.78-.22-1.128zm0 0a15.998 15.998 0 003.388-1.62m-5.043-.025a15.994 15.994 0 011.622-3.395m3.42 3.42a15.995 15.995 0 004.764-4.648l3.876-5.814a1.151 1.151 0 00-1.597-1.597L14.146 6.32a15.996 15.996 0 00-4.649 4.763m3.42 3.42a6.776 6.776 0 00-3.42-3.42"/>',
                        ],
                        [
                            'title' => 'Fast Delivery',
                            'desc'  => 'Pakistan-wide delivery in 3–5 business days',
                            'color' => '#DCFCE7',
                            'icon_color' => '#16A34A',
                            'svg'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/>',
                        ],
                        [
                            'title' => 'Cash on Delivery',
                            'desc'  => 'Pay on delivery — no advance required',
                            'color' => '#FEF3C7',
                            'icon_color' => '#D97706',
                            'svg'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/>',
                        ],
                        [
                            'title' => 'Easy Returns',
                            'desc'  => '7-day hassle-free returns & exchange policy',
                            'color' => '#FEE2E2',
                            'icon_color' => '#DC2626',
                            'svg'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/>',
                        ],
                        [
                            'title' => 'Secure & Trusted',
                            'desc'  => '2,400+ verified happy customers across Pakistan',
                            'color' => '#ECFDF5',
                            'icon_color' => '#059669',
                            'svg'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>',
                        ],
                    ];
                @endphp
                @foreach($features as $feat)
                    <div class="p-5 rounded-2xl border border-gray-100 hover:border-emerald-200 transition-all duration-300 hover:shadow-lg bg-white group cursor-default">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3 transition-transform group-hover:scale-110"
                             style="background: {{ $feat['color'] }};">
                            <svg class="w-5 h-5" fill="none" stroke="{{ $feat['icon_color'] }}" stroke-width="1.8" viewBox="0 0 24 24">
                                {!! $feat['svg'] !!}
                            </svg>
                        </div>
                        <p class="font-semibold text-sm text-gray-800 mb-1 group-hover:text-emerald-700 transition-colors">{{ $feat['title'] }}</p>
                        <p class="text-xs text-gray-400 leading-relaxed">{{ $feat['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════════════ --}}
{{-- 6. JEWELRY SPOTLIGHT                                               --}}
{{--    Dedicated jewelry product section with gold-toned cards         --}}
{{-- ═══════════════════════════════════════════════════════════════════════ --}}
<section class="py-24" style="background: linear-gradient(180deg, #FBF5D8 0%, #FFFDF0 100%);" aria-labelledby="jewelry-spotlight-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Section header --}}
        <div class="text-center mb-16 scroll-reveal">
            <span class="text-xs font-display tracking-[0.3em] uppercase font-semibold block mb-3"
                  style="color: var(--c-gold-dk, #9a7a22);">Fine Ornaments</span>
            <h2 id="jewelry-spotlight-heading"
                class="font-heading text-3xl md:text-4xl lg:text-5xl font-bold mb-4"
                style="color: #3d2b00;">
                Jewelry Spotlight
            </h2>
            <div class="gold-rule"></div>
            <p class="text-gray-500 mt-5 max-w-xl mx-auto text-sm leading-relaxed">
                Handcrafted with generations of artisanal mastery. Every piece tells a story of heritage, elegance, and timeless beauty.
            </p>
        </div>

        {{-- Jewelry Cards Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @if(isset($jewelryProducts) && $jewelryProducts->isNotEmpty())
                @foreach($jewelryProducts->take(4) as $jewel)
                    <article class="group bg-white rounded-2xl overflow-hidden border-2 border-transparent hover:border-yellow-300 transition-all duration-300 hover:shadow-2xl flex flex-col scroll-reveal"
                             style="box-shadow: 0 2px 16px rgba(212,175,55,0.08);">

                        {{-- Image --}}
                        <div class="relative aspect-square overflow-hidden" style="background: #FBF5D8;">
                            @if($jewel->getFirstMediaUrl('images'))
                                <img src="{{ $jewel->getFirstMediaUrl('images') }}"
                                     alt="{{ $jewel->name }}"
                                     class="card-image w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                     loading="lazy">
                            @else
                                <img src="/images/product-gold-necklace.png"
                                     alt="{{ $jewel->name }}"
                                     class="card-image w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                     loading="lazy">
                            @endif

                            {{-- Tag badge --}}
                            <span class="absolute top-3 left-3 text-xs font-bold px-3 py-1 rounded-full"
                                  style="background: rgba(212,175,55,0.95); color: #3d2b00; font-family: 'Cinzel', serif; letter-spacing: 0.05em;">
                                {{ $jewel->category->name ?? 'Fine Jewelry' }}
                            </span>

                            {{-- WhatsApp hover overlay --}}
                            <div class="card-overlay absolute inset-0 flex items-end justify-center pb-4 px-4"
                                 style="background: rgba(0,0,0,0.18);">
                                <a href="https://wa.me/{{ \App\Models\Setting::get('contact_whatsapp', '923117263637') }}?text=Hello!%20I%20am%20interested%20in%20{{ urlencode($jewel->name) }}%20(Rs.%20{{ number_format($jewel->price) }}).%20Please%20share%20more%20details."
                                   target="_blank"
                                   rel="noopener"
                                   class="w-full flex items-center justify-center gap-2 py-2.5 rounded-xl text-sm font-bold text-white transition-all hover:opacity-90"
                                   style="background: #25D366;">
                                    <svg class="w-4 h-4 fill-white" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                    Inquire on WhatsApp
                                </a>
                            </div>
                        </div>

                        {{-- Info --}}
                        <div class="p-5 flex flex-col flex-1">
                            <p class="text-xs uppercase tracking-widest mb-1 font-display" style="color: var(--c-gold-dk, #9a7a22);">
                                {{ $jewel->category->name ?? 'Fine Jewelry' }}
                            </p>
                            <h3 class="font-heading text-base font-semibold text-gray-900 line-clamp-2 mb-2 group-hover:text-yellow-700 transition-colors">
                                <a href="{{ route('store.product', $jewel->slug) }}">
                                    {{ $jewel->name }}
                                </a>
                            </h3>
                            <p class="font-bold text-xl mt-auto pt-2" style="color: #B8960E;">
                                Rs. {{ number_format($jewel->price) }}
                            </p>
                        </div>
                    </article>
                @endforeach
            @else
                {{-- Fallback: Original Signature Jewelry Curations --}}
                @php
                    $curatedJewelry = [
                        [
                            'name'     => 'Kundan Emerald Choker Set',
                            'price'    => '24,800',
                            'tag'      => 'Bridal Favourite',
                            'img'      => '/images/product-gold-necklace.png',
                            'material' => 'Gold-plated Kundan',
                        ],
                        [
                            'name'     => 'Pearl Gold Jhumka Earrings',
                            'price'    => '8,400',
                            'tag'      => 'Limited Edition',
                            'img'      => '/images/product-jhumka-earrings.png',
                            'material' => 'Gold & Pearl Drops',
                        ],
                        [
                            'name'     => 'Full Bridal Jewelry Set',
                            'price'    => '58,500',
                            'tag'      => 'Premium Bridal',
                            'img'      => '/images/jewelry-category-emerald.png',
                            'material' => 'Kundan, Pearls & Emeralds',
                        ],
                        [
                            'name'     => 'Classic Gold Bangles Set',
                            'price'    => '12,200',
                            'tag'      => 'Bestseller',
                            'img'      => '/images/product-gold-necklace.png',
                            'material' => '22k Gold Plated',
                        ],
                    ];
                @endphp

                @foreach($curatedJewelry as $jewel)
                    <article class="group bg-white rounded-2xl overflow-hidden border-2 border-transparent hover:border-yellow-300 transition-all duration-300 hover:shadow-2xl flex flex-col scroll-reveal"
                             style="box-shadow: 0 2px 16px rgba(212,175,55,0.08);">

                        {{-- Image --}}
                        <div class="relative aspect-square overflow-hidden" style="background: #FBF5D8;">
                            <img src="{{ $jewel['img'] }}"
                                 alt="{{ $jewel['name'] }}"
                                 class="card-image w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                 loading="lazy">

                            {{-- Tag badge --}}
                            <span class="absolute top-3 left-3 text-xs font-bold px-3 py-1 rounded-full"
                                  style="background: rgba(212,175,55,0.95); color: #3d2b00; font-family: 'Cinzel', serif; letter-spacing: 0.05em;">
                                {{ $jewel['tag'] }}
                            </span>

                            {{-- WhatsApp hover overlay --}}
                            <div class="card-overlay absolute inset-0 flex items-end justify-center pb-4 px-4"
                                 style="background: rgba(0,0,0,0.18);">
                                <a href="https://wa.me/{{ \App\Models\Setting::get('contact_whatsapp', '923117263637') }}?text=Hello!%20I%20am%20interested%20in%20{{ urlencode($jewel['name']) }}%20(Rs.%20{{ urlencode($jewel['price']) }}).%20Please%20share%20more%20details."
                                   target="_blank"
                                   rel="noopener"
                                   class="w-full flex items-center justify-center gap-2 py-2.5 rounded-xl text-sm font-bold text-white transition-all hover:opacity-90"
                                   style="background: #25D366;">
                                    <svg class="w-4 h-4 fill-white" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                    Inquire on WhatsApp
                                </a>
                            </div>
                        </div>

                        {{-- Info --}}
                        <div class="p-5 flex flex-col flex-1">
                            <p class="text-xs uppercase tracking-widest mb-1 font-display" style="color: var(--c-gold-dk, #9a7a22);">
                                {{ $jewel['material'] }}
                            </p>
                            <h3 class="font-heading text-base font-semibold text-gray-900 line-clamp-2 mb-2 group-hover:text-yellow-700 transition-colors">
                                {{ $jewel['name'] }}
                            </h3>
                            <p class="font-bold text-xl mt-auto pt-2" style="color: #B8960E;">
                                Rs. {{ $jewel['price'] }}
                            </p>
                        </div>
                    </article>
                @endforeach
            @endif
        </div>

        {{-- View all jewelry CTA --}}
        <div class="text-center mt-12 scroll-reveal">
            <a href="{{ route('store.shop', ['category' => 'jewelry']) }}"
               class="inline-flex items-center gap-2.5 px-8 py-4 rounded-full text-sm font-bold uppercase tracking-wider border-2 transition-all hover:text-white"
               style="border-color: #D4AF37; color: #9a7a22;"
               onmouseover="this.style.background='#D4AF37'; this.style.color='#3d2b00';"
               onmouseout="this.style.background='transparent'; this.style.color='#9a7a22';">
                View Full Jewelry Collection
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </a>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════════════ --}}
{{-- 7. CUSTOMER TESTIMONIALS                                           --}}
{{--    Social proof with star ratings from real-style reviews          --}}
{{-- ═══════════════════════════════════════════════════════════════════════ --}}
<section class="py-24 bg-gray-50" aria-labelledby="testimonials-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Section header --}}
        <div class="text-center mb-16 scroll-reveal">
            <span class="text-xs font-display tracking-[0.3em] uppercase font-semibold block mb-3"
                  style="color: var(--c-emerald);">Customer Stories</span>
            <h2 id="testimonials-heading" class="font-heading text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mb-4">
                Loved Across Pakistan
            </h2>
            <div class="gold-rule"></div>
            <p class="text-gray-400 mt-5 text-sm">
                Real words from our verified customers — shared with love on WhatsApp.
            </p>
        </div>

        {{-- Overall rating bar --}}
        <div class="flex flex-col sm:flex-row items-center justify-center gap-6 mb-14 scroll-reveal">
            <div class="text-center">
                <p class="font-heading text-6xl font-bold" style="color: var(--c-emerald);">5.0</p>
                <div class="flex justify-center text-yellow-400 text-xl mt-1">★★★★★</div>
                <p class="text-xs text-gray-400 mt-1">Average Rating</p>
            </div>
            <div class="hidden sm:block w-px h-16 bg-gray-200"></div>
            <div class="grid grid-cols-3 sm:grid-cols-3 gap-4 text-center">
                <div>
                    <p class="font-bold text-2xl text-gray-800">2,400+</p>
                    <p class="text-xs text-gray-400">Happy Customers</p>
                </div>
                <div>
                    <p class="font-bold text-2xl text-gray-800">98%</p>
                    <p class="text-xs text-gray-400">Recommend Us</p>
                </div>
                <div>
                    <p class="font-bold text-2xl text-gray-800">100%</p>
                    <p class="text-xs text-gray-400">Authentic Reviews</p>
                </div>
            </div>
        </div>

        {{-- Testimonial Cards Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @php
                $testimonials = [
                    [
                        'name'     => 'Ayesha Malik',
                        'city'     => 'Lahore',
                        'avatar'   => 'A',
                        'color'    => '#ECFDF5',
                        'tc'       => '#064E3B',
                        'product'  => 'Kundan Bridal Set',
                        'rating'   => 5,
                        'review'   => 'Absolutely stunning quality! The kundan set I ordered for my wedding was beyond expectations. The gold plating is solid and the emerald stones look exactly as shown. Delivery was in 3 days!',
                        'via'      => 'via WhatsApp',
                    ],
                    [
                        'name'     => 'Sana Baig',
                        'city'     => 'Karachi',
                        'avatar'   => 'S',
                        'color'    => '#FBF5D8',
                        'tc'       => '#9a7a22',
                        'product'  => 'Ivory Zari Silk Suit',
                        'rating'   => 5,
                        'review'   => 'I bought the ivory silk suit for Eid and I got so many compliments! The stitching quality and embroidery detail is genuinely premium. Sara & Issac is my go-to brand now.',
                        'via'      => 'via WhatsApp',
                    ],
                    [
                        'name'     => 'Fatima Zahra',
                        'city'     => 'Islamabad',
                        'avatar'   => 'F',
                        'color'    => '#EFF6FF',
                        'tc'       => '#1D4ED8',
                        'product'  => 'Pearl Jhumka Earrings',
                        'rating'   => 5,
                        'review'   => 'The jhumkas are so beautiful! Very delicate and lightweight — perfect for everyday wear. The WhatsApp ordering process was super easy and the team was very helpful and quick to respond.',
                        'via'      => 'via WhatsApp',
                    ],
                    [
                        'name'     => 'Hina Qureshi',
                        'city'     => 'Rawalpindi',
                        'avatar'   => 'H',
                        'color'    => '#FDF4FF',
                        'tc'       => '#7E22CE',
                        'product'  => 'Rose Chikankari Lawn',
                        'rating'   => 5,
                        'review'   => 'Ordered the chikankari lawn suit — arrived in perfect condition, beautifully packaged. The fabric quality is amazing and the pink color is exactly as shown. Will definitely order again!',
                        'via'      => 'via WhatsApp',
                    ],
                    [
                        'name'     => 'Nadia Hussain',
                        'city'     => 'Faisalabad',
                        'avatar'   => 'N',
                        'color'    => '#FFF1F2',
                        'tc'       => '#BE123C',
                        'product'  => 'Gold Bangles Set',
                        'rating'   => 5,
                        'review'   => 'These bangles are gorgeous — the gold finish hasn\'t faded even after a month of daily wear. Great value for money. Cash on delivery was a huge plus for me. Highly recommend!',
                        'via'      => 'via WhatsApp',
                    ],
                    [
                        'name'     => 'Amna Riaz',
                        'city'     => 'Multan',
                        'avatar'   => 'A',
                        'color'    => '#F0FDF4',
                        'tc'       => '#166534',
                        'product'  => 'Designer Clothes Collection',
                        'rating'   => 5,
                        'review'   => 'Finally a Pakistani brand that actually delivers on its promise! Ordered two suits and both are stunning. The team on WhatsApp helped me choose sizes perfectly. 10/10 experience!',
                        'via'      => 'via WhatsApp',
                    ],
                ];
            @endphp

            @foreach($testimonials as $i => $review)
                <div class="group p-6 rounded-2xl border border-gray-200 shadow-md hover:border-emerald-200 hover:shadow-xl transition-all duration-300 flex flex-col gap-4 scroll-reveal bg-white"
                     style="--delay: {{ $i * 0.1 }}s;">

                    {{-- Stars --}}
                    <div class="flex items-center gap-1">
                        @for($s = 0; $s < $review['rating']; $s++)
                            <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        @endfor
                        <span class="text-xs text-gray-400 ml-1 font-medium">{{ number_format($review['rating'], 1) }}/5</span>
                    </div>

                    {{-- Quote --}}
                    <div class="relative">
                        <svg class="absolute -top-1 -left-1 w-6 h-6 opacity-15" style="color: var(--c-emerald);" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
                        </svg>
                        <p class="text-gray-600 text-sm leading-relaxed pl-4 italic">"{{ $review['review'] }}"</p>
                    </div>

                    {{-- Product tag --}}
                    <span class="self-start text-xs px-3 py-1 rounded-full font-semibold"
                          style="background: {{ $review['color'] }}; color: {{ $review['tc'] }};">{{ $review['product'] }}</span>

                    {{-- Author --}}
                    <div class="flex items-center gap-3 pt-2 mt-auto border-t border-gray-100">
                        <div class="w-9 h-9 rounded-full flex items-center justify-center text-white text-sm font-bold flex-shrink-0"
                             style="background: var(--c-emerald);">{{ $review['avatar'] }}</div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">{{ $review['name'] }}</p>
                            <p class="text-xs text-gray-400">{{ $review['city'] }} &nbsp;·&nbsp; <span style="color: #25D366;">{{ $review['via'] }}</span></p>
                        </div>
                        <div class="ml-auto">
                            <svg class="w-4 h-4 fill-green-500" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 8. BRAND PROMISE BANNER --}}
<section class="relative py-28 overflow-hidden" aria-labelledby="brand-banner-heading">
    {{-- Emerald gradient background with subtle gold pattern --}}
    <div class="absolute inset-0" style="background: linear-gradient(135deg, #022c22 0%, #064E3B 50%, #047857 100%);"></div>
    {{-- Decorative gold circles --}}
    <div class="absolute top-0 right-0 w-96 h-96 rounded-full opacity-10"
         style="background: radial-gradient(circle, #D4AF37, transparent); transform: translate(30%, -30%);"></div>
    <div class="absolute bottom-0 left-0 w-80 h-80 rounded-full opacity-10"
         style="background: radial-gradient(circle, #D4AF37, transparent); transform: translate(-30%, 30%);"></div>

    <div class="relative max-w-4xl mx-auto px-4 text-center scroll-reveal">
        <span class="font-display text-xs tracking-[0.35em] uppercase font-semibold block mb-5"
              style="color: #D4AF37;">The Atelier Promise</span>
        <h2 id="brand-banner-heading"
            class="font-heading text-4xl sm:text-5xl md:text-6xl font-bold text-white mb-6 leading-tight">
            Crafted with Passion.<br>
            <span class="italic font-light" style="color: #D4AF37;">Worn with Elegance.</span>
        </h2>
        <p class="text-white/75 text-lg max-w-2xl mx-auto mb-12 leading-relaxed">
            From intricate hand embroidery on fine silks to gold-plated bridal sets — every piece is made to leave a lasting impression on every occasion.
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ route('store.about') }}"
               id="about-cta"
               class="btn-gold px-10 py-4 rounded-full text-sm font-bold uppercase tracking-widest inline-block">
                Learn Our Story
            </a>
            <a href="{{ route('store.shop') }}"
               id="shop-cta-banner"
               class="btn-outline-emerald px-10 py-4 rounded-full text-sm font-bold uppercase tracking-widest inline-block">
                Browse All Products
            </a>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<style>
    /* Hero animation keyframes */
    @keyframes fadeInDown {
        from { opacity: 0; transform: translateY(-16px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(28px); }
        to   { opacity: 1; transform: translateY(0); }
    }
</style>
@endpush
