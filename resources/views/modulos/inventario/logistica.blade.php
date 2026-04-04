@extends('layouts.erp')

@section('title', 'Seguimiento Logístico en Tiempo Real')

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
        --tertiary: #575c63;
        --tertiary-container: #f0f4fd;
    }
    .bg-surface-container-lowest { background-color: var(--surface-container-lowest); }
    .bg-surface-container-low { background-color: var(--surface-container-low); }
    .bg-surface-container-high { background-color: var(--surface-container-high); }
    .bg-primary { background-color: var(--primary); }
    .text-primary { color: var(--primary); }
    .text-on-primary { color: var(--on-primary); }
    .text-on-surface { color: var(--on-surface); }
    .text-on-surface-variant { color: var(--on-surface-variant); }
</style>
@endpush

@section('erp-content')
<div class="space-y-8 max-w-[1600px] mx-auto font-['League_Spartan']">
    <!-- Encabezado del Dashboard -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-8 gap-4">
        <div>
            <span class="text-primary font-bold tracking-widest uppercase text-xs mb-2 block">Seguimiento de Envío Activo</span>
            <h1 class="text-4xl md:text-5xl font-extrabold tracking-tighter text-on-surface">SHP-99283-TRK</h1>
            <p class="text-on-surface-variant text-sm mt-2 font-bold uppercase">Componentes CNC de Precisión • 2.4 Toneladas • Logística Prioritaria</p>
        </div>
        <div class="flex gap-2">
            <div class="bg-white px-4 py-3 rounded-lg border-l-4 border-primary shadow-sm border border-surface-container">
                <p class="text-[10px] uppercase font-bold text-stone-400 tracking-widest">ETA Calculada</p>
                <p class="text-xl font-black text-on-surface tracking-tight">14:20 <span class="text-sm font-normal text-stone-400">Hoy</span></p>
            </div>
            <div class="bg-white px-4 py-3 rounded-lg border-l-4 border-stone-300 shadow-sm border border-surface-container">
                <p class="text-[10px] uppercase font-bold text-stone-400 tracking-widest">Estado del Vehículo</p>
                <div class="flex items-center gap-2 mt-1">
                    <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                    <p class="text-sm font-bold text-on-surface uppercase">En Movimiento</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Rejilla de Diseño -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Sección del Mapa -->
        <div class="lg:col-span-8 bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm relative min-h-[500px] border border-surface-container">
            <div class="absolute top-4 left-4 z-10 flex flex-col gap-2">
                <div class="bg-stone-900/90 backdrop-blur text-white p-3 rounded-lg flex items-center gap-3">
                    <span class="material-symbols-outlined text-lime-400">navigation</span>
                    <div>
                        <p class="text-[10px] uppercase font-bold text-stone-400 tracking-widest">Ruta Actual</p>
                        <p class="text-xs font-medium">Autopista A8 • KM 242.5</p>
                    </div>
                </div>
            </div>
            <div class="w-full h-full bg-stone-100 flex items-center justify-center relative overflow-hidden">
                <img class="absolute inset-0 w-full h-full object-cover opacity-40 grayscale contrast-125" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBoY036Higoap9DncGinHoja2-3SROhwVLcLXVmCniQAFKodgU0Pq8gwdNiGWkWqilFpxn0d2AZZaKrDB_Z4dk649-JiK3ybYLV-WGnqaoZ_kJNtnT8e7wr8sgdGhTLoFJlN9Gh-3n1OurxpJ1E2V-SdG4RdXFmDBfrN87QpNfSdVwkQsbe7jCS7B5zqGqV1uoMDqwY5GlenZIjctSG6JiVNf0VW-RrnE15cQK5X1pUwa7gkQsjSM98ixWUf1qAXbKnBdywdqKkYQ" alt="Mapa">
                <div class="relative z-20">
                    <div class="bg-lime-400 p-2 rounded-full shadow-2xl flex items-center justify-center">
                        <span class="material-symbols-outlined text-stone-950 font-bold">local_shipping</span>
                    </div>
                    <div class="absolute -top-1 -right-1 w-3 h-3 bg-lime-400 rounded-full animate-ping"></div>
                </div>
            </div>
        </div>

        <!-- Cronología del Envío -->
        <div class="lg:col-span-4 flex flex-col gap-6">
            <div class="bg-white p-6 rounded-xl border border-surface-container shadow-sm">
                <h3 class="text-xs font-black uppercase tracking-widest text-stone-400 mb-6 flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">history</span> Ciclo de Vida del Envío
                </h3>
                <div class="space-y-6 relative">
                    <div class="absolute left-[11px] top-2 bottom-2 w-0.5 bg-stone-100"></div>
                    <div class="flex gap-4 relative z-10">
                        <div class="w-6 h-6 rounded-full bg-primary flex items-center justify-center ring-4 ring-white">
                            <span class="material-symbols-outlined text-[14px] text-white" style="font-variation-settings: 'FILL' 1;">check</span>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-on-surface uppercase">Empacado y Verificado</p>
                            <p class="text-xs text-stone-400">Oct 24, 08:30 • Almacén A-12</p>
                        </div>
                    </div>
                    <div class="flex gap-4 relative z-10">
                        <div class="w-6 h-6 rounded-full bg-primary flex items-center justify-center ring-4 ring-white">
                            <span class="material-symbols-outlined text-[14px] text-white" style="font-variation-settings: 'FILL' 1;">check</span>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-on-surface uppercase">Despachado</p>
                            <p class="text-xs text-stone-400">Oct 24, 10:15 • Puerta de Autoridad Portuaria 4</p>
                        </div>
                    </div>
                    <div class="flex gap-4 relative z-10">
                        <div class="w-6 h-6 rounded-full bg-primary ring-4 ring-lime-100 flex items-center justify-center">
                            <span class="material-symbols-outlined text-[14px] text-white animate-pulse">sync</span>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-primary uppercase font-black">En Tránsito</p>
                            <p class="text-xs text-stone-400 font-bold">Moviéndose actualmente • Velocidad: 84 km/h</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Documentación Digital -->
            <div class="bg-white p-6 rounded-xl border border-surface-container shadow-sm flex-grow">
                <h3 class="text-xs font-black uppercase tracking-widest text-stone-400 mb-4">Documentación Asegurada</h3>
                <div class="space-y-3">
                    <div class="bg-stone-50 p-3 rounded-lg flex items-center justify-between group hover:bg-lime-50 transition-colors cursor-pointer border border-stone-100">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-stone-400 group-hover:text-primary">description</span>
                            <div>
                                <p class="text-xs font-bold text-on-surface uppercase">Factura Comercial</p>
                                <p class="text-[10px] text-stone-400 uppercase">PDF • 1.2 MB</p>
                            </div>
                        </div>
                        <span class="material-symbols-outlined text-sm text-stone-300">download</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
