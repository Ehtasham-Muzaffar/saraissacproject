<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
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
        $bytes = (int) $this->size;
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
     * Fast & resilient file storage across all targets (local storage, public mirror, cPanel)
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
        if (!is_dir($targetStorageDir)) {
            @mkdir($targetStorageDir, 0755, true);
        }

        // Store file
        if (method_exists($file, 'storeAs')) {
            $file->storeAs('media', $safeName, 'public');
        } else {
            Storage::disk('public')->put($relPath, file_get_contents($file->getRealPath()));
        }

        $realPath = storage_path('app/public/' . $relPath);
        if (!file_exists($realPath) && method_exists($file, 'getRealPath') && file_exists($file->getRealPath())) {
            @copy($file->getRealPath(), $realPath);
        }

        // 2. Direct copy for instant web serving without symlink overhead
        $publicStorageMediaDir = public_path('storage/media');
        if (!is_dir($publicStorageMediaDir)) {
            @mkdir($publicStorageMediaDir, 0755, true);
        }
        if (file_exists($realPath)) {
            @copy($realPath, $publicStorageMediaDir . '/' . $safeName);
        }

        $publicImagesDir = public_path('images');
        if (!is_dir($publicImagesDir)) {
            @mkdir($publicImagesDir, 0755, true);
        }
        if (file_exists($realPath)) {
            @copy($realPath, $publicImagesDir . '/' . $safeName);
        }

        // 3. cPanel live server compatibility: mirror to public_html/
        $cpanelPublicHtml = base_path('../public_html');
        if (is_dir($cpanelPublicHtml)) {
            $cpanelStorageMedia = $cpanelPublicHtml . '/storage/media';
            $cpanelImages = $cpanelPublicHtml . '/images';
            if (!is_dir($cpanelStorageMedia)) {
                @mkdir($cpanelStorageMedia, 0755, true);
            }
            if (!is_dir($cpanelImages)) {
                @mkdir($cpanelImages, 0755, true);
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
     * Batch delete multiple media items and their physical files in one fast query
     */
    public static function deleteBatch(array $ids): int
    {
        if (empty($ids)) {
            return 0;
        }

        $items = self::whereIn('id', $ids)->get();
        if ($items->isEmpty()) {
            return 0;
        }

        $cpanelPublicHtml = base_path('../public_html');
        $hasCpanel = is_dir($cpanelPublicHtml);

        foreach ($items as $item) {
            $filename = $item->filename;
            $relUrl = ltrim(str_replace('/storage/', '', $item->url), '/');

            // Storage disk cleanup
            try {
                Storage::disk('public')->delete([$relUrl, 'media/' . $filename]);
            } catch (\Throwable $e) {}

            // Direct file unlinks
            $files = [
                storage_path('app/public/' . $relUrl),
                storage_path('app/public/media/' . $filename),
                public_path('storage/' . $relUrl),
                public_path('storage/media/' . $filename),
                public_path('images/' . $filename),
            ];

            if ($hasCpanel) {
                $files[] = $cpanelPublicHtml . '/storage/' . $relUrl;
                $files[] = $cpanelPublicHtml . '/storage/media/' . $filename;
                $files[] = $cpanelPublicHtml . '/images/' . $filename;
            }

            foreach ($files as $filePath) {
                if (!empty($filePath) && file_exists($filePath) && !is_dir($filePath)) {
                    @unlink($filePath);
                }
            }
        }

        return self::whereIn('id', $ids)->delete();
    }

    /**
     * Delete media record and associated physical files
     */
    public function deletePhysicalFile(): void
    {
        self::deleteBatch([$this->id]);
    }

    /**
     * Auto-sync existing images only when needed (fast & cached)
     */
    public static function syncExistingPublicImages(bool $force = false): void
    {
        try {
            if (!Schema::hasTable('site_media')) {
                Artisan::call('migrate', ['--force' => true]);
                return;
            }

            // High Performance: If already populated and not forcing, skip scanning disk
            if (!$force && self::exists()) {
                return;
            }

            $existingUrls = self::pluck('url')->flip()->all();
            $existingFilenames = self::pluck('filename')->flip()->all();
            $batch = [];
            $now = now();

            // Sync from public/images
            $publicImagesDir = public_path('images');
            if (is_dir($publicImagesDir)) {
                $files = File::files($publicImagesDir);
                foreach ($files as $file) {
                    $filename = $file->getFilename();
                    $extension = strtolower($file->getExtension());

                    if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'svg', 'gif'])) {
                        continue;
                    }

                    $url = '/images/' . $filename;
                    if (isset($existingUrls[$url]) || isset($existingFilenames[$filename])) {
                        continue;
                    }

                    $title = ucwords(str_replace(['-', '_', '.' . $extension], [' ', ' ', ''], $filename));
                    $batch[] = [
                        'filename' => $filename,
                        'original_name' => $title,
                        'alt' => $title,
                        'url' => $url,
                        'disk' => 'public',
                        'mime_type' => 'image/' . ($extension === 'jpg' ? 'jpeg' : $extension),
                        'size' => $file->getSize(),
                        'folder' => 'site-assets',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                    $existingUrls[$url] = true;
                    $existingFilenames[$filename] = true;
                }
            }

            // Sync from storage/app/public/media
            $storageMediaDir = storage_path('app/public/media');
            if (is_dir($storageMediaDir)) {
                $files = File::files($storageMediaDir);
                foreach ($files as $file) {
                    $filename = $file->getFilename();
                    $extension = strtolower($file->getExtension());

                    if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'svg', 'gif'])) {
                        continue;
                    }

                    $url = '/storage/media/' . $filename;
                    if (isset($existingUrls[$url]) || isset($existingFilenames[$filename])) {
                        continue;
                    }

                    $title = ucwords(str_replace(['-', '_', '.' . $extension], [' ', ' ', ''], $filename));
                    $batch[] = [
                        'filename' => $filename,
                        'original_name' => $title,
                        'alt' => $title,
                        'url' => $url,
                        'disk' => 'public',
                        'mime_type' => 'image/' . ($extension === 'jpg' ? 'jpeg' : $extension),
                        'size' => $file->getSize(),
                        'folder' => 'uploads',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                    $existingUrls[$url] = true;
                    $existingFilenames[$filename] = true;
                }
            }

            if (!empty($batch)) {
                self::insert($batch);
            }
        } catch (\Throwable $e) {
            // Gracefully catch query exceptions
        }
    }
}
