@extends('layouts.public')

@section('title', 'Carrito de Compras')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-qsp-black-800 mb-2">Carrito de Compras</h1>
        <p class="text-gray-600">Revisa los productos en tu carrito</p>
    </div>

    @if(session('success'))
        <div class="bg-qsp-green-50 border border-qsp-green-400 text-qsp-green-800 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-accent-50 border border-accent-400 text-accent-800 px-4 py-3 rounded mb-6">
            {{ session('error') }}
        </div>
    @endif

    @if($cart && $cart->items->count() > 0)
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <!-- Items del Carrito -->
            <div class="divide-y divide-gray-200">
                @foreach($cart->items as $item)
                    <div class="p-6 flex items-center space-x-4">
                        <!-- Imagen del Producto -->
                        <div class="w-24 h-24 bg-gray-200 rounded-lg flex items-center justify-center flex-shrink-0">
                            @if($item->product->image)
                                <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover rounded-lg">
                            @else
                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            @endif
                        </div>

                        <!-- Información del Producto -->
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-qsp-black-800">{{ $item->product->name }}</h3>
                            <p class="text-sm text-gray-500">{{ $item->product->category?->name ?? 'Sin categoría' }}</p>
                            @if($item->product->sku)
                                <p class="text-xs text-gray-400 mt-1">SKU: {{ $item->product->sku }}</p>
                            @endif
                        </div>

                        <!-- Cantidad -->
                        <div class="flex items-center space-x-3">
                            <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex items-center space-x-2">
                                @csrf
                                @method('PATCH')
                                <button type="submit" name="quantity" value="{{ max(1, $item->quantity - 1) }}" class="w-8 h-8 bg-gray-200 hover:bg-gray-300 rounded-full flex items-center justify-center transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                    </svg>
                                </button>
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="99" class="w-16 text-center border border-gray-300 rounded-md py-1">
                                <button type="submit" name="quantity" value="{{ $item->quantity + 1 }}" class="w-8 h-8 bg-gray-200 hover:bg-gray-300 rounded-full flex items-center justify-center transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>

                        <!-- Precio -->
                        <div class="text-right">
                            <p class="text-lg font-bold text-qsp-green-600">${{ number_format($item->subtotal, 2) }}</p>
                            <p class="text-xs text-gray-500">${{ number_format($item->price, 2) }} c/u</p>
                        </div>

                        <!-- Eliminar -->
                        <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="ml-4">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-gray-400 hover:text-accent-600 transition p-2" onclick="return confirm('¿Eliminar producto?')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>

            <!-- Totales -->
            <div class="bg-gray-50 p-6">
                <div class="space-y-3">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal:</span>
                        <span class="font-medium">${{ number_format($cart->subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>IVA (16%):</span>
                        <span class="font-medium">${{ number_format($cart->tax, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Envío:</span>
                        <span class="font-medium text-qsp-green-600">GRATIS</span>
                    </div>
                    <div class="border-t border-gray-300 pt-3 flex justify-between text-xl font-bold text-qsp-black-800">
                        <span>Total:</span>
                        <span class="text-qsp-green-600">${{ number_format($cart->total, 2) }}</span>
                    </div>
                </div>

                <!-- Acciones -->
                <div class="mt-6 flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('products.index') }}" class="flex-1 text-center px-6 py-3 border-2 border-qsp-black-300 text-qsp-black-700 font-semibold rounded-md hover:bg-gray-50 transition">
                        ← Continuar Comprando
                    </a>
                    <form action="{{ route('cart.clear') }}" method="POST" class="sm:flex-none">
                        @csrf
                        <button type="submit" class="w-full px-6 py-3 border-2 border-accent-600 text-accent-600 font-semibold rounded-md hover:bg-accent-50 transition">
                            Vaciar Carrito
                        </button>
                    </form>
                    @auth
                        <a href="{{ route('checkout.index') }}" class="flex-1 text-center px-6 py-3 bg-qsp-green-400 text-white font-semibold rounded-md hover:bg-qsp-green-600 transition shadow-md">
                            Proceder al Pago →
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="flex-1 text-center px-6 py-3 bg-qsp-green-400 text-white font-semibold rounded-md hover:bg-qsp-green-600 transition shadow-md">
                            Iniciar Sesión para Comprar
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    @else
        <!-- Carrito Vacío -->
        <div class="bg-white rounded-xl shadow-md p-12 text-center">
            <svg class="w-24 h-24 text-gray-300 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
            </svg>
            <h2 class="text-2xl font-bold text-qsp-black-800 mb-4">Tu carrito está vacío</h2>
            <p class="text-gray-600 mb-8">¡Agrega productos para comenzar a comprar!</p>
            <a href="{{ route('products.index') }}" class="inline-block px-8 py-3 bg-qsp-green-400 text-white font-semibold rounded-md hover:bg-qsp-green-600 transition shadow-md">
                Ver Productos
            </a>
        </div>
    @endif
</div>
@endsection
