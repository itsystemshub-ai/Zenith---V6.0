@extends('layouts.public')

@section('title', 'Catálogo de Repuestos - Mayor de Repuestos LA CIMA, C.A.')

@section('content')
<div x-data="productFilter()" class="zn-fade-up">
    <main class="max-w-[1920px] mx-auto min-h-screen flex flex-col md:flex-row" style="margin-top: -40px;">
        <!-- Sidebar Filters -->
        <aside class="w-full md:w-80 bg-[#f0f0f3] p-8 flex flex-col gap-10 shrink-0 border-r border-[#e2e2e5]">
            <div class="space-y-10">
                <div>
                    <h3 style="font-size: 10px; font-weight: 900; text-transform: uppercase; tracking: 3px; color: #888; margin-bottom: 24px;">FILTROS TÉCNICOS</h3>
                    
                    <!-- Search bar (High Priority) -->
                    <div class="mb-10 relative group">
                        <input x-model="search" 
                               class="w-full bg-white border-none shadow-sm py-4 px-6 text-sm font-bold placeholder:text-[#acadaf] focus:ring-2 focus:ring-[--zn-primary] rounded-sm transition-all" 
                               placeholder="OEM, VIN o Nombre..." type="text"/>
                        <div class="absolute right-4 top-1/2 -translate-y-1/2">
                            <span class="material-symbols-outlined text-[#888]">search</span>
                        </div>
                    </div>

                    <div class="space-y-8">
                        <!-- Category -->
                        <div class="space-y-3">
                            <label style="display: block; font-size: 10px; font-weight: 800; text-transform: uppercase; color: #5a5c5e;">Categoría de Vehículo</label>
                            <select x-model="category" class="w-full bg-white border-none text-sm font-bold focus:ring-2 focus:ring-[--zn-primary] py-3 px-4 shadow-sm rounded-sm cursor-pointer">
                                <option value="">Todas las Categorías</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Brand / Manufacturer -->
                        <div class="space-y-4">
                            <label style="display: block; font-size: 10px; font-weight: 800; text-transform: uppercase; color: #5a5c5e;">Fabricante / Marca</label>
                            <div class="space-y-3 max-h-60 overflow-y-auto pr-2 custom-scrollbar">
                                @foreach ($marcas as $m)
                                    <label class="flex items-center gap-3 group cursor-pointer">
                                        <input type="checkbox" value="{{ $m }}" x-model="marcasSeleccionadas" 
                                               class="w-4 h-4 rounded-none border-[#757779] bg-white text-[--zn-primary] focus:ring-[--zn-primary]">
                                        <span class="text-sm font-bold text-[#2d2f31] group-hover:text-[--zn-primary] transition-colors uppercase">{{ $m }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Price Range -->
                        <div class="space-y-3">
                            <label style="display: block; font-size: 10px; font-weight: 800; text-transform: uppercase; color: #5a5c5e;">Rango de Precio (USD)</label>
                            <div class="flex items-center gap-3">
                                <input x-model="minPrice" class="w-full bg-white border-none text-xs font-bold text-center py-2 shadow-sm rounded-sm" placeholder="Mín" type="number"/>
                                <span style="color: #757779;">/</span>
                                <input x-model="maxPrice" class="w-full bg-white border-none text-xs font-bold text-center py-2 shadow-sm rounded-sm" placeholder="Máx" type="number"/>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-auto pt-8 border-t border-[#dbdde0]">
                <button @click="resetFilters()" 
                        class="w-full bg-[#0c0e10] text-white text-[10px] font-bold py-4 uppercase tracking-[3px] hover:bg-[--zn-primary] hover:text-[#000] transition-all rounded-sm">
                    Limpiar Filtros
                </button>
            </div>
        </aside>

        <!-- Main Content Canvas -->
        <section class="flex-1 bg-[#f6f6f9] p-10">
            <!-- Contextual Header -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 mb-12">
                <div>
                    <span style="color: var(--zn-primary); font-weight: 900; font-size: 10px; text-transform: uppercase; tracking: 4px;">MAYOR DE REPUESTOS LA CIMA, C.A.</span>
                    <h1 style="font-size: 48px; font-weight: 900; color: #000; text-transform: uppercase; letter-spacing: -2px; line-height: 1; margin-top: 8px;">CATÁLOGO MAESTRO</h1>
                    <p style="font-size: 14px; color: #5a5c5e; font-weight: 600; margin-top: 8px;">
                        Mostrando <span x-text="filteredProducts.length" style="color: var(--zn-primary); font-weight: 900;"></span> 
                        componentes industriales en stock activo.
                    </p>
                </div>
                <div class="flex items-center gap-6">
                    <div style="display: flex; background: #e7e8eb; padding: 4px; border-radius: 4px;">
                        <button @click="viewMode = 'grid'" :class="viewMode === 'grid' ? 'bg-white shadow-sm' : 'text-[#888]'" style="padding: 8px; border: none; border-radius: 2px; cursor: pointer; transition: all 0.3s;">
                            <span class="material-symbols-outlined" style="font-size: 20px;">grid_view</span>
                        </button>
                        <button @click="viewMode = 'list'" :class="viewMode === 'list' ? 'bg-white shadow-sm' : 'text-[#888]'" style="padding: 8px; border: none; border-radius: 2px; cursor: pointer; transition: all 0.3s;">
                            <span class="material-symbols-outlined" style="font-size: 20px;">view_list</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Product Grid -->
            <div :class="viewMode === 'grid' ? 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6' : 'flex flex-col gap-4'">
                <template x-for="product in filteredProducts" :key="product.id">
                    <div class="group bg-white overflow-hidden flex flex-col transition-all hover:translate-y-[-4px] shadow-sm border border-[#e2e2e5] zn-card-industrial"
                         :style="viewMode === 'list' ? 'flex-direction: row; height: 180px;' : ''">
                        <div class="relative overflow-hidden bg-[#f0f0f3]" 
                             :style="viewMode === 'list' ? 'width: 200px; flex-shrink: 0;' : 'aspect-square'">
                            <template x-if="product.image">
                                <img :src="'/storage/' + product.image" :alt="product.name" 
                                     style="width: 100%; height: 100%; object-fit: contain; padding: 20px; transition: transform 0.7s;" 
                                     class="group-hover:scale-110">
                            </template>
                            <template x-if="!product.image">
                                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: #ccc;">
                                    <span class="material-symbols-outlined" style="font-size: 48px;">package_2</span>
                                </div>
                            </template>
                            <div class="absolute top-3 left-3 flex flex-col gap-2">
                                <span style="background: var(--zn-primary); color: #000; font-size: 8px; font-weight: 900; text-transform: uppercase; padding: 4px 8px; border-radius: 1px;">STOCK OK</span>
                            </div>
                        </div>

                        <div class="p-6 flex flex-col flex-1">
                            <div class="flex justify-between items-start mb-2">
                                <span style="font-size: 9px; font-weight: 900; color: var(--zn-primary); text-transform: uppercase; tracking: 1px;" x-text="'SKU: ' + (product.sku || 'N/A')"></span>
                                <span style="font-size: 8px; font-weight: 900; color: #5a5c5e; background: #e2e2e5; padding: 2px 6px; text-transform: uppercase;" x-text="product.category?.name || 'REPUESTO'"></span>
                            </div>
                            <h4 style="font-size: 16px; font-weight: 900; color: #000; text-transform: uppercase; letter-spacing: -0.5px; margin-bottom: 4px; line-height: 1.2; height: 38px; overflow: hidden;" 
                                x-text="product.name" class="group-hover:text-[--zn-primary] transition-colors"></h4>
                            <p style="font-size: 11px; color: #888; font-weight: 600;" x-text="product.attributes?.fabricante || 'CALIDAD QSP'"></p>
                            
                            <div class="mt-auto pt-6 border-t border-[#f0f0f3] flex flex-col gap-4">
                                <div class="flex items-baseline gap-2">
                                    <span style="font-size: 22px; font-weight: 900; color: #000;">$ <span x-text="formatPrice(product.price)"></span></span>
                                    <span style="font-size: 9px; font-weight: 800; color: #acadaf; text-transform: uppercase;">/ Unidad</span>
                                </div>
                                <div class="flex items-center gap-4">
                                    <a :href="'/productos/' + product.slug" class="flex-1 bg-[#0c0e10] text-white text-[10px] font-bold py-3 text-center uppercase tracking-widest hover:bg-[--zn-primary] hover:text-[#000] transition-all rounded-sm">
                                        Detalles
                                    </a>
                                    <button class="bg-[#e2e2e5] hover:bg-[--zn-primary] text-[#000] p-3 transition-all rounded-sm flex items-center justify-center">
                                        <span class="material-symbols-outlined" style="font-size: 18px;">add_shopping_cart</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Empty State -->
            <template x-if="filteredProducts.length === 0">
                <div style="text-align:center; padding:120px 40px; background: white; border-radius: 8px; border: 2px dashed #dbdde0; margin-top: 40px;">
                    <span class="material-symbols-outlined" style="font-size:64px; color:#dbdde0; margin-bottom:20px;">inventory_2</span>
                    <h2 style="font-size: 24px; font-weight: 900; color:#5a5c5e; text-transform: uppercase; letter-spacing: -1px;">Compatibilidad no encontrada</h2>
                    <p style="color:#888; font-weight: 600; margin-top: 8px;">Ajuste sus criterios de búsqueda o contacte con ingeniería LA CIMA.</p>
                </div>
            </template>

            <!-- Pagination (Legacy Blade) -->
            <div class="mt-16">
                {{ $products->links() }}
            </div>
        </section>
    </main>
</div>

<style>
    .zn-card-industrial {
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.3s ease;
    }
    .zn-card-industrial:hover {
        box-shadow: 0 20px 40px rgba(0,0,0,0.08);
    }
    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #dbdde0;
        border-radius: 10px;
    }
</style>

@push('scripts')
<script>
    function productFilter() {
        return {
            products: @json($products->items()),
            search: '',
            category: '',
            marcasSeleccionadas: [],
            minPrice: '',
            maxPrice: '',
            viewMode: 'grid',
            
            get filteredProducts() {
                return this.products.filter(p => {
                    const searchTerm = this.search.toLowerCase();
                    const searchMatch = !this.search || 
                        p.name.toLowerCase().includes(searchTerm) || 
                        (p.sku && p.sku.toLowerCase().includes(searchTerm)) ||
                        (p.description && p.description.toLowerCase().includes(searchTerm));
                    
                    const categoryMatch = !this.category || (p.category && p.category.name === this.category);
                    
                    const marcaMatch = this.marcasSeleccionadas.length === 0 || 
                        (p.attributes && this.marcasSeleccionadas.includes(p.attributes.marca));
                    
                    const price = parseFloat(p.price) || 0;
                    const minPriceMatch = !this.minPrice || price >= parseFloat(this.minPrice);
                    const maxPriceMatch = !this.maxPrice || price <= parseFloat(this.maxPrice);
                    
                    return searchMatch && categoryMatch && marcaMatch && minPriceMatch && maxPriceMatch;
                });
            },

            resetFilters() {
                this.search = '';
                this.category = '';
                this.marcasSeleccionadas = [];
                this.minPrice = '';
                this.maxPrice = '';
            },

            formatPrice(price) {
                if (!price) return '0.00';
                return parseFloat(price).toLocaleString('en-US', { 
                    minimumFractionDigits: 2, 
                    maximumFractionDigits: 2 
                });
            }
        }
    }
</script>
@endpush
@endsection
