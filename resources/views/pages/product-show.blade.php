@extends('layouts.public')

@section('title', $product->name)

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="flex mb-8" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-2">
                <li><a href="{{ route('home') }}" class="text-qsp-black-600 hover:text-qsp-green-600">Inicio</a></li>
                <li class="text-gray-400">/</li>
                <li><a href="{{ route('products.index') }}" class="text-qsp-black-600 hover:text-qsp-green-600">Productos</a>
                </li>
                <li class="text-gray-400">/</li>
                @if ($product->category)
                    <li><a href="{{ route('categories.show', $product->category->slug) }}"
                            class="text-qsp-black-600 hover:text-qsp-green-600">{{ $product->category->name }}</a></li>
                    <li class="text-gray-400">/</li>
                @endif
                <li class="text-qsp-black-800 font-semibold">{{ $product->name }}</li>
            </ol>
        </nav>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 bg-white rounded-2xl shadow-lg border border-qsp-green-100 p-8">
            <!-- Imagen -->
            <div>
                <div class="bg-gray-100 rounded-xl overflow-hidden h-96 flex items-center justify-center">
                    @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                            class="w-full h-full object-cover hover:scale-110 transition-transform">
                    @else
                        <div class="text-center">
                            <span class="material-symbols-outlined text-8xl text-gray-300">package</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Información -->
            <div>
                <span
                    class="text-sm text-qsp-green-600 font-semibold">{{ $product->category?->name ?? 'Sin categoría' }}</span>
                <h1 class="text-3xl font-bold text-qsp-black-800 mt-2 mb-4">{{ $product->name }}</h1>

                @if ($product->sku)
                    <p class="text-sm text-qsp-black-500 mb-4 font-mono">SKU: {{ $product->sku }}</p>
                @endif

                <!-- Stock Status -->
                <div class="mb-4">
                    @if ($product->stock > 0)
                        @if ($product->stock <= 10)
                            <div class="flex items-center gap-2 text-orange-600 bg-orange-50 px-3 py-2 rounded-lg">
                                <span class="material-symbols-outlined text-sm">warning</span>
                                <span class="text-sm font-medium">Últimos {{ $product->stock }} disponibles</span>
                            </div>
                        @else
                            <div class="flex items-center gap-2 text-green-600 bg-green-50 px-3 py-2 rounded-lg">
                                <span class="material-symbols-outlined text-sm">check_circle</span>
                                <span class="text-sm font-medium">{{ $product->stock }} unidades disponibles</span>
                            </div>
                        @endif
                    @else
                        <div class="flex items-center gap-2 text-red-600 bg-red-50 px-3 py-2 rounded-lg">
                            <span class="material-symbols-outlined text-sm">cancel</span>
                            <span class="text-sm font-medium">Producto agotado</span>
                        </div>
                    @endif
                </div>

                <div class="text-3xl font-bold text-qsp-green-600 mb-6">
                    @if ($product->price)
                        ${{ number_format($product->price, 2) }}
                    @else
                        Consultar precio
                    @endif
                </div>

                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-qsp-black-800 mb-2">Descripción</h3>
                    <p class="text-qsp-black-600">{{ $product->description ?? 'Sin descripción disponible' }}</p>
                </div>

                <!-- Atributos -->
                @if ($product->attributes && is_array($product->attributes))
                    <div class="bg-qsp-green-50 rounded-xl p-4 mb-6 border border-qsp-green-100">
                        <h3 class="text-lg font-semibold text-qsp-black-800 mb-3 flex items-center gap-2">
                            <span class="material-symbols-outlined text-qsp-green-600 text-sm">info</span>
                            Características
                        </h3>
                        <ul class="space-y-2">
                            @foreach ($product->attributes as $key => $value)
                                <li class="flex justify-between text-sm">
                                    <span class="text-qsp-black-600 capitalize">{{ str_replace('_', ' ', $key) }}:</span>
                                    <span
                                        class="font-medium text-qsp-black-800">{{ is_array($value) ? implode(', ', $value) : $value }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Acciones -->
                <div class="space-y-3">
                    @if ($product->stock > 0)
                        <form action="{{ route('cart.add', $product) }}" method="POST" class="flex gap-3">
                            @csrf
                            <div class="flex-1">
                                <input type="number" name="quantity" value="1" min="1"
                                    max="{{ $product->stock }}"
                                    class="w-full px-4 py-3 border border-qsp-green-200 rounded-lg text-center focus:ring-2 focus:ring-qsp-green-500">
                            </div>
                            <button type="submit"
                                class="flex-[2] bg-qsp-green-400 text-white px-6 py-3 rounded-lg hover:bg-qsp-green-600 transition font-semibold shadow-md flex items-center justify-center gap-2">
                                <span class="material-symbols-outlined text-sm">shopping_cart</span>
                                Agregar al Carrito
                            </button>
                        </form>
                        <a href="https://wa.me/584244582766?text=Hola, me interesa el producto {{ $product->name }} (SKU: {{ $product->sku ?? 'N/A' }})"
                            target="_blank"
                            class="block w-full bg-green-600 text-white text-center px-6 py-3 rounded-lg hover:bg-green-700 transition font-semibold flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-sm">chat</span>
                            Contactar por WhatsApp
                        </a>
                    @else
                        <button disabled
                            class="w-full bg-gray-200 text-gray-400 px-6 py-3 rounded-lg cursor-not-allowed font-semibold">
                            Producto Agotado
                        </button>
                        <a href="{{ route('contact') }}?subject=Disponibilidad de {{ $product->name }}"
                            class="block w-full bg-blue-600 text-white text-center px-6 py-3 rounded-lg hover:bg-blue-700 transition font-semibold">
                            Notificar cuando esté disponible
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Productos Relacionados -->
        @if ($relatedProducts->count() > 0)
            <div class="mt-12">
                <h2 class="text-2xl font-bold text-qsp-black-800 mb-6 flex items-center gap-2">
                    <span class="material-symbols-outlined text-qsp-green-600">recommend</span>
                    Productos Relacionados
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($relatedProducts as $related)
                        <div
                            class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition border border-qsp-green-100">
                            <a href="{{ route('products.show', $related->slug) }}">
                                <div class="h-40 bg-gray-100 flex items-center justify-center overflow-hidden">
                                    @if ($related->image)
                                        <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->name }}"
                                            class="w-full h-full object-cover hover:scale-110 transition-transform">
                                    @else
                                        <span class="material-symbols-outlined text-4xl text-gray-300">package</span>
                                    @endif
                                </div>
                                <div class="p-3">
                                    <h3 class="font-semibold text-qsp-black-800 mb-1 truncate text-sm">{{ $related->name }}
                                    </h3>
                                    @if ($related->price)
                                        <p class="text-lg font-bold text-qsp-green-600">
                                            ${{ number_format($related->price, 2) }}</p>
                                    @endif
                                    @if ($related->stock > 0)
                                        <p class="text-xs text-green-600 mt-1">✓ Disponible</p>
                                    @else
                                        <p class="text-xs text-red-600 mt-1">✕ Agotado</p>
                                    @endif
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection
