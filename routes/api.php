<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\UserController;

/*
|--------------------------------------------------------------------------
| API Routes - Radiadores y Tanques de Venezuela
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group.
|
*/

// Rutas públicas
Route::prefix('v1')->group(function () {
    // Productos públicos
    Route::get('/products', [ProductController::class, 'index'])->name('api.products.index');
    Route::get('/products/{slug}', [ProductController::class, 'show'])->name('api.products.show');
    
    // Categorías públicas
    Route::get('/categories', [CategoryController::class, 'index'])->name('api.categories.index');
    Route::get('/categories/{slug}', [CategoryController::class, 'show'])->name('api.categories.show');
    
    // Búsqueda de productos
    Route::get('/search', [ProductController::class, 'search'])->name('api.products.search');
});

// Rutas protegidas con Sanctum
Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    // Usuario autenticado
    Route::get('/user', function (Request $request) {
        return $request->user();
    })->name('api.user');
    
    // Productos (CRUD completo para autenticados)
    Route::apiResource('products', ProductController::class)->except(['index', 'show']);
    
    // Perfil de usuario
    Route::get('/profile', [UserController::class, 'show'])->name('api.profile.show');
    Route::put('/profile', [UserController::class, 'update'])->name('api.profile.update');
    
    // Tokens API
    Route::post('/tokens', function (Request $request) {
        $token = $request->user()->createToken($request->token_name ?? 'api-token');
        return response()->json(['token' => $token->plainTextToken]);
    })->name('api.tokens.create');
    
    Route::delete('/tokens/{id}', function (Request $request, $id) {
        $request->user()->tokens()->where('id', $id)->delete();
        return response()->json(['message' => 'Token eliminado']);
    })->name('api.tokens.delete');
});
