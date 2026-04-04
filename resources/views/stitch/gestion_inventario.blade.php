@extends('layouts.erp')

@section('title', 'Gestión Detallada de Inventario')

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
        --outline: #757779;
        --error: #b02500;
    }
    .bg-surface-container-lowest { background-color: var(--surface-container-lowest); }
    .bg-surface-container-low { background-color: var(--surface-container-low); }
    .bg-surface-container-high { background-color: var(--surface-container-high); }
    .bg-primary { background-color: var(--primary); }
    .text-primary { color: var(--primary); }
    .bg-primary-container { background-color: var(--primary-container); }
    .text-on-primary-container { color: var(--on-primary-container); }
    .text-on-surface { color: var(--on-surface); }
    .text-on-surface-variant { color: var(--on-surface-variant); }
</style>
@endpush

@section('erp-content')
<div class="space-y-10 max-w-[1600px] mx-auto font-['League_Spartan']">
    <!-- Resumen Operativo -->
    <section class="grid grid-cols-1 md:grid-cols-12 gap-6 items-end">
        <div class="md:col-span-8">
            <span class="text-xs font-black text-primary tracking-[0.2em] uppercase">Resumen Operativo</span>
            <h2 class="text-5xl font-extrabold text-on-surface tracking-tighter -mt-2">Mayor de Repuesto La Cima</h2>
            <div class="flex gap-4 mt-6">
                <div class="flex flex-col">
                    <span class="text-[10px] font-bold text-stone-400 uppercase tracking-widest">Total SKUs</span>
                    <span class="text-2xl font-black text-on-surface">14,208</span>
                </div>
                <div class="w-px h-10 bg-stone-200"></div>
                <div class="flex flex-col">
                    <span class="text-[10px] font-bold text-stone-400 uppercase tracking-widest">Almacenes Activos</span>
                    <span class="text-2xl font-black text-on-surface">04</span>
                </div>
                <div class="w-px h-10 bg-stone-200"></div>
                <div class="flex flex-col">
                    <span class="text-[10px] font-bold text-stone-400 uppercase tracking-widest">Envíos Pendientes</span>
                    <span class="text-2xl font-black text-primary">12</span>
                </div>
            </div>
        </div>
        <div class="md:col-span-4 flex justify-end gap-3">
            <button class="px-6 py-3 bg-stone-200 text-stone-800 font-bold rounded-lg text-sm flex items-center gap-2 transition-transform active:scale-95 border border-stone-300">
                <span class="material-symbols-outlined text-sm">add_circle</span>
                Ajuste de Stock
            </button>
            <button class="px-6 py-3 bg-primary text-on-primary font-bold rounded-lg text-sm flex items-center gap-2 transition-transform active:scale-95">
                <span class="material-symbols-outlined text-sm">download</span>
                Recibir Envío
            </button>
        </div>
    </section>

    <!-- Rejilla Bento de Almacenes -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-6 mb-10">
        <!-- Tarjeta de Almacén Principal -->
        <div class="md:col-span-4 bg-surface-container-lowest p-6 rounded-xl shadow-sm relative overflow-hidden group border border-surface-container">
            <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                <span class="material-symbols-outlined text-8xl">warehouse</span>
            </div>
            <h3 class="text-sm font-bold text-primary uppercase tracking-widest mb-4">Distribución Primaria</h3>
            <div class="relative z-10">
                <p class="text-3xl font-black text-on-surface leading-tight">Sector A-Norte<br/>Sede Central</p>
                <div class="mt-6 flex items-center gap-4">
                    <div class="flex-1">
                        <div class="flex justify-between text-[10px] font-bold mb-1">
                            <span>CAPACIDAD</span>
                            <span>88%</span>
                        </div>
                        <div class="h-1.5 w-full bg-stone-100 rounded-full overflow-hidden">
                            <div class="h-full bg-primary" style="width: 88%"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-8 pt-6 border-t border-stone-100 flex justify-between items-center">
                <span class="text-xs font-semibold text-stone-400">Auditado hace 2h</span>
                <button class="text-xs font-bold text-primary flex items-center gap-1">Gestionar <span class="material-symbols-outlined text-xs">arrow_forward</span></button>
            </div>
        </div>

        <!-- Registro de Envíos -->
        <div class="md:col-span-5 bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-surface-container">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-sm font-bold text-on-surface uppercase tracking-widest">Registro de Envíos Entrantes</h3>
                <span class="px-2 py-1 bg-primary-container text-on-primary-container text-[10px] font-black rounded-sm uppercase">EN VIVO</span>
            </div>
            <div class="space-y-4">
                <div class="flex items-center gap-4 p-3 rounded-lg bg-surface-container-low border-l-4 border-primary">
                    <div class="w-10 h-10 rounded-lg bg-white flex items-center justify-center shadow-sm">
                        <span class="material-symbols-outlined text-primary">local_shipping</span>
                    </div>
                    <div class="flex-1">
                        <p class="text-xs font-bold text-on-surface uppercase">MOTO-PARTS-4492</p>
                        <p class="text-[10px] text-on-surface-variant font-bold">Llegada: 14:30 Hoy • 248 Ítems</p>
                    </div>
                    <span class="text-[10px] font-black text-primary uppercase">ENTRANTE</span>
                </div>
            </div>
        </div>

        <!-- Mapa de Zonificación -->
        <div class="md:col-span-3 bg-surface-container-high p-4 rounded-xl flex flex-col justify-between border border-surface-container">
            <div class="bg-surface-container-lowest rounded-lg flex-1 mb-4 flex flex-col items-center justify-center border-2 border-dashed border-stone-300">
                <span class="material-symbols-outlined text-4xl text-stone-300 mb-2">map</span>
                <p class="text-[10px] font-bold text-stone-400 uppercase">MAPA DE ZONIFICACIÓN</p>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div class="p-3 bg-white rounded-lg shadow-sm">
                    <p class="text-[10px] font-bold text-stone-400 uppercase">Zona A</p>
                    <p class="text-sm font-black text-primary">Óptimo</p>
                </div>
                <div class="p-3 bg-white rounded-lg shadow-sm">
                    <p class="text-[10px] font-bold text-stone-400 uppercase">Zona B</p>
                    <p class="text-sm font-black text-red-600">Al Límite</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de Inventario de Alta Densidad -->
    <section class="bg-surface-container-lowest rounded-xl shadow-sm border border-surface-container overflow-hidden">
        <div class="p-6 border-b border-stone-100 flex justify-between items-center">
            <div class="flex items-center gap-4">
                <h3 class="text-lg font-black text-on-surface uppercase tracking-tight">Libro de Inventario</h3>
                <div class="flex gap-2">
                    <span class="px-3 py-1 rounded-full bg-primary-container text-on-primary-container text-[10px] font-bold">En Stock (11,402)</span>
                    <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-[10px] font-bold">Stock Bajo (104)</span>
                </div>
            </div>
            <div class="flex gap-2">
                <button class="p-2 border border-stone-200 rounded-lg hover:bg-stone-50"><span class="material-symbols-outlined text-sm">filter_list</span></button>
                <button class="p-2 border border-stone-200 rounded-lg hover:bg-stone-50"><span class="material-symbols-outlined text-sm">sort</span></button>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-stone-50 border-b border-stone-100">
                        <th class="px-6 py-4 text-[10px] font-black text-stone-400 uppercase tracking-widest">ID de Parte / SKU</th>
                        <th class="px-6 py-4 text-[10px] font-black text-stone-400 uppercase tracking-widest">Nombre del Componente</th>
                        <th class="px-6 py-4 text-[10px] font-black text-stone-400 uppercase tracking-widest">Ubicación Almacén</th>
                        <th class="px-6 py-4 text-[10px] font-black text-stone-400 uppercase tracking-widest">Stock Actual</th>
                        <th class="px-6 py-4 text-[10px] font-black text-stone-400 uppercase tracking-widest text-right"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    <tr class="hover:bg-lime-50 transition-colors">
                        <td class="px-6 py-4">
                            <p class="text-xs font-black text-on-surface uppercase">CIMA-77291-X</p>
                            <p class="text-[9px] text-stone-400 font-bold uppercase">Disco de Freno Pro-Series</p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-xs font-medium text-on-surface">Rotor Delantero Ventilado (320mm)</p>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 bg-stone-100 rounded text-[10px] font-bold text-stone-600">A-NORTE-042-B</span>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-xs font-black text-on-surface">1,420 <span class="text-[9px] font-normal text-stone-400 ml-1">UNID</span></p>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <button class="p-2 text-stone-300 hover:text-primary"><span class="material-symbols-outlined text-sm">more_vert</span></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
