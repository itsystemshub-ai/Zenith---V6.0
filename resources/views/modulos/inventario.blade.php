@extends('layouts.erp')

@section('title', 'Módulo Inventario')

@php
    $stockTotal = \App\Models\Product::sum('stock');
    $productosActivos = \App\Models\Product::where('active', true)->count();
    $stockBajo = \App\Models\Product::where('stock', '<=', 10)->count();
    $sinStock = \App\Models\Product::where('stock', 0)->count();
    $totalCategorias = \App\Models\Category::count();
@endphp

@section('erp-content')
    <div class="space-y-6">
        <!-- Header del Módulo -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-qsp-black-800">Módulo <span class="text-qsp-green-600">Inventario</span>
                </h1>
                <p class="text-sm text-qsp-black-500 mt-0.5">Control multi-almacén, trazabilidad de lotes y valoración de
                    inventario</p>
            </div>
        </div>

        <!-- Acciones Rápidas -->
        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-qsp-green-600">bolt</span>
                Acciones Rápidas
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <a href="{{ route('admin.products.index') }}"
                    class="p-4 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-2">
                    <span class="material-symbols-outlined text-2xl">package</span>
                    <span class="font-medium text-sm">Productos</span>
                </a>
                <a href="{{ route('admin.categories.index') }}"
                    class="p-4 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-2">
                    <span class="material-symbols-outlined text-2xl">category</span>
                    <span class="font-medium text-sm">Categorías</span>
                </a>
                <a href="{{ route('modulos.inventario.reportes') }}"
                    class="p-4 bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-2">
                    <span class="material-symbols-outlined text-2xl">assessment</span>
                    <span class="font-medium text-sm">Reportes</span>
                </a>
                <a href="{{ route('modulos.inventario.movimientos') }}"
                    class="p-4 bg-gradient-to-r from-orange-500 to-orange-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-2">
                    <span class="material-symbols-outlined text-2xl">swap_horiz</span>
                    <span class="font-medium text-sm">Movimientos</span>
                </a>
            </div>
        </div>

        <!-- KPI Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Stock Total -->
            <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-2 rounded-xl bg-blue-100 text-blue-600">
                        <span class="material-symbols-outlined">inventory_2</span>
                    </div>
                    <span class="text-green-600 text-xs font-bold flex items-center gap-1">
                        <span class="material-symbols-outlined text-xs">check_circle</span> Óptimo
                    </span>
                </div>
                <p class="text-xs text-qsp-black-500 uppercase tracking-widest font-medium mb-1">Stock Total</p>
                <p class="text-3xl font-bold text-qsp-black-800">{{ number_format($stockTotal) }}</p>
                <p class="text-xs text-qsp-black-500 mt-1">{{ $productosActivos }} productos activos</p>
            </div>

            <!-- Stock Bajo -->
            <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-2 rounded-xl bg-orange-100 text-orange-600">
                        <span class="material-symbols-outlined">warning</span>
                    </div>
                    <span class="text-orange-600 text-xs font-bold flex items-center gap-1">
                        <span class="material-symbols-outlined text-xs">warning</span> Revisar
                    </span>
                </div>
                <p class="text-xs text-qsp-black-500 uppercase tracking-widest font-medium mb-1">Stock Bajo</p>
                <p class="text-3xl font-bold text-qsp-black-800">{{ $stockBajo }}</p>
                <p class="text-xs text-qsp-black-500 mt-1">Productos con stock ≤ 10</p>
            </div>

            <!-- Sin Stock -->
            <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-2 rounded-xl bg-red-100 text-red-600">
                        <span class="material-symbols-outlined">cancel</span>
                    </div>
                    <span class="text-red-600 text-xs font-bold flex items-center gap-1">
                        <span class="material-symbols-outlined text-xs">error</span> Urgente
                    </span>
                </div>
                <p class="text-xs text-qsp-black-500 uppercase tracking-widest font-medium mb-1">Sin Stock</p>
                <p class="text-3xl font-bold text-qsp-black-800">{{ $sinStock }}</p>
                <p class="text-xs text-qsp-black-500 mt-1">Productos agotados</p>
            </div>

            <!-- Categorías -->
            <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-2 rounded-xl bg-purple-100 text-purple-600">
                        <span class="material-symbols-outlined">category</span>
                    </div>
                    <span class="text-qsp-green-600 text-xs font-bold flex items-center gap-1">
                        <span class="material-symbols-outlined text-xs">folder</span> {{ $totalCategorias }}
                    </span>
                </div>
                <p class="text-xs text-qsp-black-500 uppercase tracking-widest font-medium mb-1">Categorías</p>
                <p class="text-3xl font-bold text-qsp-black-800">{{ $totalCategorias }}</p>
                <p class="text-xs text-qsp-black-500 mt-1">Clasificaciones activas</p>
            </div>
        </div>

        <!-- Main Features Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Gestión de Stock -->
            <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-qsp-green-600">inventory_2</span>
                    Gestión de Stock
                </h3>
                <div class="space-y-3">
                    <a href="{{ route('modulos.inventario.valoracion') }}"
                        class="flex items-center justify-between p-3 bg-qsp-green-50 rounded-lg hover:bg-qsp-green-100 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="p-2 rounded-lg bg-blue-100 text-blue-600">
                                <span class="material-symbols-outlined">attach_money</span>
                            </div>
                            <div>
                                <p class="font-medium text-qsp-black-800">Valoración de Inventario</p>
                                <p class="text-xs text-qsp-black-500">Valor por categoría</p>
                            </div>
                        </div>
                        <span class="material-symbols-outlined text-qsp-black-500">chevron_right</span>
                    </a>
                    <a href="{{ route('modulos.inventario.movimientos') }}"
                        class="flex items-center justify-between p-3 bg-qsp-green-50 rounded-lg hover:bg-qsp-green-100 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="p-2 rounded-lg bg-green-100 text-green-600">
                                <span class="material-symbols-outlined">swap_horiz</span>
                            </div>
                            <div>
                                <p class="font-medium text-qsp-black-800">Movimientos</p>
                                <p class="text-xs text-qsp-black-500">Entradas, salidas y ajustes</p>
                            </div>
                        </div>
                        <span class="material-symbols-outlined text-qsp-black-500">chevron_right</span>
                    </a>
                    <a href="{{ route('modulos.inventario.kardex') }}"
                        class="flex items-center justify-between p-3 bg-qsp-green-50 rounded-lg hover:bg-qsp-green-100 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="p-2 rounded-lg bg-purple-100 text-purple-600">
                                <span class="material-symbols-outlined">history</span>
                            </div>
                            <div>
                                <p class="font-medium text-qsp-black-800">Kardex de Producto</p>
                                <p class="text-xs text-qsp-black-500">Historial por producto</p>
                            </div>
                        </div>
                        <span class="material-symbols-outlined text-qsp-black-500">chevron_right</span>
                    </a>
                </div>
            </div>

            <!-- Reportes y Ajustes -->
            <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-qsp-green-600">analytics</span>
                    Reportes y Ajustes
                </h3>
                <div class="space-y-3">
                    <a href="{{ route('modulos.inventario.reportes') }}"
                        class="flex items-center justify-between p-3 bg-qsp-green-50 rounded-lg hover:bg-qsp-green-100 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="p-2 rounded-lg bg-emerald-100 text-emerald-600">
                                <span class="material-symbols-outlined">assessment</span>
                            </div>
                            <div>
                                <p class="font-medium text-qsp-black-800">Reportes de Inventario</p>
                                <p class="text-xs text-qsp-black-500">Stock y categorías</p>
                            </div>
                        </div>
                        <span class="material-symbols-outlined text-qsp-black-500">chevron_right</span>
                    </a>
                    <a href="{{ route('modulos.inventario.ajustes') }}"
                        class="flex items-center justify-between p-3 bg-qsp-green-50 rounded-lg hover:bg-qsp-green-100 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="p-2 rounded-lg bg-orange-100 text-orange-600">
                                <span class="material-symbols-outlined">edit_note</span>
                            </div>
                            <div>
                                <p class="font-medium text-qsp-black-800">Ajustes de Inventario</p>
                                <p class="text-xs text-qsp-black-500">Correcciones de stock</p>
                            </div>
                        </div>
                        <span class="material-symbols-outlined text-qsp-black-500">chevron_right</span>
                    </a>
                    <a href="{{ route('admin.products.index') }}"
                        class="flex items-center justify-between p-3 bg-qsp-green-50 rounded-lg hover:bg-qsp-green-100 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="p-2 rounded-lg bg-cyan-100 text-cyan-600">
                                <span class="material-symbols-outlined">package</span>
                            </div>
                            <div>
                                <p class="font-medium text-qsp-black-800">Ver Productos</p>
                                <p class="text-xs text-qsp-black-500">Listado completo</p>
                            </div>
                        </div>
                        <span class="material-symbols-outlined text-qsp-black-500">chevron_right</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
