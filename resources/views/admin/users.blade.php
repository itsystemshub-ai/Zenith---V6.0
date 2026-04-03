@extends('layouts.erp')

@section('title', 'Usuarios')

@section('erp-content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Usuarios</h1>
                <p class="text-sm text-gray-500 mt-0.5">Gestión de usuarios del sistema</p>
            </div>
            <button
                class="px-4 py-2 bg-qsp-green-400 text-white rounded-lg hover:bg-qsp-green-600 transition font-medium flex items-center gap-2 shadow-md">
                <span class="material-symbols-outlined text-sm">person_add</span>
                Nuevo Usuario
            </button>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-blue-600">people</span>
                    </div>
                    <h4 class="font-semibold text-gray-800">Total Usuarios</h4>
                </div>
                <p class="text-3xl font-bold text-gray-900">{{ \App\Models\User::count() }}</p>
                <p class="text-xs text-gray-500 mt-1">Usuarios registrados</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-green-600">verified</span>
                    </div>
                    <h4 class="font-semibold text-gray-800">Verificados</h4>
                </div>
                <p class="text-3xl font-bold text-green-600">
                    {{ \App\Models\User::whereNotNull('email_verified_at')->count() }}
                </p>
                <p class="text-xs text-gray-500 mt-1">Email verificado</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 bg-purple-50 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-purple-600">admin_panel_settings</span>
                    </div>
                    <h4 class="font-semibold text-gray-800">Administradores</h4>
                </div>
                <p class="text-3xl font-bold text-purple-600">
                    {{ \Spatie\Permission\Models\Role::where('name', 'admin')->first()?->users->count() ?? 0 }}
                </p>
                <p class="text-xs text-gray-500 mt-1">Con rol admin</p>
            </div>
        </div>

        <!-- Tabla de Usuarios -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    <span class="material-symbols-outlined text-gray-600">people</span>
                    Listado de Usuarios
                </h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Usuario</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Rol</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Verificado</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Registrado</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach (\App\Models\User::with('roles')->latest()->get() as $user)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 bg-qsp-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                                            <span class="material-symbols-outlined text-qsp-green-600 text-sm">person</span>
                                        </div>
                                        <div>
                                            <p class="text-sm font-semibold text-gray-900">{{ $user->name }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $user->email }}</td>
                                <td class="px-6 py-4">
                                    @foreach ($user->roles as $role)
                                        <span
                                            class="px-2 py-1 bg-purple-100 text-purple-700 text-xs font-semibold rounded-full">
                                            {{ ucfirst($role->name) }}
                                        </span>
                                    @endforeach
                                </td>
                                <td class="px-6 py-4">
                                    @if ($user->email_verified_at)
                                        <span class="flex items-center gap-1 text-green-600 text-sm">
                                            <span class="material-symbols-outlined text-sm">check_circle</span>
                                            Verificado
                                        </span>
                                    @else
                                        <span class="text-gray-400 text-sm">No verificado</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $user->created_at->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <button
                                            class="p-2 text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded transition"
                                            title="Editar">
                                            <span class="material-symbols-outlined text-sm">edit</span>
                                        </button>
                                        <button
                                            class="p-2 text-gray-600 hover:text-red-600 hover:bg-red-50 rounded transition"
                                            title="Eliminar">
                                            <span class="material-symbols-outlined text-sm">delete</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
