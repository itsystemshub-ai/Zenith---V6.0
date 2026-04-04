@extends('layouts.public')

@section('title', 'Productos')

@section('content')
    <div class="zn-container" style="padding-top:20px; padding-bottom:60px;" x-data="productFilter()">
        
        <!-- Header -->
        <div style="text-align:center; margin-bottom:60px;" class="zn-fade-up">
            <span class="zn-badge zn-badge-green" style="margin-bottom:20px;">
                <span class="material-symbols-outlined" style="font-size:16px">catalog</span>
                Catálogo Maestro
            </span>
            <h1 class="zn-heading-xl" style="margin-bottom:12px;">
                Nuestros <span class="zn-text-gradient">Productos</span>
            </h1>
            <p class="zn-text-muted" style="font-size:1.1rem; max-width:600px; margin:0 auto;">
                Soluciones integrales en sellado y repuestos automotrices con calidad QSP garantizada.
            </p>
        </div>

        <!-- Filtros Premium (Glassmorphism) -->
        <div class="zn-glass zn-fade-up" style="padding:40px; margin-bottom:60px; position:relative; overflow:hidden;">
            <div style="position:relative; z-index:10; display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:24px; align-items:flex-end;">
                <!-- Buscador Principal -->
                <div style="grid-column: span 2;">
                    <label style="display:flex; align-items:center; gap:8px; font-size:12px; font-weight:700; color:#8a8a8a; text-transform:uppercase; margin-bottom:10px;">
                        <span class="material-symbols-outlined" style="font-size:16px">search</span>
                        Búsqueda Inteligente
                    </label>
                    <input type="text" x-model="search" placeholder="Buscar por SKU, Nombre o Descripción..."
                        style="width:100%; background:rgba(255,255,255,0.5); border:none; border-bottom:2px solid rgba(164,214,94,0.3); padding:12px; outline:none; font-family:inherit; font-size:15px; transition:border-color 0.3s;"
                        onfocus="this.style.borderBottomColor='#77a33d'" onblur="this.style.borderBottomColor='rgba(164,214,94,0.3)'">
                </div>

                <!-- Categoría -->
                <div>
                    <label style="display:flex; align-items:center; gap:8px; font-size:12px; font-weight:700; color:#8a8a8a; text-transform:uppercase; margin-bottom:10px;">
                        <span class="material-symbols-outlined" style="font-size:16px">category</span>
                        Categoría
                    </label>
                    <select x-model="category"
                        style="width:100%; background:rgba(255,255,255,0.5); border:none; border-bottom:2px solid rgba(164,214,94,0.3); padding:12px; outline:none; font-family:inherit; font-size:15px; cursor:pointer;">
                        <option value="">Todas las Familias</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Marca -->
                <div>
                    <label style="display:flex; align-items:center; gap:8px; font-size:12px; font-weight:700; color:#8a8a8a; text-transform:uppercase; margin-bottom:10px;">
                        <span class="material-symbols-outlined" style="font-size:16px">directions_car</span>
                        Marca
                    </label>
                    <select x-model="marca"
                        style="width:100%; background:rgba(255,255,255,0.5); border:none; border-bottom:2px solid rgba(164,214,94,0.3); padding:12px; outline:none; font-family:inherit; font-size:15px; cursor:pointer;">
                        <option value="">Cualquier Marca</option>
                        @foreach ($marcas as $m)
                            <option value="{{ $m }}">{{ $m }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Botón de Limpieza -->
                <div>
                    <button @click="resetFilters()" class="zn-btn-outline" style="width:100%; padding:14px; font-size:13px; justify-content:center;">
                        <span class="material-symbols-outlined" style="font-size:16px">filter_list_off</span>
                        Limpiar
                    </button>
                </div>
            </div>
        </div>

        <!-- Toolbar -->
        <div class="zn-fade-up" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:32px; padding:16px 24px; background:white; border-radius:12px; border:1px solid rgba(164,214,94,0.2);">
            <div style="font-size:14px; color:#525252;">
                Mostrando <span x-text="visibleCount" style="font-weight:700; color:#77a33d;"></span> de {{ $products->total() }} productos
            </div>
            <div style="display:flex; align-items:center; gap:12px;">
                <span style="font-size:12px; color:#8a8a8a; font-weight:700; text-transform:uppercase;">Vista:</span>
                <button @click="viewMode = 'grid'" :style="viewMode === 'grid' ? 'background:#f0f9e8; color:#77a33d;' : 'background:none; color:#8a8a8a;'" 
                   style="border:none; padding:8px; border-radius:8px; cursor:pointer; display:flex; align-items:center;">
                   <span class="material-symbols-outlined">grid_view</span>
                </button>
                <button @click="viewMode = 'list'" :style="viewMode === 'list' ? 'background:#f0f9e8; color:#77a33d;' : 'background:none; color:#8a8a8a;'"
                    style="border:none; padding:8px; border-radius:8px; cursor:pointer; display:flex; align-items:center;">
                    <span class="material-symbols-outlined">view_list</span>
                </button>
            </div>
        </div>

        <!-- Grid/List View -->
        <div :class="viewMode === 'grid' ? 'zn-grid-4' : ''" style="display:grid; gap:24px;">
            <template x-for="product in filteredProducts" :key="product.id">
                <div x-show="true" class="zn-card zn-fade-up" style="animation-delay:0.1s;">
                    <a :href="'/productos/' + product.slug">
                        <div :style="viewMode === 'list' ? 'display:flex; height:180px;' : ''">
                            <div :style="viewMode === 'list' ? 'width:240px; flex-shrink:0;' : 'height:220px;'"
                                 style="background:#f5f7f3; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                                <template x-if="product.image">
                                    <img :src="'/storage/' + product.image" :alt="product.name" 
                                        style="width:100%; height:100%; object-fit:cover; transition:transform 0.4s;"
                                        onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                                </template>
                                <template x-if="!product.image">
                                    <span class="material-symbols-outlined" style="font-size:48px; color:#d1d5db;">package_2</span>
                                </template>
                            </div>

                            <div style="padding:24px; flex-grow:1; display:flex; flex-direction:column; justify-content:center;">
                                <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:8px;">
                                    <div>
                                        <p style="font-size:11px; font-weight:700; color:#a4d65e; text-transform:uppercase; margin-bottom:4px;" x-text="product.category?.name || 'REPUESTO'"></p>
                                        <h3 style="font-weight:700; color:#1a1a1a; font-size:16px;" x-text="product.name"></h3>
                                    </div>
                                    <template x-if="product.price">
                                        <span class="zn-badge zn-badge-green" style="font-size:11px; padding:4px 10px;">
                                            COD: <span x-text="product.sku || 'N/A'"></span>
                                        </span>
                                    </template>
                                </div>
                                
                                <p x-show="viewMode === 'list'" style="font-size:14px; color:#666; margin-bottom:16px; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;" x-text="product.description"></p>

                                <div style="display:flex; justify-content:space-between; align-items:center; margin-top:auto;">
                                    <p class="zn-text-green" style="font-weight:800; font-size:20px;">
                                        $ <span x-text="formatPrice(product.price)"></span>
                                    </p>
                                    <button class="zn-btn-primary" style="padding:8px 16px; font-size:12px; border-radius:8px;">
                                        Detalles
                                    </button>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </template>
        </div>

        <!-- Empty State -->
        <div x-show="filteredProducts.length === 0" style="text-align:center; padding:100px 0;">
            <span class="material-symbols-outlined" style="font-size:80px; color:#e5e7eb; margin-bottom:20px;">search_off</span>
            <h2 class="zn-heading-md" style="color:#8a8a8a;">No encontramos productos con esos filtros.</h2>
            <p style="color:#b0b0b0;">Prueba con otros términos o limpia los filtros.</p>
        </div>

        <!-- Pagination -->
        <div class="mt-12">
            {{ $products->links() }}
        </div>
    </div>

    @push('scripts')
        <script>
            function productFilter() {
                return {
                    products: @json($products->items()),
                    search: '',
                    category: '',
                    marca: '',
                    viewMode: 'grid',
                    
                    get filteredProducts() {
                        return this.products.filter(p => {
                            const nameMatch = !this.search || p.name.toLowerCase().includes(this.search.toLowerCase());
                            const skuMatch = !this.search || (p.sku && p.sku.toLowerCase().includes(this.search.toLowerCase()));
                            const categoryMatch = !this.category || (p.category && p.category.name === this.category);
                            const marcaMatch = !this.marca || (p.attributes && p.attributes.marca === this.marca);
                            return (nameMatch || skuMatch) && categoryMatch && marcaMatch;
                        });
                    },

                    get visibleCount() {
                        return this.filteredProducts.length;
                    },

                    resetFilters() {
                        this.search = '';
                        this.category = '';
                        this.marca = '';
                    },

                    formatPrice(price) {
                        if (!price) return '0.00';
                        return parseFloat(price).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                    }
                }
            }
        </script>
    @endpush
@endsection
