@extends('layouts.erp')

@section('title', 'Tablas del Sistema')

@php
    $tables = \DB::select("SELECT name FROM sqlite_master WHERE type='table' ORDER BY name");
@endphp

@section('erp-content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-qsp-black-800">Tablas - <span class="text-qsp-green-600">Sistema</span></h1>
            <p class="text-sm text-qsp-black-500 mt-0.5">Visualización y gestión de tablas de la base de datos</p>
        </div>
        <div class="flex items-center gap-3">
            <button class="px-4 py-2 bg-white border border-qsp-green-300 text-qsp-black-700 rounded-lg hover:bg-qsp-green-50 transition font-medium flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">refresh</span>
                Actualizar
            </button>
            <button class="px-4 py-2 bg-qsp-green-400 text-white rounded-lg hover:bg-qsp-green-600 transition font-medium flex items-center gap-2 shadow-md">
                <span class="material-symbols-outlined text-sm">database</span>
                Exportar DB
            </button>
        </div>
    </div>

    <!-- Estado de la Base de Datos -->
    <div class="bg-gradient-to-r from-qsp-green-500 to-qsp-green-600 rounded-xl shadow-lg p-6 text-white">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 bg-white/20 rounded-xl flex items-center justify-center">
                    <span class="material-symbols-outlined text-4xl">database</span>
                </div>
                <div>
                    <h2 class="text-2xl font-bold">Base de Datos SQLite</h2>
                    <p class="text-white/80">{{ count($tables) }} tablas registradas</p>
                </div>
            </div>
            <div class="text-right">
                <p class="text-sm text-white/70">Estado</p>
                <p class="text-3xl font-bold">Conectado</p>
            </div>
        </div>
    </div>

    <!-- Acciones Rápidas -->
    <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
        <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-qsp-green-600">bolt</span>
            Acciones Rápidas
        </h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <button class="p-4 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-2xl">search</span>
                <span class="font-medium text-sm">Consultar</span>
            </button>
            <button class="p-4 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-2xl">file_download</span>
                <span class="font-medium text-sm">Exportar</span>
            </button>
            <button class="p-4 bg-gradient-to-r from-orange-500 to-orange-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-2xl">backup</span>
                <span class="font-medium text-sm">Backup</span>
            </button>
            <button class="p-4 bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-2xl">restore</span>
                <span class="font-medium text-sm">Restaurar</span>
            </button>
        </div>
    </div>

    <!-- Tablas del Sistema -->
    <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
        <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-qsp-green-600">table_view</span>
            Tablas de la Base de Datos
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
            @foreach($tables as $table)
                <div class="flex items-center justify-between p-3 bg-qsp-green-50 rounded-lg border border-qsp-green-100 hover:bg-qsp-green-100 transition-colors cursor-pointer">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-qsp-green-200 rounded flex items-center justify-center">
                            <span class="material-symbols-outlined text-qsp-green-700 text-sm">table_view</span>
                        </div>
                        <span class="text-sm font-medium text-qsp-black-800">{{ $table->name }}</span>
                    </div>
                    <span class="material-symbols-outlined text-qsp-black-400 text-sm">chevron_right</span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-blue-600">people</span>
                </div>
                <h4 class="font-semibold text-qsp-black-800">Usuarios</h4>
            </div>
            <p class="text-3xl font-bold text-blue-600">{{ \App\Models\User::count() }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Total registrados</p>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-green-600">inventory_2</span>
                </div>
                <h4 class="font-semibold text-qsp-black-800">Productos</h4>
            </div>
            <p class="text-3xl font-bold text-green-600">{{ \App\Models\Product::count() }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">En inventario</p>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-purple-600">shopping_cart</span>
                </div>
                <h4 class="font-semibold text-qsp-black-800">Órdenes</h4>
            </div>
            <p class="text-3xl font-bold text-purple-600">{{ \App\Models\Order::count() }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Total órdenes</p>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-orange-600">category</span>
                </div>
                <h4 class="font-semibold text-qsp-black-800">Categorías</h4>
            </div>
            <p class="text-3xl font-bold text-orange-600">{{ \App\Models\Category::count() }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Categorías activas</p>
        </div>
    </div>
</div>
@endsection
