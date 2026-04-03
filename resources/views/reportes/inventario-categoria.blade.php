@extends('layouts.app')

@section('title', 'Inventario por Categoría')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <!-- Header -->
        <div class="bg-gradient-to-r from-emerald-600 via-teal-500 to-cyan-500 rounded-2xl px-8 py-6 mb-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold text-white">
                        @if ($categoria)
                            Inventario: {{ $categoria->name }}
                        @else
                            Inventario Completo por Categoría
                        @endif
                    </h1>
                    <p class="text-teal-100 mt-1">
                        @if ($categoria)
                            {{ $categoria->products_count }} productos en esta categoría
                        @else
                            {{ $stats['total_productos'] }} productos en total
                        @endif
                    </p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('reportes.categorias') }}"
                        class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                        ← Ver Categorías
                    </a>
                    <a href="{{ route('reportes.dashboard') }}"
                        class="bg-white text-primary-600 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-100 transition">
                        Dashboard
                    </a>
                </div>
            </div>
        </div>

        <!-- Filtro por Categoría -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-8">
            <form method="GET" action="{{ route('reportes.inventario-categoria') }}" class="flex gap-4 items-end">
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Filtrar por Categoría</label>
                    <select name="categoria_id"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                        <option value="">-- Todas las categorías --</option>
                        @foreach ($categorias as $cat)
                            <option value="{{ $cat->id }}"
                                {{ $categoria && $categoria->id == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }} ({{ $cat->products_count }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit"
                    class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-2 rounded-lg font-medium transition">
                    Filtrar
                </button>
                @if ($categoria)
                    <a href="{{ route('reportes.inventario-categoria') }}"
                        class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-2 rounded-lg font-medium transition">
                        Limpiar
                    </a>
                @endif
            </form>
        </div>

        <!-- Estadísticas -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <p class="text-sm text-gray-500">Total Productos</p>
                <p class="text-3xl font-bold text-teal-600">{{ $stats['total_productos'] }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <p class="text-sm text-gray-500">Productos Activos</p>
                <p class="text-3xl font-bold text-green-600">{{ $stats['productos_activos'] }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <p class="text-sm text-gray-500">Sin Stock</p>
                <p class="text-3xl font-bold text-red-600">{{ $stats['productos_sin_stock'] }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <p class="text-sm text-gray-500">Stock Bajo (≤10)</p>
                <p class="text-3xl font-bold text-orange-600">{{ $stats['productos_stock_bajo'] }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <p class="text-sm text-gray-500">Valor Inventario (Costo)</p>
                <p class="text-2xl font-bold text-violet-600">${{ number_format($stats['valor_inventario_costo'], 2) }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <p class="text-sm text-gray-500">Valor Inventario (Venta)</p>
                <p class="text-2xl font-bold text-emerald-600">${{ number_format($stats['valor_inventario_venta'], 2) }}
                </p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <p class="text-sm text-gray-500">Margen Promedio</p>
                <p class="text-2xl font-bold text-sky-600">{{ number_format($stats['margen_promedio'], 1) }}%</p>
            </div>
        </div>

        <!-- Tabla de Productos -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                <h3 class="text-lg font-bold text-gray-800">
                    @if ($categoria)
                        Productos en: {{ $categoria->name }}
                    @else
                        Todos los Productos
                    @endif
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700">#</th>
                            @if (!$categoria)
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Categoría</th>
                            @endif
                            <th class="px-4 py-3 text-left font-semibold text-gray-700">Producto</th>
                            <th class="px-4 py-3 text-center font-semibold text-gray-700">SKU</th>
                            <th class="px-4 py-3 text-center font-semibold text-gray-700">Estado</th>
                            <th class="px-4 py-3 text-right font-semibold text-gray-700">Costo</th>
                            <th class="px-4 py-3 text-right font-semibold text-gray-700">Precio</th>
                            <th class="px-4 py-3 text-center font-semibold text-gray-700">Stock</th>
                            <th class="px-4 py-3 text-right font-semibold text-gray-700">Valor (Costo)</th>
                            <th class="px-4 py-3 text-right font-semibold text-gray-700">Valor (Venta)</th>
                            <th class="px-4 py-3 text-center font-semibold text-gray-700">Margen</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($productos as $index => $producto)
                            <tr
                                class="border-b border-gray-100 hover:bg-gray-50 {{ !$producto->active ? 'bg-gray-50' : '' }}">
                                <td class="px-4 py-3 text-gray-600">{{ $productos->firstItem() + $index }}</td>
                                @if (!$categoria)
                                    <td class="px-4 py-3">
                                        <a href="{{ route('categories.show', $producto->category?->slug) }}"
                                            class="text-sky-600 hover:text-sky-800 text-xs">
                                            {{ $producto->category?->name ?? 'N/A' }}
                                        </a>
                                    </td>
                                @endif
                                <td class="px-4 py-3">
                                    <div>
                                        <p class="font-medium text-gray-800">{{ $producto->name }}</p>
                                        @if ($producto->description)
                                            <p class="text-xs text-gray-500 line-clamp-1 mt-1">
                                                {{ Str::limit($producto->description, 50) }}</p>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-center font-mono text-xs text-gray-600">
                                    {{ $producto->sku ?? 'N/A' }}</td>
                                <td class="px-4 py-3 text-center">
                                    @if (!$producto->active)
                                        <span
                                            class="bg-gray-100 text-gray-600 px-2 py-1 rounded-full text-xs">Inactivo</span>
                                    @elseif($producto->stock <= 0)
                                        <span class="bg-red-100 text-red-700 px-2 py-1 rounded-full text-xs">Sin
                                            stock</span>
                                    @elseif($producto->stock <= 5)
                                        <span class="bg-orange-100 text-orange-700 px-2 py-1 rounded-full text-xs">Stock
                                            bajo</span>
                                    @elseif($producto->stock <= 10)
                                        <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full text-xs">Stock
                                            medio</span>
                                    @else
                                        <span
                                            class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs">Disponible</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right text-gray-600">${{ number_format($producto->cost, 2) }}
                                </td>
                                <td class="px-4 py-3 text-right font-medium text-gray-800">
                                    ${{ number_format($producto->price, 2) }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span
                                        class="font-bold {{ $producto->stock > 10 ? 'text-green-600' : ($producto->stock > 0 ? 'text-orange-600' : 'text-red-600') }}">
                                        {{ $producto->stock }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right text-gray-600">
                                    ${{ number_format($producto->stock * $producto->cost, 2) }}</td>
                                <td class="px-4 py-3 text-right font-medium text-emerald-600">
                                    ${{ number_format($producto->stock * $producto->price, 2) }}</td>
                                <td class="px-4 py-3 text-center">
                                    @if ($producto->price > 0)
                                        @php
                                            $margen = (($producto->price - $producto->cost) / $producto->price) * 100;
                                        @endphp
                                        <span
                                            class="{{ $margen >= 30 ? 'text-green-600' : ($margen >= 15 ? 'text-yellow-600' : 'text-red-600') }} font-medium">
                                            {{ number_format($margen, 1) }}%
                                        </span>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $categoria ? 10 : 11 }}" class="px-4 py-12 text-center text-gray-500">
                                    <div class="flex flex-col items-center">
                                        <span
                                            class="material-symbols-outlined text-6xl text-gray-300 mb-4">inventory_2</span>
                                        <p class="text-lg font-medium">No hay productos</p>
                                        <p class="text-sm">
                                            @if ($categoria)
                                                Esta categoría no tiene productos registrados
                                            @else
                                                No hay productos en el sistema
                                            @endif
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            <div class="px-6 py-4 border-t border-gray-200">
                <div class="flex items-center justify-between mb-3">
                    <p class="text-sm text-gray-600">
                        Mostrando <span class="font-semibold">{{ $productos->firstItem() ?? 0 }}</span> - <span
                            class="font-semibold">{{ $productos->lastItem() ?? 0 }}</span> de <span
                            class="font-semibold">{{ $productos->total() }}</span> productos
                    </p>
                    <p class="text-sm text-gray-500">
                        Estadísticas basadas en {{ $stats['total_productos'] }} productos totales
                    </p>
                </div>
                {{ $productos->links() }}
            </div>
        </div>
    </div>
@endsection
