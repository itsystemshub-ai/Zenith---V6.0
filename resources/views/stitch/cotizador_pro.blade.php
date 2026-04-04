@extends('layouts.erp')

@section('title', 'Cotizador Pro - Módulo de Licitaciones')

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
    .bg-surface-container-low { background-color: var(--surface-container-low); }
    .bg-surface-container-lowest { background-color: var(--surface-container-lowest); }
    .bg-surface-container-high { background-color: var(--surface-container-high); }
    .bg-surface-container-highest { background-color: var(--surface-container-highest); }
    .bg-primary { background-color: var(--primary); }
    .text-primary { color: var(--primary); }
    .text-on-primary { color: var(--on-primary); }
    .bg-primary-container { background-color: var(--primary-container); }
    .text-on-primary-container { color: var(--on-primary-container); }
    .text-on-surface { color: var(--on-surface); }
    .text-on-surface-variant { color: var(--on-surface-variant); }
    .text-error { color: var(--error); }
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #444; border-radius: 10px; }
</style>
@endpush

@section('erp-content')
<div class="space-y-8 max-w-[1600px] mx-auto font-['League_Spartan']">
    <!-- Sección de Cabecera -->
    <section class="flex flex-col md:flex-row justify-between items-end gap-6 bg-surface-container-low p-8 rounded-xl border border-surface-container">
        <div class="space-y-2">
            <span class="text-primary font-bold text-xs uppercase tracking-widest">Cotizador Pro</span>
            <h1 class="text-4xl font-extrabold tracking-tight text-on-surface">Módulo de Cotización Masiva</h1>
            <p class="text-on-surface-variant max-w-xl">Gestione licitaciones de alto volumen y cargue inventarios técnicos mediante procesamiento masivo de datos.</p>
        </div>
        <div class="flex gap-4">
            <button class="bg-surface-container-highest text-on-surface font-semibold px-6 py-3 rounded-lg flex items-center gap-2 hover:bg-stone-300 transition-all active:scale-95">
                <span class="material-symbols-outlined">upload_file</span>
                Cargar CSV/Excel
            </button>
            <button class="bg-primary text-on-primary font-bold px-8 py-3 rounded-lg flex items-center gap-2 hover:bg-primary-dim transition-all active:scale-95">
                <span class="material-symbols-outlined">add</span>
                Nueva Cotización
            </button>
        </div>
    </section>

    <!-- Indicadores KPI -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border-b-2 border-primary-container border border-surface-container">
            <div class="flex items-center justify-between mb-4">
                <span class="material-symbols-outlined text-primary">analytics</span>
                <span class="text-[10px] font-bold text-on-surface-variant uppercase tracking-tighter">Estado en Vivo</span>
            </div>
            <h4 class="text-3xl font-black text-on-surface">12</h4>
            <p class="text-on-surface-variant text-sm">Cotizaciones Ganadas</p>
        </div>
        <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-surface-container">
            <div class="flex items-center justify-between mb-4">
                <span class="material-symbols-outlined text-stone-500">pending_actions</span>
                <span class="text-[10px] font-bold text-on-surface-variant uppercase tracking-tighter">Cola de Espera</span>
            </div>
            <h4 class="text-3xl font-black text-on-surface">04</h4>
            <p class="text-on-surface-variant text-sm">Pendientes de Aprobación</p>
        </div>
        <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-surface-container">
            <div class="flex items-center justify-between mb-4">
                <span class="material-symbols-outlined text-error">warning</span>
                <span class="text-[10px] font-bold text-on-surface-variant uppercase tracking-tighter">Alertas</span>
            </div>
            <h4 class="text-3xl font-black text-error">01</h4>
            <p class="text-on-surface-variant text-sm">Error en Carga Masiva</p>
        </div>
    </div>

    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Tabla Principal -->
        <div class="flex-grow space-y-8">
            <div class="bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden border border-surface-container">
                <div class="p-6 border-b border-surface-container-high flex justify-between items-center">
                    <h3 class="font-bold text-lg">Listado de Licitaciones Recientes</h3>
                    <div class="flex gap-2">
                        <button class="p-2 text-on-surface-variant hover:bg-surface-container-low rounded"><span class="material-symbols-outlined">filter_list</span></button>
                        <button class="p-2 text-on-surface-variant hover:bg-surface-container-low rounded"><span class="material-symbols-outlined">search</span></button>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low text-on-surface-variant text-xs uppercase tracking-widest">
                                <th class="px-6 py-4">ID Cotización</th>
                                <th class="px-6 py-4">Cliente / Entidad</th>
                                <th class="px-6 py-4">Fecha</th>
                                <th class="px-6 py-4">Monto Total</th>
                                <th class="px-6 py-4">Estado</th>
                                <th class="px-6 py-4"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-container-high">
                            <tr class="hover:bg-surface-container-low transition-colors cursor-pointer group">
                                <td class="px-6 py-4 font-mono text-xs font-bold text-primary">QT-2023-8902</td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-on-surface">Minera del Norte S.A.</div>
                                    <div class="text-[10px] text-on-surface-variant uppercase">Licitación Maquinaria Pesada</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-on-surface-variant">24 Oct, 2023</td>
                                <td class="px-6 py-4 font-bold text-on-surface">$142,500.00</td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 bg-primary-container text-on-primary-container text-[10px] font-black uppercase rounded-sm">Ganada</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span class="material-symbols-outlined text-stone-300 group-hover:text-primary transition-colors">chevron_right</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-surface-container-low transition-colors cursor-pointer group">
                                <td class="px-6 py-4 font-mono text-xs font-bold text-primary">QT-2023-9114</td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-on-surface">Consorcio Energético Central</div>
                                    <div class="text-[10px] text-on-surface-variant uppercase">Repuestos Turbinas Hidráulicas</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-on-surface-variant">26 Oct, 2023</td>
                                <td class="px-6 py-4 font-bold text-on-surface">$89,240.50</td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 bg-surface-container-highest text-on-surface-variant text-[10px] font-black uppercase rounded-sm">Pendiente</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span class="material-symbols-outlined text-stone-300 group-hover:text-primary transition-colors">chevron_right</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Panel de Detalle Derecho -->
        <aside class="w-full lg:w-96 flex-shrink-0">
            <div class="bg-stone-900 text-stone-100 p-8 rounded-xl sticky top-24 shadow-2xl flex flex-col">
                <div class="flex justify-between items-start mb-6">
                    <h2 class="text-2xl font-black tracking-tight leading-tight">QT-2023-8902 <br/><span class="text-lime-400 text-xs uppercase tracking-widest">Vista de Detalle</span></h2>
                    <button class="text-stone-500 hover:text-white"><span class="material-symbols-outlined">close</span></button>
                </div>
                <div class="space-y-6 flex-1 overflow-y-auto pr-2 custom-scrollbar">
                    <section class="space-y-4">
                        <div class="flex justify-between items-end border-b border-stone-800 pb-2">
                            <span class="text-stone-500 text-[10px] uppercase font-bold tracking-widest">Cliente</span>
                            <span class="font-bold text-sm">Minera del Norte S.A.</span>
                        </div>
                        <div class="flex justify-between items-end border-b border-stone-800 pb-2">
                            <span class="text-stone-500 text-[10px] uppercase font-bold tracking-widest">Moneda</span>
                            <span class="font-bold text-sm">USD ($)</span>
                        </div>
                        <div class="flex justify-between items-end border-b border-stone-800 pb-2">
                            <span class="text-stone-500 text-[10px] uppercase font-bold tracking-widest">Estado</span>
                            <span class="bg-lime-400 text-stone-950 px-2 py-0.5 text-[10px] font-black uppercase">GANADA</span>
                        </div>
                    </section>
                    <section class="space-y-4 pt-4">
                        <h4 class="text-lime-400 text-xs uppercase tracking-widest border-l-2 border-lime-400 pl-3">Desglose de Artículos</h4>
                        <div class="space-y-3">
                            <div class="bg-stone-800/50 p-3 rounded space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-xs font-mono text-stone-400">SKU: IND-90-X1</span>
                                    <span class="text-xs font-bold text-lime-400">x150</span>
                                </div>
                                <p class="text-xs font-medium">Bujía Industrial de Alto Calibre Serie X</p>
                                <div class="flex justify-between text-xs pt-1 border-t border-stone-700">
                                    <span class="text-stone-500">Unidad: $450.00</span>
                                    <span class="font-black text-white">$67,500.00</span>
                                </div>
                            </div>
                        </div>
                    </section>
                    <section class="pt-6 border-t-2 border-stone-800">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-stone-500 text-xs font-bold">Subtotal</span>
                            <span class="text-white font-bold">$142,500.00</span>
                        </div>
                        <div class="flex justify-between items-center bg-lime-400/10 p-4 rounded border border-lime-400/20">
                            <span class="text-lime-400 text-sm font-black uppercase">Total General</span>
                            <span class="text-lime-400 text-xl font-black">$142,500.00</span>
                        </div>
                    </section>
                </div>
                <div class="mt-8 space-y-3">
                    <button class="w-full bg-lime-400 text-stone-950 font-black py-4 rounded-lg flex items-center justify-center gap-2 hover:bg-lime-300 transition-all active:scale-[0.97]">
                        <span class="material-symbols-outlined">shopping_cart_checkout</span>
                        CONVERTIR EN PEDIDO
                    </button>
                    <div class="grid grid-cols-2 gap-2">
                        <button class="bg-stone-800 text-white font-bold py-3 rounded-lg text-xs flex items-center justify-center gap-2 hover:bg-stone-700">
                            <span class="material-symbols-outlined text-sm">share</span>
                            COMPARTIR
                        </button>
                        <button class="bg-stone-800 text-white font-bold py-3 rounded-lg text-xs flex items-center justify-center gap-2 hover:bg-stone-700">
                            <span class="material-symbols-outlined text-sm">picture_as_pdf</span>
                            EXPORTAR PDF
                        </button>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection
