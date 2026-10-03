{{-- ═══════════════════════════════════════════════════════════════════════ --}}
{{-- SIDE CART SLIDE-OUT                                                --}}
{{-- ═══════════════════════════════════════════════════════════════════════ --}}

{{-- Overlay --}}
<div x-show="sideCartOpen"
     x-cloak
     x-transition.opacity.duration.300ms
     class="fixed inset-0 z-50 bg-gray-900/40 backdrop-blur-sm"
     @click="sideCartOpen = false"></div>

{{-- Slide-out panel --}}
<div x-show="sideCartOpen"
     x-cloak
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="translate-x-full"
     x-transition:enter-end="translate-x-0"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="translate-x-0"
     x-transition:leave-end="translate-x-full"
     class="fixed inset-y-0 right-0 z-50 w-full max-w-sm sm:max-w-md bg-white shadow-2xl flex flex-col h-full border-l border-gray-100"
     @keydown.escape.window="sideCartOpen = false">

    {{-- Header --}}
    <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between" style="background: var(--c-offwhite);">
        <div class="flex items-center gap-3">
            <span class="w-10 h-10 rounded-full flex items-center justify-center text-xl shadow-sm" style="background: var(--c-emerald-lt);">🛍️</span>
            <div>
                <h2 class="font-heading text-xl font-bold text-gray-900 leading-tight">Your Cart</h2>
                <p class="text-xs text-gray-500 font-medium"><span x-text="cartCount"></span> items selected</p>
            </div>
        </div>
        <button @click="sideCartOpen = false" class="w-8 h-8 flex items-center justify-center rounded-full text-gray-400 hover:text-emerald-700 hover:bg-emerald-50 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- Body (Cart Items) --}}
    <div class="flex-1 overflow-y-auto p-6 space-y-6">
        @php
            $dummyCartItems = [
                [
                    'name' => 'Kundan Emerald Choker Set',
                    'price' => '24,800',
                    'qty' => 1,
                    'image' => '/images/product-gold-necklace.png',
                    'options' => 'Gold Plated'
                ],
                [
                    'name' => 'Emerald Green Silk Suit',
                    'price' => '16,500',
                    'qty' => 1,
                    'image' => '/images/product-silk-suit.png',
                    'options' => 'Size: Medium'
                ]
            ];
            $subtotal = 41300;
        @endphp

        @foreach($dummyCartItems as $item)
            <div class="flex gap-4 group">
                {{-- Product Image --}}
                <div class="w-20 h-24 flex-shrink-0 rounded-xl overflow-hidden bg-gray-50 border border-gray-100 relative">
                    <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                </div>

                {{-- Product Details --}}
                <div class="flex-1 flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-start gap-2">
                            <h3 class="font-semibold text-sm text-gray-900 leading-tight">{{ $item['name'] }}</h3>
                            <button class="text-gray-400 hover:text-red-500 transition-colors flex-shrink-0" title="Remove">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">{{ $item['options'] }}</p>
                    </div>

                    <div class="flex justify-between items-end mt-3">
                        {{-- Quantity Controls --}}
                        <div class="flex items-center gap-3 border border-gray-200 rounded-lg px-2 py-1">
                            <button class="w-5 h-5 flex items-center justify-center text-gray-400 hover:text-emerald-700 transition-colors rounded">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4"/></svg>
                            </button>
                            <span class="text-xs font-bold text-gray-800 w-4 text-center">{{ $item['qty'] }}</span>
                            <button class="w-5 h-5 flex items-center justify-center text-gray-400 hover:text-emerald-700 transition-colors rounded">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                            </button>
                        </div>
                        <p class="font-bold text-sm" style="color: var(--c-emerald);">Rs. {{ $item['price'] }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Footer (Summary & Checkout) --}}
    <div class="p-6 border-t border-gray-100" style="background: var(--c-offwhite);">
        <div class="flex justify-between text-sm mb-3">
            <span class="text-gray-500">Subtotal</span>
            <span class="font-bold text-gray-900">Rs. {{ number_format($subtotal) }}</span>
        </div>
        <div class="flex justify-between text-sm mb-5">
            <span class="text-gray-500">Shipping</span>
            <span class="font-semibold text-emerald-600">Free</span>
        </div>
        
        <div class="border-t border-gray-200 pt-4 mb-6">
            <div class="flex justify-between items-center">
                <span class="font-bold text-gray-900">Total</span>
                <span class="font-heading font-bold text-2xl" style="color: var(--c-emerald);">Rs. {{ number_format($subtotal) }}</span>
            </div>
            <p class="text-[11px] text-gray-400 mt-1 text-right">Taxes included</p>
        </div>

        <div class="space-y-3">
            <a href="{{ route('store.cart') }}" class="w-full py-3.5 rounded-xl text-center text-sm font-bold uppercase tracking-wider text-emerald-800 border-2 transition-all block hover:bg-emerald-50" style="border-color: var(--c-emerald-lt);">
                View Full Cart
            </a>
            <a href="https://wa.me/923001234567?text=Hello!%20I%20would%20like%20to%20checkout%20my%20cart%20(Total:%20Rs.%20{{ number_format($subtotal) }})."
               target="_blank"
               class="btn-gold w-full py-4 rounded-xl text-center text-sm font-bold uppercase tracking-wider shadow-lg flex items-center justify-center gap-2 transition-all hover:scale-[1.02]">
                <svg class="w-5 h-5 fill-emerald-900" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                Checkout via WhatsApp
            </a>
        </div>
    </div>
</div>
