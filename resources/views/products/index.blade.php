@extends('layouts.erp')

@section('title', 'Productos')

@section('erp-content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-qsp-black-800">Inventario - <span class="text-qsp-green-600">Productos</span></h1>
            <p class="text-sm text-qsp-black-500 mt-0.5">Gestión de productos del catálogo</p>
        </div>
        <div class="flex items-center gap-3">
            <button class="px-4 py-2 bg-white border border-qsp-green-300 text-qsp-black-700 rounded-lg hover:bg-qsp-green-50 transition font-medium flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">file_download</span>
                Exportar
            </button>
            <button class="px-4 py-2 bg-qsp-green-400 text-white rounded-lg hover:bg-qsp-green-600 transition font-medium flex items-center gap-2 shadow-md">
                <span class="material-symbols-outlined text-sm">add</span>
                Nuevo Producto
            </button>
        </div>
    </div>

    <!-- KPI Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-blue-600">package_2</span>
                </div>
                <h4 class="font-semibold text-qsp-black-800">Total Productos</h4>
            </div>
            <p class="text-3xl font-bold text-blue-600">{{ \App\Models\Product::count() }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Productos registrados</p>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-green-600">check_circle</span>
                </div>
                <h4 class="font-semibold text-qsp-black-800">Activos</h4>
            </div>
            <p class="text-3xl font-bold text-green-600">{{ \App\Models\Product::where('active', true)->count() }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Productos publicados</p>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-orange-600">warning</span>
                </div>
                <h4 class="font-semibold text-qsp-black-800">Stock Bajo</h4>
            </div>
            <p class="text-3xl font-bold text-orange-600">{{ \App\Models\Product::where('stock', '<=', 10)->count() }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Productos ≤ 10 unidades</p>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-red-600">cancel</span>
                </div>
                <h4 class="font-semibold text-qsp-black-800">Sin Stock</h4>
            </div>
            <p class="text-3xl font-bold text-red-600">{{ \App\Models\Product::where('stock', 0)->count() }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Productos agotados</p>
        </div>
    </div>

    <!-- Lista de Productos -->
    <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-qsp-black-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-qsp-green-600">inventory_2</span>
                Listado de Productos
            </h3>
            <div class="flex items-center gap-2">
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-qsp-black-400 text-sm">search</span>
                    <input type="text" placeholder="Buscar producto..." class="pl-10 pr-4 py-2 border border-qsp-green-200 rounded-lg text-sm focus:ring-2 focus:ring-qsp-green-500 focus:border-transparent">
                </div>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-qsp-green-100">
                        <th class="text-left py-3 px-4 text-sm font-semibold text-qsp-black-700">Producto</th>
                        <th class="text-left py-3 px-4 text-sm font-semibold text-qsp-black-700">Categoría</th>
                        <th class="text-center py-3 px-4 text-sm font-semibold text-qsp-black-700">Stock</th>
                        <th class="text-right py-3 px-4 text-sm font-semibold text-qsp-black-700">Precio</th>
                        <th class="text-center py-3 px-4 text-sm font-semibold text-qsp-black-700">Estado</th>
                        <th class="text-center py-3 px-4 text-sm font-semibold text-qsp-black-700">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(\App\Models\Product::with('category')->latest()->get() as $producto)
                        <tr class="border-b border-qsp-green-50 hover:bg-qsp-green-50 transition-colors">
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-qsp-green-100 rounded-lg flex items-center justify-center">
                                        <span class="material-symbols-outlined text-qsp-green-600 text-sm">package</span>
                                    </div>
                                    <div>
                                        <p class="font-medium text-qsp-black-800">{{ $producto->name }}</p>
                                        @if($producto->sku)
                                            <p class="text-xs text-qsp-black-500">{{ $producto->sku }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="text-sm text-qsp-black-600">{{ $producto->category->name ?? 'Sin categoría' }}</span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="text-sm font-semibold {{ $producto->stock <= 10 ? 'text-orange-600' : 'text-qsp-black-800' }}">{{ $producto->stock }}</span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <span class="text-sm font-bold text-qsp-green-600">${{ number_format($producto->price ?? 0, 2) }}</span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($producto->active)
                                    <span class="px-2 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">Activo</span>
                                @else
                                    <span class="px-2 py-1 bg-gray-100 text-gray-700 text-xs font-semibold rounded-full">Inactivo</span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex items-center justify-center gap-2">
                                    <button class="p-1.5 text-qsp-black-500 hover:text-qsp-green-600 hover:bg-qsp-green-100 rounded transition" title="Ver">
                                        <span class="material-symbols-outlined text-sm">visibility</span>
                                    </button>
                                    <button class="p-1.5 text-qsp-black-500 hover:text-blue-600 hover:bg-blue-100 rounded transition" title="Editar">
                                        <span class="material-symbols-outlined text-sm">edit</span>
                                    </button>
                                    <button class="p-1.5 text-qsp-black-500 hover:text-red-600 hover:bg-red-100 rounded transition" title="Eliminar">
                                        <span class="material-symbols-outlined text-sm">delete</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-qsp-black-500">
                                <span class="material-symbols-outlined text-4xl mb-2">inbox</span>
                                <p>No hay productos registrados</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
