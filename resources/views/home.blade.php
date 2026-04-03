@extends('layouts.public')

@section('title', 'Inicio - Radiadores y Tanques de Venezuela')

@section('content')
    <!-- Hero Section -->
    <div class="bg-gradient-to-br from-primary-700 via-primary-600 to-secondary-600 text-white py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-6xl font-bold mb-6 drop-shadow-lg">
                Expertos en Radiadores y Tanques
            </h1>
            <p class="text-xl md:text-2xl mb-10 max-w-3xl mx-auto drop-shadow-md">
                La más amplia variedad de radiadores, tanques plásticos, colmenas y accesorios para tu vehículo. Calidad
                garantizada.
            </p>
            <div class="flex justify-center gap-4 flex-wrap">
                <a href="#productos"
                    class="bg-white text-primary-700 px-10 py-4 rounded-full font-bold hover:bg-gray-100 transition shadow-lg hover:shadow-xl hover:scale-105 transform duration-300">
                    Ver Catálogo
                </a>
                <a href="{{ route('contact') }}"
                    class="bg-transparent border-2 border-white text-white px-10 py-4 rounded-full font-bold hover:bg-white hover:text-primary-700 transition shadow-lg hover:scale-105 transform duration-300">
                    Contáctenos
                </a>
            </div>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="bg-white py-12 border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div class="p-4">
                    <div class="text-4xl font-bold text-primary-600 mb-2">{{ number_format($stats['total_products']) }}+
                    </div>
                    <div class="text-gray-600">Productos Disponibles</div>
                </div>
                <div class="p-4">
                    <div class="text-4xl font-bold text-primary-600 mb-2">{{ number_format($stats['total_categories']) }}+
                    </div>
                    <div class="text-gray-600">Categorías</div>
                </div>
                <div class="p-4">
                    <div class="text-4xl font-bold text-primary-600 mb-2">{{ number_format($stats['total_brands']) }}+</div>
                    <div class="text-gray-600">Marcas Compatibles</div>
                </div>
                <div class="p-4">
                    <div class="text-4xl font-bold text-primary-600 mb-2">100%</div>
                    <div class="text-gray-600">Calidad Garantizada</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Categorías Principales -->
    <div class="bg-gradient-to-br from-gray-50 to-gray-100 py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Categorías Principales</h2>
                <div class="w-24 h-1 bg-gradient-to-r from-primary-600 to-secondary-600 mx-auto mb-4"></div>
                <p class="text-gray-600 text-lg">Encuentra fácilmente lo que necesitas para tu vehículo</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach ($categories as $category)
                    @if ($category->slug)
                        <a href="{{ route('categories.show', $category->slug) }}"
                            class="bg-white rounded-xl shadow-md p-6 text-center hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100 group">
                            <div
                                class="w-16 h-16 bg-gradient-to-br from-primary-100 to-secondary-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                                <span class="text-3xl">🔧</span>
                            </div>
                            <h3
                                class="font-bold text-gray-800 text-sm mb-2 group-hover:text-primary-600 transition-colors line-clamp-2">
                                {{ $category->name }}</h3>
                            <p class="text-xs text-gray-500">{{ $category->products_count }} productos</p>
                        </a>
                    @endif
                @endforeach
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('categories.index') }}"
                    class="inline-block bg-gradient-to-r from-primary-600 to-secondary-600 text-white px-10 py-4 rounded-full font-bold hover:from-primary-700 hover:to-secondary-700 transition shadow-lg hover:shadow-xl hover:scale-105 transform duration-300">
                    Ver Todas las Categorías
                </a>
            </div>
        </div>
    </div>

    <!-- Productos Destacados -->
    <div id="productos" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Productos Destacados</h2>
            <div class="w-24 h-1 bg-gradient-to-r from-primary-600 to-secondary-600 mx-auto mb-4"></div>
            <p class="text-gray-600 text-lg">Explora nuestra amplia gama de productos de calidad</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($products as $product)
                <div
                    class="group bg-white rounded-xl shadow-md overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100">
                    @if ($product->slug)
                        <a href="{{ route('products.show', $product->slug) }}" class="block">
                    @endif
                    <div class="relative h-56 bg-gradient-to-br from-gray-100 to-gray-200 overflow-hidden">
                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            <div
                                class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-10 transition-all duration-300">
                            </div>
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                        @endif
                        <div
                            class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <span class="bg-primary-600 text-white text-xs font-semibold px-3 py-1 rounded-full">
                                Ver detalle
                            </span>
                        </div>
                        @if ($product->stock > 0)
                            <div class="absolute top-2 left-2">
                                <span class="bg-green-500 text-white text-xs font-semibold px-3 py-1 rounded-full">
                                    En stock
                                </span>
                            </div>
                        @endif
                    </div>
                    <div class="p-4">
                        <p class="text-xs text-primary-600 font-semibold mb-1 uppercase tracking-wide">
                            {{ $product->category?->name ?? 'Sin categoría' }}</p>
                        <h3
                            class="font-bold text-gray-800 mb-2 line-clamp-2 group-hover:text-primary-600 transition-colors duration-300">
                            {{ $product->name }}</h3>
                        @if ($product->price)
                            <div class="flex items-center justify-between">
                                <p
                                    class="text-xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-primary-600 to-secondary-600">
                                    ${{ number_format($product->price, 2) }}</p>
                                <svg class="w-5 h-5 text-gray-400 group-hover:text-primary-600 transition-colors"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                                    </path>
                                </svg>
                            </div>
                        @else
                            <p class="text-sm text-gray-500 italic">Consultar precio</p>
                        @endif
                    </div>
                    @if ($product->slug)
                        </a>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('products.index') }}"
                class="inline-block bg-gradient-to-r from-primary-600 to-secondary-600 text-white px-10 py-4 rounded-full font-bold hover:from-primary-700 hover:to-secondary-700 transition shadow-lg hover:shadow-xl hover:scale-105 transform duration-300">
                Ver Todos los Productos
            </a>
        </div>
    </div>

    <!-- Marcas Compatibles -->
    <div class="bg-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Marcas Compatibles</h2>
                <div class="w-24 h-1 bg-gradient-to-r from-primary-600 to-secondary-600 mx-auto mb-4"></div>
                <p class="text-gray-600 text-lg">Trabajamos con las principales marcas del mercado</p>
            </div>

            <div class="grid grid-cols-3 md:grid-cols-5 gap-8 items-center">
                <div class="flex items-center justify-center p-4 grayscale hover:grayscale-0 transition-all duration-300">
                    <div class="text-center">
                        <div class="text-4xl mb-2">🚗</div>
                        <p class="text-sm font-semibold text-gray-700">Toyota</p>
                    </div>
                </div>
                <div class="flex items-center justify-center p-4 grayscale hover:grayscale-0 transition-all duration-300">
                    <div class="text-center">
                        <div class="text-4xl mb-2">🚙</div>
                        <p class="text-sm font-semibold text-gray-700">Nissan</p>
                    </div>
                </div>
                <div class="flex items-center justify-center p-4 grayscale hover:grayscale-0 transition-all duration-300">
                    <div class="text-center">
                        <div class="text-4xl mb-2">🚘</div>
                        <p class="text-sm font-semibold text-gray-700">Chevrolet</p>
                    </div>
                </div>
                <div class="flex items-center justify-center p-4 grayscale hover:grayscale-0 transition-all duration-300">
                    <div class="text-center">
                        <div class="text-4xl mb-2">🚐</div>
                        <p class="text-sm font-semibold text-gray-700">Ford</p>
                    </div>
                </div>
                <div class="flex items-center justify-center p-4 grayscale hover:grayscale-0 transition-all duration-300">
                    <div class="text-center">
                        <div class="text-4xl mb-2">🚕</div>
                        <p class="text-sm font-semibold text-gray-700">Mazda</p>
                    </div>
                </div>
                <div class="flex items-center justify-center p-4 grayscale hover:grayscale-0 transition-all duration-300">
                    <div class="text-center">
                        <div class="text-4xl mb-2">🚖</div>
                        <p class="text-sm font-semibold text-gray-700">Hyundai</p>
                    </div>
                </div>
                <div class="flex items-center justify-center p-4 grayscale hover:grayscale-0 transition-all duration-300">
                    <div class="text-center">
                        <div class="text-4xl mb-2">🚗</div>
                        <p class="text-sm font-semibold text-gray-700">Kia</p>
                    </div>
                </div>
                <div class="flex items-center justify-center p-4 grayscale hover:grayscale-0 transition-all duration-300">
                    <div class="text-center">
                        <div class="text-4xl mb-2">🚙</div>
                        <p class="text-sm font-semibold text-gray-700">Volkswagen</p>
                    </div>
                </div>
                <div class="flex items-center justify-center p-4 grayscale hover:grayscale-0 transition-all duration-300">
                    <div class="text-center">
                        <div class="text-4xl mb-2">🚘</div>
                        <p class="text-sm font-semibold text-gray-700">Peugeot</p>
                    </div>
                </div>
                <div class="flex items-center justify-center p-4 grayscale hover:grayscale-0 transition-all duration-300">
                    <div class="text-center">
                        <div class="text-4xl mb-2">🚐</div>
                        <p class="text-sm font-semibold text-gray-700">Renault</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Por qué elegirnos -->
    <div class="bg-gradient-to-br from-primary-700 to-secondary-600 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold mb-4 drop-shadow">¿Por qué elegirnos?</h2>
                <div class="w-24 h-1 bg-white mx-auto mb-4"></div>
                <p class="text-xl drop-shadow">Más de 20 años de experiencia nos respaldan</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white bg-opacity-10 rounded-xl p-8 backdrop-blur-sm">
                    <div class="text-5xl mb-4">✅</div>
                    <h3 class="text-xl font-bold mb-3">Calidad Garantizada</h3>
                    <p class="text-gray-100">Todos nuestros productos pasan por estrictos controles de calidad para
                        asegurar su funcionamiento óptimo.</p>
                </div>
                <div class="bg-white bg-opacity-10 rounded-xl p-8 backdrop-blur-sm">
                    <div class="text-5xl mb-4">🚚</div>
                    <h3 class="text-xl font-bold mb-3">Envío a Todo el País</h3>
                    <p class="text-gray-100">Realizamos envíos a toda Venezuela con las mejores empresas de transporte.</p>
                </div>
                <div class="bg-white bg-opacity-10 rounded-xl p-8 backdrop-blur-sm">
                    <div class="text-5xl mb-4">💬</div>
                    <h3 class="text-xl font-bold mb-3">Asesoría Técnica</h3>
                    <p class="text-gray-100">Nuestro equipo de expertos está disponible para ayudarte a encontrar el
                        producto correcto.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Call to Action -->
    <div class="bg-gradient-to-r from-primary-600 to-secondary-600 text-white py-20">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-bold mb-6 drop-shadow">¿Necesitas Asesoría?</h2>
            <p class="text-xl mb-10 drop-shadow">
                Nuestro equipo de expertos está listo para ayudarte a encontrar el producto perfecto para tu vehículo.
            </p>
            <div class="flex justify-center gap-4 flex-wrap">
                <a href="{{ route('contact') }}"
                    class="inline-block bg-white text-primary-600 px-10 py-4 rounded-full font-bold hover:bg-gray-100 transition shadow-lg hover:shadow-xl hover:scale-105 transform duration-300">
                    Contactar Ahora
                </a>
                <a href="https://wa.me/584244582766" target="_blank"
                    class="inline-block bg-green-500 text-white px-10 py-4 rounded-full font-bold hover:bg-green-600 transition shadow-lg hover:shadow-xl hover:scale-105 transform duration-300">
                    WhatsApp
                </a>
            </div>
        </div>
    </div>
@endsection
