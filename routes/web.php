<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('app.index');
});



Route::prefix('admin')->middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/banners', [BannerController::class, 'index'])->name('admin.banners');
    Route::post('/banners', [BannerController::class, 'store'])->name('admin.banners.store');
    Route::put('/banners/{banner}', [BannerController::class, 'update'])->name('admin.banners.update');
    Route::delete('/banners/{banner}', [BannerController::class, 'destroy'])->name('admin.banners.destroy');
    Route::get('/products', [ProductController::class, 'index'])->name('admin.products');
    Route::post('/products', [ProductController::class, 'store'])->name('admin.products.store');
    Route::put('/products/{category}', [ProductController::class, 'update'])->name('admin.products.update');
    Route::delete('/products/{category}', [ProductController::class, 'destroy'])->name('admin.products.destroy');
    Route::get('/products/{category}/items', [ProductController::class, 'categoryProducts'])->name('admin.products.items');
    Route::post('/products/{category}/items', [ProductController::class, 'storeProduct'])->name('admin.products.items.store');
    Route::put('/products/item/{product}', [ProductController::class, 'updateProduct'])->name('admin.products.items.update');
    Route::delete('/products/item/{product}', [ProductController::class, 'destroyProduct'])->name('admin.products.items.destroy');
    Route::patch('/products/item/{product}/toggle-new-arrival', [ProductController::class, 'toggleNewArrival'])->name('admin.products.items.toggle-new-arrival');
    Route::get('/certifications', [AdminController::class, 'certifications'])->name('admin.certifications');
    Route::get('/clientele', [AdminController::class, 'clientele'])->name('admin.clientele');
    Route::get('/news-events', [AdminController::class, 'newsEvents'])->name('admin.news-events');
    Route::get('/profile', [AdminController::class, 'profile'])->name('admin.profile');
    Route::patch('/profile', [AdminController::class, 'profileUpdate'])->name('admin.profile.update');
    Route::put('/profile/password', [AdminController::class, 'passwordUpdate'])->name('admin.password.update');
    Route::delete('/profile', [AdminController::class, 'profileDestroy'])->name('admin.profile.destroy');
});



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';