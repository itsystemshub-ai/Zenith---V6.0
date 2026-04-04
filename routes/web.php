<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReportesController;
use App\Http\Controllers\ModuloController;

/*
|--------------------------------------------------------------------------
| Rutas Web - Radiadores y Tanques de Venezuela
|--------------------------------------------------------------------------
*/

// Rutas públicas
Route::middleware('web')->group(function () {
    // Home / Inicio
    Route::get('/inicio', [HomeController::class, 'index'])->name('home');
    // Redirigir raíz a /inicio
    Route::redirect('/', '/inicio');

    // Productos
    Route::get('/productos', [HomeController::class, 'products'])->name('products.index');
    Route::get('/productos/{slug}', [HomeController::class, 'showProduct'])->name('products.show');

    // Categorías
    Route::get('/categorias', [HomeController::class, 'categories'])->name('categories.index');
    Route::get('/categorias/{slug}', [HomeController::class, 'showCategory'])->name('categories.show');

    // Carrito de compras
    Route::get('/carrito', [CartController::class, 'index'])->name('cart.index');
    Route::post('/carrito/agregar/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/carrito/item/{itemId}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/carrito/item/{itemId}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/carrito/vaciar', [CartController::class, 'clear'])->name('cart.clear');

    // Checkout (puede ser guest o auth)
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index')->middleware('auth');
    Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process')->middleware('auth');

    // Páginas estáticas
    Route::get('/contactenos', [PageController::class, 'contact'])->name('contact');
    Route::post('/contactenos', [PageController::class, 'contactSubmit'])->name('contact.submit');
    Route::get('/nosotros', [PageController::class, 'about'])->name('about');
    Route::get('/catalogo-tecnico', [PageController::class, 'catalogoTecnico'])->name('catalogo.tecnico');

    // Chatbot
    Route::post('/chat/search', [ChatController::class, 'search'])->name('chat.search');
});

// Dashboard y perfil (requiere autenticación)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Productos (ERP con sidebar)
    Route::get('/admin/products', function () {
        return view('admin.products.index');
    })->name('admin.products.index');

    Route::get('/admin/products/create', function () {
        return view('admin.products.create');
    })->name('admin.products.create');

    Route::get('/admin/products/{id}/edit', function ($id) {
        return view('admin.products.edit');
    })->name('admin.products.edit');

    Route::get('/admin/products/{id}', function ($id) {
        return view('admin.products.show');
    })->name('admin.products.show');

    // Eliminar producto (ruta necesaria para el formulario)
    Route::delete('/admin/products/{id}', [App\Http\Controllers\Admin\ProductController::class, 'destroy'])
        ->name('admin.products.destroy');

    // Eliminar múltiples productos
    Route::delete('/admin/products-bulk', [App\Http\Controllers\Admin\ProductController::class, 'bulkDestroy'])
        ->name('admin.products.bulk-destroy');

    // Eliminar TODOS los productos (limpiar tabla)
    Route::delete('/admin/products-truncate', [App\Http\Controllers\Admin\ProductController::class, 'truncate'])
        ->name('admin.products.truncate');

    // Importar productos desde Excel
    Route::post('/admin/products/import', [App\Http\Controllers\Admin\ProductController::class, 'import'])
        ->name('admin.products.import');

    // Obtener progreso de importación
    Route::get('/admin/products/import-progress', [App\Http\Controllers\Admin\ProductController::class, 'importProgress'])
        ->name('admin.products.import-progress');

    // Categorías (ERP con sidebar)
    Route::get('/admin/categories', function () {
        return view('admin.categories.index');
    })->name('admin.categories.index');

    Route::get('/admin/categories/create', function () {
        return view('admin.categories.create');
    })->name('admin.categories.create');

    Route::get('/admin/categories/{id}/edit', function ($id) {
        return view('admin.categories.edit');
    })->name('admin.categories.edit');

    Route::get('/admin/categories/{id}', function ($id) {
        return view('admin.categories.show');
    })->name('admin.categories.show');

    // Mis Órdenes
    Route::get('/mis-ordenes', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/mis-ordenes/{order}', [OrderController::class, 'show'])->name('orders.show');

    // Perfil de usuario
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Notificaciones
    Route::get('/notifications', function () {
        return view('profile.notifications', [
            'notifications' => auth()->user()->notifications()->paginate(10)
        ]);
    })->name('notifications.index');

    Route::post('/notifications/{id}/read', function ($id) {
        auth()->user()->notifications()->where('id', $id)->update(['read_at' => now()]);
        return back();
    })->name('notifications.read');

    Route::get('/reportes/dashboard', [ReportesController::class, 'dashboard'])
        ->name('reportes.dashboard');

    // Reportes de categorías
    Route::get('/reportes/categorias', [ReportesController::class, 'categorias'])
        ->name('reportes.categorias');

    // Reporte de inventario por categoría
    Route::get('/reportes/inventario-categoria', [ReportesController::class, 'inventarioPorCategoria'])
        ->name('reportes.inventario-categoria');

    // Módulos funcionales - ERP Zenith
    // Inventario
    // Módulo Inventario
    Route::get('/modulos/inventario', [ModuloController::class, 'inventario'])->name('modulos.inventario');
    Route::get('/modulos/inventario/reportes', [ModuloController::class, 'inventarioReportes'])->name('modulos.inventario.reportes');
    Route::get('/modulos/inventario/movimientos', [ModuloController::class, 'movimientos'])->name('modulos.inventario.movimientos');
    Route::get('/modulos/inventario/kardex/{productId?}', [ModuloController::class, 'kardex'])->name('modulos.inventario.kardex');
    Route::get('/modulos/inventario/valoracion', [ModuloController::class, 'valoracion'])->name('modulos.inventario.valoracion');
    Route::get('/modulos/inventario/ajustes', [ModuloController::class, 'ajustes'])->name('modulos.inventario.ajustes');
    Route::get('/modulos/inventario/logistica', [ModuloController::class, 'logistica'])->name('modulos.inventario.logistica');

    // Instalación PWA - Botón en header, no requiere página
    // Route::get('/admin/install', ...) - PWA install via JS button

    // Módulo Comercial
    Route::get('/modulos/inventario/reportes', [ModuloController::class, 'inventarioReportes'])->name('modulos.inventario.reportes');

    // Comercial / Ventas
    Route::get('/modulos/comercial', [ModuloController::class, 'comercial'])->name('modulos.comercial');
    Route::get('/modulos/comercial/ventas', [ModuloController::class, 'ventas'])->name('modulos.comercial.ventas');
    Route::get('/modulos/comercial/ventas/reportes', [ModuloController::class, 'ventasReportes'])->name('modulos.comercial.reportes');
    Route::get('/modulos/comercial/crm', [ModuloController::class, 'crm'])->name('modulos.comercial.crm');
    Route::get('/modulos/comercial/pos', [ModuloController::class, 'pos'])->name('modulos.comercial.pos');
    Route::get('/modulos/comercial/marketing', [ModuloController::class, 'marketing'])->name('modulos.comercial.marketing');
    Route::get('/modulos/comercial/cotizador', [ModuloController::class, 'cotizador'])->name('modulos.comercial.cotizador');

    // Configuración
    Route::get('/modulos/configuracion', [ModuloController::class, 'configuracion'])->name('modulos.configuracion');
    Route::get('/modulos/configuracion/usuarios', [ModuloController::class, 'usuarios'])->name('modulos.configuracion.usuarios');
    Route::get('/modulos/configuracion/seguridad', [ModuloController::class, 'seguridad'])->name('modulos.configuracion.seguridad');
    Route::get('/modulos/configuracion/tablas', [ModuloController::class, 'tablas'])->name('modulos.configuracion.tablas');
    Route::get('/modulos/soporte', [ModuloController::class, 'soporte'])->name('modulos.soporte');

    // BI Avanzado
    Route::get('/modulos/bi-avanzado', [ModuloController::class, 'biAvanzado'])->name('modulos.bi-avanzado');
});

// Panel de Administración
Route::middleware(['auth', 'role:admin|manager'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // Productos (CRUD completo)
    Route::resource('products', \App\Http\Controllers\Admin\ProductController::class);

    // Categorías (CRUD completo)
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);

    // Órdenes (admin)
    Route::get('/orders', [OrderController::class, 'adminIndex'])->name('orders.index');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');

    // Reportes
    Route::get('/reports', function () {
        return view('admin.reports');
    })->name('reports');

    // Usuarios (solo admin)
    Route::middleware('role:admin')->group(function () {
        Route::get('/users', function () {
            return view('admin.users');
        })->name('users.index');
    });
});

// Rutas de autenticación (Breeze)
require __DIR__ . '/auth.php';

// Rutas para previsualización de archivos Stitch migrados
Route::get('/stitch-preview/{view}', function ($view) {
    if (view()->exists("stitch.$view")) {
        return view("stitch.$view");
    }
    abort(404);
})->name('stitch.preview');
