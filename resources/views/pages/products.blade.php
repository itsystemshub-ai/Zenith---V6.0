@extends('layouts.public')

@section('title', 'Productos')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" x-data="productFilter()">
        <!-- Advanced Visuals: Floating Stats / Glow -->
        <div class="absolute top-0 right-0 -mt-4 -mr-4 w-32 h-32 bg-qsp-green-400/20 blur-3xl pointer-events-none animate-pulse"></div>

        <!-- Header -->
        <div class="relative text-center mb-12 animate-fade-in">
            <span class="inline-block px-4 py-1.5 mb-4 text-[10px] font-black tracking-widest text-qsp-green-600 bg-qsp-green-100 rounded-full uppercase">Catálogo Maestro</span>
            <h1 class="text-4xl md:text-5xl font-black text-qsp-black-900 mb-4 tracking-tighter">Nuestros <span class="text-qsp-green-500">Productos</span></h1>
            <p class="text-qsp-black-500 max-w-2xl mx-auto text-lg leading-relaxed font-medium">Soluciones integrales en sellado y repuestos automotrices con calidad QSP garantizada.</p>
        </div>

        <!-- Filtros Premium (Glassmorphism) -->
        <div class="glass-panel rounded-3xl p-8 mb-12 border border-qsp-green-200/30 shadow-glow/5 relative overflow-hidden group">
            <div class="absolute inset-0 bg-linear-to-br from-qsp-green-400/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-end relative z-10">
                <!-- Buscador Principal -->
                <div class="md:col-span-5">
                    <label class="flex items-center gap-2 text-[10px] font-black text-qsp-black-400 uppercase tracking-widest mb-3">
                        <span class="material-symbols-outlined text-sm">search</span>
                        Búsqueda Inteligente
                    </label>
                    <div class="relative">
                        <input type="text" x-model="search" placeholder="Buscar por SKU, Nombre o Descripción..."
                            class="w-full bg-white/40 border-b-2 border-qsp-black-200 focus:border-qsp-green-400 p-3 pl-2 outline-hidden transition-all placeholder:text-qsp-black-300 font-medium">
                        <div class="absolute bottom-0 left-0 w-0 h-0.5 bg-qsp-green-500 transition-all duration-500 group-focus-within:w-full"></div>
                    </div>
                </div>

                <!-- Categoría -->
                <div class="md:col-span-3">
                    <label class="flex items-center gap-2 text-[10px] font-black text-qsp-black-400 uppercase tracking-widest mb-3">
                        <span class="material-symbols-outlined text-sm">category</span>
                        Categoría
                    </label>
                    <select x-model="category"
                        class="w-full bg-white/40 border-b-2 border-qsp-black-200 focus:border-qsp-green-400 p-3 outline-hidden transition-all cursor-pointer font-medium appearance-none">
                        <option value="">Todas las Familias</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Marca -->
                <div class="md:col-span-2">
                    <label class="flex items-center gap-2 text-[10px] font-black text-qsp-black-400 uppercase tracking-widest mb-3">
                        <span class="material-symbols-outlined text-sm">directions_car</span>
                        Marca
                    </label>
                    <select x-model="marca"
                        class="w-full bg-white/40 border-b-2 border-qsp-black-200 focus:border-qsp-green-400 p-3 outline-hidden transition-all cursor-pointer font-medium appearance-none">
                        <option value="">Cualquier Marca</option>
                        @foreach ($marcas as $m)
                            <option value="{{ $m }}">{{ $m }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Botón de Limpieza -->
                <div class="md:col-span-2">
                    <button @click="resetFilters()"
                        class="w-full bg-qsp-black-900 text-white rounded-xl py-3 px-4 flex items-center justify-center gap-2 hover:bg-qsp-green-600 transition-all hover:shadow-lg active:scale-95 font-bold text-xs">
                        <span class="material-symbols-outlined text-sm">filter_list_off</span>
                        Limpiar
                    </button>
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

    <!-- Productos Grid (Vista Cuadrícula Premium) -->
    <div x-show="viewMode === 'grid'" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-5 gap-6">
        @foreach($products as $product)
            <div x-show="isVisible({{ json_encode([
                'sku' => $product->sku,
                'category' => $product->category?->name,
                'fabricante' => $product->attributes['fabricante'] ?? '',
                'marca' => $product->attributes['marca'] ?? '',
                'descripcion' => $product->description,
                'medidas' => $product->attributes['medidas'] ?? '',
            ]) }})"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                class="premium-card group">
                <a href="{{ route('products.show', $product->slug) }}" class="block">
                    <div class="h-44 bg-qsp-green-50/50 flex items-center justify-center overflow-hidden relative">
                        <!-- Badge de Categoría -->
                        @if($product->category)
                            <span class="absolute top-2 left-2 bg-white/90 backdrop-blur-sm text-[10px] font-bold px-2 py-0.5 rounded-full text-qsp-black-700 shadow-sm z-10 border border-qsp-green-100">
                                {{ $product->category->name }}
                            </span>
                        @endif

                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        @else
                            <div class="text-center p-4">
                                <span class="material-symbols-outlined text-6xl text-qsp-green-300 group-hover:scale-110 transition-transform duration-500">package_2</span>
                            </div>
                        @endif

                        <!-- Overlay Brillo -->
                        <div class="absolute inset-0 bg-linear-to-tr from-white/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    </div>
                    <div class="p-4 bg-linear-to-b from-white to-qsp-green-50/20">
                        <div class="flex flex-col gap-1 mb-3">
                            <span class="text-[10px] font-mono text-qsp-black-400 uppercase leading-none">{{ $product->sku }}</span>
                            <h3 class="font-bold text-qsp-black-900 group-hover:text-qsp-green-600 transition-colors text-sm line-clamp-2 leading-tight h-10">{{ $product->name }}</h3>
                        </div>

                        <div class="flex items-center justify-between mt-auto">
                             @if ($product->price)
                                <div class="flex flex-col">
                                    <span class="text-[10px] text-qsp-black-400 font-bold uppercase leading-none">Precio</span>
                                    <p class="text-xl font-black text-qsp-black-900 tracking-tighter">
                                        ${{ number_format($product->price, 2) }}
                                    </p>
                                </div>
                            @endif
                            <div @click.prevent="alert('Agregado al carrito')" class="w-8 h-8 bg-qsp-black-900 text-white rounded-lg flex items-center justify-center hover:bg-qsp-green-500 transition-colors shadow-lg cursor-pointer">
                                <span class="material-symbols-outlined text-lg">add_shopping_cart</span>
                            </div>
                        </div>

                        <div class="mt-3 pt-3 border-t border-qsp-green-100 flex items-center justify-between">
                            @if ($product->stock > 0)
                                <span class="flex items-center gap-1 text-[10px] text-qsp-green-600 font-bold">
                                    <span class="w-1.5 h-1.5 bg-qsp-green-500 rounded-full animate-pulse"></span>
                                    DISPONIBLE
                                </span>
                            @else
                                <span class="flex items-center gap-1 text-[10px] text-red-500 font-bold">
                                    <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                                    AGOTADO
                                </span>
                            @endif
                            <span class="text-[9px] text-qsp-black-400 font-medium">{{ $product->attributes['marca'] ?? '' }}</span>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>


    <!-- Productos List (Vista Lista Premium) -->
    <div x-show="viewMode === 'list'" class="space-y-4">
        @foreach($products as $product)
            <div x-show="isVisible({{ json_encode([
                'sku' => $product->sku,
                'category' => $product->category?->name,
                'fabricante' => $product->attributes['fabricante'] ?? '',
                'marca' => $product->attributes['marca'] ?? '',
                'descripcion' => $product->description,
                'medidas' => $product->attributes['medidas'] ?? '',
            ]) }})"
                class="glass-panel rounded-xl p-4 flex items-center gap-6 hover:shadow-glow/10 transition-all group">
                <a href="{{ route('products.show', $product->slug) }}"
                    class="shrink-0 w-24 h-24 bg-qsp-green-50/50 rounded-lg overflow-hidden border border-qsp-green-100 flex items-center justify-center">
                    @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    @else
                        <span class="material-symbols-outlined text-4xl text-qsp-green-300">package_2</span>
                    @endif
                </a>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 mb-1">
                        <span class="bg-qsp-black-900 text-white text-[9px] px-1.5 py-0.5 rounded font-mono">{{ $product->sku }}</span>
                        <span class="text-[10px] font-bold text-qsp-green-600 uppercase">{{ $product->category?->name }}</span>
                    </div>
                    <h3 class="font-bold text-qsp-black-900 group-hover:text-qsp-green-600 transition-colors text-base truncate">{{ $product->name }}</h3>
                    <div class="flex items-center gap-4 mt-2">
                        <div class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-sm text-qsp-black-400">directions_car</span>
                            <span class="text-xs text-qsp-black-500">{{ $product->attributes['marca'] ?? 'Universal' }}</span>
                        </div>
                        <div class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-sm text-qsp-black-400">straighten</span>
                            <span class="text-xs text-qsp-black-500">{{ $product->attributes['medidas'] ?? 'N/A' }}</span>
                        </div>
                    </div>
                </div>
                <div class="text-right shrink-0 px-6 border-x border-qsp-green-100/50">
                    <span class="text-[10px] text-qsp-black-400 font-bold uppercase block mb-1">Precio Unit.</span>
                    @if ($product->price)
                        <p class="text-2xl font-black text-qsp-black-900 tracking-tighter">${{ number_format($product->price, 2) }}</p>
                    @endif
                </div>
                <div class="shrink-0 flex flex-col items-end gap-2">
                    <a href="{{ route('products.show', $product->slug) }}"
                        class="bg-linear-to-r from-qsp-black-900 to-qsp-black-800 text-white px-6 py-2 rounded-lg hover:from-qsp-green-600 hover:to-qsp-green-500 transition-all text-xs font-bold shadow-lg shadow-black/10">
                        Ver Detalles
                    </a>
                    @if ($product->stock > 0)
                        <span class="text-[10px] font-bold text-qsp-green-600">EN STOCK ({{ $product->stock }})</span>
                    @else
                        <span class="text-[10px] font-bold text-red-500">AGOTADO</span>
                    @endif
                </div>
            </div>
        @endforeach
    </div>


    <!-- Mensaje si no hay productos (Backend) -->
    @if($products->isEmpty())
        <div class="text-center py-20 bg-white rounded-2xl shadow-sm border border-qsp-green-100">
            <span class="material-symbols-outlined text-8xl text-qsp-green-200 mb-4 animate-pulse">inventory_2</span>
            <h3 class="text-xl font-bold text-qsp-black-800">Catálogo Vacío</h3>
            <p class="text-qsp-black-500">Actualmente no hay productos disponibles en esta sección.</p>
        </div>
    @endif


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
                    search: '',
                    category: '',
                    marca: '',
                    visibleCount: 0,
                    init() {
                        this.updateCount();
                    },
                    resetFilters() {
                        this.search = '';
                        this.category = '';
                        this.marca = '';
                        this.updateCount();
                    },
                    isVisible(p) {
                        const s = this.search.toLowerCase();
                        const c = this.category;
                        const m = this.marca;

                        const match =
                            (s === '' ||
                                (p.sku && p.sku.toLowerCase().includes(s)) ||
                                (p.category && p.category.toLowerCase().includes(s)) ||
                                (p.descripcion && p.descripcion.toLowerCase().includes(s))
                            ) &&
                            (c === '' || (p.category && p.category === c)) &&
                            (m === '' || (p.marca && p.marca === m));

                        return match;
                    },
                    updateCount() {
                        this.$nextTick(() => {
                            let count = 0;
                            document.querySelectorAll('.premium-card').forEach(el => {
                                if (el.offsetParent !== null) count++;
                            });
                            this.visibleCount = count;
                        });
                    }
                }
            }
        </script>
    @endpush

@endsection
