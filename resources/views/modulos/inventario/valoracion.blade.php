@extends('layouts.erp')

@section('title', 'Valoración de Inventario')

@section('erp-content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-qsp-black-800">Valoración de <span class="text-qsp-green-600">Inventario</span></h1>
            <p class="text-sm text-qsp-black-500 mt-0.5">Análisis del valor monetario del inventario por categoría</p>
        </div>
        <a href="{{ route('modulos.inventario') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-sm font-medium flex items-center gap-2">
            <span class="material-symbols-outlined text-sm">arrow_back</span>
            Volver al Inventario
        </a>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-md p-6 text-white">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined">attach_money</span>
                </div>
                <h4 class="font-semibold">Valor Total</h4>
            </div>
            <p class="text-3xl font-bold">${{ number_format($valorTotal ?? 0, 2) }}</p>
            <p class="text-xs text-green-100 mt-1">Costo total del inventario</p>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-blue-600">category</span>
                </div>
                <h4 class="font-semibold text-qsp-black-800">Categorías</h4>
            </div>
            <p class="text-3xl font-bold text-blue-600">{{ count($valorPorCategoria ?? []) }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Clasificaciones activas</p>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-orange-600">warning</span>
                </div>
                <h4 class="font-semibold text-qsp-black-800">Precio < Costo</h4>
            </div>
            <p class="text-3xl font-bold text-orange-600">{{ $productosBajoCosto ?? 0 }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Productos con pérdida</p>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-purple-600">inventory</span>
                </div>
                <h4 class="font-semibold text-qsp-black-800">Productos</h4>
            </div>
            <p class="text-3xl font-bold text-purple-600">{{ $categorias->sum(function($c) { return $c->products->count(); }) }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Total en inventario</p>
        </div>
    </div>

    <!-- Valor por Categoría -->
    <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
        <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-qsp-green-600">pie_chart</span>
            Valor del Inventario por Categoría
        </h3>
        
        <div class="space-y-3">
            @foreach($valorPorCategoria ?? [] as $catId => $data)
                @php
                    $porcentaje = $valorTotal > 0 ? ($data['valor'] / $valorTotal) * 100 : 0;
                @endphp
                <div class="flex items-center gap-4 p-3 bg-qsp-green-50 rounded-lg">
                    <div class="flex-1">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-sm font-medium text-qsp-black-800">{{ $data['nombre'] }}</span>
                            <span class="text-sm font-bold text-qsp-green-600">${{ number_format($data['valor'], 2) }}</span>
                        </div>
                        <div class="w-full bg-qsp-green-200 rounded-full h-2">
                            <div class="bg-qsp-green-500 h-2 rounded-full transition-all" style="width: {{ $porcentaje }}%"></div>
                        </div>
                    </div>
                    <div class="text-right min-w-[120px]">
                        <span class="text-xs text-qsp-black-500">{{ $data['productos'] }} productos</span>
                        <span class="text-xs font-bold text-qsp-black-600 ml-2">{{ number_format($porcentaje, 1) }}%</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Detalle por Categoría -->
    @foreach($categorias as $categoria)
    <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-qsp-black-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-qsp-green-600">folder</span>
                {{ $categoria->name }}
            </h3>
            <a href="{{ route('admin.categories.index') }}" class="text-xs text-qsp-green-600 hover:text-qsp-green-700 font-medium">Ver categoría →</a>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-qsp-green-200">
                        <th class="text-left py-2 px-3 text-xs font-bold text-qsp-black-700">SKU</th>
                        <th class="text-left py-2 px-3 text-xs font-bold text-qsp-black-700">Producto</th>
                        <th class="text-center py-2 px-3 text-xs font-bold text-qsp-black-700">Stock</th>
                        <th class="text-right py-2 px-3 text-xs font-bold text-qsp-black-700">Costo</th>
                        <th class="text-right py-2 px-3 text-xs font-bold text-qsp-black-700">Precio</th>
                        <th class="text-right py-2 px-3 text-xs font-bold text-qsp-black-700">Valor</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categoria->products as $producto)
                        <tr class="border-b border-qsp-green-50 hover:bg-qsp-green-50 transition-colors">
                            <td class="py-2 px-3 text-xs font-mono text-qsp-black-600">{{ $producto->sku ?? 'N/A' }}</td>
                            <td class="py-2 px-3 text-xs text-qsp-black-800">{{ $producto->name }}</td>
                            <td class="py-2 px-3 text-center">
                                @if($producto->stock == 0)
                                    <span class="px-2 py-0.5 bg-red-100 text-red-700 text-xs font-semibold rounded-full">0</span>
                                @elseif($producto->stock <= 10)
                                    <span class="px-2 py-0.5 bg-orange-100 text-orange-700 text-xs font-semibold rounded-full">{{ $producto->stock }}</span>
                                @else
                                    <span class="px-2 py-0.5 bg-green-100 text-green-700 text-xs font-semibold rounded-full">{{ $producto->stock }}</span>
                                @endif
                            </td>
                            <td class="py-2 px-3 text-right text-xs text-qsp-black-600">${{ number_format($producto->cost ?? 0, 2) }}</td>
                            <td class="py-2 px-3 text-right text-xs text-qsp-black-600">${{ number_format($producto->price ?? 0, 2) }}</td>
                            <td class="py-2 px-3 text-right text-xs font-bold text-qsp-green-600">${{ number_format($producto->stock * ($producto->cost ?? $producto->price ?? 0), 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endforeach
</div>
@endsection
