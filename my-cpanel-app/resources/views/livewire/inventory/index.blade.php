<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\InventoryLog;
new class extends Component {
    use WithPagination;

    public $search = '';
    public $showModal = false;
    
    public $product_id = '';
    public $product_variant_id = '';
    public $type = 'in';
    public $quantity = 1;
    public $remarks = '';

    public function with(): array
    {
        return [
            'products' => Product::with('variants')
                ->when($this->search, fn($q) => $q->where('name', 'like', '%'.$this->search.'%')
                                                  ->orWhere('sku', 'like', '%'.$this->search.'%'))
                ->orderBy('name')
                ->paginate(10),
            'allProducts' => Product::with('variants')->get(),
        ];
    }

    public function openModal()
    {
        $this->resetValidation();
        $this->reset(['product_id', 'product_variant_id', 'type', 'quantity', 'remarks']);
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
    }

    public function save()
    {
        $this->validate([
            'product_id' => 'required|exists:products,id',
            'product_variant_id' => 'nullable|exists:product_variants,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'remarks' => 'nullable|string',
        ]);

        $product = Product::find($this->product_id);
        
        if ($this->product_variant_id) {
            $variant = ProductVariant::find($this->product_variant_id);
            if ($this->type === 'in') {
                $variant->increment('stock', $this->quantity);
                $product->increment('stock', $this->quantity); // Keep aggregate updated
            } else {
                $variant->decrement('stock', $this->quantity);
                $product->decrement('stock', $this->quantity);
            }
        } else {
            if ($this->type === 'in') {
                $product->increment('stock', $this->quantity);
            } else {
                $product->decrement('stock', $this->quantity);
            }
        }

        InventoryLog::create([
            'product_id' => $this->product_id,
            'product_variant_id' => $this->product_variant_id ?: null,
            'type' => $this->type,
            'quantity' => $this->quantity,
            'remarks' => $this->remarks,
            'user_id' => auth()->id(),
        ]);

        session()->flash('message', 'Inventory adjusted successfully.');
        $this->closeModal();
    }
};
?>

<div>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">Inventory</h2>
        <button wire:click="openModal" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded shadow">
            Adjust Stock
        </button>
    </div>

    @if (session()->has('message'))
        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('message') }}</span>
        </div>
    @endif

    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg overflow-hidden">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search products..." class="w-full md:w-1/3 rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
        </div>

        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th class="px-6 py-3">Product / Variant</th>
                    <th class="px-6 py-3 text-right">In Stock</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 font-medium text-gray-900 dark:text-white">
                        <td class="px-6 py-4">
                            {{ $product->name }} <span class="text-xs text-gray-500">({{ $product->sku }})</span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            {{ $product->stock }}
                        </td>
                    </tr>
                    @foreach($product->variants as $variant)
                        <tr class="bg-gray-50 border-b dark:bg-gray-900 dark:border-gray-700 text-sm">
                            <td class="px-6 py-3 pl-12 text-gray-600 dark:text-gray-400">
                                ↳ Size: {{ $variant->size }} / Color: {{ $variant->color }}
                            </td>
                            <td class="px-6 py-3 text-right text-gray-600 dark:text-gray-400">
                                {{ $variant->stock }}
                            </td>
                        </tr>
                    @endforeach
                @empty
                    <tr>
                        <td colspan="2" class="px-6 py-4 text-center text-gray-500">No products found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        
        <div class="p-4">
            {{ $products->links() }}
        </div>
    </div>

    <!-- Modal -->
    @if($showModal)
        <div class="fixed z-10 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" wire:click="closeModal"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <form wire:submit="save">
                        <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100 mb-4" id="modal-title">
                                Adjust Inventory
                            </h3>
                            
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Product</label>
                                    <select wire:model.live="product_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                                        <option value="">Select Product</option>
                                        @foreach($allProducts as $prod)
                                            <option value="{{ $prod->id }}">{{ $prod->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('product_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>

                                @if($product_id)
                                    @php $selectedProduct = $allProducts->firstWhere('id', $product_id); @endphp
                                    @if($selectedProduct && $selectedProduct->variants->count() > 0)
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Variant (Optional)</label>
                                            <select wire:model="product_variant_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                                <option value="">Apply to main stock</option>
                                                @foreach($selectedProduct->variants as $var)
                                                    <option value="{{ $var->id }}">Size: {{ $var->size }} / Color: {{ $var->color }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @endif
                                @endif

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Type</label>
                                        <select wire:model="type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                            <option value="in">Stock In</option>
                                            <option value="out">Stock Out</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Quantity</label>
                                        <input type="number" wire:model="quantity" min="1" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Remarks</label>
                                    <input type="text" wire:model="remarks" placeholder="e.g. Received new batch" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">
                                Save
                            </button>
                            <button type="button" wire:click="closeModal" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm dark:bg-gray-800 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-700">
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
