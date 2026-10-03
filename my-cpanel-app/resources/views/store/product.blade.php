{{--
    Single Product Page
    File: resources/views/store/product.blade.php
    Layout: x-store-layout (components/store-layout.blade.php)
--}}
<x-store-layout>
    <x-slot name="title">Emerald Silk Kurta — Sara &amp; Issac | Premium Pakistani Fashion</x-slot>
    <x-slot name="metaDescription">Order the Emerald Silk Kurta by Sara &amp; Issac. Handcrafted premium quality at Rs. 3,499. Order directly via WhatsApp with Cash on Delivery across Pakistan.</x-slot>

    {{-- PAGE-LEVEL STYLES --}}
    <x-slot name="head">
        <style>
            .breadcrumb-sep { color: #E5D3B3; margin: 0 6px; }
            .gallery-main-img { transition: opacity .35s ease, transform .35s ease; }
            .gallery-thumb {
                cursor: pointer; border: 2px solid transparent; border-radius: 12px;
                overflow: hidden; transition: border-color .25s ease, transform .2s ease, box-shadow .2s ease;
            }
            .gallery-thumb:hover  { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,.12); }
            .gallery-thumb.active { border-color: #E5D3B3; box-shadow: 0 0 0 3px rgba(229,211,179,.25); }
            .gallery-main-wrap { position: relative; overflow: hidden; border-radius: 20px; }
            .gallery-main-wrap:hover .zoom-hint { opacity: 1; }
            .gallery-main-wrap img { transition: transform .4s ease; }
            .gallery-main-wrap:hover img { transform: scale(1.03); }
            .zoom-hint {
                opacity: 0; position: absolute; bottom: 12px; right: 12px;
                background: rgba(0,0,0,.55); backdrop-filter: blur(6px);
                color: #fff; font-size: 11px; font-weight: 600;
                padding: 5px 10px; border-radius: 8px;
                transition: opacity .25s; pointer-events: none;
            }
            @keyframes badgePulse {
                0%,100% { box-shadow: 0 0 0 0 rgba(229,211,179,.5); }
                50%      { box-shadow: 0 0 0 8px rgba(229,211,179,0); }
            }
            .badge-pulse { animation: badgePulse 2.5s ease-in-out infinite; }
            .btn-whatsapp-order {
                background: linear-gradient(135deg, #1DA851 0%, #25D366 50%, #1DA851 100%);
                background-size: 200% auto;
                transition: background-position .4s ease, transform .2s ease, box-shadow .2s ease;
                box-shadow: 0 8px 30px rgba(37,211,102,.35);
            }
            .btn-whatsapp-order:hover {
                background-position: right center;
                transform: translateY(-2px);
                box-shadow: 0 14px 40px rgba(37,211,102,.55);
            }
            .btn-whatsapp-order:active { transform: translateY(0); }
            @keyframes waPulseRing {
                0%   { transform: scale(1);    opacity: .8; }
                100% { transform: scale(1.55); opacity: 0; }
            }
            .wa-ring {
                position: absolute; inset: 0; border-radius: 16px;
                border: 2px solid rgba(37,211,102,.7);
                animation: waPulseRing 1.8s ease-out infinite;
                pointer-events: none;
            }
            .size-btn {
                min-width: 44px; height: 44px;
                border: 2px solid #e5e7eb; border-radius: 10px;
                font-size: 13px; font-weight: 600; color: #374151;
                transition: border-color .2s, background .2s, color .2s, transform .15s;
                cursor: pointer; background: #fff;
            }
            .size-btn:hover  { border-color: #000000; color: #000000; transform: translateY(-1px); }
            .size-btn.active { border-color: #000000; background: #000000; color: #fff; }
            .color-btn {
                width: 34px; height: 34px; border-radius: 50%;
                border: 3px solid transparent; cursor: pointer;
                transition: transform .2s, box-shadow .2s, border-color .2s;
            }
            .color-btn:hover  { transform: scale(1.15); box-shadow: 0 4px 12px rgba(0,0,0,.2); }
            .color-btn.active { border-color: #E5D3B3; box-shadow: 0 0 0 3px rgba(229,211,179,.35); }
            .qty-btn {
                width: 38px; height: 38px; border-radius: 10px;
                border: 2px solid #e5e7eb; background: #fff;
                font-size: 18px; font-weight: 700; color: #000000;
                cursor: pointer;
                transition: background .2s, border-color .2s, transform .15s;
                display: flex; align-items: center; justify-content: center;
            }
            .qty-btn:hover { background: #000000; border-color: #000000; color: #fff; transform: scale(1.05); }
            .accordion-content { transition: max-height .35s ease, opacity .35s ease; max-height: 0; overflow: hidden; opacity: 0; }
            .accordion-content.open { max-height: 500px; opacity: 1; }
            .accordion-icon { transition: transform .3s ease; }
            .accordion-icon.rotated { transform: rotate(180deg); }
            .star-filled { color: #E5D3B3; }
            .star-empty  { color: #e5e7eb; }
            .related-card { transition: transform .3s ease, box-shadow .3s ease; }
            .related-card:hover { transform: translateY(-6px); box-shadow: 0 20px 50px rgba(0,0,0,.14); }
            .related-card:hover .related-img { transform: scale(1.06); }
            .related-img { transition: transform .5s ease; }
            .sticky-cta-bar {
                position: fixed; bottom: 0; left: 0; right: 0;
                background: rgba(255,255,255,.97); backdrop-filter: blur(10px);
                border-top: 1px solid #e5e7eb; padding: 12px 16px; z-index: 40;
                transform: translateY(100%); transition: transform .3s ease;
            }
            .sticky-cta-bar.visible { transform: translateY(0); }
            .trust-item { display: flex; align-items: center; gap: 8px; font-size: 12px; color: #4b5563; }
        </style>
    </x-slot>

    {{-- BREADCRUMB --}}
    <section class="bg-white border-b border-gray-100 py-3.5" aria-label="Breadcrumb">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center text-xs sm:text-sm flex-wrap gap-y-1" aria-label="Breadcrumb navigation">
                <a href="{{ route('store.home') }}" id="breadcrumb-home" class="text-gray-500 hover:text-gray-900 transition-colors font-medium">Home</a>
                <span class="breadcrumb-sep" aria-hidden="true">›</span>
                <a href="{{ route('store.shop') }}" id="breadcrumb-shop" class="text-gray-500 hover:text-gray-900 transition-colors font-medium">Shop</a>
                <span class="breadcrumb-sep" aria-hidden="true">›</span>
                <a href="{{ route('store.shop', ['category' => 'clothes']) }}" id="breadcrumb-category" class="text-gray-500 hover:text-gray-900 transition-colors font-medium">Clothes</a>
                <span class="breadcrumb-sep" aria-hidden="true">›</span>
                <span class="font-semibold" style="color:#000000;" aria-current="page">{{ $dbProduct->name ?? 'Emerald Silk Kurta' }}</span>
            </nav>
        </div>
    </section>

    {{-- DATA --}}
    @php
    // Original $product is passed as an Eloquent Model. We remap it to an array matching the view structure.
    $dbProduct = $product;
    
    $features = array_filter([
        $dbProduct->fabric ? "Fabric: {$dbProduct->fabric}" : null,
        $dbProduct->season ? "Season: {$dbProduct->season}" : null,
        "Premium Stitching & Finishing",
    ]);
    if(empty($features)) $features = ['High quality material', 'Premium finishing'];

    $images = $dbProduct->getMedia('images')->map(fn($m) => $m->getUrl())->toArray();
    if(empty($images)) $images = ['/images/placeholder.jpg'];

    $price = $dbProduct->sale_price ? $dbProduct->sale_price : $dbProduct->price;
    $oldPrice = $dbProduct->sale_price ? $dbProduct->price : null;
    $discount = $oldPrice ? round((1 - $price / $oldPrice) * 100) : 0;

    $product = [
        'id'          => $dbProduct->id,
        'name'        => $dbProduct->name,
        'price'       => $price,
        'old_price'   => $oldPrice,
        'sku'         => $dbProduct->sku,
        'badge'       => $dbProduct->sale_price ? 'Sale' : 'New',
        'badge_color' => $dbProduct->sale_price ? '#800020' : '#000000',
        'rating'      => 4.8,
        'reviews'     => 24,
        'sold'        => 56,
        'in_stock'    => $dbProduct->stock > 0,
        'category'    => $dbProduct->category ? $dbProduct->category->name : 'Uncategorized',
        'description' => $dbProduct->description,
        'features'    => $features,
        'shipping'    => 'Free delivery on orders above Rs. 5,000. Standard delivery in 3–5 business days.',
        'returns'     => '7-day hassle-free returns. Item must be unworn and in original condition.',
        'images'      => $images,
        'sizes'       => ['Standard', 'Custom'],
        'colors'      => [
            ['name' => 'Default',  'hex' => '#000000'],
        ],
    ];

    $productUrl  = url()->current();
    $waNumber    = '923001234567';
    $waMessage   = 'Hello! I want to order *' . $product['name'] . '* — ' . $productUrl;
    $waLink      = 'https://wa.me/' . $waNumber . '?text=' . rawurlencode($waMessage);
    @endphp

    {{-- ══════════════════════════════════════════════════════ --}}
    {{-- 1. PRODUCT HERO — gallery + details                    --}}
    {{-- ══════════════════════════════════════════════════════ --}}
    <section id="product-main" class="py-10 sm:py-14 bg-white" aria-label="Product details">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 xl:gap-16 items-start">

                {{-- ─── IMAGE GALLERY ─── --}}
                <div id="product-gallery" class="scroll-reveal"
                     x-data="{
                         activeIdx: 0,
                         images: {{ Js::from($product['images']) }},
                         setImg(i) { this.activeIdx = i; }
                     }">

                    {{-- Main image --}}
                    <div class="gallery-main-wrap aspect-[4/5] sm:aspect-[3/4] mb-4 bg-gray-50 shadow-sm">
                        <template x-for="(img, i) in images" :key="i">
                            <img :src="img"
                                 :alt="'{{ $product['name'] }} — image ' + (i+1)"
                                 class="gallery-main-img w-full h-full object-cover object-top absolute inset-0"
                                 :class="{ 'opacity-100': activeIdx === i, 'opacity-0 pointer-events-none': activeIdx !== i }"
                                 :loading="i === 0 ? 'eager' : 'lazy'"
                                 style="position: absolute;">
                        </template>

                        {{-- Badge --}}
                        <div class="absolute top-4 left-4 z-10">
                            <span class="badge-pulse inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold text-white shadow-md"
                                  style="background: {{ $product['badge_color'] }};">
                                <span class="w-1.5 h-1.5 rounded-full bg-yellow-300 animate-pulse"></span>
                                {{ $product['badge'] }}
                            </span>
                        </div>

                        {{-- Sale tag --}}
                        <div class="absolute top-4 right-4 z-10">
                            <span class="inline-block px-2.5 py-1 rounded-lg text-xs font-bold text-white" style="background:#1f2937;">
                                −{{ $discount }}%
                            </span>
                        </div>

                        {{-- Zoom hint --}}
                        <div class="zoom-hint">
                            <svg class="w-3 h-3 inline mr-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                            Zoom
                        </div>

                        {{-- Nav arrows --}}
                        <button @click="setImg((activeIdx - 1 + images.length) % images.length)"
                                class="absolute left-3 top-1/2 -translate-y-1/2 z-10 w-9 h-9 rounded-full bg-white/90 backdrop-blur-sm flex items-center justify-center shadow-md hover:bg-white transition-all hover:scale-110"
                                id="gallery-prev" aria-label="Previous image">
                            <svg class="w-4 h-4 text-gray-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                        </button>
                        <button @click="setImg((activeIdx + 1) % images.length)"
                                class="absolute right-3 top-1/2 -translate-y-1/2 z-10 w-9 h-9 rounded-full bg-white/90 backdrop-blur-sm flex items-center justify-center shadow-md hover:bg-white transition-all hover:scale-110"
                                id="gallery-next" aria-label="Next image">
                            <svg class="w-4 h-4 text-gray-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                        </button>

                        {{-- Dot indicators --}}
                        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 z-10 flex items-center gap-1.5">
                            <template x-for="(img, i) in images" :key="'dot-'+i">
                                <button @click="setImg(i)"
                                        :class="activeIdx === i ? 'w-5 opacity-100' : 'w-1.5 opacity-50'"
                                        class="h-1.5 rounded-full bg-white transition-all duration-300"
                                        :aria-label="'Go to image ' + (i+1)"></button>
                            </template>
                        </div>
                    </div>

                    {{-- Thumbnails --}}
                    <div class="grid grid-cols-4 gap-3" id="gallery-thumbs" role="list">
                        @foreach($product['images'] as $i => $img)
                            <div class="gallery-thumb aspect-square bg-gray-50"
                                 role="listitem"
                                 id="thumb-{{ $i }}"
                                 :class="activeIdx === {{ $i }} ? 'active' : ''"
                                 @click="setImg({{ $i }})"
                                 aria-label="Product image {{ $i + 1 }}">
                                <img src="{{ $img }}"
                                     alt="{{ $product['name'] }} thumbnail {{ $i + 1 }}"
                                     class="w-full h-full object-cover"
                                     loading="lazy">
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- ─── PRODUCT INFO ─── --}}
                <div class="scroll-reveal" style="animation-delay:.1s;"
                     x-data="{ selectedSize: 'M', selectedColor: 'Emerald', qty: 1 }">

                    {{-- Category pill --}}
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-widest mb-4"
                         style="background: rgba(229,211,179,.12); color: #E5D3B3; border: 1px solid rgba(229,211,179,.3);">
                        <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.38 3.46L16 2a4 4 0 01-8 0L3.62 3.46a2 2 0 00-1.34 2.23l.58 3.57a1 1 0 00.99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 002-2V10h2.15a1 1 0 00.99-.84l.58-3.57a2 2 0 00-1.34-2.23z"/></svg>
                        {{ $product['category'] }}
                    </div>

                    {{-- Title --}}
                    <h1 class="font-heading text-3xl sm:text-4xl xl:text-5xl font-bold text-gray-900 leading-tight mb-3">
                        {{ $product['name'] }}
                    </h1>

                    {{-- Rating + sold --}}
                    <div class="flex flex-wrap items-center gap-3 mb-5">
                        <div class="flex items-center gap-1" aria-label="Rating: {{ $product['rating'] }} out of 5">
                            @for($s = 1; $s <= 5; $s++)
                                <svg class="w-4 h-4 {{ $s <= floor($product['rating']) ? 'star-filled' : ($s <= $product['rating'] ? 'star-filled opacity-60' : 'star-empty') }}"
                                     viewBox="0 0 24 24" fill="currentColor">
                                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                                </svg>
                            @endfor
                            <span class="text-sm font-semibold text-gray-700 ml-1">{{ $product['rating'] }}</span>
                        </div>
                        <a href="#reviews" class="text-sm text-gray-500 hover:underline">({{ $product['reviews'] }} reviews)</a>
                        <span class="text-xs text-gray-300">|</span>
                        <span class="text-sm text-gray-500 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" style="color:#000000;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
                            <strong>{{ number_format($product['sold']) }}</strong>&nbsp;sold
                        </span>
                    </div>

                    {{-- Price --}}
                    <div class="flex items-end gap-3 mb-6 p-4 rounded-2xl" style="background: rgba(6,78,59,.04); border: 1px solid rgba(6,78,59,.08);">
                        <span class="font-heading text-4xl font-bold" style="color:#000000;">
                            Rs. {{ number_format($product['price']) }}
                        </span>
                        <span class="text-xl text-gray-400 line-through font-medium mb-0.5">
                            Rs. {{ number_format($product['old_price']) }}
                        </span>
                        <span class="ml-auto inline-block px-3 py-1 rounded-lg text-sm font-bold text-white" style="background:#1f2937;">
                            Save Rs. {{ number_format($product['old_price'] - $product['price']) }}
                        </span>
                    </div>

                    {{-- Availability --}}
                    <div class="flex items-center gap-2 mb-6 text-sm font-medium">
                        @if($product['in_stock'])
                            <span class="w-2.5 h-2.5 rounded-full bg-green-500 animate-pulse"></span>
                            <span class="text-green-600">In Stock — Ready to Ship</span>
                        @else
                            <span class="w-2.5 h-2.5 rounded-full bg-red-400"></span>
                            <span class="text-red-500">Out of Stock</span>
                        @endif
                        <span class="text-gray-300 mx-1">|</span>
                        <span class="text-gray-500">SKU: {{ $product['sku'] }}</span>
                    </div>

                    {{-- Description --}}
                    <p class="text-gray-600 leading-relaxed text-sm sm:text-base mb-7">
                        {{ $product['description'] }}
                    </p>

                    <div class="w-full h-px bg-gray-100 mb-7"></div>

                    {{-- Colour selector --}}
                    <div class="mb-6">
                        <div class="flex items-center justify-between mb-3">
                            <label class="text-sm font-bold text-gray-800 uppercase tracking-wide">Colour</label>
                            <span class="text-sm font-semibold" style="color:#000000;" x-text="selectedColor"></span>
                        </div>
                        <div class="flex items-center gap-3 flex-wrap" id="color-selector" role="radiogroup" aria-label="Select colour">
                            @foreach($product['colors'] as $color)
                                <button type="button"
                                        class="color-btn"
                                        style="background: {{ $color['hex'] }}; {{ $color['name'] === 'Ivory' ? 'border: 2px solid #e5e7eb;' : '' }}"
                                        :class="selectedColor === '{{ $color['name'] }}' ? 'active' : ''"
                                        @click="selectedColor = '{{ $color['name'] }}'"
                                        id="color-{{ Str::slug($color['name']) }}"
                                        :aria-pressed="selectedColor === '{{ $color['name'] }}'"
                                        aria-label="{{ $color['name'] }}">
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- Size selector --}}
                    <div class="mb-7">
                        <div class="flex items-center justify-between mb-3">
                            <label class="text-sm font-bold text-gray-800 uppercase tracking-wide">Size</label>
                            <button type="button" id="size-guide-btn"
                                    class="text-xs font-semibold underline underline-offset-2 hover:opacity-70 transition-colors"
                                    style="color:#000000;" aria-label="View size guide">
                                Size Guide
                            </button>
                        </div>
                        <div class="flex items-center gap-2 flex-wrap" id="size-selector" role="radiogroup" aria-label="Select size">
                            @foreach($product['sizes'] as $size)
                                <button type="button"
                                        class="size-btn px-4"
                                        :class="selectedSize === '{{ $size }}' ? 'active' : ''"
                                        @click="selectedSize = '{{ $size }}'"
                                        id="size-{{ strtolower($size) }}"
                                        :aria-pressed="selectedSize === '{{ $size }}'">
                                    {{ $size }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- Quantity --}}
                    <div class="flex items-center gap-4 mb-8">
                        <label class="text-sm font-bold text-gray-800 uppercase tracking-wide">Quantity</label>
                        <div class="flex items-center gap-2">
                            <button type="button" class="qty-btn" @click="qty = Math.max(1, qty - 1)" id="qty-decrease" aria-label="Decrease quantity">−</button>
                            <span class="w-10 text-center font-bold text-lg text-gray-800" id="qty-display" x-text="qty"></span>
                            <button type="button" class="qty-btn" @click="qty = Math.min(10, qty + 1)" id="qty-increase" aria-label="Increase quantity">+</button>
                        </div>
                        <span class="text-sm text-gray-400 ml-auto" x-text="'Total: Rs. ' + (qty * {{ $product['price'] }}).toLocaleString('en-PK')"></span>
                    </div>

                    {{-- ════════════════════════════════════ --}}
                    {{-- WHATSAPP ORDER BUTTON — primary CTA --}}
                    {{-- ════════════════════════════════════ --}}
                    <div class="relative mb-4" id="whatsapp-order-section">
                        <div class="wa-ring" aria-hidden="true"></div>

                        <a :href="'https://wa.me/{{ $waNumber }}?text=' + encodeURIComponent('Hello! I want to order *{{ $product['name'] }}* (Size: ' + selectedSize + ', Colour: ' + selectedColor + ', Qty: ' + qty + ') — {{ $productUrl }}')"
                           target="_blank" rel="noopener noreferrer"
                           id="whatsapp-order-btn"
                           class="btn-whatsapp-order relative w-full flex items-center justify-center gap-3 py-5 rounded-2xl text-white font-bold text-lg shadow-lg"
                           aria-label="Order {{ $product['name'] }} via WhatsApp">

                            {{-- WA logo --}}
                            <span class="flex-shrink-0 w-8 h-8 flex items-center justify-center rounded-full bg-white/20">
                                <svg viewBox="0 0 24 24" class="w-5 h-5 fill-white" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                                </svg>
                            </span>

                            <span class="flex flex-col items-start leading-tight">
                                <span class="text-white/80 text-xs font-medium tracking-wide uppercase">Tap to Order</span>
                                <span class="text-lg font-extrabold tracking-tight">Order via WhatsApp</span>
                            </span>

                            <svg class="w-5 h-5 ml-auto flex-shrink-0 opacity-80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
                            </svg>
                        </a>
                    </div>

                    <p class="text-center text-xs text-gray-400 mb-6 flex items-center justify-center gap-1.5">
                        <svg class="w-3 h-3 text-green-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        Instant reply during business hours · Cash on Delivery available
                    </p>

                    {{-- Wishlist --}}
                    <button type="button" id="wishlist-btn"
                            class="w-full flex items-center justify-center gap-2 py-3.5 rounded-2xl text-sm font-semibold text-gray-700 border-2 border-gray-200 hover:border-gray-300 hover:bg-gray-50 transition-all mb-7"
                            aria-label="Add to wishlist"
                            x-data="{ wishlisted: false }"
                            @click="wishlisted = !wishlisted">
                        <svg class="w-5 h-5 transition-colors"
                             :class="wishlisted ? 'fill-red-500 text-red-500' : 'text-gray-400'"
                             viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/>
                        </svg>
                        <span x-text="wishlisted ? 'Saved to Wishlist ♥' : 'Add to Wishlist'"></span>
                    </button>

                    {{-- Trust badges --}}
                    <div class="grid grid-cols-2 gap-3">
                        <div class="trust-item p-3 rounded-xl bg-gray-50">
                            <svg class="w-5 h-5 flex-shrink-0" style="color:#000000;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                            <div><div class="font-semibold text-gray-800 text-xs">Free Delivery</div><div class="text-gray-400" style="font-size:10px;">Orders over Rs. 5,000</div></div>
                        </div>
                        <div class="trust-item p-3 rounded-xl bg-gray-50">
                            <svg class="w-5 h-5 flex-shrink-0" style="color:#000000;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 102.13-9.36L1 10"/></svg>
                            <div><div class="font-semibold text-gray-800 text-xs">7-Day Returns</div><div class="text-gray-400" style="font-size:10px;">Hassle-free returns</div></div>
                        </div>
                        <div class="trust-item p-3 rounded-xl bg-gray-50">
                            <svg class="w-5 h-5 flex-shrink-0" style="color:#000000;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                            <div><div class="font-semibold text-gray-800 text-xs">100% Authentic</div><div class="text-gray-400" style="font-size:10px;">Genuine Pakistani craft</div></div>
                        </div>
                        <div class="trust-item p-3 rounded-xl bg-gray-50">
                            <svg class="w-5 h-5 flex-shrink-0" style="color:#000000;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                            <div><div class="font-semibold text-gray-800 text-xs">Cash on Delivery</div><div class="text-gray-400" style="font-size:10px;">Pay when you receive</div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════════════════════ --}}
    {{-- 2. PRODUCT DETAILS ACCORDION                           --}}
    {{-- ══════════════════════════════════════════════════════ --}}
    <section id="product-details" class="py-12 pattern-bg" aria-labelledby="details-heading">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 id="details-heading" class="font-heading text-2xl sm:text-3xl font-bold text-gray-900 mb-8 text-center scroll-reveal">
                Product Information
            </h2>

            <div class="space-y-3 scroll-reveal">

                {{-- Features --}}
                <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100" x-data="{ open: true }" id="acc-features">
                    <button type="button" @click="open = !open"
                            class="w-full flex items-center gap-3 px-5 sm:px-6 py-4 text-left hover:bg-gray-50 transition-colors"
                            :aria-expanded="open" id="acc-features-trigger">
                        <span class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0" style="background: rgba(6,78,59,.08);">
                            <svg style="color:#000000; width:18px; height:18px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/></svg>
                        </span>
                        <span class="flex-1 font-semibold text-gray-900 text-sm sm:text-base">Features &amp; Specifications</span>
                        <svg class="accordion-icon w-5 h-5 text-gray-400 flex-shrink-0" :class="open ? 'rotated' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="accordion-content" :class="open ? 'open' : ''" id="acc-features-content" role="region" aria-labelledby="acc-features-trigger">
                        <div class="px-5 sm:px-6 pb-5 pt-1">
                            <ul class="space-y-2.5">
                                @foreach($product['features'] as $feature)
                                    <li class="flex items-start gap-3 text-sm text-gray-600">
                                        <span class="w-5 h-5 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5" style="background: rgba(6,78,59,.1);">
                                            <svg class="w-3 h-3" style="color:#000000;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                        </span>
                                        {{ $feature }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Shipping --}}
                <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100" x-data="{ open: false }" id="acc-shipping">
                    <button type="button" @click="open = !open"
                            class="w-full flex items-center gap-3 px-5 sm:px-6 py-4 text-left hover:bg-gray-50 transition-colors"
                            :aria-expanded="open" id="acc-shipping-trigger">
                        <span class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0" style="background: rgba(6,78,59,.08);">
                            <svg style="color:#000000; width:18px; height:18px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                        </span>
                        <span class="flex-1 font-semibold text-gray-900 text-sm sm:text-base">Shipping &amp; Delivery</span>
                        <svg class="accordion-icon w-5 h-5 text-gray-400 flex-shrink-0" :class="open ? 'rotated' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="accordion-content" :class="open ? 'open' : ''" id="acc-shipping-content" role="region" aria-labelledby="acc-shipping-trigger">
                        <div class="px-5 sm:px-6 pb-5 pt-1">
                            <p class="text-sm text-gray-600 leading-relaxed">{{ $product['shipping'] }}</p>
                        </div>
                    </div>
                </div>

                {{-- Returns --}}
                <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100" x-data="{ open: false }" id="acc-returns">
                    <button type="button" @click="open = !open"
                            class="w-full flex items-center gap-3 px-5 sm:px-6 py-4 text-left hover:bg-gray-50 transition-colors"
                            :aria-expanded="open" id="acc-returns-trigger">
                        <span class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0" style="background: rgba(6,78,59,.08);">
                            <svg style="color:#000000; width:18px; height:18px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 102.13-9.36L1 10"/></svg>
                        </span>
                        <span class="flex-1 font-semibold text-gray-900 text-sm sm:text-base">Returns &amp; Exchanges</span>
                        <svg class="accordion-icon w-5 h-5 text-gray-400 flex-shrink-0" :class="open ? 'rotated' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="accordion-content" :class="open ? 'open' : ''" id="acc-returns-content" role="region" aria-labelledby="acc-returns-trigger">
                        <div class="px-5 sm:px-6 pb-5 pt-1">
                            <p class="text-sm text-gray-600 leading-relaxed">{{ $product['returns'] }}</p>
                        </div>
                    </div>
                </div>

                {{-- Care --}}
                <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100" x-data="{ open: false }" id="acc-care">
                    <button type="button" @click="open = !open"
                            class="w-full flex items-center gap-3 px-5 sm:px-6 py-4 text-left hover:bg-gray-50 transition-colors"
                            :aria-expanded="open" id="acc-care-trigger">
                        <span class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0" style="background: rgba(6,78,59,.08);">
                            <svg style="color:#000000; width:18px; height:18px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
                        </span>
                        <span class="flex-1 font-semibold text-gray-900 text-sm sm:text-base">Care Instructions</span>
                        <svg class="accordion-icon w-5 h-5 text-gray-400 flex-shrink-0" :class="open ? 'rotated' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="accordion-content" :class="open ? 'open' : ''" id="acc-care-content" role="region" aria-labelledby="acc-care-trigger">
                        <div class="px-5 sm:px-6 pb-5 pt-1">
                            <p class="text-sm text-gray-600 leading-relaxed">Hand wash or machine wash at 30°C. Use mild detergent. Do not bleach. Iron on low heat. Dry in shade. Store in a cool, dry place away from direct sunlight.</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════════════════════ --}}
    {{-- 3. CUSTOMER REVIEWS                                    --}}
    {{-- ══════════════════════════════════════════════════════ --}}
    <section id="reviews" class="py-12 sm:py-16 bg-white" aria-labelledby="reviews-heading">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-10 scroll-reveal">
                <div>
                    <p class="text-xs font-semibold tracking-widest uppercase mb-1" style="color:#E5D3B3;">Customer Feedback</p>
                    <h2 id="reviews-heading" class="font-heading text-2xl sm:text-3xl font-bold text-gray-900">Reviews</h2>
                </div>
                <div class="flex items-center gap-4 p-4 rounded-2xl border border-gray-100 bg-gray-50">
                    <div class="text-center">
                        <div class="font-heading text-5xl font-bold" style="color:#000000;">{{ $product['rating'] }}</div>
                        <div class="flex items-center justify-center gap-0.5 mt-1">
                            @for($s = 1; $s <= 5; $s++)
                                <svg class="w-3.5 h-3.5 star-filled" viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            @endfor
                        </div>
                        <div class="text-xs text-gray-400 mt-1">{{ $product['reviews'] }} reviews</div>
                    </div>
                    <div class="space-y-1.5 flex-1 min-w-28">
                        @php $bars = [5 => 78, 4 => 15, 3 => 4, 2 => 2, 1 => 1]; @endphp
                        @foreach($bars as $star => $pct)
                            <div class="flex items-center gap-2 text-xs text-gray-500">
                                <span class="w-3 text-right">{{ $star }}</span>
                                <svg class="w-3 h-3 star-filled flex-shrink-0" viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                <div class="flex-1 h-1.5 bg-gray-200 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full" style="width:{{ $pct }}%; background:#E5D3B3;"></div>
                                </div>
                                <span class="w-6 text-right">{{ $pct }}%</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            @php
            $reviews = [
                ['name' => 'Ayesha R.',  'location' => 'Lahore',    'rating' => 5, 'date' => '2 days ago',   'text' => 'Absolutely stunning piece! The silk quality is top-notch and the gold embroidery is even more beautiful in person. Ordering again for sure.', 'verified' => true],
                ['name' => 'Fatima K.',  'location' => 'Karachi',   'rating' => 5, 'date' => '1 week ago',   'text' => 'Super fast WhatsApp response, placed the order and received it within 3 days. Fits perfectly and the packaging was lovely.', 'verified' => true],
                ['name' => 'Sana M.',    'location' => 'Islamabad', 'rating' => 4, 'date' => '2 weeks ago',  'text' => 'Beautiful kurta, just as described. Colour is a rich deep emerald. Delivery took 5 days but overall very happy!', 'verified' => true],
            ];
            @endphp

            <div class="space-y-5">
                @foreach($reviews as $i => $review)
                    <article class="scroll-reveal p-5 sm:p-6 bg-gray-50 rounded-2xl border border-gray-100"
                             style="animation-delay: {{ $i * 0.1 }}s;"
                             id="review-{{ $i + 1 }}"
                             aria-label="Review by {{ $review['name'] }}">
                        <div class="flex items-start justify-between gap-3 mb-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-gray-900 text-sm flex-shrink-0"
                                     style="background: linear-gradient(135deg, #F5E8D3, #FAF4E5);">
                                    {{ strtoupper(substr($review['name'], 0, 1)) }}
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="font-semibold text-gray-900 text-sm">{{ $review['name'] }}</span>
                                        @if($review['verified'])
                                            <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-md text-white font-medium" style="background:#000000; font-size:9px;">
                                                <svg class="w-2.5 h-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                                Verified
                                            </span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-gray-400">{{ $review['location'] }}</div>
                                </div>
                            </div>
                            <div class="flex flex-col items-end gap-1">
                                <div class="flex gap-0.5">
                                    @for($s = 1; $s <= 5; $s++)
                                        <svg class="w-3.5 h-3.5 {{ $s <= $review['rating'] ? 'star-filled' : 'star-empty' }}" viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                    @endfor
                                </div>
                                <span class="text-xs text-gray-400">{{ $review['date'] }}</span>
                            </div>
                        </div>
                        <p class="text-sm text-gray-600 leading-relaxed">{{ $review['text'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════════════════════ --}}
    {{-- 4. RELATED PRODUCTS                                    --}}
    {{-- ══════════════════════════════════════════════════════ --}}
    <section id="related-products" class="py-12 sm:py-16 pattern-bg" aria-labelledby="related-heading">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10 scroll-reveal">
                <p class="text-xs font-semibold tracking-widest uppercase mb-2" style="color:#E5D3B3;">You Might Also Like</p>
                <h2 id="related-heading" class="font-heading text-2xl sm:text-3xl font-bold text-gray-900">Related Products</h2>
            </div>

            @php
            $related = \App\Models\Product::where('category_id', $dbProduct->category_id)
                ->where('id', '!=', $dbProduct->id)
                ->where('is_active', true)
                ->with('media')
                ->latest()
                ->take(4)
                ->get();
            @endphp

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                @forelse($related as $i => $rp)
                    <div class="related-card bg-white rounded-2xl overflow-hidden shadow-sm scroll-reveal"
                         style="animation-delay: {{ $i * 0.1 }}s;"
                         id="related-card-{{ $rp->id }}">
                        <div class="relative overflow-hidden aspect-[3/4]">
                            @if($rp->getFirstMediaUrl('images'))
                                <img src="{{ $rp->getFirstMediaUrl('images') }}" alt="{{ $rp->name }}"
                                     class="related-img w-full h-full object-cover" loading="lazy">
                            @else
                                <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-500">No Image</div>
                            @endif
                            @if($rp->sale_price)
                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-lg text-xs font-bold text-white z-10"
                                      style="background: #800020;">
                                    Sale
                                </span>
                            @endif
                            <div class="card-overlay absolute inset-x-0 bottom-0 p-3 flex items-center gap-2 z-10"
                                 style="background: linear-gradient(to top, rgba(0,0,0,.7), transparent);">
                                <a href="{{ route('store.product', $rp->slug) }}"
                                   id="related-view-{{ $rp->id }}"
                                   class="flex-1 text-center py-2 rounded-xl text-xs font-bold text-white border border-white/50 hover:bg-white/20 transition-all backdrop-blur-sm">
                                    View Details
                                </a>
                                <a href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode('Hello! I want to order *' . $rp->name . '* — ' . route('store.product', $rp->slug)) }}"
                                   target="_blank" rel="noopener"
                                   id="related-wa-{{ $rp->id }}"
                                   aria-label="Order {{ $rp->name }} via WhatsApp"
                                   class="w-9 h-9 flex items-center justify-center rounded-xl flex-shrink-0 transition-all hover:scale-110"
                                   style="background:#25D366;">
                                    <svg viewBox="0 0 24 24" class="w-4 h-4 fill-white"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                </a>
                            </div>
                        </div>
                        <div class="p-3 sm:p-4">
                            <h3 class="font-heading text-sm sm:text-base font-semibold text-gray-900 leading-snug mb-1">{{ $rp->name }}</h3>
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-bold text-sm sm:text-base" style="color:#000000;">Rs. {{ number_format($rp->price) }}</span>
                                <div class="flex gap-0.5">
                                    @for($s = 0; $s < 5; $s++)
                                        <svg class="w-3 h-3 star-filled" viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                    @endfor
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-8 text-center text-gray-500">
                        No related products found.
                    </div>
                @endforelse
            </div>

            <div class="text-center mt-10 scroll-reveal">
                <a href="{{ route('store.shop', ['category' => 'clothes']) }}"
                   id="view-all-related"
                   class="btn-gold inline-flex items-center gap-2 px-8 py-3.5 rounded-xl text-sm font-bold text-gray-900">
                    View All Clothes
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════════════════════ --}}
    {{-- MOBILE STICKY CTA BAR                                  --}}
    {{-- ══════════════════════════════════════════════════════ --}}
    <div id="sticky-cta" class="sticky-cta-bar lg:hidden" aria-label="Quick order bar">
        <div class="flex items-center gap-3">
            <div>
                <div class="font-heading text-lg font-bold" style="color:#000000;">Rs. {{ number_format($product['price']) }}</div>
                <div class="text-xs text-gray-400 line-through">Rs. {{ number_format($product['old_price']) }}</div>
            </div>
            <a href="{{ $waLink }}"
               target="_blank" rel="noopener noreferrer"
               id="sticky-wa-btn"
               class="btn-whatsapp-order flex-1 flex items-center justify-center gap-2 py-3.5 rounded-xl text-white font-bold text-sm"
               aria-label="Order via WhatsApp">
                <svg viewBox="0 0 24 24" class="w-5 h-5 fill-white flex-shrink-0"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                Order via WhatsApp
            </a>
        </div>
    </div>

    {{-- PAGE JS --}}
    <script>
    (function () {
        // Sticky CTA bar (mobile) — show after scrolling past hero
        var stickyCta = document.getElementById('sticky-cta');
        var productMain = document.getElementById('product-main');
        if (stickyCta && productMain) {
            window.addEventListener('scroll', function () {
                if (productMain.getBoundingClientRect().bottom < 0) {
                    stickyCta.classList.add('visible');
                } else {
                    stickyCta.classList.remove('visible');
                }
            }, { passive: true });
        }

        // Size guide modal
        var sizeGuideBtn = document.getElementById('size-guide-btn');
        if (sizeGuideBtn) {
            sizeGuideBtn.addEventListener('click', function () {
                alert('Size Guide:\n\nXS  — Chest 32\", Length 52\"\nS   — Chest 34\", Length 53\"\nM   — Chest 36\", Length 54\"\nL   — Chest 38\", Length 55\"\nXL  — Chest 40\", Length 56\"\nXXL — Chest 42\", Length 57\"\n\nFor custom sizing, message us on WhatsApp.');
            });
        }
    })();
    </script>

</x-store-layout>
