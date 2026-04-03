@extends('layouts.public')

@section('title', 'Mis Órdenes')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-qsp-black-800 mb-2">Mis Órdenes</h1>
        <p class="text-gray-600">Consulta el estado de tus compras</p>
    </div>

    @if(session('success'))
        <div class="bg-qsp-green-50 border border-qsp-green-400 text-qsp-green-800 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if($orders->count() > 0)
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <!-- Tabla de Órdenes -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Orden</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($orders as $order)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-bold text-qsp-black-800">{{ $order->order_number }}</span>
                                    <p class="text-xs text-gray-500">{{ $order->items->count() }} productos</p>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm text-gray-600">{{ $order->created_at->format('d/m/Y') }}</span>
                                    <p class="text-xs text-gray-400">{{ $order->created_at->format('H:i') }}</p>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $statusColors = [
                                            'pending' => 'bg-yellow-100 text-yellow-800',
                                            'processing' => 'bg-blue-100 text-blue-800',
                                            'shipped' => 'bg-purple-100 text-purple-800',
                                            'delivered' => 'bg-qsp-green-100 text-qsp-green-800',
                                            'cancelled' => 'bg-accent-100 text-accent-800',
                                        ];
                                        $statusLabels = [
                                            'pending' => 'Pendiente',
                                            'processing' => 'Procesando',
                                            'shipped' => 'Enviado',
                                            'delivered' => 'Entregado',
                                            'cancelled' => 'Cancelado',
                                        ];
                                    @endphp
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ $statusLabels[$order->status] ?? $order->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-bold text-qsp-green-600">${{ number_format($order->total, 2) }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="{{ route('orders.show', $order) }}" class="text-qsp-green-600 hover:text-qsp-green-800 transition">
                                        Ver Detalle →
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            <div class="p-6">
                {{ $orders->links() }}
            </div>
        </div>
    @else
        <!-- Sin Órdenes -->
        <div class="bg-white rounded-xl shadow-md p-12 text-center">
            <svg class="w-24 h-24 text-gray-300 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <h2 class="text-2xl font-bold text-qsp-black-800 mb-4">No tienes órdenes</h2>
            <p class="text-gray-600 mb-8">¡Comienza a comprar para ver tus órdenes aquí!</p>
            <a href="{{ route('products.index') }}" class="inline-block px-8 py-3 bg-qsp-green-400 text-white font-semibold rounded-md hover:bg-qsp-green-600 transition shadow-md">
                Ver Productos
            </a>
        </div>
    @endif
</div>
@endsection
