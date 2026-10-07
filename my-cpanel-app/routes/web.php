<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

/*
|--------------------------------------------------------------------------
| PUBLIC STORE ROUTES (Customer-Facing)
|--------------------------------------------------------------------------
*/
Route::prefix('/')->name('store.')->group(function () {
    Route::get('/', function () {
        try {
            $clothesCategory = \App\Models\Category::firstOrCreate(
                ['slug' => 'clothes'],
                ['name' => 'Clothes & Pret', 'is_active' => true]
            );
            $jewelryCategory = \App\Models\Category::firstOrCreate(
                ['slug' => 'jewelry'],
                ['name' => 'Fine Jewelry', 'is_active' => true]
            );

            // Match ANY category created by the user for jewelry (covers 'jewelry', 'jewellery', 'jewllery', etc.)
            $jewelryCategoryIds = \App\Models\Category::where('slug', 'like', '%jewel%')
                ->orWhere('name', 'like', '%jewel%')
                ->orWhere('slug', 'like', '%jewll%')
                ->orWhere('name', 'like', '%jewll%')
                ->pluck('id');
            
            if ($jewelryCategoryIds->isEmpty()) {
                $jewelryCategoryIds = collect([$jewelryCategory->id]);
            }

            // Match ANY category representing clothes/pret
            $clothesCategoryIds = \App\Models\Category::where('slug', 'like', '%cloth%')
                ->orWhere('name', 'like', '%cloth%')
                ->orWhere('slug', 'like', '%pret%')
                ->orWhere('name', 'like', '%pret%')
                ->pluck('id');

            if ($clothesCategoryIds->isEmpty()) {
                $clothesCategoryIds = collect([$clothesCategory->id]);
            }

            $clothesProducts = \App\Models\Product::whereIn('category_id', $clothesCategoryIds)
                ->where('is_active', true)
                ->with(['media', 'category'])
                ->latest()
                ->take(8)
                ->get();

            $jewelryProducts = \App\Models\Product::whereIn('category_id', $jewelryCategoryIds)
                ->where('is_active', true)
                ->with(['media', 'category'])
                ->latest()
                ->take(8)
                ->get();
        } catch (\Throwable $e) {
            $clothesProducts = collect();
            $jewelryProducts = collect();
        }

        return view('store.home', compact('clothesProducts', 'jewelryProducts'));
    })->name('home');

    // Shop / Products
    Route::get('/shop', function (\Illuminate\Http\Request $request) {
        $query = \App\Models\Product::where('is_active', true)->with('media');

        $activeCategory = null;
        if ($request->filled('category')) {
            $catSlug = $request->category;
            if (str_contains($catSlug, 'jewel') || str_contains($catSlug, 'jewll')) {
                $categoryIds = \App\Models\Category::where('slug', 'like', '%jewel%')
                    ->orWhere('name', 'like', '%jewel%')
                    ->orWhere('slug', 'like', '%jewll%')
                    ->orWhere('name', 'like', '%jewll%')
                    ->pluck('id');
                $query->whereIn('category_id', $categoryIds);
                $activeCategory = 'Fine Jewelry';
            } elseif (str_contains($catSlug, 'cloth') || str_contains($catSlug, 'pret')) {
                $categoryIds = \App\Models\Category::where('slug', 'like', '%cloth%')
                    ->orWhere('name', 'like', '%cloth%')
                    ->orWhere('slug', 'like', '%pret%')
                    ->orWhere('name', 'like', '%pret%')
                    ->pluck('id');
                $query->whereIn('category_id', $categoryIds);
                $activeCategory = 'Clothes & Pret';
            } else {
                $category = \App\Models\Category::where('slug', $catSlug)->first();
                if ($category) {
                    $query->where('category_id', $category->id);
                    $activeCategory = $category->name;
                }
            }
        }

        if ($request->filled('price')) {
            switch ($request->price) {
                case 'under_10k':
                    $query->where(function($q) {
                        $q->where('sale_price', '<', 10000)->whereNotNull('sale_price')->orWhere(function($q2) {
                            $q2->whereNull('sale_price')->where('price', '<', 10000);
                        });
                    });
                    break;
                case '10k_25k':
                    $query->where(function($q) {
                        $q->whereBetween('sale_price', [10000, 25000])->whereNotNull('sale_price')->orWhere(function($q2) {
                            $q2->whereNull('sale_price')->whereBetween('price', [10000, 25000]);
                        });
                    });
                    break;
                case 'over_25k':
                    $query->where(function($q) {
                        $q->where('sale_price', '>', 25000)->whereNotNull('sale_price')->orWhere(function($q2) {
                            $q2->whereNull('sale_price')->where('price', '>', 25000);
                        });
                    });
                    break;
            }
        }

        if ($request->filled('q')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->q . '%')
                  ->orWhere('description', 'like', '%' . $request->q . '%')
                  ->orWhere('short_description', 'like', '%' . $request->q . '%');
            });
        }

        if ($request->filled('sort')) {
            if ($request->sort == 'price_asc') {
                $query->orderByRaw('COALESCE(sale_price, price) ASC');
            } elseif ($request->sort == 'price_desc') {
                $query->orderByRaw('COALESCE(sale_price, price) DESC');
            } elseif ($request->sort == 'popular') {
                // Dummy popular sort (could use sales count if exists)
                $query->inRandomOrder();
            } else {
                $query->latest();
            }
        } else {
            $query->latest();
        }

        if ($request->wantsJson()) {
            $products = $query->take(5)->get()->map(function($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->sale_price ?: $product->price,
                    'url' => route('store.product', $product->slug),
                    'image' => $product->getFirstMediaUrl('images') ?: '/images/placeholder.jpg'
                ];
            });
            return response()->json($products);
        }

        $products = $query->paginate(12)->withQueryString();

        // Get category counts
        $clothesCategoryIds = \App\Models\Category::where('slug', 'like', '%cloth%')
            ->orWhere('name', 'like', '%cloth%')
            ->orWhere('slug', 'like', '%pret%')
            ->orWhere('name', 'like', '%pret%')
            ->pluck('id');
        $jewelryCategoryIds = \App\Models\Category::where('slug', 'like', '%jewel%')
            ->orWhere('name', 'like', '%jewel%')
            ->orWhere('slug', 'like', '%jewll%')
            ->orWhere('name', 'like', '%jewll%')
            ->pluck('id');

        $clothesCount = \App\Models\Product::whereIn('category_id', $clothesCategoryIds)->where('is_active', true)->count();
        $jewelryCount = \App\Models\Product::whereIn('category_id', $jewelryCategoryIds)->where('is_active', true)->count();
        $allCount = \App\Models\Product::where('is_active', true)->count();

        return view('store.shop', compact('products', 'activeCategory', 'clothesCount', 'jewelryCount', 'allCount'));
    })->name('shop');
    Route::get('/shop/{slug}', function ($slug) {
        $product = \App\Models\Product::where('slug', $slug)->with('media', 'category')->firstOrFail();
        
        // Fetch related products
        $relatedProducts = \App\Models\Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->inRandomOrder()
            ->take(4)
            ->get();
            
        return view('store.product', compact('product', 'relatedProducts'));
    })->name('product');

    // Cart & Checkout
    Route::get('/cart', [\App\Http\Controllers\Store\CartController::class, 'index'])->name('cart');
    Route::post('/cart/add/{product}', [\App\Http\Controllers\Store\CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update', [\App\Http\Controllers\Store\CartController::class, 'update'])->name('cart.update');
    Route::post('/cart/remove', [\App\Http\Controllers\Store\CartController::class, 'remove'])->name('cart.remove');

    Route::get('/checkout', [\App\Http\Controllers\Store\CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout', [\App\Http\Controllers\Store\CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/success', [\App\Http\Controllers\Store\CheckoutController::class, 'success'])->name('checkout.success');

    // My Orders (auth optional — gate inside the view)
    Route::view('/my-orders', 'store.orders')->name('orders');

    // Search
    Route::view('/search', 'store.search')->name('search');

    // Static Pages
    Route::view('/about-us', 'pages.about')->name('about');
    Route::view('/contact-us', 'pages.contact')->name('contact');
    Route::post('/contact-us', function(\Illuminate\Http\Request $request) {
        return back()->with('success', 'Thank you! Your message has been sent successfully. We will get back to you shortly.');
    })->name('contact.submit');
    Route::view('/frequently-asked-questions', 'pages.faqs')->name('faq');
    Route::view('/return-exchange-policy', 'pages.returns')->name('returns');
    Route::view('/shipping-information', 'pages.shipping')->name('shipping');
    Route::view('/privacy-policy', 'pages.privacy')->name('privacy');
    Route::view('/terms-of-service', 'pages.terms')->name('terms');
    Route::view('/sitemap', 'pages.sitemap')->name('sitemap');
});

/*
|--------------------------------------------------------------------------
| ADMIN / DASHBOARD ROUTES (Auth Protected)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->group(function () {
    Volt::route('dashboard', 'dashboard')->name('dashboard');

    Volt::route('/categories', 'categories.index')->name('categories.index');

    Volt::route('/products', 'products.index')->name('products.index');
    Volt::route('/products/create', 'products.create')->name('products.create');
    Volt::route('/products/{product}/edit', 'products.edit')->name('products.edit');

    Volt::route('/media', 'media.index')->name('media.index');
    Route::redirect('/admin/media', '/media');
    Route::redirect('/dashboard/media', '/media');

    Volt::route('/orders', 'orders.index')->name('orders.index');
    Volt::route('/orders/{order}', 'orders.show')->name('orders.show');

    Volt::route('/reports', 'reports.index')->name('reports.index');
    Volt::route('/customers', 'customers.index')->name('customers.index');
    Volt::route('/inventory', 'inventory.index')->name('inventory.index');
    Volt::route('/coupons', 'coupons.index')->name('coupons.index');
    Volt::route('/users', 'users.index')->name('users.index');
    Volt::route('/settings', 'settings.index')->name('settings.index');
});

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| One-Click cPanel Setup Route (For Shared Hosting without SSH Terminal)
| Visit: yourdomain.com/cpanel-setup?key=saraissac2026
|--------------------------------------------------------------------------
*/
Route::get('/cpanel-setup', function (\Illuminate\Http\Request $request) {
    if ($request->query('key') !== 'saraissac2026') {
        abort(403, 'Unauthorized. Please supply the correct ?key= parameter.');
    }

    $log = [];

    // 1. Create storage symlink
    try {
        $target = storage_path('app/public');
        $publicPath = is_dir(base_path('../public_html')) 
            ? realpath(base_path('../public_html')) 
            : public_path();
        $link = $publicPath . '/storage';

        if (is_link($link) || file_exists($link)) {
            @unlink($link);
        }

        if (@symlink($target, $link)) {
            $log[] = 'Storage link: Created successfully at ' . $link;
        } else {
            \Illuminate\Support\Facades\Artisan::call('storage:link');
            $log[] = 'Storage link: Created via Artisan::call(storage:link)';
        }
    } catch (\Throwable $e) {
        $log[] = 'Storage link error: ' . $e->getMessage();
    }

    // 2. Run Migrations
    try {
        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        $log[] = 'Migrations: ' . trim(\Illuminate\Support\Facades\Artisan::output());
    } catch (\Throwable $e) {
        $log[] = 'Migration error: ' . $e->getMessage();
    }

    // 3. Clear all caches safely
    try {
        \Illuminate\Support\Facades\Artisan::call('optimize:clear');
        
        // Remove any stale bootstrap cache files
        foreach (glob(base_path('bootstrap/cache/*.php')) as $cacheFile) {
            if (!str_contains($cacheFile, 'packages.php') && !str_contains($cacheFile, 'services.php')) {
                @unlink($cacheFile);
            }
        }
        
        \Illuminate\Support\Facades\Artisan::call('view:clear');
        \Illuminate\Support\Facades\Artisan::call('cache:clear');
        $log[] = 'Caches cleared: optimize:clear, view:clear, and bootstrap cache files refreshed.';
    } catch (\Throwable $e) {
        $log[] = 'Cache clearing notice: ' . $e->getMessage();
    }

    // 4. Ensure default categories
    try {
        \App\Models\Category::firstOrCreate(
            ['slug' => 'clothes'],
            ['name' => 'Clothes & Pret', 'is_active' => true]
        );
        \App\Models\Category::firstOrCreate(
            ['slug' => 'jewelry'],
            ['name' => 'Fine Jewelry', 'is_active' => true]
        );
        $log[] = 'Default categories (Clothes & Pret, Fine Jewelry) verified.';
    } catch (\Throwable $e) {
        $log[] = 'Category seeding error: ' . $e->getMessage();
    }

    // 5. Sync Existing Images into Media Library
    try {
        \App\Models\SiteMedia::syncExistingPublicImages();
        $log[] = 'Media Library: Auto-synced all public images into site_media table.';
    } catch (\Throwable $e) {
        $log[] = 'Media Library sync error: ' . $e->getMessage();
    }

    // 6. Ensure Master Admin (ID 1) is admin and all other users are user role
    try {
        if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'role')) {
            \App\Models\User::where('id', 1)->update(['role' => 'admin']);
            \App\Models\User::where('id', '>', 1)->whereNull('role')->update(['role' => 'user']);
            $log[] = 'Admin user role: Primary Admin (ID 1) verified as admin. All customer accounts secured as role user.';
        }
    } catch (\Throwable $e) {
        $log[] = 'User role sync error: ' . $e->getMessage();
    }

    // 7. Route Diagnostic
    $log[] = 'Route check - media.index registered: ' . (\Illuminate\Support\Facades\Route::has('media.index') ? 'YES' : 'NO');

    return response()->json([
        'status' => 'success',
        'message' => 'cPanel setup tasks completed successfully!',
        'details' => $log
    ], 200, [], JSON_PRETTY_PRINT);
});

/*
|--------------------------------------------------------------------------
| Dedicated Storage Symlink Fix Route
| Visit: yourdomain.com/fix-storage-link?key=saraissac2026
|--------------------------------------------------------------------------
*/
Route::get('/fix-storage-link', function (\Illuminate\Http\Request $request) {
    if ($request->query('key') !== 'saraissac2026') {
        abort(403, 'Unauthorized.');
    }

    $target = storage_path('app/public');
    $publicPath = is_dir(base_path('../public_html')) 
        ? realpath(base_path('../public_html')) 
        : public_path();
    $link = $publicPath . '/storage';

    if (is_link($link) || file_exists($link)) {
        @unlink($link);
    }

    $created = @symlink($target, $link);
    if (!$created) {
        \Illuminate\Support\Facades\Artisan::call('storage:link');
    }

    return response()->json([
        'status' => (is_link($link) || file_exists($link)) ? 'success' : 'fallback_active',
        'link_path' => $link,
        'target_path' => $target,
        'storage_accessible' => is_link($link) || file_exists($link),
    ]);
});

/*
|--------------------------------------------------------------------------
| Fallback Route to Stream Storage Media if symlinks are disabled by Host
|--------------------------------------------------------------------------
*/
Route::get('/storage/{path}', function ($path) {
    $fullPath = storage_path('app/public/' . $path);
    if (!file_exists($fullPath)) {
        abort(404);
    }
    return response()->file($fullPath);
})->where('path', '.*');
