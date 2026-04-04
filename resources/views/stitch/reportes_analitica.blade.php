@extends('layouts.erp')

@section('title', 'Reportes y Analítica Predictiva')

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
    .bg-surface-container-lowest { background-color: var(--surface-container-lowest); }
    .bg-surface-container-low { background-color: var(--surface-container-low); }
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
    <header class="mb-10 flex flex-col md:flex-row justify-between items-end gap-6">
        <div>
            <span class="text-primary text-xs font-bold uppercase tracking-[0.2em] mb-2 block">Núcleo de Analítica del Sistema</span>
            <h1 class="text-4xl md:text-5xl font-extrabold tracking-tighter text-on-surface uppercase">
                Resumen de <span class="text-stone-400 font-light">Inteligencia de Negocios</span>
            </h1>
        </div>
        <div class="bg-stone-100 p-1 rounded-lg flex gap-1 border border-stone-200 shadow-sm">
            <button class="px-4 py-1.5 text-[10px] font-bold uppercase tracking-widest bg-primary text-white rounded-sm">Actual</button>
            <button class="px-4 py-1.5 text-[10px] font-bold uppercase tracking-widest text-stone-500 hover:bg-stone-50 transition-colors">Histórico</button>
        </div>
    </header>

    <!-- Rejilla KPI -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 relative z-10">
        <div class="bg-white border-l-4 border-primary p-6 shadow-sm border border-surface-container">
            <div class="flex justify-between items-start mb-4">
                <span class="text-stone-400 text-[10px] font-bold uppercase tracking-widest">Volumen Total de Ventas</span>
                <span class="text-primary text-xs font-bold">+12.4%</span>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-3xl font-black text-on-surface">$2,482,900</span>
                <span class="text-stone-400 text-xs">USD</span>
            </div>
        </div>
        <div class="bg-white border-l-4 border-stone-300 p-6 shadow-sm border border-surface-container">
            <div class="flex justify-between items-start mb-4">
                <span class="text-stone-400 text-[10px] font-bold uppercase tracking-widest">Rotación de Inventario</span>
                <span class="text-primary text-xs font-bold">+5.1%</span>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-3xl font-black text-on-surface">8.42</span>
                <span class="text-stone-400 text-xs uppercase">RAZÓN</span>
            </div>
        </div>
        <div class="bg-white border-l-4 border-stone-300 p-6 shadow-sm border border-surface-container">
            <div class="flex justify-between items-start mb-4">
                <span class="text-stone-400 text-[10px] font-bold uppercase tracking-widest">SKUs OEM Activos</span>
                <span class="text-red-600 text-xs font-bold">-0.8%</span>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-3xl font-black text-on-surface">14,208</span>
                <span class="text-stone-400 text-xs uppercase">UNID</span>
            </div>
        </div>
        <div class="bg-white border-l-4 border-primary p-6 shadow-sm border border-surface-container">
            <div class="flex justify-between items-start mb-4">
                <span class="text-stone-400 text-[10px] font-bold uppercase tracking-widest">Tiempo Prom. Cumplimiento</span>
                <span class="text-primary text-xs font-bold">-14.2%</span>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-3xl font-black text-on-surface">1.8</span>
                <span class="text-stone-400 text-xs uppercase">DÍAS</span>
            </div>
        </div>
    </div>

    <!-- Rejilla Bento -->
    <div class="grid grid-cols-12 gap-6 relative z-10">
        <!-- Velocidad de Demanda -->
        <div class="col-span-12 lg:col-span-8 bg-white p-8 border border-surface-container shadow-sm rounded-xl">
            <div class="flex justify-between items-start mb-8">
                <div>
                    <h3 class="text-on-surface font-bold text-lg uppercase">Velocidad de Demanda por Región</h3>
                    <p class="text-stone-400 text-xs">Análisis predictivo basado en trayectorias de pedidos actuales</p>
                </div>
            </div>
            <div class="h-64 flex items-end gap-2 border-l border-b border-stone-100 pl-4 pb-4">
                <div class="flex-1 bg-lime-100 hover:bg-lime-200 transition-colors group relative h-[40%]">
                    <div class="absolute bottom-0 w-full bg-primary h-1/2"></div>
                </div>
                <div class="flex-1 bg-lime-100 hover:bg-lime-200 transition-colors group relative h-[65%]">
                    <div class="absolute bottom-0 w-full bg-primary h-1/2"></div>
                </div>
                <div class="flex-1 bg-lime-100 hover:bg-lime-200 transition-colors group relative h-[85%]">
                    <div class="absolute bottom-0 w-full bg-primary h-1/2"></div>
                </div>
            </div>
        </div>

        <!-- Categorías Top -->
        <div class="col-span-12 lg:col-span-4 space-y-6">
            <div class="bg-white p-6 border border-surface-container shadow-sm rounded-xl">
                <h3 class="text-on-surface font-bold text-sm uppercase tracking-wider mb-6 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-lg">star</span>
                    Mejores Categorías OEM
                </h3>
                <div class="space-y-4">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-stone-100 rounded-sm flex items-center justify-center text-primary font-bold">01</div>
                        <div class="flex-1">
                            <p class="text-xs font-bold text-on-surface">Actuadores Hidráulicos</p>
                            <div class="w-full bg-stone-100 h-1 mt-1"><div class="bg-primary h-full w-[88%]"></div></div>
                        </div>
                        <span class="text-xs font-mono text-stone-400">2.4k</span>
                    </div>
                </div>
            </div>
            
            <div class="bg-primary text-on-primary p-6 rounded-xl shadow-lg">
                <h4 class="font-black text-2xl tracking-tighter leading-none mb-2 uppercase">Advertencia Técnica</h4>
                <p class="text-xs font-medium mb-4 opacity-90">La rotación de inventario en "Componentes de Chasis" ha caído por debajo del umbral crítico (2.1).</p>
                <button class="w-full py-2 bg-white text-primary text-[10px] font-bold uppercase tracking-[0.2em] rounded-sm hover:bg-stone-100 transition-colors shadow-md uppercase">Acción Requerida</button>
            </div>
        </div>
    </div>
</div>
@endsection
