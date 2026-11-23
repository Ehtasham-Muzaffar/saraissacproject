<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\SiteMedia;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class WhatsAppCatalogSeeder extends Seeder
{
    public function run(): void
    {
        // Locate or create the Clothes category
        $catClothes = Category::where('slug', 'clothes')
            ->orWhere('slug', 'like', '%cloth%')
            ->orWhere('name', 'like', '%cloth%')
            ->first();

        if (!$catClothes) {
            $catClothes = Category::create([
                'name' => 'Clothes & Pret',
                'slug' => 'clothes',
                'is_active' => true,
            ]);
        }

        // 10 products extracted from WhatsApp Catalog (wa.me/c/923001059519)
        // Ordered so featured high-res studio sets appear first on latest() queries
        $products = [
            [
                'name' => '2-Piece Suit',
                'slug' => '2-piece-suit',
                'sku' => 'DBM-2PS-011',
                'price' => 3000,
                'fabric' => 'Lawn',
                'season' => 'Summer',
                'stock' => 15,
                'description' => "Elegant 2-Piece Suit by Design by Meenu.\n\nUpgrade your wardrobe with this timeless floral-printed stitched kurta paired with classic solid black trousers. Perfect for a graceful, classy, and effortless look.",
                'images' => ['catalog-2-piece-suit.jpg'],
            ],
            [
                'name' => 'Berry Blush',
                'slug' => 'berry-blush',
                'sku' => 'DBM-BBL-010',
                'price' => 3000,
                'fabric' => 'Lawn',
                'season' => 'Summer',
                'stock' => 15,
                'description' => "Elegant 2-Piece Suit by Design by Meenu.\n\nUpgrade your wardrobe with this rich berry-magenta stitched kurta and matching straight trouser set. Perfect for a graceful, classy, and effortless look.",
                'images' => ['catalog-berry-blush.jpg'],
            ],
            [
                'name' => 'Winter Khadar Collection',
                'slug' => 'winter-khadar-collection',
                'sku' => 'DBM-WKC-005',
                'price' => 4500,
                'fabric' => 'Khaddar',
                'season' => 'Winter',
                'stock' => 12,
                'description' => "3-piece khadar suit from our Winter Collection.\n\nCrafted in warm, breathable khaddar featuring an emerald botanical-printed kurta paired with a coordinated bordered dupatta and solid straight trouser.",
                'images' => ['catalog-winter-khadar-collection.jpg'],
            ],
            [
                'name' => 'Princess Corset',
                'slug' => 'princess-corset',
                'sku' => 'DBM-PRC-002',
                'price' => 4000,
                'fabric' => 'Cotton',
                'season' => 'Festive',
                'stock' => 10,
                'description' => "Princess Corset dress by Design by Meenu.\n\nA regal deep crimson floor-length silhouette accented with an ivory lace-up corset bodice, square gathered neckline, and softly ruffled bell sleeves.",
                'images' => ['catalog-princess-corset.jpg'],
            ],
            [
                'name' => 'The Side-Button Chic',
                'slug' => 'the-side-button-chic',
                'sku' => 'DBM-SBC-004',
                'price' => 4000,
                'fabric' => 'Georgette',
                'season' => 'All Season',
                'stock' => 14,
                'description' => "The Side-Button Chic by Meenu — 2pc Stitched.\n\n• Fabric: Soft Self-Striped Georgette\n• Color: Deep Maroon / Burgundy\n• Detail: Signature 3 side buttons paired with wide-leg trousers",
                'images' => ['catalog-the-side-button-chic.jpg'],
            ],
            [
                'name' => 'Urban Alphabet Co-Ord',
                'slug' => 'urban-alphabet-co-ord',
                'sku' => 'DBM-UAC-003',
                'price' => 3500,
                'fabric' => 'Silk',
                'season' => 'All Season',
                'stock' => 15,
                'description' => "Effortlessly chic and modern, this 2-piece set is crafted from premium silk featuring a trendy alphabet print. Styled with a sleek high-low shirt (shorter in front, longer at the back) paired with comfortable wide-leg box-cut trousers. Perfect for a sophisticated day-to-night look.\n\n• Fabric: Premium Silk\n• Style: High-Low Shirt & Wide-Leg Box-Cut Trouser\n• Brand: Design by Meenu",
                'images' => ['catalog-urban-alphabet-co-ord.jpg'],
            ],
            [
                'name' => '2 Piece Co-ord',
                'slug' => '2-piece-co-ord',
                'sku' => 'DBM-2PC-009',
                'price' => 3000,
                'fabric' => 'Cotton',
                'season' => 'Summer',
                'stock' => 18,
                'description' => "2 Piece Co-ord by Design by Meenu.\n\n• Band Collar Kurta with cuff sleeves\n• Matching Straight Trouser\n• Clean, simple & office perfect",
                'images' => ['catalog-2-piece-co-ord.jpg'],
            ],
            [
                'name' => 'Blush Bloom',
                'slug' => 'blush-bloom',
                'sku' => 'DBM-BLM-008',
                'price' => 4200,
                'fabric' => 'Lawn',
                'season' => 'Summer',
                'stock' => 16,
                'description' => "3 Piece Lawn Suit in Baby Pink.\n\n• Plain Kurta with delicate lace sleeves\n• Straight Trouser\n• Printed Floral Dupatta",
                'images' => ['catalog-blush-bloom.jpg'],
            ],
            [
                'name' => 'Gray Grace',
                'slug' => 'gray-grace',
                'sku' => 'DBM-GRG-007',
                'price' => 4500,
                'fabric' => 'Cotton',
                'season' => 'Summer',
                'stock' => 14,
                'description' => "Gray Grace by Design by Meenu.\n\nA serene dove-grey stitched kurta delicately finished with tonal lace trim along the neckline and pintuck sleeves, styled with a contrasting monochrome geometric printed accent piece.",
                'images' => ['meenu-grey-kurta-hanger.jpg', 'meenu-flatlay-tag.jpg'],
            ],
            [
                'name' => 'Lavender Dream Co-ord Set',
                'slug' => 'lavender-dream-co-ord-set',
                'sku' => 'DBM-LDC-006',
                'price' => 3500,
                'fabric' => 'Cotton',
                'season' => 'Summer',
                'stock' => 20,
                'description' => "Button-Down Shirt with Trouser Co-ord Set (2pc).\n\nTailored in soft pastel lavender with subtle pintuck pocket detailing and structured three-quarter sleeves paired with straight-leg trousers by Design by Meenu.",
                'images' => ['meenu-lavender-model.jpg', 'meenu-lavender-flatlay.jpg'],
            ],
        ];

        $baseTime = now()->subMinutes(count($products));

        foreach ($products as $offset => $item) {
            $imageFiles = $item['images'];
            unset($item['images']);

            $primaryImage = '/images/' . $imageFiles[0];
            $timestamp = $baseTime->copy()->addMinutes($offset);

            // Idempotent: create if missing, never overwrite manual edits made in Admin later
            $product = Product::where('slug', $item['slug'])
                ->orWhere('sku', $item['sku'])
                ->first();

            if (!$product) {
                $product = Product::create([
                    'category_id' => $catClothes->id,
                    'name' => $item['name'],
                    'slug' => $item['slug'],
                    'sku' => $item['sku'],
                    'image_path' => $primaryImage,
                    'description' => $item['description'],
                    'fabric' => $item['fabric'],
                    'season' => $item['season'],
                    'price' => $item['price'],
                    'sale_price' => null,
                    'stock' => $item['stock'],
                    'is_active' => true,
                    'seo_title' => $item['name'] . ' — Design by Meenu | Sara & Issac',
                    'seo_description' => Str::limit(str_replace("\n", ' ', $item['description']), 155),
                ]);

                $product->timestamps = false;
                $product->created_at = $timestamp;
                $product->updated_at = $timestamp;
                $product->save();
            } elseif (empty($product->image_path)) {
                $product->update(['image_path' => $primaryImage]);
            }

            // Attach Spatie media only if this product does not already have gallery images
            if ($product->getMedia('images')->isEmpty()) {
                foreach ($imageFiles as $filename) {
                    $candidates = [
                        public_path('images/' . $filename),
                        base_path('../public_html/images/' . $filename),
                        storage_path('app/public/' . $filename),
                        storage_path('app/public/media/' . $filename),
                    ];

                    $fullPath = null;
                    foreach ($candidates as $cand) {
                        if (File::exists($cand)) {
                            $fullPath = $cand;
                            break;
                        }
                    }

                    if ($fullPath) {
                        try {
                            $product->addMedia($fullPath)
                                ->preservingOriginal()
                                ->usingFileName($filename)
                                ->toMediaCollection('images');
                        } catch (\Throwable $e) {
                            // Continue gracefully if media storage is read-only; image_path fallback still works
                        }

                        SiteMedia::firstOrCreate(
                            ['filename' => $filename],
                            [
                                'original_name' => $item['name'],
                                'alt' => $item['name'],
                                'url' => '/images/' . $filename,
                                'disk' => 'public',
                                'mime_type' => 'image/jpeg',
                                'size' => File::size($fullPath),
                                'folder' => 'products',
                            ]
                        );
                    }
                }
            }
        }
    }
}
