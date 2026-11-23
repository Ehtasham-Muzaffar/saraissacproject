{{-- ═══════════════════════════════════════════════════════════════════ --}}
{{-- SLIDE-OVER SHOPPING BAG DRAWER                                     --}}
{{-- ═══════════════════════════════════════════════════════════════════ --}}

{{-- Backdrop --}}
<div x-show="sideCartOpen"
     x-cloak
     x-transition.opacity.duration-300
     class="fixed inset-0 z-50 bg-[#141414]/45 backdrop-blur-sm"
     @click="sideCartOpen = false"></div>

{{-- Slide-over Panel --}}
<div x-show="sideCartOpen"
     x-cloak
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="translate-x-full"
     x-transition:enter-end="translate-x-0"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="translate-x-0"
     x-transition:leave-end="translate-x-full"
     class="fixed inset-y-0 right-0 z-50 w-full max-w-sm sm:max-w-md bg-[#FAF9F6] shadow-2xl flex flex-col h-full border-l border-neutral-200/80"
     @keydown.escape.window="sideCartOpen = false"
     role="dialog"
     aria-modal="true"
     aria-label="Shopping Bag">

    {{-- Drawer Header --}}
    <div class="px-7 py-6 border-b border-neutral-200/70 flex items-center justify-between bg-[#FAF9F6]">
        <div>
            <span class="text-[10px] uppercase tracking-[0.24em] text-[#9A7B4F] block mb-1">Your Selection</span>
            <h2 class="font-heading text-2xl font-medium tracking-tight text-[#141414] leading-none">
                Shopping Bag <span class="text-base text-[#6E6D6B] font-light">(<span x-text="cartCount"></span>)</span>
            </h2>
        </div>
        <button @click="sideCartOpen = false"
                aria-label="Close shopping bag"
                class="w-9 h-9 flex items-center justify-center text-[#6E6D6B] hover:text-[#141414] transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <div id="cart-drawer-content" class="flex flex-col flex-1 overflow-hidden">
        @include('partials.side-cart-items')
    </div>
</div>
