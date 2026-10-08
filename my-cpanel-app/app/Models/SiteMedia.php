<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SiteMedia extends Model
{
    use HasFactory;

    protected $table = 'site_media';

    protected $fillable = [
        'filename',
        'original_name',
        'alt',
        'url',
        'disk',
        'mime_type',
        'size',
        'folder',
    ];

    /**
     * Get alt attribute, falling back to original name or formatted filename
     */
    public function getAltAttribute($value): string
    {
        if (!empty($value)) {
            return $value;
        }

        if (!empty($this->original_name)) {
            return $this->original_name;
        }

        if (!empty($this->filename)) {
            $base = pathinfo($this->filename, PATHINFO_FILENAME);
            return ucwords(str_replace(['-', '_'], ' ', $base));
        }

        return 'Sara & Issac';
    }

    public function getFormattedSizeAttribute(): string
    {
        $bytes = $this->size;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        } elseif ($bytes > 0) {
            return $bytes . ' B';
        }
        return '—';
    }

    /**
     * Store an uploaded file across all target storage locations (local & cPanel live)
     */
    public static function storeUploadedFile($file, string $folder = 'uploads', ?string $customAlt = null): self
    {
        $originalName = method_exists($file, 'getClientOriginalName')
            ? $file->getClientOriginalName()
            : basename((string) $file);

        $extension = method_exists($file, 'getClientOriginalExtension')
            ? $file->getClientOriginalExtension()
            : pathinfo($originalName, PATHINFO_EXTENSION);

        $extension = strtolower($extension ?: 'jpg');
        $rawName = pathinfo($originalName, PATHINFO_FILENAME);
        $title = ucwords(str_replace(['-', '_'], ' ', $rawName));
        $safeName = Str::slug($rawName) . '-' . time() . '-' . Str::random(4) . '.' . $extension;

        // 1. Primary storage: storage/app/public/media
        $relPath = 'media/' . $safeName;
        $url = '/storage/' . $relPath;

        $targetStorageDir = storage_path('app/public/media');
        if (!File::isDirectory($targetStorageDir)) {
            File::makeDirectory($targetStorageDir, 0755, true, true);
        }

        // Store via Laravel Storage disk
        if (method_exists($file, 'storeAs')) {
            $file->storeAs('media', $safeName, 'public');
        } else {
            Storage::disk('public')->put($relPath, file_get_contents($file->getRealPath()));
        }

        $realPath = storage_path('app/public/' . $relPath);
        if (!file_exists($realPath) && method_exists($file, 'getRealPath') && file_exists($file->getRealPath())) {
            @copy($file->getRealPath(), $realPath);
        }

        // 2. Direct copy to public_path('storage/media') & public_path('images') for bulletproof direct web serving
        $publicStorageMediaDir = public_path('storage/media');
        if (!File::isDirectory($publicStorageMediaDir)) {
            @File::makeDirectory($publicStorageMediaDir, 0755, true, true);
        }
        if (file_exists($realPath)) {
            @copy($realPath, $publicStorageMediaDir . '/' . $safeName);
        }

        $publicImagesDir = public_path('images');
        if (!File::isDirectory($publicImagesDir)) {
            @File::makeDirectory($publicImagesDir, 0755, true, true);
        }
        if (file_exists($realPath)) {
            @copy($realPath, $publicImagesDir . '/' . $safeName);
        }

        // 3. cPanel live server compatibility: also mirror to public_html/
        $cpanelPublicHtml = base_path('../public_html');
        if (File::isDirectory($cpanelPublicHtml)) {
            $cpanelStorageMedia = $cpanelPublicHtml . '/storage/media';
            $cpanelImages = $cpanelPublicHtml . '/images';
            if (!File::isDirectory($cpanelStorageMedia)) {
                @File::makeDirectory($cpanelStorageMedia, 0755, true, true);
            }
            if (!File::isDirectory($cpanelImages)) {
                @File::makeDirectory($cpanelImages, 0755, true, true);
            }
            if (file_exists($realPath)) {
                @copy($realPath, $cpanelStorageMedia . '/' . $safeName);
                @copy($realPath, $cpanelImages . '/' . $safeName);
            }
        }

        $fileSize = method_exists($file, 'getSize') ? $file->getSize() : (file_exists($realPath) ? filesize($realPath) : 0);
        $mimeType = method_exists($file, 'getMimeType') ? $file->getMimeType() : 'image/' . ($extension === 'jpg' ? 'jpeg' : $extension);

        return self::create([
            'filename' => $safeName,
            'original_name' => $title,
            'alt' => !empty($customAlt) ? trim($customAlt) : $title,
            'url' => $url,
            'disk' => 'public',
            'mime_type' => $mimeType,
            'size' => $fileSize,
            'folder' => $folder,
        ]);
    }

    /**
     * Delete media record and associated physical files
     */
    public function deletePhysicalFile(): void
    {
        $filename = $this->filename;
        $relUrl = ltrim(str_replace('/storage/', '', $this->url), '/');

        // Delete from storage disk
        try {
            Storage::disk('public')->delete($relUrl);
            Storage::disk('public')->delete('media/' . $filename);
        } catch (\Throwable $e) {}

        // Delete from local filesystem paths
        $pathsToDelete = [
            storage_path('app/public/' . $relUrl),
            storage_path('app/public/media/' . $filename),
            public_path('storage/' . $relUrl),
            public_path('storage/media/' . $filename),
            public_path('images/' . $filename),
            base_path('../public_html/storage/' . $relUrl),
            base_path('../public_html/storage/media/' . $filename),
            base_path('../public_html/images/' . $filename),
        ];

        foreach ($pathsToDelete as $path) {
            if (!empty($path) && file_exists($path) && !is_dir($path)) {
                @unlink($path);
            }
        }

        $this->delete();
    }

    /**
     * Auto-sync any images found in public/images/ and storage/app/public/media
     */
    public static function syncExistingPublicImages(): void
    {
        try {
            if (!Schema::hasTable('site_media')) {
                Artisan::call('migrate', ['--force' => true]);
            }
        } catch (\Throwable $e) {
            // Ignore
        }

        try {
            if (!Schema::hasTable('site_media')) {
                return;
            }

            // Sync from public/images
            $publicImagesDir = public_path('images');
            if (File::isDirectory($publicImagesDir)) {
                $files = File::files($publicImagesDir);
                foreach ($files as $file) {
                    $filename = $file->getFilename();
                    $extension = strtolower($file->getExtension());

                    if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'svg', 'gif'])) {
                        continue;
                    }

                    $url = '/images/' . $filename;
                    $title = ucwords(str_replace(['-', '_', '.' . $extension], [' ', ' ', ''], $filename));
                    
                    $existing = self::where('url', $url)->orWhere('filename', $filename)->first();
                    if ($existing) {
                        if (empty($existing->alt)) {
                            $existing->update(['alt' => $existing->original_name ?: $title]);
                        }
                    } else {
                        self::create([
                            'filename' => $filename,
                            'original_name' => $title,
                            'alt' => $title,
                            'url' => $url,
                            'disk' => 'public',
                            'mime_type' => 'image/' . ($extension === 'jpg' ? 'jpeg' : $extension),
                            'size' => $file->getSize(),
                            'folder' => 'site-assets',
                        ]);
                    }
                }
            }

            // Sync from storage/app/public/media
            $storageMediaDir = storage_path('app/public/media');
            if (File::isDirectory($storageMediaDir)) {
                $files = File::files($storageMediaDir);
                foreach ($files as $file) {
                    $filename = $file->getFilename();
                    $extension = strtolower($file->getExtension());

                    if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'svg', 'gif'])) {
                        continue;
                    }

                    $url = '/storage/media/' . $filename;
                    $title = ucwords(str_replace(['-', '_', '.' . $extension], [' ', ' ', ''], $filename));

                    $existing = self::where('url', $url)->orWhere('filename', $filename)->first();
                    if ($existing) {
                        if (empty($existing->alt)) {
                            $existing->update(['alt' => $existing->original_name ?: $title]);
                        }
                    } else {
                        self::create([
                            'filename' => $filename,
                            'original_name' => $title,
                            'alt' => $title,
                            'url' => $url,
                            'disk' => 'public',
                            'mime_type' => 'image/' . ($extension === 'jpg' ? 'jpeg' : $extension),
                            'size' => $file->getSize(),
                            'folder' => 'uploads',
                        ]);
                    }
                }
            }
        } catch (\Throwable $e) {
            // Gracefully catch any query exceptions
        }
    }
}
