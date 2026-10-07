<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Product extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'sku',
        'image_path',
        'description',
        'fabric',
        'season',
        'price',
        'sale_price',
        'cost',
        'stock',
        'is_active',
        'seo_title',
        'seo_description',
    ];

    /**
     * Get the primary image URL, normalized so it works reliably on both localhost and production
     */
    public function getFirstMediaUrl(string $collectionName = 'images', string $conversionName = ''): string
    {
        $media = $this->getFirstMedia($collectionName);
        if ($media) {
            // 1. Check direct public static image first (bypasses shared hosting symlink blocks)
            $directFilename = $media->file_name;
            if ($directFilename && (file_exists(public_path('images/' . $directFilename)) || (is_dir(base_path('../public_html')) && file_exists(base_path('../public_html/images/' . $directFilename))))) {
                return '/images/' . $directFilename;
            }

            $url = $media->getUrl($conversionName);
            if (!empty($url)) {
                // Strip scheme + host if it starts with localhost or non-relative domain to guarantee it loads
                if (preg_match('/\/storage\/.*$/', $url, $matches)) {
                    return $matches[0];
                }
                return $url;
            }
        }

        // 2. Check image_path if chosen from Media Library or seeder
        if (!empty($this->image_path)) {
            $base = basename($this->image_path);
            if (file_exists(public_path('images/' . $base)) || (is_dir(base_path('../public_html')) && file_exists(base_path('../public_html/images/' . $base)))) {
                return '/images/' . $base;
            }
            return $this->image_path;
        }

        // 3. Fallback default image
        return '/images/product-gold-necklace.png';
    }

    public function getImageUrlAttribute(): string
    {
        return $this->getFirstMediaUrl('images');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function inventoryLogs(): HasMany
    {
        return $this->hasMany(InventoryLog::class);
    }
}

