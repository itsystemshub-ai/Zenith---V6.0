@extends('layouts.public')

@section('title', 'Finalizar Compra')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-qsp-black-800 mb-2">Finalizar Compra</h1>
        <p class="text-gray-600">Completa tu información de envío y pago</p>
    </div>

    @if(session('error'))
        <div class="bg-accent-50 border border-accent-400 text-accent-800 px-4 py-3 rounded mb-6">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Formulario de Checkout -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-xl font-bold text-qsp-black-800 mb-6 flex items-center">
                <svg class="w-6 h-6 mr-2 text-qsp-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                Información de Envío
            </h2>

            <form action="{{ route('checkout.process') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Dirección -->
                <div>
                    <label for="shipping_address" class="block text-sm font-medium text-qsp-black-700 mb-2">Dirección de Envío *</label>
                    <textarea name="shipping_address" id="shipping_address" rows="3" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-qsp-green-500 focus:border-qsp-green-500 @error('shipping_address') border-accent-500 @enderror">{{ old('shipping_address') }}</textarea>
                    @error('shipping_address')
                        <p class="text-accent-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Ciudad, Estado, ZIP -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="shipping_city" class="block text-sm font-medium text-qsp-black-700 mb-2">Ciudad *</label>
                        <input type="text" name="shipping_city" id="shipping_city" value="{{ old('shipping_city') }}" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-qsp-green-500 focus:border-qsp-green-500 @error('shipping_city') border-accent-500 @enderror">
                        @error('shipping_city')
                            <p class="text-accent-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="shipping_state" class="block text-sm font-medium text-qsp-black-700 mb-2">Estado *</label>
                        <input type="text" name="shipping_state" id="shipping_state" value="{{ old('shipping_state') }}" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-qsp-green-500 focus:border-qsp-green-500 @error('shipping_state') border-accent-500 @enderror">
                        @error('shipping_state')
                            <p class="text-accent-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="shipping_zip" class="block text-sm font-medium text-qsp-black-700 mb-2">Código Postal *</label>
                        <input type="text" name="shipping_zip" id="shipping_zip" value="{{ old('shipping_zip') }}" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-qsp-green-500 focus:border-qsp-green-500 @error('shipping_zip') border-accent-500 @enderror">
                        @error('shipping_zip')
                            <p class="text-accent-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- País -->
                <div>
                    <label for="shipping_country" class="block text-sm font-medium text-qsp-black-700 mb-2">País *</label>
                    <input type="text" name="shipping_country" id="shipping_country" value="{{ old('shipping_country', 'Venezuela') }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-qsp-green-500 focus:border-qsp-green-500 @error('shipping_country') border-accent-500 @enderror">
                    @error('shipping_country')
                        <p class="text-accent-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Teléfono -->
                <div>
                    <label for="phone" class="block text-sm font-medium text-qsp-black-700 mb-2">Teléfono de Contacto *</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required placeholder="+58 XXX XXX-XXXX"
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-qsp-green-500 focus:border-qsp-green-500 @error('phone') border-accent-500 @enderror">
                    @error('phone')
                        <p class="text-accent-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Notas -->
                <div>
                    <label for="notes" class="block text-sm font-medium text-qsp-black-700 mb-2">Notas Adicionales (opcional)</label>
                    <textarea name="notes" id="notes" rows="2"
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-qsp-green-500 focus:border-qsp-green-500 @error('notes') border-accent-500 @enderror">{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="text-accent-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Método de Pago -->
                <div>
                    <label class="block text-sm font-medium text-qsp-black-700 mb-3">Método de Pago *</label>
                    <div class="space-y-3">
                        <label class="flex items-center p-4 border border-gray-300 rounded-md cursor-pointer hover:border-qsp-green-500 transition">
                            <input type="radio" name="payment_method" value="transferencia" {{ old('payment_method') === 'transferencia' ? 'checked' : '' }} required class="text-qsp-green-600 focus:ring-qsp-green-500">
                            <div class="ml-3">
                                <span class="block font-medium text-qsp-black-800">Transferencia Bancaria</span>
                                <span class="block text-sm text-gray-500">Pago móvil o transferencia bancaria</span>
                            </div>
                        </label>
                        <label class="flex items-center p-4 border border-gray-300 rounded-md cursor-pointer hover:border-qsp-green-500 transition">
                            <input type="radio" name="payment_method" value="pago_movil" {{ old('payment_method') === 'pago_movil' ? 'checked' : '' }} required class="text-qsp-green-600 focus:ring-qsp-green-500">
                            <div class="ml-3">
                                <span class="block font-medium text-qsp-black-800">Pago Móvil</span>
                                <span class="block text-sm text-gray-500">Pago inmediato vía móvil</span>
                            </div>
                        </label>
                        <label class="flex items-center p-4 border border-gray-300 rounded-md cursor-pointer hover:border-qsp-green-500 transition">
                            <input type="radio" name="payment_method" value="efectivo" {{ old('payment_method') === 'efectivo' ? 'checked' : '' }} required class="text-qsp-green-600 focus:ring-qsp-green-500">
                            <div class="ml-3">
                                <span class="block font-medium text-qsp-black-800">Efectivo</span>
                                <span class="block text-sm text-gray-500">Pago contra entrega</span>
                            </div>
                        </label>
                    </div>
                    @error('payment_method')
                        <p class="text-accent-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Botón de Enviar -->
                <button type="submit" class="w-full py-4 bg-qsp-green-400 text-white font-bold text-lg rounded-md hover:bg-qsp-green-600 transition shadow-lg">
                    Confirmar Orden
                </button>
            </form>
        </div>

        <!-- Resumen de Orden -->
        <div class="bg-white rounded-xl shadow-md p-6 h-fit">
            <h2 class="text-xl font-bold text-qsp-black-800 mb-6 flex items-center">
                <svg class="w-6 h-6 mr-2 text-qsp-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Resumen de Orden
            </h2>

            <!-- Items -->
            <div class="space-y-4 mb-6">
                @foreach($cart->items as $item)
                    <div class="flex items-center space-x-4">
                        <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center flex-shrink-0">
                            @if($item->product->image)
                                <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover rounded-lg">
                            @else
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            @endif
                        </div>
                        <div class="flex-1">
                            <h4 class="font-medium text-qsp-black-800 text-sm">{{ $item->product->name }}</h4>
                            <p class="text-xs text-gray-500">Cant: {{ $item->quantity }} x ${{ number_format($item->price, 2) }}</p>
                        </div>
                        <p class="font-semibold text-qsp-green-600">${{ number_format($item->subtotal, 2) }}</p>
                    </div>
                @endforeach
            </div>

            <!-- Totales -->
            <div class="border-t border-gray-200 pt-4 space-y-2">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal:</span>
                    <span>${{ number_format($cart->subtotal, 2) }}</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>IVA (16%):</span>
                    <span>${{ number_format($cart->tax, 2) }}</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Envío:</span>
                    <span class="text-qsp-green-600 font-medium">GRATIS</span>
                </div>
                <div class="border-t border-gray-300 pt-3 flex justify-between text-lg font-bold text-qsp-black-800">
                    <span>Total:</span>
                    <span class="text-qsp-green-600">${{ number_format($cart->total, 2) }}</span>
                </div>
            </div>

            <!-- Información de Seguridad -->
            <div class="mt-6 bg-qsp-green-50 rounded-lg p-4">
                <div class="flex items-start space-x-3">
                    <svg class="w-6 h-6 text-qsp-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                    <div>
                        <p class="font-medium text-qsp-green-800 text-sm">Compra Segura</p>
                        <p class="text-xs text-qsp-green-700 mt-1">Tus datos están protegidos. Recibirás un correo de confirmación con los detalles de tu orden.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
