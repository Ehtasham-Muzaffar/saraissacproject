<?php

use Livewire\Volt\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use App\Models\SiteMedia;

new class extends Component {
    use WithFileUploads, WithPagination;

    public $search = '';
    public $folder = 'all';
    public $uploads = [];

    public function mount(): void
    {
        SiteMedia::syncExistingPublicImages(false);
    }

    public function updatedUploads(): void
    {
        $this->validate([
            'uploads.*' => 'image|max:15360', // 15MB
        ]);

        $count = count($this->uploads);
        foreach ($this->uploads as $file) {
            SiteMedia::storeUploadedFile($file, 'uploads');
        }

        $this->uploads = [];
        session()->flash('message', "{$count} photo(s) uploaded successfully.");
    }

    public function deleteSelected(array $ids): void
    {
        $cleanIds = array_filter(array_map('intval', $ids));
        if (empty($cleanIds)) {
            return;
        }

        $deleted = SiteMedia::deleteBatch($cleanIds);
        session()->flash('message', "Successfully deleted {$deleted} photo(s) from library and disk.");
    }

    public function deleteMedia(int $id): void
    {
        SiteMedia::deleteBatch([$id]);
        session()->flash('message', 'Photo deleted from library.');
    }

    public function saveAltText(int $id, string $alt): void
    {
        $media = SiteMedia::find($id);
        if ($media) {
            $cleanAlt = trim($alt);
            $media->update([
                'alt' => !empty($cleanAlt) ? $cleanAlt : ($media->original_name ?: $media->filename)
            ]);
            session()->flash('message', 'Alt tag saved for SEO.');
        }
    }

    public function syncLibrary(): void
    {
        SiteMedia::syncExistingPublicImages(true);
        session()->flash('message', 'Library synced with storage files.');
    }

    public function with(): array
    {
        try {
            $query = SiteMedia::query()
                ->select(['id', 'filename', 'original_name', 'alt', 'url', 'size', 'mime_type', 'folder', 'created_at'])
                ->latest('id');

            if (!empty($this->search)) {
                $term = trim($this->search);
                $query->where(function($q) use ($term) {
                    $q->where('filename', 'like', '%' . $term . '%')
                      ->orWhere('original_name', 'like', '%' . $term . '%')
                      ->orWhere('alt', 'like', '%' . $term . '%');
                });
            }

            if ($this->folder !== 'all') {
                $query->where('folder', $this->folder);
            }

            $mediaItems = $query->paginate(24);

            return [
                'mediaItems' => $mediaItems,
                'totalCount' => SiteMedia::count(),
                'currentPageIds' => $mediaItems->pluck('id')->map(fn($id) => (int)$id)->all(),
            ];
        } catch (\Throwable $e) {
            return [
                'mediaItems' => new \Illuminate\Pagination\LengthAwarePaginator([], 0, 24),
                'totalCount' => 0,
                'currentPageIds' => [],
            ];
        }
    }
};
?>

<div class="space-y-6 relative"
     x-data="{
        copySuccess: false,
        isPageDropping: false,
        dragCounter: 0,
        selectedIds: [],
        activeItem: null,
        editingAlt: '',
        altSaved: false,

        toggleSelect(id) {
            id = Number(id);
            if (this.selectedIds.includes(id)) {
                this.selectedIds = this.selectedIds.filter(x => x !== id);
            } else {
                this.selectedIds.push(id);
            }
        },

        selectAllOnPage(pageIds) {
            const numIds = pageIds.map(Number);
            const allSelected = numIds.every(id => this.selectedIds.includes(id));
            if (allSelected) {
                this.selectedIds = this.selectedIds.filter(id => !numIds.includes(id));
            } else {
                this.selectedIds = Array.from(new Set([...this.selectedIds, ...numIds]));
            }
        },

        deselectAll() {
            this.selectedIds = [];
        },

        openDetails(item) {
            this.activeItem = item;
            this.editingAlt = item.alt || item.original_name || '';
            this.altSaved = false;
        },

        closeDetails() {
            this.activeItem = null;
            this.editingAlt = '';
            this.altSaved = false;
        },

        handleFiles(files) {
            if (!files || files.length === 0) return;
            const dt = new DataTransfer();
            for (let i = 0; i < files.length; i++) {
                if (files[i].type.startsWith('image/') || /\.(jpe?g|png|webp|svg|gif|bmp|avif)$/i.test(files[i].name)) {
                    dt.items.add(files[i]);
                }
            }
            if (dt.files.length === 0) {
                alert('Please drop valid image files (JPG, PNG, WEBP, SVG).');
                return;
            }
            const input = document.getElementById('media-upload-input');
            if (input) {
                input.files = dt.files;
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        }
     }"
     @dragenter.prevent="dragCounter++; isPageDropping = true"
     @dragleave.prevent="dragCounter--; if (dragCounter <= 0) { isPageDropping = false; dragCounter = 0; }"
     @dragover.prevent
     @drop.prevent="isPageDropping = false; dragCounter = 0; handleFiles($event.dataTransfer ? $event.dataTransfer.files : null)">

    {{-- Full-Screen Drag & Drop Overlay --}}
    <div x-show="isPageDropping"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 bg-indigo-950/85 backdrop-blur-md flex flex-col items-center justify-center p-6 text-white pointer-events-none"
         style="display: none;">
        <div class="border-4 border-dashed border-indigo-400 bg-indigo-900/60 rounded-3xl p-10 max-w-lg w-full flex flex-col items-center text-center shadow-2xl animate-pulse">
            <div class="w-20 h-20 rounded-2xl bg-indigo-500/30 text-indigo-300 flex items-center justify-center text-4xl mb-4 border border-indigo-400/30">
                📥
            </div>
            <h3 class="text-2xl font-black text-white">Drop Photos Anywhere</h3>
            <p class="text-indigo-200 text-sm mt-2">Release 1 or all selected images to upload to the Media Library instantly.</p>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-indigo-500/20 text-indigo-300 text-xs font-semibold mt-4">
                ✨ Auto-generates Alt tags for SEO
            </span>
        </div>
    </div>

    {{-- Header Banner --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
        <div>
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-indigo-50 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-400 flex items-center justify-center font-bold text-lg">
                    🖼️
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white">Media Library</h2>
                    <p class="text-xs text-gray-500 dark:text-gray-400">High-speed media management: instant selecting, bulk deleting, and SEO Alt tags.</p>
                </div>
            </div>
        </div>

        {{-- Upload Action & Sync Buttons --}}
        <div class="flex items-center gap-2">
            <button type="button"
                    wire:click="syncLibrary"
                    title="Rescan storage directory for any new files"
                    class="px-3.5 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 text-xs font-semibold text-gray-600 dark:text-gray-300 transition flex items-center gap-1.5 active:scale-95">
                <svg class="w-3.5 h-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                Sync Files
            </button>

            <label class="cursor-pointer inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider text-white shadow-md transition-all hover:shadow-lg bg-indigo-600 hover:bg-indigo-700 active:scale-95">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                Upload New Photos
                <input type="file" wire:model="uploads" multiple accept="image/*" class="hidden">
            </label>
        </div>
    </div>

    {{-- Notification Message --}}
    @if (session()->has('message'))
        <div class="p-4 rounded-xl bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 text-xs font-medium flex items-center justify-between">
            <span class="flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                {{ session('message') }}
            </span>
        </div>
    @endif

    {{-- Upload Progress Indicator --}}
    <div wire:loading wire:target="uploads" class="w-full p-4 rounded-xl bg-indigo-50 dark:bg-indigo-900/30 border border-indigo-200 dark:border-indigo-800 text-indigo-700 dark:text-indigo-300 text-xs font-semibold flex items-center gap-3">
        <svg class="animate-spin w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
        </svg>
        Uploading and optimizing selected photos... Please wait.
    </div>

    {{-- Fast Drag & Drop Zone --}}
    <div x-data="{ isZoneHovered: false }"
         @click="$refs.mainFileInput.click()"
         @dragover.prevent="isZoneHovered = true"
         @dragleave.prevent="isZoneHovered = false"
         @drop.prevent="isZoneHovered = false; handleFiles($event.dataTransfer ? $event.dataTransfer.files : null)"
         :class="isZoneHovered ? 'border-indigo-600 bg-indigo-50/80 dark:bg-indigo-950/50 ring-4 ring-indigo-500/20 scale-[1.01]' : 'border-indigo-300 dark:border-indigo-700 hover:border-indigo-500 bg-white dark:bg-gray-800 hover:bg-indigo-50/20'"
         class="cursor-pointer border-2 border-dashed rounded-2xl p-6 flex flex-col sm:flex-row items-center justify-center gap-4 transition-all group text-center sm:text-left select-none">
        
        <div class="w-12 h-12 rounded-2xl bg-indigo-50 dark:bg-indigo-900/40 flex items-center justify-center text-indigo-600 dark:text-indigo-400 group-hover:scale-110 transition-transform flex-shrink-0">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
            </svg>
        </div>
        <div>
            <div class="text-sm font-semibold text-gray-800 dark:text-gray-200">
                <span x-show="!isZoneHovered">Drag &amp; drop 1 or all images here, or <span class="text-indigo-600 dark:text-indigo-400 underline font-bold">browse folders to upload</span></span>
                <span x-show="isZoneHovered" class="text-indigo-600 dark:text-indigo-400 font-bold">✨ Release files now to upload!</span>
            </div>
            <p class="text-xs text-gray-400 mt-0.5">Drop individual or multiple photos. Supports PNG, JPG, WEBP, SVG up to 15MB each.</p>
        </div>
        <input x-ref="mainFileInput" id="media-upload-input" type="file" wire:model="uploads" multiple accept="image/*" class="hidden">
    </div>

    {{-- Filter, Search, and Instant Multi-Select Toolbar --}}
    <div class="flex flex-col sm:flex-row items-center justify-between gap-3 bg-white dark:bg-gray-800 p-4 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
        <div class="relative w-full sm:w-80">
            <svg class="w-4 h-4 text-gray-400 absolute left-3 top-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 1114 0z"/>
            </svg>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search by name or alt text..."
                   class="w-full pl-9 pr-4 py-2 text-xs rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-900/50 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        </div>

        <div class="flex items-center gap-3 w-full sm:w-auto justify-end text-xs">
            @if(!empty($currentPageIds))
                <button type="button"
                        @click="selectAllOnPage(@js($currentPageIds))"
                        class="px-3 py-1.5 rounded-lg border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-300 font-medium transition active:scale-95">
                    <span x-text="@js($currentPageIds).every(id => selectedIds.includes(id)) ? 'Deselect Page' : 'Select All On Page'">Select All On Page</span>
                </button>
            @endif

            <span class="text-gray-500">
                <span class="font-medium text-gray-700 dark:text-gray-300">{{ $totalCount }}</span> assets in library
            </span>
        </div>
    </div>

    {{-- Bulk Action Toolbar (Appears Instantly in Alpine with Zero Server Latency) --}}
    <div x-show="selectedIds.length > 0"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="p-3.5 bg-indigo-50 dark:bg-indigo-950/60 border border-indigo-200 dark:border-indigo-800 rounded-xl flex flex-wrap items-center justify-between gap-3 shadow-sm"
         style="display: none;">
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-indigo-600 text-white text-xs font-bold" x-text="selectedIds.length">
                0
            </span>
            <span class="text-xs font-semibold text-indigo-900 dark:text-indigo-200">
                <span x-text="selectedIds.length"></span> image(s) selected
            </span>
        </div>

        <div class="flex items-center gap-2">
            <button type="button"
                    @click="deselectAll()"
                    class="px-3 py-1.5 text-xs font-medium rounded-lg bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-700 hover:bg-gray-50 active:scale-95 transition">
                Deselect All
            </button>

            <button type="button"
                    @click="if (confirm(`Are you sure you want to delete ${selectedIds.length} selected photos permanently from library and disk?`)) { $wire.deleteSelected(selectedIds); deselectAll(); }"
                    class="px-4 py-1.5 text-xs font-bold rounded-lg bg-red-600 hover:bg-red-700 text-white shadow-sm flex items-center gap-1.5 transition active:scale-95">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
                <span>Delete Selected (<span x-text="selectedIds.length"></span>)</span>
            </button>
        </div>
    </div>

    {{-- Fast Media Grid --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
        @forelse($mediaItems as $item)
            @php
                $itemData = [
                    'id' => (int) $item->id,
                    'filename' => $item->filename,
                    'original_name' => $item->original_name,
                    'alt' => $item->alt,
                    'url' => asset($item->url),
                    'fallbackUrl' => asset('/images/' . $item->filename),
                    'formatted_size' => $item->formatted_size,
                    'mime_type' => $item->mime_type ?? 'Image',
                    'created_at' => $item->created_at ? $item->created_at->format('M d, Y') : '—',
                ];
                $mediaUrl = asset($item->url);
                $fallbackUrl = asset('/images/' . $item->filename);
                $altDisplay = $item->alt ?: ($item->original_name ?: $item->filename);
            @endphp
            <div wire:key="media-{{ $item->id }}"
                 @click="openDetails(@js($itemData))"
                 :class="selectedIds.includes({{ (int)$item->id }}) ? 'border-indigo-600 ring-2 ring-indigo-500 shadow-md' : 'border-gray-200 dark:border-gray-700/80 shadow-sm'"
                 class="group relative bg-white dark:bg-gray-800 rounded-xl overflow-hidden border hover:shadow-md transition-all cursor-pointer aspect-square flex flex-col">
                
                {{-- Multi-Select Checkbox (Instant Alpine Toggle - 0ms Latency) --}}
                <div class="absolute top-2 left-2 z-20" @click.stop="toggleSelect({{ (int)$item->id }})">
                    <button type="button"
                            :class="selectedIds.includes({{ (int)$item->id }}) ? 'bg-indigo-600 text-white shadow-sm ring-2 ring-white' : 'bg-black/40 text-transparent hover:bg-black/60 group-hover:text-white border border-white/50'"
                            class="w-6 h-6 rounded-lg flex items-center justify-center transition-all">
                        <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                    </button>
                </div>

                {{-- Image Element with Auto-Fallback --}}
                <img src="{{ $mediaUrl }}"
                     alt="{{ $altDisplay }}"
                     onerror="if (this.src !== '{{ $fallbackUrl }}') { this.src = '{{ $fallbackUrl }}'; }"
                     class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
                     loading="lazy">

                {{-- Hover Details Overlay --}}
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity p-2.5 flex flex-col justify-between text-white pointer-events-none">
                    <div class="flex items-center justify-end">
                        <span class="text-[10px] font-mono px-1.5 py-0.5 rounded bg-black/60">
                            {{ $item->formatted_size }}
                        </span>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold truncate leading-tight">{{ $item->original_name ?? $item->filename }}</p>
                        <p class="text-[9px] text-indigo-200 truncate mt-0.5">Alt: {{ $altDisplay }}</p>
                        <span class="text-[9px] text-gray-300 block mt-1">Click to view &amp; customize Alt</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-16 text-center bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700">
                <div class="w-16 h-16 rounded-full bg-gray-100 dark:bg-gray-700 mx-auto flex items-center justify-center text-2xl mb-3">
                    📷
                </div>
                <h3 class="font-bold text-sm text-gray-800 dark:text-gray-200">No media found</h3>
                <p class="text-xs text-gray-400 mt-1">Drag and drop images anywhere or click browse to start your media library.</p>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $mediaItems->links() }}
    </div>

    {{-- Instant Inspection & Alt Editor Modal (Opens in 0ms using Alpine) --}}
    <div x-show="activeItem !== null"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto bg-black/60 backdrop-blur-sm flex items-center justify-center p-4"
         style="display: none;">
        
        <div class="bg-white dark:bg-gray-800 rounded-2xl max-w-2xl w-full overflow-hidden shadow-2xl border border-gray-100 dark:border-gray-700 relative"
             @click.outside="closeDetails()">
            
            {{-- Close button --}}
            <button @click="closeDetails()" class="absolute top-4 right-4 z-10 w-8 h-8 rounded-full bg-gray-900/60 hover:bg-gray-900 text-white flex items-center justify-center text-sm transition">
                ✕
            </button>

            <div class="grid grid-cols-1 md:grid-cols-2" x-if="activeItem">
                {{-- Preview image --}}
                <div class="aspect-square bg-gray-100 dark:bg-gray-900 flex items-center justify-center p-4">
                    <img :src="activeItem?.url"
                         :alt="editingAlt || activeItem?.original_name || activeItem?.filename"
                         :onerror="`if (this.src !== '${activeItem?.fallbackUrl}') { this.src = '${activeItem?.fallbackUrl}'; }`"
                         class="max-h-full max-w-full object-contain rounded-lg">
                </div>

                {{-- Image Metadata, Alt Editor & Actions --}}
                <div class="p-6 flex flex-col justify-between space-y-4">
                    <div class="space-y-4">
                        <div>
                            <span class="text-[10px] uppercase font-bold tracking-widest text-indigo-600 dark:text-indigo-400 block mb-1">Asset Details</span>
                            <h3 class="font-bold text-base text-gray-900 dark:text-white break-words" x-text="activeItem?.original_name || activeItem?.filename">
                            </h3>
                        </div>

                        {{-- Alt Tag Customization Input --}}
                        <div class="bg-indigo-50/50 dark:bg-indigo-950/30 p-3.5 rounded-xl border border-indigo-100 dark:border-indigo-900/40">
                            <div class="flex items-center justify-between mb-1">
                                <label class="text-[11px] font-bold text-gray-800 dark:text-gray-200 flex items-center gap-1.5">
                                    <span>Alt Text (SEO &amp; Accessibility)</span>
                                </label>
                                <span x-show="altSaved" class="text-[10px] font-bold text-emerald-600 dark:text-emerald-400">✓ Saved</span>
                            </div>
                            <p class="text-[10px] text-gray-500 dark:text-gray-400 mb-2">Default is the image title. Customize to optimize SEO and search engines.</p>
                            <div class="flex gap-1.5">
                                <input type="text"
                                       x-model="editingAlt"
                                       placeholder="e.g. Silk Embroidered Kurta with Handcrafted Jewelry"
                                       class="w-full text-xs p-2 rounded-lg bg-white dark:bg-gray-900 border border-indigo-200 dark:border-indigo-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                                <button type="button"
                                        @click="$wire.saveAltText(activeItem.id, editingAlt); altSaved = true;"
                                        class="px-3.5 py-2 rounded-lg text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 flex-shrink-0 transition active:scale-95">
                                    Save
                                </button>
                            </div>
                        </div>

                        {{-- Metadata attributes --}}
                        <div class="space-y-2 text-xs text-gray-600 dark:text-gray-300">
                            <div class="flex justify-between py-1 border-b border-gray-100 dark:border-gray-700">
                                <span class="text-gray-400">File Size:</span>
                                <span class="font-medium" x-text="activeItem?.formatted_size"></span>
                            </div>
                            <div class="flex justify-between py-1 border-b border-gray-100 dark:border-gray-700">
                                <span class="text-gray-400">File Type:</span>
                                <span class="font-mono text-[11px]" x-text="activeItem?.mime_type"></span>
                            </div>
                            <div class="flex justify-between py-1 border-b border-gray-100 dark:border-gray-700">
                                <span class="text-gray-400">Uploaded:</span>
                                <span x-text="activeItem?.created_at"></span>
                            </div>
                        </div>

                        {{-- URL Copy Box --}}
                        <div>
                            <label class="text-[11px] font-semibold text-gray-500 block mb-1">Direct Image URL</label>
                            <div class="flex items-center gap-1.5">
                                <input type="text" readonly :value="activeItem?.url" id="media-url-input"
                                       class="w-full text-xs font-mono p-2 rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300">
                                <button type="button"
                                        @click="navigator.clipboard.writeText(activeItem?.url); copySuccess = true; setTimeout(() => copySuccess = false, 2000)"
                                        class="px-3 py-2 rounded-lg text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 flex-shrink-0 transition">
                                    <span x-show="!copySuccess">Copy</span>
                                    <span x-show="copySuccess" class="text-emerald-300">✓ Done</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Modal Action Buttons --}}
                    <div class="pt-4 border-t border-gray-100 dark:border-gray-700 flex items-center justify-between">
                        <button type="button"
                                @click="if (confirm('Are you sure you want to delete this media file permanently?')) { $wire.deleteMedia(activeItem.id); closeDetails(); }"
                                class="text-xs text-red-600 hover:text-red-700 font-semibold flex items-center gap-1.5 transition active:scale-95">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Delete
                        </button>
                        <button type="button" @click="closeDetails()" class="px-4 py-2 rounded-lg text-xs font-semibold bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 hover:bg-gray-200 transition">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
