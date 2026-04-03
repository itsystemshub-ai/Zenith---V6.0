@extends('layouts.erp')

@section('title', 'Gestión de Usuarios')

@php
    $totalUsuarios = \App\Models\User::count();
    $usuariosActivos = \App\Models\User::whereNotNull('email_verified_at')->count();
    $usuariosInactivos = $totalUsuarios - $usuariosActivos;
    $rolesCount = \DB::table('roles')->count() ?? 0;
@endphp

@section('erp-content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-qsp-black-800">Usuarios - <span class="text-qsp-green-600">Gestión</span></h1>
            <p class="text-sm text-qsp-black-500 mt-0.5">Administración de usuarios, roles y permisos del sistema</p>
        </div>
        <div class="flex items-center gap-3">
            <button class="px-4 py-2 bg-white border border-qsp-green-300 text-qsp-black-700 rounded-lg hover:bg-qsp-green-50 transition font-medium flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">file_download</span>
                Exportar
            </button>
            <button class="px-4 py-2 bg-qsp-green-400 text-white rounded-lg hover:bg-qsp-green-600 transition font-medium flex items-center gap-2 shadow-md">
                <span class="material-symbols-outlined text-sm">person_add</span>
                Nuevo Usuario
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
                <span class="material-symbols-outlined text-2xl">person_add</span>
                <span class="font-medium text-sm">Crear Usuario</span>
            </button>
            <button class="p-4 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-2xl">admin_panel_settings</span>
                <span class="font-medium text-sm">Gestionar Roles</span>
            </button>
            <button class="p-4 bg-gradient-to-r from-orange-500 to-orange-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-2xl">key</span>
                <span class="font-medium text-sm">Permisos</span>
            </button>
            <button class="p-4 bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-xl hover:shadow-lg transition-shadow flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-2xl">fact_check</span>
                <span class="font-medium text-sm">Auditoría</span>
            </button>
        </div>
    </div>

    <!-- KPI Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 rounded-xl bg-blue-100 text-blue-600">
                    <span class="material-symbols-outlined">people</span>
                </div>
                <span class="text-green-600 text-xs font-bold flex items-center gap-1">
                    <span class="material-symbols-outlined text-xs">check_circle</span> Total
                </span>
            </div>
            <p class="text-xs text-qsp-black-500 uppercase tracking-widest font-medium mb-1">Total Usuarios</p>
            <p class="text-3xl font-bold text-qsp-black-800">{{ $totalUsuarios }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Registrados</p>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 rounded-xl bg-green-100 text-green-600">
                    <span class="material-symbols-outlined">verified</span>
                </div>
                <span class="text-green-600 text-xs font-bold flex items-center gap-1">
                    <span class="material-symbols-outlined text-xs">check_circle</span> {{ round(($usuariosActivos / max(1, $totalUsuarios)) * 100) }}%
                </span>
            </div>
            <p class="text-xs text-qsp-black-500 uppercase tracking-widest font-medium mb-1">Verificados</p>
            <p class="text-3xl font-bold text-qsp-black-800">{{ $usuariosActivos }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Email verificado</p>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 rounded-xl bg-orange-100 text-orange-600">
                    <span class="material-symbols-outlined">person_off</span>
                </div>
                <span class="text-orange-600 text-xs font-bold flex items-center gap-1">
                    <span class="material-symbols-outlined text-xs">info</span> {{ round(($usuariosInactivos / max(1, $totalUsuarios)) * 100) }}%
                </span>
            </div>
            <p class="text-xs text-qsp-black-500 uppercase tracking-widest font-medium mb-1">Sin Verificar</p>
            <p class="text-3xl font-bold text-qsp-black-800">{{ $usuariosInactivos }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Pendientes</p>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 rounded-xl bg-purple-100 text-purple-600">
                    <span class="material-symbols-outlined">admin_panel_settings</span>
                </div>
                <span class="text-purple-600 text-xs font-bold flex items-center gap-1">
                    <span class="material-symbols-outlined text-xs">folder</span> {{ $rolesCount }}
                </span>
            </div>
            <p class="text-xs text-qsp-black-500 uppercase tracking-widest font-medium mb-1">Roles</p>
            <p class="text-3xl font-bold text-qsp-black-800">{{ $rolesCount }}</p>
            <p class="text-xs text-qsp-black-500 mt-1">Roles del sistema</p>
        </div>
    </div>

    <!-- Lista de Usuarios -->
    <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
        <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-qsp-green-600">people</span>
            Usuarios del Sistema
        </h3>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-qsp-green-100">
                        <th class="text-left py-3 px-4 text-sm font-semibold text-qsp-black-700">Usuario</th>
                        <th class="text-left py-3 px-4 text-sm font-semibold text-qsp-black-700">Email</th>
                        <th class="text-left py-3 px-4 text-sm font-semibold text-qsp-black-700">Rol</th>
                        <th class="text-center py-3 px-4 text-sm font-semibold text-qsp-black-700">Estado</th>
                        <th class="text-left py-3 px-4 text-sm font-semibold text-qsp-black-700">Registro</th>
                        <th class="text-center py-3 px-4 text-sm font-semibold text-qsp-black-700">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(\App\Models\User::with('roles')->latest()->get() as $usuario)
                        <tr class="border-b border-qsp-green-50 hover:bg-qsp-green-50 transition-colors">
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 bg-qsp-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                                        <span class="material-symbols-outlined text-qsp-green-600 text-sm">person</span>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-qsp-black-800">{{ $usuario->name }}</p>
                                        <p class="text-xs text-qsp-black-500">{{ $usuario->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-sm text-qsp-black-600">{{ $usuario->email }}</td>
                            <td class="py-3 px-4">
                                @if($usuario->roles->isNotEmpty())
                                    <span class="px-2 py-1 bg-qsp-green-100 text-qsp-green-700 text-xs font-semibold rounded-full">
                                        {{ $usuario->roles->first()->name }}
                                    </span>
                                @else
                                    <span class="text-sm text-qsp-black-500">Sin rol</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($usuario->email_verified_at)
                                    <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">Verificado</span>
                                @else
                                    <span class="px-3 py-1 bg-orange-100 text-orange-700 text-xs font-semibold rounded-full">Pendiente</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-sm text-qsp-black-600">
                                {{ $usuario->created_at->format('d/m/Y') }}
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex items-center justify-center gap-2">
                                    <button class="p-1.5 text-qsp-black-500 hover:text-qsp-green-600 hover:bg-qsp-green-100 rounded transition" title="Ver">
                                        <span class="material-symbols-outlined text-sm">visibility</span>
                                    </button>
                                    <button class="p-1.5 text-qsp-black-500 hover:text-blue-600 hover:bg-blue-100 rounded transition" title="Editar">
                                        <span class="material-symbols-outlined text-sm">edit</span>
                                    </button>
                                    <button class="p-1.5 text-qsp-black-500 hover:text-red-600 hover:bg-red-100 rounded transition" title="Eliminar">
                                        <span class="material-symbols-outlined text-sm">delete</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-qsp-black-500">
                                <span class="material-symbols-outlined text-4xl mb-2">inbox</span>
                                <p>No hay usuarios registrados</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
