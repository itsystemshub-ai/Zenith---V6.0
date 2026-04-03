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
        <!-- Header del Dashboard -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-qsp-black-800">Dashboard Principal</h1>
                <p class="text-sm text-qsp-black-500 mt-0.5">Panel de control y gestión del sistema</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('reportes.dashboard') }}"
                    class="px-4 py-2 bg-white border border-qsp-green-300 text-qsp-black-700 rounded-lg hover:bg-qsp-green-50 transition font-medium flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">assessment</span>
                    Ver Reportes
                </a>
                <button
                    class="px-4 py-2 bg-qsp-green-400 text-white rounded-lg hover:bg-qsp-green-600 transition font-medium flex items-center gap-2 shadow-md">
                    <span class="material-symbols-outlined text-sm">add</span>
                    Nueva Acción
                </button>
            </div>
        </div>

        <!-- KPI Cards - Métricas Principales -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Total Productos -->
            <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-qsp-black-500">Total Productos</p>
                        <p class="text-3xl font-bold text-qsp-green-600 mt-1">{{ $totalProductos }}</p>
                    </div>
                    <div class="w-12 h-12 bg-qsp-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-qsp-green-600">package</span>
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
            <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-qsp-black-500">Total Órdenes</p>
                        <p class="text-3xl font-bold text-qsp-green-600 mt-1">{{ $totalOrdenes }}</p>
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
            <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-qsp-black-500">Ventas Totales</p>
                        <p class="text-3xl font-bold text-orange-600 mt-1">${{ number_format($ventasTotales, 2) }}</p>
                    </div>
                    <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-orange-600">attach_money</span>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-2">
                    <span class="text-sm {{ $crecimiento >= 0 ? 'text-green-600' : 'text-red-600' }} font-medium">
                        {{ $crecimiento >= 0 ? '+' : '' }}{{ $crecimiento }}%
                    </span>
                    <span class="text-sm text-qsp-black-500">vs mes anterior</span>
                </div>
            </div>

            <!-- Usuarios -->
            <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-qsp-black-500">Usuarios</p>
                        <p class="text-3xl font-bold text-qsp-green-600 mt-1">{{ $totalUsuarios }}</p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-green-600">group</span>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-2">
                    <span
                        class="px-2 py-1 bg-qsp-green-100 text-qsp-green-700 text-xs font-semibold rounded-full">{{ $usuariosVerificados }}
                        verificados</span>
                </div>
            </div>
        </div>

        <!-- Secondary KPIs -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Ventas del Mes -->
            <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 bg-qsp-green-100 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-qsp-green-600">trending_up</span>
                    </div>
                    <h4 class="font-semibold text-qsp-black-800">Ventas del Mes</h4>
                </div>
                <p class="text-3xl font-bold text-qsp-green-600">${{ number_format($ventasMes, 2) }}</p>
                <p class="text-xs text-qsp-black-500 mt-2">
                    @if ($crecimiento >= 0)
                        <span class="text-green-600 font-medium">↗ {{ $crecimiento }}%</span> crecimiento
                    @else
                        <span class="text-red-600 font-medium">↘ {{ abs($crecimiento) }}%</span> decrecimiento
                    @endif
                </p>
            </div>

            <!-- Categorías -->
            <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-gray-600">category</span>
                    </div>
                    <h4 class="font-semibold text-qsp-black-800">Categorías</h4>
                </div>
                <p class="text-3xl font-bold text-gray-600">{{ $totalCategorias }}</p>
                <p class="text-xs text-qsp-black-500 mt-2">Categorías activas</p>
            </div>

            <!-- Alertas de Stock -->
            <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-red-600">warning</span>
                    </div>
                    <h4 class="font-semibold text-qsp-black-800">Alertas de Stock</h4>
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

        <!-- Main Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Módulos del Sistema -->
            <div class="lg:col-span-2 bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                <h3 class="text-lg font-bold text-qsp-black-800 mb-5 flex items-center gap-2">
                    <span class="material-symbols-outlined text-qsp-green-600">apps</span>
                    Módulos del Sistema
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Inventario -->
                    <a href="{{ route('modulos.inventario') }}"
                        class="group p-4 rounded-xl bg-gradient-to-br from-blue-50 to-qsp-green-50 border border-blue-100 hover:shadow-lg hover:border-qsp-green-200 transition-all">
                        <div class="flex items-center mb-3">
                            <div
                                class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3 group-hover:bg-blue-200 transition-colors">
                                <span class="material-symbols-outlined text-blue-600">inventory_2</span>
                            </div>
                            <h4 class="font-semibold text-qsp-black-800">Inventario</h4>
                        </div>
                        <p class="text-sm text-qsp-black-500">Gestión completa de productos, stock y categorías.</p>
                    </a>

                    <!-- Ventas -->
                    <a href="{{ route('modulos.comercial.ventas') }}"
                        class="group p-4 rounded-xl bg-gradient-to-br from-green-50 to-qsp-green-50 border border-green-100 hover:shadow-lg hover:border-qsp-green-200 transition-all">
                        <div class="flex items-center mb-3">
                            <div
                                class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3 group-hover:bg-green-200 transition-colors">
                                <span class="material-symbols-outlined text-green-600">payments</span>
                            </div>
                            <h4 class="font-semibold text-qsp-black-800">Ventas</h4>
                        </div>
                        <p class="text-sm text-qsp-black-500">Facturación, pedidos y gestión comercial completa.</p>
                    </a>

                    <!-- Configuración -->
                    <a href="{{ route('modulos.configuracion') }}"
                        class="group p-4 rounded-xl bg-gradient-to-br from-orange-50 to-qsp-green-50 border border-orange-100 hover:shadow-lg hover:border-qsp-green-200 transition-all">
                        <div class="flex items-center mb-3">
                            <div
                                class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center mr-3 group-hover:bg-orange-200 transition-colors">
                                <span class="material-symbols-outlined text-orange-600">settings</span>
                            </div>
                            <h4 class="font-semibold text-qsp-black-800">Configuración</h4>
                        </div>
                        <p class="text-sm text-qsp-black-500">Usuarios, roles, seguridad y parámetros del sistema.</p>
                    </a>

                    <!-- BI Avanzado -->
                    <a href="{{ route('modulos.bi-avanzado') }}"
                        class="group p-4 rounded-xl bg-gradient-to-br from-purple-50 to-qsp-green-50 border border-purple-100 hover:shadow-lg hover:border-qsp-green-200 transition-all">
                        <div class="flex items-center mb-3">
                            <div
                                class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3 group-hover:bg-purple-200 transition-colors">
                                <span class="material-symbols-outlined text-purple-600">analytics</span>
                            </div>
                            <h4 class="font-semibold text-qsp-black-800">BI Avanzado</h4>
                        </div>
                        <p class="text-sm text-qsp-black-500">Análisis predictivo, dashboards y reportes ejecutivos.</p>
                    </a>

                    <!-- Reportes -->
                    <a href="{{ route('reportes.dashboard') }}"
                        class="group p-4 rounded-xl bg-gradient-to-br from-cyan-50 to-qsp-green-50 border border-cyan-100 hover:shadow-lg hover:border-qsp-green-200 transition-all">
                        <div class="flex items-center mb-3">
                            <div
                                class="w-10 h-10 bg-cyan-100 rounded-lg flex items-center justify-center mr-3 group-hover:bg-cyan-200 transition-colors">
                                <span class="material-symbols-outlined text-cyan-600">assessment</span>
                            </div>
                            <h4 class="font-semibold text-qsp-black-800">Reportes</h4>
                        </div>
                        <p class="text-sm text-qsp-black-500">Estadísticas detalladas y métricas de negocio.</p>
                    </a>

                    <!-- Admin -->
                    @can('admin')
                        <a href="{{ route('admin.dashboard') }}"
                            class="group p-4 rounded-xl bg-gradient-to-br from-red-50 to-qsp-green-50 border border-red-100 hover:shadow-lg hover:border-qsp-green-200 transition-all">
                            <div class="flex items-center mb-3">
                                <div
                                    class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center mr-3 group-hover:bg-red-200 transition-colors">
                                    <span class="material-symbols-outlined text-red-600">admin_panel_settings</span>
                                </div>
                                <h4 class="font-semibold text-qsp-black-800">Administración</h4>
                            </div>
                            <p class="text-sm text-qsp-black-500">Panel de administración del sistema.</p>
                        </a>
                    @endcan
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Actividad Reciente -->
                <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                    <h4 class="text-base font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-qsp-green-600 text-lg">schedule</span>
                        Actividad Reciente
                    </h4>
                    <div class="space-y-3">
                        @forelse(auth()->user()->notifications()->take(5)->get() as $notification)
                            <div class="flex items-start gap-3 p-2 rounded-lg hover:bg-qsp-green-50 transition-colors">
                                <div
                                    class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <span class="material-symbols-outlined text-green-600 text-sm">check_circle</span>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-medium text-qsp-black-800 truncate">
                                        {{ $notification->data['product_name'] ?? 'Actividad del sistema' }}</p>
                                    <p class="text-xs text-qsp-black-500">{{ $notification->created_at->diffForHumans() }}
                                    </p>
                                </div>
                            </div>
                        @empty
                            <div class="flex items-center gap-3 p-3 rounded-lg bg-qsp-green-50">
                                <span class="material-symbols-outlined text-qsp-black-500">info</span>
                                <span class="text-sm text-qsp-black-500">No hay actividad reciente</span>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Estado del Sistema -->
                <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                    <h4 class="text-base font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-qsp-green-600 text-lg">dns</span>
                        Estado del Sistema
                    </h4>
                    <div class="space-y-2">
                        <div
                            class="flex items-center justify-between p-2 rounded-lg hover:bg-qsp-green-50 transition-colors">
                            <span class="text-sm font-medium text-qsp-black-800">Base de Datos</span>
                            <span
                                class="px-2 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full flex items-center gap-1">
                                <span class="material-symbols-outlined text-xs">check_circle</span>
                                OK
                            </span>
                        </div>
                        <div
                            class="flex items-center justify-between p-2 rounded-lg hover:bg-qsp-green-50 transition-colors">
                            <span class="text-sm font-medium text-qsp-black-800">Cache</span>
                            <span
                                class="px-2 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full flex items-center gap-1">
                                <span class="material-symbols-outlined text-xs">check_circle</span>
                                OK
                            </span>
                        </div>
                        <div
                            class="flex items-center justify-between p-2 rounded-lg hover:bg-qsp-green-50 transition-colors">
                            <span class="text-sm font-medium text-qsp-black-800">Servicios</span>
                            <span
                                class="px-2 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full flex items-center gap-1">
                                <span class="material-symbols-outlined text-xs">check_circle</span>
                                OK
                            </span>
                        </div>
                        <div
                            class="flex items-center justify-between p-2 rounded-lg hover:bg-qsp-green-50 transition-colors">
                            <span class="text-sm font-medium text-qsp-black-800">Inventario</span>
                            @if ($productosSinStock === 0 && $productosStockBajo === 0)
                                <span
                                    class="px-2 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full flex items-center gap-1">
                                    <span class="material-symbols-outlined text-xs">check_circle</span>
                                    OK
                                </span>
                            @else
                                <span
                                    class="px-2 py-1 bg-orange-100 text-orange-700 text-xs font-semibold rounded-full flex items-center gap-1">
                                    <span class="material-symbols-outlined text-xs">warning</span>
                                    Alertas
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Accesos Rápidos -->
                <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                    <h4 class="text-base font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-qsp-green-600 text-lg">bolt</span>
                        Accesos Rápidos
                    </h4>
                    <div class="space-y-2">
                        <a href="{{ route('modulos.inventario') }}"
                            class="flex items-center gap-3 p-2 rounded-lg hover:bg-qsp-green-50 transition-colors">
                            <div class="w-8 h-8 bg-qsp-green-100 rounded-lg flex items-center justify-center">
                                <span class="material-symbols-outlined text-qsp-green-600 text-sm">add_box</span>
                            </div>
                            <span class="text-sm font-medium text-qsp-black-800">Nuevo Producto</span>
                        </a>
                        <a href="{{ route('orders.index') }}"
                            class="flex items-center gap-3 p-2 rounded-lg hover:bg-qsp-green-50 transition-colors">
                            <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center">
                                <span class="material-symbols-outlined text-gray-600 text-sm">shopping_cart</span>
                            </div>
                            <span class="text-sm font-medium text-qsp-black-800">Ver Órdenes</span>
                        </a>
                        <a href="{{ route('modulos.configuracion') }}"
                            class="flex items-center gap-3 p-2 rounded-lg hover:bg-qsp-green-50 transition-colors">
                            <div class="w-8 h-8 bg-qsp-green-100 rounded-lg flex items-center justify-center">
                                <span class="material-symbols-outlined text-qsp-green-600 text-sm">manage_accounts</span>
                            </div>
                            <span class="text-sm font-medium text-qsp-black-800">Configuración</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
