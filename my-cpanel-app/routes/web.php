<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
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
