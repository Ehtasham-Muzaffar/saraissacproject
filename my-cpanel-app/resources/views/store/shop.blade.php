<x-store-layout>
    <x-slot name="title">
        {{ $activeCategory ?? 'All Collections' }} — Sara & Issac
    </x-slot>

    {{-- Page Header --}}
    <section class="bg-[#FAFAFA] pt-20 pb-12 md:pt-28 md:pb-16 border-b border-neutral-200/50">
        <div class="max-w-7xl mx-auto px-6 lg:px-12 text-center space-y-3">
            <span class="text-[10px] uppercase tracking-[0.35em] font-semibold text-neutral-400">Atelier Gallery</span>
            <h1 class="text-3xl sm:text-5xl font-light tracking-tight text-neutral-950">
                {{ $activeCategory ?? 'All Collections' }}
            </h1>
            <p class="text-neutral-500 text-xs md:text-sm font-light max-w-xl mx-auto">
                Explore our curated selection of bespoke Pakistani pret garments and handcrafted fine jewelry.
            </p>
        </div>
    </section>

    {{-- Shop Filters & Grid --}}
    <section class="py-16 md:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">
            
            {{-- Filter Bar --}}
            <div class="flex flex-col sm:flex-row justify-between items-center mb-12 gap-6 pb-6 border-b border-neutral-100">
                <div class="flex items-center gap-8 overflow-x-auto w-full sm:w-auto text-xs uppercase tracking-[0.2em]">
                    <a href="{{ route('store.shop') }}" class="pb-1 transition-colors {{ !$activeCategory ? 'font-semibold text-neutral-950 border-b border-neutral-950' : 'text-neutral-500 hover:text-neutral-950' }}">All Works</a>
                    <a href="{{ route('store.shop', ['category' => 'clothes']) }}" class="pb-1 transition-colors {{ $activeCategory == 'Clothes' ? 'font-semibold text-neutral-950 border-b border-neutral-950' : 'text-neutral-500 hover:text-neutral-950' }}">Apparel Pret</a>
                    <a href="{{ route('store.shop', ['category' => 'jewelry']) }}" class="pb-1 transition-colors {{ $activeCategory == 'Jewelry' ? 'font-semibold text-neutral-950 border-b border-neutral-950' : 'text-neutral-500 hover:text-neutral-950' }}">Fine Jewelry</a>
                </div>
                <div class="text-[11px] uppercase tracking-wider text-neutral-400 w-full sm:w-auto text-right font-light">
                    Showing {{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }} of {{ $products->total() }} pieces
                </div>
            </div>

            {{-- Product Grid --}}
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 lg:gap-8">
                @forelse($products as $product)
                    <div class="group">
                        <a href="{{ route('store.product', $product->slug) }}" class="block">
                            <div class="aspect-[3/4] bg-neutral-100 overflow-hidden relative mb-4">
                                @if($product->getFirstMediaUrl('images'))
                                    <img src="{{ $product->getFirstMediaUrl('images') }}"
                                         alt="{{ $product->name }}"
                                         class="w-full h-full object-cover img-zoom"
                                         loading="lazy">
                                @else
                                    <div class="w-full h-full bg-neutral-100 flex items-center justify-center text-neutral-400 text-xs tracking-widest uppercase font-light">No Image</div>
                                @endif

                                {{-- Action Overlay --}}
                                <div class="absolute bottom-4 left-4 right-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    <span class="w-full block bg-white/95 text-neutral-950 text-[10px] uppercase tracking-[0.2em] font-semibold text-center py-2.5 shadow-sm hover:bg-neutral-950 hover:text-white transition-colors">
                                        View Details
                                    </span>
                                </div>
                            </div>

                            <div class="space-y-1">
                                <span class="text-[9px] uppercase tracking-[0.25em] text-neutral-400 font-semibold">
                                    {{ $product->category->name ?? 'Collection' }}
                                </span>
                                <h3 class="text-xs md:text-sm font-medium tracking-wide text-neutral-900 group-hover:text-neutral-500 transition-colors line-clamp-1">
                                    {{ $product->name }}
                                </h3>
                                <p class="text-xs text-neutral-950 font-semibold">
                                    Rs. {{ number_format($product->price) }}
                                </p>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-span-full py-24 text-center">
                        <p class="text-xs uppercase tracking-[0.25em] text-neutral-400 font-light">No products found in this collection.</p>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            <div class="mt-16">
                {{ $products->links() }}
            </div>

        </div>
    </section>
</x-store-layout>
