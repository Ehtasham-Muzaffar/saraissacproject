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

    <div id="cart-drawer-content" class="flex flex-col flex-1 overflow-hidden">
        @include('partials.side-cart-items')
    </div>
</div>
