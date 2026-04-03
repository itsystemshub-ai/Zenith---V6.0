<?php

use Illuminate\Support\Facades\Route;
use RYTDV\Products\Http\Controllers\Web\HomeController;
use RYTDV\Products\Http\Controllers\Admin\ProductController;
use RYTDV\Products\Http\Controllers\Admin\CategoryController;

/*
|--------------------------------------------------------------------------
| Product Module Routes
|--------------------------------------------------------------------------
*/

// Rutas públicas de productos
Route::middleware('web')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/productos', [HomeController::class, 'products'])->name('products.index');
    Route::get('/productos/{slug}', [HomeController::class, 'show'])->name('products.show');
    Route::get('/categorias', [HomeController::class, 'categories'])->name('categories.index');
    Route::get('/categorias/{slug}', [HomeController::class, 'category'])->name('categories.show');
});

// Rutas de administración de productos
Route::middleware(['web', 'auth', 'role:admin|manager'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('products', ProductController::class);
    Route::resource('categories', CategoryController::class);
});
