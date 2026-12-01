<?php

use App\Http\Controllers\Admin\AnalyticsController as AdminAnalyticsController;
use App\Http\Controllers\Admin\CatalogueController as AdminCatalogueController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Storefront\BookController;
use App\Http\Controllers\Storefront\CartController;
use App\Http\Controllers\Storefront\CheckoutController;
use App\Http\Controllers\Storefront\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/books', [BookController::class, 'index'])->name('books.index');
Route::get('/books/{slug}', [BookController::class, 'show'])->name('books.show');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/items/{item}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/items/{item}', [CartController::class, 'remove'])->name('cart.remove');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'place'])->name('checkout.place');
Route::get('/checkout/confirmation/{order}', [CheckoutController::class, 'confirmation'])->name('checkout.confirmation');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'permission:dashboard.view'])->prefix('admin')->name('admin.')->group(function () {
    // Analytics JSON endpoint (data only) — consumed by the merged Dashboard module.
    Route::get('/analytics/data', [AdminAnalyticsController::class, 'index'])->name('analytics.data');

    // Catalogue JSON endpoint + resourceful CRUD for the Catalogue module.
    Route::get('/catalogue/data', [AdminCatalogueController::class, 'index'])
        ->middleware('permission:catalogue.view')
        ->name('catalogue.data');
    Route::post('/catalogue', [AdminCatalogueController::class, 'store'])->name('catalogue.store');
    Route::put('/catalogue/{book}', [AdminCatalogueController::class, 'update'])->name('catalogue.update');
    Route::delete('/catalogue/{book}', [AdminCatalogueController::class, 'destroy'])
        ->middleware('permission:catalogue.delete')
        ->name('catalogue.destroy');

    // One real route per admin module so navigation no longer relies on # hashes.
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    foreach (AdminDashboardController::MODULES as $module) {
        if ($module === 'dashboard') {
            continue;
        }

        Route::get('/'.$module, [AdminDashboardController::class, 'index'])->name($module);
    }
});
