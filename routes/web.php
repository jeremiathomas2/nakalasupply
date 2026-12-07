<?php

use App\Http\Controllers\Admin\AnalyticsController as AdminAnalyticsController;
use App\Http\Controllers\Admin\CatalogueController as AdminCatalogueController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\InventoryController as AdminInventoryController;
use App\Http\Controllers\Admin\ResourceController as AdminResourceController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Storefront\BookController;
use App\Http\Controllers\Storefront\CartController;
use App\Http\Controllers\Storefront\CheckoutController;
use App\Http\Controllers\Storefront\HomeController;
use App\Http\Controllers\Storefront\WishlistController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/books', [BookController::class, 'index'])->name('books.index');
Route::get('/books/search', [BookController::class, 'search'])->name('books.search');
Route::get('/books/{book:slug}', [BookController::class, 'show'])->name('books.show');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/cart/summary', [CartController::class, 'summary'])->name('cart.summary');
Route::middleware('throttle:cart')->group(function () {
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/items/{item}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/items/{item}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
});

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'place'])
    ->middleware('throttle:checkout')
    ->name('checkout.place');
Route::get('/checkout/confirmation/{order}', [CheckoutController::class, 'confirmation'])->name('checkout.confirmation');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:login')
        ->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:register')
        ->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::pattern('resource', implode('|', array_keys(config('admin_resources.resources'))));

Route::middleware(['auth', 'permission:dashboard.view'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/analytics/data', [AdminAnalyticsController::class, 'index'])->name('analytics.data');

    Route::get('/resources/{resource}', [AdminResourceController::class, 'index'])->name('resources.index');
    Route::post('/resources/{resource}', [AdminResourceController::class, 'store'])->name('resources.store');
    Route::get('/resources/{resource}/{id}', [AdminResourceController::class, 'show'])->name('resources.show');
    Route::put('/resources/{resource}/{id}', [AdminResourceController::class, 'update'])->name('resources.update');
    Route::delete('/resources/{resource}/{id}', [AdminResourceController::class, 'destroy'])->name('resources.destroy');

    Route::get('/catalogue/data', [AdminCatalogueController::class, 'index'])
        ->middleware('permission:catalogue.view')
        ->name('catalogue.data');
    Route::post('/catalogue', [AdminCatalogueController::class, 'store'])->name('catalogue.store');
    Route::put('/catalogue/{book}', [AdminCatalogueController::class, 'update'])->name('catalogue.update');
    Route::delete('/catalogue/{book}', [AdminCatalogueController::class, 'destroy'])
        ->middleware('permission:catalogue.delete')
        ->name('catalogue.destroy');

    Route::post('/inventory/receive', [AdminInventoryController::class, 'receive'])
        ->middleware('permission:inventory.receive')
        ->name('inventory.receive');

    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    foreach (AdminDashboardController::MODULES as $module) {
        if ($module === 'dashboard') {
            continue;
        }

        Route::get('/'.$module, [AdminDashboardController::class, 'index'])->name($module);
    }
});
