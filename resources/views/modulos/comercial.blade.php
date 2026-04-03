@extends('layouts.erp')

@section('title', 'Módulo Ventas')

@php
    $totalVentas = \App\Models\Order::where('status', 'completed')->count();
    $ventasPendientes = \App\Models\Order::where('status', 'pending')->count();
    $ventasCanceladas = \App\Models\Order::where('status', 'cancelled')->count();
    $montoTotal = \App\Models\Order::where('status', 'completed')->sum('total');
    $ticketPromedio = $totalVentas > 0 ? $montoTotal / $totalVentas : 0;
@endphp

@section('erp-content')
<div class="space-y-6">
    <!-- Header del Módulo -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-qsp-black-800">Módulo <span class="text-qsp-green-600">Ventas</span></h1>
            <p class="text-sm text-qsp-black-500 mt-0.5">Gestión comercial, facturación y seguimiento de pedidos</p>
        </div>
    </div>

    <!-- Acciones Rápidas -->
    <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
        <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-qsp-green-600">bolt</span>
            Acciones Rápidas
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <button class="p-4 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-2xl">point_of_sale</span>
                <span class="font-medium text-sm">Nueva Venta</span>
            </button>
            <button class="p-4 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-2xl">receipt_long</span>
                <span class="font-medium text-sm">Crear Pedido</span>
            </button>
            <button class="p-4 bg-gradient-to-r from-orange-500 to-orange-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-2xl">description</span>
                <span class="font-medium text-sm">Cotización</span>
            </button>
            <button class="p-4 bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-2xl">analytics</span>
                <span class="font-medium text-sm">Reporte Ventas</span>
            </button>
        </div>
    </div>

    <!-- KPI Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Ventas -->
        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 rounded-xl bg-green-100 text-green-600">
                    <span class="material-symbols-outlined">payments</span>
                </div>
                <span class="text-green-600 text-xs font-bold flex items-center gap-1">
                    <span class="material-symbols-outlined text-xs">trending_up</span> +12.5%
                </span>
            </div>
            <p class="text-xs text-qsp-black-500 uppercase tracking-widest font-medium mb-1">Total Ventas</p>
            <p class="text-3xl font-bold text-qsp-black-800">{{ $totalVentas }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Órdenes completadas</p>
        </div>

        <!-- Ventas Pendientes -->
        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 rounded-xl bg-orange-100 text-orange-600">
                    <span class="material-symbols-outlined">schedule</span>
                </div>
                <span class="text-orange-600 text-xs font-bold flex items-center gap-1">
                    <span class="material-symbols-outlined text-xs">pending</span> En proceso
                </span>
            </div>
            <p class="text-xs text-qsp-black-500 uppercase tracking-widest font-medium mb-1">Pendientes</p>
            <p class="text-3xl font-bold text-qsp-black-800">{{ $ventasPendientes }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Órdenes por procesar</p>
        </div>

        <!-- Monto Total -->
        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 rounded-xl bg-blue-100 text-blue-600">
                    <span class="material-symbols-outlined">attach_money</span>
                </div>
                <span class="text-green-600 text-xs font-bold flex items-center gap-1">
                    <span class="material-symbols-outlined text-xs">check_circle</span> OK
                </span>
            </div>
            <p class="text-xs text-qsp-black-500 uppercase tracking-widest font-medium mb-1">Monto Total</p>
            <p class="text-3xl font-bold text-qsp-black-800">${{ number_format($montoTotal, 2) }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Ventas acumuladas</p>
        </div>

        <!-- Ticket Promedio -->
        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 rounded-xl bg-purple-100 text-purple-600">
                    <span class="material-symbols-outlined">receipt</span>
                </div>
                <span class="text-qsp-green-600 text-xs font-bold flex items-center gap-1">
                    <span class="material-symbols-outlined text-xs">analytics</span> Promedio
                </span>
            </div>
            <p class="text-xs text-qsp-black-500 uppercase tracking-widest font-medium mb-1">Ticket Promedio</p>
            <p class="text-3xl font-bold text-qsp-black-800">${{ number_format($ticketPromedio, 2) }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Por orden completada</p>
        </div>
    </div>

    <!-- Módulos Comerciales -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- CRM -->
        <a href="{{ route('modulos.comercial.crm') }}" class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6 hover:shadow-lg transition-all group">
            <div class="flex items-center gap-3 mb-4">
                <div class="p-3 rounded-xl bg-blue-100 text-blue-600 group-hover:bg-blue-200 transition-colors">
                    <span class="material-symbols-outlined">people</span>
                </div>
                <h3 class="text-lg font-bold text-qsp-black-800">CRM</h3>
            </div>
            <p class="text-sm text-qsp-black-500 mb-4">Gestión de clientes, leads y pipeline de ventas.</p>
            <div class="flex items-center text-qsp-green-600 text-sm font-medium">
                <span>Acceder</span>
                <span class="material-symbols-outlined text-sm ml-1">arrow_forward</span>
            </div>
        </a>

        <!-- Ventas -->
        <a href="{{ route('modulos.comercial.ventas') }}" class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6 hover:shadow-lg transition-all group">
            <div class="flex items-center gap-3 mb-4">
                <div class="p-3 rounded-xl bg-green-100 text-green-600 group-hover:bg-green-200 transition-colors">
                    <span class="material-symbols-outlined">shopping_cart</span>
                </div>
                <h3 class="text-lg font-bold text-qsp-black-800">Ventas</h3>
            </div>
            <p class="text-sm text-qsp-black-500 mb-4">Cotizaciones, pedidos, facturación y cuentas por cobrar.</p>
            <div class="flex items-center text-qsp-green-600 text-sm font-medium">
                <span>Acceder</span>
                <span class="material-symbols-outlined text-sm ml-1">arrow_forward</span>
            </div>
        </a>

        <!-- POS -->
        <a href="{{ route('modulos.comercial.pos') }}" class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6 hover:shadow-lg transition-all group">
            <div class="flex items-center gap-3 mb-4">
                <div class="p-3 rounded-xl bg-purple-100 text-purple-600 group-hover:bg-purple-200 transition-colors">
                    <span class="material-symbols-outlined">point_of_sale</span>
                </div>
                <h3 class="text-lg font-bold text-qsp-black-800">POS</h3>
            </div>
            <p class="text-sm text-qsp-black-500 mb-4">Punto de venta, gestión de caja y arqueos automáticos.</p>
            <div class="flex items-center text-qsp-green-600 text-sm font-medium">
                <span>Acceder</span>
                <span class="material-symbols-outlined text-sm ml-1">arrow_forward</span>
            </div>
        </a>

        <!-- Marketing -->
        <a href="{{ route('modulos.comercial.marketing') }}" class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6 hover:shadow-lg transition-all group">
            <div class="flex items-center gap-3 mb-4">
                <div class="p-3 rounded-xl bg-pink-100 text-pink-600 group-hover:bg-pink-200 transition-colors">
                    <span class="material-symbols-outlined">campaign</span>
                </div>
                <h3 class="text-lg font-bold text-qsp-black-800">Marketing</h3>
            </div>
            <p class="text-sm text-qsp-black-500 mb-4">Email marketing, segmentación y análisis de efectividad.</p>
            <div class="flex items-center text-qsp-green-600 text-sm font-medium">
                <span>Acceder</span>
                <span class="material-symbols-outlined text-sm ml-1">arrow_forward</span>
            </div>
        </a>

        <!-- Reportes -->
        <a href="{{ route('reportes.dashboard') }}" class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6 hover:shadow-lg transition-all group">
            <div class="flex items-center gap-3 mb-4">
                <div class="p-3 rounded-xl bg-orange-100 text-orange-600 group-hover:bg-orange-200 transition-colors">
                    <span class="material-symbols-outlined">assessment</span>
                </div>
                <h3 class="text-lg font-bold text-qsp-black-800">Reportes</h3>
            </div>
            <p class="text-sm text-qsp-black-500 mb-4">Estadísticas de ventas, métricas y KPIs comerciales.</p>
            <div class="flex items-center text-qsp-green-600 text-sm font-medium">
                <span>Acceder</span>
                <span class="material-symbols-outlined text-sm ml-1">arrow_forward</span>
            </div>
        </a>

        <!-- Configuración -->
        <a href="{{ route('modulos.configuracion') }}" class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6 hover:shadow-lg transition-all group">
            <div class="flex items-center gap-3 mb-4">
                <div class="p-3 rounded-xl bg-gray-100 text-gray-600 group-hover:bg-gray-200 transition-colors">
                    <span class="material-symbols-outlined">settings</span>
                </div>
                <h3 class="text-lg font-bold text-qsp-black-800">Configuración</h3>
            </div>
            <p class="text-sm text-qsp-black-500 mb-4">Parámetros de ventas, impuestos y métodos de pago.</p>
            <div class="flex items-center text-qsp-green-600 text-sm font-medium">
                <span>Acceder</span>
                <span class="material-symbols-outlined text-sm ml-1">arrow_forward</span>
            </div>
        </a>
    </div>
</div>
@endsection
