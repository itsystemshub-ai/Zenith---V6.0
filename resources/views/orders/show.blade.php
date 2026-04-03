@extends('layouts.public')

@section('title', 'Orden #' . $order->order_number)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-qsp-black-800 mb-2">Orden {{ $order->order_number }}</h1>
                <p class="text-gray-600">Realizada el {{ $order->created_at->format('d/m/Y \a \l\a\s H:i') }}</p>
            </div>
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
            <span class="px-4 py-2 inline-flex text-sm font-semibold rounded-full {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-800' }}">
                {{ $statusLabels[$order->status] ?? $order->status }}
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-qsp-green-50 border border-qsp-green-400 text-qsp-green-800 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    <!-- Detalles de la Orden -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden mb-6">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-bold text-qsp-black-800 mb-4">Información de Envío</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Dirección:</p>
                    <p class="font-medium text-qsp-black-800">{{ $order->shipping_address }}</p>
                    <p class="text-qsp-black-700">{{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_zip }}</p>
                    <p class="text-qsp-black-700">{{ $order->shipping_country }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">Contacto:</p>
                    <p class="font-medium text-qsp-black-800">{{ $order->phone }}</p>
                    <p class="text-sm text-gray-500 mt-2">Método de Pago:</p>
                    <p class="font-medium text-qsp-black-800 capitalize">{{ str_replace('_', ' ', $order->payment_method) }}</p>
                </div>
            </div>
            @if($order->notes)
                <div class="mt-4 pt-4 border-t border-gray-200">
                    <p class="text-sm text-gray-500 mb-1">Notas:</p>
                    <p class="text-qsp-black-700">{{ $order->notes }}</p>
                </div>
            @endif
        </div>

        <!-- Items -->
        <div class="p-6">
            <h2 class="text-lg font-bold text-qsp-black-800 mb-4">Productos</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Producto</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Cantidad</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Precio</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($order->items as $item)
                            <tr>
                                <td class="px-4 py-3">
                                    <p class="font-medium text-qsp-black-800">{{ $item->product_name }}</p>
                                    @if($item->product_sku)
                                        <p class="text-xs text-gray-500">SKU: {{ $item->product_sku }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="text-qsp-black-700">{{ $item->quantity }}</span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <span class="text-gray-600">${{ number_format($item->price, 2) }}</span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <span class="font-semibold text-qsp-green-600">${{ number_format($item->subtotal, 2) }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50">
                        <tr>
                            <td colspan="3" class="px-4 py-3 text-right font-medium text-gray-600">Subtotal:</td>
                            <td class="px-4 py-3 text-right font-medium text-qsp-black-800">${{ number_format($order->subtotal, 2) }}</td>
                        </tr>
                        <tr>
                            <td colspan="3" class="px-4 py-3 text-right font-medium text-gray-600">IVA (16%):</td>
                            <td class="px-4 py-3 text-right font-medium text-qsp-black-800">${{ number_format($order->tax, 2) }}</td>
                        </tr>
                        <tr>
                            <td colspan="3" class="px-4 py-3 text-right font-medium text-gray-600">Envío:</td>
                            <td class="px-4 py-3 text-right font-medium text-qsp-green-600">GRATIS</td>
                        </tr>
                        <tr>
                            <td colspan="3" class="px-4 py-3 text-right text-lg font-bold text-qsp-black-800">Total:</td>
                            <td class="px-4 py-3 text-right text-lg font-bold text-qsp-green-600">${{ number_format($order->total, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Timeline de Estado -->
        <div class="p-6 bg-gray-50 border-t border-gray-200">
            <h2 class="text-lg font-bold text-qsp-black-800 mb-4">Estado de la Orden</h2>
            <div class="relative">
                <div class="absolute left-4 top-0 bottom-0 w-0.5 bg-gray-300"></div>
                <div class="relative space-y-4">
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full bg-qsp-green-500 flex items-center justify-center z-10">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="font-medium text-qsp-black-800">Orden Creada</p>
                            <p class="text-sm text-gray-500">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                    
                    @if($order->paid_at)
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-qsp-green-500 flex items-center justify-center z-10">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="font-medium text-qsp-black-800">Pago Confirmado</p>
                                <p class="text-sm text-gray-500">{{ $order->paid_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                    @endif
                    
                    @if($order->shipped_at)
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-qsp-green-500 flex items-center justify-center z-10">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="font-medium text-qsp-black-800">Enviado</p>
                                <p class="text-sm text-gray-500">{{ $order->shipped_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                    @endif
                    
                    @if($order->delivered_at)
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-qsp-green-500 flex items-center justify-center z-10">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="font-medium text-qsp-black-800">Entregado</p>
                                <p class="text-sm text-gray-500">{{ $order->delivered_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Botones de Acción -->
    <div class="flex gap-4">
        <a href="{{ route('orders.index') }}" class="px-6 py-3 border-2 border-qsp-black-300 text-qsp-black-700 font-semibold rounded-md hover:bg-gray-50 transition">
            ← Volver a Mis Órdenes
        </a>
        @if($order->isPending())
            <a href="{{ route('contact') }}" class="px-6 py-3 bg-accent-600 text-white font-semibold rounded-md hover:bg-accent-700 transition">
                Cancelar Orden
            </a>
        @endif
    </div>
</div>
@endsection
