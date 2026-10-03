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
            $realCart = session('cart', []);
            $subtotal = 0;
        @endphp

        @forelse($realCart as $id => $item)
            @php $subtotal += $item['price'] * $item['quantity']; @endphp
            <div class="flex gap-4 group">
                {{-- Product Image --}}
                <div class="w-20 h-24 flex-shrink-0 rounded-xl overflow-hidden bg-gray-50 border border-gray-100 relative">
                    <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                </div>

                {{-- Product Details --}}
                <div class="flex-1 flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-start gap-2">
                            <h3 class="font-semibold text-sm text-gray-900 leading-tight line-clamp-2">{{ $item['name'] }}</h3>
                            <form action="{{ route('store.cart.remove') }}" method="POST" class="flex-shrink-0">
                                @csrf
                                <input type="hidden" name="id" value="{{ $id }}">
                                <button type="submit" class="text-gray-400 hover:text-red-500 transition-colors" title="Remove">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">
                            @if($item['size']) Size: {{ $item['size'] }} @endif
                            @if($item['size'] && $item['color']) | @endif
                            @if($item['color']) Color: {{ $item['color'] }} @endif
                        </p>
                    </div>

                    <div class="flex justify-between items-end mt-3">
                        {{-- Quantity Controls --}}
                        <form action="{{ route('store.cart.update') }}" method="POST" class="flex items-center gap-2 border border-gray-200 rounded-lg px-1 py-0.5">
                            @csrf
                            <input type="hidden" name="id" value="{{ $id }}">
                            <button type="button" onclick="this.nextElementSibling.stepDown(); this.form.submit()" class="w-5 h-5 flex items-center justify-center text-gray-400 hover:text-emerald-700 hover:bg-gray-50 transition-colors rounded">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4"/></svg>
                            </button>
                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="10" onchange="this.form.submit()" class="text-xs font-bold text-gray-800 w-6 text-center bg-transparent border-none p-0 focus:ring-0 appearance-none pointer-events-none">
                            <button type="button" onclick="this.previousElementSibling.stepUp(); this.form.submit()" class="w-5 h-5 flex items-center justify-center text-gray-400 hover:text-emerald-700 hover:bg-gray-50 transition-colors rounded">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                            </button>
                        </form>
                        <p class="font-bold text-sm" style="color: var(--c-emerald);">Rs. {{ number_format($item['price'] * $item['quantity']) }}</p>
                    </div>
                </div>
            </div>
        @empty
            <div class="flex flex-col items-center justify-center h-full text-center text-gray-400 space-y-3 pt-10">
                <svg class="w-12 h-12 opacity-50" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                <p>Your cart is empty.</p>
                <button @click="sideCartOpen = false" class="text-sm font-semibold text-emerald-700 underline underline-offset-2">Continue Shopping</button>
            </div>
        @endforelse
    </div>

    {{-- Footer (Summary & Checkout) --}}
    @if(count($realCart) > 0)
    <div class="p-6 border-t border-gray-100" style="background: var(--c-offwhite);">
        <div class="flex justify-between text-sm mb-3">
            <span class="text-gray-500">Subtotal</span>
            <span class="font-bold text-gray-900">Rs. {{ number_format($subtotal) }}</span>
        </div>
        <div class="flex justify-between text-sm mb-5">
            <span class="text-gray-500">Shipping</span>
            @if($subtotal > 5000)
                <span class="font-semibold text-emerald-600">Free</span>
            @else
                <span class="font-semibold text-gray-900">Rs. 250</span>
            @endif
        </div>
        
        <div class="border-t border-gray-200 pt-4 mb-6">
            <div class="flex justify-between items-end">
                <span class="font-bold text-gray-900">Total</span>
                <span class="font-heading font-bold text-2xl" style="color: var(--c-emerald);">Rs. {{ number_format($subtotal + ($subtotal > 5000 ? 0 : 250)) }}</span>
            </div>
            <p class="text-[11px] text-gray-400 mt-1 text-right">Taxes included</p>
        </div>

        <div class="space-y-3">
            <a href="{{ route('store.checkout') }}" class="btn-gold w-full block py-4 rounded-xl text-center text-sm font-bold uppercase tracking-wider shadow-lg transition-all hover:scale-[1.02]">
                Proceed to Checkout
            </a>
            <a href="{{ route('store.cart') }}" class="w-full block py-3.5 rounded-xl text-center text-sm font-bold uppercase tracking-wider text-emerald-800 border-2 transition-all hover:bg-emerald-50" style="border-color: var(--c-emerald-lt);">
                View Full Cart
            </a>
        </div>
    </div>
    @endif
</div>
