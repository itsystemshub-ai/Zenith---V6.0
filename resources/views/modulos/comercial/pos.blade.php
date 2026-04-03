@extends('layouts.erp')

@section('title', 'POS - Punto de Venta')

@php
    $ventasHoy = \App\Models\Order::whereDate('created_at', today())->count();
    $montoHoy = \App\Models\Order::whereDate('created_at', today())->sum('total');
@endphp

@section('erp-content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-qsp-black-800">POS - <span class="text-qsp-green-600">Punto de Venta</span></h1>
            <p class="text-sm text-qsp-black-500 mt-0.5">Ventas rápidas, gestión de caja y arqueos automáticos</p>
        </div>
        <div class="flex items-center gap-3">
            <button class="px-4 py-2 bg-white border border-qsp-green-300 text-qsp-black-700 rounded-lg hover:bg-qsp-green-50 transition font-medium flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">receipt_long</span>
                Ver Tickets
            </button>
            <button class="px-4 py-2 bg-qsp-green-400 text-white rounded-lg hover:bg-qsp-green-600 transition font-medium flex items-center gap-2 shadow-md">
                <span class="material-symbols-outlined text-sm">point_of_sale</span>
                Nueva Venta
            </button>
        </div>
    </div>

    <!-- KPI del Día -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="bg-gradient-to-br from-qsp-green-400 to-qsp-green-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-white/80">Ventas Hoy</p>
                    <p class="text-4xl font-bold mt-2">{{ $ventasHoy }}</p>
                    <p class="text-xs text-white/70 mt-2">Transacciones completadas</p>
                </div>
                <div class="w-16 h-16 bg-white/20 rounded-xl flex items-center justify-center">
                    <span class="material-symbols-outlined text-3xl">point_of_sale</span>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-white/80">Monto Hoy</p>
                    <p class="text-4xl font-bold mt-2">${{ number_format($montoHoy, 2) }}</p>
                    <p class="text-xs text-white/70 mt-2">Total recaudado</p>
                </div>
                <div class="w-16 h-16 bg-white/20 rounded-xl flex items-center justify-center">
                    <span class="material-symbols-outlined text-3xl">attach_money</span>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-white/80">Estado Caja</p>
                    <p class="text-4xl font-bold mt-2">Abierta</p>
                    <p class="text-xs text-white/70 mt-2">Turno actual</p>
                </div>
                <div class="w-16 h-16 bg-white/20 rounded-xl flex items-center justify-center">
                    <span class="material-symbols-outlined text-3xl">account_balance_wallet</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Acciones POS -->
    <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
        <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-qsp-green-600">apps</span>
            Operaciones de Caja
        </h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <button class="p-6 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-3">
                <span class="material-symbols-outlined text-4xl">add_shopping_cart</span>
                <span class="font-semibold">Nueva Venta</span>
            </button>
            <button class="p-6 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-3">
                <span class="material-symbols-outlined text-4xl">search</span>
                <span class="font-semibold">Buscar Producto</span>
            </button>
            <button class="p-6 bg-gradient-to-r from-orange-500 to-orange-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-3">
                <span class="material-symbols-outlined text-4xl">qr_code_scanner</span>
                <span class="font-semibold">Escanear Código</span>
            </button>
            <button class="p-6 bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-3">
                <span class="material-symbols-outlined text-4xl">calculate</span>
                <span class="font-semibold">Arqueo de Caja</span>
            </button>
        </div>
    </div>

    <!-- Productos Más Vendidos -->
    <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
        <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-qsp-green-600">leaderboard</span>
            Productos Más Vendidos (Hoy)
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @php
                $topProductos = \App\Models\Product::withCount(['orderItems as sold' => function($query) {
                    $query->select(\DB::raw('SUM(quantity)'))
                          ->whereHas('order', function($q) {
                              $q->whereDate('created_at', today());
                          });
                }])
                ->orderByDesc('sold')
                ->take(6)
                ->get();
            @endphp
            @forelse($topProductos as $producto)
                <div class="flex items-center gap-4 p-4 bg-qsp-green-50 rounded-lg border border-qsp-green-100">
                    <div class="w-12 h-12 bg-qsp-green-200 rounded-lg flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-qsp-green-700">package</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-qsp-black-800 truncate">{{ $producto->name }}</p>
                        <p class="text-sm text-qsp-black-500">{{ $producto->sold ?? 0 }} unidades vendidas</p>
                    </div>
                    <div class="text-right">
                        <p class="text-lg font-bold text-qsp-green-600">${{ number_format($producto->price ?? 0, 2) }}</p>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-8 text-qsp-black-500">
                    <span class="material-symbols-outlined text-4xl mb-2">inbox</span>
                    <p>No hay ventas registradas hoy</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
