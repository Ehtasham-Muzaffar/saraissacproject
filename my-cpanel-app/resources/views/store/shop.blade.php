@extends('layouts.store')

@section('title', 'Shop — Sara & Issac | Premium Pakistani Fashion')
@section('metaDescription', 'Explore the full collection of Sara & Issac. Premium Pakistani clothes, luxury pret, and fine handcrafted jewelry.')

@section('content')

{{-- ═══════════════════════════════════════════════════════════════════ --}}
{{-- 1. SHOP PAGE HERO                                                  --}}
{{-- ═══════════════════════════════════════════════════════════════════ --}}
<section class="relative py-20 overflow-hidden" aria-labelledby="shop-hero-heading">
    {{-- Emerald gradient background with subtle gold pattern --}}
    <div class="absolute inset-0" style="background: linear-gradient(135deg, #022c22 0%, #064E3B 50%, #047857 100%);"></div>
    <div class="absolute inset-0 opacity-20" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23D4AF37\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center scroll-reveal">
        <span class="font-display text-xs tracking-[0.35em] uppercase font-semibold block mb-4"
              style="color: #D4AF37;">The 2026 Collection</span>
        <h1 id="shop-hero-heading"
            class="font-heading text-4xl sm:text-5xl md:text-6xl font-bold text-white mb-4">
            {{ request('category') ? ucfirst(request('category')) : 'All Products' }}
        </h1>
        <p class="text-white/80 text-sm max-w-2xl mx-auto leading-relaxed">
            Discover our curated selection of bespoke Pakistani pret garments and handcrafted fine jewelry.
        </p>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════════ --}}
{{-- 2. SHOP LISTING (Sidebar + Grid)                                   --}}
{{-- ═══════════════════════════════════════════════════════════════════ --}}
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
            {{-- SIDEBAR FILTERS & PRODUCT GRID FORM --}}
            <form action="{{ route('store.shop') }}" method="GET" id="shop-filters-form" class="w-full flex flex-col lg:flex-row gap-10" x-data="{}">
                
                {{-- SIDEBAR FILTERS (Desktop) --}}
                <aside class="w-full lg:w-64 flex-shrink-0">
                    <div class="sticky top-24">
                        <h3 class="font-heading text-xl font-bold text-gray-900 mb-6 pb-4 border-b border-gray-100">Categories</h3>
                        
                        <ul class="space-y-4">
                            <li>
                                <label class="flex items-center justify-between group cursor-pointer">
                                    <div class="flex items-center gap-3">
                                        <input type="radio" name="category" value="" onchange="this.form.submit()" class="w-4 h-4 text-emerald-600 border-gray-300 focus:ring-emerald-500" {{ !request('category') ? 'checked' : '' }}>
                                        <span class="text-sm font-semibold transition-colors {{ !request('category') ? 'text-emerald-700' : 'text-gray-600 group-hover:text-emerald-700' }}">All Collections</span>
                                    </div>
                                    <span class="text-xs text-gray-400">{{ $allCount ?? 0 }}</span>
                                </label>
                            </li>
                            <li>
                                <label class="flex items-center justify-between group cursor-pointer">
                                    <div class="flex items-center gap-3">
                                        <input type="radio" name="category" value="clothes" onchange="this.form.submit()" class="w-4 h-4 text-emerald-600 border-gray-300 focus:ring-emerald-500" {{ request('category') == 'clothes' ? 'checked' : '' }}>
                                        <span class="text-sm font-semibold transition-colors {{ request('category') == 'clothes' ? 'text-emerald-700' : 'text-gray-600 group-hover:text-emerald-700' }}">Clothes & Pret</span>
                                    </div>
                                    <span class="text-xs text-gray-400">{{ $clothesCount ?? 0 }}</span>
                                </label>
                            </li>
                            <li>
                                <label class="flex items-center justify-between group cursor-pointer">
                                    <div class="flex items-center gap-3">
                                        <input type="radio" name="category" value="jewelry" onchange="this.form.submit()" class="w-4 h-4 text-emerald-600 border-gray-300 focus:ring-emerald-500" {{ request('category') == 'jewelry' ? 'checked' : '' }}>
                                        <span class="text-sm font-semibold transition-colors {{ request('category') == 'jewelry' ? 'text-emerald-700' : 'text-gray-600 group-hover:text-emerald-700' }}">Fine Jewelry</span>
                                    </div>
                                    <span class="text-xs text-gray-400">{{ $jewelryCount ?? 0 }}</span>
                                </label>
                            </li>
                        </ul>

                        <h3 class="font-heading text-xl font-bold text-gray-900 mt-10 mb-6 pb-4 border-b border-gray-100">Filter by Price</h3>
                        <ul class="space-y-3">
                            <li>
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <input type="radio" name="price" value="under_10k" onchange="this.form.submit()" class="w-4 h-4 text-emerald-600 border-gray-300 focus:ring-emerald-500" {{ request('price') == 'under_10k' ? 'checked' : '' }}>
                                    <span class="text-sm transition-colors {{ request('price') == 'under_10k' ? 'text-emerald-700 font-semibold' : 'text-gray-600 group-hover:text-emerald-700' }}">Under Rs. 10,000</span>
                                </label>
                            </li>
                            <li>
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <input type="radio" name="price" value="10k_25k" onchange="this.form.submit()" class="w-4 h-4 text-emerald-600 border-gray-300 focus:ring-emerald-500" {{ request('price') == '10k_25k' ? 'checked' : '' }}>
                                    <span class="text-sm transition-colors {{ request('price') == '10k_25k' ? 'text-emerald-700 font-semibold' : 'text-gray-600 group-hover:text-emerald-700' }}">Rs. 10,000 - Rs. 25,000</span>
                                </label>
                            </li>
                            <li>
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <input type="radio" name="price" value="over_25k" onchange="this.form.submit()" class="w-4 h-4 text-emerald-600 border-gray-300 focus:ring-emerald-500" {{ request('price') == 'over_25k' ? 'checked' : '' }}>
                                    <span class="text-sm transition-colors {{ request('price') == 'over_25k' ? 'text-emerald-700 font-semibold' : 'text-gray-600 group-hover:text-emerald-700' }}">Over Rs. 25,000</span>
                                </label>
                            </li>
                            @if(request('price'))
                                <li class="pt-2">
                                    <button type="button" onclick="document.querySelectorAll('input[name=\'price\']').forEach(e => e.checked = false); document.getElementById('shop-filters-form').submit();" class="text-xs text-red-500 hover:underline">Clear Price Filter</button>
                                </li>
                            @endif
                        </ul>
                    </div>
                </aside>

                {{-- PRODUCT GRID MAIN AREA --}}
                <div class="flex-1">
                    
                    {{-- Toolbar --}}
                    <div class="flex flex-col sm:flex-row justify-between items-center mb-8 gap-4 pb-4 border-b border-gray-100">
                        <p class="text-sm text-gray-500">
                            Showing <span class="font-bold text-gray-900">{{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }}</span> of {{ $products->total() }} results
                        </p>
                        
                        <div class="flex items-center gap-3">
                            <label for="sort" class="text-sm text-gray-600">Sort by:</label>
                            <select name="sort" id="sort" onchange="this.form.submit()" class="text-sm border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 py-2 pl-3 pr-10">
                                <option value="latest" {{ request('sort') == 'latest' || !request('sort') ? 'selected' : '' }}>Latest Arrivals</option>
                                <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                                <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                                <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Most Popular</option>
                            </select>
                        </div>
                    </div>

                {{-- Grid --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    
                    @forelse($products as $i => $item)
                        <article class="group relative bg-white rounded-2xl overflow-hidden border border-gray-100 transition-all duration-300 hover:shadow-xl hover:border-emerald-200 flex flex-col scroll-reveal" style="animation-delay: {{ ($i % 3) * 0.1 }}s;">
                            
                            {{-- Image container --}}
                            <div class="relative aspect-[3/4] overflow-hidden bg-gray-50">
                                @if($item->getFirstMediaUrl('images'))
                                    <img src="{{ $item->getFirstMediaUrl('images') }}"
                                         alt="{{ $item->name }}"
                                         class="card-image w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                                         loading="lazy"
                                         onerror="this.onerror=null;this.src='/images/product-gold-necklace.png'">
                                @else
                                    <div class="w-full h-full bg-neutral-100 flex items-center justify-center text-neutral-400 text-xs tracking-widest uppercase font-light">No Image</div>
                                @endif
                                
                                {{-- Hover overlays --}}
                                <div class="absolute inset-0 bg-black/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                
                                <div class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition-all duration-300 translate-y-2 group-hover:translate-y-0">
                                    <button class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-gray-400 hover:text-red-500 shadow-md transition-colors" title="Add to Wishlist">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                    </button>
                                </div>
                            </div>

                            {{-- Info --}}
                            <div class="p-5 flex flex-col flex-1">
                                <div class="flex-1">
                                    <p class="text-[10px] text-gray-400 uppercase tracking-widest mb-1 font-display">
                                        {{ $item->category->name ?? 'Collection' }}
                                    </p>
                                    <h3 class="font-heading text-base font-semibold text-gray-900 line-clamp-1 group-hover:text-emerald-700 transition-colors mb-2">
                                        {{ $item->name }}
                                    </h3>
                                    <p class="font-bold text-lg mb-4" style="color: var(--c-emerald);">
                                        Rs. {{ number_format($item->sale_price ?: $item->price) }}
                                    </p>
                                </div>
                                
                                {{-- Actions --}}
                                <div class="flex items-center gap-2 mt-auto">
                                    <a href="{{ route('store.product', $item->slug) }}"
                                       class="flex-1 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider text-center transition-all border-2"
                                       style="border-color: var(--c-emerald); color: var(--c-emerald);"
                                       onmouseover="this.style.background='var(--c-emerald)'; this.style.color='white';"
                                       onmouseout="this.style.background='transparent'; this.style.color='var(--c-emerald)';">
                                        View Details
                                    </a>
                                    <a href="{{ \App\Models\Setting::getWhatsAppLink('Hello! I am interested in ' . $item->name . ' (Rs. ' . number_format($item->sale_price ?: $item->price) . '). Link: ' . route('store.product', $item->slug)) }}"
                                       target="_blank"
                                       rel="noopener"
                                       class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 transition-all hover:scale-110 hover:shadow-md"
                                       style="background: #25D366;"
                                       title="Inquire on WhatsApp">
                                        <svg class="w-5 h-5 fill-white" viewBox="0 0 24 24">
                                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full py-16 text-center">
                            <div class="max-w-md mx-auto bg-white rounded-3xl p-10 border border-gray-100 shadow-sm">
                                <div class="w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-5" style="background: var(--c-gold-lt); color: var(--c-gold-dk);">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
                                </div>
                                <h3 class="font-heading text-xl font-bold text-gray-900 mb-2">New Pieces Coming Soon</h3>
                                <p class="text-xs text-gray-500 leading-relaxed mb-6">Our new collection is currently in production. Inquire with our boutique stylists for custom pieces or early access.</p>
                                <a href="https://wa.me/{{ \App\Models\Setting::get('contact_whatsapp', '923117263637') }}?text={{ urlencode('Hello! I would like to inquire about your upcoming collections.') }}"
                                   target="_blank"
                                   rel="noopener"
                                   class="inline-flex items-center justify-center gap-2 w-full py-3 rounded-xl text-xs font-bold uppercase tracking-wider text-white shadow-sm"
                                   style="background: #25D366;">
                                    <svg class="w-4 h-4 fill-white" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                    Inquire on WhatsApp
                                </a>
                            </div>
                        </div>
                    @endforelse
                </div>

                {{-- Pagination --}}
                <div class="mt-12 flex justify-center">
                    {{ $products->links() }}
                </div>

            </div>
            </form>
    </div>
</section>

@endsection
