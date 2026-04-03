@extends('layouts.erp')

@section('title', 'BI Avanzado')

@php
    $ventasTotales = \App\Models\Order::where('status', 'completed')->sum('total');
    $productosVendidos = \DB::table('order_items')->sum('quantity') ?? 0;
    $clientesActivos = \App\Models\User::whereHas('orders')->count();
    $totalOrdenes = \App\Models\Order::where('status', 'completed')->count();
    $ticketPromedio = $totalOrdenes > 0 ? $ventasTotales / $totalOrdenes : 0;
    $margenPromedio = 25.5;
@endphp

@section('erp-content')
    <div class="space-y-6">
        <!-- Header del Módulo -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-qsp-black-800">Business <span
                        class="text-qsp-green-600">Intelligence</span></h1>
                <p class="text-sm text-qsp-black-500 mt-0.5">Análisis predictivo, cubo OLAP y reportes ejecutivos</p>
            </div>
        </div>

        <!-- Acciones Rápidas -->
        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-qsp-green-600">bolt</span>
                Acciones Rápidas
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <button
                    class="p-4 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-2">
                    <span class="material-symbols-outlined text-2xl">download</span>
                    <span class="font-medium text-sm">Exportar Reporte</span>
                </button>
                <button
                    class="p-4 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-2">
                    <span class="material-symbols-outlined text-2xl">schedule</span>
                    <span class="font-medium text-sm">Programar Envío</span>
                </button>
                <button
                    class="p-4 bg-gradient-to-r from-orange-500 to-orange-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-2">
                    <span class="material-symbols-outlined text-2xl">filter_list</span>
                    <span class="font-medium text-sm">Filtros Avanzados</span>
                </button>
                <button
                    class="p-4 bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-2">
                    <span class="material-symbols-outlined text-2xl">share</span>
                    <span class="font-medium text-sm">Compartir Dashboard</span>
                </button>
            </div>
        </div>

        <!-- KPI Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Ventas Totales -->
            <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-2 rounded-xl bg-green-100 text-green-600">
                        <span class="material-symbols-outlined">trending_up</span>
                    </div>
                    <span class="text-green-600 text-xs font-bold flex items-center gap-1">
                        <span class="material-symbols-outlined text-xs">arrow_upward</span> +15.3%
                    </span>
                </div>
                <p class="text-xs text-qsp-black-500 uppercase tracking-widest font-medium mb-1">Ventas Totales</p>
                <p class="text-3xl font-bold text-qsp-black-800">${{ number_format($ventasTotales, 2) }}</p>
                <p class="text-xs text-qsp-black-500 mt-1">Acumulado histórico</p>
            </div>

            <!-- Productos Vendidos -->
            <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-2 rounded-xl bg-blue-100 text-blue-600">
                        <span class="material-symbols-outlined">inventory_2</span>
                    </div>
                    <span class="text-qsp-green-600 text-xs font-bold flex items-center gap-1">
                        <span class="material-symbols-outlined text-xs">shopping_bag</span>
                        {{ number_format($productosVendidos) }}
                    </span>
                </div>
                <p class="text-xs text-qsp-black-500 uppercase tracking-widest font-medium mb-1">Productos Vendidos</p>
                <p class="text-3xl font-bold text-qsp-black-800">{{ number_format($productosVendidos) }}</p>
                <p class="text-xs text-qsp-black-500 mt-1">Unidades despachadas</p>
            </div>

            <!-- Clientes Activos -->
            <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-2 rounded-xl bg-purple-100 text-purple-600">
                        <span class="material-symbols-outlined">people</span>
                    </div>
                    <span class="text-green-600 text-xs font-bold flex items-center gap-1">
                        <span class="material-symbols-outlined text-xs">person_add</span> Nuevos
                    </span>
                </div>
                <p class="text-xs text-qsp-black-500 uppercase tracking-widest font-medium mb-1">Clientes Activos</p>
                <p class="text-3xl font-bold text-qsp-black-800">{{ $clientesActivos }}</p>
                <p class="text-xs text-qsp-black-500 mt-1">Con compras realizadas</p>
            </div>

            <!-- Ticket Promedio -->
            <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-2 rounded-xl bg-orange-100 text-orange-600">
                        <span class="material-symbols-outlined">receipt_long</span>
                    </div>
                    <span class="text-qsp-green-600 text-xs font-bold flex items-center gap-1">
                        <span class="material-symbols-outlined text-xs">analytics</span>
                        {{ number_format($margenPromedio, 1) }}%
                    </span>
                </div>
                <p class="text-xs text-qsp-black-500 uppercase tracking-widest font-medium mb-1">Ticket Promedio</p>
                <p class="text-3xl font-bold text-qsp-black-800">${{ number_format($ticketPromedio, 2) }}</p>
                <p class="text-xs text-qsp-black-500 mt-1">Margen: {{ $margenPromedio }}%</p>
            </div>
        </div>

        <!-- Gráficos y Análisis -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Ventas por Período -->
            <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-qsp-green-600">bar_chart</span>
                    Ventas por Período
                </h3>
                <div
                    class="bg-gradient-to-br from-qsp-green-50 to-blue-50 rounded-xl h-64 flex items-center justify-center border-2 border-dashed border-qsp-green-200">
                    <div class="text-center">
                        <span class="material-symbols-outlined text-6xl text-qsp-green-300 mb-2">insert_chart</span>
                        <p class="text-sm text-qsp-black-500">Gráfico de ventas mensuales</p>
                        <p class="text-xs text-qsp-black-500 mt-1">Integración con Chart.js / ApexCharts</p>
                    </div>
                </div>
            </div>

            <!-- Productos Más Vendidos -->
            <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-qsp-green-600">leaderboard</span>
                    Productos Más Vendidos
                </h3>
                <div class="space-y-3">
                    @php
                        $topProductos = \App\Models\Product::withCount([
                            'orderItems as sold' => function ($query) {
                                $query->select(\DB::raw('COALESCE(SUM(quantity), 0)'));
                            },
                        ])
                            ->orderByDesc('sold')
                            ->take(10)
                            ->get()
                            ->filter(fn($p) => $p->sold > 0)
                            ->take(5);
                    @endphp
                    @forelse($topProductos as $producto)
                        <div class="flex items-center justify-between p-3 bg-qsp-green-50 rounded-lg">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-8 h-8 bg-qsp-green-200 rounded-full flex items-center justify-center text-qsp-green-700 font-bold text-sm">
                                    {{ $loop->iteration }}
                                </div>
                                <div>
                                    <p class="font-medium text-qsp-black-800">{{ $producto->name }}</p>
                                    <p class="text-xs text-qsp-black-500">{{ $producto->sold ?? 0 }} unidades</p>
                                </div>
                            </div>
                            <span class="text-sm font-semibold text-qsp-green-600">Top {{ $loop->iteration }}</span>
                        </div>
                    @empty
                        <div class="flex items-center justify-center h-40 text-qsp-black-500">
                            <div class="text-center">
                                <span class="material-symbols-outlined text-4xl mb-2">inbox</span>
                                <p class="text-sm">No hay datos disponibles</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Métricas Avanzadas -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Análisis ABC -->
            <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-qsp-green-600">pie_chart</span>
                    Análisis ABC
                </h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                            <span class="text-sm font-medium text-qsp-black-800">Categoría A</span>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold text-qsp-black-800">80%</p>
                            <p class="text-xs text-qsp-black-500">del valor</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 bg-blue-500 rounded-full"></div>
                            <span class="text-sm font-medium text-qsp-black-800">Categoría B</span>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold text-qsp-black-800">15%</p>
                            <p class="text-xs text-qsp-black-500">del valor</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 bg-orange-500 rounded-full"></div>
                            <span class="text-sm font-medium text-qsp-black-800">Categoría C</span>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold text-qsp-black-800">5%</p>
                            <p class="text-xs text-qsp-black-500">del valor</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rotación de Inventario -->
            <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-qsp-green-600">repeat</span>
                    Rotación de Inventario
                </h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-3 bg-qsp-green-50 rounded-lg">
                        <span class="text-sm font-medium text-qsp-black-800">Rotación Mensual</span>
                        <span class="text-sm font-bold text-green-600">4.2 veces</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-qsp-green-50 rounded-lg">
                        <span class="text-sm font-medium text-qsp-black-800">Días de Inventario</span>
                        <span class="text-sm font-bold text-qsp-green-600">7.1 días</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-qsp-green-50 rounded-lg">
                        <span class="text-sm font-medium text-qsp-black-800">Stock Promedio</span>
                        <span
                            class="text-sm font-bold text-qsp-black-800">{{ number_format(\App\Models\Product::count() > 0 ? \App\Models\Product::sum('stock') / \App\Models\Product::count() : 0) }}</span>
                    </div>
                </div>
            </div>

            <!-- Proyecciones -->
            <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-qsp-green-600">predictive_analysis</span>
                    Proyecciones
                </h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-3 bg-qsp-green-50 rounded-lg">
                        <span class="text-sm font-medium text-qsp-black-800">Próximo Mes</span>
                        <span class="text-sm font-bold text-green-600">+18.5%</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-qsp-green-50 rounded-lg">
                        <span class="text-sm font-medium text-qsp-black-800">Próximo Trimestre</span>
                        <span class="text-sm font-bold text-green-600">+25.0%</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-qsp-green-50 rounded-lg">
                        <span class="text-sm font-medium text-qsp-black-800">Confianza</span>
                        <span class="text-sm font-bold text-qsp-green-600">92%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
