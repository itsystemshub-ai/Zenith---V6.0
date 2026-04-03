@extends('layouts.erp')

@section('title', 'Productos')

@section('erp-content')
    <div class="space-y-6">
        <!-- Session Messages -->
        @if (session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                {{ session('error') }}
            </div>
        @endif
        @if (session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-qsp-black-800">Inventario - <span
                        class="text-qsp-green-600">Productos</span></h1>
                <p class="text-sm text-qsp-black-500 mt-0.5">Gestión completa de productos del catálogo</p>
            </div>
            <div class="flex items-center gap-3">
                <button onclick="openModal('importModal')"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium flex items-center gap-2 shadow-md">
                    <span class="material-symbols-outlined text-sm">upload_file</span>
                    Importar Excel
                </button>
                <button onclick="openModal('productModal')"
                    class="px-4 py-2 bg-qsp-green-400 text-white rounded-lg hover:bg-qsp-green-600 transition font-medium flex items-center gap-2 shadow-md">
                    <span class="material-symbols-outlined text-sm">add</span>
                    Nuevo Producto
                </button>
            </div>
        </div>

        <!-- KPI Grid -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-blue-600">package_2</span>
                    </div>
                    <h4 class="font-semibold text-qsp-black-800">Total Productos</h4>
                </div>
                <p class="text-3xl font-bold text-blue-600">{{ \App\Models\Product::count() }}</p>
                <p class="text-xs text-qsp-black-500 mt-1">Productos registrados</p>
            </div>

            <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-green-600">check_circle</span>
                    </div>
                    <h4 class="font-semibold text-qsp-black-800">Activos</h4>
                </div>
                <p class="text-3xl font-bold text-green-600">{{ \App\Models\Product::where('active', true)->count() }}</p>
                <p class="text-xs text-qsp-black-500 mt-1">Productos publicados</p>
            </div>

            <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-orange-600">warning</span>
                    </div>
                    <h4 class="font-semibold text-qsp-black-800">Stock Bajo</h4>
                </div>
                <p class="text-3xl font-bold text-orange-600">{{ \App\Models\Product::where('stock', '<=', 10)->count() }}
                </p>
                <p class="text-xs text-qsp-black-500 mt-1">Productos ≤ 10 unidades</p>
            </div>

            <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-red-600">cancel</span>
                    </div>
                    <h4 class="font-semibold text-qsp-black-800">Sin Stock</h4>
                </div>
                <p class="text-3xl font-bold text-red-600">{{ \App\Models\Product::where('stock', 0)->count() }}</p>
                <p class="text-xs text-qsp-black-500 mt-1">Productos agotados</p>
            </div>
        </div>

        <!-- Tabla de Productos -->
        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <!-- Barra de Herramientas Avanzada -->
            <div class="flex items-center justify-between mb-4 pb-4 border-b border-qsp-green-100">
                <div class="flex items-center gap-3">
                    <h3 class="text-lg font-bold text-qsp-black-800 flex items-center gap-2">
                        <span class="material-symbols-outlined text-qsp-green-600">inventory_2</span>
                        Listado Completo de Productos
                    </h3>
                    <span class="px-2 py-1 bg-qsp-green-100 text-qsp-green-700 text-xs font-semibold rounded-full"
                        id="productCount">
                        0 productos
                    </span>
                </div>

                <div class="flex items-center gap-2">
                    <!-- Bulk Actions -->
                    <div class="flex items-center gap-2" id="bulkActions" style="display: none;">
                        <span class="text-sm text-qsp-black-600" id="selectedCount">0 seleccionados</span>
                        <button onclick="deleteSelected()"
                            class="px-3 py-1.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition text-sm font-medium flex items-center gap-1">
                            <span class="material-symbols-outlined text-sm">delete</span>
                            Eliminar
                        </button>
                        <button onclick="exportSelected()"
                            class="px-3 py-1.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm font-medium flex items-center gap-1">
                            <span class="material-symbols-outlined text-sm">file_download</span>
                            Exportar
                        </button>
                    </div>

                    <!-- Filters -->
                    <select id="filterCategory" onchange="filterProducts()"
                        class="px-3 py-2 border border-qsp-green-200 rounded-lg text-sm focus:ring-2 focus:ring-qsp-green-500">
                        <option value="">Todas las categorías</option>
                        @foreach (\App\Models\Category::all() as $cat)
                            <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>

                    <select id="filterStock" onchange="filterProducts()"
                        class="px-3 py-2 border border-qsp-green-200 rounded-lg text-sm focus:ring-2 focus:ring-qsp-green-500">
                        <option value="">Todo el stock</option>
                        <option value="in_stock">Con stock</option>
                        <option value="low_stock">Stock bajo (≤10)</option>
                        <option value="out_stock">Sin stock</option>
                    </select>

                    <!-- Search -->
                    <div class="relative">
                        <span
                            class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-qsp-black-400 text-sm">search</span>
                        <input type="text" id="searchProduct" placeholder="Buscar producto..."
                            class="pl-10 pr-4 py-2 border border-qsp-green-200 rounded-lg text-sm focus:ring-2 focus:ring-qsp-green-500 focus:border-transparent w-64"
                            onkeyup="filterProducts()">
                    </div>

                    <!-- View Options -->
                    <button onclick="toggleView('grid')"
                        class="p-2 text-qsp-black-500 hover:text-qsp-green-600 hover:bg-qsp-green-100 rounded transition"
                        title="Vista de cuadrícula">
                        <span class="material-symbols-outlined">grid_view</span>
                    </button>
                    <button onclick="toggleView('list')"
                        class="p-2 text-qsp-green-600 hover:bg-qsp-green-100 rounded transition" title="Vista de lista">
                        <span class="material-symbols-outlined">view_list</span>
                    </button>
                </div>
            </div>

            <!-- Bulk Select All -->
            <div class="flex items-center gap-2 mb-3">
                <input type="checkbox" id="selectAll" onchange="toggleSelectAll()"
                    class="w-4 h-4 text-qsp-green-600 rounded focus:ring-qsp-green-500">
                <label for="selectAll" class="text-sm text-qsp-black-600 cursor-pointer">Seleccionar todos</label>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full" id="productsTable">
                    <thead>
                        <tr class="border-b-2 border-qsp-green-200 bg-qsp-green-50">
                            <th class="text-center py-3 px-2 text-sm font-bold text-qsp-black-700 w-10">
                                <input type="checkbox"
                                    class="bulk-checkbox-header w-4 h-4 text-qsp-green-600 rounded focus:ring-qsp-green-500"
                                    onchange="toggleSelectAll()" id="selectAllHeader">
                            </th>
                            <th class="text-left py-3 px-2 text-sm font-bold text-qsp-black-700">N°</th>
                            <th class="text-center py-3 px-2 text-sm font-bold text-qsp-black-700">FOTO</th>
                            <th class="text-left py-3 px-2 text-sm font-bold text-qsp-black-700">Código</th>
                            <th class="text-left py-3 px-2 text-sm font-bold text-qsp-black-700">Categoría</th>
                            <th class="text-left py-3 px-2 text-sm font-bold text-qsp-black-700">Fabricante</th>
                            <th class="text-left py-3 px-2 text-sm font-bold text-qsp-black-700">Marca</th>
                            <th class="text-left py-3 px-2 text-sm font-bold text-qsp-black-700">Material</th>
                            <th class="text-center py-3 px-2 text-sm font-bold text-qsp-black-700">Espesor</th>
                            <th class="text-left py-3 px-2 text-sm font-bold text-qsp-black-700">Descripción</th>
                            <th class="text-left py-3 px-2 text-sm font-bold text-qsp-black-700">Medidas</th>
                            <th class="text-right py-3 px-2 text-sm font-bold text-qsp-black-700">Precio</th>
                            <th class="text-center py-3 px-2 text-sm font-bold text-qsp-black-700">Stock</th>
                            <th class="text-center py-3 px-2 text-sm font-bold text-qsp-black-700">Incorporación</th>
                            <th class="text-center py-3 px-2 text-sm font-bold text-qsp-black-700">⋮</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            // Detectar SKUs duplicados
                            $allProducts = \App\Models\Product::with('category')->latest()->get();
                            $skuCounts = $allProducts
                                ->groupBy('sku')
                                ->map(function ($items) {
                                    return $items->count();
                                })
                                ->filter(function ($count) {
                                    return $count > 1;
                                });
                            $duplicateSkus = $skuCounts->keys()->toArray();
                        @endphp

                        @forelse($allProducts as $index => $producto)
                            @php
                                $isDuplicate = in_array($producto->sku, $duplicateSkus) && $producto->sku !== null;
                            @endphp
                            <tr class="border-b {{ $isDuplicate ? 'border-yellow-300 bg-yellow-50' : 'border-qsp-green-50' }} hover:bg-qsp-green-50 transition-colors"
                                data-product-id="{{ $producto->id }}" data-sku="{{ $producto->sku }}">
                                <td class="py-3 px-2 text-center">
                                    <input type="checkbox"
                                        class="bulk-checkbox w-4 h-4 text-qsp-green-600 rounded focus:ring-qsp-green-500"
                                        onchange="updateBulkCount()" data-id="{{ $producto->id }}">
                                </td>
                                <td class="py-3 px-2">
                                    <span class="text-sm font-semibold text-qsp-black-800">{{ $index + 1 }}</span>
                                </td>
                                <td class="py-3 px-2 text-center">
                                    @if ($producto->image)
                                        <img src="{{ asset('storage/' . $producto->image) }}"
                                            alt="{{ $producto->name }}"
                                            class="w-12 h-12 object-cover rounded-lg mx-auto">
                                    @else
                                        <div
                                            class="w-12 h-12 bg-qsp-green-100 rounded-lg flex items-center justify-center mx-auto">
                                            <span
                                                class="material-symbols-outlined text-qsp-green-600 text-sm">package</span>
                                        </div>
                                    @endif
                                </td>
                                <td class="py-3 px-2">
                                    <div class="flex items-center gap-2">
                                        <span
                                            class="text-sm font-mono text-qsp-black-800">{{ $producto->sku ?? 'N/A' }}</span>
                                        @if ($isDuplicate)
                                            <span class="material-symbols-outlined text-yellow-600 text-sm"
                                                title="Código duplicado">warning</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3 px-2">
                                    <span
                                        class="text-sm text-qsp-black-600">{{ $producto->category->name ?? 'General' }}</span>
                                </td>
                                <td class="py-3 px-2">
                                    <span
                                        class="text-sm text-qsp-black-600">{{ $producto->attributes['fabricante'] ?? 'N/A' }}</span>
                                </td>
                                <td class="py-3 px-2">
                                    <span
                                        class="text-sm text-qsp-black-600">{{ $producto->attributes['marca'] ?? 'N/A' }}</span>
                                </td>
                                <td class="py-3 px-2">
                                    <span
                                        class="text-sm text-qsp-black-600">{{ $producto->attributes['material'] ?? 'N/A' }}</span>
                                </td>
                                <td class="py-3 px-2 text-center">
                                    <span
                                        class="text-sm text-qsp-black-600">{{ $producto->attributes['espesor'] ?? 'N/A' }}</span>
                                </td>
                                <td class="py-3 px-2">
                                    <span
                                        class="text-sm text-qsp-black-600">{{ Str::limit($producto->description ?? 'Sin descripción', 50) }}</span>
                                </td>
                                <td class="py-3 px-2">
                                    <span
                                        class="text-sm text-qsp-black-600">{{ $producto->attributes['medidas'] ?? 'N/A' }}</span>
                                </td>
                                <td class="py-3 px-2 text-right">
                                    <span
                                        class="text-sm font-bold text-qsp-green-600">${{ number_format($producto->price ?? 0, 2) }}</span>
                                </td>
                                <td class="py-3 px-2 text-center">
                                    @if ($producto->stock == 0)
                                        <span
                                            class="px-2 py-1 bg-red-100 text-red-700 text-xs font-semibold rounded-full">0</span>
                                    @elseif($producto->stock <= 10)
                                        <span
                                            class="px-2 py-1 bg-orange-100 text-orange-700 text-xs font-semibold rounded-full">{{ $producto->stock }}</span>
                                    @else
                                        <span
                                            class="px-2 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">{{ $producto->stock }}</span>
                                    @endif
                                </td>
                                <td class="py-3 px-2 text-center">
                                    <span
                                        class="text-xs text-qsp-black-500">{{ $producto->created_at->format('d/m/Y') }}</span>
                                </td>
                                <td class="py-3 px-2 text-center">
                                    <div class="relative" x-data="{ open: false }">
                                        <button @click="open = !open" @click.away="open = false"
                                            class="p-2 text-qsp-black-500 hover:text-qsp-black-700 hover:bg-qsp-green-100 rounded transition">
                                            <span class="material-symbols-outlined">more_vert</span>
                                        </button>

                                        <div x-show="open" x-cloak
                                            class="absolute right-0 mt-1 w-48 bg-white rounded-lg shadow-lg border border-qsp-green-100 z-50">
                                            <div class="py-1">
                                                <a href="{{ route('admin.products.show', $producto->id) }}"
                                                    class="flex items-center gap-2 px-4 py-2 text-sm text-qsp-black-700 hover:bg-qsp-green-50 transition">
                                                    <span class="material-symbols-outlined text-sm">visibility</span>
                                                    Ver
                                                </a>
                                                <a href="{{ route('admin.products.edit', $producto->id) }}"
                                                    class="flex items-center gap-2 px-4 py-2 text-sm text-qsp-black-700 hover:bg-blue-50 transition">
                                                    <span class="material-symbols-outlined text-sm">edit</span>
                                                    Editar
                                                </a>
                                                <form action="{{ route('admin.products.destroy', $producto->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('¿Está seguro de eliminar este producto? Este acción no se puede deshacer.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition">
                                                        <span class="material-symbols-outlined text-sm">delete</span>
                                                        Eliminar
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="15" class="py-8 text-center text-qsp-black-500">
                                    <span class="material-symbols-outlined text-4xl mb-2">inventory_2</span>
                                    <p>No hay productos registrados</p>
                                    <button onclick="openModal('productModal')"
                                        class="mt-3 px-4 py-2 bg-qsp-green-400 text-white rounded-lg hover:bg-qsp-green-600 transition text-sm">
                                        Agregar primer producto
                                    </button>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Importar Excel -->
    <div id="importModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div
            class="bg-white rounded-2xl shadow-2xl w-full h-full max-w-[calc(100vw-2cm)] max-h-[calc(100vh-2cm)] overflow-y-auto">
            <div class="flex items-center justify-between p-6 border-b border-qsp-green-100 sticky top-0 bg-white">
                <h3 class="text-xl font-bold text-qsp-black-800 flex items-center gap-2">
                    <span class="material-symbols-outlined text-qsp-green-600">upload_file</span>
                    Importar Productos desde Excel/CSV
                </h3>
                <button onclick="closeModal('importModal')" class="text-qsp-black-400 hover:text-qsp-black-600">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <div class="p-6 space-y-4">
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <h4 class="font-semibold text-blue-800 mb-3">📋 Columnas del Archivo (10 columnas):
                    </h4>
                    <div
                        class="grid grid-cols-2 md:grid-cols-5 gap-2 text-xs text-blue-700 font-mono bg-white p-3 rounded border border-blue-100">
                        <div><strong>1:</strong> Código</div>
                        <div><strong>2:</strong> Categoría</div>
                        <div><strong>3:</strong> Fabricante</div>
                        <div><strong>4:</strong> Marca</div>
                        <div><strong>5:</strong> Material</div>
                        <div><strong>6:</strong> Espesor</div>
                        <div><strong>7:</strong> Descripción</div>
                        <div><strong>8:</strong> Medidas</div>
                        <div><strong>9:</strong> Precio</div>
                        <div><strong>10:</strong> Stock</div>
                    </div>
                    <p class="text-xs text-blue-600 mt-2">
                        ⚠️ <strong>Importante:</strong> El orden debe coincidir EXACTAMENTE con la tabla.
                        El campo Código (columna 1) es obligatorio. El nombre se genera automáticamente.
                    </p>
                </div>

                <form action="{{ route('admin.products.import') }}" method="POST" enctype="multipart/form-data"
                    class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-qsp-black-700 mb-1">Archivo Excel/CSV *</label>
                        <input type="file" name="excel_file" accept=".xlsx,.xls,.csv,.txt" required
                            class="w-full px-3 py-2 border border-qsp-green-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                        <p class="text-xs text-qsp-black-500 mt-1">Formatos aceptados: .xlsx, .xls, .csv, .txt | Máx: 100MB
                        </p>
                    </div>

                    <a href="{{ asset('plantillas/plantilla-productos.csv') }}" download
                        class="block text-center w-full px-4 py-3 bg-white border-2 border-dashed border-qsp-green-300 text-qsp-green-600 rounded-lg hover:bg-qsp-green-50 transition text-sm font-medium">
                        📥 Descargar Plantilla de Ejemplo (Excel/CSV)
                    </a>

                    <div class="bg-green-50 border border-green-200 rounded-lg p-3">
                        <p class="text-xs text-green-700">
                            💡 <strong>Consejo:</strong> Las categorías que no existan serán creadas automáticamente.
                            Todos los productos importados se activarán automáticamente.
                        </p>
                    </div>

                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                        <p class="text-xs text-yellow-700">
                            📢 <strong>Notificación:</strong> Todos los administradores recibirán una notificación
                            cuando se complete la importación.
                        </p>
                    </div>

                    <div class="flex gap-3 pt-4">
                        <button type="button" onclick="closeModal('importModal')"
                            class="flex-1 px-4 py-2 border border-qsp-green-200 text-qsp-black-700 rounded-lg hover:bg-qsp-green-50 transition text-sm font-medium">
                            Cancelar
                        </button>
                        <button type="submit"
                            class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm font-medium">
                            <span class="material-symbols-outlined text-sm align-middle mr-1">upload</span>
                            Importar Productos
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Lista de Precios -->
    <div id="priceListModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl mx-4 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between p-6 border-b border-qsp-green-100 sticky top-0 bg-white">
                <h3 class="text-xl font-bold text-qsp-black-800 flex items-center gap-2">
                    <span class="material-symbols-outlined text-qsp-green-600">attach_money</span>
                    Lista de Precios
                </h3>
                <button onclick="closeModal('priceListModal')" class="text-qsp-black-400 hover:text-qsp-black-600">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <div class="p-6">
                <!-- Filtros -->
                <div class="flex gap-3 mb-4">
                    <div class="flex-1">
                        <input type="text" id="searchPrice" placeholder="Buscar producto..."
                            class="w-full px-3 py-2 border border-qsp-green-200 rounded-lg text-sm focus:ring-2 focus:ring-qsp-green-500"
                            onkeyup="filterPriceList()">
                    </div>
                    <select id="filterCategory" onchange="filterPriceList()"
                        class="px-3 py-2 border border-qsp-green-200 rounded-lg text-sm focus:ring-2 focus:ring-qsp-green-500">
                        <option value="">Todas las categorías</option>
                        @foreach (\App\Models\Category::all() as $cat)
                            <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    <button onclick="exportPriceList()"
                        class="px-4 py-2 bg-qsp-green-400 text-white rounded-lg hover:bg-qsp-green-600 transition text-sm font-medium flex items-center gap-1">
                        <span class="material-symbols-outlined text-sm">file_download</span>
                        Exportar
                    </button>
                </div>

                <!-- Tabla de Precios -->
                <div class="overflow-x-auto">
                    <table class="w-full" id="priceListTable">
                        <thead class="bg-qsp-green-50">
                            <tr>
                                <th class="text-left py-3 px-3 text-sm font-bold text-qsp-black-700">Código</th>
                                <th class="text-left py-3 px-3 text-sm font-bold text-qsp-black-700">Producto</th>
                                <th class="text-left py-3 px-3 text-sm font-bold text-qsp-black-700">Categoría</th>
                                <th class="text-center py-3 px-3 text-sm font-bold text-qsp-black-700">Stock</th>
                                <th class="text-right py-3 px-3 text-sm font-bold text-qsp-black-700">Precio</th>
                                <th class="text-right py-3 px-3 text-sm font-bold text-qsp-black-700">Mayor</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(\App\Models\Product::with('category')->latest()->get() as $product)
                                <tr class="border-b border-qsp-green-50 hover:bg-qsp-green-50 transition-colors">
                                    <td class="py-3 px-3">
                                        <span
                                            class="text-sm font-mono text-qsp-black-800">{{ $product->sku ?? 'N/A' }}</span>
                                    </td>
                                    <td class="py-3 px-3">
                                        <div class="flex items-center gap-2">
                                            @if ($product->image)
                                                <img src="{{ asset('storage/' . $product->image) }}"
                                                    alt="{{ $product->name }}" class="w-10 h-10 object-cover rounded">
                                            @endif
                                            <div>
                                                <p class="text-sm font-semibold text-qsp-black-800">{{ $product->name }}
                                                </p>
                                                @if ($product->stock <= 10 && $product->stock > 0)
                                                    <p class="text-xs text-orange-600">⚠️ Stock bajo</p>
                                                @elseif($product->stock <= 0)
                                                    <p class="text-xs text-red-600">✕ Agotado</p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-3">
                                        <span
                                            class="text-sm text-qsp-black-600">{{ $product->category->name ?? 'General' }}</span>
                                    </td>
                                    <td class="py-3 px-3 text-center">
                                        @if ($product->stock <= 0)
                                            <span
                                                class="px-2 py-1 bg-red-100 text-red-700 text-xs font-semibold rounded-full">0</span>
                                        @elseif($product->stock <= 10)
                                            <span
                                                class="px-2 py-1 bg-orange-100 text-orange-700 text-xs font-semibold rounded-full">{{ $product->stock }}</span>
                                        @else
                                            <span
                                                class="px-2 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">{{ $product->stock }}</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-3 text-right">
                                        <span
                                            class="text-sm font-bold text-qsp-green-600">${{ number_format($product->price ?? 0, 2) }}</span>
                                    </td>
                                    <td class="py-3 px-3 text-right">
                                        <span
                                            class="text-sm font-bold text-blue-600">${{ number_format(($product->price ?? 0) * 0.9, 2) }}</span>
                                        <p class="text-xs text-qsp-black-500">10+ unidades</p>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-qsp-black-500">
                                        <span class="material-symbols-outlined text-4xl mb-2">attach_money</span>
                                        <p>No hay productos en el catálogo</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Nuevo Producto -->
    <div id="productModal"
        class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center overflow-y-auto py-8">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl mx-4 my-auto">
            <div class="flex items-center justify-between p-6 border-b border-qsp-green-100">
                <h3 class="text-xl font-bold text-qsp-black-800 flex items-center gap-2">
                    <span class="material-symbols-outlined text-qsp-green-600">add</span>
                    Nuevo Producto
                </h3>
                <button onclick="closeModal('productModal')" class="text-qsp-black-400 hover:text-qsp-black-600">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data"
                class="p-6 space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-qsp-black-700 mb-1">Nombre *</label>
                        <input type="text" name="name" required
                            class="w-full px-3 py-2 border border-qsp-green-200 rounded-lg text-sm focus:ring-2 focus:ring-qsp-green-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-qsp-black-700 mb-1">Código (SKU)</label>
                        <input type="text" name="sku"
                            class="w-full px-3 py-2 border border-qsp-green-200 rounded-lg text-sm focus:ring-2 focus:ring-qsp-green-500">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-qsp-black-700 mb-1">Categoría</label>
                        <select name="category_id"
                            class="w-full px-3 py-2 border border-qsp-green-200 rounded-lg text-sm focus:ring-2 focus:ring-qsp-green-500">
                            <option value="">Seleccionar categoría</option>
                            @foreach (\App\Models\Category::all() as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-qsp-black-700 mb-1">Precio *</label>
                        <input type="number" step="0.01" name="price" required
                            class="w-full px-3 py-2 border border-qsp-green-200 rounded-lg text-sm focus:ring-2 focus:ring-qsp-green-500">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-qsp-black-700 mb-1">Stock Inicial</label>
                        <input type="number" name="stock" value="0"
                            class="w-full px-3 py-2 border border-qsp-green-200 rounded-lg text-sm focus:ring-2 focus:ring-qsp-green-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-qsp-black-700 mb-1">Foto</label>
                        <input type="file" name="image" accept="image/*"
                            class="w-full px-3 py-2 border border-qsp-green-200 rounded-lg text-sm focus:ring-2 focus:ring-qsp-green-500">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-qsp-black-700 mb-1">Descripción</label>
                    <textarea name="description" rows="3"
                        class="w-full px-3 py-2 border border-qsp-green-200 rounded-lg text-sm focus:ring-2 focus:ring-qsp-green-500"></textarea>
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeModal('productModal')"
                        class="flex-1 px-4 py-2 border border-qsp-green-200 text-qsp-black-700 rounded-lg hover:bg-qsp-green-50 transition text-sm font-medium">
                        Cancelar
                    </button>
                    <button type="submit"
                        class="flex-1 px-4 py-2 bg-qsp-green-400 text-white rounded-lg hover:bg-qsp-green-600 transition text-sm font-medium">
                        Guardar Producto
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Función segura para abrir modales
        function openModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.remove('hidden');
            } else {
                console.error('Modal no encontrado:', modalId);
            }
        }

        // Función segura para cerrar modales
        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.add('hidden');
            }
        }

        // Filtrar productos
        function filterProducts() {
            const input = document.getElementById('searchProduct');
            const categoryFilter = document.getElementById('filterCategory');
            const stockFilter = document.getElementById('filterStock');
            const filter = input.value.toUpperCase();
            const category = categoryFilter.value.toUpperCase();
            const stock = stockFilter.value;
            const table = document.getElementById('productsTable');
            const tr = table.getElementsByTagName('tr');

            for (let i = 1; i < tr.length; i++) {
                let showRow = true;
                const tds = tr[i].getElementsByTagName('td');

                // Filtrar por búsqueda
                if (filter) {
                    let found = false;
                    for (let j = 0; j < tds.length; j++) {
                        if (tds[j]) {
                            const txtValue = tds[j].textContent || tds[j].innerText;
                            if (txtValue.toUpperCase().indexOf(filter) > -1) {
                                found = true;
                                break;
                            }
                        }
                    }
                    if (!found) showRow = false;
                }

                // Filtrar por categoría
                if (category && showRow) {
                    const categoryTd = tds[4]; // Columna categoría (índice 4 con checkbox)
                    if (categoryTd) {
                        const txtValue = categoryTd.textContent || categoryTd.innerText;
                        if (txtValue.toUpperCase().indexOf(category) === -1) {
                            showRow = false;
                        }
                    }
                }

                // Filtrar por stock
                if (stock && showRow) {
                    const stockTd = tds[12]; // Columna stock
                    if (stockTd) {
                        const stockText = stockTd.textContent.trim();
                        const stockNum = parseInt(stockText);

                        if (stock === 'in_stock' && stockNum <= 0) {
                            showRow = false;
                        } else if (stock === 'low_stock' && (stockNum <= 0 || stockNum > 10)) {
                            showRow = false;
                        } else if (stock === 'out_stock' && stockNum > 0) {
                            showRow = false;
                        }
                    }
                }

                tr[i].style.display = showRow ? '' : 'none';
            }
        }

        // Filtrar lista de precios
        function filterPriceList() {
            const searchInput = document.getElementById('searchPrice');
            const categoryFilter = document.getElementById('filterCategory');
            const filter = searchInput.value.toUpperCase();
            const category = categoryFilter.value.toUpperCase();
            const table = document.getElementById('priceListTable');
            const tr = table.getElementsByTagName('tr');

            for (let i = 1; i < tr.length; i++) {
                let showRow = true;
                const tds = tr[i].getElementsByTagName('td');

                // Filtrar por búsqueda
                if (filter) {
                    let found = false;
                    for (let j = 0; j < tds.length; j++) {
                        if (tds[j]) {
                            const txtValue = tds[j].textContent || tds[j].innerText;
                            if (txtValue.toUpperCase().indexOf(filter) > -1) {
                                found = true;
                                break;
                            }
                        }
                    }
                    if (!found) showRow = false;
                }

                // Filtrar por categoría
                if (category && showRow) {
                    const categoryTd = tds[2]; // Columna categoría
                    if (categoryTd) {
                        const txtValue = categoryTd.textContent || categoryTd.innerText;
                        if (txtValue.toUpperCase().indexOf(category) === -1) {
                            showRow = false;
                        }
                    }
                }

                tr[i].style.display = showRow ? '' : 'none';
            }
        }

        // Exportar lista de precios
        function exportPriceList() {
            const table = document.getElementById('priceListTable');
            let csv = [];

            // Headers
            const headers = ['Código', 'Producto', 'Categoría', 'Stock', 'Precio', 'Precio Mayor'];
            csv.push(headers.join(','));

            // Rows
            const rows = table.querySelectorAll('tbody tr');
            rows.forEach(row => {
                if (row.style.display !== 'none') {
                    const tds = row.getElementsByTagName('td');
                    const rowData = [];
                    for (let i = 0; i < tds.length; i++) {
                        let text = tds[i].textContent.trim().replace(/,/g, '');
                        // Remover símbolos de $ y texto adicional
                        text = text.replace('$', '').replace('10+ unidades', '').trim();
                        rowData.push(text);
                    }
                    csv.push(rowData.join(','));
                }
            });

            // Descargar CSV
            const csvContent = csv.join('\n');
            const blob = new Blob([csvContent], {
                type: 'text/csv;charset=utf-8;'
            });
            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = 'lista-precios-' + new Date().toISOString().split('T')[0] + '.csv';
            link.click();
        }

        // ========================================
        // FUNCIONES AVANZADAS
        // ========================================

        // Toggle Select All
        function toggleSelectAll() {
            const headerCheckbox = document.getElementById('selectAllHeader');
            const checkboxes = document.querySelectorAll('.bulk-checkbox');
            checkboxes.forEach(cb => {
                cb.checked = headerCheckbox.checked;
            });
            updateBulkCount();
        }

        // Update Bulk Count
        function updateBulkCount() {
            const checkboxes = document.querySelectorAll('.bulk-checkbox:checked');
            const count = checkboxes.length;
            const bulkActions = document.getElementById('bulkActions');
            const selectedCount = document.getElementById('selectedCount');
            const productCount = document.getElementById('productCount');

            // Update product count
            const allProducts = document.querySelectorAll('.bulk-checkbox');
            if (productCount) {
                productCount.textContent = allProducts.length + ' productos';
            }

            // Show/hide bulk actions
            if (count > 0) {
                bulkActions.style.display = 'flex';
                selectedCount.textContent = count + ' seleccionad' + (count === 1 ? 'o' : 'os');
            } else {
                bulkActions.style.display = 'none';
            }

            // Update header checkbox
            const headerCheckbox = document.getElementById('selectAllHeader');
            headerCheckbox.checked = count === allProducts.length;
        }

        // Delete Selected Products
        function deleteSelected() {
            const checkboxes = document.querySelectorAll('.bulk-checkbox:checked');
            if (checkboxes.length === 0) {
                alert('Selecciona al menos un producto');
                return;
            }

            if (confirm('¿Estás seguro de eliminar ' + checkboxes.length +
                    ' producto(s)? Esta acción no se puede deshacer.')) {
                const ids = Array.from(checkboxes).map(cb => cb.dataset.id);

                // Crear formulario dinámico para eliminar
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route('admin.products.bulk-destroy') }}';

                // Agregar tokens CSRF
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = '{{ csrf_token() }}';
                form.appendChild(csrfInput);

                // Agregar método DELETE
                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';
                form.appendChild(methodInput);

                // Agregar IDs
                ids.forEach(id => {
                    const idInput = document.createElement('input');
                    idInput.type = 'hidden';
                    idInput.name = 'ids[]';
                    idInput.value = id;
                    form.appendChild(idInput);
                });

                document.body.appendChild(form);
                form.submit();
            }
        }

        // Export Selected Products
        function exportSelected() {
            const checkboxes = document.querySelectorAll('.bulk-checkbox:checked');
            if (checkboxes.length === 0) {
                alert('Selecciona al menos un producto');
                return;
            }

            const ids = Array.from(checkboxes).map(cb => cb.dataset.id);
            // Aquí iría la llamada AJAX para exportar
            console.log('Exportar productos:', ids);
            alert('Función de exportación múltiple - Implementar con AJAX');
        }

        // Toggle View (Grid/List)
        function toggleView(view) {
            const table = document.getElementById('productsTable');
            if (view === 'grid') {
                // Implementar vista de cuadrícula
                alert('Vista de cuadrícula - En implementación');
            } else {
                // Vista de lista (tabla normal)
                table.style.display = 'table';
            }
        }

        // Quick Edit Product
        function quickEdit(productId) {
            console.log('Edición rápida:', productId);
            // Abrir modal de edición rápida
        }

        // Toggle Product Status
        function toggleStatus(productId, element) {
            const isActive = element.checked;
            console.log('Producto ' + productId + ' activo:', isActive);
            // Aquí iría la llamada AJAX para actualizar estado
        }

        // Duplicate Product
        function duplicateProduct(productId) {
            console.log('Duplicar producto:', productId);
            if (confirm('¿Duplicar este producto?')) {
                // Aquí iría la llamada AJAX para duplicar
                alert('Función de duplicar - Implementar con AJAX');
            }
        }

        // Adjust Stock
        function adjustStock(productId) {
            console.log('Ajustar stock:', productId);
            // Abrir modal de ajuste de stock
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateBulkCount();
        });
    </script>
@endsection
