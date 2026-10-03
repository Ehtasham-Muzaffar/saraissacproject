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
        $clothesCategory = \App\Models\Category::where('slug', 'clothes')->first();
        $jewelryCategory = \App\Models\Category::where('slug', 'jewelry')->first();

        $clothesProducts = $clothesCategory 
            ? \App\Models\Product::where('category_id', $clothesCategory->id)->where('is_active', true)->latest()->take(4)->get()
            : \App\Models\Product::where('is_active', true)->latest()->take(4)->get();

        $jewelryProducts = $jewelryCategory 
            ? \App\Models\Product::where('category_id', $jewelryCategory->id)->where('is_active', true)->latest()->take(4)->get()
            : \Illuminate\Support\Collection::make([]); // Empty if no category

        return view('store.home', compact('clothesProducts', 'jewelryProducts'));
    })->name('home');

    // Shop / Products
    Route::get('/shop', function (\Illuminate\Http\Request $request) {
        $query = \App\Models\Product::where('is_active', true)->with('media');

        $activeCategory = null;
        if ($request->has('category')) {
            $category = \App\Models\Category::where('slug', $request->category)->first();
            if ($category) {
                $query->where('category_id', $category->id);
                $activeCategory = $category->name;
            }
        }

        $products = $query->latest()->paginate(12);

        return view('store.shop', compact('products', 'activeCategory'));
    })->name('shop');
    Route::get('/shop/{slug}', function ($slug) {
        $product = \App\Models\Product::where('slug', $slug)->with('media', 'category')->firstOrFail();
        return view('store.product', compact('product'));
    })->name('product');

    // Cart & Checkout
    Route::view('/cart', 'store.cart')->name('cart');
    Route::view('/checkout', 'store.checkout')->name('checkout');

    // My Orders (auth optional — gate inside the view)
    Route::view('/my-orders', 'store.orders')->name('orders');

    // Search
    Route::view('/search', 'store.search')->name('search');

    // Static Pages
    Route::view('/about', 'store.about')->name('about');
    Route::view('/contact', 'store.contact')->name('contact');
    Route::view('/faq', 'store.faq')->name('faq');
    Route::view('/returns', 'store.returns')->name('returns');
    Route::view('/shipping', 'store.shipping')->name('shipping');
    Route::view('/privacy', 'store.privacy')->name('privacy');
    Route::view('/terms', 'store.terms')->name('terms');
    Route::view('/sitemap', 'store.sitemap')->name('sitemap');
});

/*
|--------------------------------------------------------------------------
| ADMIN / DASHBOARD ROUTES (Auth Protected)
|--------------------------------------------------------------------------
*/
Volt::route('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Volt::route('/categories', 'categories.index')
    ->middleware(['auth', 'verified'])
    ->name('categories.index');

Volt::route('/products', 'products.index')
    ->middleware(['auth', 'verified'])
    ->name('products.index');

Volt::route('/products/create', 'products.create')
    ->middleware(['auth', 'verified'])
    ->name('products.create');

Volt::route('/products/{product}/edit', 'products.edit')
    ->middleware(['auth', 'verified'])
    ->name('products.edit');

Volt::route('/orders', 'orders.index')
    ->middleware(['auth', 'verified'])
    ->name('orders.index');

Volt::route('/orders/{order}', 'orders.show')
    ->middleware(['auth', 'verified'])
    ->name('orders.show');

Volt::route('/customers', 'customers.index')
    ->middleware(['auth', 'verified'])
    ->name('customers.index');

Volt::route('/inventory', 'inventory.index')
    ->middleware(['auth', 'verified'])
    ->name('inventory.index');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
