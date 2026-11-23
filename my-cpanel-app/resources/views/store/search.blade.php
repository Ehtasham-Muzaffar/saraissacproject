<x-store-layout>
    <x-slot name="title">Search — {{ \App\Models\Setting::get('site_title', 'Sara & Issac') }}</x-slot>
    <div class="min-h-[65vh] flex items-center justify-center py-20 bg-[#FAF9F6]">
        <div class="text-center px-6 max-w-xl w-full bg-white border border-neutral-200/80 p-10 sm:p-14">
            <span class="micro-label text-[#9A7B4F] block mb-3">Atelier Archive</span>
            <h1 class="font-heading text-4xl font-normal text-[#141414] mb-6">Search the Collection</h1>
            <form action="{{ route('store.shop') }}" method="GET" class="flex items-center border-b border-[#141414]/30 focus-within:border-[#141414] pb-3 mb-8">
                <input type="text" name="q" placeholder="Search silk formals, kundan jewelry..." required
                       class="flex-1 bg-transparent border-0 p-0 text-base font-heading text-[#141414] placeholder-[#6E6D6B]/60 focus:ring-0 focus:outline-none">
                <button type="submit" class="text-[11px] uppercase tracking-[0.2em] font-medium text-[#141414] hover:text-[#9A7B4F] pl-4">
                    Search
                </button>
            </form>
            <a href="{{ route('store.shop') }}" class="btn-outline-obsidian px-8 py-3.5 text-[11px]">
                Browse All Collections
            </a>
        </div>
    </div>
</x-store-layout>
