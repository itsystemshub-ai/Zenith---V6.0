@extends('layouts.erp')

@section('title', 'Directorio de Clientes B2B')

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
    .bg-surface-container { background-color: var(--surface-container); }
    .bg-surface-container-high { background-color: var(--surface-container-high); }
    .bg-primary { background-color: var(--primary); }
    .bg-primary-container { background-color: var(--primary-container); }
    .text-primary { color: var(--primary); }
    .text-on-primary { color: var(--on-primary); }
    .text-on-primary-container { color: var(--on-primary-container); }
    .text-on-surface { color: var(--on-surface); }
    .text-on-surface-variant { color: var(--on-surface-variant); }
    .text-error { color: var(--error); }
    .bg-error { background-color: var(--error); }
</style>
@endpush

@section('erp-content')
<div class="space-y-10 max-w-[1600px] mx-auto font-['League_Spartan']">
    <!-- Sección de Encabezado -->
    <div class="flex flex-col md:flex-row justify-between items-end gap-6 mb-10">
        <div>
            <span class="text-primary font-bold text-xs uppercase tracking-widest mb-1 block">Directorio Comercial</span>
            <h2 class="text-5xl font-extrabold tracking-tighter text-on-surface">Libro de Clientes</h2>
        </div>
        <div class="flex gap-4">
            <button class="px-6 py-3 bg-stone-200 text-stone-800 text-sm font-bold tracking-tight rounded-lg hover:bg-stone-300 transition-all active:scale-95 flex items-center gap-2 border border-stone-300">
                <span class="material-symbols-outlined scale-75">filter_list</span>
                Filtros Avanzados
            </button>
            <button class="px-6 py-3 bg-primary text-on-primary text-sm font-bold tracking-tight rounded-lg hover:bg-primary-dim transition-all active:scale-95 flex items-center gap-2">
                <span class="material-symbols-outlined scale-75">person_add</span>
                Registrar Aliado
            </button>
        </div>
    </div>

    <!-- Rejilla de Métricas Bento -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
        <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border-l-4 border-primary border border-surface-container">
            <p class="text-[10px] font-bold text-stone-500 uppercase tracking-widest mb-2">Aliados Comerciales Activos</p>
            <p class="text-3xl font-black text-on-surface">1,402</p>
            <p class="text-[10px] text-primary font-bold mt-2 flex items-center gap-1">
                <span class="material-symbols-outlined text-xs">trending_up</span> 4.2% crecimiento
            </p>
        </div>
        <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-surface-container">
            <p class="text-[10px] font-bold text-stone-500 uppercase tracking-widest mb-2">Crédito Total Pendiente</p>
            <p class="text-3xl font-black text-on-surface">$2.4M</p>
            <div class="w-full bg-surface-container-high h-1 rounded-full mt-4 overflow-hidden">
                <div class="bg-primary w-[65%] h-full"></div>
            </div>
        </div>
        <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-surface-container">
            <p class="text-[10px] font-bold text-stone-500 uppercase tracking-widest mb-2">Facturas Pendientes</p>
            <p class="text-3xl font-black text-on-surface">84</p>
            <p class="text-[10px] text-error font-bold mt-2 flex items-center gap-1">
                <span class="material-symbols-outlined text-xs">warning</span> 12 alta prioridad
            </p>
        </div>
        <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-surface-container">
            <p class="text-[10px] font-bold text-stone-500 uppercase tracking-widest mb-2">Volumen Transaccional Mensual</p>
            <p class="text-3xl font-black text-on-surface">$894K</p>
            <p class="text-[10px] text-stone-400 font-medium mt-2 uppercase tracking-tight">Promedio: $4.2K</p>
        </div>
    </div>

    <!-- Contenedor de Directorio -->
    <div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm border border-surface-container">
        <!-- Encabezado de Tabla -->
        <div class="grid grid-cols-12 px-8 py-4 bg-surface-container text-[10px] font-black uppercase tracking-widest text-stone-500 border-b border-surface-container">
            <div class="col-span-4">Identidad del Aliado</div>
            <div class="col-span-2">Uso de Crédito</div>
            <div class="col-span-2 text-right pr-8">Gasto Histórico</div>
            <div class="col-span-2">Gestor de Cuenta</div>
            <div class="col-span-2 text-right">Acciones Rápidas</div>
        </div>

        <!-- Fila de Cliente 1 -->
        <div class="grid grid-cols-12 px-8 py-6 items-center border-b border-surface-container-low hover:bg-lime-50 transition-colors group">
            <div class="col-span-4 flex items-center gap-4">
                <div class="w-12 h-12 rounded bg-primary flex items-center justify-center text-on-primary">
                    <span class="material-symbols-outlined">build</span>
                </div>
                <div>
                    <h4 class="font-bold text-sm text-on-surface">Workshop Elite Santa Fe</h4>
                    <p class="text-xs text-stone-400">ID: W-10928 • Nivel: Platinum</p>
                    <div class="flex gap-2 mt-1">
                        <span class="px-2 py-0.5 bg-primary-container text-on-primary-container text-[9px] font-black rounded uppercase tracking-tighter">Destacado Activo</span>
                    </div>
                </div>
            </div>
            <div class="col-span-2">
                <div class="flex justify-between text-[10px] font-bold mb-1">
                    <span class="text-stone-400">78% Usado</span>
                    <span class="text-on-surface">$39,000 / $50,000</span>
                </div>
                <div class="w-full bg-surface-container-high h-1.5 rounded-full overflow-hidden">
                    <div class="bg-primary w-[78%] h-full"></div>
                </div>
            </div>
            <div class="col-span-2 text-right pr-8 font-mono font-bold text-on-surface">$142,500.00</div>
            <div class="col-span-2 flex items-center gap-2">
                <img class="w-6 h-6 rounded-full" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD0GnfUc4dUemRajgsoGPsQKEvAF939QYcHQ8AfTYIdDcoxdre3UjC_cvTMzHkthrFVqlrW19PnEwlXZj25BjVBKpuD4HoZRd5kx_QB2WJIyiGcH628RCvDHoAxx-1ZmwwYIfIAFLKE6h9aR_PSBErlJ2R-m5IBQwJYqrUHXoUqiFzYyGeRnhBm_vjluKJmDbqsfnrgqnlFKhwxD-jFuvVSDDlaffNHCIe8P_1y4VDcKBSNK1bkrPSiEp4TjQkniFSAXuvFiPC2LQ" alt="Gestor">
                <span class="text-xs font-medium">Elena R.</span>
            </div>
            <div class="col-span-2 flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                <button class="p-2 bg-white border border-stone-200 hover:border-primary rounded transition-colors text-stone-400 hover:text-primary shadow-sm">
                    <span class="material-symbols-outlined scale-90">visibility</span>
                </button>
                <button class="p-2 bg-white border border-stone-200 hover:border-primary rounded transition-colors text-stone-400 hover:text-primary shadow-sm">
                    <span class="material-symbols-outlined scale-90">receipt_long</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Paginación -->
    <div class="mt-8 flex justify-between items-center">
        <p class="text-xs text-stone-400 font-bold uppercase tracking-widest">Mostrando 1-4 de 1,402 aliados comerciales</p>
        <div class="flex gap-2">
            <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-stone-200 hover:bg-stone-50 transition-colors">
                <span class="material-symbols-outlined scale-75">chevron_left</span>
            </button>
            <button class="w-10 h-10 flex items-center justify-center rounded-lg bg-primary text-on-primary font-bold text-xs shadow-md">1</button>
            <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-stone-200 hover:bg-stone-50 transition-colors text-xs">2</button>
            <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-stone-200 hover:bg-stone-50 transition-colors">
                <span class="material-symbols-outlined scale-75">chevron_right</span>
            </button>
        </div>
    </div>
</div>

<!-- Botón Flotante de Exportación -->
<div class="fixed bottom-8 right-8 z-50">
    <button class="flex items-center gap-3 bg-stone-900 text-white py-4 px-8 rounded-full shadow-2xl hover:scale-105 active:scale-95 transition-all">
        <span class="material-symbols-outlined">download</span>
        <span class="font-bold text-sm tracking-tight uppercase">Exportar Libro (XLS)</span>
    </button>
</div>
@endsection
