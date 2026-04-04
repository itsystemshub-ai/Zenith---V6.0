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

            @php
                $allProducts = \App\Models\Product::with('category')->latest()->get();
                $totalProducts = $allProducts->count();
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

            <div class="flex items-center gap-3">
                <button type="button" onclick="document.getElementById('importModal').classList.remove('hidden')"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium flex items-center gap-2 shadow-md">
                    <span class="material-symbols-outlined text-sm">upload_file</span>
                    Importar Excel
                </button>
                <form action="{{ route('admin.products.truncate') }}" method="POST"
                    onsubmit="return confirm('⚠️ ¿ESTÁ SEGURO DE ELIMINAR TODOS LOS PRODUCTOS? Esta acción no se puede deshacer y eliminará permanentemente todos los productos del catálogo.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" title="Borrar todos los productos"
                        class="p-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition shadow-md">
                        <span class="material-symbols-outlined">delete_forever</span>
                    </button>
                </form>
                <button onclick="openModal('productModal')"
                    class="px-4 py-2 bg-qsp-green-400 text-white rounded-lg hover:bg-qsp-green-600 transition font-medium flex items-center gap-2 shadow-md">
                    <span class="material-symbols-outlined text-sm">add</span>
                    Nuevo Producto
                </button>
            </div>
        </div>

        <!-- KPI Grid -->
        <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
            <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-blue-600">package_2</span>
                    </div>
                    <h4 class="font-semibold text-qsp-black-800">Total Productos</h4>
                </div>
                <p class="text-3xl font-bold text-blue-600">{{ $totalProducts }}</p>
                <p class="text-xs text-qsp-black-500 mt-1">Productos registrados</p>
            </div>

            <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-green-600">check_circle</span>
                    </div>
                    <h4 class="font-semibold text-qsp-black-800">Activos</h4>
                </div>
                <p class="text-3xl font-bold text-green-600">{{ $allProducts->where('active', true)->count() }}</p>
                <p class="text-xs text-qsp-black-500 mt-1">Productos publicados</p>
            </div>

            <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-orange-600">warning</span>
                    </div>
                    <h4 class="font-semibold text-qsp-black-800">Stock Bajo</h4>
                </div>
                <p class="text-3xl font-bold text-orange-600">{{ $allProducts->where('stock', '<=', 10)->count() }}</p>
                <p class="text-xs text-qsp-black-500 mt-1">Productos ≤ 10 unidades</p>
            </div>

            <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-red-600">cancel</span>
                    </div>
                    <h4 class="font-semibold text-qsp-black-800">Sin Stock</h4>
                </div>
                <p class="text-3xl font-bold text-red-600">{{ $allProducts->where('stock', 0)->count() }}</p>
                <p class="text-xs text-qsp-black-500 mt-1">Productos agotados</p>
            </div>

            @if (count($duplicateSkus) > 0)
                <div onclick="document.getElementById('duplicatesModal').classList.remove('hidden')"
                    class="bg-yellow-50 rounded-xl shadow-md border border-yellow-200 p-6 cursor-pointer hover:bg-yellow-100 transition">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 bg-yellow-200 rounded-lg flex items-center justify-center">
                            <span class="material-symbols-outlined text-yellow-700">warning</span>
                        </div>
                        <h4 class="font-semibold text-yellow-800">Duplicados</h4>
                    </div>
                    <p class="text-3xl font-bold text-yellow-700">{{ count($duplicateSkus) }}</p>
                    <p class="text-xs text-yellow-600 mt-1">Códigos duplicados · Click para ver</p>
                </div>
            @else
                <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                            <span class="material-symbols-outlined text-gray-400">check_circle</span>
                        </div>
                        <h4 class="font-semibold text-gray-500">Sin Duplicados</h4>
                    </div>
                    <p class="text-3xl font-bold text-gray-400">0</p>
                    <p class="text-xs text-gray-400 mt-1">Códigos únicos</p>
                </div>
            @endif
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
            <div class="table-responsive">
                <table class="table table-sm table-striped table-hover align-middle mb-0" id="productsTable"
                    style="font-size: 0.75rem;">
                    <thead class="table-success">
                        <tr>
                            <th class="text-center py-1 px-1" style="width: 30px;">
                                <input type="checkbox" class="form-check-input m-0" onchange="toggleSelectAll()"
                                    id="selectAllHeader">
                            </th>
                            <th class="text-center py-1 px-1" style="width: 35px;">N°</th>
                            <th class="text-center py-1 px-1" style="width: 45px;">FOTO</th>
                            <th class="py-1 px-2" style="min-width: 70px; max-width: 90px;">Código</th>
                            <th class="py-1 px-2" style="max-width: 100px;">Categoría</th>
                            <th class="py-1 px-2" style="max-width: 90px;">Fabricante</th>
                            <th class="py-1 px-2" style="max-width: 80px;">Marca</th>
                            <th class="py-1 px-2" style="max-width: 80px;">Material</th>
                            <th class="text-center py-1 px-2" style="max-width: 60px;">Espesor</th>
                            <th class="py-1 px-2" style="min-width: 120px; max-width: 200px;">Descripción</th>
                            <th class="py-1 px-2" style="max-width: 100px;">Medidas</th>
                            <th class="text-end py-1 px-2" style="max-width: 70px;">Precio</th>
                            <th class="text-center py-1 px-2" style="max-width: 50px;">Stock</th>
                            <th class="text-center py-1 px-2" style="max-width: 80px;">Incorporación</th>
                            <th class="text-center py-1 px-1" style="width: 35px;">⋮</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($allProducts as $index => $producto)
                            @php
                                $isDuplicate = in_array($producto->sku, $duplicateSkus) && $producto->sku !== null;
                            @endphp
                            <tr class="{{ $isDuplicate ? 'table-warning' : '' }}" data-product-id="{{ $producto->id }}"
                                data-sku="{{ $producto->sku }}">
                                <td class="py-1 px-1 text-center">
                                    <input type="checkbox" class="form-check-input m-0 bulk-checkbox"
                                        onchange="updateBulkCount()" data-id="{{ $producto->id }}">
                                </td>
                                <td class="py-1 px-1 text-center fw-semibold">{{ $index + 1 }}</td>
                                <td class="py-1 px-1 text-center">
                                    @if ($producto->image)
                                        <img src="{{ asset('storage/' . $producto->image) }}"
                                            alt="{{ $producto->name }}" class="rounded"
                                            style="width: 32px; height: 32px; object-fit: cover;">
                                    @else
                                        <div class="bg-success-subtle rounded d-flex align-items-center justify-content-center mx-auto"
                                            style="width: 32px; height: 32px;">
                                            <i class="bi bi-box-seam text-success"></i>
                                        </div>
                                    @endif
                                </td>
                                <td class="py-1 px-2">
                                    <div class="d-flex align-items-center gap-1">
                                        <code class="text-dark"
                                            style="font-size: 0.7rem;">{{ $producto->sku ?? 'N/A' }}</code>
                                        @if ($isDuplicate)
                                            <i class="bi bi-exclamation-triangle-fill text-warning"
                                                title="Código duplicado" style="font-size: 0.7rem;"></i>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-1 px-2 text-truncate" title="{{ $producto->category->name ?? 'General' }}">
                                    {{ $producto->category->name ?? 'General' }}
                                </td>
                                <td class="py-1 px-2 text-truncate"
                                    title="{{ $producto->attributes['fabricante'] ?? 'N/A' }}">
                                    {{ $producto->attributes['fabricante'] ?? 'N/A' }}
                                </td>
                                <td class="py-1 px-2 text-truncate"
                                    title="{{ $producto->attributes['marca'] ?? 'N/A' }}">
                                    {{ $producto->attributes['marca'] ?? 'N/A' }}
                                </td>
                                <td class="py-1 px-2 text-truncate"
                                    title="{{ $producto->attributes['material'] ?? 'N/A' }}">
                                    {{ $producto->attributes['material'] ?? 'N/A' }}
                                </td>
                                <td class="py-1 px-2 text-center">{{ $producto->attributes['espesor'] ?? 'N/A' }}</td>
                                <td class="py-1 px-2 text-truncate"
                                    title="{{ $producto->description ?? 'Sin descripción' }}">
                                    {{ $producto->description ?? 'Sin descripción' }}
                                </td>
                                <td class="py-1 px-2 text-truncate"
                                    title="{{ $producto->attributes['medidas'] ?? 'N/A' }}">
                                    {{ $producto->attributes['medidas'] ?? 'N/A' }}
                                </td>
                                <td class="py-1 px-2 text-end">
                                    <span class="text-success fw-bold" style="font-size: 0.75rem;">
                                        ${{ number_format($producto->price ?? 0, 2) }}
                                    </span>
                                </td>
                                <td class="py-1 px-2 text-center">
                                    @if ($producto->stock == 0)
                                        <span class="badge bg-danger-subtle text-danger"
                                            style="font-size: 0.65rem;">0</span>
                                    @elseif($producto->stock <= 10)
                                        <span class="badge bg-warning-subtle text-warning"
                                            style="font-size: 0.65rem;">{{ $producto->stock }}</span>
                                    @else
                                        <span class="badge bg-success-subtle text-success"
                                            style="font-size: 0.65rem;">{{ $producto->stock }}</span>
                                    @endif
                                </td>
                                <td class="py-1 px-2 text-center" style="font-size: 0.7rem;">
                                    {{ $producto->created_at->format('d/m/Y') }}
                                </td>
                                <td class="py-1 px-1 text-center">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-link text-dark p-0" type="button"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end" style="font-size: 0.75rem;">
                                            <li>
                                                <a class="dropdown-item"
                                                    href="{{ route('admin.products.show', $producto->id) }}">
                                                    <i class="bi bi-eye me-1"></i> Ver
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item"
                                                    href="{{ route('admin.products.edit', $producto->id) }}">
                                                    <i class="bi bi-pencil me-1"></i> Editar
                                                </a>
                                            </li>
                                            <li>
                                                <hr class="dropdown-divider">
                                            </li>
                                            <li>
                                                <form action="{{ route('admin.products.destroy', $producto->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('¿Está seguro de eliminar este producto?');">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger">
                                                        <i class="bi bi-trash me-1"></i> Eliminar
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="15" class="py-4 text-center text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                    No hay productos registrados
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Contador -->
            <div class="flex items-center justify-between mt-4 pt-4 border-t border-qsp-green-100">
                <div class="text-sm text-qsp-black-500">
                    Mostrando {{ $totalProducts }} productos
                </div>
                <div class="text-sm text-qsp-black-500">
                    @if (count($duplicateSkus) > 0)
                        <span class="text-yellow-600 font-semibold">{{ count($duplicateSkus) }} códigos duplicados
                            detectados</span>
                    @else
                        <span class="text-green-600">✓ Sin duplicados</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Duplicados -->
    <div id="duplicatesModal"
        class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl max-h-[85vh] overflow-hidden flex flex-col">
            <div class="flex items-center justify-between p-5 border-b border-yellow-200 bg-yellow-50 flex-shrink-0">
                <h3 class="text-lg font-bold text-yellow-800 flex items-center gap-2">
                    <span class="material-symbols-outlined text-yellow-600">warning</span>
                    Códigos Duplicados ({{ count($duplicateSkus) }})
                </h3>
                <button onclick="document.getElementById('duplicatesModal').classList.add('hidden')"
                    class="text-yellow-600 hover:text-yellow-800">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <div class="overflow-y-auto flex-1 p-5">
                <div class="space-y-4">
                    @foreach ($duplicateSkus as $dupSku)
                        @php
                            $dupProducts = $allProducts->where('sku', $dupSku);
                        @endphp
                        <div class="border border-yellow-300 rounded-xl overflow-hidden">
                            <div
                                class="bg-yellow-50 px-4 py-2 border-b border-yellow-200 flex items-center justify-between">
                                <span class="font-mono font-bold text-yellow-800">{{ $dupSku }}</span>
                                <span class="text-xs text-yellow-600">{{ $dupProducts->count() }} registros
                                    duplicados</span>
                            </div>
                            <div class="divide-y divide-yellow-100">
                                @foreach ($dupProducts as $dupProduct)
                                    <div class="flex items-center gap-4 px-4 py-3 hover:bg-yellow-50 transition">
                                        <div
                                            class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                            @if ($dupProduct->image)
                                                <img src="{{ asset('storage/' . $dupProduct->image) }}"
                                                    class="w-8 h-8 object-cover rounded">
                                            @else
                                                <span
                                                    class="material-symbols-outlined text-yellow-600 text-sm">package</span>
                                            @endif
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-qsp-black-800 truncate">
                                                {{ $dupProduct->name }}</p>
                                            <p class="text-xs text-qsp-black-500">
                                                {{ $dupProduct->category->name ?? 'General' }} ·
                                                {{ $dupProduct->attributes['marca'] ?? 'N/A' }}</p>
                                        </div>
                                        <span
                                            class="text-xs text-qsp-black-500 flex-shrink-0">{{ $dupProduct->created_at->format('d/m/Y') }}</span>
                                        <div class="flex items-center gap-1 flex-shrink-0">
                                            <a href="{{ route('admin.products.edit', $dupProduct->id) }}"
                                                class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition"
                                                title="Editar">
                                                <span class="material-symbols-outlined text-sm">edit</span>
                                            </a>
                                            <form action="{{ route('admin.products.destroy', $dupProduct->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('¿Eliminar este producto duplicado?');">
                                                @csrf @method('DELETE')
                                                <button type="submit"
                                                    class="p-1.5 text-red-600 hover:bg-red-50 rounded-lg transition"
                                                    title="Eliminar">
                                                    <span class="material-symbols-outlined text-sm">delete</span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Importar Excel -->
    <div id="importModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md">
            <div class="flex items-center justify-between p-5 border-b border-qsp-green-100">
                <h3 class="text-lg font-bold text-qsp-black-800 flex items-center gap-2">
                    <span class="material-symbols-outlined text-qsp-green-600">upload_file</span>
                    Importar Productos
                </h3>
                <button type="button" onclick="document.getElementById('importModal').classList.add('hidden')"
                    class="text-qsp-black-400 hover:text-qsp-black-600">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <div class="p-5">
                <form id="importForm" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-qsp-black-700 mb-2">Seleccionar Archivo</label>
                        <input type="file" name="excel_file" id="excelFile" accept=".xlsx,.xls,.csv,.txt" required
                            class="w-full px-3 py-2.5 border border-qsp-green-200 rounded-lg text-sm focus:ring-2 focus:ring-qsp-green-500 focus:border-transparent file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:bg-qsp-green-50 file:text-qsp-green-700 file:font-medium file:cursor-pointer file:hover:bg-qsp-green-100">
                        <p class="text-xs text-qsp-black-500 mt-2">Formatos: .xlsx, .xls, .csv, .txt | Máx: 100MB</p>
                    </div>

                    <div class="flex items-start gap-2 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                        <span class="material-symbols-outlined text-blue-600 text-sm mt-0.5">info</span>
                        <p class="text-xs text-blue-700">
                            <strong>Columnas requeridas:</strong> Código, Categoría, Fabricante, Marca, Material,
                            Espesor,
                            Descripción, Medidas, Precio, Stock
                        </p>
                    </div>

                    <div class="flex gap-3 pt-2">
                        <button type="button" onclick="document.getElementById('importModal').classList.add('hidden')"
                            class="flex-1 px-4 py-2.5 border border-qsp-green-200 text-qsp-black-700 rounded-lg hover:bg-qsp-green-50 transition text-sm font-medium">
                            Cancelar
                        </button>
                        <button type="button" onclick="startImport()" id="importBtn"
                            class="flex-1 px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm font-medium flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-sm">upload</span>
                            Importar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Progreso de Importación -->
    <div id="importProgressModal"
        class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6 text-center">
            <div class="mb-4">
                <span class="material-symbols-outlined text-5xl text-blue-600 animate-spin">sync</span>
            </div>
            <h3 class="text-xl font-bold text-qsp-black-800 mb-2">Importando Productos</h3>
            <p class="text-sm text-qsp-black-500 mb-6" id="importStatusText">Procesando archivo...</p>

            <div class="mb-4">
                <div class="flex justify-between text-sm text-qsp-black-600 mb-2">
                    <span id="importedCount">0</span>
                    <span id="totalCount">0</span>
                </div>
                <div class="w-full bg-qsp-green-100 rounded-full h-4 overflow-hidden">
                    <div id="importProgressBar" class="bg-blue-600 h-4 rounded-full transition-all duration-300"
                        style="width: 0%"></div>
                </div>
                <p class="text-sm font-semibold text-qsp-black-700 mt-2" id="importPercentage">0%</p>
            </div>

            <p class="text-xs text-qsp-black-500" id="importDetail">Por favor no cierre esta ventana...</p>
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
                                                <p class="text-sm font-semibold text-qsp-black-800">
                                                    {{ $product->name }}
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
        function openModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) modal.classList.remove('hidden');
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) modal.classList.add('hidden');
        }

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
                if (category && showRow) {
                    const categoryTd = tds[4];
                    if (categoryTd) {
                        const txtValue = categoryTd.textContent || categoryTd.innerText;
                        if (txtValue.toUpperCase().indexOf(category) === -1) showRow = false;
                    }
                }
                if (stock && showRow) {
                    const stockTd = tds[12];
                    if (stockTd) {
                        const stockNum = parseInt(stockTd.textContent.trim());
                        if (stock === 'in_stock' && stockNum <= 0) showRow = false;
                        else if (stock === 'low_stock' && (stockNum <= 0 || stockNum > 10)) showRow = false;
                        else if (stock === 'out_stock' && stockNum > 0) showRow = false;
                    }
                }
                tr[i].style.display = showRow ? '' : 'none';
            }
        }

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
                if (category && showRow) {
                    const categoryTd = tds[2];
                    if (categoryTd) {
                        const txtValue = categoryTd.textContent || categoryTd.innerText;
                        if (txtValue.toUpperCase().indexOf(category) === -1) showRow = false;
                    }
                }
                tr[i].style.display = showRow ? '' : 'none';
            }
        }

        function exportPriceList() {
            const table = document.getElementById('priceListTable');
            let csv = [];
            const headers = ['Código', 'Producto', 'Categoría', 'Stock', 'Precio', 'Precio Mayor'];
            csv.push(headers.join(','));
            const rows = table.querySelectorAll('tbody tr');
            rows.forEach(row => {
                if (row.style.display !== 'none') {
                    const tds = row.getElementsByTagName('td');
                    const rowData = [];
                    for (let i = 0; i < tds.length; i++) {
                        let text = tds[i].textContent.trim().replace(/,/g, '').replace('$', '').replace(
                            '10+ unidades', '').trim();
                        rowData.push(text);
                    }
                    csv.push(rowData.join(','));
                }
            });
            const csvContent = csv.join('\n');
            const blob = new Blob([csvContent], {
                type: 'text/csv;charset=utf-8;'
            });
            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = 'lista-precios-' + new Date().toISOString().split('T')[0] + '.csv';
            link.click();
        }

        // Bulk Select
        function toggleSelectAll() {
            const headerCheckbox = document.getElementById('selectAllHeader');
            const checkboxes = document.querySelectorAll('.bulk-checkbox');
            checkboxes.forEach(cb => {
                cb.checked = headerCheckbox.checked;
            });
            updateBulkCount();
        }

        function updateBulkCount() {
            const checkboxes = document.querySelectorAll('.bulk-checkbox:checked');
            const count = checkboxes.length;
            const bulkActions = document.getElementById('bulkActions');
            const selectedCount = document.getElementById('selectedCount');
            const productCount = document.getElementById('productCount');
            const allProducts = document.querySelectorAll('.bulk-checkbox');
            if (productCount) productCount.textContent = allProducts.length + ' productos';
            if (count > 0) {
                bulkActions.style.display = 'flex';
                selectedCount.textContent = count + ' seleccionad' + (count === 1 ? 'o' : 'os');
            } else {
                bulkActions.style.display = 'none';
            }
            const headerCheckbox = document.getElementById('selectAllHeader');
            headerCheckbox.checked = count === allProducts.length;
        }

        function deleteSelected() {
            const checkboxes = document.querySelectorAll('.bulk-checkbox:checked');
            if (checkboxes.length === 0) {
                alert('Selecciona al menos un producto');
                return;
            }
            if (confirm('¿Estás seguro de eliminar ' + checkboxes.length + ' producto(s)?')) {
                const ids = Array.from(checkboxes).map(cb => cb.dataset.id);
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route('admin.products.bulk-destroy') }}';
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = '{{ csrf_token() }}';
                form.appendChild(csrfInput);
                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';
                form.appendChild(methodInput);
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

        function exportSelected() {
            const checkboxes = document.querySelectorAll('.bulk-checkbox:checked');
            if (checkboxes.length === 0) {
                alert('Selecciona al menos un producto');
                return;
            }
            const ids = Array.from(checkboxes).map(cb => cb.dataset.id);
            console.log('Exportar productos:', ids);
            alert('Función de exportación múltiple - Implementar con AJAX');
        }

        function toggleView(view) {
            const table = document.getElementById('productsTable');
            if (view === 'grid') {
                alert('Vista de cuadrícula - En implementación');
            } else {
                table.style.display = 'table';
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            updateBulkCount();
        });

        // ========================================
        // IMPORT CON PROGRESO REAL
        // ========================================
        let importPollingInterval = null;

        function startImport() {
            console.log('=== startImport called ===');
            const fileInput = document.getElementById('excelFile');
            const file = fileInput ? fileInput.files[0] : null;
            if (!file) {
                alert('Por favor selecciona un archivo');
                return;
            }
            console.log('File:', file.name, file.size);

            document.getElementById('importModal').classList.add('hidden');
            document.getElementById('importProgressModal').classList.remove('hidden');
            const importBtn = document.getElementById('importBtn');
            if (importBtn) importBtn.disabled = true;
            updateProgress(0, 100, 'Iniciando importación...');

            const formData = new FormData();
            formData.append('excel_file', file);
            formData.append('_token', document.querySelector('meta[name="csrf-token"]')?.content || '');

            const xhr = new XMLHttpRequest();

            xhr.upload.addEventListener('progress', function(e) {
                if (e.lengthComputable) {
                    updateProgress(Math.round((e.loaded / e.total) * 20), 100, 'Subiendo archivo...');
                }
            });

            xhr.addEventListener('load', function() {
                if (xhr.status === 200) {
                    try {
                        const result = JSON.parse(xhr.responseText);
                        if (result.error) {
                            updateProgress(0, 100, '❌ ' + result.error);
                            setTimeout(() => {
                                document.getElementById('importProgressModal').classList.add('hidden');
                                document.getElementById('importModal').classList.remove('hidden');
                                if (importBtn) importBtn.disabled = false;
                            }, 3000);
                            return;
                        }

                        // Iniciar polling de progreso real
                        const importId = result.import_id;
                        const totalRows = result.total_rows;

                        if (!importId) {
                            updateProgress(100, 100, result.message);
                            setTimeout(() => {
                                document.getElementById('importProgressModal').classList.add('hidden');
                                window.location.reload();
                            }, 2000);
                            return;
                        }

                        updateProgress(0, 100, `Procesando ${totalRows} productos en lotes...`);
                        startProgressPolling(importId, totalRows);

                    } catch (e) {
                        console.error(e);
                        updateProgress(0, 100, '❌ Error al procesar respuesta');
                        setTimeout(() => {
                            document.getElementById('importProgressModal').classList.add('hidden');
                            document.getElementById('importModal').classList.remove('hidden');
                            if (importBtn) importBtn.disabled = false;
                        }, 2000);
                    }
                } else {
                    updateProgress(0, 100, '❌ Error ' + xhr.status);
                    setTimeout(() => {
                        document.getElementById('importProgressModal').classList.add('hidden');
                        document.getElementById('importModal').classList.remove('hidden');
                        if (importBtn) importBtn.disabled = false;
                    }, 2000);
                }
            });

            xhr.addEventListener('error', function() {
                updateProgress(0, 100, '❌ Error de conexión');
                setTimeout(() => {
                    document.getElementById('importProgressModal').classList.add('hidden');
                    document.getElementById('importModal').classList.remove('hidden');
                    if (importBtn) importBtn.disabled = false;
                }, 2000);
            });

            xhr.open('POST', '{{ route('admin.products.import') }}');
            xhr.setRequestHeader('X-CSRF-TOKEN', document.querySelector('meta[name="csrf-token"]').content);
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            xhr.send(formData);
        }

        function startProgressPolling(importId, totalRows) {
            let pollCount = 0;
            const maxPolls = 600; // 10 minutos máximo (polling cada segundo)

            importPollingInterval = setInterval(() => {
                pollCount++;

                if (pollCount > maxPolls) {
                    clearInterval(importPollingInterval);
                    updateProgress(0, 100, '⏱️ Tiempo de espera agotado');
                    setTimeout(() => {
                        document.getElementById('importProgressModal').classList.add('hidden');
                        window.location.reload();
                    }, 3000);
                    return;
                }

                fetch(`{{ route('admin.products.import-progress') }}?import_id=${importId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.error) {
                            clearInterval(importPollingInterval);
                            updateProgress(0, 100, '❌ ' + data.error);
                            setTimeout(() => {
                                document.getElementById('importProgressModal').classList.add('hidden');
                                window.location.reload();
                            }, 3000);
                            return;
                        }

                        const processed = data.processed || 0;
                        const success = data.success || 0;
                        const errors = data.errors || 0;
                        const status = data.status || 'processing';
                        const batchesCompleted = data.batches_completed || 0;
                        const batchesTotal = data.batches_total || 1;

                        // Calcular porcentaje real basado en batches completados
                        const percentage = Math.round((batchesCompleted / batchesTotal) * 100);

                        updateProgress(percentage, 100,
                            `Procesando lote ${batchesCompleted}/${batchesTotal}... (${success} éxitos, ${errors} errores)`
                        );

                        // Si está completado
                        if (status === 'completed' || batchesCompleted >= batchesTotal) {
                            clearInterval(importPollingInterval);
                            updateProgress(100, 100,
                                `✅ Importación completada: ${success} productos importados, ${errors} errores`
                            );

                            setTimeout(() => {
                                document.getElementById('importProgressModal').classList.add('hidden');
                                window.location.reload();
                            }, 2000);
                        }
                    })
                    .catch(error => {
                        console.error('Error polling progress:', error);
                    });
            }, 1000); // Polling cada segundo
        }

        function updateProgress(current, total, message) {
            const importedCount = document.getElementById('importedCount');
            const totalCount = document.getElementById('totalCount');
            const importPercentage = document.getElementById('importPercentage');
            const importProgressBar = document.getElementById('importProgressBar');
            const importStatusText = document.getElementById('importStatusText');
            const importDetail = document.getElementById('importDetail');
            if (importedCount) importedCount.textContent = current;
            if (totalCount) totalCount.textContent = total;
            if (importPercentage) importPercentage.textContent = Math.round(current) + '%';
            if (importProgressBar) importProgressBar.style.width = current + '%';
            if (importStatusText) importStatusText.textContent = message;
            if (importDetail) importDetail.textContent = message.includes('completada') || message.includes('Error') ?
                'Redirigiendo...' : 'Por favor no cierre esta ventana...';
        }

        // Inicializar Bootstrap tooltips y dropdowns
        document.addEventListener('DOMContentLoaded', function() {
            // Activar tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            // Activar dropdowns
            var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'));
            var dropdownList = dropdownElementList.map(function(dropdownToggleEl) {
                return new bootstrap.Dropdown(dropdownToggleEl);
            });
        });
    </script>
@endsection
