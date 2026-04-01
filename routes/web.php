<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\Api\PublicProductController;
use App\Http\Controllers\DashboardController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes - FLUX Engine / Collab System
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin'       => Route::has('login'),
        'canRegister'    => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion'     => PHP_VERSION,
        // Passing your developer identity to the Welcome Screen
        'developer'      => [
            'name'   => 'Jasmin Torres',
            'role'   => 'Lead Software Developer',
            'system' => 'FLUX v1.0'
        ],
    ]);
})->name('welcome');

/**
 * AUTHENTICATED ROUTES
 * Specialized for Student & Administrative Portals
 */
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard Core
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Resource Management (CRUD)
    // Optimized for Supplier Registry, Product Catalog, and Inventory Tracking
    Route::resource('suppliers', SupplierController::class)->except(['show']);
    Route::resource('products', ProductController::class)->except(['show']);
    Route::resource('inventories', InventoryController::class)->except(['show']);

    // User Account & Profile Security
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });
});

/**
 * PUBLIC API / EXTERNAL ACCESS
 */
Route::get('/public-products', [PublicProductController::class, 'index'])->name('public.products');

require __DIR__ . '/auth.php';
