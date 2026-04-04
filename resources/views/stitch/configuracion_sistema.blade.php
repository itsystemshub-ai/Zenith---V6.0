@extends('layouts.erp')

@section('title', 'Configuración Avanzada del Sistema')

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
        --outline-variant: #acadaf;
        --tertiary-container: #f0f4fd;
        --on-tertiary-container: #575c63;
        --primary-fixed-dim: #bded4f;
    }
    .bg-surface-container-lowest { background-color: var(--surface-container-lowest); }
    .bg-surface-container-low { background-color: var(--surface-container-low); }
    .bg-surface-container-high { background-color: var(--surface-container-high); }
    .bg-primary-container { background-color: var(--primary-container); }
    .bg-tertiary-container { background-color: var(--tertiary-container); }
    .bg-primary { background-color: var(--primary); }
    .text-primary { color: var(--primary); }
    .text-on-primary { color: var(--on-primary); }
    .text-on-primary-container { color: var(--on-primary-container); }
    .text-on-surface { color: var(--on-surface); }
    .text-on-surface-variant { color: var(--on-surface-variant); }
    .text-on-tertiary-container { color: var(--on-tertiary-container); }
    .accent-primary { accent-color: var(--primary); }
</style>
@endpush

@section('erp-content')
<div class="max-w-6xl mx-auto font-['League_Spartan']">
    <!-- Sección de Encabezado -->
    <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-[0.2em] text-primary mb-2 block">Ingeniería de Sistemas</span>
            <h1 class="text-5xl font-extrabold tracking-tighter text-on-surface">Portal de <span class="text-neutral-300">Configuración</span></h1>
            <p class="text-on-surface-variant mt-2 max-w-2xl font-medium">Gestione la lógica operativa de e-commerce, integraciones de API y controles de acceso organizacional para <span class="text-on-surface font-bold">Mayor de Repuesto La Cima</span>.</p>
        </div>
        <button class="bg-primary text-on-primary px-6 py-3 rounded-md font-bold text-sm hover:bg-primary-dim transition-all active:scale-95 flex items-center gap-2">
            <span class="material-symbols-outlined text-sm">save</span>
            DESPLEGAR CAMBIOS
        </button>
    </div>

    <!-- Paneles de Configuración -->
    <div class="grid grid-cols-12 gap-6">
        <!-- Integración de API y Estado de Sincronización -->
        <div class="col-span-12 lg:col-span-8 bg-surface-container-lowest p-8 rounded-xl shadow-sm relative overflow-hidden group border border-surface-container">
            <div class="absolute top-0 right-0 w-32 h-32 bg-primary/5 -mr-16 -mt-16 rounded-full group-hover:scale-110 transition-transform duration-700"></div>
            <div class="flex items-center justify-between mb-8">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-primary-container rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-on-primary-container">api</span>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold tracking-tight">Integración de API TecDoc</h2>
                        <p class="text-xs text-on-surface-variant uppercase tracking-widest font-bold">Protocolo: v4.1 Compatible con Legado</p>
                    </div>
                </div>
                <div class="flex items-center gap-2 bg-tertiary-container px-3 py-1 rounded-full">
                    <span class="w-2 h-2 bg-primary rounded-full animate-pulse"></span>
                    <span class="text-[10px] font-black uppercase text-on-tertiary-container">Señal en Vivo</span>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-4">
                    <div>
                        <label class="text-[10px] font-bold text-neutral-400 uppercase mb-2 block">Clave Secreta de API</label>
                        <div class="flex">
                            <input class="bg-surface-container-low border-none rounded-l-md px-4 py-3 text-sm w-full font-mono" readonly="" type="password" value="********************************"/>
                            <button class="bg-surface-container-high px-4 rounded-r-md hover:bg-neutral-200 transition-colors">
                                <span class="material-symbols-outlined text-sm">content_copy</span>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-neutral-400 uppercase mb-2 block">Endpoint de Webhook</label>
                        <input class="bg-surface-container-low border-none rounded-md px-4 py-3 text-sm w-full font-mono text-primary" type="text" value="https://api.lacima.parts/v1/sync/tecdoc"/>
                    </div>
                </div>
                <div class="bg-surface-container-low p-6 rounded-lg">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-xs font-bold uppercase tracking-wider text-on-surface-variant">Salud de Sincronización</span>
                        <span class="text-xs font-mono">99.8%</span>
                    </div>
                    <div class="h-1.5 bg-neutral-200 rounded-full mb-6 overflow-hidden">
                        <div class="h-full bg-primary w-[99.8%]"></div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <span class="block text-[10px] font-bold text-neutral-400 uppercase">Peticiones/Hr</span>
                            <span class="text-lg font-black tracking-tight">14,204</span>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold text-neutral-400 uppercase">Latencia</span>
                            <span class="text-lg font-black tracking-tight">42ms</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Preferencias de Notificación -->
        <div class="col-span-12 lg:col-span-4 bg-surface-container-high p-8 rounded-xl flex flex-col border border-surface-container">
            <h2 class="text-lg font-bold mb-6 flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">notifications_active</span>
                Señales de Eventos
            </h2>
            <div class="space-y-6 flex-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-bold leading-none mb-1">Agotamiento de Inventario</p>
                        <p class="text-[11px] text-on-surface-variant">Alerta cuando stock < 5 unidades</p>
                    </div>
                    <div class="w-10 h-5 bg-lime-200 rounded-full relative cursor-pointer shadow-inner">
                        <div class="absolute right-1 top-1 w-3 h-3 bg-primary rounded-full"></div>
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-bold leading-none mb-1">Discrepancia de Precios</p>
                        <p class="text-[11px] text-on-surface-variant">Auto-detectar desajuste TecDoc</p>
                    </div>
                    <div class="w-10 h-5 bg-lime-200 rounded-full relative cursor-pointer shadow-inner">
                        <div class="absolute right-1 top-1 w-3 h-3 bg-primary rounded-full"></div>
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-bold leading-none mb-1">Log de Auditoría Admin</p>
                        <p class="text-[11px] text-on-surface-variant">Exportación de resumen semanal</p>
                    </div>
                    <div class="w-10 h-5 bg-neutral-300 rounded-full relative cursor-pointer">
                        <div class="absolute left-1 top-1 w-3 h-3 bg-white rounded-full"></div>
                    </div>
                </div>
            </div>
            <button class="mt-8 text-xs font-bold text-primary uppercase tracking-widest hover:underline text-left">Configurar Servidor SMTP →</button>
        </div>

        <!-- Control de Acceso y Roles -->
        <div class="col-span-12 lg:col-span-5 bg-surface-container-lowest p-8 rounded-xl shadow-sm border-l-4 border-primary border border-surface-container">
            <h2 class="text-xl font-bold mb-6">Arquitectura de Matriz</h2>
            <div class="space-y-4">
                <div class="bg-surface-container-low p-4 rounded-lg flex items-center justify-between group hover:bg-neutral-100 transition-colors">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-neutral-900 text-white flex items-center justify-center rounded">
                            <span class="material-symbols-outlined text-sm">admin_panel_settings</span>
                        </div>
                        <div>
                            <span class="block text-sm font-bold">Administrador</span>
                            <span class="text-[10px] text-on-surface-variant">Escritura/Ejecución Total del Sistema</span>
                        </div>
                    </div>
                    <span class="text-[10px] font-black text-neutral-400">NIVEL L3</span>
                </div>
                <div class="bg-surface-container-low p-4 rounded-lg flex items-center justify-between group hover:bg-neutral-100 transition-colors">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-neutral-200 text-on-surface flex items-center justify-center rounded">
                            <span class="material-symbols-outlined text-sm">sell</span>
                        </div>
                        <div>
                            <span class="block text-sm font-bold">Líder de Ventas</span>
                            <span class="text-[10px] text-on-surface-variant">Gestión de Pedidos y Precios</span>
                        </div>
                    </div>
                    <span class="text-[10px] font-black text-neutral-400">NIVEL L2</span>
                </div>
                <div class="bg-surface-container-low p-4 rounded-lg flex items-center justify-between group hover:bg-neutral-100 transition-colors">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-neutral-200 text-on-surface flex items-center justify-center rounded">
                            <span class="material-symbols-outlined text-sm">warehouse</span>
                        </div>
                        <div>
                            <span class="block text-sm font-bold">Almacén</span>
                            <span class="text-[10px] text-on-surface-variant">Verificación de Stock y Flujo QR</span>
                        </div>
                    </div>
                    <span class="text-[10px] font-black text-neutral-400">NIVEL L1</span>
                </div>
            </div>
        </div>

        <!-- Lógica Operativa de E-commerce -->
        <div class="col-span-12 lg:col-span-7 bg-surface-container-lowest p-8 rounded-xl shadow-sm border border-surface-container">
            <div class="flex justify-between items-start mb-8">
                <div>
                    <h2 class="text-xl font-bold tracking-tight">Lógica de E-commerce</h2>
                    <p class="text-xs text-on-surface-variant uppercase tracking-widest font-bold mt-1">Parámetros de Transacción</p>
                </div>
                <span class="material-symbols-outlined text-neutral-200 text-4xl">shopping_cart_checkout</span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-8">
                <div class="space-y-6">
                    <div>
                        <label class="text-[10px] font-bold text-neutral-400 uppercase mb-2 block">Multiplicador de Margen Global</label>
                        <div class="flex items-center gap-4">
                            <input class="flex-1 accent-primary h-1.5 bg-neutral-200 rounded-full appearance-none cursor-pointer" type="range"/>
                            <span class="text-sm font-black w-12 text-right">1.25x</span>
                        </div>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-neutral-400 uppercase mb-2 block">Lógica de Moneda</label>
                        <div class="flex gap-2">
                            <button class="bg-primary text-on-primary px-4 py-2 rounded-md text-xs font-bold">VES (Auto)</button>
                            <button class="bg-neutral-200 text-on-surface-variant px-4 py-2 rounded-md text-xs font-bold">USD (Fijo)</button>
                        </div>
                    </div>
                </div>
                <div class="space-y-6">
                    <div>
                        <label class="text-[10px] font-bold text-neutral-400 uppercase mb-2 block">SLA de Despacho (Horas)</label>
                        <input class="bg-surface-container-low border-none rounded-md px-4 py-2 text-sm w-full font-bold" type="number" value="24"/>
                    </div>
                    <div class="bg-tertiary-container p-4 rounded-lg border border-outline-variant/10">
                        <div class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-on-tertiary-container text-lg">info</span>
                            <p class="text-[11px] leading-relaxed text-on-tertiary-container">Los márgenes se calculan contra el precio base del distribuidor TecDoc más los recargos logísticos localizados.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
