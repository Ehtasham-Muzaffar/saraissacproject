<?php

use Livewire\Volt\Component;
use Livewire\WithFileUploads;
use App\Models\Product;
use App\Models\Category;
use App\Models\SiteMedia;
use Illuminate\Support\Str;

new class extends Component {
    use WithFileUploads;

    public Product $product;

    public function mount(Product $product)
    {
        SiteMedia::syncExistingPublicImages();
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

        if ($product->image_path) {
            $this->selectedMediaUrls = [$product->image_path];
        }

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
    public $selectedMediaUrls = [];
    public $showMediaPicker = false;
    public $mediaSearch = '';
    public $modalUploads = [];

    public function updatedModalUploads()
    {
        $this->validate([
            'modalUploads.*' => 'image|max:10240',
        ]);

        foreach ($this->modalUploads as $file) {
            $originalName = $file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();
            $safeName = Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) . '-' . time() . '.' . $extension;

            $path = $file->storeAs('media', $safeName, 'public');
            $url = '/storage/' . $path;

            SiteMedia::create([
                'filename' => $safeName,
                'original_name' => $originalName,
                'url' => $url,
                'disk' => 'public',
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize(),
                'folder' => 'uploads',
            ]);

            if (!in_array($url, $this->selectedMediaUrls)) {
                $this->selectedMediaUrls[] = $url;
            }
        }

        $this->modalUploads = [];
        session()->flash('picker_success', 'New image(s) uploaded to library and selected!');
    }

    public function with(): array
    {
        $mediaQuery = SiteMedia::query();
        if (!empty($this->mediaSearch)) {
            $mediaQuery->where(function ($q) {
                $q->where('filename', 'like', '%' . $this->mediaSearch . '%')
                  ->orWhere('original_name', 'like', '%' . $this->mediaSearch . '%');
            });
        }

        return [
            'categories' => Category::all(),
            'availableMedia' => $mediaQuery->latest()->get(),
        ];
    }

    public function toggleMediaPicker()
    {
        SiteMedia::syncExistingPublicImages();
        $this->showMediaPicker = !$this->showMediaPicker;
    }

    public function selectMediaUrl($url)
    {
        if (in_array($url, $this->selectedMediaUrls)) {
            $this->selectedMediaUrls = array_values(array_diff($this->selectedMediaUrls, [$url]));
        } else {
            $this->selectedMediaUrls[] = $url;
        }
    }

    public function removeSelectedMedia($index)
    {
        unset($this->selectedMediaUrls[$index]);
        $this->selectedMediaUrls = array_values($this->selectedMediaUrls);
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
            'images.*' => 'image|max:10240',
        ]);

        $primaryImage = !empty($this->selectedMediaUrls) ? $this->selectedMediaUrls[0] : $this->product->image_path;

        $this->product->update([
            'category_id' => $this->category_id,
            'name' => $this->name,
            'slug' => $this->slug,
            'sku' => $this->sku,
            'image_path' => $primaryImage,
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

        // Attach chosen Media Library photos if not already attached
        if (!empty($this->selectedMediaUrls)) {
            @mkdir(storage_path('app/public'), 0755, true);
            foreach ($this->selectedMediaUrls as $mediaUrl) {
                $clean = ltrim($mediaUrl, '/');
                $source = null;

                if (str_starts_with($clean, 'storage/')) {
                    $rel = substr($clean, 8);
                    if (file_exists(storage_path('app/public/' . $rel))) {
                        $source = storage_path('app/public/' . $rel);
                    }
                }

                if (!$source && file_exists(public_path($clean))) {
                    $source = public_path($clean);
                }

                if (!$source && file_exists(public_path('images/' . basename($clean)))) {
                    $source = public_path('images/' . basename($clean));
                }

                if ($source) {
                    try {
                        $this->product->copyMedia($source)->toMediaCollection('images');
                    } catch (\Throwable $e) {}
                }
            }
        }

        if (!empty($this->images)) {
            foreach ($this->images as $image) {
                try {
                    $mediaItem = $this->product->addMedia($image->getRealPath())
                            ->usingName($image->getClientOriginalName())
                            ->toMediaCollection('images');

                    if (empty($this->product->image_path)) {
                        $this->product->update(['image_path' => $mediaItem->getUrl()]);
                    }

                    // Register in SiteMedia library for site-wide reuse
                    $originalName = $image->getClientOriginalName();
                    SiteMedia::firstOrCreate(
                        ['original_name' => $originalName],
                        [
                            'filename' => $mediaItem->file_name,
                            'url' => $mediaItem->getUrl(),
                            'disk' => 'public',
                            'mime_type' => $mediaItem->mime_type,
                            'size' => $mediaItem->size,
                            'folder' => 'products',
                        ]
                    );
                } catch (\Throwable $e) {}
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

    public function deleteMedia($mediaId)
    {
        $media = $this->product->media()->find($mediaId);
        if ($media) {
            $media->delete();
            $this->product->refresh();
            session()->flash('message', 'Photo deleted from product gallery.');
        }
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
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Product Description & Details</label>
                            <textarea wire:model="description" rows="5" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="Describe fabric, embroidery, craftsmanship, cut and fit..."></textarea>
                        </div>
                    </div>
                </div>

                <!-- Product Media Gallery -->
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6 space-y-5">
                    <div class="flex items-center justify-between border-b border-gray-100 dark:border-gray-700 pb-4">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Product Media Gallery</h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Choose from Media Library or upload new high-resolution product photography.</p>
                        </div>
                        <button type="button" wire:click="toggleMediaPicker" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-semibold bg-indigo-600 text-white hover:bg-indigo-700 shadow-sm transition">
                            <span>🖼️</span> Choose from Media Library
                        </button>
                    </div>

                    {{-- Selected from Media Library Preview --}}
                    @if(!empty($selectedMediaUrls))
                        <div class="p-3.5 bg-indigo-50/50 dark:bg-indigo-950/20 rounded-xl border border-indigo-100 dark:border-indigo-900/50">
                            <span class="text-xs font-semibold text-indigo-700 dark:text-indigo-300 block mb-2">
                                Selected from Media Library ({{ count($selectedMediaUrls) }} photos):
                            </span>
                            <div class="grid grid-cols-4 sm:grid-cols-6 gap-2.5">
                                @foreach($selectedMediaUrls as $idx => $mUrl)
                                    <div class="relative group rounded-xl overflow-hidden border-2 border-indigo-500 aspect-square shadow-sm bg-white">
                                        <img src="{{ $mUrl }}" class="w-full h-full object-cover">
                                        <button type="button" wire:click="removeSelectedMedia({{ $idx }})"
                                                title="Remove photo"
                                                class="absolute top-1 right-1 w-5 h-5 rounded-full bg-red-600 text-white text-[10px] font-bold flex items-center justify-center opacity-90 hover:opacity-100 shadow">
                                            ✕
                                        </button>
                                        @if($idx === 0)
                                            <span class="absolute bottom-1 left-1 text-[9px] font-bold bg-indigo-600 text-white px-1.5 py-0.5 rounded shadow">
                                                Primary
                                            </span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Existing Gallery Images in Spatie Media --}}
                    @if($product->getMedia('images')->count() > 0)
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-2">Current Gallery Images ({{ $product->getMedia('images')->count() }})</label>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                                @foreach($product->getMedia('images') as $index => $media)
                                    <div class="relative group rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 aspect-square">
                                        <img src="{{ $media->getUrl() }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                        @if($index === 0 && empty($selectedMediaUrls))
                                            <span class="absolute top-2 left-2 px-1.5 py-0.5 rounded text-[10px] font-bold bg-emerald-600 text-white shadow">
                                                Main Photo
                                            </span>
                                        @endif
                                        <button type="button" wire:click="deleteMedia({{ $media->id }})" wire:confirm="Remove this photo from the product gallery?" class="absolute top-2 right-2 p-1.5 rounded-full bg-red-600 text-white opacity-0 group-hover:opacity-100 transition shadow hover:bg-red-700" title="Delete image">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Add New Photos from Device --}}
                    <div class="pt-2">
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Upload Additional Photos from Computer</label>
                        <input type="file" wire:model="images" multiple class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 dark:text-gray-300">
                        <p class="text-[11px] text-gray-400 mt-1">Select one or multiple images (JPG, PNG, WebP up to 10MB each).</p>
                        @error('images.*') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        
                        <div wire:loading wire:target="images" class="text-xs text-indigo-600 font-semibold mt-2">
                            Uploading and generating preview...
                        </div>

                        @if ($images)
                            <div class="mt-3">
                                <span class="text-xs font-semibold text-gray-600 dark:text-gray-400 block mb-1.5">New Photos (Click Save Product to finalize):</span>
                                <div class="grid grid-cols-4 sm:grid-cols-6 gap-2">
                                    @foreach ($images as $img)
                                        <div class="relative rounded-lg overflow-hidden border border-indigo-300 aspect-square">
                                            <img src="{{ $img->temporaryUrl() }}" class="w-full h-full object-cover">
                                        </div>
                                    @endforeach
                                </div>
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

    {{-- Media Library Picker Modal --}}
    @if($showMediaPicker)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white dark:bg-gray-800 rounded-2xl max-w-3xl w-full max-h-[85vh] flex flex-col shadow-2xl border border-gray-100 dark:border-gray-700 overflow-hidden">
                <div class="p-5 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-base text-gray-900 dark:text-white">Choose from Media Library</h3>
                        <p class="text-xs text-gray-500">Click photos to toggle selection for this product.</p>
                    </div>
                    <button type="button" wire:click="toggleMediaPicker" class="w-8 h-8 rounded-full bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-200 flex items-center justify-center font-bold text-xs">
                        ✕
                    </button>
                </div>

                {{-- Live Search & Upload Bar --}}
                <div class="px-5 py-3 border-b border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-900/50 space-y-2.5">
                    <div class="relative">
                        <input type="text" wire:model.live.debounce.300ms="mediaSearch" placeholder="Filter existing library images by title or filename..."
                               class="w-full text-xs rounded-xl border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white pl-9 pr-4 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <svg class="w-4 h-4 text-gray-400 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 1114 0z"/>
                        </svg>
                    </div>

                    {{-- Drag & Drop / Upload from folder dropzone --}}
                    <label class="cursor-pointer border-2 border-dashed border-indigo-300 dark:border-indigo-700/60 hover:border-indigo-500 rounded-xl p-3 flex items-center justify-center gap-3 bg-white dark:bg-gray-800/80 transition-all hover:bg-indigo-50/30 group">
                        <div class="w-7 h-7 rounded-lg bg-indigo-50 dark:bg-indigo-950 flex items-center justify-center text-indigo-600 dark:text-indigo-400 group-hover:scale-110 transition-transform flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                            </svg>
                        </div>
                        <div class="text-left">
                            <span class="text-xs font-semibold text-gray-800 dark:text-gray-200 block">
                                Image not here? <span class="text-indigo-600 dark:text-indigo-400 underline font-bold">Upload from Folder</span> or drag & drop here
                            </span>
                            <span class="text-[10px] text-gray-400 block">Saves permanently to server library & auto-selects for this product.</span>
                        </div>
                        <input type="file" wire:model="modalUploads" multiple accept="image/*" class="hidden">
                    </label>

                    <div wire:loading wire:target="modalUploads" class="text-xs text-indigo-600 font-semibold flex items-center gap-2">
                        <svg class="animate-spin w-3.5 h-3.5" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                        Uploading photos to server & adding to library...
                    </div>

                    @if (session()->has('picker_success'))
                        <div class="text-xs font-medium text-emerald-600 dark:text-emerald-400">
                            ✓ {{ session('picker_success') }}
                        </div>
                    @endif
                </div>

                <div class="p-5 overflow-y-auto flex-1">
                    @if($availableMedia->isEmpty())
                        <div class="py-12 text-center text-gray-400">
                            <p class="text-sm">No images currently in Media Library.</p>
                            <a href="{{ \Illuminate\Support\Facades\Route::has('media.index') ? route('media.index') : url('/media') }}" target="_blank" class="text-xs text-indigo-600 hover:underline mt-2 inline-block">Upload photos in Media Library &rarr;</a>
                        </div>
                    @else
                        <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-3">
                            @foreach($availableMedia as $mediaItem)
                                @php $isSelected = in_array($mediaItem->url, $selectedMediaUrls); @endphp
                                <div wire:click="selectMediaUrl('{{ $mediaItem->url }}')"
                                     class="relative group rounded-xl overflow-hidden border-2 cursor-pointer aspect-square transition-all {{ $isSelected ? 'border-indigo-600 ring-2 ring-indigo-500 ring-offset-2' : 'border-gray-200 dark:border-gray-700 hover:border-gray-400' }}">
                                    <img src="{{ $mediaItem->url }}" class="w-full h-full object-cover">
                                    @if($isSelected)
                                        <div class="absolute inset-0 bg-indigo-600/30 flex items-center justify-center">
                                            <span class="w-6 h-6 rounded-full bg-indigo-600 text-white flex items-center justify-center text-xs font-bold shadow">✓</span>
                                        </div>
                                    @endif
                                    <div class="absolute bottom-0 inset-x-0 p-1 bg-black/60 text-white text-[9px] truncate">
                                        {{ $mediaItem->original_name ?? $mediaItem->filename }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="p-4 bg-gray-50 dark:bg-gray-900 border-t border-gray-100 dark:border-gray-700 flex items-center justify-between">
                    <span class="text-xs text-gray-500">
                        {{ count($selectedMediaUrls) }} photos selected
                    </span>
                    <button type="button" wire:click="toggleMediaPicker" class="px-5 py-2 rounded-xl text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700">
                        Done Selecting
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
