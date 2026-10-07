<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;

class SiteMedia extends Model
{
    use HasFactory;

    protected $table = 'site_media';

    protected $fillable = [
        'filename',
        'original_name',
        'url',
        'disk',
        'mime_type',
        'size',
        'folder',
    ];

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
     * Auto-sync any images found in public/images/ so existing site assets are immediately in the library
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

            $publicImagesDir = public_path('images');
            if (!File::isDirectory($publicImagesDir)) {
                return;
            }

            $files = File::files($publicImagesDir);
            foreach ($files as $file) {
                $filename = $file->getFilename();
                $extension = strtolower($file->getExtension());

                if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'svg', 'gif'])) {
                    continue;
                }

                $url = '/images/' . $filename;
                self::firstOrCreate(
                    ['url' => $url],
                    [
                        'filename' => $filename,
                        'original_name' => ucwords(str_replace(['-', '_', '.' . $extension], [' ', ' ', ''], $filename)),
                        'disk' => 'public',
                        'mime_type' => 'image/' . ($extension === 'jpg' ? 'jpeg' : $extension),
                        'size' => $file->getSize(),
                        'folder' => 'site-assets',
                    ]
                );
            }
        } catch (\Throwable $e) {
            // Gracefully catch any query exceptions
        }
    }
}
  