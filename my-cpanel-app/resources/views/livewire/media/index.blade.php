<?php

use Livewire\Volt\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use App\Models\SiteMedia;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

new class extends Component {
    use WithFileUploads, WithPagination;

    public $search = '';
    public $folder = 'all';
    public $uploads = [];
    public $selectedMediaId = null;

    public function mount(): void
    {
        SiteMedia::syncExistingPublicImages();
    }

    public function updatedUploads(): void
    {
        $this->validate([
            'uploads.*' => 'image|max:10240', // 10MB
        ]);

        foreach ($this->uploads as $file) {
            $originalName = $file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();
            $safeName = Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) . '-' . time() . '.' . $extension;

            // Store in storage/app/public/media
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
        }

        $this->uploads = [];
        session()->flash('message', 'Images uploaded and added to library successfully.');
    }

    public function openDetails($id): void
    {
        $this->selectedMediaId = $id;
    }

    public function closeDetails(): void
    {
        $this->selectedMediaId = null;
    }

    public function deleteMedia($id): void
    {
        $media = SiteMedia::find($id);
        if ($media) {
            if (str_starts_with($media->url, '/storage/media/')) {
                $storagePath = str_replace('/storage/', '', $media->url);
                Storage::disk('public')->delete($storagePath);
            }
            $media->delete();
            $this->selectedMediaId = null;
            session()->flash('message', 'Media file removed from library.');
        }
    }

    public function with(): array
    {
        try {
            if (!\Illuminate\Support\Facades\Schema::hasTable('site_media')) {
                \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
            }
        } catch (\Throwable $e) {
            // Ignore
        }

        try {
            $query = SiteMedia::latest();

            if (!empty($this->search)) {
                $query->where(function($q) {
                    $q->where('filename', 'like', '%' . $this->search . '%')
                      ->orWhere('original_name', 'like', '%' . $this->search . '%');
                });
            }

            if ($this->folder !== 'all') {
                $query->where('folder', $this->folder);
            }

            $selectedItem = $this->selectedMediaId ? SiteMedia::find($this->selectedMediaId) : null;

            return [
                'mediaItems' => $query->paginate(24),
                'selectedItem' => $selectedItem,
                'totalCount' => SiteMedia::count(),
            ];
        } catch (\Throwable $e) {
            return [
                'mediaItems' => new \Illuminate\Pagination\LengthAwarePaginator([], 0, 24),
                'selectedItem' => null,
                'totalCount' => 0,
            ];
        }
    }
};
?>

<div class="space-y-6" x-data="{ copySuccess: false }">
    {{-- Header Banner --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
        <div>
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-indigo-50 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-400 flex items-center justify-center font-bold text-lg">
                    🖼️
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white">Media Library</h2>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Store, manage, and reuse photos across clothes, jewelry, banners, and pages.</p>
                </div>
            </div>
        </div>

        {{-- Upload Action Button --}}
        <div>
            <label class="cursor-pointer inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider text-white shadow-md transition-all hover:shadow-lg bg-indigo-600 hover:bg-indigo-700">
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
            <span>{{ session('message') }}</span>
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

    {{-- Drag & Drop / Upload From Folder Dropzone --}}
    <label class="cursor-pointer border-2 border-dashed border-indigo-300 dark:border-indigo-700 hover:border-indigo-500 rounded-2xl p-6 flex flex-col sm:flex-row items-center justify-center gap-4 bg-white dark:bg-gray-800 transition-all hover:bg-indigo-50/20 group text-center sm:text-left">
        <div class="w-12 h-12 rounded-2xl bg-indigo-50 dark:bg-indigo-900/40 flex items-center justify-center text-indigo-600 dark:text-indigo-400 group-hover:scale-110 transition-transform flex-shrink-0">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
            </svg>
        </div>
        <div>
            <div class="text-sm font-semibold text-gray-800 dark:text-gray-200">
                Drag &amp; drop images here, or <span class="text-indigo-600 dark:text-indigo-400 underline font-bold">browse folders to upload</span>
            </div>
            <p class="text-xs text-gray-400 mt-0.5">Supports PNG, JPG, WEBP, SVG up to 10MB each. Images are instantly available across products and settings.</p>
        </div>
        <input type="file" wire:model="uploads" multiple accept="image/*" class="hidden">
    </label>

    {{-- Filter & Search Toolbar --}}
    <div class="flex flex-col sm:flex-row items-center justify-between gap-3 bg-white dark:bg-gray-800 p-4 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
        <div class="relative w-full sm:w-80">
            <svg class="w-4 h-4 text-gray-400 absolute left-3 top-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 1114 0z"/>
            </svg>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search images by name..."
                   class="w-full pl-9 pr-4 py-2 text-xs rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-900/50 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        </div>

        <div class="flex items-center gap-2 w-full sm:w-auto justify-end text-xs text-gray-500">
            <span class="font-medium text-gray-700 dark:text-gray-300">{{ $totalCount }}</span> assets in library
        </div>
    </div>

    {{-- Media Grid --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
        @forelse($mediaItems as $item)
            <div wire:key="media-{{ $item->id }}"
                 wire:click="openDetails({{ $item->id }})"
                 class="group relative bg-white dark:bg-gray-800 rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700/80 shadow-sm hover:shadow-md transition-all cursor-pointer aspect-square flex flex-col">
                <img src="{{ $item->url }}"
                     alt="{{ $item->original_name ?? $item->filename }}"
                     class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
                     loading="lazy">

                {{-- Hover Details Overlay --}}
                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity p-2 flex flex-col justify-between text-white">
                    <span class="text-[10px] font-mono px-1.5 py-0.5 rounded bg-black/50 self-start">
                        {{ $item->formatted_size }}
                    </span>
                    <div>
                        <p class="text-[11px] font-semibold truncate leading-tight">{{ $item->original_name ?? $item->filename }}</p>
                        <span class="text-[9px] text-gray-300">Click to view &amp; copy URL</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-16 text-center bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700">
                <div class="w-16 h-16 rounded-full bg-gray-100 dark:bg-gray-700 mx-auto flex items-center justify-center text-2xl mb-3">
                    📷
                </div>
                <h3 class="font-bold text-sm text-gray-800 dark:text-gray-200">No media found</h3>
                <p class="text-xs text-gray-400 mt-1">Upload photos using the button above to start your media collection.</p>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $mediaItems->links() }}
    </div>

    {{-- Details / Inspection Modal --}}
    @if($selectedItem)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-black/60 backdrop-blur-sm flex items-center justify-center p-4"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100">
            <div class="bg-white dark:bg-gray-800 rounded-2xl max-w-2xl w-full overflow-hidden shadow-2xl border border-gray-100 dark:border-gray-700 relative">
                {{-- Close button --}}
                <button wire:click="closeDetails" class="absolute top-4 right-4 z-10 w-8 h-8 rounded-full bg-gray-900/60 hover:bg-gray-900 text-white flex items-center justify-center text-sm">
                    ✕
                </button>

                <div class="grid grid-cols-1 md:grid-cols-2">
                    {{-- Preview image --}}
                    <div class="aspect-square bg-gray-100 dark:bg-gray-900 flex items-center justify-center p-4">
                        <img src="{{ $selectedItem->url }}" alt="{{ $selectedItem->filename }}" class="max-h-full max-w-full object-contain rounded-lg">
                    </div>

                    {{-- Image Metadata & Actions --}}
                    <div class="p-6 flex flex-col justify-between space-y-4">
                        <div>
                            <span class="text-[10px] uppercase font-bold tracking-widest text-indigo-600 dark:text-indigo-400 block mb-1">Asset Details</span>
                            <h3 class="font-bold text-base text-gray-900 dark:text-white break-words">
                                {{ $selectedItem->original_name ?? $selectedItem->filename }}
                            </h3>

                            <div class="mt-4 space-y-2 text-xs text-gray-600 dark:text-gray-300">
                                <div class="flex justify-between py-1 border-b border-gray-100 dark:border-gray-700">
                                    <span class="text-gray-400">File Size:</span>
                                    <span class="font-medium">{{ $selectedItem->formatted_size }}</span>
                                </div>
                                <div class="flex justify-between py-1 border-b border-gray-100 dark:border-gray-700">
                                    <span class="text-gray-400">File Type:</span>
                                    <span class="font-mono text-[11px]">{{ $selectedItem->mime_type ?? 'Image' }}</span>
                                </div>
                                <div class="flex justify-between py-1 border-b border-gray-100 dark:border-gray-700">
                                    <span class="text-gray-400">Uploaded:</span>
                                    <span>{{ $selectedItem->created_at->format('M d, Y') }}</span>
                                </div>
                            </div>

                            {{-- URL Copy Box --}}
                            <div class="mt-4">
                                <label class="text-[11px] font-semibold text-gray-500 block mb-1">Direct Image URL</label>
                                <div class="flex items-center gap-1.5">
                                    <input type="text" readonly value="{{ $selectedItem->url }}" id="media-url-input"
                                           class="w-full text-xs font-mono p-2 rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300">
                                    <button type="button"
                                            @click="navigator.clipboard.writeText('{{ $selectedItem->url }}'); copySuccess = true; setTimeout(() => copySuccess = false, 2000)"
                                            class="px-3 py-2 rounded-lg text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 flex-shrink-0 transition">
                                        <span x-show="!copySuccess">Copy</span>
                                        <span x-show="copySuccess" class="text-emerald-300">✓ Done</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="pt-4 border-t border-gray-100 dark:border-gray-700 flex items-center justify-between">
                            <button type="button"
                                    wire:click="deleteMedia({{ $selectedItem->id }})"
                                    wire:confirm="Are you sure you want to delete this media item from the library?"
                                    class="text-xs text-red-600 hover:text-red-700 font-semibold flex items-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                Delete
                            </button>
                            <button type="button" wire:click="closeDetails" class="px-4 py-2 rounded-lg text-xs font-semibold bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 hover:bg-gray-200">
                                Close
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
