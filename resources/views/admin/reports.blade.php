@extends('layouts.erp')

@section('title', 'Reportes')

@section('erp-content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Reportes</h1>
                <p class="text-sm text-gray-500 mt-0.5">Estadísticas y análisis del sistema</p>
            </div>
        </div>

        <!-- Reportes Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Productos por Categoría -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-gray-600">category</span>
                    Productos por Categoría
                </h3>
                @php
                    $categories = \App\Models\Category::withCount('products')->get();
                @endphp
                <div class="space-y-3">
                    @foreach ($categories as $category)
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-700 font-medium">{{ $category->name }}</span>
                            <span
                                class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">{{ $category->products_count }}
                                productos</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Estadísticas Generales -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-gray-600">analytics</span>
                    Estadísticas Generales
                </h3>
                @php
                    $totalProductos = \App\Models\Product::count();
                    $productosActivos = \App\Models\Product::where('active', true)->count();
                    $productosSinStock = \App\Models\Product::where('stock', 0)->count();
                    $totalOrdenes = \App\Models\Order::count();
                    $ventasTotales = \App\Models\Order::where('status', 'completed')->sum('total');
                @endphp
                <div class="space-y-4">
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                        <span class="text-gray-600">Total Productos</span>
                        <span class="text-lg font-bold text-gray-900">{{ $totalProductos }}</span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                        <span class="text-gray-600">Productos Activos</span>
                        <span class="text-lg font-bold text-green-600">{{ $productosActivos }}</span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                        <span class="text-gray-600">Sin Stock</span>
                        <span class="text-lg font-bold text-red-600">{{ $productosSinStock }}</span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                        <span class="text-gray-600">Total Órdenes</span>
                        <span class="text-lg font-bold text-gray-900">{{ $totalOrdenes }}</span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                        <span class="text-gray-600">Ventas Totales</span>
                        <span class="text-lg font-bold text-orange-600">${{ number_format($ventasTotales, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Órdenes por Estado -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-gray-600">shopping_cart</span>
                    Órdenes por Estado
                </h3>
                @php
                    $ordenesPorEstado = \App\Models\Order::selectRaw('status, count(*) as count')
                        ->groupBy('status')
                        ->get();
                @endphp
                <div class="space-y-3">
                    @foreach ($ordenesPorEstado as $orden)
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-700 font-medium">{{ ucfirst($orden->status) }}</span>
                            <span
                                class="px-3 py-1 rounded-full text-sm font-medium
                                @if ($orden->status == 'completed') bg-green-100 text-green-800
                                @elseif($orden->status == 'pending') bg-orange-100 text-orange-800
                                @elseif($orden->status == 'cancelled') bg-red-100 text-red-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ $orden->count }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Usuarios por Rol -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-gray-600">people</span>
                    Usuarios por Rol
                </h3>
                @php
                    $roles = \Spatie\Permission\Models\Role::withCount('users')->get();
                @endphp
                <div class="space-y-3">
                    @foreach ($roles as $role)
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-700 font-medium">{{ ucfirst($role->name) }}</span>
                            <span
                                class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-medium">{{ $role->users_count }}
                                usuarios</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
