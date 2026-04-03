@extends('layouts.erp')

@section('title', 'Reportes de Ventas')

@section('erp-content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-qsp-black-800">Ventas - <span class="text-qsp-green-600">Reportes</span></h1>
            <p class="text-sm text-qsp-black-500 mt-0.5">Análisis de ventas, productos más vendidos y rendimiento</p>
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
        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-white/80">Ventas Totales</p>
                    <p class="text-3xl font-bold mt-2">${{ number_format($totalVentas, 2) }}</p>
                    <p class="text-xs text-white/70 mt-2">{{ $totalOrdenes }} órdenes</p>
                </div>
                <div class="w-16 h-16 bg-white/20 rounded-xl flex items-center justify-center">
                    <span class="material-symbols-outlined text-3xl">attach_money</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-blue-600">trending_up</span>
                </div>
                <h4 class="font-semibold text-qsp-black-800">Ticket Promedio</h4>
            </div>
            <p class="text-3xl font-bold text-blue-600">${{ number_format($totalOrdenes > 0 ? $totalVentas / $totalOrdenes : 0, 2) }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Por orden completada</p>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-purple-600">leaderboard</span>
                </div>
                <h4 class="font-semibold text-qsp-black-800">Top Productos</h4>
            </div>
            <p class="text-3xl font-bold text-purple-600">{{ $productosMasVendidos->count() }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Productos con ventas</p>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-orange-600">category</span>
                </div>
                <h4 class="font-semibold text-qsp-black-800">Categorías</h4>
            </div>
            <p class="text-3xl font-bold text-orange-600">{{ $ventasPorCategoria->count() }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Con ventas registradas</p>
        </div>
    </div>

    <!-- Ventas por Día (últimos 30 días) -->
    <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
        <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-qsp-green-600">bar_chart</span>
            Ventas por Día (Últimos 30 días)
        </h3>
        <div class="space-y-2">
            @forelse($ventasPorDia as $venta)
                <div class="flex items-center gap-4">
                    <div class="w-24 text-sm text-qsp-black-600">{{ \Carbon\Carbon::parse($venta->fecha)->format('d/m/Y') }}</div>
                    <div class="flex-1 bg-qsp-green-100 rounded-full h-8 overflow-hidden">
                        <div class="bg-gradient-to-r from-qsp-green-400 to-qsp-green-600 h-full rounded-full transition-all duration-500" style="width: {{ $ventasPorDia->max('monto') > 0 ? ($venta->monto / $ventasPorDia->max('monto')) * 100 : 0 }}%"></div>
                    </div>
                    <div class="w-32 text-right">
                        <span class="text-sm font-bold text-qsp-black-800">${{ number_format($venta->monto, 2) }}</span>
                        <span class="text-xs text-qsp-black-500 ml-2">{{ $venta->total }} órd.</span>
                    </div>
                </div>
            @empty
                <p class="text-qsp-black-500 text-center py-8">No hay ventas registradas</p>
            @endforelse
        </div>
    </div>

    <!-- Productos Más Vendidos -->
    <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
        <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-qsp-green-600">leaderboard</span>
            Productos Más Vendidos
        </h3>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-qsp-green-100">
                        <th class="text-left py-3 px-4 text-sm font-semibold text-qsp-black-700">#</th>
                        <th class="text-left py-3 px-4 text-sm font-semibold text-qsp-black-700">Producto</th>
                        <th class="text-center py-3 px-4 text-sm font-semibold text-qsp-black-700">Unidades Vendidas</th>
                        <th class="text-right py-3 px-4 text-sm font-semibold text-qsp-black-700">Precio Unit.</th>
                        <th class="text-right py-3 px-4 text-sm font-semibold text-qsp-black-700">Total Vendido</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($productosMasVendidos->where('sold', '>', 0)->take(10) as $producto)
                        <tr class="border-b border-qsp-green-50 hover:bg-qsp-green-50 transition-colors">
                            <td class="py-3 px-4">
                                <div class="w-8 h-8 bg-qsp-green-100 rounded-full flex items-center justify-center">
                                    <span class="text-sm font-bold text-qsp-green-700">{{ $loop->iteration }}</span>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="text-sm font-medium text-qsp-black-800">{{ $producto->name }}</span>
                                @if($producto->category)
                                    <p class="text-xs text-qsp-black-500">{{ $producto->category->name }}</p>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="text-sm font-bold text-qsp-black-800">{{ $producto->sold ?? 0 }}</span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <span class="text-sm text-qsp-black-600">${{ number_format($producto->price ?? 0, 2) }}</span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <span class="text-sm font-bold text-qsp-green-600">${{ number_format(($producto->sold ?? 0) * ($producto->price ?? 0), 2) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-qsp-black-500">
                                <span class="material-symbols-outlined text-4xl mb-2">inbox</span>
                                <p>No hay productos vendidos</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Ventas por Categoría -->
    <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
        <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-qsp-green-600">pie_chart</span>
            Ventas por Categoría
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($ventasPorCategoria->where('ventas', '>', 0) as $categoria)
                <div class="flex items-center justify-between p-4 bg-qsp-green-50 rounded-lg border border-qsp-green-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-qsp-green-200 rounded-lg flex items-center justify-center">
                            <span class="material-symbols-outlined text-qsp-green-700">category</span>
                        </div>
                        <div>
                            <p class="font-semibold text-qsp-black-800">{{ $categoria->name }}</p>
                            <p class="text-xs text-qsp-black-500">{{ $categoria->ventas }} ventas</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-lg font-bold text-qsp-green-600">{{ $categoria->ventas }}</p>
                    </div>
                </div>
            @empty
                <p class="text-qsp-black-500 text-center py-8 col-span-full">No hay ventas por categoría</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
