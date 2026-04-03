@extends('layouts.public')

@section('title', 'Productos')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-qsp-black-800 mb-2">Nuestros Productos</h1>
            <p class="text-qsp-black-600">Encuentra el repuesto perfecto para tu vehículo</p>
        </div>

        <!-- Filtros -->
        <div class="bg-white rounded-xl shadow-md p-6 mb-8 border border-qsp-green-100">
            <form action="{{ route('products.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="md:col-span-2">
                    <div class="relative">
                        <span
                            class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">search</span>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Buscar producto..."
                            class="w-full pl-10 pr-4 py-2 border border-qsp-green-200 rounded-lg focus:ring-2 focus:ring-qsp-green-500 focus:border-transparent">
                    </div>
                </div>
                <div>
                    <select name="category"
                        class="w-full px-4 py-2 border border-qsp-green-200 rounded-lg focus:ring-2 focus:ring-qsp-green-500">
                        <option value="">Todas las categorías</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}"
                                {{ request('category') == $category->slug ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit"
                    class="bg-qsp-green-400 text-white px-6 py-2 rounded-lg hover:bg-qsp-green-600 transition font-semibold shadow-md">
                    Buscar
                </button>
            </form>
        </div>

        <!-- Productos Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse($products as $product)
                <div
                    class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition border border-qsp-green-100">
                    <a href="{{ route('products.show', $product->slug) }}">
                        <div class="h-48 bg-gray-100 flex items-center justify-center overflow-hidden">
                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                    class="w-full h-full object-cover hover:scale-110 transition-transform">
                            @else
                                <div class="text-center p-4">
                                    <span class="material-symbols-outlined text-6xl text-gray-300">package</span>
                                </div>
                            @endif
                        </div>
                        <div class="p-4">
                            <h3 class="font-semibold text-qsp-black-800 mb-1 truncate">{{ $product->name }}</h3>
                            <p class="text-xs text-qsp-black-500 mb-2">{{ $product->category?->name ?? 'Sin categoría' }}
                            </p>

                            @if ($product->price)
                                <p class="text-xl font-bold text-qsp-green-600 mb-2">
                                    ${{ number_format($product->price, 2) }}</p>
                            @else
                                <p class="text-sm text-qsp-black-500 mb-2">Consultar precio</p>
                            @endif

                            <!-- Stock Indicator -->
                            @if ($product->stock > 0)
                                @if ($product->stock <= 10)
                                    <p class="text-xs text-orange-600 font-medium mb-2">
                                        ⚠️ Últimos {{ $product->stock }} disponibles
                                    </p>
                                @else
                                    <p class="text-xs text-green-600 font-medium mb-2">
                                        ✓ {{ $product->stock }} disponibles
                                    </p>
                                @endif

                                <div class="flex gap-2">
                                    <a href="{{ route('products.show', $product->slug) }}"
                                        class="flex-1 bg-white border border-qsp-green-300 text-qsp-green-600 text-center py-2 rounded-lg hover:bg-qsp-green-50 transition text-sm font-medium">
                                        Ver
                                    </a>
                                    <form action="{{ route('cart.add', $product) }}" method="POST" class="flex-1">
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit"
                                            class="w-full bg-qsp-green-400 text-white py-2 rounded-lg hover:bg-qsp-green-600 transition text-sm font-medium">
                                            Agregar
                                        </button>
                                    </form>
                                </div>
                            @else
                                <p class="text-xs text-red-600 font-medium mb-2">
                                    ✕ Agotado
                                </p>
                                <button disabled
                                    class="w-full bg-gray-200 text-gray-400 py-2 rounded-lg cursor-not-allowed text-sm font-medium">
                                    Agotado
                                </button>
                            @endif
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-span-full text-center py-12">
                    <span class="material-symbols-outlined text-6xl text-gray-300 mb-4">inventory_2</span>
                    <p class="text-qsp-black-500 text-lg">No se encontraron productos disponibles</p>
                    <p class="text-sm text-qsp-black-400 mt-2">Prueba con otros filtros o busca en otra categoría</p>
                </div>
            @endforelse
        </div>

        <!-- Paginación -->
        <div class="mt-8">
            {{ $products->links() }}
        </div>
    </div>
@endsection
