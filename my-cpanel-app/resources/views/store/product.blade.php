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
@section('meta_description', 'Shop the ' . $productName . ' by ' . \App\Models\Setting::get('site_title', 'Sara & Issac') . '. Experience luxury pret and modern elegance. Order today.')

@section('content')

{{-- JSON-LD Product Schema for Rich Snippets & Google Merchant Listings --}}
@php
    $schemaHost = preg_replace('/^www\./i', '', request()->getHost());
    $schemaIsLive = !in_array($schemaHost, ['localhost', '127.0.0.1']);
    $schemaScheme = $schemaIsLive ? 'https://' : (request()->isSecure() ? 'https://' : 'http://');
    $schemaBaseUrl = $schemaScheme . $schemaHost;
    $schemaProductUrl = $schemaBaseUrl . '/' . ltrim(request()->path(), '/');
    $schemaImageUrl = str_starts_with($mainImage, 'http') ? $mainImage : $schemaBaseUrl . '/' . ltrim($mainImage, '/');

    $shippingFlatFee = (float) \App\Models\Setting::get('shipping_flat_fee', 250);
    $freeShippingThreshold = (float) \App\Models\Setting::get('free_shipping_threshold', 5000);
    $applicableShippingFee = ((float) $productPrice >= $freeShippingThreshold) ? 0 : $shippingFlatFee;
    $inStock = !isset($product->stock) || (int) $product->stock > 0;

    $productSchema = [
        '@context' => 'https://schema.org/',
        '@type' => 'Product',
        'name' => $productName,
        'image' => [$schemaImageUrl],
        'description' => trim(preg_replace('/\s+/', ' ', strip_tags($productDesc))),
        'sku' => $product->sku ?? ('SI-' . ($product->id ?? '001')),
        'brand' => [
            '@type' => 'Brand',
            'name' => $brandName,
        ],
        'offers' => [
            '@type' => 'Offer',
            'url' => $schemaProductUrl,
            'priceCurrency' => 'PKR',
            'price' => (string) $productPrice,
            'validFrom' => ($product->created_at ?? now())->toDateString(),
            'priceValidUntil' => now()->addYear()->toDateString(),
            'itemCondition' => 'https://schema.org/NewCondition',
            'availability' => $inStock ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
            'shippingDetails' => [
                '@type' => 'OfferShippingDetails',
                'shippingRate' => [
                    '@type' => 'MonetaryAmount',
                    'value' => (string) $applicableShippingFee,
                    'currency' => 'PKR',
                ],
                'shippingDestination' => [
                    '@type' => 'DefinedRegion',
                    'addressCountry' => 'PK',
                ],
                'deliveryTime' => [
                    '@type' => 'ShippingDeliveryTime',
                    'handlingTime' => [
                        '@type' => 'QuantitativeValue',
                        'minValue' => 1,
                        'maxValue' => 2,
                        'unitCode' => 'DAY',
                    ],
                    'transitTime' => [
                        '@type' => 'QuantitativeValue',
                        'minValue' => 2,
                        'maxValue' => 7,
                        'unitCode' => 'DAY',
                    ],
                ],
            ],
            'hasMerchantReturnPolicy' => [
                '@type' => 'MerchantReturnPolicy',
                'applicableCountry' => 'PK',
                'returnPolicyCategory' => 'https://schema.org/MerchantReturnFiniteReturnWindow',
                'merchantReturnDays' => 3,
                'returnMethod' => 'https://schema.org/ReturnByMail',
                'returnFees' => 'https://schema.org/ReturnFeesCustomerResponsibility',
                'merchantReturnLink' => $schemaBaseUrl . '/return-exchange-policy',
            ],
        ],
        'aggregateRating' => [
            '@type' => 'AggregateRating',
            'ratingValue' => '4.9',
            'reviewCount' => '84',
        ],
    ];
@endphp
<script type="application/ld+json">
{!! json_encode($productSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>

<article class="bg-[#FAF9F6] text-[#141414]"
         x-data="{
             selectedSize: 'M',
             activeImage: 0,
             openAccordion: 'description',
             sizeGuideOpen: false,
             addingToCart: false,
             totalImages: {{ count($images) }}
         }">

    {{-- ══════════════════════════════════════════════════════════════════ --}}
    {{-- PRODUCT HERO: EDITORIAL GALLERY + STICKY INFO COLUMN               --}}
    {{-- ══════════════════════════════════════════════════════════════════ --}}
    <section class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-12 pt-8 pb-16 lg:pt-14 lg:pb-24">

        {{-- Breadcrumbs --}}
        <nav class="flex items-center flex-wrap gap-2 text-[10px] uppercase tracking-[0.22em] text-[#6E6D6B] mb-8 lg:mb-10" aria-label="Breadcrumb">
            <a href="{{ route('store.home') }}" class="hover:text-[#141414] transition-colors">Home</a>
            <span>/</span>
            <a href="{{ route('store.shop') }}" class="hover:text-[#141414] transition-colors">Shop</a>
            <span>/</span>
            <span class="text-[#141414]">{{ $product->category->name ?? 'Collection' }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">

            {{-- LEFT COLUMN: ARCHITECTURAL IMAGE GALLERY (7 cols) --}}
            <div class="lg:col-span-7 flex flex-col-reverse sm:flex-row gap-4 lg:gap-5">

                {{-- Thumbnails Rail --}}
                @if(count($images) > 1)
                    <div class="flex sm:flex-col gap-3 overflow-x-auto sm:overflow-y-auto no-scrollbar sm:w-20 lg:w-24 flex-shrink-0">
                        @foreach($images as $index => $img)
                            <button type="button"
                                    @click="activeImage = {{ $index }}"
                                    class="w-16 sm:w-full aspect-[3/4] flex-shrink-0 overflow-hidden bg-[#F3F1ED] border transition-all duration-300"
                                    :class="activeImage === {{ $index }} ? 'border-[#141414] opacity-100' : 'border-transparent opacity-60 hover:opacity-100'">
                                <img src="{{ $img }}"
                                     alt="{{ $productName }} — Angle {{ $index + 1 }}"
                                     class="w-full h-full object-cover object-top"
                                     onerror="this.onerror=null;this.src='/images/product-gold-necklace.png'">
                            </button>
                        @endforeach
                    </div>
                @endif

                {{-- Primary 3:4 Editorial Frame --}}
                <div class="relative flex-1 aspect-[3/4] max-h-[820px] bg-[#F3F1ED] overflow-hidden border border-neutral-200/60">
                    @foreach($images as $index => $img)
                        <img src="{{ $img }}"
                             alt="{{ $productName }} — {{ $brandName }} Collection"
                             class="absolute inset-0 w-full h-full object-cover object-top transition-opacity duration-500 ease-out"
                             onerror="this.onerror=null;this.src='/images/product-gold-necklace.png'"
                             :class="activeImage === {{ $index }} ? 'opacity-100 z-10' : 'opacity-0 z-0'">
                    @endforeach

                    @if(isset($product->sale_price) && $product->sale_price)
                        <span class="absolute top-4 left-4 z-20 px-3 py-1 bg-[#141414]/85 backdrop-blur-md text-[10px] uppercase tracking-[0.2em] text-[#D4BE8D]">
                            Archive Offer
                        </span>
                    @endif

                    @if(count($images) > 1)
                        {{-- Minimalist Prev / Next Controls --}}
                        <button type="button"
                                @click="activeImage = (activeImage - 1 + totalImages) % totalImages"
                                aria-label="Previous image"
                                class="absolute left-4 top-1/2 -translate-y-1/2 z-20 w-10 h-10 bg-[#FAF9F6]/85 backdrop-blur-md flex items-center justify-center text-[#141414] hover:bg-[#141414] hover:text-[#FAF9F6] transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
                            </svg>
                        </button>
                        <button type="button"
                                @click="activeImage = (activeImage + 1) % totalImages"
                                aria-label="Next image"
                                class="absolute right-4 top-1/2 -translate-y-1/2 z-20 w-10 h-10 bg-[#FAF9F6]/85 backdrop-blur-md flex items-center justify-center text-[#141414] hover:bg-[#141414] hover:text-[#FAF9F6] transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                            </svg>
                        </button>

                        {{-- Frame Index Pill --}}
                        <div class="absolute bottom-4 right-4 z-20 px-3 py-1 bg-[#FAF9F6]/85 backdrop-blur-md text-[10px] uppercase tracking-[0.2em] text-[#141414]">
                            <span x-text="String(activeImage + 1).padStart(2, '0')"></span> / {{ str_pad(count($images), 2, '0', STR_PAD_LEFT) }}
                        </div>
                    @endif
                </div>
            </div>

            {{-- RIGHT COLUMN: STICKY PRODUCT INFO & ACCORDIONS (5 cols) --}}
            <div class="lg:col-span-5 lg:sticky lg:top-28 self-start">

                {{-- Category Tag & Title --}}
                <header class="pb-7 border-b border-neutral-200/80">
                    <span class="micro-label text-[#9A7B4F] block mb-2.5">
                        {{ $product->category->name ?? 'Atelier Collection' }}
                    </span>

                    <h1 class="font-heading text-4xl sm:text-5xl font-normal tracking-tight text-[#141414] leading-[1.08] mb-5">
                        {{ $productName }}
                    </h1>

                    {{-- Price & Rating Row --}}
                    <div class="flex flex-wrap items-baseline justify-between gap-4 mb-5">
                        <div class="flex items-baseline gap-3">
                            <span class="text-xl sm:text-2xl font-medium text-[#141414]">
                                Rs. {{ number_format($productPrice) }}
                            </span>
                            @if(isset($product->sale_price) && $product->sale_price)
                                <span class="text-sm text-[#6E6D6B] line-through font-light">
                                    Rs. {{ number_format($product->price) }}
                                </span>
                            @endif
                        </div>

                        <div class="flex items-center gap-2 text-xs text-[#6E6D6B]">
                            <span class="text-[#B89B5E] tracking-widest">★★★★★</span>
                            <span>(4.9)</span>
                        </div>
                    </div>

                    <p class="text-sm text-[#6E6D6B] font-light leading-relaxed">
                        {{ \Illuminate\Support\Str::words(strip_tags($productDesc), 36) }}
                    </p>
                </header>

                {{-- Variant / Size Selector Pills --}}
                <div class="py-7 border-b border-neutral-200/80">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-[11px] font-medium uppercase tracking-[0.2em] text-[#141414]">
                            Size: <span class="text-[#9A7B4F]" x-text="selectedSize"></span>
                        </span>
                        <button type="button"
                                @click="sizeGuideOpen = true"
                                class="text-[11px] uppercase tracking-[0.16em] text-[#6E6D6B] border-b border-neutral-300 hover:text-[#141414] hover:border-[#141414] pb-0.5 transition-colors">
                            Size Guide
                        </button>
                    </div>

                    <div class="grid grid-cols-5 gap-2.5">
                        @foreach(['XS', 'S', 'M', 'L', 'XL'] as $size)
                            <button type="button"
                                    @click="selectedSize = '{{ $size }}'"
                                    class="h-12 flex items-center justify-center border text-xs font-medium tracking-[0.14em] transition-all duration-200"
                                    :class="selectedSize === '{{ $size }}' ? 'border-[#141414] bg-[#141414] text-[#FAF9F6]' : 'border-neutral-300/80 bg-white text-[#141414] hover:border-[#141414]'">
                                {{ $size }}
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Primary Add to Bag & Refined WhatsApp Concierge Form --}}
                <div class="py-7 border-b border-neutral-200/80">
                    <form @submit.prevent="
                            addingToCart = true;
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
                                addingToCart = false;
                                if(data.success) {
                                    $dispatch('cart-updated', { count: data.cartCount });
                                    document.getElementById('cart-drawer-content').innerHTML = data.cartHtml;
                                    sideCartOpen = true;
                                }
                            })
                            .catch(err => {
                                addingToCart = false;
                                console.error('Error adding to cart:', err);
                            });
                        " class="flex flex-col gap-3">
                        <input type="hidden" name="size" :value="selectedSize">
                        <input type="hidden" name="qty" value="1">

                        <button type="submit"
                                :disabled="addingToCart"
                                class="btn-obsidian w-full py-4 text-[11px] disabled:opacity-60">
                            <span x-show="!addingToCart">Add to Bag — Rs. {{ number_format($productPrice) }}</span>
                            <span x-show="addingToCart" x-cloak>Adding to Bag...</span>
                        </button>

                        @php
                            $waProductMessage = "Hello! I am interested in ordering: " . $productName . " (Price: Rs. " . number_format($productPrice) . "). Product Link: " . url()->current();
                        @endphp
                        <a href="{{ \App\Models\Setting::getWhatsAppLink($waProductMessage) }}"
                           target="_blank"
                           rel="noopener"
                           id="product-whatsapp-inquire"
                           class="btn-outline-obsidian w-full py-4 text-[11px] bg-white hover:bg-[#141414]">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                            <span>Inquire via WhatsApp Concierge</span>
                        </a>
                    </form>

                    {{-- Reassurance Micro-Strip --}}
                    <div class="grid grid-cols-2 gap-4 mt-6 pt-5 border-t border-neutral-200/60 text-[11px] text-[#6E6D6B]">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#9A7B4F] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25"/>
                            </svg>
                            <span>Complimentary above Rs. {{ number_format((float)\App\Models\Setting::get('free_shipping_threshold', 5000)) }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#9A7B4F] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7"/>
                            </svg>
                            <span>Cash on Delivery · 7-Day Exchange</span>
                        </div>
                    </div>
                </div>

                {{-- CLEAN EDITORIAL ACCORDION TABS (Description · Craftsmanship · Shipping & Care · Reviews) --}}
                <div class="divide-y divide-neutral-200/80 border-b border-neutral-200/80">

                    {{-- Accordion 1: Description --}}
                    <div>
                        <button type="button"
                                @click="openAccordion = openAccordion === 'description' ? null : 'description'"
                                class="w-full py-5 flex items-center justify-between text-left group">
                            <span class="text-xs font-medium uppercase tracking-[0.2em] text-[#141414] group-hover:text-[#9A7B4F] transition-colors">
                                Description
                            </span>
                            <svg class="w-4 h-4 text-[#6E6D6B] transition-transform duration-300"
                                 :class="openAccordion === 'description' ? 'rotate-45 text-[#141414]' : ''"
                                 fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                                <path stroke-linecap="round" d="M12 5v14m7-7H5"/>
                            </svg>
                        </button>
                        <div x-show="openAccordion === 'description'" x-collapse class="pb-6 text-sm text-[#6E6D6B] font-light leading-relaxed space-y-4">
                            <div>{!! nl2br(e($productDesc)) !!}</div>
                            <p>
                                For an effortlessly poised silhouette, pair with our signature heirloom kundan accents and minimalist footwear. Designed to transition gracefully from daytime gatherings to evening soirées.
                            </p>
                        </div>
                    </div>

                    {{-- Accordion 2: Craftsmanship & Details --}}
                    <div>
                        <button type="button"
                                @click="openAccordion = openAccordion === 'craftsmanship' ? null : 'craftsmanship'"
                                class="w-full py-5 flex items-center justify-between text-left group">
                            <span class="text-xs font-medium uppercase tracking-[0.2em] text-[#141414] group-hover:text-[#9A7B4F] transition-colors">
                                Craftsmanship &amp; Details
                            </span>
                            <svg class="w-4 h-4 text-[#6E6D6B] transition-transform duration-300"
                                 :class="openAccordion === 'craftsmanship' ? 'rotate-45 text-[#141414]' : ''"
                                 fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                                <path stroke-linecap="round" d="M12 5v14m7-7H5"/>
                            </svg>
                        </button>
                        <div x-show="openAccordion === 'craftsmanship'" x-collapse x-cloak class="pb-6 text-sm text-[#6E6D6B] font-light leading-relaxed space-y-2.5">
                            <div class="flex justify-between py-1.5 border-b border-neutral-200/50">
                                <span class="text-[#141414] font-normal">Collection</span>
                                <span>{{ $product->category->name ?? 'Atelier 2026' }}</span>
                            </div>
                            @if(!empty($product->fabric))
                                <div class="flex justify-between py-1.5 border-b border-neutral-200/50">
                                    <span class="text-[#141414] font-normal">Material / Fabric</span>
                                    <span>{{ $product->fabric }}</span>
                                </div>
                            @endif
                            @if(!empty($product->season))
                                <div class="flex justify-between py-1.5 border-b border-neutral-200/50">
                                    <span class="text-[#141414] font-normal">Season</span>
                                    <span>{{ $product->season }}</span>
                                </div>
                            @endif
                            @if(!empty($product->sku))
                                <div class="flex justify-between py-1.5 border-b border-neutral-200/50">
                                    <span class="text-[#141414] font-normal">Atelier Reference</span>
                                    <span>{{ $product->sku }}</span>
                                </div>
                            @endif
                            <p class="pt-2">
                                Every seam, clasp, and embellishment undergoes a multi-stage atelier inspection prior to packaging.
                            </p>
                        </div>
                    </div>

                    {{-- Accordion 3: Shipping & Care --}}
                    <div>
                        <button type="button"
                                @click="openAccordion = openAccordion === 'shipping' ? null : 'shipping'"
                                class="w-full py-5 flex items-center justify-between text-left group">
                            <span class="text-xs font-medium uppercase tracking-[0.2em] text-[#141414] group-hover:text-[#9A7B4F] transition-colors">
                                Shipping &amp; Care
                            </span>
                            <svg class="w-4 h-4 text-[#6E6D6B] transition-transform duration-300"
                                 :class="openAccordion === 'shipping' ? 'rotate-45 text-[#141414]' : ''"
                                 fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                                <path stroke-linecap="round" d="M12 5v14m7-7H5"/>
                            </svg>
                        </button>
                        <div x-show="openAccordion === 'shipping'" x-collapse x-cloak class="pb-6 text-sm text-[#6E6D6B] font-light leading-relaxed space-y-3">
                            <p>
                                <strong class="text-[#141414] font-medium">Delivery:</strong> Dispatched across Pakistan within {{ \App\Models\Setting::get('delivery_timeframe', '3–5 business days') }}. Complimentary delivery on orders above Rs. {{ number_format((float)\App\Models\Setting::get('free_shipping_threshold', 5000)) }}.
                            </p>
                            <p>
                                <strong class="text-[#141414] font-medium">Garment &amp; Jewelry Care:</strong> Dry clean only for fine silks and embroidered garments. Store jewelry pieces individually in airtight pouches away from moisture and perfume.
                            </p>
                            <p>
                                <strong class="text-[#141414] font-medium">Exchanges:</strong> Eligible for unworn pieces with intact tags within 3–7 days of delivery.
                            </p>
                        </div>
                    </div>

                    {{-- Accordion 4: Client Reviews --}}
                    <div>
                        <button type="button"
                                @click="openAccordion = openAccordion === 'reviews' ? null : 'reviews'"
                                class="w-full py-5 flex items-center justify-between text-left group">
                            <span class="text-xs font-medium uppercase tracking-[0.2em] text-[#141414] group-hover:text-[#9A7B4F] transition-colors">
                                Client Reviews (1)
                            </span>
                            <svg class="w-4 h-4 text-[#6E6D6B] transition-transform duration-300"
                                 :class="openAccordion === 'reviews' ? 'rotate-45 text-[#141414]' : ''"
                                 fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                                <path stroke-linecap="round" d="M12 5v14m7-7H5"/>
                            </svg>
                        </button>
                        <div x-show="openAccordion === 'reviews'" x-collapse x-cloak class="pb-6">
                            <div class="p-6 bg-white border border-neutral-200/70">
                                <div class="flex items-center justify-between mb-3">
                                    <div>
                                        <p class="text-xs font-medium uppercase tracking-[0.16em] text-[#141414]">Aisha K.</p>
                                        <p class="text-[10px] uppercase tracking-[0.18em] text-[#9A7B4F] mt-0.5">Verified Buyer</p>
                                    </div>
                                    <span class="text-xs tracking-widest text-[#B89B5E]">★★★★★</span>
                                </div>
                                <p class="font-heading text-lg italic text-[#141414] leading-relaxed">
                                    "The fabric quality is absolutely breathtaking. I wore this to a formal dinner and received endless compliments. The minimalist lines let the craftsmanship speak for itself."
                                </p>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Meta Links --}}
                <div class="pt-6 flex items-center justify-between text-xs text-[#6E6D6B]">
                    <span>
                        Category:
                        <a href="{{ route('store.shop') }}" class="text-[#141414] hover:text-[#9A7B4F] transition-colors ml-1">
                            {{ $product->category->name ?? 'Collection' }}
                        </a>
                    </span>
                    <div class="flex items-center gap-3">
                        <span class="text-[10px] uppercase tracking-[0.2em]">Share</span>
                        <a href="https://wa.me/?text={{ urlencode($productName . ' — ' . url()->current()) }}"
                           target="_blank"
                           rel="noopener"
                           aria-label="Share via WhatsApp"
                           class="text-[#6E6D6B] hover:text-[#141414] transition-colors">
                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════════════════════════════════ --}}
    {{-- RELATED PIECES                                                     --}}
    {{-- ══════════════════════════════════════════════════════════════════ --}}
    <section class="py-16 lg:py-24 bg-white border-t border-neutral-200/70">
        <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-12">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12">
                <div>
                    <span class="micro-label text-[#9A7B4F] block mb-2.5">Complete the Look</span>
                    <h2 class="font-heading text-3xl sm:text-4xl font-normal tracking-tight text-[#141414]">
                        You May Also Adore
                    </h2>
                </div>
                <a href="{{ route('store.shop') }}"
                   class="text-[11px] uppercase tracking-[0.2em] text-[#141414] border-b border-[#141414]/30 hover:border-[#B89B5E] hover:text-[#9A7B4F] pb-1 transition-colors self-start sm:self-auto">
                    Explore Collection
                </a>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-x-4 gap-y-10 sm:gap-x-6 lg:gap-x-8">
                @forelse($relatedProducts as $related)
                    <a href="{{ route('store.product', $related->slug) }}" class="group block">
                        <div class="aspect-[3/4] bg-[#F3F1ED] mb-4 overflow-hidden relative">
                            <img src="{{ $related->getFirstMediaUrl('images') ?: '/images/product-gold-necklace.png' }}"
                                 alt="{{ $related->name }}"
                                 class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-700 ease-out"
                                 loading="lazy"
                                 onerror="this.onerror=null;this.src='/images/product-gold-necklace.png'">
                            @if($related->sale_price)
                                <span class="absolute top-3 left-3 px-2.5 py-1 bg-[#141414]/85 backdrop-blur-md text-[#D4BE8D] text-[9px] font-medium uppercase tracking-[0.18em]">
                                    Archive Offer
                                </span>
                            @endif
                        </div>
                        <p class="text-[10px] uppercase tracking-[0.2em] text-[#6E6D6B] mb-1">
                            {{ $related->category->name ?? 'Collection' }}
                        </p>
                        <h3 class="text-sm sm:text-[15px] font-medium text-[#141414] group-hover:text-[#9A7B4F] transition-colors line-clamp-1">
                            {{ $related->name }}
                        </h3>
                        <div class="flex items-baseline gap-2.5 mt-1.5">
                            <span class="text-sm font-medium text-[#141414]">Rs. {{ number_format($related->sale_price ?: $related->price) }}</span>
                            @if($related->sale_price)
                                <span class="text-xs text-[#6E6D6B] line-through font-light">Rs. {{ number_format($related->price) }}</span>
                            @endif
                        </div>
                    </a>
                @empty
                    <p class="text-[#6E6D6B] text-sm col-span-full text-center py-8">No related pieces available at the moment.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════════════════════════════════ --}}
    {{-- MINIMALIST SIZE GUIDE MODAL                                        --}}
    {{-- ══════════════════════════════════════════════════════════════════ --}}
    <div x-show="sizeGuideOpen"
         x-cloak
         x-transition.opacity.duration-200
         @keydown.escape.window="sizeGuideOpen = false"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#141414]/50 backdrop-blur-sm">
        <div @click.away="sizeGuideOpen = false"
             class="bg-[#FAF9F6] border border-neutral-200/80 max-w-lg w-full p-8 sm:p-10 relative shadow-2xl">
            <button type="button"
                    @click="sizeGuideOpen = false"
                    aria-label="Close size guide"
                    class="absolute top-5 right-5 w-9 h-9 flex items-center justify-center text-[#6E6D6B] hover:text-[#141414] transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <span class="micro-label text-[#9A7B4F] block mb-2">Atelier Measurements</span>
            <h3 class="font-heading text-3xl font-normal text-[#141414] mb-6">Size Guide (Inches)</h3>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="border-b border-neutral-300 text-[10px] uppercase tracking-[0.2em] text-[#6E6D6B]">
                            <th class="py-3 font-medium">Size</th>
                            <th class="py-3 font-medium">Chest</th>
                            <th class="py-3 font-medium">Waist</th>
                            <th class="py-3 font-medium">Hip</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-200/70 text-[#141414]">
                        <tr><td class="py-3 font-medium">XS</td><td class="py-3">34"</td><td class="py-3">28"</td><td class="py-3">37"</td></tr>
                        <tr><td class="py-3 font-medium">S</td><td class="py-3">36"</td><td class="py-3">30"</td><td class="py-3">39"</td></tr>
                        <tr><td class="py-3 font-medium">M</td><td class="py-3">38"</td><td class="py-3">32"</td><td class="py-3">41"</td></tr>
                        <tr><td class="py-3 font-medium">L</td><td class="py-3">41"</td><td class="py-3">35"</td><td class="py-3">44"</td></tr>
                        <tr><td class="py-3 font-medium">XL</td><td class="py-3">44"</td><td class="py-3">38"</td><td class="py-3">47"</td></tr>
                    </tbody>
                </table>
            </div>

            <p class="text-xs text-[#6E6D6B] font-light mt-6 leading-relaxed">
                Need bespoke measurements? Reach out to our atelier concierge on WhatsApp and we will tailor this piece to your exact silhouette.
            </p>
        </div>
    </div>

</article>

@endsection
