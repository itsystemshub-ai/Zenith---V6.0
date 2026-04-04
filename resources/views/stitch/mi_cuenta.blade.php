@extends('layouts.erp')

@section('title', 'Mi Cuenta - Portal B2B')

@push('styles')
<style>
    :root {
        --primary: #4a6400;
        --primary-dim: #405700;
        --on-primary: #deff95;
        --primary-container: #cbfc5c;
        --on-primary-container: #465f00;
        --surface-container-lowest: #ffffff;
        --surface-container-low: #f0f0f3;
        --surface-container: #e7e8eb;
        --surface-container-high: #e1e2e6;
        --surface-container-highest: #dbdde0;
        --on-surface: #2d2f31;
        --on-surface-variant: #5a5c5e;
        --error: #b02500;
    }
    .bg-surface-container-low { background-color: var(--surface-container-low); }
    .bg-surface-container-lowest { background-color: var(--surface-container-lowest); }
    .bg-primary { background-color: var(--primary); }
    .text-primary { color: var(--primary); }
    .text-on-surface { color: var(--on-surface); }
    .text-on-surface-variant { color: var(--on-surface-variant); }
</style>
@endpush

@section('erp-content')
<div class="space-y-12 max-w-[1600px] mx-auto font-['League_Spartan']">
    <!-- Sección de Encabezado -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
        <div>
            <span class="text-primary font-bold tracking-widest text-xs uppercase mb-2 block">Operaciones del Sistema</span>
            <h1 class="text-5xl font-black tracking-tighter text-on-surface uppercase">Comandante de Flota</h1>
            <p class="text-on-surface-variant mt-2 max-w-md">Logística en tiempo real, adquisición de repuestos y programación de mantenimiento.</p>
        </div>
        <div class="flex gap-4">
            <div class="bg-surface-container-low p-4 rounded-xl flex items-center gap-4 border border-surface-container shadow-sm">
                <div class="bg-primary text-on-primary w-12 h-12 rounded flex items-center justify-center">
                    <span class="material-symbols-outlined">local_shipping</span>
                </div>
                <div>
                    <p class="text-xs text-on-surface-variant font-bold uppercase tracking-tight">Envíos Activos</p>
                    <p class="text-2xl font-black">12 Unidades</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Rejilla Bento -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Gestión de Flota -->
        <section class="lg:col-span-8 bg-surface-container-low p-8 rounded-xl border border-surface-container">
            <div class="flex items-center justify-between mb-8">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary">airport_shuttle</span>
                    <h2 class="text-xl font-bold tracking-tight uppercase">Gestión de mi Flota</h2>
                </div>
                <button class="text-primary font-bold text-xs flex items-center gap-1 hover:underline">
                    VER TODOS LOS ACTIVOS <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </button>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Tarjeta de Vehículo 1 -->
                <div class="bg-surface-container-lowest p-6 rounded-lg shadow-sm border-b-2 border-primary-container group hover:border-primary transition-all border border-surface-container">
                    <div class="flex justify-between items-start mb-4">
                        <span class="bg-stone-100 text-stone-600 px-2 py-1 text-[10px] font-bold rounded uppercase">Activo</span>
                        <span class="material-symbols-outlined text-stone-300 group-hover:text-primary">more_vert</span>
                    </div>
                    <h3 class="font-bold text-lg">FLT-2024-01</h3>
                    <p class="text-xs text-on-surface-variant mb-4 font-bold">Camión Volvo FH16 Semi-Truck</p>
                    <div class="space-y-2 mb-6">
                        <div class="flex justify-between text-xs font-medium">
                            <span class="text-stone-400">Último Servicio</span>
                            <span>14 Oct 2023</span>
                        </div>
                        <div class="w-full bg-stone-100 h-1.5 rounded-full overflow-hidden">
                            <div class="bg-primary h-full w-[85%]"></div>
                        </div>
                        <p class="text-[10px] text-on-surface-variant text-right font-bold">Salud de Mantenimiento: 85%</p>
                    </div>
                    <button class="w-full py-2 bg-stone-50 text-on-surface text-xs font-bold rounded hover:bg-primary-container transition-colors border border-stone-200">BUSCAR REPUESTOS</button>
                </div>
                
                <!-- Tarjeta de Vehículo 2 -->
                <div class="bg-surface-container-lowest p-6 rounded-lg shadow-sm border-b-2 border-red-200 group hover:border-red-500 transition-all border border-surface-container">
                    <div class="flex justify-between items-start mb-4">
                        <span class="bg-red-50 text-red-600 px-2 py-1 text-[10px] font-bold rounded uppercase">Acción Requerida</span>
                        <span class="material-symbols-outlined text-stone-300 group-hover:text-red-500">more_vert</span>
                    </div>
                    <h3 class="font-bold text-lg">FLT-2024-09</h3>
                    <p class="text-xs text-on-surface-variant mb-4 font-bold">Scania R-Series 500</p>
                    <div class="space-y-2 mb-6">
                        <div class="flex justify-between text-xs font-medium">
                            <span class="text-stone-400">Último Servicio</span>
                            <span>22 Dic 2023</span>
                        </div>
                        <div class="w-full bg-stone-100 h-1.5 rounded-full overflow-hidden">
                            <div class="bg-red-600 h-full w-[15%]"></div>
                        </div>
                        <p class="text-[10px] text-red-600 text-right font-bold uppercase">Reparación Crítica Necesaria</p>
                    </div>
                    <button class="w-full py-2 bg-primary text-white text-xs font-bold rounded hover:opacity-90 transition-all">PEDIR KIT DE MOTOR</button>
                </div>
            </div>
        </section>

        <!-- Resumen de Cuenta Rápido -->
        <section class="lg:col-span-4 bg-stone-900 text-stone-100 p-8 rounded-xl flex flex-col justify-between shadow-xl">
            <div>
                <h2 class="text-xl font-bold tracking-tight uppercase text-[#A2D033] mb-6 font-['Manrope']">Perfil de la Cuenta</h2>
                <div class="space-y-6">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full overflow-hidden border-2 border-stone-700">
                            <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuA2diYSQBK83wrm3eiI-I1lPB7Hz0cKkkD6aWHnVIbLJcKOJmvaUwTZtxlcyIXIWtJhvlKQmW6Phu2zREwd5JoFAYjjJEafZyZ8nnX7UTm97BgO6TFTBrBpDmJjgUt9afDGed33Ls92Qqo9Y5GInbcWc9tsHYAvJ4Vwr4wvivMe16cgrPrmXPd3Bi6d5bl7DC33TNOt15fAazC4X6Q-XaSVXUIWxXYlt4f7LYtutmSE0RMRQohatl_jSotKiCVNy_womPa1easksg" alt="Gestor de Flota">
                        </div>
                        <div>
                            <p class="font-bold text-sm">Logística Industrial S.A.</p>
                            <p class="text-xs text-stone-500 uppercase">Socio OEM Nivel 1</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-stone-800 p-3 rounded">
                            <p class="text-[10px] text-stone-500 uppercase font-bold mb-1">Gasto Total</p>
                            <p class="text-lg font-black text-[#A2D033]">$142,500</p>
                        </div>
                        <div class="bg-stone-800 p-3 rounded">
                            <p class="text-[10px] text-stone-500 uppercase font-bold mb-1">Límite Crédito</p>
                            <p class="text-lg font-black text-stone-300">$50,000</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-8 border-t border-stone-800 pt-4">
                <a class="flex items-center justify-between p-3 hover:bg-stone-800 rounded transition-colors text-stone-400 hover:text-white" href="#">
                    <span class="text-xs font-bold uppercase tracking-widest">Detalles de Facturación</span>
                    <span class="material-symbols-outlined text-sm">chevron_right</span>
                </a>
                <a class="flex items-center justify-between p-3 hover:bg-stone-800 rounded transition-colors text-stone-400 hover:text-white" href="#">
                    <span class="text-xs font-bold uppercase tracking-widest">Miembros del Equipo</span>
                    <span class="material-symbols-outlined text-sm">chevron_right</span>
                </a>
            </div>
        </section>

        <!-- Historial de Cadena de Suministro -->
        <section class="lg:col-span-12">
            <div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm border border-surface-container">
                <div class="px-8 py-6 bg-surface-container-high flex flex-col md:flex-row justify-between items-center gap-4">
                    <h2 class="text-xl font-bold tracking-tight uppercase">Historial de Cadena de Suministro</h2>
                    <div class="flex gap-2">
                        <button class="px-4 py-2 bg-white text-xs font-bold rounded-lg border border-stone-200 hover:bg-stone-50 transition-all">Todos</button>
                        <button class="px-4 py-2 bg-white text-xs font-bold rounded-lg border border-stone-200 hover:bg-stone-50 transition-all">Pendientes</button>
                        <button class="px-4 py-2 bg-white text-xs font-bold rounded-lg border border-stone-200 hover:bg-stone-50 transition-all">Enviados</button>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-stone-50 text-stone-400 text-[10px] uppercase font-black tracking-widest border-b border-stone-100">
                                <th class="px-8 py-4">No. Referencia</th>
                                <th class="px-8 py-4">Fecha</th>
                                <th class="px-8 py-4">Estado</th>
                                <th class="px-8 py-4">ID Activo</th>
                                <th class="px-8 py-4 text-right">Valoración</th>
                                <th class="px-8 py-4 text-center">Documentación</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            <tr class="border-b border-stone-100 hover:bg-lime-50 transition-colors">
                                <td class="px-8 py-6 font-bold uppercase">#ORD-99021-X</td>
                                <td class="px-8 py-6 text-stone-500">14 May, 2024</td>
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-2 text-primary">
                                        <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                                        <span class="font-bold uppercase text-xs">Enviado</span>
                                    </div>
                                </td>
                                <td class="px-8 py-6"><span class="bg-stone-100 px-2 py-1 rounded text-[10px] font-bold">FLT-2024-01</span></td>
                                <td class="px-8 py-6 text-right font-black">$4,290.00</td>
                                <td class="px-8 py-6 text-center">
                                    <button class="text-primary hover:bg-primary-container p-2 rounded transition-all">
                                        <span class="material-symbols-outlined text-lg">description</span>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection
