@extends('layouts.store')

@php
    $productName = $product->name ?? 'Ethereal Silk Ensemble';
    
    // 200-word SEO Optimized Description highlighting fabric, comfort, and design
    $brandName = \App\Models\Setting::get('site_title', 'Sara & Issac');
    $productDesc = $product->description ?: 'Elevate your wardrobe with our latest masterpiece from ' . $brandName . '. This premium garment embodies the perfect harmony between luxurious comfort and modern elegance. Crafted from the finest, ethically sourced fabric, it drapes flawlessly over the silhouette, providing a breathable, skin-friendly experience that lasts from morning meetings to evening galas. 

Our design philosophy strictly adheres to ultra-minimalistic elegance. The sleek, unembellished lines create a striking profile, while the meticulous stitching guarantees exceptional durability. We believe that true luxury lies in the details. That is why every seam and hem is precisely finished to ensure a tailored fit that flatters every body type. 

Whether you are seeking a refined look for a high-profile event or an effortlessly chic ensemble for a sophisticated weekend brunch, this piece delivers unparalleled versatility. The soft, airy texture keeps you perfectly comfortable, adapting to your body\'s natural movements. At ' . $brandName . ', we do not just create clothing; we curate confidence. Embrace a new standard of fashion where timeless quality meets contemporary, sleek design. Discover the luxury of feeling as beautiful as you look with this exclusive, high-end creation.';
    
    $productPrice = $product->sale_price ?: ($product->price ?? 12500);
    $images = [];
    if (isset($product)) {
        if ($product->hasMedia('images')) {
            $images = $product->getMedia('images')->map(function($m) {
                if ($m->file_name && (file_exists(public_path('images/' . $m->file_name)) || (is_dir(base_path('../public_html')) && file_exists(base_path('../public_html/images/' . $m->file_name))))) {
                    return '/images/' . $m->file_name;
                }
                $u = $m->getUrl();
                return preg_match('/\/storage\/.*$/', $u, $match) ? $match[0] : $u;
            })->toArray();
        }
        if (empty($images) && !empty($product->image_path)) {
            $base = basename($product->image_path);
            if (file_exists(public_path('images/' . $base)) || (is_dir(base_path('../public_html')) && file_exists(base_path('../public_html/images/' . $base)))) {
                $images = ['/images/' . $base];
            } else {
                $images = [$product->image_path];
            }
        }
    }
    if (empty($images)) {
        $images = [$product->getFirstMediaUrl('images')];
    }
    $mainImage = $images[0];
@endphp

{{-- SEO Title & Meta Description --}}
@section('title', $productName . ' — ' . \App\Models\Setting::get('site_title', 'Sara & Issac'))
@section('metaDescription', 'Shop the ' . $productName . ' by ' . \App\Models\Setting::get('site_title', 'Sara & Issac') . '. Experience luxury pret and modern elegance. Order today.')

@section('content')

<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>

{{-- JSON-LD Product Schema for Rich Snippets --}}
<script type="application/ld+json">
{
  "@@context": "https://schema.org/",
  "@@type": "Product",
  "name": "{{ $productName }}",
  "image": "{{ url($mainImage) }}",
  "description": "{{ strip_tags($productDesc) }}",
  "brand": {
    "@@type": "Brand",
    "name": "{{ $brandName }}"
  },
  "offers": {
    "@@type": "Offer",
    "url": "{{ request()->url() }}",
    "priceCurrency": "PKR",
    "price": "{{ $productPrice }}",
    "itemCondition": "https://schema.org/NewCondition",
    "availability": "https://schema.org/InStock"
  },
  "aggregateRating": {
    "@@type": "AggregateRating",
    "ratingValue": "4.9",
    "reviewCount": "84"
  }
}
</script>

<article class="bg-white text-gray-900" x-data="{ selectedSize: 'M', activeImage: 0, activeTab: 'description' }">
    
    {{-- ═══════════════════════════════════════════════════════════════════ --}}
    {{-- PRODUCT HERO SECTION (Gallery + Actions)                           --}}
    {{-- ═══════════════════════════════════════════════════════════════════ --}}
    <section class="max-w-screen-2xl mx-auto px-6 lg:px-12 pt-12 pb-24 lg:pt-20">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24 items-start">
            
            {{-- Left: Ultra-Minimalistic Image Gallery --}}
            <div class="flex flex-col-reverse lg:flex-row gap-6 h-[70vh] min-h-[600px] max-h-[900px]">
                
                {{-- Vertical Thumbnails --}}
                <div class="flex lg:flex-col gap-4 overflow-x-auto lg:overflow-y-auto no-scrollbar w-full lg:w-24 shrink-0">
                    @foreach($images as $index => $img)
                        <button @click="activeImage = {{ $index }}" 
                                class="w-20 h-24 lg:w-full lg:h-32 shrink-0 overflow-hidden bg-[#F9F9F9] border transition-all duration-300"
                                :class="activeImage === {{ $index }} ? 'border-gray-900' : 'border-transparent hover:border-gray-300'">
                            <img src="{{ $img }}" alt="{{ $productName }} - Angle {{ $index + 1 }} - Premium Fashion" class="w-full h-full object-cover" onerror="this.onerror=null;this.src='/images/product-gold-necklace.png'">
                        </button>
                    @endforeach
                </div>

                {{-- Main Image Display --}}
                <div class="relative w-full h-full bg-[#F7F7F7] overflow-hidden">
                    @foreach($images as $index => $img)
                        <img src="{{ $img }}" 
                             alt="{{ $productName }} - {{ $brandName }} Collection" 
                             class="absolute inset-0 w-full h-full object-cover object-top transition-opacity duration-700 ease-in-out"
                             onerror="this.onerror=null;this.src='/images/product-gold-necklace.png'"
                             :class="activeImage === {{ $index }} ? 'opacity-100 z-10' : 'opacity-0 z-0'">
                    @endforeach
                </div>
            </div>

            {{-- Right: Product Details & Actions --}}
            <div class="flex flex-col justify-center lg:py-10">
                
                {{-- Breadcrumbs --}}
                <nav class="flex items-center text-xs font-display tracking-[0.2em] uppercase text-gray-400 mb-8" aria-label="Breadcrumb">
                    <a href="{{ route('store.home') }}" class="hover:text-gray-900 transition-colors">Home</a>
                    <span class="mx-3">/</span>
                    <a href="{{ route('store.shop') }}" class="hover:text-gray-900 transition-colors">Shop</a>
                    <span class="mx-3">/</span>
                    <span class="text-gray-900">{{ $product->category->name ?? 'Collection' }}</span>
                </nav>

                <header>
                    <h1 class="font-heading text-4xl sm:text-5xl md:text-6xl font-bold text-gray-900 tracking-tight leading-tight mb-4">
                        {{ $productName }}
                    </h1>
                    
                    <div class="flex items-center gap-4 mb-4">
                        <span class="font-bold text-2xl" style="color: var(--c-emerald);">Rs. {{ number_format($productPrice) }}</span>
                        @if(isset($product->sale_price) && $product->sale_price)
                            <span class="text-base text-gray-400 line-through">Rs. {{ number_format($product->price) }}</span>
                        @endif
                    </div>
                    
                    {{-- Reviews & Short Desc --}}
                    <div class="flex items-center gap-3 mb-6">
                        <div class="flex text-[var(--c-gold)] text-sm">
                            ★★★★★
                        </div>
                        <span class="text-gray-400 text-sm">(1 customer review)</span>
                    </div>

                    <p class="font-body text-gray-600 text-sm leading-relaxed mb-8 border-b border-gray-100 pb-8">
                        {{ \Illuminate\Support\Str::words(strip_tags($productDesc), 40) }}
                    </p>

                {{-- Size Selection --}}
                <div class="mb-12">
                    <div class="flex items-center justify-between mb-5">
                        <span class="text-xs font-display uppercase tracking-[0.15em] font-semibold" style="color: var(--c-gold);">Select Size</span>
                        <button type="button" class="text-xs font-body text-gray-500 hover:text-emerald-700 transition-colors">Size Guide</button>
                    </div>
                    <div class="flex gap-4">
                        @foreach(['XS', 'S', 'M', 'L', 'XL'] as $size)
                            <button @click="selectedSize = '{{ $size }}'"
                                    class="w-12 h-12 flex items-center justify-center border transition-all duration-300 font-body text-sm rounded-xl"
                                    :class="selectedSize === '{{ $size }}' ? 'border-[var(--c-emerald)] bg-[var(--c-emerald)] text-white shadow-md' : 'border-gray-200 text-gray-600 hover:border-[var(--c-emerald)] hover:text-[var(--c-emerald)]'">
                                {{ $size }}
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Action Buttons --}}
                <form @submit.prevent="
                        fetch('{{ route('store.cart.add', $product->id ?? 1) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({ size: selectedSize, qty: 1 })
                        })
                        .then(res => res.json())
                        .then(data => {
                            if(data.success) {
                                $dispatch('cart-updated', { count: data.cartCount });
                                document.getElementById('cart-drawer-content').innerHTML = data.cartHtml;
                                sideCartOpen = true;
                            }
                        })
                        .catch(err => {
                            console.error('Error adding to cart:', err);
                        });
                    " class="flex flex-col gap-4">
                    <input type="hidden" name="size" :value="selectedSize">
                    <input type="hidden" name="qty" value="1">

                    <button type="submit" class="btn-emerald w-full py-4 rounded-xl text-sm font-bold uppercase tracking-wide transition-all shadow-md">
                        Add to Cart
                    </button>
                    
                    @php
                        $waProductMessage = "Hello! I am interested in ordering: " . $productName . " (Price: Rs. " . number_format($productPrice) . "). Product Link: " . url()->current();
                    @endphp
                    <a href="{{ \App\Models\Setting::getWhatsAppLink($waProductMessage) }}" 
                       target="_blank"
                       rel="noopener"
                       id="product-whatsapp-inquire"
                       class="w-full py-4 rounded-xl flex items-center justify-center gap-3 text-sm font-bold uppercase tracking-wide transition-all shadow-md hover:scale-105"
                       style="background: #25D366; color: white;">
                       <svg class="w-5 h-5 fill-white" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                       Order via WhatsApp
                    </a>
                </form>

                {{-- Delivery note & Meta (WooCommerce Style) --}}
                <div class="mt-8 pt-8 border-t border-gray-100 space-y-5">
                    <div class="flex items-center gap-8">
                        <button class="flex items-center gap-2 text-sm text-gray-800 font-bold hover:text-[var(--c-emerald)] transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                            Browse Wishlist
                        </button>
                        <button class="flex items-center gap-2 text-sm text-gray-800 font-bold hover:text-[var(--c-emerald)] transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                            Add to compare
                        </button>
                    </div>

                    <div class="pt-2 space-y-2">
                        <p class="text-sm text-gray-500"><span class="font-bold text-gray-900">Categories:</span> <a href="#" class="hover:text-[var(--c-emerald)]">{{ $product->category->name ?? 'Collection' }}</a></p>
                        <p class="text-sm text-gray-500"><span class="font-bold text-gray-900">Tags:</span> premium, 2026, bespoke</p>
                        <div class="flex items-center gap-3 pt-2">
                            <span class="font-bold text-gray-900 text-sm">Share this product</span>
                            <div class="flex gap-2">
                                <a href="#" class="text-gray-400 hover:text-gray-900"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.77,7.46H14.5v-1.9c0-.9.6-1.1,1-1.1h3V.5h-4.33C10.24.5,9.5,3.44,9.5,5.32v2.15h-3v4h3v12h5v-12h3.85l.42-4Z"/></svg></a>
                                <a href="#" class="text-gray-400 hover:text-gray-900"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.95,4.57a10,10,0,0,1-2.82.77,4.96,4.96,0,0,0,2.16-2.72,9.9,9.9,0,0,1-3.12,1.19,4.92,4.92,0,0,0-8.39,4.48A14,14,0,0,1,1.67,3.15,4.92,4.92,0,0,0,3.2,9.72,4.9,4.9,0,0,1,1,9.11v.06a4.93,4.93,0,0,0,3.95,4.83,4.86,4.86,0,0,1-2.22.08,4.93,4.93,0,0,0,4.6,3.42A9.9,9.9,0,0,1,0,19.54a13.94,13.94,0,0,0,7.55,2.21,13.9,13.9,0,0,0,14-13.73c0-.21,0-.42-.01-.63A10,10,0,0,0,24,4.59Z"/></svg></a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════════════ --}}
    {{-- TABS SECTION (WooCommerce Style)                                   --}}
    {{-- ═══════════════════════════════════════════════════════════════════ --}}
    
    <section class="max-w-screen-xl mx-auto px-6 lg:px-12 py-8 mb-16">
        <div class="border-b border-gray-200 mb-10 flex justify-center">
            <nav class="flex gap-12" aria-label="Tabs">
                <button @click="activeTab = 'description'"
                        :class="activeTab === 'description' ? 'border-[var(--c-emerald)] text-[var(--c-emerald)]' : 'border-transparent text-gray-400 hover:text-gray-800 hover:border-gray-300'"
                        class="whitespace-nowrap py-4 px-1 border-b-2 font-display text-xl font-bold transition-colors">
                    Description
                </button>
                <button @click="activeTab = 'reviews'"
                        :class="activeTab === 'reviews' ? 'border-[var(--c-emerald)] text-[var(--c-emerald)]' : 'border-transparent text-gray-400 hover:text-gray-800 hover:border-gray-300'"
                        class="whitespace-nowrap py-4 px-1 border-b-2 font-display text-xl font-bold transition-colors">
                    Reviews (1)
                </button>
            </nav>
        </div>

        <div class="max-w-5xl mx-auto">
            {{-- Description Tab Content --}}
            <div x-show="activeTab === 'description'" x-transition.opacity.duration.300ms class="scroll-reveal">
                <div class="font-body text-gray-500 leading-loose space-y-6 text-sm font-light">
                    {!! nl2br(e($productDesc)) !!}
                    
                    <p class="mt-4">
                        For an effortlessly chic look, pair this piece with our signature kundan jewelry set and minimalistic stilettos. The design's inherent elegance requires little accessorizing, making it a perfect standalone statement. For cooler evenings, layer it under a structured neutral blazer to merge traditional aesthetics with modern high fashion.
                    </p>
                </div>
            </div>

            {{-- Reviews Tab Content --}}
            <div x-show="activeTab === 'reviews'" x-transition.opacity.duration.300ms style="display: none;">
                <div class="bg-white p-8 rounded-2xl border border-gray-100 flex flex-col mb-8 shadow-sm">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center font-display font-bold text-white text-lg shadow-sm" style="background: var(--c-emerald);">A</div>
                        <div>
                            <p class="font-body font-bold text-gray-900 text-sm">Aisha K.</p>
                            <p class="text-[10px] text-gray-400 font-body tracking-[0.2em] uppercase mt-0.5">Verified Buyer</p>
                        </div>
                    </div>
                    <div class="flex mb-4 text-sm" style="color: var(--c-gold);">
                        ★★★★★
                    </div>
                    <p class="font-body text-gray-500 leading-loose font-light text-sm">
                        "The fabric quality is absolutely breathtaking. I wore this to a formal dinner and received endless compliments. The minimalistic design allows the silhouette to speak for itself. It is comfortably breathable, making it a perfect choice for long events."
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════════════ --}}
    {{-- RELATED PRODUCTS (WooCommerce Style)                               --}}
    {{-- ═══════════════════════════════════════════════════════════════════ --}}
    <section class="max-w-screen-xl mx-auto px-6 lg:px-12 pb-24">
        <h2 class="font-heading text-3xl font-bold text-gray-800 text-center mb-4">Related products</h2>
        <div class="flex justify-center mb-12">
            <svg width="40" height="10" viewBox="0 0 40 10" fill="none" stroke="var(--c-emerald)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M0 5 Q 5 0, 10 5 T 20 5 T 30 5 T 40 5"/>
            </svg>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @forelse($relatedProducts as $related)
            <a href="{{ route('store.product', $related->slug) }}" class="group block">
                <div class="aspect-square bg-gray-50 mb-4 overflow-hidden relative border border-gray-100">
                    <img src="{{ $related->getFirstMediaUrl('images') ?: '/images/product-gold-necklace.png' }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" onerror="this.onerror=null;this.src='/images/product-gold-necklace.png'">
                    @if($related->sale_price)
                        <span class="absolute top-2 left-2 bg-[var(--c-emerald)] text-white text-[10px] font-bold px-2 py-1 rounded shadow-sm">SALE!</span>
                    @endif
                </div>
                <div class="text-xs text-gray-400 mb-1 font-body">{{ $related->category->name ?? 'Collection' }}</div>
                <h3 class="font-bold text-gray-800 text-sm mb-2 group-hover:text-[var(--c-emerald)] transition-colors line-clamp-1">{{ $related->name }}</h3>
                
                {{-- Mock stars for visual effect --}}
                <div class="flex text-[var(--c-gold)] text-[10px] mb-2">★★★★★</div>
                
                <div class="flex items-center gap-2">
                    <span class="font-bold text-[var(--c-emerald)] text-sm">Rs. {{ number_format($related->sale_price ?: $related->price) }}</span>
                    @if($related->sale_price)
                        <span class="text-xs text-gray-400 line-through">Rs. {{ number_format($related->price) }}</span>
                    @endif
                </div>
            </a>
            @empty
                <p class="text-gray-500 col-span-full text-center">No related products found.</p>
            @endforelse
        </div>
    </section>

</article>

@endsection
