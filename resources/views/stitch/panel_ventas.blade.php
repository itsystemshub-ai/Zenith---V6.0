@extends('layouts.erp')

@section('title', 'Panel de Ventas y CRM')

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
        --inverse-surface: #0c0e10;
    }
    .bg-inverse-surface { background-color: var(--inverse-surface); }
    .bg-surface-container-low { background-color: var(--surface-container-low); }
    .bg-surface-container-lowest { background-color: var(--surface-container-lowest); }
    .text-on-surface { color: var(--on-surface); }
    .text-on-surface-variant { color: var(--on-surface-variant); }
    .text-primary { color: var(--primary); }
    .bg-primary { background-color: var(--primary); }
    .bg-primary-container { background-color: var(--primary-container); }
    .text-on-primary-container { color: var(--on-primary-container); }
</style>
@endpush

@section('erp-content')
<div class="space-y-10 max-w-[1600px] mx-auto font-['League_Spartan']">
    <!-- Encabezado del Dashboard -->
    <div class="flex flex-col md:flex-row justify-between items-end mb-10 gap-6">
        <div>
            <h2 class="text-4xl font-black tracking-tighter text-on-surface uppercase">MAYOR DE REPUESTO <span class="text-primary">LA CIMA</span></h2>
            <div class="flex items-center gap-2 mt-1">
                <div class="w-12 h-[2px] bg-primary"></div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-stone-400">Dashboard de Ventas Forge Performance // 2024-Q3</p>
            </div>
        </div>
        <button class="flex items-center gap-3 bg-primary text-white px-6 py-3 rounded-lg font-bold text-sm uppercase tracking-widest hover:shadow-lg transition-all active:scale-95">
            <span class="material-symbols-outlined font-bold">add</span>
            Nueva Cotización
        </button>
    </div>

    <div class="grid grid-cols-12 gap-6">
        <!-- Resumen KPI -->
        <div class="col-span-12 lg:col-span-8 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-xl border-l-4 border-primary shadow-sm border border-surface-container">
                <p class="text-[10px] font-bold text-stone-400 uppercase tracking-[0.1em]">Volumen Total de Ventas</p>
                <div class="mt-4">
                    <h3 class="text-3xl font-black text-on-surface">$1.24M</h3>
                    <p class="text-primary text-xs font-bold mt-1">+12.4% vs mes anterior</p>
                </div>
            </div>
            <div class="bg-white p-6 rounded-xl border-l-4 border-stone-300 shadow-sm border border-surface-container">
                <p class="text-[10px] font-bold text-stone-400 uppercase tracking-[0.1em]">Prospectos Activos</p>
                <div class="mt-4">
                    <h3 class="text-3xl font-black text-on-surface">482</h3>
                    <p class="text-stone-400 text-xs font-bold mt-1">24 pendientes de validación</p>
                </div>
            </div>
            <div class="bg-white p-6 rounded-xl border-l-4 border-stone-300 shadow-sm border border-surface-container">
                <p class="text-[10px] font-bold text-stone-400 uppercase tracking-[0.1em]">Tasa de Éxito</p>
                <div class="mt-4">
                    <h3 class="text-3xl font-black text-on-surface">68.2%</h3>
                    <p class="text-stone-400 text-xs font-bold mt-1">Meta: 72%</p>
                </div>
            </div>
        </div>

        <!-- Estado del Pipeline -->
        <div class="col-span-12 lg:col-span-4 bg-white p-6 rounded-xl shadow-sm border border-surface-container relative overflow-hidden">
            <h4 class="text-sm font-bold text-on-surface uppercase mb-6 tracking-widest">Estado del Pipeline de Ventas</h4>
            <div class="space-y-4">
                <div class="relative">
                    <div class="flex justify-between text-[10px] font-bold text-stone-400 mb-1">
                        <span class="uppercase">Prospección</span>
                        <span class="text-primary">$420K</span>
                    </div>
                    <div class="w-full h-1.5 bg-stone-100 rounded-full overflow-hidden">
                        <div class="w-[85%] h-full bg-primary"></div>
                    </div>
                </div>
                <div class="relative">
                    <div class="flex justify-between text-[10px] font-bold text-stone-400 mb-1">
                        <span class="uppercase">Negociación</span>
                        <span class="text-on-surface">$185K</span>
                    </div>
                    <div class="w-full h-1.5 bg-stone-100 rounded-full overflow-hidden">
                        <div class="w-[45%] h-full bg-stone-400"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla de Cotizaciones Recientes -->
        <div class="col-span-12 lg:col-span-8 bg-white rounded-xl shadow-sm border border-surface-container overflow-hidden">
            <div class="p-6 border-b border-stone-100 flex justify-between items-center">
                <h4 class="text-sm font-bold text-on-surface uppercase tracking-widest">Actividad de Rendimiento Reciente</h4>
                <button class="text-xs text-stone-400 hover:text-on-surface transition-colors uppercase font-bold">Exportar CSV</button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-stone-50">
                        <tr>
                            <th class="px-6 py-4 text-[10px] font-black text-stone-400 uppercase tracking-widest">ID Cotización</th>
                            <th class="px-6 py-4 text-[10px] font-black text-stone-400 uppercase tracking-widest">Cliente</th>
                            <th class="px-6 py-4 text-[10px] font-black text-stone-400 uppercase tracking-widest">Valor</th>
                            <th class="px-6 py-4 text-[10px] font-black text-stone-400 uppercase tracking-widest">Estado</th>
                            <th class="px-6 py-4"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 text-sm">
                        <tr class="hover:bg-lime-50 transition-colors">
                            <td class="px-6 py-4 font-bold text-primary">#QC-99420</td>
                            <td class="px-6 py-4 font-semibold text-on-surface">AutoMundo S.A.</td>
                            <td class="px-6 py-4 font-bold">$24,500.00</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded text-[10px] font-bold bg-lime-100 text-lime-700 uppercase">Enviado</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <button class="text-stone-300 hover:text-primary"><span class="material-symbols-outlined text-sm">more_vert</span></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Mejores Vendedores -->
        <div class="col-span-12 lg:col-span-4 space-y-6">
            <div class="bg-white p-6 rounded-xl border border-surface-container shadow-sm">
                <h4 class="text-sm font-bold text-on-surface uppercase tracking-widest mb-6">Mejores Vendedores</h4>
                <div class="space-y-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-stone-100 rounded-lg flex items-center justify-center font-bold text-primary">CR</div>
                            <div>
                                <p class="text-xs font-bold text-on-surface">Carlos Rodriguez</p>
                                <p class="text-[10px] text-stone-400">12 Tratos Cerrados</p>
                            </div>
                        </div>
                        <p class="text-xs font-black text-primary">$242K</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-primary text-on-primary p-6 rounded-xl relative overflow-hidden group cursor-pointer shadow-lg">
                <div class="absolute -right-4 -bottom-4 opacity-10 group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined text-8xl">factory</span>
                </div>
                <p class="text-[10px] font-black uppercase tracking-widest mb-2">Alerta del Sistema</p>
                <h5 class="text-lg font-black leading-tight uppercase">Bajo stock en Empacaduras de Alto Rendimiento.</h5>
                <p class="text-xs font-bold mt-2 opacity-80 uppercase">Ajuste tiempos de entrega para cotizaciones pendientes.</p>
            </div>
        </div>
    </div>
</div>
@endsection
