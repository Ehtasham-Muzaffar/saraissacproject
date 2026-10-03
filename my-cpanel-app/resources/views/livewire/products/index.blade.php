<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\Product;
new class extends Component {
    use WithPagination;

    public $search = '';

    public function with(): array
    {
        return [
            'products' => Product::with('category')
                ->when($this->search, fn($q) => $q->where('name', 'like', '%'.$this->search.'%')
                                                  ->orWhere('sku', 'like', '%'.$this->search.'%'))
                ->latest()
                ->paginate(10),
        ];
    }

    public function toggleStatus($id)
    {
        $product = Product::find($id);
        $product->update(['is_active' => !$product->is_active]);
    }

    public function delete($id)
    {
        Product::find($id)->delete();
        session()->flash('message', 'Product deleted.');
    }
};
?>

<div>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">Products</h2>
        <a href="{{ route('products.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded shadow">
            + New Product
        </a>
    </div>

    @if (session()->has('message'))
        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('message') }}</span>
        </div>
    @endif

    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg overflow-hidden">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700 flex justify-between">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search by name or SKU..." class="w-full md:w-1/3 rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
        </div>

        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th class="px-6 py-3">Product</th>
                    <th class="px-6 py-3">SKU</th>
                    <th class="px-6 py-3">Category</th>
                    <th class="px-6 py-3">Price</th>
                    <th class="px-6 py-3">Stock</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-6 py-4 font-medium text-gray-900 dark:text-white flex items-center space-x-3">
                            <div class="h-10 w-10 rounded bg-gray-200 dark:bg-gray-700 flex-shrink-0 flex items-center justify-center overflow-hidden">
                                @if($product->getFirstMediaUrl('images'))
                                    <img src="{{ $product->getFirstMediaUrl('images') }}" class="h-full w-full object-cover">
                                @else
                                    <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                @endif
                            </div>
                            <span>{{ $product->name }}</span>
                        </td>
                        <td class="px-6 py-4">{{ $product->sku }}</td>
                        <td class="px-6 py-4">{{ $product->category?->name ?? 'None' }}</td>
                        <td class="px-6 py-4">
                            Rs. {{ number_format($product->price, 2) }}
                            @if($product->sale_price)
                                <br><span class="text-xs text-red-500">Sale: Rs. {{ number_format($product->sale_price, 2) }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <span class="{{ $product->stock < 10 ? 'text-red-500 font-bold' : '' }}">{{ $product->stock }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <button wire:click="toggleStatus({{ $product->id }})" class="px-2 py-1 rounded text-xs font-semibold {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $product->is_active ? 'Active' : 'Inactive' }}
                            </button>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="{{ route('products.edit', $product->id) }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400">Edit</a>
                            <button wire:click="delete({{ $product->id }})" wire:confirm="Are you sure?" class="text-red-600 hover:text-red-900 dark:text-red-400">Delete</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">No products found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        
        <div class="p-4">
            {{ $products->links() }}
        </div>
    </div>
</div>
