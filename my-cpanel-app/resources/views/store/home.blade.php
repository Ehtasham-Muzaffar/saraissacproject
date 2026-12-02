@extends('layouts.store')

@section('title', 'Sara & Issac — Premium Pakistani Clothes & Jewelry | 2026 Collection')

@section('content')

{{-- ══════════════════════════════════════════════════════════════════════ --}}
{{-- 1. HERO SECTION — Full-Bleed Editorial Composition                     --}}
{{-- ══════════════════════════════════════════════════════════════════════ --}}
<section class="relative min-h-[82vh] lg:min-h-[88vh] flex items-center overflow-hidden bg-[#141414]"
         aria-label="Hero Banner">

    {{-- Background Editorial Photograph (Model framed naturally on the right) --}}
    <div class="absolute inset-0 w-full h-full">
        <img src="/images/hero-banner-new.webp?v=2"
             alt="Sara & Issac 2026 Collection — Premium Pakistani Clothes & Jewelry"
             class="w-full h-full object-cover object-[76%_18%] sm:object-[72%_18%] lg:object-[center_18%] hero-zoom"
             width="1920"
             height="1080"
             loading="eager"
             fetchpriority="high">

        {{-- Architectural Left-Weighted Editorial Vignette (keeps model luminous on the right) --}}
        <div class="absolute inset-0 bg-gradient-to-r from-[#111111]/80 via-[#111111]/50 to-[#111111]/10"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-[#111111]/65 via-transparent to-[#111111]/15"></div>
    </div>

    {{-- Editorial Hero Copy --}}
    <div class="relative z-10 w-full max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-12 py-20 lg:py-28">
        <div class="max-w-xl lg:max-w-2xl">

            {{-- Collection Micro-Label --}}
            <div class="inline-flex items-center gap-3 mb-7 animate-fade-in">
                <span class="w-8 h-[1px] bg-[#B89B5E]"></span>
                <span class="text-[11px] font-medium uppercase tracking-[0.26em] text-[#D4BE8D]">
                    2026 Collection — Now Available
                </span>
            </div>

            {{-- High-Contrast Luxury Serif Headline --}}
            <h1 class="font-heading text-5xl sm:text-6xl lg:text-7xl xl:text-[5.25rem] font-normal text-[#FAF9F6] tracking-tight leading-[1.03] mb-7 animate-slide-up">
                Timeless Pret &amp;<br>
                <span class="italic font-normal text-[#D4BE8D]">Exquisite Jewelry</span>
            </h1>

            {{-- Editorial Subheadline --}}
            <p class="text-[#FAF9F6]/80 text-base sm:text-lg font-light leading-relaxed max-w-lg mb-10 animate-slide-up" style="animation-delay: 0.12s;">
                Curated for the modern Pakistani woman who honors generational craft while embracing quiet, effortless sophistication.
            </p>

            {{-- Minimalist CTA Pair --}}
            <div class="flex flex-col sm:flex-row gap-4 animate-slide-up" style="animation-delay: 0.22s;">
                <a href="{{ route('store.shop', ['category' => 'clothes']) }}"
                   id="hero-cta-clothes"
                   class="btn-champagne px-9 py-4 text-[11px]">
                    <span>Shop Clothes</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                    </svg>
                </a>
                <a href="{{ route('store.shop', ['category' => 'jewelry']) }}"
                   id="hero-cta-jewelry"
                   class="btn-outline-light px-9 py-4 text-[11px]">
                    <span>Explore Jewelry</span>
                </a>
            </div>

            {{-- Understated Editorial Metrics Strip --}}
            <div class="flex items-center gap-8 sm:gap-10 mt-14 pt-8 border-t border-white/15 max-w-md animate-fade-in" style="animation-delay: 0.35s;">
                <div>
                    <p class="font-heading text-2xl sm:text-3xl font-medium text-[#FAF9F6] tracking-tight">2,400+</p>
                    <p class="text-[10px] uppercase tracking-[0.2em] text-[#FAF9F6]/55 mt-1">Clients Served</p>
                </div>
                <div class="w-[1px] h-8 bg-white/15"></div>
                <div>
                    <p class="font-heading text-2xl sm:text-3xl font-medium text-[#FAF9F6] tracking-tight">500+</p>
                    <p class="text-[10px] uppercase tracking-[0.2em] text-[#FAF9F6]/55 mt-1">Curated Pieces</p>
                </div>
                <div class="w-[1px] h-8 bg-white/15"></div>
                <div>
                    <p class="font-heading text-2xl sm:text-3xl font-medium text-[#FAF9F6] tracking-tight">100%</p>
                    <p class="text-[10px] uppercase tracking-[0.2em] text-[#FAF9F6]/55 mt-1">Authentic Craft</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Minimalist Scroll Indicator --}}
    <div class="hidden md:flex absolute bottom-8 left-1/2 -translate-x-1/2 flex-col items-center gap-2.5 text-[#FAF9F6]/55">
        <span class="text-[9px] uppercase tracking-[0.3em]">Scroll</span>
        <div class="w-[1px] h-8 bg-gradient-to-b from-[#B89B5E] to-transparent"></div>
    </div>
</section>

{{-- ══════════════════════════════════════════════════════════════════════ --}}
{{-- 2. CURATED COLLECTIONS — Architectural Editorial Split                 --}}
{{-- ══════════════════════════════════════════════════════════════════════ --}}
<section class="py-16 lg:py-24 bg-[#FAF9F6]" aria-labelledby="categories-heading">
    <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-12">

        {{-- Section Header --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12 lg:mb-16 scroll-reveal">
            <div>
                <span class="micro-label text-[#9A7B4F] block mb-3">Browse by Department</span>
                <h2 id="categories-heading"
                    class="font-heading text-4xl sm:text-5xl font-normal tracking-tight text-[#141414]">
                    Curated Collections
                </h2>
            </div>
            <p class="text-sm text-[#6E6D6B] max-w-md font-light leading-relaxed">
                Two distinct disciplines united by a singular philosophy — understated luxury, refined silhouettes, and artisanal precision.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-10">

            {{-- Clothes Category Editorial Card --}}
            <a href="{{ route('store.shop', ['category' => 'clothes']) }}"
               id="category-clothes"
               class="group relative aspect-[4/5] sm:aspect-[5/6] lg:aspect-[4/5] max-h-[680px] w-full overflow-hidden bg-[#F3F1ED] block scroll-reveal">
                <img src="/images/clothes-category-emerald.webp"
                     alt="Premium Pakistani Designer Clothes — 2026 Collection"
                     class="w-full h-full object-cover object-top transition-transform duration-700 ease-out group-hover:scale-105"
                     width="800"
                     height="1000"
                     loading="lazy">
                <div class="absolute inset-0 bg-gradient-to-t from-[#111111]/85 via-[#111111]/20 to-transparent transition-opacity duration-500"></div>

                <div class="absolute top-6 left-6">
                    <span class="px-3.5 py-1.5 bg-[#FAF9F6]/85 backdrop-blur-md text-[10px] font-medium uppercase tracking-[0.22em] text-[#141414]">
                        Edition 01
                    </span>
                </div>

                <div class="absolute bottom-0 left-0 right-0 p-8 lg:p-12">
                    <span class="text-[10px] font-medium uppercase tracking-[0.26em] text-[#D4BE8D] block mb-2.5">
                        Apparel &amp; Couture
                    </span>
                    <h3 class="font-heading text-3xl sm:text-4xl font-normal text-[#FAF9F6] tracking-tight mb-3">
                        Designer Clothes
                    </h3>
                    <p class="text-[#FAF9F6]/70 text-sm font-light max-w-sm mb-6 leading-relaxed">
                        From fluid embroidered silks to breathable chikankari ensembles tailored for effortless grace.
                    </p>
                    <span class="inline-flex items-center gap-3 text-[11px] font-medium uppercase tracking-[0.22em] text-[#FAF9F6] pb-1 border-b border-[#B89B5E] group-hover:text-[#D4BE8D] transition-colors">
                        <span>Explore Apparel</span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-300 group-hover:translate-x-1.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                        </svg>
                    </span>
                </div>
            </a>

            {{-- Jewelry Category Editorial Card --}}
            <a href="{{ route('store.shop', ['category' => 'jewelry']) }}"
               id="category-jewelry"
               class="group relative aspect-[4/5] sm:aspect-[5/6] lg:aspect-[4/5] max-h-[680px] w-full overflow-hidden bg-[#F3F1ED] block scroll-reveal">
                <img src="/images/jewelry-category-emerald.webp"
                     alt="Handcrafted Pakistani Jewelry — Gold Kundan & Bridal Sets"
                     class="w-full h-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-105"
                     width="800"
                     height="1000"
                     loading="lazy">
                <div class="absolute inset-0 bg-gradient-to-t from-[#111111]/85 via-[#111111]/20 to-transparent transition-opacity duration-500"></div>

                <div class="absolute top-6 left-6">
                    <span class="px-3.5 py-1.5 bg-[#FAF9F6]/85 backdrop-blur-md text-[10px] font-medium uppercase tracking-[0.22em] text-[#141414]">
                        Edition 02
                    </span>
                </div>

                <div class="absolute bottom-0 left-0 right-0 p-8 lg:p-12">
                    <span class="text-[10px] font-medium uppercase tracking-[0.26em] text-[#D4BE8D] block mb-2.5">
                        Fine Ornaments
                    </span>
                    <h3 class="font-heading text-3xl sm:text-4xl font-normal text-[#FAF9F6] tracking-tight mb-3">
                        Handcrafted Jewelry
                    </h3>
                    <p class="text-[#FAF9F6]/70 text-sm font-light max-w-sm mb-6 leading-relaxed">
                        Heirloom kundan chokers, pearl-drop jhumkas, and ceremonial bridal suites crafted by master karigars.
                    </p>
                    <span class="inline-flex items-center gap-3 text-[11px] font-medium uppercase tracking-[0.22em] text-[#FAF9F6] pb-1 border-b border-[#B89B5E] group-hover:text-[#D4BE8D] transition-colors">
                        <span>Enter the Vault</span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-300 group-hover:translate-x-1.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                        </svg>
                    </span>
                </div>
            </a>
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════════════════════════════ --}}
{{-- 3. TRENDING NOW — SLEEK EDITORIAL PRODUCT GRID                         --}}
{{-- ══════════════════════════════════════════════════════════════════════ --}}
<section class="py-16 lg:py-24 bg-white border-y border-neutral-200/70" aria-labelledby="trending-heading">
    <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-12">

        {{-- Section Header --}}
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-12 lg:mb-16 gap-6 scroll-reveal">
            <div>
                <span class="micro-label text-[#9A7B4F] block mb-3">Selected Pieces</span>
                <h2 id="trending-heading"
                    class="font-heading text-4xl sm:text-5xl font-normal tracking-tight text-[#141414]">
                    Trending Now
                </h2>
            </div>
            <a href="{{ route('store.shop') }}"
               class="inline-flex items-center gap-2.5 text-[11px] font-medium uppercase tracking-[0.22em] text-[#141414] pb-1 border-b border-[#141414]/30 hover:border-[#B89B5E] hover:text-[#9A7B4F] transition-colors self-start sm:self-auto">
                <span>View Entire Archive</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                </svg>
            </a>
        </div>

        {{-- Product Grid --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-x-4 gap-y-10 sm:gap-x-6 sm:gap-y-12 lg:gap-x-8">

            @php
                $allTrending = $clothesProducts->merge($jewelryProducts)->take(8);
            @endphp

            @if($allTrending->isNotEmpty())

                @foreach($allTrending as $product)
                    <article class="group flex flex-col scroll-reveal"
                             x-data="{
                                 adding: false,
                                 quickAdd() {
                                     this.adding = true;
                                     fetch('{{ route('store.cart.add', $product->id) }}', {
                                         method: 'POST',
                                         headers: {
                                             'Content-Type': 'application/json',
                                             'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                                             'Accept': 'application/json'
                                         },
                                         body: JSON.stringify({ qty: 1 })
                                     })
                                     .then(res => res.json())
                                     .then(data => {
                                         this.adding = false;
                                         if (data.success) {
                                             $dispatch('cart-updated', { count: data.cartCount });
                                             const drawer = document.getElementById('cart-drawer-content');
                                             if (drawer) drawer.innerHTML = data.cartHtml;
                                             sideCartOpen = true;
                                         }
                                     })
                                     .catch(() => { this.adding = false; });
                                 }
                             }">

                        {{-- 3:4 Editorial Portrait Container --}}
                        <div class="relative aspect-[3/4] overflow-hidden bg-[#F3F1ED]">
                            <a href="{{ route('store.product', $product->slug) }}" class="block w-full h-full">
                                @if($product->getFirstMediaUrl('images'))
                                    <img src="{{ $product->getFirstMediaUrl('images') }}"
                                         alt="{{ $product->name }}"
                                         class="w-full h-full object-cover object-top transition-transform duration-700 ease-out group-hover:scale-105"
                                         loading="lazy"
                                         onerror="this.onerror=null;this.src='/images/product-gold-necklace.png'">
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center text-[#6E6D6B]/40 gap-2">
                                        <span class="text-[10px] uppercase tracking-[0.22em]">Atelier Preview</span>
                                    </div>
                                @endif
                            </a>

                            {{-- Frosted Glass Floating Badge --}}
                            <div class="absolute top-3 left-3 flex flex-wrap gap-1.5 pointer-events-none">
                                <span class="px-2.5 py-1 bg-[#FAF9F6]/85 backdrop-blur-md text-[9px] sm:text-[10px] font-medium uppercase tracking-[0.18em] text-[#141414]">
                                    {{ $product->category->name ?? 'New Arrival' }}
                                </span>
                                @if($product->sale_price)
                                    <span class="px-2.5 py-1 bg-[#141414]/85 backdrop-blur-md text-[9px] sm:text-[10px] font-medium uppercase tracking-[0.18em] text-[#D4BE8D]">
                                        Archive Offer
                                    </span>
                                @endif
                            </div>

                            {{-- Desktop Slide-Up Quick-Action Frosted Bar (Hidden on Mobile to Keep Clean) --}}
                            <div class="hidden lg:flex absolute inset-x-3 bottom-3 items-center gap-1.5 opacity-0 translate-y-3 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300 ease-out z-10">
                                <button type="button"
                                        @click.prevent="quickAdd()"
                                        :disabled="adding"
                                        class="flex-1 bg-[#141414]/95 hover:bg-[#9A7B4F] text-[#FAF9F6] backdrop-blur-md py-3 px-3 text-[10px] font-medium uppercase tracking-[0.18em] transition-colors">
                                    <span x-show="!adding">Add to Bag</span>
                                    <span x-show="adding" x-cloak>Adding...</span>
                                </button>
                                <a href="{{ route('store.product', $product->slug) }}"
                                   class="bg-[#FAF9F6]/95 hover:bg-white text-[#141414] backdrop-blur-md py-3 px-3.5 text-[10px] font-medium uppercase tracking-[0.18em] transition-colors"
                                   title="Quick View">
                                    View
                                </a>
                                <a href="{{ \App\Models\Setting::getWhatsAppLink('Hello! I am interested in ' . $product->name . ' (Rs. ' . number_format($product->price) . '). Link: ' . route('store.product', $product->slug)) }}"
                                   target="_blank"
                                   rel="noopener"
                                   aria-label="Inquire about {{ $product->name }} on WhatsApp"
                                   title="WhatsApp Concierge Inquiry"
                                   class="w-10 h-[38px] bg-[#FAF9F6]/95 hover:bg-[#141414] text-[#141414] hover:text-[#FAF9F6] backdrop-blur-md flex items-center justify-center flex-shrink-0 transition-colors">
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                                    </svg>
                                </a>
                            </div>
                        </div>

                        {{-- Clean Editorial Product Metadata --}}
                        <div class="pt-4 flex flex-col flex-1">
                            <p class="text-[10px] uppercase tracking-[0.2em] text-[#6E6D6B] mb-1">
                                {{ $product->category->name ?? 'Collection' }}
                            </p>
                            <h3 class="text-sm sm:text-[15px] font-medium text-[#141414] leading-snug line-clamp-1 group-hover:text-[#9A7B4F] transition-colors">
                                <a href="{{ route('store.product', $product->slug) }}">
                                    {{ $product->name }}
                                </a>
                            </h3>
                            <div class="flex items-baseline gap-2.5 mt-1.5">
                                <p class="text-sm font-medium text-[#141414]">
                                    Rs. {{ number_format($product->sale_price ?: $product->price) }}
                                </p>
                                @if($product->sale_price)
                                    <p class="text-xs text-[#6E6D6B] line-through font-light">
                                        Rs. {{ number_format($product->price) }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach

            @else
                {{-- Empty Catalog Editorial State --}}
                <div class="col-span-full">
                    <div class="bg-[#FAF9F6] border border-neutral-200/80 p-12 md:p-20 text-center max-w-3xl mx-auto">
                        <span class="micro-label text-[#9A7B4F] block mb-4">Exclusive Curation</span>
                        <h3 class="font-heading text-3xl sm:text-4xl font-normal tracking-tight text-[#141414] mb-4">
                            New Season Collection Unveiling Soon
                        </h3>
                        <p class="text-[#6E6D6B] text-sm sm:text-base font-light leading-relaxed mb-9 max-w-xl mx-auto">
                            Our artisans are putting final hand-finished details on our upcoming pret and jewelry edition. Connect with our concierge for private previews or bespoke requests.
                        </p>
                        <div class="flex flex-wrap items-center justify-center gap-4">
                            <a href="https://wa.me/{{ \App\Models\Setting::get('contact_whatsapp', '923117263637') }}?text={{ urlencode('Hello! I would like to inquire about your new arrivals and custom collections.') }}"
                               target="_blank"
                               rel="noopener"
                               class="btn-obsidian px-8 py-4 text-[11px]">
                                Chat with Concierge
                            </a>
                            <a href="{{ route('store.contact') }}"
                               class="btn-outline-obsidian px-8 py-4 text-[11px]">
                                Contact Atelier
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════════════════════════════ --}}
{{-- 4. THE ATELIER CONCIERGE (WhatsApp Personal Shopping Experience)       --}}
{{-- ══════════════════════════════════════════════════════════════════════ --}}
<section class="py-16 lg:py-24 bg-[#FAF9F6]" aria-labelledby="whatsapp-section-heading">
    <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">

            {{-- Left Editorial Narrative (5 cols) --}}
            <div class="lg:col-span-5 scroll-reveal">
                <span class="micro-label text-[#9A7B4F] block mb-3">Private Client Service</span>
                <h2 id="whatsapp-section-heading"
                    class="font-heading text-4xl sm:text-5xl font-normal tracking-tight text-[#141414] leading-[1.08] mb-5">
                    Personal Styling via<br>
                    <span class="italic text-[#9A7B4F]">WhatsApp Concierge</span>
                </h2>
                <p class="text-[#6E6D6B] text-sm sm:text-base font-light leading-relaxed mb-10">
                    Prefer bespoke guidance before ordering? Our stylists are available directly on WhatsApp to assist with sizing, fabric close-ups, custom tailoring, and expedited booking.
                </p>

                {{-- Minimalist Numbered Steps --}}
                @php
                    $steps = [
                        ['num' => '01', 'title' => 'Browse & Select', 'desc' => 'Explore our curated ready-to-wear ensembles and heirloom jewelry.'],
                        ['num' => '02', 'title' => 'Connect Directly', 'desc' => 'Tap any WhatsApp concierge button with your chosen piece pre-filled.'],
                        ['num' => '03', 'title' => 'Confirm & Receive', 'desc' => 'Enjoy swift confirmation and tracked delivery to your doorstep.'],
                    ];
                @endphp
                <div class="divide-y divide-neutral-200/80 border-y border-neutral-200/80 mb-10">
                    @foreach($steps as $step)
                        <div class="flex items-start gap-6 py-5">
                            <span class="font-heading text-2xl italic text-[#B89B5E] leading-none pt-0.5">{{ $step['num'] }}</span>
                            <div>
                                <p class="text-xs font-medium uppercase tracking-[0.18em] text-[#141414] mb-1">{{ $step['title'] }}</p>
                                <p class="text-sm text-[#6E6D6B] font-light leading-relaxed">{{ $step['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <a href="https://wa.me/{{ \App\Models\Setting::get('contact_whatsapp', '923117263637') }}?text=Hello!%20I%27d%20like%20to%20browse%20your%20latest%20collection."
                   target="_blank"
                   rel="noopener"
                   id="whatsapp-main-cta"
                   class="btn-obsidian px-9 py-4 text-[11px]">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                    <span>Message Our Stylists</span>
                </a>
            </div>

            {{-- Right Architectural Feature Grid (7 cols) --}}
            <div class="lg:col-span-7 scroll-reveal">
                @php
                    $features = [
                        [
                            'title' => 'Immediate Response',
                            'desc'  => 'Dedicated stylists reply within minutes during atelier hours.',
                            'svg'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/>',
                        ],
                        [
                            'title' => 'Bespoke Tailoring',
                            'desc'  => 'Custom measurements, color adjustments & made-to-order stitching.',
                            'svg'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.53 16.122a3 3 0 00-5.78 1.128 2.25 2.25 0 01-2.4 2.245 4.5 4.5 0 008.4-2.245c0-.399-.078-.78-.22-1.128zm0 0a15.998 15.998 0 003.388-1.62m-5.043-.025a15.994 15.994 0 011.622-3.395m3.42 3.42a15.995 15.995 0 004.764-4.648l3.876-5.814a1.151 1.151 0 00-1.597-1.597L14.146 6.32a15.996 15.996 0 00-4.649 4.763m3.42 3.42a6.776 6.776 0 00-3.42-3.42"/>',
                        ],
                        [
                            'title' => 'Nationwide Dispatch',
                            'desc'  => 'Carefully packaged delivery across Pakistan in 3–5 business days.',
                            'svg'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/>',
                        ],
                        [
                            'title' => 'Cash on Delivery',
                            'desc'  => 'Settle seamlessly at your doorstep with zero advance required.',
                            'svg'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>',
                        ],
                        [
                            'title' => 'Effortless Exchange',
                            'desc'  => '7-day transparent return and size-exchange assurance.',
                            'svg'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/>',
                        ],
                        [
                            'title' => 'Verified Provenance',
                            'desc'  => 'Trusted by over 2,400 discerning clients across Pakistan.',
                            'svg'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>',
                        ],
                    ];
                @endphp
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 lg:gap-5">
                    @foreach($features as $feat)
                        <div class="p-6 lg:p-7 bg-white border border-neutral-200/70 hover:border-[#B89B5E]/60 transition-colors duration-300 group">
                            <svg class="w-5 h-5 text-[#9A7B4F] mb-4" fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                                {!! $feat['svg'] !!}
                            </svg>
                            <p class="text-xs font-medium uppercase tracking-[0.18em] text-[#141414] mb-2">{{ $feat['title'] }}</p>
                            <p class="text-xs text-[#6E6D6B] font-light leading-relaxed">{{ $feat['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════════════════════════════ --}}
{{-- 5. FINE JEWELRY VAULT — Obsidian Gallery Showcase                      --}}
{{-- ══════════════════════════════════════════════════════════════════════ --}}
<section class="py-16 lg:py-24 bg-[#111111] text-[#FAF9F6]" aria-labelledby="jewelry-spotlight-heading">
    <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-12">

        {{-- Section Header --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12 lg:mb-16 scroll-reveal">
            <div>
                <span class="micro-label text-[#B89B5E] block mb-3">Fine Ornaments</span>
                <h2 id="jewelry-spotlight-heading"
                    class="font-heading text-4xl sm:text-5xl font-normal tracking-tight text-[#FAF9F6]">
                    The Jewelry Vault
                </h2>
            </div>
            <p class="text-sm text-[#FAF9F6]/60 max-w-md font-light leading-relaxed">
                Hand-set kundan, lustrous pearls, and sculpted gold-plated heirlooms designed to illuminate celebratory evenings.
            </p>
        </div>

        {{-- Jewelry Grid --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-x-4 gap-y-10 sm:gap-x-6 lg:gap-x-8">
            @if(isset($jewelryProducts) && $jewelryProducts->isNotEmpty())
                @foreach($jewelryProducts->take(4) as $jewel)
                    <article class="group flex flex-col scroll-reveal">
                        <div class="relative aspect-[3/4] overflow-hidden bg-[#1D1C1A] border border-white/10">
                            <a href="{{ route('store.product', $jewel->slug) }}" class="block w-full h-full">
                                <img src="{{ $jewel->getFirstMediaUrl('images') ?: '/images/product-gold-necklace.png' }}"
                                     alt="{{ $jewel->name }}"
                                     class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
                                     loading="lazy"
                                     onerror="this.onerror=null;this.src='/images/product-gold-necklace.png'">
                            </a>

                            <span class="absolute top-3 left-3 px-2.5 py-1 bg-[#111111]/80 backdrop-blur-md border border-white/10 text-[9px] uppercase tracking-[0.2em] text-[#D4BE8D]">
                                {{ $jewel->category->name ?? 'Fine Jewelry' }}
                            </span>

                            <div class="hidden lg:flex absolute inset-x-3 bottom-3 gap-1.5 opacity-0 translate-y-3 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300 ease-out">
                                <a href="{{ route('store.product', $jewel->slug) }}"
                                   class="flex-1 bg-[#FAF9F6] hover:bg-[#B89B5E] text-[#141414] py-3 text-center text-[10px] font-medium uppercase tracking-[0.18em] transition-colors">
                                    View Piece
                                </a>
                                <a href="https://wa.me/{{ \App\Models\Setting::get('contact_whatsapp', '923117263637') }}?text=Hello!%20I%20am%20interested%20in%20{{ urlencode($jewel->name) }}%20(Rs.%20{{ number_format($jewel->price) }}).%20Please%20share%20more%20details."
                                   target="_blank"
                                   rel="noopener"
                                   aria-label="Inquire on WhatsApp"
                                   class="w-10 bg-[#141414]/90 hover:bg-[#B89B5E] text-[#FAF9F6] hover:text-[#141414] border border-white/15 flex items-center justify-center transition-colors">
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                </a>
                            </div>
                        </div>

                        <div class="pt-4">
                            <p class="text-[10px] uppercase tracking-[0.2em] text-[#B89B5E]/80 mb-1">
                                {{ $jewel->category->name ?? 'Fine Jewelry' }}
                            </p>
                            <h3 class="text-sm sm:text-[15px] font-medium text-[#FAF9F6] line-clamp-1 group-hover:text-[#D4BE8D] transition-colors">
                                <a href="{{ route('store.product', $jewel->slug) }}">{{ $jewel->name }}</a>
                            </h3>
                            <p class="text-sm font-light text-[#FAF9F6]/80 mt-1.5">
                                Rs. {{ number_format($jewel->sale_price ?: $jewel->price) }}
                            </p>
                        </div>
                    </article>
                @endforeach
            @else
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
                            'tag'      => 'Atelier Bridal',
                            'img'      => '/images/jewelry-category-emerald.webp',
                            'material' => 'Kundan, Pearls & Emeralds',
                        ],
                        [
                            'name'     => 'Classic Gold Bangles Set',
                            'price'    => '12,200',
                            'tag'      => 'Signature',
                            'img'      => '/images/product-gold-necklace.png',
                            'material' => '22k Gold Plated',
                        ],
                    ];
                @endphp

                @foreach($curatedJewelry as $jewel)
                    <article class="group flex flex-col scroll-reveal">
                        <div class="relative aspect-[3/4] overflow-hidden bg-[#1D1C1A] border border-white/10">
                            <img src="{{ $jewel['img'] }}"
                                 alt="{{ $jewel['name'] }}"
                                 class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
                                 loading="lazy">

                            <span class="absolute top-3 left-3 px-2.5 py-1 bg-[#111111]/80 backdrop-blur-md border border-white/10 text-[9px] uppercase tracking-[0.2em] text-[#D4BE8D]">
                                {{ $jewel['tag'] }}
                            </span>

                            <div class="hidden lg:flex absolute inset-x-3 bottom-3 opacity-0 translate-y-3 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300 ease-out">
                                <a href="https://wa.me/{{ \App\Models\Setting::get('contact_whatsapp', '923117263637') }}?text=Hello!%20I%20am%20interested%20in%20{{ urlencode($jewel['name']) }}%20(Rs.%20{{ urlencode($jewel['price']) }}).%20Please%20share%20more%20details."
                                   target="_blank"
                                   rel="noopener"
                                   class="w-full bg-[#FAF9F6] hover:bg-[#B89B5E] text-[#141414] py-3 text-center text-[10px] font-medium uppercase tracking-[0.18em] transition-colors">
                                    Inquire via Concierge
                                </a>
                            </div>
                        </div>

                        <div class="pt-4">
                            <p class="text-[10px] uppercase tracking-[0.2em] text-[#B89B5E]/80 mb-1">
                                {{ $jewel['material'] }}
                            </p>
                            <h3 class="text-sm sm:text-[15px] font-medium text-[#FAF9F6] line-clamp-1 group-hover:text-[#D4BE8D] transition-colors">
                                {{ $jewel['name'] }}
                            </h3>
                            <p class="text-sm font-light text-[#FAF9F6]/80 mt-1.5">
                                Rs. {{ $jewel['price'] }}
                            </p>
                        </div>
                    </article>
                @endforeach
            @endif
        </div>

        {{-- Vault CTA --}}
        <div class="text-center mt-14 scroll-reveal">
            <a href="{{ route('store.shop', ['category' => 'jewelry']) }}"
               class="btn-outline-light px-10 py-4 text-[11px]">
                <span>Explore Full Jewelry Vault</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                </svg>
            </a>
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════════════════════════════ --}}
{{-- 6. CLIENT CHRONICLES (Testimonials)                                    --}}
{{-- ══════════════════════════════════════════════════════════════════════ --}}
<section class="py-16 lg:py-24 bg-[#FAF9F6]" aria-labelledby="testimonials-heading">
    <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-12">

        {{-- Header + Rating Bar --}}
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-8 pb-12 mb-12 border-b border-neutral-200/80 scroll-reveal">
            <div>
                <span class="micro-label text-[#9A7B4F] block mb-3">Client Impressions</span>
                <h2 id="testimonials-heading" class="font-heading text-4xl sm:text-5xl font-normal tracking-tight text-[#141414]">
                    Loved Across Pakistan
                </h2>
            </div>

            <div class="flex items-center gap-8 sm:gap-10">
                <div>
                    <p class="font-heading text-4xl font-medium text-[#141414] leading-none">5.0</p>
                    <p class="text-[10px] uppercase tracking-[0.2em] text-[#9A7B4F] mt-1.5">★★★★★ Rating</p>
                </div>
                <div class="w-[1px] h-10 bg-neutral-300/80"></div>
                <div>
                    <p class="font-heading text-4xl font-medium text-[#141414] leading-none">98%</p>
                    <p class="text-[10px] uppercase tracking-[0.2em] text-[#6E6D6B] mt-1.5">Recommend Us</p>
                </div>
            </div>
        </div>

        {{-- Testimonials Grid --}}
        @php
            $testimonials = [
                [
                    'name'     => 'Ayesha Malik',
                    'city'     => 'Lahore',
                    'product'  => 'Kundan Bridal Set',
                    'rating'   => 5,
                    'review'   => 'Absolutely stunning quality. The kundan set I ordered for my wedding was beyond expectations — solid gold plating and stones exactly as photographed. Delivered in 3 days.',
                ],
                [
                    'name'     => 'Sana Baig',
                    'city'     => 'Karachi',
                    'product'  => 'Ivory Zari Silk Suit',
                    'rating'   => 5,
                    'review'   => 'I wore the ivory silk ensemble for Eid and received endless compliments. The tailoring and hand-finished embroidery detail are genuinely couture grade.',
                ],
                [
                    'name'     => 'Fatima Zahra',
                    'city'     => 'Islamabad',
                    'product'  => 'Pearl Jhumka Earrings',
                    'rating'   => 5,
                    'review'   => 'Delicate, feather-light, and timeless. Ordering through their WhatsApp concierge was effortless — their stylists guided me promptly from selection to delivery.',
                ],
                [
                    'name'     => 'Hina Qureshi',
                    'city'     => 'Rawalpindi',
                    'product'  => 'Rose Chikankari Lawn',
                    'rating'   => 5,
                    'review'   => 'Arrived impeccably packaged. The breathable fabric drape and muted rose tone are true to life. Sara & Issac has become my favorite luxury house.',
                ],
                [
                    'name'     => 'Nadia Hussain',
                    'city'     => 'Faisalabad',
                    'product'  => 'Gold Bangles Set',
                    'rating'   => 5,
                    'review'   => 'The finish retains its warm luster effortlessly. Cash on delivery across Pakistan made ordering completely reassuring.',
                ],
                [
                    'name'     => 'Amna Riaz',
                    'city'     => 'Multan',
                    'product'  => 'Designer Clothes Collection',
                    'rating'   => 5,
                    'review'   => 'A Pakistani maison that genuinely honors its promise. Both ensembles fit flawlessly thanks to their attentive sizing advice.',
                ],
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($testimonials as $review)
                <article class="p-8 bg-white border border-neutral-200/70 flex flex-col justify-between gap-6 scroll-reveal">
                    <div>
                        <div class="flex items-center justify-between mb-5">
                            <span class="text-xs tracking-[0.15em] text-[#B89B5E]">★★★★★</span>
                            <span class="text-[10px] uppercase tracking-[0.18em] text-[#6E6D6B]">{{ $review['product'] }}</span>
                        </div>
                        <p class="font-heading text-xl italic font-normal text-[#141414] leading-relaxed">
                            "{{ $review['review'] }}"
                        </p>
                    </div>

                    <div class="pt-5 border-t border-neutral-200/70 flex items-center justify-between">
                        <div>
                            <p class="text-xs font-medium uppercase tracking-[0.16em] text-[#141414]">{{ $review['name'] }}</p>
                            <p class="text-[11px] text-[#6E6D6B] mt-0.5">{{ $review['city'] }}</p>
                        </div>
                        <span class="text-[10px] uppercase tracking-[0.18em] text-[#9A7B4F]">Verified Client</span>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════════════════════════════ --}}
{{-- 7. THE ATELIER MANIFESTO BANNER                                        --}}
{{-- ══════════════════════════════════════════════════════════════════════ --}}
<section class="py-20 lg:py-28 bg-white border-t border-neutral-200/70" aria-labelledby="brand-banner-heading">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center scroll-reveal">
        <span class="micro-label text-[#9A7B4F] block mb-4">The Atelier Promise</span>
        <h2 id="brand-banner-heading"
            class="font-heading text-4xl sm:text-5xl lg:text-6xl font-normal tracking-tight text-[#141414] leading-[1.08] mb-6">
            Crafted with Passion.<br>
            <span class="italic text-[#9A7B4F]">Worn with Quiet Elegance.</span>
        </h2>
        <div class="champagne-rule mx-auto mb-7"></div>
        <p class="text-[#6E6D6B] text-base sm:text-lg font-light max-w-2xl mx-auto mb-11 leading-relaxed">
            From intricate hand embroidery on luminous silks to heirloom bridal sets — every piece is made to leave an unforgettable impression.
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ route('store.about') }}"
               id="about-cta"
               class="btn-obsidian px-10 py-4 text-[11px] w-full sm:w-auto">
                Discover Our Story
            </a>
            <a href="{{ route('store.shop') }}"
               id="shop-cta-banner"
               class="btn-outline-obsidian px-10 py-4 text-[11px] w-full sm:w-auto">
                Browse Full Archive
            </a>
        </div>
    </div>
</section>

@endsection
