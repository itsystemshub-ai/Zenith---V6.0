@extends('layouts.erp')

@section('title', 'CRM - Gestión de Clientes')

@php
    $totalClientes = \App\Models\User::count();
    $clientesActivos = \App\Models\User::whereHas('orders')->count();
    $totalLeads = 0; // Simulado para demo
    $oportunidadesAbiertas = 0;
    $valorPipeline = 0;
@endphp

@section('erp-content')
<div class="space-y-6">
    <!-- Header del Módulo -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-qsp-black-800">CRM - <span class="text-qsp-green-600">Gestión de Clientes</span></h1>
            <p class="text-sm text-qsp-black-500 mt-0.5">Customer Relationship Management para leads, oportunidades y pipeline de ventas</p>
        </div>
        <div class="flex items-center gap-3">
            <button class="px-4 py-2 bg-white border border-qsp-green-300 text-qsp-black-700 rounded-lg hover:bg-qsp-green-50 transition font-medium flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">file_download</span>
                Exportar
            </button>
            <button class="px-4 py-2 bg-qsp-green-400 text-white rounded-lg hover:bg-qsp-green-600 transition font-medium flex items-center gap-2 shadow-md">
                <span class="material-symbols-outlined text-sm">person_add</span>
                Nuevo Cliente
            </button>
        </div>
    </div>

    <!-- Acciones Rápidas -->
    <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
        <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-qsp-green-600">bolt</span>
            Acciones Rápidas
        </h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <button class="p-4 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-2xl">lead</span>
                <span class="font-medium text-sm">Nuevo Lead</span>
            </button>
            <button class="p-4 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-2xl">mail</span>
                <span class="font-medium text-sm">Enviar Email</span>
            </button>
            <button class="p-4 bg-gradient-to-r from-orange-500 to-orange-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-2xl">event</span>
                <span class="font-medium text-sm">Agendar Reunión</span>
            </button>
            <button class="p-4 bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-2xl">task</span>
                <span class="font-medium text-sm">Crear Tarea</span>
            </button>
        </div>
    </div>

    <!-- KPI Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Clientes -->
        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 rounded-xl bg-blue-100 text-blue-600">
                    <span class="material-symbols-outlined">people</span>
                </div>
                <span class="text-green-600 text-xs font-bold flex items-center gap-1">
                    <span class="material-symbols-outlined text-xs">trending_up</span> +8.2%
                </span>
            </div>
            <p class="text-xs text-qsp-black-500 uppercase tracking-widest font-medium mb-1">Total Clientes</p>
            <p class="text-3xl font-bold text-qsp-black-800">{{ $totalClientes }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">{{ $clientesActivos }} con compras</p>
        </div>

        <!-- Leads Activos -->
        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 rounded-xl bg-green-100 text-green-600">
                    <span class="material-symbols-outlined">lead</span>
                </div>
                <span class="text-green-600 text-xs font-bold flex items-center gap-1">
                    <span class="material-symbols-outlined text-xs">check_circle</span> Activos
                </span>
            </div>
            <p class="text-xs text-qsp-black-500 uppercase tracking-widest font-medium mb-1">Leads Activos</p>
            <p class="text-3xl font-bold text-qsp-black-800">{{ $totalLeads }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Prospectos calificados</p>
        </div>

        <!-- Oportunidades -->
        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 rounded-xl bg-purple-100 text-purple-600">
                    <span class="material-symbols-outlined">funnel</span>
                </div>
                <span class="text-purple-600 text-xs font-bold flex items-center gap-1">
                    <span class="material-symbols-outlined text-xs">shopping_bag</span> {{ $oportunidadesAbiertas }}
                </span>
            </div>
            <p class="text-xs text-qsp-black-500 uppercase tracking-widest font-medium mb-1">Oportunidades</p>
            <p class="text-3xl font-bold text-qsp-black-800">{{ $oportunidadesAbiertas }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">En pipeline</p>
        </div>

        <!-- Valor Pipeline -->
        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 rounded-xl bg-orange-100 text-orange-600">
                    <span class="material-symbols-outlined">attach_money</span>
                </div>
                <span class="text-green-600 text-xs font-bold flex items-center gap-1">
                    <span class="material-symbols-outlined text-xs">analytics</span> 65%
                </span>
            </div>
            <p class="text-xs text-qsp-black-500 uppercase tracking-widest font-medium mb-1">Valor Pipeline</p>
            <p class="text-3xl font-bold text-qsp-black-800">${{ number_format($valorPipeline, 2) }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Probabilidad de cierre</p>
        </div>
    </div>

    <!-- Pipeline de Ventas -->
    <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
        <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-qsp-green-600">view_kanban</span>
            Pipeline de Ventas
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <!-- Prospección -->
            <div class="bg-qsp-green-50 rounded-lg p-4">
                <div class="flex items-center justify-between mb-3">
                    <h4 class="font-semibold text-qsp-black-800 text-sm">Prospección</h4>
                    <span class="px-2 py-0.5 bg-qsp-green-200 text-qsp-green-700 text-xs font-semibold rounded-full">0</span>
                </div>
                <div class="space-y-2">
                    <div class="bg-white rounded p-3 shadow-sm border border-qsp-green-100">
                        <p class="text-sm font-medium text-qsp-black-800">Cliente Ejemplo 1</p>
                        <p class="text-xs text-qsp-black-500 mt-1">$0.00</p>
                    </div>
                </div>
            </div>

            <!-- Calificación -->
            <div class="bg-blue-50 rounded-lg p-4">
                <div class="flex items-center justify-between mb-3">
                    <h4 class="font-semibold text-qsp-black-800 text-sm">Calificación</h4>
                    <span class="px-2 py-0.5 bg-blue-200 text-blue-700 text-xs font-semibold rounded-full">0</span>
                </div>
                <div class="space-y-2">
                    <p class="text-xs text-qsp-black-500 text-center py-4">Sin oportunidades</p>
                </div>
            </div>

            <!-- Propuesta -->
            <div class="bg-purple-50 rounded-lg p-4">
                <div class="flex items-center justify-between mb-3">
                    <h4 class="font-semibold text-qsp-black-800 text-sm">Propuesta</h4>
                    <span class="px-2 py-0.5 bg-purple-200 text-purple-700 text-xs font-semibold rounded-full">0</span>
                </div>
                <div class="space-y-2">
                    <p class="text-xs text-qsp-black-500 text-center py-4">Sin oportunidades</p>
                </div>
            </div>

            <!-- Negociación -->
            <div class="bg-orange-50 rounded-lg p-4">
                <div class="flex items-center justify-between mb-3">
                    <h4 class="font-semibold text-qsp-black-800 text-sm">Negociación</h4>
                    <span class="px-2 py-0.5 bg-orange-200 text-orange-700 text-xs font-semibold rounded-full">0</span>
                </div>
                <div class="space-y-2">
                    <p class="text-xs text-qsp-black-500 text-center py-4">Sin oportunidades</p>
                </div>
            </div>

            <!-- Cierre -->
            <div class="bg-green-50 rounded-lg p-4">
                <div class="flex items-center justify-between mb-3">
                    <h4 class="font-semibold text-qsp-black-800 text-sm">Cierre</h4>
                    <span class="px-2 py-0.5 bg-green-200 text-green-700 text-xs font-semibold rounded-full">0</span>
                </div>
                <div class="space-y-2">
                    <p class="text-xs text-qsp-black-500 text-center py-4">Sin oportunidades</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Clientes Recientes -->
    <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
        <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-qsp-green-600">people</span>
            Clientes Recientes
        </h3>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-qsp-green-100">
                        <th class="text-left py-3 px-4 text-sm font-semibold text-qsp-black-700">Cliente</th>
                        <th class="text-left py-3 px-4 text-sm font-semibold text-qsp-black-700">Email</th>
                        <th class="text-left py-3 px-4 text-sm font-semibold text-qsp-black-700">Teléfono</th>
                        <th class="text-left py-3 px-4 text-sm font-semibold text-qsp-black-700">Última Compra</th>
                        <th class="text-left py-3 px-4 text-sm font-semibold text-qsp-black-700">Total Comprado</th>
                        <th class="text-center py-3 px-4 text-sm font-semibold text-qsp-black-700">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(\App\Models\User::with('orders')->get()->take(5) as $cliente)
                        <tr class="border-b border-qsp-green-50 hover:bg-qsp-green-50 transition-colors">
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-qsp-green-100 rounded-full flex items-center justify-center">
                                        <span class="material-symbols-outlined text-qsp-green-600 text-sm">person</span>
                                    </div>
                                    <span class="text-sm font-medium text-qsp-black-800">{{ $cliente->name }}</span>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-sm text-qsp-black-600">{{ $cliente->email }}</td>
                            <td class="py-3 px-4 text-sm text-qsp-black-600">{{ $cliente->phone ?? 'N/A' }}</td>
                            <td class="py-3 px-4 text-sm text-qsp-black-600">
                                {{ $cliente->orders->max('created_at') ? \Carbon\Carbon::parse($cliente->orders->max('created_at'))->diffForHumans() : 'Sin compras' }}
                            </td>
                            <td class="py-3 px-4 text-sm font-semibold text-qsp-green-600">
                                ${{ number_format($cliente->orders->sum('total'), 2) }}
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex items-center justify-center gap-2">
                                    <button class="p-1.5 text-qsp-black-500 hover:text-qsp-green-600 hover:bg-qsp-green-100 rounded transition" title="Ver">
                                        <span class="material-symbols-outlined text-sm">visibility</span>
                                    </button>
                                    <button class="p-1.5 text-qsp-black-500 hover:text-blue-600 hover:bg-blue-100 rounded transition" title="Editar">
                                        <span class="material-symbols-outlined text-sm">edit</span>
                                    </button>
                                    <button class="p-1.5 text-qsp-black-500 hover:text-green-600 hover:bg-green-100 rounded transition" title="Email">
                                        <span class="material-symbols-outlined text-sm">mail</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-qsp-black-500">
                                <span class="material-symbols-outlined text-4xl mb-2">inbox</span>
                                <p>No hay clientes registrados</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
