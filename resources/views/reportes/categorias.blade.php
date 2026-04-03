@extends('layouts.app')

@section('title', 'Reporte de Categorías')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <!-- Header -->
        <div class="bg-gradient-to-r from-sky-600 via-cyan-500 to-emerald-500 rounded-2xl px-8 py-6 mb-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold text-white">Reporte de Categorías y Productos</h1>
                    <p class="text-cyan-100 mt-1">Análisis detallado de categorías con productos asociados</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('reportes.dashboard') }}"
                        class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                        ← Volver al Dashboard
                    </a>
                    <a href="{{ route('reportes.inventario-categoria') }}"
                        class="bg-white text-primary-600 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-100 transition">
                        Inventario por Categoría
                    </a>
                </div>
            </div>
        </div>

        <!-- Estadísticas Generales -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <p class="text-sm text-gray-500">Total Categorías</p>
                <p class="text-3xl font-bold text-sky-600">{{ $stats['total_categorias'] }}</p>
                <p class="text-xs text-gray-500 mt-1">{{ $stats['categorias_con_productos'] }} con productos</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <p class="text-sm text-gray-500">Categorías sin productos</p>
                <p class="text-3xl font-bold text-orange-600">{{ $stats['categorias_sin_productos'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Requieren atención</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <p class="text-sm text-gray-500">Total Productos</p>
                <p class="text-3xl font-bold text-emerald-600">{{ $stats['total_productos'] }}</p>
                <p class="text-xs text-gray-500 mt-1">{{ $stats['productos_activos'] }} activos</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <p class="text-sm text-gray-500">Valor Inventario</p>
                <p class="text-3xl font-bold text-violet-600">${{ number_format($stats['valor_total_inventario'], 2) }}</p>
                <p class="text-xs text-gray-500 mt-1">A costo</p>
            </div>
        </div>

        <!-- Top Categorías por Valor de Inventario -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-8">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-sky-600">trending_up</span>
                Top 15 Categorías por Valor de Inventario
            </h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700">#</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700">Categoría</th>
                            <th class="px-4 py-3 text-center font-semibold text-gray-700">Productos</th>
                            <th class="px-4 py-3 text-center font-semibold text-gray-700">Stock Total</th>
                            <th class="px-4 py-3 text-right font-semibold text-gray-700">Valor Inventario</th>
                            <th class="px-4 py-3 text-center font-semibold text-gray-700">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categoriasPorValor as $index => $cat)
                            <tr class="border-b border-gray-100 hover:bg-gray-50">
                                <td class="px-4 py-3 text-gray-600">{{ $index + 1 }}</td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('categories.show', $cat->slug) }}"
                                        class="font-medium text-sky-600 hover:text-sky-800">
                                        {{ $cat->name }}
                                    </a>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-medium">
                                        {{ $cat->total_products }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span
                                        class="{{ $cat->total_stock > 0 ? 'text-green-600' : 'text-red-600' }} font-medium">
                                        {{ number_format($cat->total_stock) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right font-semibold text-emerald-600">
                                    ${{ number_format($cat->inventory_value, 2) }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <a href="{{ route('reportes.inventario-categoria', ['categoria_id' => $cat->id]) }}"
                                        class="text-sky-600 hover:text-sky-800 text-xs font-medium">
                                        Ver detalle →
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Todas las Categorías con Productos (Paginated) -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    <span class="material-symbols-outlined text-sky-600">category</span>
                    Todas las Categorías con Productos
                </h3>
                <div class="text-sm text-gray-500">
                    Mostrando {{ $categorias->firstItem() ?? 0 }} - {{ $categorias->lastItem() ?? 0 }} de
                    {{ $categorias->total() }} categorías
                </div>
            </div>

            <div class="space-y-6">
                @foreach ($categorias as $categoria)
                    @if ($categoria->products->count() > 0)
                        <div class="border border-gray-200 rounded-xl overflow-hidden">
                            <!-- Header de Categoría -->
                            <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b border-gray-200">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-sky-100 rounded-lg flex items-center justify-center">
                                            <span class="material-symbols-outlined text-sky-600">folder</span>
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-gray-800">{{ $categoria->name }}</h4>
                                            <p class="text-xs text-gray-500">{{ $categoria->products_count }} productos</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-4">
                                        <div class="text-right">
                                            <p class="text-xs text-gray-500">Valor inventario</p>
                                            <p class="font-bold text-emerald-600">
                                                ${{ number_format($categoria->products->sum(fn($p) => $p->stock * $p->cost), 2) }}
                                            </p>
                                        </div>
                                        <a href="{{ route('reportes.inventario-categoria', ['categoria_id' => $categoria->id]) }}"
                                            class="bg-sky-600 hover:bg-sky-700 text-white px-3 py-1 rounded-lg text-xs font-medium transition">
                                            Ver todo
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Productos de la Categoría -->
                            <div class="p-4 bg-white">
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                    @foreach ($categoria->products->take(6) as $producto)
                                        <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                                            <div class="flex items-start justify-between mb-2">
                                                <h5 class="font-medium text-gray-800 text-sm line-clamp-2">
                                                    {{ $producto->name }}</h5>
                                                @if (!$producto->active)
                                                    <span
                                                        class="bg-gray-100 text-gray-600 px-2 py-0.5 rounded text-xs">Inactivo</span>
                                                @endif
                                            </div>
                                            <div class="space-y-1 text-xs">
                                                <div class="flex justify-between">
                                                    <span class="text-gray-500">SKU:</span>
                                                    <span
                                                        class="font-mono text-gray-700">{{ $producto->sku ?? 'N/A' }}</span>
                                                </div>
                                                <div class="flex justify-between">
                                                    <span class="text-gray-500">Precio:</span>
                                                    <span
                                                        class="font-semibold text-gray-800">${{ number_format($producto->price, 2) }}</span>
                                                </div>
                                                <div class="flex justify-between">
                                                    <span class="text-gray-500">Stock:</span>
                                                    <span
                                                        class="font-semibold {{ $producto->stock > 10 ? 'text-green-600' : ($producto->stock > 0 ? 'text-orange-600' : 'text-red-600') }}">
                                                        {{ $producto->stock }}
                                                    </span>
                                                </div>
                                                <div class="flex justify-between">
                                                    <span class="text-gray-500">Valor:</span>
                                                    <span
                                                        class="font-semibold text-emerald-600">${{ number_format($producto->stock * $producto->cost, 2) }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                    @if ($categoria->products->count() > 6)
                                        <div
                                            class="border border-dashed border-gray-300 rounded-lg p-4 flex items-center justify-center">
                                            <a href="{{ route('reportes.inventario-categoria', ['categoria_id' => $categoria->id]) }}"
                                                class="text-sky-600 hover:text-sky-800 text-sm font-medium">
                                                +{{ $categoria->products->count() - 6 }} productos más →
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

            <!-- Paginación -->
            <div class="mt-8 pt-6 border-t border-gray-200">
                {{ $categorias->links() }}
            </div>
        </div>
    </div>
@endsection
