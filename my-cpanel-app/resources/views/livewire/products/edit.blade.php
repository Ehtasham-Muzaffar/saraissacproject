<?php

use Livewire\Volt\Component;
use Livewire\WithFileUploads;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;
new class extends Component {
    use WithFileUploads;

    public Product $product;

    public function mount(Product $product)
    {
        $this->product = $product;
        $this->name = $product->name;
        $this->slug = $product->slug;
        $this->sku = $product->sku;
        $this->category_id = $product->category_id;
        $this->description = $product->description;
        $this->fabric = $product->fabric;
        $this->season = $product->season;
        $this->price = $product->price;
        $this->sale_price = $product->sale_price;
        $this->cost = $product->cost;
        $this->stock = $product->stock;
        $this->seo_title = $product->seo_title;
        $this->seo_description = $product->seo_description;
        $this->is_active = $product->is_active;

        foreach($product->variants as $variant) {
            $this->variants[] = [
                'id' => $variant->id,
                'size' => $variant->size,
                'color' => $variant->color,
                'price_adjustment' => $variant->price_adjustment,
                'stock' => $variant->stock
            ];
        }
    }

    public $name = '';
    public $slug = '';
    public $sku = '';
    public $category_id = '';
    public $description = '';
    public $fabric = '';
    public $season = '';
    public $price = '';
    public $sale_price = '';
    public $cost = '';
    public $stock = 0;
    public $seo_title = '';
    public $seo_description = '';
    public $is_active = true;
    
    public $images = [];
    public $variants = [];

    public function with(): array
    {
        return [
            'categories' => Category::all(),
        ];
    }

    public function updatedName($value)
    {
        $this->slug = Str::slug($value);
        if (empty($this->sku)) {
            $this->sku = strtoupper(Str::random(6));
        }
    }

    public function addVariant()
    {
        $this->variants[] = ['size' => '', 'color' => '', 'price_adjustment' => 0, 'stock' => 0];
    }

    public function removeVariant($index)
    {
        unset($this->variants[$index]);
        $this->variants = array_values($this->variants);
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:products,slug,'.$this->product->id,
            'sku' => 'required|string|max:255|unique:products,sku,'.$this->product->id,
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'images.*' => 'image|max:2048',
        ]);

        $this->product->update([
            'category_id' => $this->category_id,
            'name' => $this->name,
            'slug' => $this->slug,
            'sku' => $this->sku,
            'description' => $this->description,
            'fabric' => $this->fabric,
            'season' => $this->season,
            'price' => $this->price,
            'sale_price' => $this->sale_price ?: null,
            'cost' => $this->cost ?: null,
            'stock' => $this->stock,
            'is_active' => $this->is_active,
            'seo_title' => $this->seo_title,
            'seo_description' => $this->seo_description,
        ]);

        if (!empty($this->images)) {
            foreach ($this->images as $image) {
                $this->product->addMedia($image->getRealPath())
                        ->usingName($image->getClientOriginalName())
                        ->toMediaCollection('images');
            }
        }

        $this->product->variants()->delete();
        foreach ($this->variants as $variant) {
            if (!empty($variant['size']) || !empty($variant['color'])) {
                $this->product->variants()->create($variant);
            }
        }

        session()->flash('message', 'Product updated successfully.');
        $this->redirect(route('products.index'));
    }
};
?>

<div>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">Edit Product: {{ $product->name }}</h2>
        <a href="{{ route('products.index') }}" class="text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">
            &larr; Back to Products
        </a>
    </div>

    <form wire:submit="save" class="space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Details -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">General Information</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Product Name</label>
                            <input type="text" wire:model.live="name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Slug</label>
                                <input type="text" wire:model="slug" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                @error('slug') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">SKU</label>
                                <input type="text" wire:model="sku" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                @error('sku') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description (Tiptap Placeholder)</label>
                            <textarea wire:model="description" rows="5" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Media -->
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Media (FilePond Placeholder)</h3>
                    <div>
                        <input type="file" wire:model="images" multiple class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 dark:text-gray-300">
                        @error('images.*') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        @if ($images)
                            <div class="flex gap-2 mt-2">
                                @foreach ($images as $image)
                                    <img src="{{ $image->temporaryUrl() }}" class="h-16 w-16 object-cover rounded border">
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Variants -->
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Product Variants (Sizes / Colors)</h3>
                        <button type="button" wire:click="addVariant" class="text-sm text-indigo-600 hover:text-indigo-900 dark:text-indigo-400">+ Add Variant</button>
                    </div>
                    
                    <div class="space-y-4">
                        @foreach($variants as $index => $variant)
                            <div class="grid grid-cols-5 gap-2 items-end border-b border-gray-200 dark:border-gray-700 pb-4">
                                <div>
                                    <label class="block text-xs text-gray-500">Size</label>
                                    <input type="text" wire:model="variants.{{ $index }}.size" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:text-white">
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-500">Color</label>
                                    <input type="text" wire:model="variants.{{ $index }}.color" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:text-white">
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-500">Price Adj (+/-)</label>
                                    <input type="number" step="0.01" wire:model="variants.{{ $index }}.price_adjustment" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:text-white">
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-500">Stock</label>
                                    <input type="number" wire:model="variants.{{ $index }}.stock" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:text-white">
                                </div>
                                <div class="text-right">
                                    <button type="button" wire:click="removeVariant({{ $index }})" class="text-red-500 hover:text-red-700 text-sm">Remove</button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Organization -->
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Organization</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Category</label>
                            <select wire:model="category_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                <option value="">Select Category</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Fabric</label>
                            <select wire:model="fabric" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                <option value="">Select Fabric</option>
                                <option value="Lawn">Lawn</option>
                                <option value="Cotton">Cotton</option>
                                <option value="Chiffon">Chiffon</option>
                                <option value="Silk">Silk</option>
                                <option value="Khaddar">Khaddar</option>
                                <option value="Organza">Organza</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Season</label>
                            <select wire:model="season" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                <option value="">Select Season</option>
                                <option value="Summer">Summer</option>
                                <option value="Winter">Winter</option>
                                <option value="Eid">Eid</option>
                                <option value="Wedding">Wedding</option>
                            </select>
                        </div>
                        <div class="flex items-center pt-2">
                            <input type="checkbox" wire:model="is_active" id="is_active" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                            <label for="is_active" class="ml-2 block text-sm text-gray-900 dark:text-gray-300">Active</label>
                        </div>
                    </div>
                </div>

                <!-- Pricing -->
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Pricing</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Price (PKR)</label>
                            <input type="number" step="0.01" wire:model="price" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            @error('price') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Sale Price (PKR)</label>
                            <input type="number" step="0.01" wire:model="sale_price" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Cost (PKR)</label>
                            <input type="number" step="0.01" wire:model="cost" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>
                    </div>
                </div>

                <!-- Inventory -->
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Inventory</h3>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Total Stock</label>
                        <input type="number" wire:model="stock" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        @error('stock') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3 mt-6">
            <a href="{{ route('products.index') }}" class="py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700">
                Cancel
            </a>
            <button type="submit" class="py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Save Product
            </button>
        </div>
    </form>
</div>
