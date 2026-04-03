@extends('layouts.erp')

@section('title', 'Seguridad del Sistema')

@section('erp-content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-qsp-black-800">Seguridad - <span class="text-qsp-green-600">Configuración</span></h1>
            <p class="text-sm text-qsp-black-500 mt-0.5">Políticas de seguridad, autenticación y protección del sistema</p>
        </div>
        <div class="flex items-center gap-3">
            <button class="px-4 py-2 bg-white border border-qsp-green-300 text-qsp-black-700 rounded-lg hover:bg-qsp-green-50 transition font-medium flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">refresh</span>
                Actualizar
            </button>
            <button class="px-4 py-2 bg-qsp-green-400 text-white rounded-lg hover:bg-qsp-green-600 transition font-medium flex items-center gap-2 shadow-md">
                <span class="material-symbols-outlined text-sm">security</span>
                Nueva Política
            </button>
        </div>
    </div>

    <!-- Estado de Seguridad -->
    <div class="bg-gradient-to-r from-qsp-green-500 to-qsp-green-600 rounded-xl shadow-lg p-6 text-white">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 bg-white/20 rounded-xl flex items-center justify-center">
                    <span class="material-symbols-outlined text-4xl">verified</span>
                </div>
                <div>
                    <h2 class="text-2xl font-bold">Sistema Seguro</h2>
                    <p class="text-white/80">Todas las políticas de seguridad están activas</p>
                </div>
            </div>
            <div class="text-right">
                <p class="text-sm text-white/70">Nivel de Seguridad</p>
                <p class="text-3xl font-bold">95%</p>
            </div>
        </div>
    </div>

    <!-- Políticas de Seguridad -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Contraseñas -->
        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-blue-600">password</span>
                </div>
                <h3 class="text-lg font-bold text-qsp-black-800">Contraseñas</h3>
            </div>
            <div class="space-y-3">
                <div class="flex items-center justify-between p-3 bg-qsp-green-50 rounded-lg">
                    <div>
                        <p class="font-medium text-qsp-black-800 text-sm">Longitud Mínima</p>
                        <p class="text-xs text-qsp-black-500">Requerido para nuevas contraseñas</p>
                    </div>
                    <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">8 caracteres</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-qsp-green-50 rounded-lg">
                    <div>
                        <p class="font-medium text-qsp-black-800 text-sm">Complejidad</p>
                        <p class="text-xs text-qsp-black-500">Mayúsculas, números y símbolos</p>
                    </div>
                    <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">Activada</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-qsp-green-50 rounded-lg">
                    <div>
                        <p class="font-medium text-qsp-black-800 text-sm">Expiración</p>
                        <p class="text-xs text-qsp-black-500">Días antes de requerir cambio</p>
                    </div>
                    <span class="px-3 py-1 bg-orange-100 text-orange-700 text-xs font-semibold rounded-full">90 días</span>
                </div>
            </div>
        </div>

        <!-- Autenticación -->
        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-green-600">lock</span>
                </div>
                <h3 class="text-lg font-bold text-qsp-black-800">Autenticación</h3>
            </div>
            <div class="space-y-3">
                <div class="flex items-center justify-between p-3 bg-qsp-green-50 rounded-lg">
                    <div>
                        <p class="font-medium text-qsp-black-800 text-sm">Doble Factor (2FA)</p>
                        <p class="text-xs text-qsp-black-500">Autenticación de dos factores</p>
                    </div>
                    <span class="px-3 py-1 bg-orange-100 text-orange-700 text-xs font-semibold rounded-full">Opcional</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-qsp-green-50 rounded-lg">
                    <div>
                        <p class="font-medium text-qsp-black-800 text-sm">Intentos Fallidos</p>
                        <p class="text-xs text-qsp-black-500">Bloqueo después de intentos</p>
                    </div>
                    <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full">5 intentos</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-qsp-green-50 rounded-lg">
                    <div>
                        <p class="font-medium text-qsp-black-800 text-sm">Timeout Sesión</p>
                        <p class="text-xs text-qsp-black-500">Minutos de inactividad</p>
                    </div>
                    <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">30 min</span>
                </div>
            </div>
        </div>

        <!-- Auditoría -->
        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-purple-600">fact_check</span>
                </div>
                <h3 class="text-lg font-bold text-qsp-black-800">Auditoría</h3>
            </div>
            <div class="space-y-3">
                <div class="flex items-center justify-between p-3 bg-qsp-green-50 rounded-lg">
                    <div>
                        <p class="font-medium text-qsp-black-800 text-sm">Logs de Acceso</p>
                        <p class="text-xs text-qsp-black-500">Registro de ingresos</p>
                    </div>
                    <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">Activado</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-qsp-green-50 rounded-lg">
                    <div>
                        <p class="font-medium text-qsp-black-800 text-sm">Logs de Cambios</p>
                        <p class="text-xs text-qsp-black-500">Auditoría de modificaciones</p>
                    </div>
                    <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">Activado</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-qsp-green-50 rounded-lg">
                    <div>
                        <p class="font-medium text-qsp-black-800 text-sm">Retención</p>
                        <p class="text-xs text-qsp-black-500">Días de almacenamiento</p>
                    </div>
                    <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full">365 días</span>
                </div>
            </div>
        </div>

        <!-- Protección -->
        <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-orange-600">shield</span>
                </div>
                <h3 class="text-lg font-bold text-qsp-black-800">Protección</h3>
            </div>
            <div class="space-y-3">
                <div class="flex items-center justify-between p-3 bg-qsp-green-50 rounded-lg">
                    <div>
                        <p class="font-medium text-qsp-black-800 text-sm">CSRF Protection</p>
                        <p class="text-xs text-qsp-black-500">Protección contra ataques CSRF</p>
                    </div>
                    <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">Activado</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-qsp-green-50 rounded-lg">
                    <div>
                        <p class="font-medium text-qsp-black-800 text-sm">XSS Protection</p>
                        <p class="text-xs text-qsp-black-500">Prevención de scripts maliciosos</p>
                    </div>
                    <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">Activado</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-qsp-green-50 rounded-lg">
                    <div>
                        <p class="font-medium text-qsp-black-800 text-sm">Rate Limiting</p>
                        <p class="text-xs text-qsp-black-500">Límite de peticiones</p>
                    </div>
                    <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">60/min</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Acciones de Seguridad -->
    <div class="bg-white rounded-xl shadow-md border border-qsp-green-100 p-6">
        <h3 class="text-lg font-bold text-qsp-black-800 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-qsp-green-600">security</span>
            Acciones de Seguridad
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <button class="p-4 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-xl hover:shadow-lg transition-shadow flex items-center gap-3">
                <span class="material-symbols-outlined text-2xl">backup</span>
                <div class="text-left">
                    <p class="font-semibold">Backup Seguridad</p>
                    <p class="text-xs text-white/80">Respaldar configuración</p>
                </div>
            </button>
            <button class="p-4 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl hover:shadow-lg transition-shadow flex items-center gap-3">
                <span class="material-symbols-outlined text-2xl">refresh</span>
                <div class="text-left">
                    <p class="font-semibold">Actualizar Políticas</p>
                    <p class="text-xs text-white/80">Revisar configuración</p>
                </div>
            </button>
            <button class="p-4 bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-xl hover:shadow-lg transition-shadow flex items-center gap-3">
                <span class="material-symbols-outlined text-2xl">download</span>
                <div class="text-left">
                    <p class="font-semibold">Exportar Logs</p>
                    <p class="text-xs text-white/80">Descargar auditoría</p>
                </div>
            </button>
        </div>
    </div>
</div>
@endsection
