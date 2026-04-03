@extends('layouts.app')

@section('title', 'Dashboard de Reportes')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white border border-gray-200 rounded-2xl shadow-xl overflow-hidden">
            <div class="bg-gradient-to-r from-sky-600 via-cyan-500 to-emerald-500 px-8 py-6">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h1 class="text-3xl md:text-4xl font-bold text-white">Dashboard General de Reportes</h1>
                        <p class="text-cyan-100 mt-1">Datos consolidados de métricas clave (solo para usuarios autenticados)
                        </p>
                    </div>
                    <div class="bg-white/15 rounded-xl px-4 py-2 text-white text-sm">
                        <span class="font-semibold">Usuario:</span> {{ auth()->user()->name }}<br>
                        <span class="font-semibold">Email:</span> {{ auth()->user()->email }}
                    </div>
                </div>
            </div>
            <div class="p-8 grid grid-cols-1 xl:grid-cols-4 gap-6">
                <div class="bg-white rounded-xl shadow-sm border border-emerald-100 p-6">
                    <p class="text-sm text-gray-500">Ventas mes actual</p>
                    <p class="text-3xl font-bold text-emerald-600">
                        {{ number_format($kpis['ventas']['totalMes'], 2, ',', '.') }} Bs</p>
                    <p class="text-xs text-gray-500 mt-1">
                        @if ($kpis['ventas']['crecimientoMes'] >= 0)
                            <span class="text-green-600">↗ +{{ $kpis['ventas']['crecimientoMes'] }}%</span> vs mes anterior
                        @else
                            <span class="text-red-600">↘ {{ $kpis['ventas']['crecimientoMes'] }}%</span> vs mes anterior
                        @endif
                    </p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-sky-100 p-6">
                    <p class="text-sm text-gray-500">Ventas año</p>
                    <p class="text-3xl font-bold text-sky-600">
                        {{ number_format($kpis['ventas']['totalAnio'], 2, ',', '.') }} Bs</p>
                    <p class="text-xs text-gray-500 mt-1">
                        @if ($kpis['ventas']['crecimientoAnio'] >= 0)
                            <span class="text-green-600">↗ +{{ $kpis['ventas']['crecimientoAnio'] }}%</span> vs año anterior
                        @else
                            <span class="text-red-600">↘ {{ $kpis['ventas']['crecimientoAnio'] }}%</span> vs año anterior
                        @endif
                    </p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-violet-100 p-6">
                    <p class="text-sm text-gray-500">Ticket promedio</p>
                    <p class="text-3xl font-bold text-violet-600">
                        {{ number_format($kpis['ventas']['ticketPromedio'], 2, ',', '.') }} Bs</p>
                    <p class="text-xs text-gray-500 mt-1">Por orden completada</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-orange-100 p-6">
                    <p class="text-sm text-gray-500">Productos totales</p>
                    <p class="text-3xl font-bold text-orange-600">{{ $kpis['inventario']['productosTotales'] }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ $kpis['inventario']['productosActivos'] }} activos</p>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-blue-100 p-6">
                    <p class="text-sm text-gray-500">Órdenes completadas</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $kpis['ventas']['ordenesCompletadas'] }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ $kpis['ventas']['ordenesPendientes'] }} pendientes</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-red-100 p-6">
                    <p class="text-sm text-gray-500">Órdenes canceladas</p>
                    <p class="text-3xl font-bold text-red-600">{{ $kpis['ventas']['ordenesCanceladas'] }}</p>
                    <p class="text-xs text-gray-500 mt-1">Este mes</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-teal-100 p-6">
                    <p class="text-sm text-gray-500">Categorías</p>
                    <p class="text-3xl font-bold text-teal-600">{{ $kpis['inventario']['categoriasTotales'] }}</p>
                    <p class="text-xs text-gray-500 mt-1">Activas en catálogo</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-cyan-100 p-6">
                    <p class="text-sm text-gray-500">Usuarios registrados</p>
                    <p class="text-3xl font-bold text-cyan-600">{{ $kpis['usuarios']['totalUsuarios'] }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ $kpis['usuarios']['usuariosVerificados'] }} verificados</p>
                </div>
            </div>

            <div class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Productos más vendidos -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-800">Productos más vendidos</h3>
                        <span class="text-xs text-gray-500">Este mes</span>
                    </div>
                    @if ($kpis['ventas']['productosMasVendidos']->count() > 0)
                        <div class="space-y-3">
                            @foreach ($kpis['ventas']['productosMasVendidos'] as $producto)
                                <div
                                    class="flex items-center justify-between py-2 border-b border-gray-100 last:border-b-0">
                                    <div>
                                        <p class="font-medium text-gray-800 text-sm">{{ $producto->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $producto->total_quantity }} unidades</p>
                                    </div>
                                    <p class="font-semibold text-emerald-600 text-sm">
                                        ${{ number_format($producto->total_revenue, 2) }}</p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-8">No hay ventas este mes</p>
                    @endif
                </div>

                <!-- Top Categorías -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-800">Top Categorías</h3>
                        <a href="{{ route('reportes.categorias') }}"
                            class="text-xs text-sky-600 hover:text-sky-800 font-medium">Ver todas →</a>
                    </div>
                    @if ($kpis['inventario']['categoriasTop']->count() > 0)
                        <div class="space-y-3">
                            @foreach ($kpis['inventario']['categoriasTop'] as $categoria)
                                <div
                                    class="flex items-center justify-between py-2 border-b border-gray-100 last:border-b-0">
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 bg-sky-100 rounded-lg flex items-center justify-center">
                                            <span class="material-symbols-outlined text-sky-600 text-sm">folder</span>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-800 text-sm">{{ $categoria->name }}</p>
                                            <p class="text-xs text-gray-500">{{ $categoria->products_count }} productos</p>
                                        </div>
                                    </div>
                                    <a href="{{ route('reportes.inventario-categoria', ['categoria_id' => $categoria->id]) }}"
                                        class="text-xs text-sky-600 hover:text-sky-800">Ver →</a>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-8">No hay categorías</p>
                    @endif
                </div>

                <!-- Estado del inventario -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-800">Estado del inventario</h3>
                        <a href="{{ route('reportes.inventario-categoria') }}"
                            class="text-xs text-sky-600 hover:text-sky-800 font-medium">Ver detalle →</a>
                    </div>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-red-500 text-sm">inventory</span>
                                <span class="text-gray-600 text-sm">Sin stock</span>
                            </div>
                            <span
                                class="font-semibold {{ $kpis['inventario']['productosSinStock'] > 0 ? 'text-red-600' : 'text-green-600' }}">
                                {{ $kpis['inventario']['productosSinStock'] }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-orange-500 text-sm">warning</span>
                                <span class="text-gray-600 text-sm">Stock bajo (≤5)</span>
                            </div>
                            <span
                                class="font-semibold {{ $kpis['inventario']['productosStockBajo'] > 0 ? 'text-orange-600' : 'text-green-600' }}">
                                {{ $kpis['inventario']['productosStockBajo'] }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-violet-500 text-sm">payments</span>
                                <span class="text-gray-600 text-sm">Valor (costo)</span>
                            </div>
                            <span class="font-semibold text-violet-600">
                                ${{ number_format($kpis['inventario']['valorInventario'], 2) }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-emerald-500 text-sm">sell</span>
                                <span class="text-gray-600 text-sm">Valor (venta)</span>
                            </div>
                            <span class="font-semibold text-emerald-600">
                                ${{ number_format($kpis['inventario']['valorInventarioVenta'], 2) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Productos con stock bajo -->
            @if ($kpis['inventario']['productosStockBajo']->count() > 0)
                <div class="mt-8 bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                            <span class="material-symbols-outlined text-orange-500">warning</span>
                            Productos con Stock Bajo
                        </h3>
                        <a href="{{ route('reportes.inventario-categoria') }}"
                            class="text-xs text-sky-600 hover:text-sky-800 font-medium">Ver todos →</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 border-b border-gray-200">
                                <tr>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700">Producto</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700">Categoría</th>
                                    <th class="px-4 py-3 text-center font-semibold text-gray-700">SKU</th>
                                    <th class="px-4 py-3 text-right font-semibold text-gray-700">Precio</th>
                                    <th class="px-4 py-3 text-center font-semibold text-gray-700">Stock</th>
                                    <th class="px-4 py-3 text-center font-semibold text-gray-700">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($kpis['inventario']['productosStockBajo'] as $producto)
                                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                                        <td class="px-4 py-3 font-medium text-gray-800">{{ $producto->name }}</td>
                                        <td class="px-4 py-3">
                                            <span class="text-xs bg-sky-100 text-sky-700 px-2 py-1 rounded-full">
                                                {{ $producto->category?->name ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-center font-mono text-xs text-gray-600">
                                            {{ $producto->sku ?? 'N/A' }}</td>
                                        <td class="px-4 py-3 text-right font-medium">
                                            ${{ number_format($producto->price, 2) }}</td>
                                        <td class="px-4 py-3 text-center">
                                            <span
                                                class="font-bold {{ $producto->stock <= 5 ? 'text-red-600' : 'text-orange-600' }}">
                                                {{ $producto->stock }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <a href="{{ route('admin.products.edit', $producto->id) }}"
                                                class="text-sky-600 hover:text-sky-800 text-xs font-medium">
                                                Reabastecer →
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
