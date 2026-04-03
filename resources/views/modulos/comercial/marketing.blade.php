@extends('layouts.erp')

@section('title', 'Marketing y Campañas')

@section('erp-content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-qsp-black-800">Marketing - <span class="text-qsp-green-600">Campañas</span></h1>
            <p class="text-sm text-qsp-black-500 mt-0.5">Email marketing, segmentación y análisis de efectividad</p>
        </div>
        <div class="flex items-center gap-3">
            <button class="px-4 py-2 bg-white border border-qsp-green-300 text-qsp-black-700 rounded-lg hover:bg-qsp-green-50 transition font-medium flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">analytics</span>
                Reportes
            </button>
            <button class="px-4 py-2 bg-qsp-green-400 text-white rounded-lg hover:bg-qsp-green-600 transition font-medium flex items-center gap-2 shadow-md">
                <span class="material-symbols-outlined text-sm">campaign</span>
                Nueva Campaña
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
                <span class="material-symbols-outlined text-2xl">mail</span>
                <span class="font-medium text-sm">Email Masivo</span>
            </button>
            <button class="p-4 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-2xl">group_add</span>
                <span class="font-medium text-sm">Segmentar</span>
            </button>
            <button class="p-4 bg-gradient-to-r from-orange-500 to-orange-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-2xl">discount</span>
                <span class="font-medium text-sm">Crear Cupón</span>
            </button>
            <button class="p-4 bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-2xl">schedule</span>
                <span class="font-medium text-sm">Programar</span>
            </button>
        </div>
    </div>

    <!-- KPI Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 rounded-xl bg-blue-100 text-blue-600">
                    <span class="material-symbols-outlined">mail</span>
                </div>
                <span class="text-green-600 text-xs font-bold flex items-center gap-1">
                    <span class="material-symbols-outlined text-xs">trending_up</span> +15%
                </span>
            </div>
            <p class="text-xs text-qsp-black-500 uppercase tracking-widest font-medium mb-1">Emails Enviados</p>
            <p class="text-3xl font-bold text-qsp-black-800">0</p>
            <p class="text-xs text-qsp-black-500 mt-1">Este mes</p>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 rounded-xl bg-green-100 text-green-600">
                    <span class="material-symbols-outlined">mail_open</span>
                </div>
                <span class="text-green-600 text-xs font-bold flex items-center gap-1">
                    <span class="material-symbols-outlined text-xs">check_circle</span> OK
                </span>
            </div>
            <p class="text-xs text-qsp-black-500 uppercase tracking-widest font-medium mb-1">Tasa Apertura</p>
            <p class="text-3xl font-bold text-qsp-black-800">0%</p>
            <p class="text-xs text-qsp-black-500 mt-1">Promedio</p>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 rounded-xl bg-purple-100 text-purple-600">
                    <span class="material-symbols-outlined">ads_click</span>
                </div>
                <span class="text-purple-600 text-xs font-bold flex items-center gap-1">
                    <span class="material-symbols-outlined text-xs">analytics</span> 0%
                </span>
            </div>
            <p class="text-xs text-qsp-black-500 uppercase tracking-widest font-medium mb-1">Tasa Clicks</p>
            <p class="text-3xl font-bold text-qsp-black-800">0%</p>
            <p class="text-xs text-qsp-black-500 mt-1">CTR promedio</p>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 rounded-xl bg-orange-100 text-orange-600">
                    <span class="material-symbols-outlined">shopping_cart</span>
                </div>
                <span class="text-orange-600 text-xs font-bold flex items-center gap-1">
                    <span class="material-symbols-outlined text-xs">attach_money</span> $0
                </span>
            </div>
            <p class="text-xs text-qsp-black-500 uppercase tracking-widest font-medium mb-1">Conversiones</p>
            <p class="text-3xl font-bold text-qsp-black-800">$0</p>
            <p class="text-xs text-qsp-black-500 mt-1">ROI de campañas</p>
        </div>
    </div>

    <!-- Campañas Activas -->
    <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
        <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-qsp-green-600">campaign</span>
            Campañas Activas
        </h3>
        <div class="text-center py-12 text-qsp-black-500">
            <span class="material-symbols-outlined text-6xl mb-4 text-qsp-green-300">campaign</span>
            <p class="text-lg font-medium">No hay campañas activas</p>
            <p class="text-sm mt-2">Crea tu primera campaña de marketing para comenzar</p>
            <button class="mt-4 px-6 py-2 bg-qsp-green-400 text-white rounded-lg hover:bg-qsp-green-600 transition font-medium">
                Crear Campaña
            </button>
        </div>
    </div>

    <!-- Segmentos de Clientes -->
    <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
        <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-qsp-green-600">groups</span>
            Segmentos de Clientes
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="p-4 bg-qsp-green-50 rounded-lg border border-qsp-green-100">
                <div class="flex items-center justify-between mb-2">
                    <h4 class="font-semibold text-qsp-black-800">Todos los Clientes</h4>
                    <span class="material-symbols-outlined text-qsp-green-600">people</span>
                </div>
                <p class="text-2xl font-bold text-qsp-green-600">{{ \App\Models\User::count() }}</p>
                <p class="text-xs text-qsp-black-500 mt-1">Clientes registrados</p>
            </div>
            <div class="p-4 bg-blue-50 rounded-lg border border-blue-100">
                <div class="flex items-center justify-between mb-2">
                    <h4 class="font-semibold text-qsp-black-800">Clientes Activos</h4>
                    <span class="material-symbols-outlined text-blue-600">shopping_cart</span>
                </div>
                <p class="text-2xl font-bold text-blue-600">{{ \App\Models\User::whereHas('orders')->count() }}</p>
                <p class="text-xs text-qsp-black-500 mt-1">Con compras realizadas</p>
            </div>
            <div class="p-4 bg-purple-50 rounded-lg border border-purple-100">
                <div class="flex items-center justify-between mb-2">
                    <h4 class="font-semibold text-qsp-black-800">Nuevos Clientes</h4>
                    <span class="material-symbols-outlined text-purple-600">person_add</span>
                </div>
                <p class="text-2xl font-bold text-purple-600">{{ \App\Models\User::whereDate('created_at', today())->count() }}</p>
                <p class="text-xs text-qsp-black-500 mt-1">Registrados hoy</p>
            </div>
        </div>
    </div>
</div>
@endsection
