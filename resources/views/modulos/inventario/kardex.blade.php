@extends('layouts.erp')

@section('title', 'Kardex de Producto')

@section('erp-content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-qsp-black-800">Kardex de <span class="text-qsp-green-600">Producto</span></h1>
            <p class="text-sm text-qsp-black-500 mt-0.5">Historial detallado de movimientos por producto</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('modulos.inventario') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-sm font-medium flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                Volver
            </a>
            @if($productId)
                <a href="{{ route('modulos.inventario.kardex') }}" class="px-4 py-2 bg-qsp-green-400 text-white rounded-lg hover:bg-qsp-green-600 transition text-sm font-medium flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">refresh</span>
                    Nuevo Kardex
                </a>
            @endif
        </div>
    </div>

    <!-- Selector de Producto -->
    <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
        <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-qsp-green-600">search</span>
            Seleccionar Producto
        </h3>
        <form action="{{ route('modulos.inventario.kardex') }}" method="GET" class="flex gap-3">
            <select name="productId" onchange="this.form.submit()" class="flex-1 px-4 py-2.5 border border-qsp-green-200 rounded-lg text-sm focus:ring-2 focus:ring-qsp-green-500">
                <option value="">-- Seleccione un producto --</option>
                @foreach($productos as $prod)
                    <option value="{{ $prod->id }}" {{ $productId == $prod->id ? 'selected' : '' }}>
                        {{ $prod->sku }} - {{ $prod->name }} (Stock: {{ $prod->stock }})
                    </option>
                @endforeach
            </select>
            <button type="submit" class="px-6 py-2.5 bg-qsp-green-400 text-white rounded-lg hover:bg-qsp-green-600 transition text-sm font-medium">
                Buscar
            </button>
        </form>
    </div>

    @if(isset($producto) && $producto)
    <!-- Info del Producto -->
    <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
        <div class="flex items-center gap-4">
            @if($producto->image)
                <img src="{{ asset('storage/' . $producto->image) }}" alt="{{ $producto->name }}" class="w-16 h-16 object-cover rounded-lg">
            @else
                <div class="w-16 h-16 bg-qsp-green-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-qsp-green-600 text-2xl">package</span>
                </div>
            @endif
            <div class="flex-1">
                <h4 class="text-lg font-bold text-qsp-black-800">{{ $producto->name }}</h4>
                <p class="text-sm text-qsp-black-500">SKU: {{ $producto->sku }} | Categoría: {{ $producto->category->name ?? 'General' }}</p>
            </div>
            <div class="text-right">
                <p class="text-3xl font-bold text-qsp-green-600">{{ $producto->stock }}</p>
                <p class="text-xs text-qsp-black-500">Stock Actual</p>
            </div>
        </div>
    </div>

    <!-- Tabla Kardex -->
    <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
        <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-qsp-green-600">history</span>
            Movimientos del Producto
        </h3>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b-2 border-qsp-green-200 bg-qsp-green-50">
                        <th class="text-left py-3 px-3 text-xs font-bold text-qsp-black-700">Fecha</th>
                        <th class="text-center py-3 px-3 text-xs font-bold text-qsp-black-700">Tipo</th>
                        <th class="text-center py-3 px-3 text-xs font-bold text-qsp-black-700">Entrada</th>
                        <th class="text-center py-3 px-3 text-xs font-bold text-qsp-black-700">Salida</th>
                        <th class="text-center py-3 px-3 text-xs font-bold text-qsp-black-700">Saldo</th>
                        <th class="text-left py-3 px-3 text-xs font-bold text-qsp-black-700">Referencia</th>
                    </tr>
                </thead>
                <tbody>
                    @php $saldo = 0; @endphp
                    @forelse($kardex ?? [] as $mov)
                        @php
                            if($mov['tipo'] === 'entrada') $saldo += $mov['cantidad'];
                            else $saldo -= $mov['cantidad'];
                        @endphp
                        <tr class="border-b border-qsp-green-50 hover:bg-qsp-green-50 transition-colors">
                            <td class="py-3 px-3 text-xs text-qsp-black-600">{{ \Carbon\Carbon::parse($mov['fecha'])->format('d/m/Y H:i') }}</td>
                            <td class="py-3 px-3 text-center">
                                @if($mov['tipo'] === 'entrada')
                                    <span class="px-2 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">Entrada</span>
                                @elseif($mov['tipo'] === 'salida')
                                    <span class="px-2 py-1 bg-red-100 text-red-700 text-xs font-semibold rounded-full">Salida</span>
                                @else
                                    <span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full">Ajuste</span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-center text-xs font-bold text-green-600">
                                {{ $mov['tipo'] === 'entrada' ? '+' . $mov['cantidad'] : '-' }}
                            </td>
                            <td class="py-3 px-3 text-center text-xs font-bold text-red-600">
                                {{ $mov['tipo'] === 'salida' ? '-' . $mov['cantidad'] : '-' }}
                            </td>
                            <td class="py-3 px-3 text-center text-xs font-bold text-qsp-black-800">{{ $saldo }}</td>
                            <td class="py-3 px-3 text-xs text-qsp-black-600">{{ $mov['referencia'] ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-qsp-black-500">
                                <span class="material-symbols-outlined text-4xl mb-2">history</span>
                                <p>No hay movimientos para este producto</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @else
    <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-12 text-center">
        <span class="material-symbols-outlined text-6xl text-qsp-green-300 mb-4">inventory</span>
        <h3 class="text-lg font-bold text-qsp-black-800 mb-2">Seleccione un Producto</h3>
        <p class="text-sm text-qsp-black-500">Elija un producto del selector para ver su kardex</p>
    </div>
    @endif
</div>
@endsection
