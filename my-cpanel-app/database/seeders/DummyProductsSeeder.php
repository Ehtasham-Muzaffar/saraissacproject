<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class DummyProductsSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Categories
        $catClothes = Category::firstOrCreate(
            ['slug' => 'clothes'],
            [
                'name' => 'Clothes & Pret',
                'is_active' => true,
            ]
        );

        $catJewelry = Category::firstOrCreate(
            ['slug' => 'jewelry'],
            [
                'name' => 'Fine Jewelry',
                'is_active' => true,
            ]
        );

        // 2. Define Products
        $productsData = [
            [
                'category_id' => $catClothes->id,
                'name' => 'Emerald Green Silk Suit',
                'description' => 'Exquisite hand-embellished silk kurta in a deep emerald hue. Featuring intricate gold zari work along the neckline and borders. Perfect for evening wear and festive occasions. Comes with a matching pure silk dupatta.',
                'price' => 22000,
                'sale_price' => 16500,
                'stock' => 10,
                'image_filename' => 'product-silk-suit.png',
            ],
            [
                'category_id' => $catClothes->id,
                'name' => 'Rose Chikankari Lawn',
                'description' => 'Beautiful summer lawn with delicate chikankari embroidery.',
                'price' => 12000,
                'sale_price' => 9200,
                'stock' => 25,
                'image_filename' => 'product-lawn-suit.png',
            ],
            [
                'category_id' => $catClothes->id,
                'name' => 'Ivory Zari Silk Kurta',
                'description' => 'Elegant luxury pret kurta perfect for any formal occasion.',
                'price' => 14000,
                'sale_price' => null,
                'stock' => 5,
                'image_filename' => 'clothes-category-emerald.png',
            ],
            [
                'category_id' => $catJewelry->id,
                'name' => 'Kundan Emerald Choker',
                'description' => 'A stunning bridal jewelry piece featuring kundan settings with deep emerald stones.',
                'price' => 24800,
                'sale_price' => null,
                'stock' => 2,
                'image_filename' => 'product-gold-necklace.png',
            ],
            [
                'category_id' => $catJewelry->id,
                'name' => 'Pearl Gold Jhumka',
                'description' => 'Classic gold jhumkas adorned with freshwater pearls.',
                'price' => 8400,
                'sale_price' => null,
                'stock' => 15,
                'image_filename' => 'product-jhumka-earrings.png',
            ],
            [
                'category_id' => $catJewelry->id,
                'name' => 'Full Bridal Jewelry Set',
                'description' => 'The complete bridal look with premium handcrafted jewelry.',
                'price' => 75000,
                'sale_price' => 58500,
                'stock' => 1,
                'image_filename' => 'jewelry-category-emerald.png',
            ],
        ];

        // 3. Insert and Attach Media
        foreach ($productsData as $data) {
            $imageFilename = $data['image_filename'];
            unset($data['image_filename']);
            
            $data['slug'] = Str::slug($data['name']);
            $data['sku'] = strtoupper(Str::random(6));
            $data['is_active'] = true;

            $product = Product::firstOrCreate(['slug' => $data['slug']], $data);

            // Attach image if it exists in public/images and doesn't already have media
            $imagePath = public_path('images/' . $imageFilename);
            if (File::exists($imagePath) && $product->getMedia('images')->count() === 0) {
                // We use preservingOriginal so it doesn't delete the file from public/images
                $product->addMedia($imagePath)->preservingOriginal()->toMediaCollection('images');
            }
        }
    }
}
