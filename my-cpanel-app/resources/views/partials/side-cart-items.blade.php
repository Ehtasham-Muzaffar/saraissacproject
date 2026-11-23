@php
    $realCart = session('cart', []);
    $subtotal = 0;
    foreach ($realCart as $cItem) {
        $subtotal += $cItem['price'] * $cItem['quantity'];
    }
    $freeShipEnabled = \App\Models\Setting::get('free_shipping_enabled', '1') == '1';
    $freeShipThreshold = (float)\App\Models\Setting::get('free_shipping_threshold', 5000);
    $isFreeShip = $freeShipEnabled && ($subtotal >= $freeShipThreshold);
    $shipCost = $isFreeShip ? 0 : (float)\App\Models\Setting::get('shipping_cost', 250);
    $freeShipProgress = $freeShipThreshold > 0 ? min(100, round(($subtotal / $freeShipThreshold) * 100)) : 100;
@endphp

@if($freeShipEnabled && count($realCart) > 0)
    <div class="px-7 py-3.5 bg-[#F3F1ED] border-b border-neutral-200/70">
        @if($isFreeShip)
            <p class="text-[11px] uppercase tracking-[0.16em] text-[#141414] mb-2">
                Complimentary Delivery Unlocked
            </p>
        @else
            <p class="text-[11px] text-[#6E6D6B] mb-2">
                Add <span class="text-[#141414] font-medium">Rs. {{ number_format($freeShipThreshold - $subtotal) }}</span> more for complimentary delivery
            </p>
        @endif
        <div class="w-full h-[2px] bg-neutral-300/70 overflow-hidden">
            <div class="h-full bg-[#B89B5E] transition-all duration-500" style="width: {{ $freeShipProgress }}%;"></div>
        </div>
    </div>
@endif

{{-- Body (Cart Items) --}}
<div class="flex-1 overflow-y-auto px-7 py-6 divide-y divide-neutral-200/70">
    @forelse($realCart as $id => $item)
        <div class="flex gap-4 py-5 first:pt-0 last:pb-0 group">
            {{-- Product Image --}}
            <div class="w-20 aspect-[3/4] flex-shrink-0 overflow-hidden bg-[#F3F1ED] border border-neutral-200/60">
                <img src="{{ $item['image'] }}"
                     alt="{{ $item['name'] }}"
                     class="w-full h-full object-cover"
                     onerror="this.onerror=null;this.src='/images/product-gold-necklace.png'">
            </div>

            {{-- Product Details --}}
            <div class="flex-1 flex flex-col justify-between min-w-0">
                <div>
                    <div class="flex justify-between items-start gap-3">
                        <h3 class="font-medium text-sm text-[#141414] leading-snug line-clamp-2">{{ $item['name'] }}</h3>
                        <form @submit.prevent="updateCart($event.target)" action="{{ route('store.cart.remove') }}" method="POST" class="flex-shrink-0">
                            @csrf
                            <input type="hidden" name="id" value="{{ $id }}">
                            <button type="submit"
                                    class="text-[#6E6D6B] hover:text-[#141414] transition-colors p-0.5"
                                    title="Remove item"
                                    aria-label="Remove item">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                    @if($item['size'] || $item['color'])
                        <p class="text-[11px] uppercase tracking-[0.14em] text-[#6E6D6B] mt-1.5">
                            @if($item['size']) Size {{ $item['size'] }} @endif
                            @if($item['size'] && $item['color']) · @endif
                            @if($item['color']) {{ $item['color'] }} @endif
                        </p>
                    @endif
                </div>

                <div class="flex justify-between items-center mt-4">
                    {{-- Quantity Stepper --}}
                    <form @submit.prevent="updateCart($event.target)" action="{{ route('store.cart.update') }}" method="POST" class="inline-flex items-center border border-neutral-300/80 bg-white">
                        @csrf
                        <input type="hidden" name="id" value="{{ $id }}">
                        <button type="button"
                                onclick="this.nextElementSibling.stepDown(); this.form.dispatchEvent(new Event('submit', {cancelable: true, bubbles: true}))"
                                class="w-7 h-7 flex items-center justify-center text-[#6E6D6B] hover:text-[#141414] transition-colors"
                                aria-label="Decrease quantity">
                            <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" d="M5 12h14"/></svg>
                        </button>
                        <input type="number"
                               name="quantity"
                               value="{{ $item['quantity'] }}"
                               min="1"
                               max="10"
                               onchange="this.form.dispatchEvent(new Event('submit', {cancelable: true, bubbles: true}))"
                               class="text-xs font-medium text-[#141414] w-7 text-center bg-transparent border-none p-0 focus:ring-0 appearance-none pointer-events-none">
                        <button type="button"
                                onclick="this.previousElementSibling.stepUp(); this.form.dispatchEvent(new Event('submit', {cancelable: true, bubbles: true}))"
                                class="w-7 h-7 flex items-center justify-center text-[#6E6D6B] hover:text-[#141414] transition-colors"
                                aria-label="Increase quantity">
                            <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14m7-7H5"/></svg>
                        </button>
                    </form>

                    <p class="text-sm font-medium text-[#141414]">
                        Rs. {{ number_format($item['price'] * $item['quantity']) }}
                    </p>
                </div>
            </div>
        </div>
    @empty
        <div class="flex flex-col items-center justify-center h-full text-center py-16">
            <svg class="w-10 h-10 text-[#6E6D6B]/40 mb-5" fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.5 7.5h11l1 12.5H5.5l1-12.5z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 7.5V6a3 3 0 016 0v1.5"/>
            </svg>
            <p class="font-heading text-2xl font-medium text-[#141414] mb-2">Your Bag is Empty</p>
            <p class="text-xs text-[#6E6D6B] mb-7 max-w-[220px] leading-relaxed">
                Explore our 2026 couture ensembles and handcrafted fine jewelry.
            </p>
            <button @click="sideCartOpen = false" class="btn-outline-obsidian px-7 py-3 text-[11px]">
                Continue Exploring
            </button>
        </div>
    @endforelse
</div>

{{-- Footer (Summary & Checkout) --}}
@if(count($realCart) > 0)
    <div class="px-7 py-6 border-t border-neutral-200/80 bg-white">
        <div class="space-y-2.5 text-sm mb-5">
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

        <div class="border-t border-neutral-200/70 pt-4 mb-6 flex justify-between items-baseline">
            <span class="text-xs uppercase tracking-[0.2em] text-[#6E6D6B]">Estimated Total</span>
            <span class="font-heading text-2xl font-medium text-[#141414]">Rs. {{ number_format($subtotal + $shipCost) }}</span>
        </div>

        <div class="space-y-2.5">
            <a href="{{ route('store.checkout') }}" class="btn-obsidian w-full py-4 text-[11px]">
                Proceed to Checkout
            </a>
            <a href="{{ route('store.cart') }}" class="btn-outline-obsidian w-full py-3.5 text-[11px]">
                View Full Bag
            </a>
        </div>
    </div>
@endif
