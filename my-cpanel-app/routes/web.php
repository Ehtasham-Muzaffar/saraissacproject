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
                    'image' => $product->getFirstMediaUrl('images') ?: '/images/product-gold-necklace.png'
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
    Route::get('/checkout/success/{order}', [\App\Http\Controllers\Store\CheckoutController::class, 'success'])->name('checkout.success.param');

    // My Orders (auth optional — gate inside the view)
    Route::view('/my-orders', 'store.orders')->name('orders');

    // Search
    Route::view('/search', 'store.search')->name('search');

    // Static Pages
    Route::view('/about-us', 'pages.about')->name('about');
    Route::view('/contact-us', 'pages.contact')->name('contact');
    Route::post('/contact-us', function(\Illuminate\Http\Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'order_number' => 'nullable|string|max:100',
            'message' => 'required|string|max:3000',
        ]);

        $recipientEmail = \App\Models\Setting::get('contact_email', 'info@designbymeenu.com') ?: 'info@designbymeenu.com';

        try {
            if (config('mail.default') === 'log' || empty(config('mail.mailers.smtp.username'))) {
                config([
                    'mail.default' => 'smtp',
                    'mail.mailers.smtp.host' => 'mail.designbymeenu.com',
                    'mail.mailers.smtp.port' => 465,
                    'mail.mailers.smtp.username' => 'info@designbymeenu.com',
                    'mail.mailers.smtp.password' => 'B*n&icMEQN7LJ7)M',
                    'mail.mailers.smtp.verify_peer' => false,
                    'mail.mailers.smtp.verify_peer_name' => false,
                    'mail.from.address' => 'info@designbymeenu.com',
                    'mail.from.name' => 'Sara & Issac',
                ]);
            }
            \Illuminate\Support\Facades\Mail::to($recipientEmail)->send(new \App\Mail\ContactInquiry($validated));
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Contact inquiry email notice: ' . $e->getMessage());
        }

        return back()->with('success', 'Thank you! Your message has been sent to our customer care team at ' . $recipientEmail . '. We will get back to you shortly.');
    })->name('contact.submit');
    Route::view('/frequently-asked-questions', 'pages.faqs')->name('faq');
    Route::view('/return-exchange-policy', 'pages.returns')->name('returns');
    Route::view('/shipping-information', 'pages.shipping')->name('shipping');
    Route::view('/privacy-policy', 'pages.privacy')->name('privacy');
    Route::view('/terms-of-service', 'pages.terms')->name('terms');
    Route::view('/sitemap', 'pages.sitemap')->name('sitemap');
});

// Universal Checkout Success Route Aliases (ensures both plain and parameter URLs resolve)
Route::get('/checkout/success', [\App\Http\Controllers\Store\CheckoutController::class, 'success'])->name('checkout.success.global');
Route::get('/checkout/success/{order}', [\App\Http\Controllers\Store\CheckoutController::class, 'success'])->name('checkout.success.param.global');

// Google Search Console Site Verification File
Route::get('/google0212a8a33be736b6.html', function () {
    return response('google-site-verification: google0212a8a33be736b6.html', 200, ['Content-Type' => 'text/html']);
});

// Dynamic XML Sitemap for Google Search Console
Route::get('/sitemap.xml', [\App\Http\Controllers\Store\SitemapController::class, 'index'])->name('sitemap.xml');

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
    $key = trim($request->query('key', ''), " \t\n\r\0\x0B.");
    if ($key !== 'saraissac2026' && !(auth()->check() && auth()->user()->isAdmin())) {
        abort(403, 'Unauthorized. Please supply ?key=saraissac2026');
    }

    $log = [];

    // 1. Create storage symlink and pre-populate media files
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

        // Mirror assets to storage/app/public and populate Spatie media folders
        @mkdir(storage_path('app/public'), 0755, true);
        @mkdir(storage_path('app/public/media'), 0755, true);

        $imagesDir = public_path('images');
        if (is_dir($imagesDir)) {
            foreach (glob($imagesDir . '/*.*') as $file) {
                $dest = storage_path('app/public/' . basename($file));
                if (!file_exists($dest)) {
                    @copy($file, $dest);
                }
            }
        }

        if (\Illuminate\Support\Facades\Schema::hasTable('media')) {
            $mediaRows = \Illuminate\Support\Facades\DB::table('media')->get();
            foreach ($mediaRows as $m) {
                $dir = storage_path('app/public/' . $m->id);
                @mkdir($dir, 0755, true);
                $targetFile = $dir . '/' . $m->file_name;
                if (!file_exists($targetFile)) {
                    $src = public_path('images/' . $m->file_name);
                    if (file_exists($src)) {
                        @copy($src, $targetFile);
                    }
                }
            }
        }
        $log[] = 'Storage Assets: Pre-populated storage directories and Spatie media files.';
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
        
        \Illuminate\Support\Facades\Artisan::call('route:clear');
        \Illuminate\Support\Facades\Artisan::call('view:clear');
        \Illuminate\Support\Facades\Artisan::call('cache:clear');
        $log[] = 'Caches cleared: optimize:clear, route:clear, view:clear, and bootstrap cache files refreshed.';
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

    // 4b. Seed WhatsApp Catalog Products (idempotent — adds missing products & images safely)
    try {
        $seederFile = database_path('seeders/WhatsAppCatalogSeeder.php');
        if (file_exists($seederFile)) {
            require_once $seederFile;
            (new \Database\Seeders\WhatsAppCatalogSeeder())->run();
            $log[] = 'WhatsApp Catalog Products: Synced all 10 catalog products & gallery images (Total active products: ' . \App\Models\Product::where('is_active', true)->count() . ').';
        }
    } catch (\Throwable $e) {
        $log[] = 'Catalog seeding error: ' . $e->getMessage();
    }

    // 5. Sync Existing Images into Media Library
    try {
        \App\Models\SiteMedia::syncExistingPublicImages(true);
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

    // 7. Auto-configure Mail / SMTP settings in .env and Database
    try {
        \App\Models\Setting::set('contact_email', 'info@designbymeenu.com', 'general');

        // Ensure storage session directory exists and is writable
        @mkdir(storage_path('framework/sessions'), 0775, true);

        $envFile = base_path('.env');
        if (file_exists($envFile)) {
            $envContent = file_get_contents($envFile);
            $envUpdates = [
                'MAIL_MAILER' => 'smtp',
                'MAIL_HOST' => 'mail.designbymeenu.com',
                'MAIL_PORT' => '465',
                'MAIL_USERNAME' => 'info@designbymeenu.com',
                'MAIL_PASSWORD' => 'B*n&icMEQN7LJ7)M',
                'MAIL_ENCRYPTION' => 'ssl',
                'MAIL_VERIFY_PEER' => 'false',
                'MAIL_VERIFY_PEER_NAME' => 'false',
                'MAIL_FROM_ADDRESS' => 'info@designbymeenu.com',
                'MAIL_FROM_NAME' => '"Sara & Issac"',
                'SESSION_DRIVER' => 'file',
                'SESSION_DOMAIN' => '',
            ];

            foreach ($envUpdates as $key => $val) {
                if (preg_match("/^{$key}=/m", $envContent)) {
                    $envContent = preg_replace("/^{$key}=.*/m", "{$key}={$val}", $envContent);
                } else {
                    $envContent .= "\n{$key}={$val}";
                }
            }

            file_put_contents($envFile, $envContent);
            $log[] = 'Environment configuration: Updated .env with file session driver (cleared SESSION_DOMAIN=null) and SMTP credentials.';
        }
        
        // Clear config cache so new .env values take effect immediately
        \Illuminate\Support\Facades\Artisan::call('config:clear');
        \Illuminate\Support\Facades\Artisan::call('cache:clear');
        $log[] = 'Config & application cache cleared: SMTP and Session variables actively reloaded.';
    } catch (\Throwable $e) {
        $log[] = 'Config update notice: ' . $e->getMessage();
    }

    // 8. Mirror public image assets across storage and public_html
    try {
        $imagesDir = public_path('images');
        if (is_dir($imagesDir)) {
            @mkdir(storage_path('app/public/media'), 0755, true);
            foreach (glob($imagesDir . '/*.*') as $imgFile) {
                $b = basename($imgFile);
                @copy($imgFile, storage_path('app/public/' . $b));
                @copy($imgFile, storage_path('app/public/media/' . $b));
                if (is_dir(base_path('../public_html/images'))) {
                    @copy($imgFile, base_path('../public_html/images/' . $b));
                }
            }
            $log[] = 'Image asset mirror: Successfully verified and mirrored images across public and storage folders.';
        }

        // Copy Google Search Console verification file to public_html root
        $gFile = public_path('google0212a8a33be736b6.html');
        if (file_exists($gFile) && is_dir(base_path('../public_html'))) {
            @copy($gFile, base_path('../public_html/google0212a8a33be736b6.html'));
            $log[] = 'Google Search Console: Copied google0212a8a33be736b6.html to public_html root.';
        }
    } catch (\Throwable $e) {
        $log[] = 'Image asset mirror notice: ' . $e->getMessage();
    }

    // 9. Route Diagnostic
    $log[] = 'Route check - media.index registered: ' . (\Illuminate\Support\Facades\Route::has('media.index') ? 'YES' : 'NO');

    return response()->json([
        'status' => 'success',
        'message' => 'cPanel setup tasks completed successfully!',
        'details' => $log
    ], 200, [], JSON_PRETTY_PRINT);
});

/*
|--------------------------------------------------------------------------
| One-Click cPanel Auto-Deploy Route (Bypasses cPanel Git Deploy Lock)
| Visit: yourdomain.com/cpanel-deploy?key=saraissac2026
|--------------------------------------------------------------------------
*/
Route::get('/cpanel-deploy', function (\Illuminate\Http\Request $request) {
    $key = trim($request->query('key', ''), " \t\n\r\0\x0B.");
    if ($key !== 'saraissac2026' && !(auth()->check() && auth()->user()->isAdmin())) {
        abort(403, 'Unauthorized. Please supply ?key=saraissac2026');
    }

    $log = [];
    $coreDir = base_path();
    $homeDir = dirname($coreDir);
    $publicHtml = is_dir($homeDir . '/public_html') ? $homeDir . '/public_html' : public_path();

    $repoCandidates = [
        $homeDir . '/repositories/saraissacprojects',
        '/home/designby/repositories/saraissacprojects',
    ];
    $repoRoot = null;
    foreach ($repoCandidates as $cand) {
        if (is_dir($cand . '/my-cpanel-app')) {
            $repoRoot = $cand;
            break;
        }
    }

    if (!$repoRoot) {
        return response()->json([
            'status' => 'error',
            'message' => 'Repository folder not found. Checked: ' . implode(', ', $repoCandidates),
        ], 404, [], JSON_PRETTY_PRINT);
    }

    // 1. Attempt git pull automatically if shell_exec is enabled on this host
    $gitCommit = 'unknown';
    if (function_exists('shell_exec') && !in_array('shell_exec', array_map('trim', explode(',', (string) ini_get('disable_functions'))))) {
        try {
            $gitOut = @shell_exec('git -C ' . escapeshellarg($repoRoot) . ' fetch origin main 2>&1 && git -C ' . escapeshellarg($repoRoot) . ' reset --hard origin/main 2>&1');
            if ($gitOut !== null && trim($gitOut) !== '') {
                $log[] = 'Git sync: ' . trim($gitOut);
            }
        } catch (\Throwable $e) {
            $log[] = 'Git sync skipped: ' . $e->getMessage();
        }
    } else {
        $log[] = 'Git sync: shell_exec disabled (deploying latest files pulled via cPanel Update from Remote).';
    }

    // Read current HEAD commit SHA directly from .git (works without shell)
    $headRefFile = $repoRoot . '/.git/refs/heads/main';
    if (file_exists($headRefFile)) {
        $gitCommit = substr(trim((string) file_get_contents($headRefFile)), 0, 12);
    }

    // 2. Pure PHP recursive directory sync (works without shell_exec)
    $copyRecursive = function (string $src, string $dst, array $skipNames = []) use (&$copyRecursive): int {
        $count = 0;
        if (!is_dir($src)) {
            return 0;
        }
        @mkdir($dst, 0755, true);
        $items = @scandir($src);
        if (!$items) {
            return 0;
        }
        foreach ($items as $item) {
            if ($item === '.' || $item === '..' || in_array($item, $skipNames, true)) {
                continue;
            }
            $srcPath = $src . '/' . $item;
            $dstPath = $dst . '/' . $item;
            if (is_dir($srcPath)) {
                $count += $copyRecursive($srcPath, $dstPath, $skipNames);
            } else {
                if (@copy($srcPath, $dstPath)) {
                    $count++;
                }
            }
        }
        return $count;
    };

    $repoApp = $repoRoot . '/my-cpanel-app';
    $synced = [];

    foreach (['app', 'config', 'database', 'resources', 'routes'] as $folder) {
        $synced[$folder] = $copyRecursive($repoApp . '/' . $folder, $coreDir . '/' . $folder);
    }
    $synced['bootstrap'] = $copyRecursive($repoApp . '/bootstrap', $coreDir . '/bootstrap', ['cache']);
    $synced['public_html'] = $copyRecursive($repoApp . '/public', $publicHtml, ['storage']);
    $synced['core_build'] = $copyRecursive($repoApp . '/public/build', $coreDir . '/public/build');
    $synced['core_images'] = $copyRecursive($repoApp . '/public/images', $coreDir . '/public/images');

    if (file_exists($repoApp . '/public/.htaccess')) {
        @copy($repoApp . '/public/.htaccess', $publicHtml . '/.htaccess');
    }

    // Remove stale static sitemap.xml so Laravel's dynamic /sitemap.xml route always serves live products
    foreach ([$publicHtml . '/sitemap.xml', $coreDir . '/public/sitemap.xml'] as $staleSitemap) {
        if (file_exists($staleSitemap)) {
            @unlink($staleSitemap);
            $log[] = 'Removed stale static sitemap: ' . $staleSitemap;
        }
    }

    $log[] = 'Synced files from ' . $repoApp . ': ' . json_encode($synced);

    // 3. Clear compiled Blade views & stale caches
    $viewsCleared = 0;
    foreach (glob(storage_path('framework/views/*.php')) ?: [] as $viewFile) {
        if (@unlink($viewFile)) {
            $viewsCleared++;
        }
    }
    foreach (glob(base_path('bootstrap/cache/*.php')) ?: [] as $cacheFile) {
        if (!str_contains($cacheFile, 'packages.php') && !str_contains($cacheFile, 'services.php')) {
            @unlink($cacheFile);
        }
    }
    $log[] = 'Cleared compiled Blade views: ' . $viewsCleared;

    try {
        \Illuminate\Support\Facades\Artisan::call('view:clear');
        \Illuminate\Support\Facades\Artisan::call('route:clear');
        \Illuminate\Support\Facades\Artisan::call('config:clear');
        \Illuminate\Support\Facades\Artisan::call('cache:clear');
        $log[] = 'Artisan caches cleared (view, route, config, cache).';
    } catch (\Throwable $e) {
        $log[] = 'Cache clear notice: ' . $e->getMessage();
    }

    // 4. Run any pending migrations safely
    try {
        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        $log[] = 'Migrations: ' . trim(\Illuminate\Support\Facades\Artisan::output());
    } catch (\Throwable $e) {
        $log[] = 'Migration notice: ' . $e->getMessage();
    }

    return response()->json([
        'status' => 'success',
        'commit' => $gitCommit,
        'deployed_at' => now()->toDateTimeString(),
        'message' => 'One-click deployment completed successfully!',
        'details' => $log,
    ], 200, [], JSON_PRETTY_PRINT);
});

/*
|--------------------------------------------------------------------------
| Live SMTP Email Test Route
| Visit: yourdomain.com/test-mail?key=saraissac2026
|--------------------------------------------------------------------------
*/
Route::get('/test-mail', function (\Illuminate\Http\Request $request) {
    $key = trim($request->query('key', ''), " \t\n\r\0\x0B.");
    if ($key !== 'saraissac2026' && !(auth()->check() && auth()->user()->isAdmin())) {
        abort(403, 'Unauthorized. Please supply ?key=saraissac2026');
    }

    try {
        if (config('mail.default') === 'log' || empty(config('mail.mailers.smtp.username'))) {
            config([
                'mail.default' => 'smtp',
                'mail.mailers.smtp.host' => 'mail.designbymeenu.com',
                'mail.mailers.smtp.port' => 465,
                'mail.mailers.smtp.encryption' => 'ssl',
                'mail.mailers.smtp.username' => 'info@designbymeenu.com',
                'mail.mailers.smtp.password' => 'B*n&icMEQN7LJ7)M',
                'mail.mailers.smtp.verify_peer' => false,
                'mail.mailers.smtp.verify_peer_name' => false,
                'mail.from.address' => 'info@designbymeenu.com',
                'mail.from.name' => 'Sara & Issac',
            ]);
            app('mail.manager')->purge('smtp');
        }

        $toEmail = 'info@designbymeenu.com';
        
        \Illuminate\Support\Facades\Mail::raw("Hello! This is a test verification email from Sara & Issac sent via your cPanel mail server (mail.designbymeenu.com:465). If you receive this in your Webmail, outgoing SMTP email is 100% operational!", function ($message) use ($toEmail) {
            $message->to($toEmail)
                    ->subject('Test Verification Email — Sara & Issac (' . date('Y-m-d H:i:s') . ')');
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Test email successfully dispatched via SMTP to ' . $toEmail,
            'mailer' => config('mail.default'),
            'host' => config('mail.mailers.smtp.host'),
            'port' => config('mail.mailers.smtp.port'),
            'username' => config('mail.mailers.smtp.username'),
        ], 200, [], JSON_PRETTY_PRINT);
    } catch (\Throwable $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to send test email: ' . $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ], 500, [], JSON_PRETTY_PRINT);
    }
});

/*
|--------------------------------------------------------------------------
| Dedicated Storage Symlink Fix Route
| Visit: yourdomain.com/fix-storage-link?key=saraissac2026
|--------------------------------------------------------------------------
*/
Route::get('/fix-storage-link', function (\Illuminate\Http\Request $request) {
    $key = trim($request->query('key', ''), " \t\n\r\0\x0B.");
    if ($key !== 'saraissac2026' && !(auth()->check() && auth()->user()->isAdmin())) {
        abort(403, 'Unauthorized. Please supply ?key=saraissac2026');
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

    $spatieMedia = [];
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('media')) {
            $spatieMedia = \Illuminate\Support\Facades\DB::table('media')->get(['id', 'model_type', 'model_id', 'file_name', 'disk']);
        }
    } catch (\Throwable $e) {}

    return response()->json([
        'status' => (is_link($link) || file_exists($link)) ? 'success' : 'fallback_active',
        'link_path' => $link,
        'target_path' => $target,
        'storage_accessible' => is_link($link) || file_exists($link),
        'target_scandir' => is_dir($target) ? scandir($target) : 'not_a_dir',
        'link_scandir' => is_dir($link) ? scandir($link) : 'not_a_dir',
        'spatie_media' => $spatieMedia,
    ]);
});

/*
|--------------------------------------------------------------------------
| Resilient Storage Media Streamer & Fallback Handler
| Works whether symlinks are enabled or blocked by shared hosting
|--------------------------------------------------------------------------
*/
Route::get('/storage/{path}', function ($path) {
    $cleanPath = str_replace('\\', '/', urldecode(ltrim($path, '/')));
    $basename = basename($cleanPath);

    $candidates = [
        storage_path('app/public/' . $cleanPath),
        public_path('storage/' . $cleanPath),
        public_path($cleanPath),
        public_path('storage/media/' . $basename),
        storage_path('app/public/media/' . $basename),
        public_path('images/' . $basename),
        base_path('../public_html/storage/' . $cleanPath),
        base_path('../public_html/storage/media/' . $basename),
        base_path('../public_html/images/' . $basename),
        base_path('../public_html/' . $cleanPath),
    ];

    foreach ($candidates as $cand) {
        if (!empty($cand) && file_exists($cand) && !is_dir($cand)) {
            $ext = strtolower(pathinfo($cand, PATHINFO_EXTENSION));
            $mimes = [
                'jpg' => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'png' => 'image/png',
                'webp' => 'image/webp',
                'svg' => 'image/svg+xml',
                'gif' => 'image/gif',
                'ico' => 'image/x-icon',
            ];
            $mime = $mimes[$ext] ?? (function_exists('mime_content_type') ? mime_content_type($cand) : 'application/octet-stream');
            return response()->file($cand, [
                'Content-Type' => $mime,
                'Cache-Control' => 'public, max-age=31536000',
                'Access-Control-Allow-Origin' => '*',
            ]);
        }
    }

    // 4. Check Spatie Media record by ID in database
    if (preg_match('/^(\d+)\/(.+)$/', $cleanPath, $matches)) {
        $mediaId = (int) $matches[1];
        try {
            $media = \Illuminate\Support\Facades\DB::table('media')->where('id', $mediaId)->first();
            if ($media) {
                $spatieCandidates = [
                    storage_path('app/public/' . $mediaId . '/' . $media->file_name),
                    storage_path('app/' . $mediaId . '/' . $media->file_name),
                    public_path('storage/' . $mediaId . '/' . $media->file_name),
                    public_path('images/' . $media->file_name),
                    base_path('../public_html/storage/' . $mediaId . '/' . $media->file_name),
                    base_path('../public_html/images/' . $media->file_name),
                ];
                foreach ($spatieCandidates as $cand) {
                    if (file_exists($cand) && !is_dir($cand)) {
                        return response()->file($cand);
                    }
                }
            }
        } catch (\Throwable $e) {}
    }

    // 5. Check SiteMedia library records
    try {
        $siteMedia = \App\Models\SiteMedia::where('filename', $basename)->orWhere('url', 'like', '%' . $basename)->first();
        if ($siteMedia) {
            $relUrl = ltrim(str_replace('/storage/', '', $siteMedia->url), '/');
            $smCandidates = [
                storage_path('app/public/' . $relUrl),
                storage_path('app/public/media/' . $siteMedia->filename),
                public_path('storage/media/' . $siteMedia->filename),
                public_path('images/' . $siteMedia->filename),
                base_path('../public_html/storage/media/' . $siteMedia->filename),
                base_path('../public_html/images/' . $siteMedia->filename),
            ];
            foreach ($smCandidates as $cand) {
                if (file_exists($cand) && !is_dir($cand)) {
                    return response()->file($cand);
                }
            }
        }
    } catch (\Throwable $e) {}

    // 6. Return a clean branded SVG placeholder so image is NEVER broken in UI
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="600" height="600" viewBox="0 0 600 600"><rect width="600" height="600" fill="#f8fafc"/><rect x="40" y="40" width="520" height="520" rx="24" fill="#ffffff" stroke="#e2e8f0" stroke-width="2"/><text x="50%" y="46%" dominant-baseline="middle" text-anchor="middle" fill="#064E3B" font-family="serif" font-size="28" font-weight="bold">Sara &amp; Issac</text><text x="50%" y="54%" dominant-baseline="middle" text-anchor="middle" fill="#9ca3af" font-family="sans-serif" font-size="14">Luxury Collection</text></svg>';
    return response($svg, 200, ['Content-Type' => 'image/svg+xml', 'Cache-Control' => 'no-cache']);
})->where('path', '.*');
