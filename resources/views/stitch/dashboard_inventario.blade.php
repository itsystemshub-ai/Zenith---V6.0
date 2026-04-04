@extends('layouts.erp')

@section('title', 'Dashboard de Inventario Avanzado')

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
    .text-on-primary { color: var(--on-primary); }
    .bg-primary-container { background-color: var(--primary-container); }
    .text-on-primary-container { color: var(--on-primary-container); }
    .text-on-surface { color: var(--on-surface); }
    .text-on-surface-variant { color: var(--on-surface-variant); }
    .text-error { color: var(--error); }
    .bg-error-soft { background-color: rgba(176, 37, 0, 0.1); }
    .technical-table-row:nth-child(even) { background-color: var(--surface-container-low); }
</style>
@endpush

@section('erp-content')
<div class="space-y-8 max-w-[1600px] mx-auto font-['League_Spartan']">
    <!-- Encabezado Superior -->
    <header class="bg-surface-container-low p-8 rounded-xl border border-surface-container flex flex-col md:flex-row justify-between items-center">
        <div>
            <h2 class="text-3xl font-black italic text-stone-900 uppercase tracking-tighter">Inventario Avanzado</h2>
            <p class="text-xs text-stone-500 font-bold tracking-widest mt-1 uppercase">MAYOR DE REPUESTO LA CIMA, C.A.</p>
        </div>
        <div class="flex items-center gap-4 mt-4 md:mt-0">
            <div class="relative">
                <input class="bg-surface-container-lowest border-none rounded-lg pl-10 pr-4 py-2 text-sm w-80 focus:ring-2 focus:ring-primary/20 placeholder:text-stone-400 shadow-sm" placeholder="Buscar SKU o Nombre..." type="text"/>
                <span class="material-symbols-outlined absolute left-3 top-2 text-stone-400 text-lg">search</span>
            </div>
            <button class="bg-primary-container text-on-primary-container font-bold px-6 py-2.5 rounded-lg text-xs uppercase tracking-widest flex items-center gap-2 shadow-sm hover:opacity-90 transition-all active:scale-95">
                <span class="material-symbols-outlined text-sm">upload_file</span>
                Carga Masiva (Excel/TecDoc)
            </button>
        </div>
    </header>

    <!-- Indicadores KPI (Estilo Bento) -->
    <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Valor Total -->
        <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border-l-4 border-primary relative overflow-hidden group border border-surface-container">
            <div class="relative z-10">
                <p class="text-[10px] font-bold text-stone-500 uppercase tracking-widest mb-1">Valor Total del Stock</p>
                <h3 class="text-4xl font-black text-stone-900">$1,284,500.00</h3>
                <div class="mt-4 flex items-center text-primary font-bold text-xs">
                    <span class="material-symbols-outlined text-xs mr-1">trending_up</span>
                    +4.2% respecto al mes anterior
                </div>
            </div>
            <span class="material-symbols-outlined absolute -right-4 -bottom-4 text-9xl text-stone-100 pointer-events-none group-hover:text-primary/5 transition-colors">monetization_on</span>
        </div>
        <!-- Alerta de Stock Bajo -->
        <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border-l-4 border-error relative overflow-hidden group border border-surface-container">
            <div class="relative z-10">
                <p class="text-[10px] font-bold text-stone-500 uppercase tracking-widest mb-1">Ítems con bajo stock</p>
                <h3 class="text-4xl font-black text-error">42 Alertas</h3>
                <p class="mt-4 text-xs text-stone-500 font-medium">12 críticos en Almacén Principal</p>
            </div>
            <span class="material-symbols-outlined absolute -right-4 -bottom-4 text-9xl text-error/5 pointer-events-none">warning</span>
        </div>
        <!-- Pedidos Pendientes -->
        <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border-l-4 border-stone-800 relative overflow-hidden group border border-surface-container">
            <div class="relative z-10">
                <p class="text-[10px] font-bold text-stone-500 uppercase tracking-widest mb-1">Pedidos Pendientes</p>
                <h3 class="text-4xl font-black text-stone-900">18 Activos</h3>
                <p class="mt-4 text-xs text-stone-500 font-medium">8 listos para despacho hoy</p>
            </div>
            <span class="material-symbols-outlined absolute -right-4 -bottom-4 text-9xl text-stone-100 pointer-events-none">local_shipping</span>
        </div>
    </section>

    <!-- Filtros y Acciones -->
    <section class="flex flex-col md:flex-row gap-4 items-end justify-between bg-surface-container-low p-6 rounded-xl border border-surface-container">
        <div class="flex gap-6">
            <div class="space-y-2">
                <label class="text-[10px] font-bold text-stone-500 uppercase tracking-widest block">Filtrar por Categoría</label>
                <select class="bg-surface-container-lowest border-none rounded-lg text-sm px-4 py-2 w-48 focus:ring-2 focus:ring-primary/20 shadow-sm">
                    <option>Todas las categorías</option>
                    <option>Frenos</option>
                    <option>Motor</option>
                    <option>Suspensión</option>
                    <option>Eléctrico</option>
                </select>
            </div>
            <div class="space-y-2">
                <label class="text-[10px] font-bold text-stone-500 uppercase tracking-widest block">Estado de Stock</label>
                <div class="flex gap-2">
                    <button class="bg-primary text-on-primary text-[10px] font-bold px-3 py-2 rounded-lg uppercase tracking-wider">En Stock</button>
                    <button class="bg-surface-container-lowest text-stone-500 text-[10px] font-bold px-3 py-2 rounded-lg uppercase tracking-wider hover:bg-stone-200 shadow-sm">Crítico</button>
                    <button class="bg-surface-container-lowest text-stone-500 text-[10px] font-bold px-3 py-2 rounded-lg uppercase tracking-wider hover:bg-stone-200 shadow-sm">Sin Stock</button>
                </div>
            </div>
        </div>
        <div class="flex gap-2">
            <button class="p-2 bg-surface-container-lowest rounded-lg hover:bg-stone-200 transition-colors shadow-sm">
                <span class="material-symbols-outlined">filter_list</span>
            </button>
            <button class="p-2 bg-surface-container-lowest rounded-lg hover:bg-stone-200 transition-colors shadow-sm">
                <span class="material-symbols-outlined">download</span>
            </button>
        </div>
    </section>

    <!-- Tabla de Datos Técnicos -->
    <section class="bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden border border-stone-200/30">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-stone-900 text-stone-100">
                    <tr>
                        <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest">SKU / ID</th>
                        <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest">Descripción del Producto</th>
                        <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-center">Almacén Pral.</th>
                        <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-center">Suc. A</th>
                        <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-center">Suc. B</th>
                        <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest">Stock Total</th>
                        <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-right">Precio Mayorista</th>
                        <th class="px-6 py-4"></th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    <tr class="technical-table-row hover:bg-lime-50 transition-colors">
                        <td class="px-6 py-4 font-mono text-stone-500 text-xs">BP-4509-X</td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-stone-800">Pastillas de Freno Delanteras Cerámicas</div>
                            <div class="text-[10px] text-stone-400">Marca: Brembo | Ref: 2024-X4</div>
                        </td>
                        <td class="px-6 py-4 text-center font-medium">150</td>
                        <td class="px-6 py-4 text-center font-medium">45</td>
                        <td class="px-6 py-4 text-center font-medium">12</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-primary-container text-on-primary-container font-bold text-[10px]">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                                207 UNID
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right font-bold text-stone-900">$45.50</td>
                        <td class="px-6 py-4 text-right">
                            <button class="material-symbols-outlined text-stone-400 hover:text-primary transition-colors">more_vert</button>
                        </td>
                    </tr>
                    <tr class="technical-table-row hover:bg-lime-50 transition-colors">
                        <td class="px-6 py-4 font-mono text-stone-500 text-xs">OL-FIL-99</td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-stone-800">Filtro de Aceite Sintético Premium</div>
                            <div class="text-[10px] text-stone-400">Marca: Bosch | Ref: FIL-B-99</div>
                        </td>
                        <td class="px-6 py-4 text-center font-medium">12</td>
                        <td class="px-6 py-4 text-center font-medium">3</td>
                        <td class="px-6 py-4 text-center font-medium">0</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-error-soft text-error font-bold text-[10px]">
                                <span class="w-1.5 h-1.5 rounded-full bg-error"></span>
                                15 UNID (CRÍTICO)
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right font-bold text-stone-900">$12.90</td>
                        <td class="px-6 py-4 text-right">
                            <button class="material-symbols-outlined text-stone-400 hover:text-primary transition-colors">more_vert</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-stone-200 flex items-center justify-between">
            <p class="text-xs text-stone-500">Mostrando 2 de 1,250 productos</p>
            <div class="flex gap-2">
                <button class="px-3 py-1.5 text-xs font-bold border border-stone-200 rounded-lg hover:bg-stone-50 disabled:opacity-50" disabled="">Anterior</button>
                <button class="px-3 py-1.5 text-xs font-bold border border-stone-200 rounded-lg bg-stone-900 text-white shadow-md">1</button>
                <button class="px-3 py-1.5 text-xs font-bold border border-stone-200 rounded-lg hover:bg-stone-50">2</button>
                <button class="px-3 py-1.5 text-xs font-bold border border-stone-200 rounded-lg hover:bg-stone-50">Siguiente</button>
            </div>
        </div>
    </section>
</div>
@endsection
