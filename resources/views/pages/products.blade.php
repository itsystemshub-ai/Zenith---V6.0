@extends('layouts.public')

@section('title', 'Productos')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" x-data="productFilter()">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-qsp-black-800 mb-2">Nuestros Productos</h1>
            <p class="text-qsp-black-600">Encuentra el repuesto perfecto para tu vehículo</p>
        </div>

        <!-- Filtros Inteligentes (Estilo Imagen) -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8 border border-qsp-green-100">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Columna Izquierda -->
                <div class="space-y-4">
                    <!-- CÓDIGO -->
                    <div class="flex items-center gap-2">
                        <label
                            class="w-24 font-bold text-qsp-black-700 text-sm bg-qsp-green-100 px-3 py-1 rounded text-center">CÓDIGO</label>
                        <input type="text" x-model="filters.codigo" placeholder="..."
                            class="flex-1 border-b-2 border-qsp-black-300 focus:border-qsp-green-500 outline-none py-1 bg-transparent text-sm">
                    </div>
                    <!-- CATEGORÍA 1 -->
                    <div class="flex items-center gap-2">
                        <label
                            class="w-24 font-bold text-qsp-black-700 text-sm bg-qsp-green-100 px-3 py-1 rounded text-center">CATEGORÍA
                            1</label>
                        <select x-model="filters.categoria1"
                            class="flex-1 border-b-2 border-qsp-black-300 focus:border-qsp-green-500 outline-none py-1 bg-transparent text-sm">
                            <option value="">Todas</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <!-- CATEGORÍA 2 -->
                    <div class="flex items-center gap-2">
                        <label
                            class="w-24 font-bold text-qsp-black-700 text-sm bg-qsp-green-100 px-3 py-1 rounded text-center">CATEGORÍA
                            2</label>
                        <select x-model="filters.categoria2"
                            class="flex-1 border-b-2 border-qsp-black-300 focus:border-qsp-green-500 outline-none py-1 bg-transparent text-sm">
                            <option value="">Todas</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <!-- Columna Derecha -->
                <div class="space-y-4">
                    <!-- FABRICANTE -->
                    <div class="flex items-center gap-2">
                        <label
                            class="w-24 font-bold text-qsp-black-700 text-sm bg-qsp-green-100 px-3 py-1 rounded text-center">FABRICANTE</label>
                        <input type="text" x-model="filters.fabricante" placeholder="..."
                            class="flex-1 border border-qsp-outline bg-white py-1 bg-transparent text-sm rounded px-3 focus:border-qsp-green-500 outline-none">
                    </div>
                    <!-- MARCA -->
                    <div class="flex items-center gap-2">
                        <label
                            class="w-24 font-bold text-qsp-black-700 text-sm bg-qsp-green-100 px-3 py-1 rounded text-center">MARCA</label>
                        <input type="text" x-model="filters.marca" placeholder="..."
                            class="flex-1 border border-qsp-outline bg-white py-1 bg-transparent text-sm rounded px-3 focus:border-qsp-green-500 outline-none">
                    </div>
                    <!-- DESCRIPCIÓN -->
                    <div class="flex items-center gap-2">
                        <label
                            class="w-24 font-bold text-qsp-black-700 text-sm bg-qsp-green-100 px-3 py-1 rounded text-center">DESCRIPCIÓN</label>
                        <input type="text" x-model="filters.descripcion" placeholder="..."
                            class="flex-1 border border-qsp-outline bg-white py-1 bg-transparent text-sm rounded px-3 focus:border-qsp-green-500 outline-none">
                    </div>
                    <!-- MEDIDAS -->
                    <div class="flex items-center gap-2">
                        <label
                            class="w-24 font-bold text-qsp-black-700 text-sm bg-qsp-green-100 px-3 py-1 rounded text-center">MEDIDAS</label>
                        <input type="text" x-model="filters.medidas" placeholder="..."
                            class="flex-1 border border-qsp-outline bg-white py-1 bg-transparent text-sm rounded px-3 focus:border-qsp-green-500 outline-none">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Barra de Herramientas (Vista y Contador) -->
    <div class="flex items-center justify-between mb-6 bg-white rounded-lg shadow-sm p-4 border border-qsp-green-100">
        <div class="text-sm text-qsp-black-500">
            Mostrando <span x-text="visibleCount" class="font-bold text-qsp-green-600"></span> de
            {{ $products->total() }} productos
        </div>
        <div class="flex items-center gap-2">
            <span class="text-xs text-qsp-black-500 mr-2">Vista:</span>
            <button @click="viewMode = 'grid'"
                :class="viewMode === 'grid' ? 'bg-qsp-green-400 text-white' :
                    'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                class="p-2 rounded-lg transition" title="Vista Cuadrícula">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z">
                    </path>
                </svg>
            </button>
            <button @click="viewMode = 'list'"
                :class="viewMode === 'list' ? 'bg-qsp-green-400 text-white' :
                    'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                class="p-2 rounded-lg transition" title="Vista Lista">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                </svg>
            </button>
        </div>
    </div>

    <!-- Productos Grid (Vista Cuadrícula) -->
    <div x-show="viewMode === 'grid'" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-5 gap-4">
        @forelse($products as $product)
            <div x-show="isVisible({{ json_encode([
                'sku' => $product->sku,
                'category' => $product->category?->name,
                'fabricante' => $product->attributes['fabricante'] ?? '',
                'marca' => $product->attributes['marca'] ?? '',
                'descripcion' => $product->description,
                'medidas' => $product->attributes['medidas'] ?? '',
            ]) }})"
                class="product-card bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition border border-qsp-green-100">
                <a href="{{ route('products.show', $product->slug) }}">
                    <div class="h-40 bg-gray-100 flex items-center justify-center overflow-hidden">
                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                class="w-full h-full object-cover hover:scale-110 transition-transform">
                        @else
                            <div class="text-center p-4">
                                <span class="material-symbols-outlined text-5xl text-gray-300">package</span>
                            </div>
                        @endif
                    </div>
                    <div class="p-3">
                        <h3 class="font-semibold text-qsp-black-800 mb-1 text-sm truncate">{{ $product->name }}</h3>
                        <p class="text-xs text-qsp-black-500 mb-1">{{ $product->category?->name ?? 'Sin categoría' }}
                        </p>
                        @if ($product->price)
                            <p class="text-lg font-bold text-qsp-green-600 mb-2">
                                ${{ number_format($product->price, 2) }}</p>
                        @endif
                        @if ($product->stock > 0)
                            <p class="text-xs text-green-600 font-medium">✓ {{ $product->stock }} disponibles</p>
                        @else
                            <p class="text-xs text-red-600 font-medium">✕ Agotado</p>
                        @endif
                    </div>
                </a>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <span class="material-symbols-outlined text-6xl text-gray-300 mb-4">inventory_2</span>
                <p class="text-qsp-black-500 text-lg">No se encontraron productos disponibles</p>
            </div>
        @endforelse
    </div>

    <!-- Productos List (Vista Lista) -->
    <div x-show="viewMode === 'list'" class="space-y-3">
        @forelse($products as $product)
            <div x-show="isVisible({{ json_encode([
                'sku' => $product->sku,
                'category' => $product->category?->name,
                'fabricante' => $product->attributes['fabricante'] ?? '',
                'marca' => $product->attributes['marca'] ?? '',
                'descripcion' => $product->description,
                'medidas' => $product->attributes['medidas'] ?? '',
            ]) }})"
                class="bg-white rounded-lg shadow-sm border border-qsp-green-100 p-4 flex items-center gap-4 hover:shadow-md transition">
                <a href="{{ route('products.show', $product->slug) }}"
                    class="flex-shrink-0 w-16 h-16 bg-gray-100 rounded-lg overflow-hidden">
                    @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                            class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <span class="material-symbols-outlined text-3xl text-gray-300">package</span>
                        </div>
                    @endif
                </a>
                <div class="flex-1 min-w-0">
                    <h3 class="font-semibold text-qsp-black-800 truncate">{{ $product->name }}</h3>
                    <p class="text-xs text-qsp-black-500">{{ $product->category?->name ?? 'Sin categoría' }} ·
                        {{ $product->attributes['marca'] ?? '' }}</p>
                </div>
                <div class="text-right flex-shrink-0">
                    @if ($product->price)
                        <p class="text-lg font-bold text-qsp-green-600">${{ number_format($product->price, 2) }}</p>
                    @endif
                    @if ($product->stock > 0)
                        <p class="text-xs text-green-600">✓ Stock: {{ $product->stock }}</p>
                    @else
                        <p class="text-xs text-red-600">Agotado</p>
                    @endif
                </div>
                <div class="flex-shrink-0">
                    <a href="{{ route('products.show', $product->slug) }}"
                        class="bg-qsp-green-400 text-white px-4 py-2 rounded-lg hover:bg-qsp-green-600 transition text-sm font-medium">
                        Ver
                    </a>
                </div>
            </div>
        @empty
            <div class="text-center py-12">
                <span class="material-symbols-outlined text-6xl text-gray-300 mb-4">inventory_2</span>
                <p class="text-qsp-black-500 text-lg">No se encontraron productos disponibles</p>
            </div>
        @endforelse
    </div>

    <!-- Mensaje si no hay resultados en el filtro -->
    <div x-show="visibleCount === 0" class="text-center py-12" style="display:none;">
        <span class="material-symbols-outlined text-6xl text-gray-300 mb-4">search_off</span>
        <p class="text-qsp-black-500 text-lg">No se encontraron productos con esos filtros</p>
    </div>

    <!-- Paginación -->
    <div class="mt-8">
        {{ $products->links() }}
    </div>
    </div>

    @push('scripts')
        <script>
            function productFilter() {
                return {
                    viewMode: 'grid',
                    filters: {
                        codigo: '',
                        categoria1: '',
                        categoria2: '',
                        fabricante: '',
                        marca: '',
                        descripcion: '',
                        medidas: ''
                    },
                    visibleCount: 0,
                    init() {
                        this.$nextTick(() => {
                            this.updateCount();
                        });
                    },
                    isVisible(product) {
                        const f = this.filters;
                        const categoryMatch =
                            (!f.categoria1 && !f.categoria2) ||
                            (f.categoria1 && product.category && product.category.toUpperCase().includes(f.categoria1
                                .toUpperCase())) ||
                            (f.categoria2 && product.category && product.category.toUpperCase().includes(f.categoria2
                                .toUpperCase()));

                        const match =
                            (!f.codigo || (product.sku && product.sku.toUpperCase().includes(f.codigo.toUpperCase()))) &&
                            categoryMatch &&
                            (!f.fabricante || (product.fabricante && product.fabricante.toUpperCase().includes(f.fabricante
                                .toUpperCase()))) &&
                            (!f.marca || (product.marca && product.marca.toUpperCase().includes(f.marca.toUpperCase()))) &&
                            (!f.descripcion || (product.descripcion && product.descripcion.toUpperCase().includes(f.descripcion
                                .toUpperCase()))) &&
                            (!f.medidas || (product.medidas && product.medidas.toUpperCase().includes(f.medidas
                                .toUpperCase())));

                        this.$nextTick(() => this.updateCount());
                        return match;
                    },
                    updateCount() {
                        let count = 0;
                        document.querySelectorAll('.product-card').forEach(el => {
                            if (el.offsetParent !== null) count++;
                        });
                        this.visibleCount = count;
                    }
                }
            }
        </script>
    @endpush
@endsection
