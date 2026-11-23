<x-store-layout>
    <x-slot name="title">My Orders — {{ \App\Models\Setting::get('site_title', 'Sara & Issac') }}</x-slot>
    <div class="min-h-[65vh] flex items-center justify-center py-20 bg-[#FAF9F6]">
        <div class="text-center px-6 max-w-md bg-white border border-neutral-200/80 p-12">
            <span class="micro-label text-[#9A7B4F] block mb-3">Client Portal</span>
            <h1 class="font-heading text-3xl sm:text-4xl font-normal text-[#141414] mb-3">Order Tracking</h1>
            <p class="text-[#6E6D6B] text-sm font-light leading-relaxed mb-8">
                Our self-service order archive is currently being refined. For live order status, connect directly with our WhatsApp concierge.
            </p>
            <div class="flex flex-col gap-3">
                <a href="{{ \App\Models\Setting::getWhatsAppLink('Hello! I would like to check the status of my order.') }}"
                   target="_blank" rel="noopener"
                   class="btn-obsidian w-full py-3.5 text-[11px]">
                    Track via Concierge
                </a>
                <a href="{{ route('store.home') }}" class="btn-outline-obsidian w-full py-3.5 text-[11px]">
                    Return Home
                </a>
            </div>
        </div>
    </div>
</x-store-layout>
