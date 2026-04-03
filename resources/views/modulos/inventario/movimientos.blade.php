@extends('layouts.erp')

@section('title', 'Movimientos de Inventario')

@section('erp-content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-qsp-black-800">Movimientos de <span class="text-qsp-green-600">Inventario</span></h1>
            <p class="text-sm text-qsp-black-500 mt-0.5">Registro de entradas, salidas y ajustes de stock</p>
        </div>
        <a href="{{ route('modulos.inventario') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-sm font-medium flex items-center gap-2">
            <span class="material-symbols-outlined text-sm">arrow_back</span>
            Volver al Inventario
        </a>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-green-600">login</span>
                </div>
                <h4 class="font-semibold text-qsp-black-800">Total Entradas</h4>
            </div>
            <p class="text-3xl font-bold text-green-600">{{ number_format($totalEntradas ?? 0) }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Unidades ingresadas</p>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-red-600">logout</span>
                </div>
                <h4 class="font-semibold text-qsp-black-800">Total Salidas</h4>
            </div>
            <p class="text-3xl font-bold text-red-600">{{ number_format($totalSalidas ?? 0) }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Unidades despachadas</p>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-blue-600">edit_note</span>
                </div>
                <h4 class="font-semibold text-qsp-black-800">Ajustes</h4>
            </div>
            <p class="text-3xl font-bold text-blue-600">{{ $totalAjustes ?? 0 }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Correcciones realizadas</p>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-purple-600">history</span>
                </div>
                <h4 class="font-semibold text-qsp-black-800">Últimos Movimientos</h4>
            </div>
            <p class="text-3xl font-bold text-purple-600">{{ $movimientos->count() ?? 0 }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Registros recientes</p>
        </div>
    </div>

    <!-- Tabla de Movimientos -->
    <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
        <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-qsp-green-600">swap_horiz</span>
            Historial de Movimientos
        </h3>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b-2 border-qsp-green-200 bg-qsp-green-50">
                        <th class="text-left py-3 px-3 text-xs font-bold text-qsp-black-700">Fecha</th>
                        <th class="text-left py-3 px-3 text-xs font-bold text-qsp-black-700">Tipo</th>
                        <th class="text-left py-3 px-3 text-xs font-bold text-qsp-black-700">Producto</th>
                        <th class="text-left py-3 px-3 text-xs font-bold text-qsp-black-700">SKU</th>
                        <th class="text-center py-3 px-3 text-xs font-bold text-qsp-black-700">Cantidad</th>
                        <th class="text-left py-3 px-3 text-xs font-bold text-qsp-black-700">Referencia</th>
                        <th class="text-left py-3 px-3 text-xs font-bold text-qsp-black-700">Motivo</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($movimientos ?? [] as $mov)
                        <tr class="border-b border-qsp-green-50 hover:bg-qsp-green-50 transition-colors">
                            <td class="py-3 px-3 text-xs text-qsp-black-600">{{ $mov->created_at->format('d/m/Y H:i') }}</td>
                            <td class="py-3 px-3">
                                @if($mov->type === 'entrada')
                                    <span class="px-2 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">Entrada</span>
                                @elseif($mov->type === 'salida')
                                    <span class="px-2 py-1 bg-red-100 text-red-700 text-xs font-semibold rounded-full">Salida</span>
                                @else
                                    <span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full">Ajuste</span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-xs text-qsp-black-800">{{ $mov->product_name ?? 'N/A' }}</td>
                            <td class="py-3 px-3 text-xs font-mono text-qsp-black-600">{{ $mov->product_sku ?? 'N/A' }}</td>
                            <td class="py-3 px-3 text-center">
                                <span class="text-xs font-bold {{ $mov->type === 'entrada' ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $mov->type === 'entrada' ? '+' : '-' }}{{ $mov->quantity }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-xs text-qsp-black-600">{{ $mov->reference ?? '-' }}</td>
                            <td class="py-3 px-3 text-xs text-qsp-black-600">{{ $mov->reason ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-qsp-black-500">
                                <span class="material-symbols-outlined text-4xl mb-2">swap_horiz</span>
                                <p>No hay movimientos registrados</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
