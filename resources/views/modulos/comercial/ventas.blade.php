@extends('layouts.erp')

@section('title', 'Ventas - Gestión Completa')

@php
    $totalVentas = \App\Models\Order::count();
    $ventasPendientes = \App\Models\Order::where('status', 'pending')->count();
    $ventasCompletadas = \App\Models\Order::where('status', 'completed')->count();
    $montoPendiente = \App\Models\Order::where('status', 'pending')->sum('total');
@endphp

@section('erp-content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-qsp-black-800">Ventas - <span class="text-qsp-green-600">Gestión Completa</span></h1>
            <p class="text-sm text-qsp-black-500 mt-0.5">Cotizaciones, pedidos, facturación y cuentas por cobrar</p>
        </div>
        <div class="flex items-center gap-3">
            <button class="px-4 py-2 bg-white border border-qsp-green-300 text-qsp-black-700 rounded-lg hover:bg-qsp-green-50 transition font-medium flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">file_download</span>
                Exportar
            </button>
            <button class="px-4 py-2 bg-qsp-green-400 text-white rounded-lg hover:bg-qsp-green-600 transition font-medium flex items-center gap-2 shadow-md">
                <span class="material-symbols-outlined text-sm">add_shopping_cart</span>
                Nueva Venta
            </button>
        </div>
    </div>

    <!-- Acciones Rápidas -->
    <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
        <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-qsp-green-600">bolt</span>
            Acciones Rápidas
        </h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <button class="p-4 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-2xl">receipt_long</span>
                <span class="font-medium text-sm">Nuevo Pedido</span>
            </button>
            <button class="p-4 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-2xl">description</span>
                <span class="font-medium text-sm">Cotización</span>
            </button>
            <button class="p-4 bg-gradient-to-r from-orange-500 to-orange-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-2xl">request_quote</span>
                <span class="font-medium text-sm">Facturar</span>
            </button>
            <button class="p-4 bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-2xl">account_balance_wallet</span>
                <span class="font-medium text-sm">Cobranza</span>
            </button>
        </div>
    </div>

    <!-- KPI Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 rounded-xl bg-blue-100 text-blue-600">
                    <span class="material-symbols-outlined">shopping_cart</span>
                </div>
                <span class="text-green-600 text-xs font-bold flex items-center gap-1">
                    <span class="material-symbols-outlined text-xs">check_circle</span> OK
                </span>
            </div>
            <p class="text-xs text-qsp-black-500 uppercase tracking-widest font-medium mb-1">Total Ventas</p>
            <p class="text-3xl font-bold text-qsp-black-800">{{ $totalVentas }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Órdenes registradas</p>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 rounded-xl bg-orange-100 text-orange-600">
                    <span class="material-symbols-outlined">schedule</span>
                </div>
                <span class="text-orange-600 text-xs font-bold flex items-center gap-1">
                    <span class="material-symbols-outlined text-xs">pending</span> {{ $ventasPendientes }}
                </span>
            </div>
            <p class="text-xs text-qsp-black-500 uppercase tracking-widest font-medium mb-1">Pendientes</p>
            <p class="text-3xl font-bold text-qsp-black-800">{{ $ventasPendientes }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Por procesar</p>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 rounded-xl bg-green-100 text-green-600">
                    <span class="material-symbols-outlined">check_circle</span>
                </div>
                <span class="text-green-600 text-xs font-bold flex items-center gap-1">
                    <span class="material-symbols-outlined text-xs">trending_up</span> {{ $ventasCompletadas }}
                </span>
            </div>
            <p class="text-xs text-qsp-black-500 uppercase tracking-widest font-medium mb-1">Completadas</p>
            <p class="text-3xl font-bold text-qsp-black-800">{{ $ventasCompletadas }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Órdenes entregadas</p>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 rounded-xl bg-purple-100 text-purple-600">
                    <span class="material-symbols-outlined">attach_money</span>
                </div>
                <span class="text-purple-600 text-xs font-bold flex items-center gap-1">
                    <span class="material-symbols-outlined text-xs">pending_actions</span> Pendiente
                </span>
            </div>
            <p class="text-xs text-qsp-black-500 uppercase tracking-widest font-medium mb-1">Monto Pendiente</p>
            <p class="text-3xl font-bold text-qsp-black-800">${{ number_format($montoPendiente, 2) }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Por cobrar</p>
        </div>
    </div>

    <!-- Órdenes Recientes -->
    <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
        <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-qsp-green-600">receipt_long</span>
            Órdenes Recientes
        </h3>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-qsp-green-100">
                        <th class="text-left py-3 px-4 text-sm font-semibold text-qsp-black-700">Orden</th>
                        <th class="text-left py-3 px-4 text-sm font-semibold text-qsp-black-700">Cliente</th>
                        <th class="text-left py-3 px-4 text-sm font-semibold text-qsp-black-700">Fecha</th>
                        <th class="text-left py-3 px-4 text-sm font-semibold text-qsp-black-700">Estado</th>
                        <th class="text-right py-3 px-4 text-sm font-semibold text-qsp-black-700">Total</th>
                        <th class="text-center py-3 px-4 text-sm font-semibold text-qsp-black-700">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(\App\Models\Order::with('user')->latest()->take(5)->get() as $orden)
                        <tr class="border-b border-qsp-green-50 hover:bg-qsp-green-50 transition-colors">
                            <td class="py-3 px-4">
                                <span class="text-sm font-semibold text-qsp-black-800">#{{ $orden->id }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="text-sm text-qsp-black-600">{{ $orden->user->name ?? 'N/A' }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="text-sm text-qsp-black-600">{{ $orden->created_at->format('d/m/Y') }}</span>
                            </td>
                            <td class="py-3 px-4">
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-orange-100 text-orange-700',
                                        'completed' => 'bg-green-100 text-green-700',
                                        'cancelled' => 'bg-red-100 text-red-700',
                                    ];
                                    $statusLabels = [
                                        'pending' => 'Pendiente',
                                        'completed' => 'Completada',
                                        'cancelled' => 'Cancelada',
                                    ];
                                @endphp
                                <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $statusColors[$orden->status] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ $statusLabels[$orden->status] ?? $orden->status }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <span class="text-sm font-bold text-qsp-green-600">${{ number_format($orden->total, 2) }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('orders.show', $orden->id) }}" class="p-1.5 text-qsp-black-500 hover:text-qsp-green-600 hover:bg-qsp-green-100 rounded transition" title="Ver">
                                        <span class="material-symbols-outlined text-sm">visibility</span>
                                    </a>
                                    <button class="p-1.5 text-qsp-black-500 hover:text-blue-600 hover:bg-blue-100 rounded transition" title="Editar">
                                        <span class="material-symbols-outlined text-sm">edit</span>
                                    </button>
                                    <button class="p-1.5 text-qsp-black-500 hover:text-green-600 hover:bg-green-100 rounded transition" title="Imprimir">
                                        <span class="material-symbols-outlined text-sm">print</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-qsp-black-500">
                                <span class="material-symbols-outlined text-4xl mb-2">inbox</span>
                                <p>No hay órdenes registradas</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
