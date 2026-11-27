<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\ThreeDController;

/*
|--------------------------------------------------------------------------
| GILLD Atelier Web Routes
|--------------------------------------------------------------------------
*/

// Public Storefront & 3D Flow
Route::get('/', [ProductController::class, 'home'])->name('home');
Route::get('/catalog', [ProductController::class, 'index'])->name('catalog');
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');
Route::get('/checkout', [ProductController::class, 'checkout'])->name('checkout');

// Consignment / Sell Flow
Route::get('/sell', [SellerController::class, 'index'])->name('sell');
Route::post('/sell', [SellerController::class, 'store'])->name('sell.store');

// 3D Image Processing Bridge
Route::post('/threed/process-image', [ThreeDController::class, 'processImage'])->name('threed.process');

// Admin Backoffice
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::get('/create', [AdminController::class, 'create'])->name('create');
    Route::post('/store', [AdminController::class, 'store'])->name('store');
    Route::delete('/product/{id}', [AdminController::class, 'destroy'])->name('destroy');
});
