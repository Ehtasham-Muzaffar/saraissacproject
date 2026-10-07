<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\Product;
use App\Models\Category;

new class extends Component {
    use WithPagination;

    public $search = '';
    public $category_id = '';

    public function with(): array
    {
        return [
            'categories' => Category::orderBy('name')->get(),
            'products' => Product::with(['category', 'media'])
                ->when($this->search, fn($q) => $q->where(fn($sub) => 
                    $sub->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('sku', 'like', '%'.$this->search.'%')
                ))
                ->when($this->category_id, fn($q) => $q->where('category_id', $this->category_id))
                ->latest()
                ->paginate(12),
        ];
    }

    public function toggleStatus($id)
    {
        $product = Product::find($id);
        if ($product) {
            $product->update(['is_active' => !$product->is_active]);
        }
    }

    public function delete($id)
    {
        $product = Product::find($id);
        if ($product) {
            $product->delete();
            session()->flash('message', 'Product deleted successfully.');
        }
    }
};
?>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Product Catalog</h1>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Manage luxury pret apparel, fine jewelry, media galleries, pricing, and live inventory.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('store.shop') }}" target="_blank" class="inline-flex items-center px-3 py-2 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                <span>View Store Catalog</span>
                <svg class="w-3.5 h-3.5 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
            </a>
            <a href="{{ route('products.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl shadow transition">
                <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                + New Product
            </a>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="p-4 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 text-xs font-semibold rounded-xl" role="alert">
            {{ session('message') }}
        </div>
    @endif

    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-2xl border border-gray-100 dark:border-gray-700/60 overflow-hidden">
        <!-- Search and Filters Bar -->
        <div class="p-4 border-b border-gray-100 dark:border-gray-700/60 flex flex-col sm:flex-row gap-3 items-center justify-between">
            <div class="relative w-full sm:w-80">
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search by name, SKU..." class="w-full pl-9 pr-4 py-2 text-xs rounded-xl border-gray-200 dark:bg-gray-700 dark:border-gray-600 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <svg class="w-4 h-4 text-gray-400 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>

            <div class="flex items-center gap-2 w-full sm:w-auto">
                <select wire:model.live="category_id" class="w-full sm:w-auto py-2 px-3 text-xs rounded-xl border-gray-200 dark:bg-gray-700 dark:border-gray-600 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left text-gray-600 dark:text-gray-300">
                <thead class="text-[11px] uppercase tracking-wider text-gray-500 dark:text-gray-400 bg-gray-50/75 dark:bg-gray-700/40 border-b border-gray-100 dark:border-gray-700/60">
                    <tr>
                        <th class="px-6 py-3.5 font-semibold">Product</th>
                        <th class="px-6 py-3.5 font-semibold">SKU</th>
                        <th class="px-6 py-3.5 font-semibold">Category</th>
                        <th class="px-6 py-3.5 font-semibold">Price (PKR)</th>
                        <th class="px-6 py-3.5 font-semibold">Stock</th>
                        <th class="px-6 py-3.5 font-semibold">Visibility</th>
                        <th class="px-6 py-3.5 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50">
                    @forelse($products as $product)
                        <tr class="hover:bg-gray-50/60 dark:hover:bg-gray-700/30 transition-colors">
                            <td class="px-6 py-3.5 font-medium text-gray-900 dark:text-white">
                                <div class="flex items-center space-x-3">
                                    <div class="relative h-12 w-12 rounded-xl bg-gray-100 dark:bg-gray-700 flex-shrink-0 flex items-center justify-center overflow-hidden border border-gray-200/60 dark:border-gray-600/60">
                                        @php $thumbnail = $product->getFirstMediaUrl('images') ?: $product->image_path; @endphp
                                        @if($thumbnail)
                                            <img src="{{ $thumbnail }}" class="h-full w-full object-cover" onerror="this.onerror=null;this.src='/images/product-gold-necklace.png'">
                                        @else
                                            <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                        @endif
                                    </div>
                                    <div>
                                        <a href="{{ route('products.edit', $product->id) }}" class="font-bold text-gray-900 dark:text-white hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors line-clamp-1">
                                            {{ $product->name }}
                                        </a>
                                        <div class="flex items-center gap-2 mt-0.5 text-[11px] text-gray-400">
                                            <span>📷 {{ $product->getMedia('images')->count() }} photos</span>
                                            @if($product->variants()->count() > 0)
                                                <span>&bull; {{ $product->variants()->count() }} variants</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-3.5 font-mono text-gray-500 dark:text-gray-400">
                                {{ $product->sku }}
                            </td>
                            <td class="px-6 py-3.5">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">
                                    {{ $product->category?->name ?? 'Unassigned' }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5">
                                <span class="font-bold text-gray-900 dark:text-white">Rs. {{ number_format($product->price) }}</span>
                                @if($product->sale_price)
                                    <span class="block text-[11px] text-rose-600 font-semibold">Sale: Rs. {{ number_format($product->sale_price) }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-3.5">
                                @if($product->stock <= 0)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-400">
                                        Out of stock
                                    </span>
                                @elseif($product->stock <= 5)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-400">
                                        {{ $product->stock }} left
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-400">
                                        {{ $product->stock }} in stock
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-3.5">
                                <button type="button" wire:click="toggleStatus({{ $product->id }})" class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold transition {{ $product->is_active ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300 hover:bg-emerald-200' : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-400 hover:bg-gray-200' }}">
                                    <span class="w-1.5 h-1.5 mr-1 rounded-full {{ $product->is_active ? 'bg-emerald-500' : 'bg-gray-400' }}"></span>
                                    {{ $product->is_active ? 'Published' : 'Draft' }}
                                </button>
                            </td>
                            <td class="px-6 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                                <a href="{{ route('store.product', $product->slug) }}" target="_blank" class="inline-flex items-center px-2.5 py-1 rounded-lg text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition" title="Preview on live storefront">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    View
                                </a>
                                <a href="{{ route('products.edit', $product->id) }}" class="inline-flex items-center px-2.5 py-1 rounded-lg text-indigo-600 dark:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 transition">
                                    Edit
                                </a>
                                <button type="button" wire:click="delete({{ $product->id }})" wire:confirm="Are you sure you want to delete this product?" class="inline-flex items-center px-2.5 py-1 rounded-lg text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-900/30 transition">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-400">
                                No products found matching criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100 dark:border-gray-700/60">
            {{ $products->links() }}
        </div>
    </div>
</div>
