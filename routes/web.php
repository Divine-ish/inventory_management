<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::redirect('/', '/dashboard')->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');

    // Products
    Volt::route('products', 'products.index')->name('products.index');
    Volt::route('products/create', 'products.create')->name('products.create');
    Volt::route('products/{product}/edit', 'products.edit')->name('products.edit');

    // Suppliers
    Volt::route('suppliers', 'suppliers.index')->name('suppliers.index');
    Volt::route('suppliers/create', 'suppliers.create')->name('suppliers.create');
    Volt::route('suppliers/{supplier}/edit', 'suppliers.edit')->name('suppliers.edit');

    // Stock In
    Volt::route('stock-in', 'stock-in.index')->name('stock-in.index');
    Volt::route('stock-in/create', 'stock-in.create')->name('stock-in.create');

    // Stock Out
    Volt::route('stock-out', 'stock-out.index')->name('stock-out.index');
    Volt::route('stock-out/create', 'stock-out.create')->name('stock-out.create');

    // Reports
    Volt::route('reports', 'reports.index')->name('reports.index');
});

require __DIR__.'/auth.php';
