@extends('layouts.erp')

@section('title', 'Dashboard - ERP Zenith')

@section('erp-content')
    @php
        // KPIs Generales
        $totalProductos = \App\Models\Product::count();
        $productosActivos = \App\Models\Product::where('active', true)->count();
        $productosSinStock = \App\Models\Product::where('stock', 0)->count();
        $productosStockBajo = \App\Models\Product::whereBetween('stock', [1, 10])->count();

        $totalOrdenes = \App\Models\Order::count();
        $ordenesCompletadas = \App\Models\Order::where('status', 'completed')->count();
        $ordenesPendientes = \App\Models\Order::where('status', 'pending')->count();
        $ventasTotales = \App\Models\Order::where('status', 'completed')->sum('total');
        $ventasMes = \App\Models\Order::where('status', 'completed')
            ->whereMonth('created_at', now()->month)
            ->sum('total');

        $totalUsuarios = \App\Models\User::count();
        $usuariosVerificados = \App\Models\User::whereNotNull('email_verified_at')->count();
        $totalCategorias = \App\Models\Category::count();

        // Cálculo de crecimiento
        $ventasMesAnterior = \App\Models\Order::where('status', 'completed')
            ->whereMonth('created_at', now()->subMonth()->month)
            ->sum('total');
        $crecimiento =
            $ventasMesAnterior > 0 ? round((($ventasMes - $ventasMesAnterior) / $ventasMesAnterior) * 100, 2) : 0;
    @endphp

    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Dashboard Principal</h1>
                <p class="text-sm text-gray-500 mt-0.5">Panel de control y gestión del sistema</p>
            </div>
        </div>

        <!-- KPI Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Total Productos -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Total Productos</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $totalProductos }}</p>
                    </div>
                    <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-blue-600">package</span>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-2 flex-wrap">
                    <span
                        class="px-2 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">{{ $productosActivos }}
                        activos</span>
                    @if ($productosSinStock > 0)
                        <span
                            class="px-2 py-1 bg-red-100 text-red-700 text-xs font-semibold rounded-full">{{ $productosSinStock }}
                            sin stock</span>
                    @endif
                </div>
            </div>

            <!-- Total Órdenes -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Total Órdenes</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $totalOrdenes }}</p>
                    </div>
                    <div class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-gray-600">shopping_cart</span>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-2 flex-wrap">
                    <span
                        class="px-2 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">{{ $ordenesCompletadas }}
                        completadas</span>
                    @if ($ordenesPendientes > 0)
                        <span
                            class="px-2 py-1 bg-orange-100 text-orange-700 text-xs font-semibold rounded-full">{{ $ordenesPendientes }}
                            pendientes</span>
                    @endif
                </div>
            </div>

            <!-- Ventas Totales -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Ventas Totales</p>
                        <p class="text-3xl font-bold text-orange-600 mt-1">${{ number_format($ventasTotales, 2) }}</p>
                    </div>
                    <div class="w-12 h-12 bg-orange-50 rounded-xl flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-orange-600">attach_money</span>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-2">
                    <span class="text-sm {{ $crecimiento >= 0 ? 'text-green-600' : 'text-red-600' }} font-medium">
                        {{ $crecimiento >= 0 ? '+' : '' }}{{ $crecimiento }}%
                    </span>
                    <span class="text-sm text-gray-500">vs mes anterior</span>
                </div>
            </div>

            <!-- Usuarios -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Usuarios</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $totalUsuarios }}</p>
                    </div>
                    <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-green-600">group</span>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-2">
                    <span
                        class="px-2 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">{{ $usuariosVerificados }}
                        verificados</span>
                </div>
            </div>
        </div>

        <!-- Secondary KPIs -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Ventas del Mes -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-green-600">trending_up</span>
                    </div>
                    <h4 class="font-semibold text-gray-800">Ventas del Mes</h4>
                </div>
                <p class="text-3xl font-bold text-gray-900">${{ number_format($ventasMes, 2) }}</p>
                <p class="text-xs text-gray-500 mt-2">
                    @if ($crecimiento >= 0)
                        <span class="text-green-600 font-medium">↗ {{ $crecimiento }}%</span> crecimiento
                    @else
                        <span class="text-red-600 font-medium">↘ {{ abs($crecimiento) }}%</span> decrecimiento
                    @endif
                </p>
            </div>

            <!-- Categorías -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-gray-600">category</span>
                    </div>
                    <h4 class="font-semibold text-gray-800">Categorías</h4>
                </div>
                <p class="text-3xl font-bold text-gray-700">{{ $totalCategorias }}</p>
                <p class="text-xs text-gray-500 mt-2">Categorías activas</p>
            </div>

            <!-- Alertas de Stock -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 bg-red-50 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-red-600">warning</span>
                    </div>
                    <h4 class="font-semibold text-gray-800">Alertas de Stock</h4>
                </div>
                <div class="flex items-center gap-3">
                    @if ($productosSinStock === 0 && $productosStockBajo === 0)
                        <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">Todo
                            OK</span>
                    @else
                        @if ($productosSinStock > 0)
                            <span
                                class="px-3 py-1 bg-red-100 text-red-700 text-xs font-semibold rounded-full">{{ $productosSinStock }}
                                sin stock</span>
                        @endif
                        @if ($productosStockBajo > 0)
                            <span
                                class="px-3 py-1 bg-orange-100 text-orange-700 text-xs font-semibold rounded-full">{{ $productosStockBajo }}
                                stock bajo</span>
                        @endif
                    @endif
                </div>
            </div>
        </div>

        <!-- Módulos del Sistema -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-5 flex items-center gap-2">
                <span class="material-symbols-outlined text-gray-600">apps</span>
                Módulos del Sistema
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Inventario -->
                <a href="{{ route('modulos.inventario') }}"
                    class="group p-4 rounded-xl bg-gradient-to-br from-blue-50 to-green-50 border border-blue-100 hover:shadow-md hover:border-green-200 transition-all">
                    <div class="flex items-center mb-3">
                        <div
                            class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3 group-hover:bg-blue-200 transition-colors">
                            <span class="material-symbols-outlined text-blue-600">inventory_2</span>
                        </div>
                        <h4 class="font-semibold text-gray-800">Inventario</h4>
                    </div>
                    <p class="text-sm text-gray-600">Gestión completa de productos, stock y categorías.</p>
                </a>

                <!-- Ventas -->
                <a href="{{ route('modulos.comercial.ventas') }}"
                    class="group p-4 rounded-xl bg-gradient-to-br from-green-50 to-emerald-50 border border-green-100 hover:shadow-md hover:border-emerald-200 transition-all">
                    <div class="flex items-center mb-3">
                        <div
                            class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3 group-hover:bg-green-200 transition-colors">
                            <span class="material-symbols-outlined text-green-600">payments</span>
                        </div>
                        <h4 class="font-semibold text-gray-800">Ventas</h4>
                    </div>
                    <p class="text-sm text-gray-600">Facturación, pedidos y gestión comercial completa.</p>
                </a>

                <!-- Configuración -->
                <a href="{{ route('modulos.configuracion') }}"
                    class="group p-4 rounded-xl bg-gradient-to-br from-orange-50 to-amber-50 border border-orange-100 hover:shadow-md hover:border-amber-200 transition-all">
                    <div class="flex items-center mb-3">
                        <div
                            class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center mr-3 group-hover:bg-orange-200 transition-colors">
                            <span class="material-symbols-outlined text-orange-600">settings</span>
                        </div>
                        <h4 class="font-semibold text-gray-800">Configuración</h4>
                    </div>
                    <p class="text-sm text-gray-600">Usuarios, roles, seguridad y parámetros del sistema.</p>
                </a>

                <!-- BI Avanzado -->
                <a href="{{ route('modulos.bi-avanzado') }}"
                    class="group p-4 rounded-xl bg-gradient-to-br from-purple-50 to-pink-50 border border-purple-100 hover:shadow-md hover:border-pink-200 transition-all">
                    <div class="flex items-center mb-3">
                        <div
                            class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3 group-hover:bg-purple-200 transition-colors">
                            <span class="material-symbols-outlined text-purple-600">analytics</span>
                        </div>
                        <h4 class="font-semibold text-gray-800">BI Avanzado</h4>
                    </div>
                    <p class="text-sm text-gray-600">Análisis predictivo, dashboards y reportes ejecutivos.</p>
                </a>
            </div>
        </div>
    </div>
@endsection
