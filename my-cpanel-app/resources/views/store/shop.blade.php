@extends('layouts.store')

@section('title', 'Shop — Sara & Issac | Premium Pakistani Fashion')
@section('metaDescription', 'Explore the full collection of Sara & Issac. Premium Pakistani clothes, luxury pret, and fine handcrafted jewelry.')

@section('content')

{{-- ══════════════════════════════════════════════════════════════════════ --}}
{{-- 1. EDITORIAL COLLECTION HEADER                                         --}}
{{-- ══════════════════════════════════════════════════════════════════════ --}}
<section class="bg-[#F3F1ED] border-b border-neutral-200/80 py-14 lg:py-20" aria-labelledby="shop-hero-heading">
    <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-12">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                {{-- Breadcrumb --}}
                <nav class="flex items-center gap-2 text-[10px] uppercase tracking-[0.22em] text-[#6E6D6B] mb-4" aria-label="Breadcrumb">
                    <a href="{{ route('store.home') }}" class="hover:text-[#141414] transition-colors">Home</a>
                    <span>/</span>
                    <span class="text-[#141414]">Shop</span>
                    @if(request('category'))
                        <span>/</span>
                        <span class="text-[#9A7B4F]">{{ $activeCategory ?? ucfirst(request('category')) }}</span>
                    @endif
                </nav>

                <h1 id="shop-hero-heading"
                    class="font-heading text-4xl sm:text-5xl lg:text-6xl font-normal tracking-tight text-[#141414]">
                    @if(request('q'))
                        Search: &ldquo;{{ request('q') }}&rdquo;
                    @elseif($activeCategory)
                        {{ $activeCategory }}
                    @elseif(request('category'))
                        {{ ucfirst(request('category')) }}
                    @else
                        All Collections
                    @endif
                </h1>
            </div>

            <p class="text-sm text-[#6E6D6B] font-light max-w-md leading-relaxed">
                Explore our 2026 archive of contemporary Pakistani pret ensembles and handcrafted fine ornaments.
            </p>
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════════════════════════════ --}}
{{-- 2. COLLECTION SIDEBAR + PRODUCT GRID                                   --}}
{{-- ══════════════════════════════════════════════════════════════════════ --}}
<section class="py-12 lg:py-20 bg-[#FAF9F6]">
    <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-12">

        {{-- SIDEBAR FILTERS & PRODUCT GRID FORM --}}
        <form action="{{ route('store.shop') }}"
              method="GET"
              id="shop-filters-form"
              class="w-full flex flex-col lg:flex-row gap-10 lg:gap-14"
              x-data="{ mobileFiltersOpen: false }">

            @if(request('q'))
                <input type="hidden" name="q" value="{{ request('q') }}">
            @endif

            {{-- Mobile Filter Trigger Bar --}}
            <div class="flex lg:hidden items-center justify-between pb-4 border-b border-neutral-200/80">
                <button type="button"
                        @click="mobileFiltersOpen = !mobileFiltersOpen"
                        class="inline-flex items-center gap-2 text-xs font-medium uppercase tracking-[0.2em] text-[#141414]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75"/>
                    </svg>
                    <span x-text="mobileFiltersOpen ? 'Hide Filters' : 'Filter Collection'"></span>
                </button>
                <span class="text-xs text-[#6E6D6B]">{{ $products->total() }} pieces</span>
            </div>

            {{-- SIDEBAR FILTERS (Desktop Sticky + Collapsible on Mobile) --}}
            <aside class="w-full lg:w-64 flex-shrink-0"
                   :class="mobileFiltersOpen ? 'block' : 'hidden lg:block'">
                <div class="lg:sticky lg:top-28 space-y-10 bg-white lg:bg-transparent p-6 lg:p-0 border border-neutral-200/70 lg:border-0">

                    {{-- Categories --}}
                    <div>
                        <h3 class="text-[11px] font-medium uppercase tracking-[0.22em] text-[#141414] pb-3.5 mb-5 border-b border-neutral-200/80">
                            Collections
                        </h3>

                        <ul class="space-y-3.5">
                            <li>
                                <label class="flex items-center justify-between group cursor-pointer">
                                    <span class="flex items-center gap-3">
                                        <input type="radio" name="category" value="" onchange="this.form.submit()"
                                               class="w-3.5 h-3.5 text-[#141414] border-neutral-300 focus:ring-0 focus:ring-offset-0"
                                               {{ !request('category') ? 'checked' : '' }}>
                                        <span class="text-sm transition-colors {{ !request('category') ? 'text-[#141414] font-medium' : 'text-[#6E6D6B] group-hover:text-[#141414]' }}">
                                            All Collections
                                        </span>
                                    </span>
                                    <span class="text-[11px] text-[#6E6D6B]/70">{{ $allCount ?? 0 }}</span>
                                </label>
                            </li>
                            <li>
                                <label class="flex items-center justify-between group cursor-pointer">
                                    <span class="flex items-center gap-3">
                                        <input type="radio" name="category" value="clothes" onchange="this.form.submit()"
                                               class="w-3.5 h-3.5 text-[#141414] border-neutral-300 focus:ring-0 focus:ring-offset-0"
                                               {{ request('category') == 'clothes' ? 'checked' : '' }}>
                                        <span class="text-sm transition-colors {{ request('category') == 'clothes' ? 'text-[#141414] font-medium' : 'text-[#6E6D6B] group-hover:text-[#141414]' }}">
                                            Clothes &amp; Pret
                                        </span>
                                    </span>
                                    <span class="text-[11px] text-[#6E6D6B]/70">{{ $clothesCount ?? 0 }}</span>
                                </label>
                            </li>
                            <li>
                                <label class="flex items-center justify-between group cursor-pointer">
                                    <span class="flex items-center gap-3">
                                        <input type="radio" name="category" value="jewelry" onchange="this.form.submit()"
                                               class="w-3.5 h-3.5 text-[#141414] border-neutral-300 focus:ring-0 focus:ring-offset-0"
                                               {{ request('category') == 'jewelry' ? 'checked' : '' }}>
                                        <span class="text-sm transition-colors {{ request('category') == 'jewelry' ? 'text-[#141414] font-medium' : 'text-[#6E6D6B] group-hover:text-[#141414]' }}">
                                            Fine Jewelry
                                        </span>
                                    </span>
                                    <span class="text-[11px] text-[#6E6D6B]/70">{{ $jewelryCount ?? 0 }}</span>
                                </label>
                            </li>
                        </ul>
                    </div>

                    {{-- Price Range --}}
                    <div>
                        <h3 class="text-[11px] font-medium uppercase tracking-[0.22em] text-[#141414] pb-3.5 mb-5 border-b border-neutral-200/80">
                            Price Range
                        </h3>

                        <ul class="space-y-3.5">
                            <li>
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <input type="radio" name="price" value="under_10k" onchange="this.form.submit()"
                                           class="w-3.5 h-3.5 text-[#141414] border-neutral-300 focus:ring-0 focus:ring-offset-0"
                                           {{ request('price') == 'under_10k' ? 'checked' : '' }}>
                                    <span class="text-sm transition-colors {{ request('price') == 'under_10k' ? 'text-[#141414] font-medium' : 'text-[#6E6D6B] group-hover:text-[#141414]' }}">
                                        Under Rs. 10,000
                                    </span>
                                </label>
                            </li>
                            <li>
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <input type="radio" name="price" value="10k_25k" onchange="this.form.submit()"
                                           class="w-3.5 h-3.5 text-[#141414] border-neutral-300 focus:ring-0 focus:ring-offset-0"
                                           {{ request('price') == '10k_25k' ? 'checked' : '' }}>
                                    <span class="text-sm transition-colors {{ request('price') == '10k_25k' ? 'text-[#141414] font-medium' : 'text-[#6E6D6B] group-hover:text-[#141414]' }}">
                                        Rs. 10,000 – Rs. 25,000
                                    </span>
                                </label>
                            </li>
                            <li>
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <input type="radio" name="price" value="over_25k" onchange="this.form.submit()"
                                           class="w-3.5 h-3.5 text-[#141414] border-neutral-300 focus:ring-0 focus:ring-offset-0"
                                           {{ request('price') == 'over_25k' ? 'checked' : '' }}>
                                    <span class="text-sm transition-colors {{ request('price') == 'over_25k' ? 'text-[#141414] font-medium' : 'text-[#6E6D6B] group-hover:text-[#141414]' }}">
                                        Over Rs. 25,000
                                    </span>
                                </label>
                            </li>
                            @if(request('price'))
                                <li class="pt-2">
                                    <button type="button"
                                            onclick="document.querySelectorAll('input[name=\'price\']').forEach(e => e.checked = false); document.getElementById('shop-filters-form').submit();"
                                            class="text-[11px] uppercase tracking-[0.18em] text-[#9A7B4F] border-b border-[#9A7B4F]/40 hover:border-[#9A7B4F] pb-0.5 transition-colors">
                                        Clear Price Filter
                                    </button>
                                </li>
                            @endif
                        </ul>
                    </div>

                    @if(request('category') || request('price') || request('q'))
                        <div class="pt-2 border-t border-neutral-200/80">
                            <a href="{{ route('store.shop') }}"
                               class="inline-flex items-center gap-2 text-[11px] uppercase tracking-[0.2em] text-[#6E6D6B] hover:text-[#141414] transition-colors">
                                <span>Reset All Filters</span>
                            </a>
                        </div>
                    @endif
                </div>
            </aside>

            {{-- PRODUCT GRID MAIN AREA --}}
            <div class="flex-1 min-w-0">

                {{-- Editorial Toolbar --}}
                <div class="flex flex-col sm:flex-row justify-between sm:items-center mb-8 lg:mb-10 gap-4 pb-4 border-b border-neutral-200/80">
                    <p class="text-xs uppercase tracking-[0.18em] text-[#6E6D6B]">
                        Showing <span class="text-[#141414] font-medium">{{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }}</span> of {{ $products->total() }} pieces
                    </p>

                    @php
                        $currentSort = request('sort', 'latest');
                        $sortOptions = [
                            'latest'     => 'Latest Arrivals',
                            'price_asc'  => 'Price: Low to High',
                            'price_desc' => 'Price: High to Low',
                            'popular'    => 'Most Popular',
                        ];
                        $activeSortKey = array_key_exists($currentSort, $sortOptions) ? $currentSort : 'latest';
                    @endphp
                    <div class="flex items-center gap-3 relative z-30"
                         x-data="{
                             sortOpen: false,
                             sortValue: '{{ $activeSortKey }}',
                             labels: {
                                 latest: 'Latest Arrivals',
                                 price_asc: 'Price: Low to High',
                                 price_desc: 'Price: High to Low',
                                 popular: 'Most Popular'
                             },
                             selectSort(val) {
                                 this.sortValue = val;
                                 this.sortOpen = false;
                                 this.$nextTick(() => document.getElementById('shop-filters-form').submit());
                             }
                         }"
                         @click.away="sortOpen = false"
                         @keydown.escape.window="sortOpen = false">
                        <span class="text-[11px] uppercase tracking-[0.18em] text-[#6E6D6B]">Sort</span>
                        <input type="hidden" name="sort" id="sort" :value="sortValue">

                        <button type="button"
                                @click="sortOpen = !sortOpen"
                                :aria-expanded="sortOpen"
                                aria-haspopup="listbox"
                                class="min-w-[205px] flex items-center justify-between gap-4 bg-white border border-neutral-200/90 hover:border-[#141414] py-2.5 px-4 text-xs font-medium uppercase tracking-[0.14em] text-[#141414] transition-colors">
                            <span x-text="labels[sortValue] || 'Latest Arrivals'">{{ $sortOptions[$activeSortKey] }}</span>
                            <svg class="w-3.5 h-3.5 text-[#6E6D6B] transition-transform duration-200 flex-shrink-0"
                                 :class="sortOpen ? 'rotate-180 text-[#9A7B4F]' : ''"
                                 fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div x-show="sortOpen"
                             x-cloak
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 translate-y-1"
                             role="listbox"
                             class="absolute right-0 top-full mt-1.5 w-56 bg-white border border-neutral-200/90 shadow-[0_20px_44px_-16px_rgba(20,20,20,0.16)] py-1.5 z-30">
                            @foreach($sortOptions as $key => $label)
                                <button type="button"
                                        role="option"
                                        @click="selectSort('{{ $key }}')"
                                        :aria-selected="sortValue === '{{ $key }}'"
                                        class="w-full flex items-center justify-between px-4 py-2.5 text-left text-xs uppercase tracking-[0.14em] transition-colors"
                                        :class="sortValue === '{{ $key }}' ? 'bg-[#FAF9F6] text-[#9A7B4F] font-medium' : 'text-[#141414] hover:bg-[#FAF9F6] hover:text-[#9A7B4F]'">
                                    <span>{{ $label }}</span>
                                    <svg x-show="sortValue === '{{ $key }}'" class="w-3.5 h-3.5 text-[#9A7B4F]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                    </svg>
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- 3-Column Editorial Product Grid --}}
                <div class="grid grid-cols-2 lg:grid-cols-3 gap-x-4 gap-y-10 sm:gap-x-6 sm:gap-y-12 lg:gap-x-8">

                    @forelse($products as $i => $item)
                        <article class="group flex flex-col scroll-reveal"
                                 x-data="{
                                     adding: false,
                                     quickAdd() {
                                         this.adding = true;
                                         fetch('{{ route('store.cart.add', $item->id) }}', {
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

                            {{-- 3:4 Image Container --}}
                            <div class="relative aspect-[3/4] overflow-hidden bg-[#F3F1ED]">
                                <a href="{{ route('store.product', $item->slug) }}" class="block w-full h-full">
                                    @if($item->getFirstMediaUrl('images'))
                                        <img src="{{ $item->getFirstMediaUrl('images') }}"
                                             alt="{{ $item->name }}"
                                             class="w-full h-full object-cover object-top transition-transform duration-700 ease-out group-hover:scale-105"
                                             loading="lazy"
                                             onerror="this.onerror=null;this.src='/images/product-gold-necklace.png'">
                                    @else
                                        <div class="w-full h-full bg-[#F3F1ED] flex items-center justify-center text-[#6E6D6B]/50 text-[10px] tracking-[0.22em] uppercase">
                                            Atelier Preview
                                        </div>
                                    @endif
                                </a>

                                {{-- Frosted Glass Floating Badges --}}
                                <div class="absolute top-3 left-3 flex flex-wrap gap-1.5 pointer-events-none">
                                    @if($item->sale_price)
                                        <span class="px-2.5 py-1 bg-[#141414]/85 backdrop-blur-md text-[9px] font-medium uppercase tracking-[0.18em] text-[#D4BE8D]">
                                            Archive Offer
                                        </span>
                                    @elseif($loop->index < 3 && $products->currentPage() === 1)
                                        <span class="px-2.5 py-1 bg-[#FAF9F6]/85 backdrop-blur-md text-[9px] font-medium uppercase tracking-[0.18em] text-[#141414]">
                                            New Arrival
                                        </span>
                                    @endif
                                </div>

                                {{-- Desktop Slide-Up Quick Action Bar --}}
                                <div class="hidden lg:flex absolute inset-x-3 bottom-3 items-center gap-1.5 opacity-0 translate-y-3 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300 ease-out z-10">
                                    <button type="button"
                                            @click.prevent="quickAdd()"
                                            :disabled="adding"
                                            class="flex-1 bg-[#141414]/95 hover:bg-[#9A7B4F] text-[#FAF9F6] backdrop-blur-md py-3 px-3 text-[10px] font-medium uppercase tracking-[0.18em] transition-colors">
                                        <span x-show="!adding">Add to Bag</span>
                                        <span x-show="adding" x-cloak>Adding...</span>
                                    </button>
                                    <a href="{{ route('store.product', $item->slug) }}"
                                       class="bg-[#FAF9F6]/95 hover:bg-white text-[#141414] backdrop-blur-md py-3 px-3.5 text-[10px] font-medium uppercase tracking-[0.18em] transition-colors">
                                        View
                                    </a>
                                    <a href="{{ \App\Models\Setting::getWhatsAppLink('Hello! I am interested in ' . $item->name . ' (Rs. ' . number_format($item->sale_price ?: $item->price) . '). Link: ' . route('store.product', $item->slug)) }}"
                                       target="_blank"
                                       rel="noopener"
                                       aria-label="Inquire on WhatsApp"
                                       title="WhatsApp Concierge"
                                       class="w-10 h-[38px] bg-[#FAF9F6]/95 hover:bg-[#141414] text-[#141414] hover:text-[#FAF9F6] backdrop-blur-md flex items-center justify-center flex-shrink-0 transition-colors">
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>

                            {{-- Editorial Info --}}
                            <div class="pt-4 flex flex-col flex-1">
                                <p class="text-[10px] text-[#6E6D6B] uppercase tracking-[0.2em] mb-1">
                                    {{ $item->category->name ?? 'Collection' }}
                                </p>
                                <h3 class="text-sm sm:text-[15px] font-medium text-[#141414] line-clamp-1 group-hover:text-[#9A7B4F] transition-colors">
                                    <a href="{{ route('store.product', $item->slug) }}">
                                        {{ $item->name }}
                                    </a>
                                </h3>
                                <div class="flex items-baseline gap-2.5 mt-1.5">
                                    <p class="text-sm font-medium text-[#141414]">
                                        Rs. {{ number_format($item->sale_price ?: $item->price) }}
                                    </p>
                                    @if($item->sale_price)
                                        <p class="text-xs text-[#6E6D6B] line-through font-light">
                                            Rs. {{ number_format($item->price) }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full py-16 text-center">
                            <div class="max-w-md mx-auto bg-white p-12 border border-neutral-200/80">
                                <span class="micro-label text-[#9A7B4F] block mb-3">Atelier Archive</span>
                                <h3 class="font-heading text-3xl font-normal text-[#141414] mb-3">New Pieces Arriving Soon</h3>
                                <p class="text-sm text-[#6E6D6B] font-light leading-relaxed mb-8">
                                    No pieces currently match this selection. Speak with our stylists on WhatsApp for custom orders or upcoming releases.
                                </p>
                                <div class="flex flex-col gap-3">
                                    <a href="https://wa.me/{{ \App\Models\Setting::get('contact_whatsapp', '923117263637') }}?text={{ urlencode('Hello! I would like to inquire about your upcoming collections.') }}"
                                       target="_blank"
                                       rel="noopener"
                                       class="btn-obsidian w-full py-3.5 text-[11px]">
                                        Inquire on WhatsApp
                                    </a>
                                    <a href="{{ route('store.shop') }}" class="btn-outline-obsidian w-full py-3.5 text-[11px]">
                                        View All Collections
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>

                {{-- Pagination --}}
                <div class="mt-14 pt-8 border-t border-neutral-200/70 flex justify-center">
                    {{ $products->links() }}
                </div>

            </div>
        </form>
    </div>
</section>

@endsection
