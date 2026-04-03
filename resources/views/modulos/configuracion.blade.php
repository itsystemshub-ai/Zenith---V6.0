@extends('layouts.erp')

@section('title', 'Configuración')

@php
    $totalUsuarios = \App\Models\User::count();
    $usuariosActivos = \App\Models\User::whereNotNull('email_verified_at')->count();
    $rolesCount = \DB::table('roles')->count() ?? 0;
    $permisosCount = \DB::table('permissions')->count() ?? 0;
@endphp

@section('erp-content')
<div class="space-y-6">
    <!-- Header del Módulo -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-qsp-black-800">Módulo <span class="text-qsp-green-600">Configuración</span></h1>
            <p class="text-sm text-qsp-black-500 mt-0.5">Parámetros del sistema, usuarios y seguridad</p>
        </div>
    </div>

    <!-- Acciones Rápidas -->
    <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
        <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-qsp-green-600">bolt</span>
            Acciones Rápidas
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <button class="p-4 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-2xl">person_add</span>
                <span class="font-medium text-sm">Nuevo Usuario</span>
            </button>
            <button class="p-4 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-2xl">security</span>
                <span class="font-medium text-sm">Roles y Permisos</span>
            </button>
            <button class="p-4 bg-gradient-to-r from-orange-500 to-orange-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-2xl">backup</span>
                <span class="font-medium text-sm">Backup Sistema</span>
            </button>
            <button class="p-4 bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-2xl">fact_check</span>
                <span class="font-medium text-sm">Auditoría</span>
            </button>
        </div>
    </div>

    <!-- KPI Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Usuarios -->
        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 rounded-xl bg-blue-100 text-blue-600">
                    <span class="material-symbols-outlined">group</span>
                </div>
                <span class="text-green-600 text-xs font-bold flex items-center gap-1">
                    <span class="material-symbols-outlined text-xs">check_circle</span> Activo
                </span>
            </div>
            <p class="text-xs text-qsp-black-500 uppercase tracking-widest font-medium mb-1">Total Usuarios</p>
            <p class="text-3xl font-bold text-qsp-black-800">{{ $totalUsuarios }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">{{ $usuariosActivos }} verificados</p>
        </div>

        <!-- Roles -->
        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 rounded-xl bg-green-100 text-green-600">
                    <span class="material-symbols-outlined">admin_panel_settings</span>
                </div>
                <span class="text-qsp-green-600 text-xs font-bold flex items-center gap-1">
                    <span class="material-symbols-outlined text-xs">folder</span> {{ $rolesCount }}
                </span>
            </div>
            <p class="text-xs text-qsp-black-500 uppercase tracking-widest font-medium mb-1">Roles</p>
            <p class="text-3xl font-bold text-qsp-black-800">{{ $rolesCount }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Roles configurados</p>
        </div>

        <!-- Permisos -->
        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 rounded-xl bg-purple-100 text-purple-600">
                    <span class="material-symbols-outlined">key</span>
                </div>
                <span class="text-qsp-green-600 text-xs font-bold flex items-center gap-1">
                    <span class="material-symbols-outlined text-xs">check</span> OK
                </span>
            </div>
            <p class="text-xs text-qsp-black-500 uppercase tracking-widest font-medium mb-1">Permisos</p>
            <p class="text-3xl font-bold text-qsp-black-800">{{ $permisosCount }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Permisos registrados</p>
        </div>

        <!-- Seguridad -->
        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 rounded-xl bg-orange-100 text-orange-600">
                    <span class="material-symbols-outlined">security</span>
                </div>
                <span class="text-green-600 text-xs font-bold flex items-center gap-1">
                    <span class="material-symbols-outlined text-xs">shield</span> Seguro
                </span>
            </div>
            <p class="text-xs text-qsp-black-500 uppercase tracking-widest font-medium mb-1">Seguridad</p>
            <p class="text-3xl font-bold text-qsp-black-800">100%</p>
            <p class="text-xs text-qsp-black-500 mt-1">Sistema protegido</p>
        </div>
    </div>

    <!-- Opciones de Configuración -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Usuarios y Roles -->
        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-qsp-green-600">group</span>
                Usuarios y Roles
            </h3>
            <div class="space-y-3">
                <a href="#" class="flex items-center justify-between p-3 bg-qsp-green-50 rounded-lg hover:bg-qsp-green-100 transition-colors">
                    <div class="flex items-center gap-3">
                        <div class="p-2 rounded-lg bg-blue-100 text-blue-600">
                            <span class="material-symbols-outlined">people</span>
                        </div>
                        <div>
                            <p class="font-medium text-qsp-black-800">Gestionar Usuarios</p>
                            <p class="text-xs text-qsp-black-500">Altas, bajas y modificaciones</p>
                        </div>
                    </div>
                    <span class="material-symbols-outlined text-qsp-black-500">chevron_right</span>
                </a>
                <a href="#" class="flex items-center justify-between p-3 bg-qsp-green-50 rounded-lg hover:bg-qsp-green-100 transition-colors">
                    <div class="flex items-center gap-3">
                        <div class="p-2 rounded-lg bg-green-100 text-green-600">
                            <span class="material-symbols-outlined">admin_panel_settings</span>
                        </div>
                        <div>
                            <p class="font-medium text-qsp-black-800">Roles y Permisos</p>
                            <p class="text-xs text-qsp-black-500">Configuración de acceso</p>
                        </div>
                    </div>
                    <span class="material-symbols-outlined text-qsp-black-500">chevron_right</span>
                </a>
                <a href="#" class="flex items-center justify-between p-3 bg-qsp-green-50 rounded-lg hover:bg-qsp-green-100 transition-colors">
                    <div class="flex items-center gap-3">
                        <div class="p-2 rounded-lg bg-purple-100 text-purple-600">
                            <span class="material-symbols-outlined">password</span>
                        </div>
                        <div>
                            <p class="font-medium text-qsp-black-800">Restablecer Contraseñas</p>
                            <p class="text-xs text-qsp-black-500">Gestión de credenciales</p>
                        </div>
                    </div>
                    <span class="material-symbols-outlined text-qsp-black-500">chevron_right</span>
                </a>
            </div>
        </div>

        <!-- Sistema -->
        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-qsp-green-600">settings</span>
                Sistema
            </h3>
            <div class="space-y-3">
                <a href="#" class="flex items-center justify-between p-3 bg-qsp-green-50 rounded-lg hover:bg-qsp-green-100 transition-colors">
                    <div class="flex items-center gap-3">
                        <div class="p-2 rounded-lg bg-orange-100 text-orange-600">
                            <span class="material-symbols-outlined">tune</span>
                        </div>
                        <div>
                            <p class="font-medium text-qsp-black-800">Parámetros Generales</p>
                            <p class="text-xs text-qsp-black-500">Configuración del sistema</p>
                        </div>
                    </div>
                    <span class="material-symbols-outlined text-qsp-black-500">chevron_right</span>
                </a>
                <a href="#" class="flex items-center justify-between p-3 bg-qsp-green-50 rounded-lg hover:bg-qsp-green-100 transition-colors">
                    <div class="flex items-center gap-3">
                        <div class="p-2 rounded-lg bg-cyan-100 text-cyan-600">
                            <span class="material-symbols-outlined">database</span>
                        </div>
                        <div>
                            <p class="font-medium text-qsp-black-800">Backup y Restauración</p>
                            <p class="text-xs text-qsp-black-500">Copia de seguridad</p>
                        </div>
                    </div>
                    <span class="material-symbols-outlined text-qsp-black-500">chevron_right</span>
                </a>
                <a href="#" class="flex items-center justify-between p-3 bg-qsp-green-50 rounded-lg hover:bg-qsp-green-100 transition-colors">
                    <div class="flex items-center gap-3">
                        <div class="p-2 rounded-lg bg-red-100 text-red-600">
                            <span class="material-symbols-outlined">fact_check</span>
                        </div>
                        <div>
                            <p class="font-medium text-qsp-black-800">Auditoría y Logs</p>
                            <p class="text-xs text-qsp-black-500">Registro de actividades</p>
                        </div>
                    </div>
                    <span class="material-symbols-outlined text-qsp-black-500">chevron_right</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
