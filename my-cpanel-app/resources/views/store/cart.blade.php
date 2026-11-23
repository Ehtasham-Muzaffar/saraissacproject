@extends('layouts.store')

@section('title', 'Shopping Bag — Sara & Issac')

@section('content')

{{-- EDITORIAL PAGE HEADER --}}
<section class="bg-[#F3F1ED] border-b border-neutral-200/80 py-14 lg:py-20">
    <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-12">
        <nav class="flex items-center gap-2 text-[10px] uppercase tracking-[0.22em] text-[#6E6D6B] mb-4" aria-label="Breadcrumb">
            <a href="{{ route('store.home') }}" class="hover:text-[#141414] transition-colors">Home</a>
            <span>/</span>
            <span class="text-[#141414]">Shopping Bag</span>
        </nav>
        <h1 class="font-heading text-4xl sm:text-5xl font-normal tracking-tight text-[#141414]">
            Shopping Bag
        </h1>
        <p class="text-sm text-[#6E6D6B] font-light mt-2">
            Review your curated pieces before proceeding to checkout.
        </p>
    </div>
</section>

<section class="py-14 lg:py-24 bg-[#FAF9F6] min-h-[55vh]">
    <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-12">

        @if(empty($cart))
            <div class="max-w-lg mx-auto bg-white border border-neutral-200/80 p-12 sm:p-16 text-center">
                <svg class="w-10 h-10 text-[#6E6D6B]/40 mx-auto mb-6" fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.5 7.5h11l1 12.5H5.5l1-12.5z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 7.5V6a3 3 0 016 0v1.5"/>
                </svg>
                <h2 class="font-heading text-3xl font-normal text-[#141414] mb-3">Your Bag is Empty</h2>
                <p class="text-sm text-[#6E6D6B] font-light leading-relaxed mb-9">
                    Explore our 2026 collection of luxury Pakistani pret and handcrafted heirloom jewelry.
                </p>
                <a href="{{ route('store.shop') }}" class="btn-obsidian px-10 py-4 text-[11px]">
                    Explore Collections
                </a>
            </div>
        @else
            @php
                $subtotal = 0;
                foreach ($cart as $cItem) {
                    $subtotal += $cItem['price'] * $cItem['quantity'];
                }
                $freeShipEnabled = \App\Models\Setting::get('free_shipping_enabled', '1') == '1';
                $freeShipThreshold = (float)\App\Models\Setting::get('free_shipping_threshold', 5000);
                $isFreeShip = $freeShipEnabled && ($subtotal >= $freeShipThreshold);
                $shipCost = $isFreeShip ? 0 : (float)\App\Models\Setting::get('shipping_cost', 250);
                $freeShipProgress = $freeShipThreshold > 0 ? min(100, round(($subtotal / $freeShipThreshold) * 100)) : 100;
            @endphp

            <div class="flex flex-col lg:flex-row gap-10 lg:gap-16 items-start">

                {{-- LEFT: CART ITEMS --}}
                <div class="w-full lg:flex-1">

                    {{-- Complimentary Delivery Progress --}}
                    @if($freeShipEnabled)
                        <div class="bg-white border border-neutral-200/80 p-5 mb-6">
                            <div class="flex items-center justify-between text-xs mb-2.5">
                                @if($isFreeShip)
                                    <span class="uppercase tracking-[0.18em] text-[#141414] font-medium">Complimentary Delivery Unlocked</span>
                                    <span class="text-[#9A7B4F]">100%</span>
                                @else
                                    <span class="text-[#6E6D6B]">Add <strong class="text-[#141414] font-medium">Rs. {{ number_format($freeShipThreshold - $subtotal) }}</strong> more for complimentary delivery across Pakistan</span>
                                    <span class="text-[#6E6D6B]">{{ $freeShipProgress }}%</span>
                                @endif
                            </div>
                            <div class="w-full h-[2px] bg-neutral-200 overflow-hidden">
                                <div class="h-full bg-[#B89B5E] transition-all duration-500" style="width: {{ $freeShipProgress }}%;"></div>
                            </div>
                        </div>
                    @endif

                    <div class="bg-white border border-neutral-200/80 divide-y divide-neutral-200/70">
                        @foreach($cart as $id => $item)
                            <div class="flex gap-5 sm:gap-7 p-5 sm:p-7 group">

                                {{-- 3:4 Image --}}
                                <div class="w-24 sm:w-28 aspect-[3/4] bg-[#F3F1ED] overflow-hidden flex-shrink-0 border border-neutral-200/60">
                                    <img src="{{ $item['image'] }}"
                                         alt="{{ $item['name'] }}"
                                         class="w-full h-full object-cover object-top"
                                         onerror="this.onerror=null;this.src='/images/product-gold-necklace.png'">
                                </div>

                                {{-- Details --}}
                                <div class="flex-1 flex flex-col justify-between min-w-0">
                                    <div>
                                        <div class="flex justify-between items-start gap-4">
                                            <h3 class="font-heading text-xl sm:text-2xl font-normal text-[#141414] leading-snug line-clamp-2">
                                                {{ $item['name'] }}
                                            </h3>
                                            <form action="{{ route('store.cart.remove') }}" method="POST" class="flex-shrink-0">
                                                @csrf
                                                <input type="hidden" name="id" value="{{ $id }}">
                                                <button type="submit"
                                                        class="text-[#6E6D6B] hover:text-[#141414] transition-colors p-1"
                                                        title="Remove Item"
                                                        aria-label="Remove item">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>

                                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-[11px] uppercase tracking-[0.16em] text-[#6E6D6B] mt-2">
                                            @if($item['size'])
                                                <span>Size: <strong class="text-[#141414] font-medium">{{ $item['size'] }}</strong></span>
                                            @endif
                                            @if($item['color'])
                                                <span>Color: <strong class="text-[#141414] font-medium">{{ $item['color'] }}</strong></span>
                                            @endif
                                            <span>Unit: Rs. {{ number_format($item['price']) }}</span>
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-between mt-6 pt-4 border-t border-neutral-100">
                                        {{-- Quantity Stepper --}}
                                        <form action="{{ route('store.cart.update') }}" method="POST" class="inline-flex items-center border border-neutral-300/80 bg-[#FAF9F6]">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $id }}">
                                            <button type="button"
                                                    onclick="this.nextElementSibling.stepDown(); this.form.submit()"
                                                    class="w-9 h-9 flex items-center justify-center text-[#6E6D6B] hover:text-[#141414] transition-colors"
                                                    aria-label="Decrease quantity">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M5 12h14"/></svg>
                                            </button>
                                            <input type="number"
                                                   name="quantity"
                                                   value="{{ $item['quantity'] }}"
                                                   min="1"
                                                   max="10"
                                                   onchange="this.form.submit()"
                                                   class="w-9 text-center font-medium text-xs bg-transparent border-none p-0 focus:ring-0 text-[#141414] pointer-events-none appearance-none">
                                            <button type="button"
                                                    onclick="this.previousElementSibling.stepUp(); this.form.submit()"
                                                    class="w-9 h-9 flex items-center justify-center text-[#6E6D6B] hover:text-[#141414] transition-colors"
                                                    aria-label="Increase quantity">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14m7-7H5"/></svg>
                                            </button>
                                        </form>

                                        <p class="font-medium text-base text-[#141414]">
                                            Rs. {{ number_format($item['price'] * $item['quantity']) }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- RIGHT: STICKY ORDER SUMMARY --}}
                <div class="w-full lg:w-[400px] flex-shrink-0 lg:sticky lg:top-28">
                    <div class="bg-white border border-neutral-200/80 p-7 sm:p-9">
                        <span class="micro-label text-[#9A7B4F] block mb-2">Atelier Summary</span>
                        <h3 class="font-heading text-3xl font-normal text-[#141414] pb-5 mb-6 border-b border-neutral-200/80">
                            Order Summary
                        </h3>

                        <div class="space-y-4 mb-6 text-sm">
                            <div class="flex justify-between">
                                <span class="text-[#6E6D6B]">Subtotal</span>
                                <span class="font-medium text-[#141414]">Rs. {{ number_format($subtotal) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-[#6E6D6B]">Shipping</span>
                                @if($isFreeShip)
                                    <span class="text-xs uppercase tracking-[0.16em] font-medium text-[#9A7B4F]">Complimentary</span>
                                @else
                                    <span class="font-medium text-[#141414]">Rs. {{ number_format($shipCost) }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="border-t border-neutral-200/80 pt-5 mb-8">
                            <div class="flex justify-between items-baseline mb-1.5">
                                <span class="text-xs uppercase tracking-[0.2em] text-[#6E6D6B]">Estimated Total</span>
                                <span class="font-heading text-3xl font-medium text-[#141414]">Rs. {{ number_format($subtotal + $shipCost) }}</span>
                            </div>
                            @if($isFreeShip)
                                <p class="text-[11px] text-[#9A7B4F] text-right">Complimentary Delivery Across Pakistan</p>
                            @elseif($freeShipEnabled)
                                <p class="text-[11px] text-[#6E6D6B] text-right">Add Rs. {{ number_format($freeShipThreshold - $subtotal) }} more for complimentary shipping</p>
                            @endif
                        </div>

                        <div class="space-y-3">
                            <a href="{{ route('store.checkout') }}" class="btn-obsidian w-full py-4 text-[11px]">
                                Proceed to Checkout
                            </a>
                            <a href="{{ route('store.shop') }}" class="btn-outline-obsidian w-full py-3.5 text-[11px]">
                                Continue Shopping
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        @endif

    </div>
</section>

@endsection
