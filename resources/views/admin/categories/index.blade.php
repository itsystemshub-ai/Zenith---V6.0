@extends('layouts.erp')

@section('title', 'Categorías')

@section('erp-content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-qsp-black-800">Inventario - <span
                        class="text-qsp-green-600">Categorías</span></h1>
                <p class="text-sm text-qsp-black-500 mt-0.5">Gestión de categorías del catálogo</p>
            </div>
            <div class="flex items-center gap-3">
                <button
                    class="px-4 py-2 bg-white border border-qsp-green-300 text-qsp-black-700 rounded-lg hover:bg-qsp-green-50 transition font-medium flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">file_download</span>
                    Exportar
                </button>
                <button
                    class="px-4 py-2 bg-qsp-green-400 text-white rounded-lg hover:bg-qsp-green-600 transition font-medium flex items-center gap-2 shadow-md">
                    <span class="material-symbols-outlined text-sm">add</span>
                    Nueva Categoría
                </button>
            </div>
        </div>

        <!-- KPI Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-blue-600">folder</span>
                    </div>
                    <h4 class="font-semibold text-qsp-black-800">Total Categorías</h4>
                </div>
                <p class="text-3xl font-bold text-blue-600">{{ \App\Models\Category::count() }}</p>
                <p class="text-xs text-qsp-black-500 mt-1">Categorías registradas</p>
            </div>

            <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-green-600">package_2</span>
                    </div>
                    <h4 class="font-semibold text-qsp-black-800">Total Productos</h4>
                </div>
                <p class="text-3xl font-bold text-green-600">{{ \App\Models\Product::count() }}</p>
                <p class="text-xs text-qsp-black-500 mt-1">En todas las categorías</p>
            </div>

            <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-purple-600">trending_up</span>
                    </div>
                    <h4 class="font-semibold text-qsp-black-800">Más Productos</h4>
                </div>
                @php
                    $catMasProductos = \App\Models\Category::withCount('products')
                        ->orderByDesc('products_count')
                        ->first();
                @endphp
                <p class="text-3xl font-bold text-purple-600">{{ $catMasProductos->name ?? 'N/A' }}</p>
                <p class="text-xs text-qsp-black-500 mt-1">{{ $catMasProductos->products_count ?? 0 }} productos</p>
            </div>
        </div>

        <!-- Lista de Categorías -->
        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-qsp-black-800 flex items-center gap-2">
                    <span class="material-symbols-outlined text-qsp-green-600">folder</span>
                    Listado de Categorías
                </h3>
                <div class="relative">
                    <span
                        class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-qsp-black-400 text-sm">search</span>
                    <input type="text" placeholder="Buscar categoría..."
                        class="pl-10 pr-4 py-2 border border-qsp-green-200 rounded-lg text-sm focus:ring-2 focus:ring-qsp-green-500 focus:border-transparent">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse(\App\Models\Category::withCount('products')->latest()->get() as $categoria)
                    <div
                        class="flex items-center justify-between p-4 bg-qsp-green-50 rounded-lg border border-qsp-green-100 hover:bg-qsp-green-100 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-qsp-green-200 rounded-lg flex items-center justify-center">
                                <span class="material-symbols-outlined text-qsp-green-700">folder</span>
                            </div>
                            <div>
                                <p class="font-semibold text-qsp-black-800">{{ $categoria->name }}</p>
                                <p class="text-xs text-qsp-black-500">{{ $categoria->products_count }} productos</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1">
                            <button
                                class="p-1.5 text-qsp-black-500 hover:text-qsp-green-600 hover:bg-qsp-green-200 rounded transition"
                                title="Ver">
                                <span class="material-symbols-outlined text-sm">visibility</span>
                            </button>
                            <button
                                class="p-1.5 text-qsp-black-500 hover:text-blue-600 hover:bg-blue-100 rounded transition"
                                title="Editar">
                                <span class="material-symbols-outlined text-sm">edit</span>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-8 text-qsp-black-500">
                        <span class="material-symbols-outlined text-4xl mb-2">inbox</span>
                        <p>No hay categorías registradas</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
