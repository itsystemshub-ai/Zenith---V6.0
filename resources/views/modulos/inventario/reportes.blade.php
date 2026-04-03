@extends('layouts.erp')

@section('title', 'Reportes de Inventario')

@section('erp-content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-qsp-black-800">Inventario - <span class="text-qsp-green-600">Reportes</span></h1>
            <p class="text-sm text-qsp-black-500 mt-0.5">Análisis detallado de inventario, valorización y movimientos</p>
        </div>
        <div class="flex items-center gap-3">
            <button class="px-4 py-2 bg-white border border-qsp-green-300 text-qsp-black-700 rounded-lg hover:bg-qsp-green-50 transition font-medium flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">file_download</span>
                Exportar PDF
            </button>
            <button class="px-4 py-2 bg-qsp-green-400 text-white rounded-lg hover:bg-qsp-green-600 transition font-medium flex items-center gap-2 shadow-md">
                <span class="material-symbols-outlined text-sm">download</span>
                Exportar Excel
            </button>
        </div>
    </div>

    <!-- KPI de Reportes -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-blue-600">inventory_2</span>
                </div>
                <h4 class="font-semibold text-qsp-black-800">Total Productos</h4>
            </div>
            <p class="text-3xl font-bold text-blue-600">{{ $productos->count() }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Productos registrados</p>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-green-600">attach_money</span>
                </div>
                <h4 class="font-semibold text-qsp-black-800">Valor Inventario</h4>
            </div>
            <p class="text-3xl font-bold text-green-600">${{ number_format($valorInventario, 2) }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Valor total en stock</p>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-purple-600">category</span>
                </div>
                <h4 class="font-semibold text-qsp-black-800">Categorías</h4>
            </div>
            <p class="text-3xl font-bold text-purple-600">{{ $categorias->count() }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Categorías activas</p>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-orange-600">warning</span>
                </div>
                <h4 class="font-semibold text-qsp-black-800">Bajo Stock</h4>
            </div>
            <p class="text-3xl font-bold text-orange-600">{{ $productosBajoStock->count() }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Productos ≤ 10 unidades</p>
        </div>
    </div>

    <!-- Productos por Categoría -->
    <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
        <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-qsp-green-600">category</span>
            Productos por Categoría
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($categorias as $categoria)
                <div class="flex items-center justify-between p-4 bg-qsp-green-50 rounded-lg border border-qsp-green-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-qsp-green-200 rounded-lg flex items-center justify-center">
                            <span class="material-symbols-outlined text-qsp-green-700">folder</span>
                        </div>
                        <div>
                            <p class="font-semibold text-qsp-black-800">{{ $categoria->name }}</p>
                            <p class="text-xs text-qsp-black-500">{{ $categoria->products_count }} productos</p>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-qsp-black-500 text-center py-8">No hay categorías registradas</p>
            @endforelse
        </div>
    </div>

    <!-- Lista de Productos -->
    <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
        <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-qsp-green-600">inventory_2</span>
            Inventario Detallado
        </h3>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-qsp-green-100">
                        <th class="text-left py-3 px-4 text-sm font-semibold text-qsp-black-700">Producto</th>
                        <th class="text-left py-3 px-4 text-sm font-semibold text-qsp-black-700">Categoría</th>
                        <th class="text-center py-3 px-4 text-sm font-semibold text-qsp-black-700">Stock</th>
                        <th class="text-right py-3 px-4 text-sm font-semibold text-qsp-black-700">Costo</th>
                        <th class="text-right py-3 px-4 text-sm font-semibold text-qsp-black-700">Precio</th>
                        <th class="text-right py-3 px-4 text-sm font-semibold text-qsp-black-700">Valor Total</th>
                        <th class="text-center py-3 px-4 text-sm font-semibold text-qsp-black-700">Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($productos as $producto)
                        <tr class="border-b border-qsp-green-50 hover:bg-qsp-green-50 transition-colors">
                            <td class="py-3 px-4">
                                <span class="text-sm font-medium text-qsp-black-800">{{ $producto->name }}</span>
                                @if($producto->sku)
                                    <p class="text-xs text-qsp-black-500">{{ $producto->sku }}</p>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <span class="text-sm text-qsp-black-600">{{ $producto->category->name ?? 'Sin categoría' }}</span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="text-sm font-semibold text-qsp-black-800">{{ $producto->stock }}</span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <span class="text-sm text-qsp-black-600">${{ number_format($producto->cost ?? 0, 2) }}</span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <span class="text-sm font-semibold text-qsp-green-600">${{ number_format($producto->price ?? 0, 2) }}</span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <span class="text-sm font-bold text-qsp-black-800">${{ number_format(($producto->stock ?? 0) * ($producto->cost ?? 0), 2) }}</span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($producto->stock == 0)
                                    <span class="px-2 py-1 bg-red-100 text-red-700 text-xs font-semibold rounded-full">Sin Stock</span>
                                @elseif($producto->stock <= 10)
                                    <span class="px-2 py-1 bg-orange-100 text-orange-700 text-xs font-semibold rounded-full">Bajo</span>
                                @else
                                    <span class="px-2 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">OK</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-qsp-black-500">
                                <span class="material-symbols-outlined text-4xl mb-2">inbox</span>
                                <p>No hay productos registrados</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Productos con Bajo Stock -->
    @if($productosBajoStock->count() > 0)
        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-qsp-green-600">warning</span>
                Productos con Bajo Stock
            </h3>
            <div class="space-y-2">
                @foreach($productosBajoStock as $producto)
                    <div class="flex items-center justify-between p-3 bg-orange-50 rounded-lg border border-orange-100">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-orange-100 rounded flex items-center justify-center">
                                <span class="material-symbols-outlined text-orange-600 text-sm">warning</span>
                            </div>
                            <div>
                                <p class="font-medium text-qsp-black-800">{{ $producto->name }}</p>
                                <p class="text-xs text-qsp-black-500">{{ $producto->category->name ?? 'Sin categoría' }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="text-sm font-bold text-orange-600">{{ $producto->stock }} unidades</span>
                            <button class="px-3 py-1 bg-orange-500 text-white text-xs font-medium rounded hover:bg-orange-600 transition">
                                Reponer
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
