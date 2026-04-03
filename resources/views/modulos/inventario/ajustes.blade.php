@extends('layouts.erp')

@section('title', 'Ajustes de Inventario')

@section('erp-content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-qsp-black-800">Ajustes de <span class="text-qsp-green-600">Inventario</span></h1>
            <p class="text-sm text-qsp-black-500 mt-0.5">Gestión de correcciones y ajustes de stock</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('modulos.inventario') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-sm font-medium flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                Volver
            </a>
            <button class="px-4 py-2 bg-qsp-green-400 text-white rounded-lg hover:bg-qsp-green-600 transition text-sm font-medium flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">add</span>
                Nuevo Ajuste
            </button>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-orange-600">pending</span>
                </div>
                <h4 class="font-semibold text-qsp-black-800">Pendientes</h4>
            </div>
            <p class="text-3xl font-bold text-orange-600">{{ $ajustesPendientes ?? 0 }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Por aprobar</p>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-green-600">check_circle</span>
                </div>
                <h4 class="font-semibold text-qsp-black-800">Aprobados</h4>
            </div>
            <p class="text-3xl font-bold text-green-600">{{ $ajustesAprobados ?? 0 }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Completados</p>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-red-600">cancel</span>
                </div>
                <h4 class="font-semibold text-qsp-black-800">Rechazados</h4>
            </div>
            <p class="text-3xl font-bold text-red-600">{{ $ajustesRechazados ?? 0 }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">No procedentes</p>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-blue-600">list_alt</span>
                </div>
                <h4 class="font-semibold text-qsp-black-800">Total</h4>
            </div>
            <p class="text-3xl font-bold text-blue-600">{{ $ajustes->count() ?? 0 }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Registros</p>
        </div>
    </div>

    <!-- Tabla de Ajustes -->
    <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
        <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-qsp-green-600">edit_note</span>
            Historial de Ajustes
        </h3>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b-2 border-qsp-green-200 bg-qsp-green-50">
                        <th class="text-left py-3 px-3 text-xs font-bold text-qsp-black-700">Fecha</th>
                        <th class="text-left py-3 px-3 text-xs font-bold text-qsp-black-700">Producto</th>
                        <th class="text-left py-3 px-3 text-xs font-bold text-qsp-black-700">SKU</th>
                        <th class="text-center py-3 px-3 text-xs font-bold text-qsp-black-700">Stock Anterior</th>
                        <th class="text-center py-3 px-3 text-xs font-bold text-qsp-black-700">Ajuste</th>
                        <th class="text-center py-3 px-3 text-xs font-bold text-qsp-black-700">Stock Nuevo</th>
                        <th class="text-center py-3 px-3 text-xs font-bold text-qsp-black-700">Estado</th>
                        <th class="text-left py-3 px-3 text-xs font-bold text-qsp-black-700">Motivo</th>
                        <th class="text-center py-3 px-3 text-xs font-bold text-qsp-black-700">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ajustes ?? [] as $ajuste)
                        <tr class="border-b border-qsp-green-50 hover:bg-qsp-green-50 transition-colors">
                            <td class="py-3 px-3 text-xs text-qsp-black-600">{{ \Carbon\Carbon::parse($ajuste->created_at)->format('d/m/Y') }}</td>
                            <td class="py-3 px-3 text-xs text-qsp-black-800">{{ $ajuste->product_name ?? 'N/A' }}</td>
                            <td class="py-3 px-3 text-xs font-mono text-qsp-black-600">{{ $ajuste->product_sku ?? 'N/A' }}</td>
                            <td class="py-3 px-3 text-center text-xs text-qsp-black-600">{{ $ajuste->previous_stock ?? 0 }}</td>
                            <td class="py-3 px-3 text-center">
                                <span class="text-xs font-bold {{ $ajuste->quantity >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $ajuste->quantity >= 0 ? '+' : '' }}{{ $ajuste->quantity }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-center text-xs font-bold text-qsp-black-800">{{ $ajuste->new_stock ?? 0 }}</td>
                            <td class="py-3 px-3 text-center">
                                @if($ajuste->status === 'pending')
                                    <span class="px-2 py-1 bg-orange-100 text-orange-700 text-xs font-semibold rounded-full">Pendiente</span>
                                @elseif($ajuste->status === 'approved')
                                    <span class="px-2 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">Aprobado</span>
                                @else
                                    <span class="px-2 py-1 bg-red-100 text-red-700 text-xs font-semibold rounded-full">Rechazado</span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-xs text-qsp-black-600">{{ $ajuste->reason ?? '-' }}</td>
                            <td class="py-3 px-3 text-center">
                                <div class="flex items-center justify-center gap-1">
                                    @if($ajuste->status === 'pending')
                                        <button class="p-1.5 text-green-600 hover:bg-green-50 rounded transition" title="Aprobar">
                                            <span class="material-symbols-outlined text-sm">check</span>
                                        </button>
                                        <button class="p-1.5 text-red-600 hover:bg-red-50 rounded transition" title="Rechazar">
                                            <span class="material-symbols-outlined text-sm">close</span>
                                        </button>
                                    @endif
                                    <button class="p-1.5 text-blue-600 hover:bg-blue-50 rounded transition" title="Ver detalle">
                                        <span class="material-symbols-outlined text-sm">visibility</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-8 text-center text-qsp-black-500">
                                <span class="material-symbols-outlined text-4xl mb-2">edit_note</span>
                                <p>No hay ajustes registrados</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
