@extends('layouts.erp')

@section('title', 'Núcleo de Soporte Técnico')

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
        --error-container: #f95630;
    }
    .bg-surface { background-color: #f6f6f9; }
    .bg-surface-container-lowest { background-color: var(--surface-container-lowest); }
    .bg-surface-container-low { background-color: var(--surface-container-low); }
    .bg-surface-container-high { background-color: var(--surface-container-high); }
    .text-primary { color: var(--primary); }
    .text-primary-dim { color: var(--primary-dim); }
    .bg-primary { background-color: var(--primary); }
    .bg-primary-container { background-color: var(--primary-container); }
    .text-on-primary-container { color: var(--on-primary-container); }
    .text-on-surface { color: var(--on-surface); }
    .text-on-surface-variant { color: var(--on-surface-variant); }
</style>
@endpush

@section('erp-content')
<div class="space-y-8 max-w-[1600px] mx-auto font-['League_Spartan']">
    <!-- Encabezado de Página -->
    <div class="flex flex-col md:flex-row justify-between items-end gap-6 mb-12">
        <div class="space-y-2">
            <span class="text-primary font-bold uppercase tracking-widest text-sm">Servicios Técnicos</span>
            <h1 class="text-6xl font-extrabold text-on-surface tracking-tighter">Núcleo de Soporte</h1>
        </div>
        <div class="flex gap-4">
            <div class="bg-surface-container-low p-4 rounded-lg flex items-center gap-4">
                <div class="w-2 h-2 rounded-full bg-lime-500 animate-pulse"></div>
                <span class="text-sm font-semibold text-on-surface-variant uppercase tracking-tighter">Nodo IA Activo</span>
            </div>
        </div>
    </div>

    <!-- Rejilla Bento -->
    <div class="grid grid-cols-12 gap-6">
        <!-- Chat de Compatibilidad IA -->
        <div class="col-span-12 lg:col-span-8 space-y-6">
            <section class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm flex flex-col h-[600px] border border-surface-container">
                <div class="bg-stone-900 p-6 flex justify-between items-center">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-lime-400">smart_toy</span>
                        <h3 class="text-xl font-bold text-white tracking-tight">Motor de Compatibilidad IA</h3>
                    </div>
                    <span class="text-[10px] text-stone-500 tracking-widest uppercase">Sistema v4.02</span>
                </div>
                <div class="flex-grow p-8 space-y-6 overflow-y-auto bg-stone-50">
                    <div class="flex gap-4 max-w-2xl">
                        <div class="w-8 h-8 rounded bg-lime-400 flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-stone-900 text-sm">bolt</span>
                        </div>
                        <div class="bg-white p-4 rounded-xl rounded-tl-none border border-surface-container-high shadow-sm">
                            <p class="text-sm leading-relaxed text-on-surface">Sistema inicializado. Por favor, proporcione un **VIN** o **Número de Parte** para verificar la compatibilidad de instalación y las restricciones técnicas.</p>
                        </div>
                    </div>
                    <div class="flex gap-4 max-w-2xl ml-auto flex-row-reverse">
                        <div class="w-8 h-8 rounded bg-stone-800 flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-white text-sm">person</span>
                        </div>
                        <div class="bg-stone-900 p-4 rounded-xl rounded-tr-none text-white shadow-sm">
                            <p class="text-sm">Validar parte LC-9981-TX para VIN: 1FTFW1RG4KFA1****</p>
                        </div>
                    </div>
                    <div class="flex gap-4 max-w-2xl">
                        <div class="w-8 h-8 rounded bg-lime-400 flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-stone-900 text-sm">bolt</span>
                        </div>
                        <div class="bg-white p-4 rounded-xl rounded-tl-none border border-surface-container-high shadow-sm">
                            <p class="text-sm leading-relaxed text-on-surface mb-3">Analizando metadatos para **Actuador de Carga Pesada (LC-9981-TX)** contra arquitectura de **Ford Raptor 2019**...</p>
                            <div class="bg-primary-container/20 border-l-4 border-primary p-3 rounded-r">
                                <span class="text-xs font-bold text-primary-dim uppercase block mb-1">Coincidencia de Compatibilidad: 98%</span>
                                <p class="text-xs text-on-primary-container italic">Soporte de montaje requerido: MB-44A (No incluido en el kit estándar).</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="p-6 border-t border-surface-container bg-white">
                    <div class="flex gap-3">
                        <input class="flex-grow bg-surface-container-low border-none rounded-lg px-6 py-4 text-sm focus:ring-2 focus:ring-primary/20 placeholder:text-stone-400" placeholder="Ingrese Código de Parte o VIN..." type="text"/>
                        <button class="bg-primary text-on-primary px-8 py-4 rounded-lg font-bold text-sm tracking-widest flex items-center gap-2 hover:bg-primary-dim transition-all active:scale-95">
                            <span>ANALIZAR</span>
                            <span class="material-symbols-outlined text-sm">send</span>
                        </button>
                    </div>
                </div>
            </section>
            
            <div class="grid grid-cols-2 gap-6">
                <div class="bg-surface-container-low p-6 rounded-xl hover:bg-surface-container-high transition-colors group cursor-pointer">
                    <div class="flex justify-between items-start mb-4">
                        <span class="material-symbols-outlined text-3xl text-primary">schema</span>
                        <span class="material-symbols-outlined text-stone-400 group-hover:text-primary">arrow_outward</span>
                    </div>
                    <h4 class="text-lg font-bold tracking-tight mb-1">Esquemas Técnicos</h4>
                    <p class="text-xs text-on-surface-variant uppercase tracking-widest">Vistas Explosionadas y Cableado</p>
                </div>
                <div class="bg-stone-950 p-6 rounded-xl group cursor-pointer">
                    <div class="flex justify-between items-start mb-4">
                        <span class="material-symbols-outlined text-3xl text-lime-400">menu_book</span>
                        <span class="material-symbols-outlined text-stone-600 group-hover:text-lime-400">arrow_outward</span>
                    </div>
                    <h4 class="text-lg font-bold tracking-tight text-white mb-1">Guías de Instalación</h4>
                    <p class="text-[10px] text-stone-500 uppercase tracking-[0.2em]">Biblioteca de PDFs Paso a Paso</p>
                </div>
            </div>
        </div>

        <!-- Barra Lateral Derecha -->
        <div class="col-span-12 lg:col-span-4 space-y-6">
            <!-- Gestión de RMA -->
            <section class="bg-white rounded-xl shadow-sm overflow-hidden border border-surface-container">
                <div class="p-6 border-b border-surface-container flex justify-between items-center">
                    <h3 class="font-bold text-sm uppercase tracking-widest">RMAs Activos</h3>
                    <span class="bg-red-100 text-red-700 px-2 py-1 text-[10px] font-bold rounded uppercase">2 URGENTES</span>
                </div>
                <div class="divide-y divide-surface-container">
                    <div class="p-4 hover:bg-stone-50 transition-colors cursor-pointer">
                        <div class="flex justify-between mb-1">
                            <span class="text-xs font-bold text-on-surface">RMA-4491-TX</span>
                            <span class="text-[10px] font-bold text-stone-400">14/02/24</span>
                        </div>
                        <div class="text-xs text-on-surface-variant mb-2">Falla de Bomba Hidráulica</div>
                        <div class="flex items-center gap-2">
                            <div class="h-1.5 w-full bg-stone-100 rounded-full overflow-hidden">
                                <div class="h-full bg-primary w-[65%]"></div>
                            </div>
                            <span class="text-[9px] font-bold text-primary uppercase">EN TRÁNSITO</span>
                        </div>
                    </div>
                    <div class="p-4 hover:bg-stone-50 transition-colors cursor-pointer">
                        <div class="flex justify-between mb-1">
                            <span class="text-xs font-bold text-on-surface">RMA-8820-P</span>
                            <span class="text-[10px] font-bold text-stone-400">10/02/24</span>
                        </div>
                        <div class="text-xs text-on-surface-variant mb-2">Error de Calibración</div>
                        <div class="flex items-center gap-2">
                            <div class="h-1.5 w-full bg-stone-100 rounded-full overflow-hidden">
                                <div class="h-full bg-red-600 w-[100%]"></div>
                            </div>
                            <span class="text-[9px] font-bold text-red-600 uppercase">ACCIÓN REQUERIDA</span>
                        </div>
                    </div>
                </div>
                <button class="w-full py-4 text-[10px] font-bold uppercase tracking-widest text-primary border-t border-surface-container hover:bg-primary-container/10 transition-colors">Ver Todas las Devoluciones</button>
            </section>

            <!-- Formulario de Ticket de Soporte -->
            <section class="bg-surface-container-low p-8 rounded-xl border border-outline-variant/15">
                <h3 class="text-2xl font-extrabold tracking-tighter mb-6">Abrir Ticket</h3>
                <div class="space-y-4">
                    <div>
                        <label class="uppercase text-[10px] font-bold text-stone-500 tracking-widest block mb-2">Categoría del Problema</label>
                        <select class="w-full bg-white border-none rounded-md px-4 py-3 text-sm focus:ring-1 focus:ring-primary">
                            <option>Reclamo de Garantía</option>
                            <option>Asistencia Técnica</option>
                            <option>Actualización de Software/Firmware</option>
                        </select>
                    </div>
                    <div>
                        <label class="uppercase text-[10px] font-bold text-stone-500 tracking-widest block mb-2">Reporte Detallado</label>
                        <textarea class="w-full bg-white border-none rounded-md px-4 py-3 text-sm focus:ring-1 focus:ring-primary placeholder:text-stone-300" placeholder="Describa la falla mecánica o el código de error..." rows="3"></textarea>
                    </div>
                    <button class="w-full bg-stone-900 text-white py-4 font-bold text-xs uppercase tracking-[0.2em] rounded-md hover:bg-primary transition-all">Enviar Ticket Técnico</button>
                </div>
            </section>

            <!-- Acceso Directo a Expertos -->
            <section class="bg-primary-container p-6 rounded-xl relative overflow-hidden group">
                <div class="relative z-10">
                    <span class="text-[10px] font-black text-on-primary-fixed-variant uppercase tracking-widest mb-2 block">Acceso Directo</span>
                    <h3 class="text-xl font-bold text-on-primary-container tracking-tight leading-tight mb-4">Conecte con Ingenieros Senior</h3>
                    <div class="flex -space-x-2 mb-6">
                        <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuAyTz2oP_EoCZDpfqM9QvssZadPYUCWQNkzmjV8ZsE-Sv8RuBWoPsdtmVCXotgPs_DZNcLInqPjOAF_dwENf2Fb-wL9Zljf78jl7Aw48t3Hr8LTaaOvkWUpasnW_iSCWM04f-thMIQKci7qzeBVSELXMYn5dcwbicgJ25lt96YokBNgSXSRoKyr9FrqiI90G1tgTLNXd_cTJqH9AcQE7jBH5B-0zMYzl8xcoH-J65yyM3CKd09EwsVAMeUA4t2aLnk0TPI2c7cdBw" alt="Ingeniero" class="w-8 h-8 rounded-full border-2 border-primary-container">
                        <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuDBxPPiXwiUxHznRUspk3v-axqRZ6rFrkfPKaBH7TH5cqHr8d80hRChAAGGDrUjscIqGI0gOO7JnYfFBJsASUgJMaL5bHknIdEFV7QW_wbQAYVHtD5VVWCaT_6gmgp9lIkPeuYa2obRaThiLl340xAKyNpwqGYbvA2GNUOQtJT4o4osc4K13xgI-cUroUvOw_hT8CIz9628jfLYU_Uk48e-Ogk8QGkpHsGiPfvOCHIGny1Xh4GD8opHvwHz1w79ivk0U9TYtFsbWA" alt="Ingeniera" class="w-8 h-8 rounded-full border-2 border-primary-container">
                        <div class="w-8 h-8 rounded-full border-2 border-primary-container bg-primary-dim text-[10px] text-white flex items-center justify-center font-bold">+12</div>
                    </div>
                    <button class="flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-on-primary-fixed-variant hover:gap-4 transition-all">
                        Entrar al Foro de la Comunidad
                        <span class="material-symbols-outlined text-sm">trending_flat</span>
                    </button>
                </div>
                <div class="absolute -right-8 -bottom-8 opacity-10 group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined text-[120px]">engineering</span>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
