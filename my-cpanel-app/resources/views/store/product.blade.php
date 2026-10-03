@extends('layouts.store')

@section('title', $product->name . ' — Sara & Issac | Premium Pakistani Fashion')
@section('metaDescription', 'Order the ' . $product->name . ' by Sara & Issac. Premium quality at Rs. ' . number_format($product->sale_price ?: $product->price) . '. Order directly via WhatsApp with Cash on Delivery.')

@section('content')

{{-- ═══════════════════════════════════════════════════════════════════ --}}
{{-- 1. BREADCRUMBS                                                     --}}
{{-- ═══════════════════════════════════════════════════════════════════ --}}
<section class="bg-gray-50 border-b border-gray-100 py-3.5" aria-label="Breadcrumb">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center text-xs sm:text-sm flex-wrap gap-y-1" aria-label="Breadcrumb navigation">
            <a href="{{ route('store.home') }}" class="text-gray-500 hover:text-emerald-700 transition-colors font-medium">Home</a>
            <span class="text-gray-300 mx-2" aria-hidden="true">/</span>
            <a href="{{ route('store.shop') }}" class="text-gray-500 hover:text-emerald-700 transition-colors font-medium">Shop</a>
            <span class="text-gray-300 mx-2" aria-hidden="true">/</span>
            <a href="{{ route('store.shop', ['category' => $product->category->slug ?? '']) }}" class="text-gray-500 hover:text-emerald-700 transition-colors font-medium">{{ $product->category->name ?? 'Collection' }}</a>
            <span class="text-gray-300 mx-2" aria-hidden="true">/</span>
            <span class="font-semibold text-gray-900" aria-current="page">{{ $product->name }}</span>
        </nav>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════════ --}}
{{-- 2. PRODUCT MAIN (Gallery + Info)                                   --}}
{{-- ═══════════════════════════════════════════════════════════════════ --}}
<section class="py-10 sm:py-14 bg-white" aria-label="Product details" x-data="{ selectedSize: 'M', qty: 1 }">
    @php
        $images = $product->getMedia('images')->map(fn($m) => $m->getUrl())->toArray();
        if(empty($images)) $images = ['/images/placeholder.jpg'];
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 xl:gap-16 items-start">

            {{-- ─── LEFT: IMAGE GALLERY ─── --}}
            <div class="scroll-reveal" x-data="{ activeIdx: 0, images: {{ Js::from($images) }} }">
                
                {{-- Main Image --}}
                <div class="relative aspect-[4/5] sm:aspect-[3/4] mb-4 bg-gray-50 rounded-2xl overflow-hidden shadow-sm border border-gray-100 group">
                    <template x-for="(img, i) in images" :key="i">
                        <img :src="img"
                             alt="Product Image"
                             class="w-full h-full object-cover object-top absolute inset-0 transition-opacity duration-300"
                             :class="activeIdx === i ? 'opacity-100' : 'opacity-0 pointer-events-none'">
                    </template>
                    
                    {{-- Badges --}}
                    @if($product->sale_price)
                        <div class="absolute top-4 left-4 z-10">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold text-white shadow-md" style="background: var(--c-emerald);">
                                <span class="w-1.5 h-1.5 rounded-full bg-yellow-300 animate-pulse"></span>
                                Sale
                            </span>
                        </div>
                    @endif
                </div>

                {{-- Thumbnails --}}
                <div class="grid grid-cols-4 gap-3">
                    <template x-for="(img, i) in images" :key="'thumb-'+i">
                        <button @click="activeIdx = i"
                                class="aspect-square rounded-xl overflow-hidden bg-gray-50 border-2 transition-all"
                                :class="activeIdx === i ? 'border-emerald-600 shadow-md scale-105' : 'border-transparent hover:border-gray-300'">
                            <img :src="img" alt="Thumbnail" class="w-full h-full object-cover">
                        </button>
                    </template>
                </div>
            </div>

            {{-- ─── RIGHT: PRODUCT INFO ─── --}}
            <div class="scroll-reveal" style="animation-delay: 0.1s;">
                
                {{-- Category & Title --}}
                <div class="mb-5">
                    <span class="text-xs font-display tracking-[0.2em] uppercase font-semibold block mb-2" style="color: var(--c-gold-dk);">{{ $product->category->name ?? 'Premium Collection' }}</span>
                    <h1 class="font-heading text-3xl sm:text-4xl xl:text-5xl font-bold text-gray-900 leading-tight mb-3">
                        {{ $product->name }}
                    </h1>
                    
                    {{-- Reviews & Sold --}}
                    <div class="flex items-center gap-3 text-sm">
                        <div class="flex items-center text-yellow-400">
                            ★★★★★
                        </div>
                        <span class="font-semibold text-gray-700">4.9</span>
                        <span class="text-gray-400">(42 reviews)</span>
                        <span class="text-gray-300">|</span>
                        <span class="text-emerald-700 font-semibold flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ rand(50, 200) }}+ Sold
                        </span>
                    </div>
                </div>

                {{-- Price Box --}}
                <div class="flex flex-wrap items-end gap-3 mb-6 p-5 rounded-2xl border bg-gray-50/50" style="border-color: var(--c-emerald-lt);">
                    <span class="font-heading text-4xl font-bold" style="color: var(--c-emerald);">
                        Rs. {{ number_format($product->sale_price ?: $product->price) }}
                    </span>
                    @if($product->sale_price)
                        <span class="text-xl text-gray-400 line-through font-medium mb-1">
                            Rs. {{ number_format($product->price) }}
                        </span>
                        <span class="ml-auto inline-block px-3 py-1 rounded-lg text-xs font-bold text-emerald-900 mb-1" style="background: var(--c-gold-lt);">
                            Save {{ round((1 - $product->sale_price / $product->price) * 100) }}%
                        </span>
                    @endif
                </div>

                {{-- Description --}}
                <p class="text-gray-600 leading-relaxed text-sm sm:text-base mb-8">
                    {{ $product->description ?: 'Exquisite hand-embellished piece. Perfect for evening wear and festive occasions.' }}
                </p>

                <div class="w-full h-px bg-gray-100 mb-8"></div>

                {{-- Size Selection --}}
                <div class="mb-8">
                    <div class="flex items-center justify-between mb-3">
                        <label class="text-sm font-bold text-gray-800 uppercase tracking-wide">Select Size</label>
                        <button type="button" class="text-xs font-semibold underline underline-offset-2 text-gray-500 hover:text-emerald-700 transition-colors">Size Guide</button>
                    </div>
                    <div class="flex items-center gap-3">
                        <template x-for="size in ['S', 'M', 'L', 'XL']" :key="size">
                            <button @click="selectedSize = size"
                                    class="w-12 h-12 rounded-xl border-2 text-sm font-bold transition-all"
                                    :class="selectedSize === size ? 'border-emerald-600 bg-emerald-600 text-white shadow-md scale-105' : 'border-gray-200 text-gray-600 hover:border-emerald-300'">
                                <span x-text="size"></span>
                            </button>
                        </template>
                    </div>
                </div>

                {{-- Quantity --}}
                <div class="flex items-center gap-4 mb-8">
                    <label class="text-sm font-bold text-gray-800 uppercase tracking-wide">Quantity</label>
                    <div class="flex items-center gap-2 border-2 border-gray-200 rounded-xl p-1">
                        <button @click="qty = Math.max(1, qty - 1)" class="w-8 h-8 rounded-lg flex items-center justify-center text-gray-500 hover:bg-gray-100 transition-colors">−</button>
                        <span class="w-8 text-center font-bold text-gray-900" x-text="qty"></span>
                        <button @click="qty = Math.min(10, qty + 1)" class="w-8 h-8 rounded-lg flex items-center justify-center text-gray-500 hover:bg-gray-100 transition-colors">+</button>
                    </div>
                </div>

                {{-- Add to Cart / Order Actions --}}
                <div class="space-y-4 mb-8">
                    <form action="{{ route('store.cart.add', $product) }}" method="POST">
                        @csrf
                        <input type="hidden" name="size" x-bind:value="selectedSize">
                        <input type="hidden" name="qty" x-bind:value="qty">
                        <button type="submit" class="w-full py-4 rounded-xl text-center text-sm font-bold uppercase tracking-wider text-emerald-800 border-2 transition-all hover:bg-emerald-50 shadow-sm hover:shadow" style="border-color: var(--c-emerald-lt);">
                            Add to Cart
                        </button>
                    </form>
                    
                    <a :href="'https://wa.me/923001234567?text=' + encodeURIComponent('Hello! I want to order *{{ $product->name }}* (Size: ' + selectedSize + ', Qty: ' + qty + ')')"
                       target="_blank"
                       class="btn-gold w-full py-5 rounded-xl text-center text-sm font-bold uppercase tracking-wider shadow-lg flex items-center justify-center gap-3 transition-all hover:scale-[1.02]">
                        <svg class="w-6 h-6 fill-emerald-900" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        Fast Checkout via WhatsApp
                    </a>
                </div>

                {{-- Trust Badges --}}
                <div class="grid grid-cols-2 gap-4">
                    <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-50 border border-gray-100">
                        <span class="text-xl">🚚</span>
                        <div><p class="font-bold text-xs text-gray-900">Free Delivery</p><p class="text-[10px] text-gray-500">Over Rs. 5,000</p></div>
                    </div>
                    <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-50 border border-gray-100">
                        <span class="text-xl">💳</span>
                        <div><p class="font-bold text-xs text-gray-900">COD Available</p><p class="text-[10px] text-gray-500">Pay on arrival</p></div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════════ --}}
{{-- 3. PRODUCT DETAILS ACCORDION                                       --}}
{{-- ═══════════════════════════════════════════════════════════════════ --}}
<section class="py-16 bg-gray-50">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="space-y-4">
            {{-- Features Accordion --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden" x-data="{ open: true }">
                <button @click="open = !open" class="w-full flex justify-between items-center px-6 py-5 hover:bg-gray-50 transition-colors">
                    <span class="font-bold text-gray-900">Product Details</span>
                    <svg class="w-5 h-5 text-gray-400 transition-transform duration-300" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open" x-collapse>
                    <div class="px-6 pb-6 text-sm text-gray-600 leading-relaxed border-t border-gray-50 pt-4">
                        <ul class="space-y-2 list-disc pl-5">
                            <li>Fabric: Premium Pure Silk</li>
                            <li>Season: Festive / Year-round</li>
                            <li>Work: Hand-crafted gold Zari and sequin embellishments</li>
                            <li>Care: Dry clean only. Do not bleach or use stain removers.</li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Shipping Accordion --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden" x-data="{ open: false }">
                <button @click="open = !open" class="w-full flex justify-between items-center px-6 py-5 hover:bg-gray-50 transition-colors">
                    <span class="font-bold text-gray-900">Delivery & Returns</span>
                    <svg class="w-5 h-5 text-gray-400 transition-transform duration-300" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open" x-collapse x-cloak>
                    <div class="px-6 pb-6 text-sm text-gray-600 leading-relaxed border-t border-gray-50 pt-4 space-y-3">
                        <p><strong>Delivery:</strong> We deliver nationwide across Pakistan. Standard delivery takes 3-5 business days. Express shipping is available in select cities.</p>
                        <p><strong>Returns:</strong> We offer a 7-day hassle-free return and exchange policy. The item must be unworn, with original tags intact.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

@endsection
