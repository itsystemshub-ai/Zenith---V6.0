@extends('layouts.public')

@section('title', 'Catálogo de Repuestos')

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
        --outline-variant: #acadaf;
        --tertiary-container: #f0f4fd;
        --on-tertiary-container: #575c63;
        --inverse-surface: #0c0e10;
        --surface-bright: #f6f6f9;
    }
    .bg-surface-container-low { background-color: var(--surface-container-low); }
    .bg-surface-container-high { background-color: var(--surface-container-high); }
    .bg-surface-container-lowest { background-color: var(--surface-container-lowest); }
    .bg-surface-bright { background-color: var(--surface-bright); }
    .text-on-surface { color: var(--on-surface); }
    .text-on-surface-variant { color: var(--on-surface-variant); }
    .text-primary { color: var(--primary); }
    .bg-primary { background-color: var(--primary); }
    .bg-primary-container { background-color: var(--primary-container); }
    .text-on-primary-container { color: var(--on-primary-container); }
    .bg-tertiary-container { background-color: var(--tertiary-container); }
    .text-on-tertiary-container { color: var(--on-tertiary-container); }
    .bg-inverse-surface { background-color: var(--inverse-surface); }
    .text-surface { color: var(--surface-bright); }
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: var(--surface-container-low); }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: var(--outline-variant); border-radius: 10px; }
</style>
@endpush

@section('content')
<main class="max-w-[1920px] mx-auto min-h-screen flex flex-col md:flex-row pt-16 font-['Inter']">
    <!-- Sidebar de Filtros -->
    <aside class="w-full md:w-72 bg-surface-container-low p-6 flex flex-col gap-8 shrink-0">
        <div>
            <h3 class="text-xs font-black uppercase tracking-[0.2em] text-on-surface-variant mb-4 font-['Manrope']">Filtro Técnico</h3>
            <div class="space-y-6">
                <!-- Categoría -->
                <div class="space-y-3">
                    <label class="block text-[10px] font-bold uppercase text-on-surface-variant">Categoría de Vehículo</label>
                    <select class="w-full bg-surface-container-high border-none text-sm font-medium focus:ring-1 focus:ring-primary py-2 px-3">
                        <option>Camiones de Carga Pesada</option>
                        <option>Maquinaria Industrial</option>
                        <option>Vehículos de Pasajeros LCV</option>
                    </select>
                </div>
                <!-- Marca -->
                <div class="space-y-3">
                    <label class="block text-[10px] font-bold uppercase text-on-surface-variant">Fabricante</label>
                    <div class="space-y-2 max-h-40 overflow-y-auto pr-2 custom-scrollbar">
                        <label class="flex items-center gap-3 group cursor-pointer">
                            <input class="w-4 h-4 rounded-none border-outline bg-surface-container text-primary focus:ring-primary" type="checkbox"/>
                            <span class="text-sm font-medium text-on-surface group-hover:text-primary transition-colors">Caterpillar</span>
                        </label>
                        <label class="flex items-center gap-3 group cursor-pointer">
                            <input checked="" class="w-4 h-4 rounded-none border-outline bg-surface-container text-primary focus:ring-primary" type="checkbox"/>
                            <span class="text-sm font-medium text-on-surface group-hover:text-primary transition-colors">Cummins</span>
                        </label>
                        <label class="flex items-center gap-3 group cursor-pointer">
                            <input class="w-4 h-4 rounded-none border-outline bg-surface-container text-primary focus:ring-primary" type="checkbox"/>
                            <span class="text-sm font-medium text-on-surface group-hover:text-primary transition-colors">Detroit Diesel</span>
                        </label>
                        <label class="flex items-center gap-3 group cursor-pointer">
                            <input class="w-4 h-4 rounded-none border-outline bg-surface-container text-primary focus:ring-primary" type="checkbox"/>
                            <span class="text-sm font-medium text-on-surface group-hover:text-primary transition-colors">Komatsu</span>
                        </label>
                    </div>
                </div>
                <!-- Tipo de Motor -->
                <div class="space-y-3">
                    <label class="block text-[10px] font-bold uppercase text-on-surface-variant">Familia de Motor</label>
                    <div class="grid grid-cols-2 gap-2">
                        <button class="bg-surface-container-high text-[10px] font-bold py-2 hover:bg-primary-container transition-colors">V8-DIESEL</button>
                        <button class="bg-primary-container text-on-primary-container text-[10px] font-bold py-2">L6-TURBO</button>
                        <button class="bg-surface-container-high text-[10px] font-bold py-2 hover:bg-primary-container transition-colors">V12-IND</button>
                        <button class="bg-surface-container-high text-[10px] font-bold py-2 hover:bg-primary-container transition-colors">ELÉCTRICO</button>
                    </div>
                </div>
                <!-- Rango de Año -->
                <div class="space-y-3">
                    <label class="block text-[10px] font-bold uppercase text-on-surface-variant">Año de Producción</label>
                    <div class="flex items-center gap-2">
                        <input class="w-full bg-surface-container-high border-none text-xs text-center py-2" placeholder="2010" type="text"/>
                        <span class="text-outline">/</span>
                        <input class="w-full bg-surface-container-high border-none text-xs text-center py-2" placeholder="2024" type="text"/>
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-auto pt-8 border-t border-surface-container">
            <button class="w-full bg-inverse-surface text-surface text-xs font-bold py-3 uppercase tracking-widest hover:bg-primary hover:text-on-primary transition-all">Limpiar Filtros</button>
        </div>
    </aside>

    <!-- Contenido Principal -->
    <section class="flex-1 bg-surface-bright p-8">
        <!-- Encabezado Contextual -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
            <div>
                <h1 class="text-4xl font-black tracking-tighter text-on-surface leading-none mb-2 font-['Manrope']">CATÁLOGO DE PRECISIÓN</h1>
                <p class="text-sm text-on-surface-variant font-medium">Mostrando 1,248 componentes disponibles para Cummins y Maquinaria Pesada</p>
            </div>
            <div class="flex items-center gap-4">
                <div class="flex items-center bg-surface-container-low p-1 rounded-sm">
                    <button class="p-2 bg-surface-container-lowest shadow-sm"><span class="material-symbols-outlined text-xl">grid_view</span></button>
                    <button class="p-2 text-on-surface-variant"><span class="material-symbols-outlined text-xl">view_list</span></button>
                </div>
                <select class="bg-surface-container-lowest border-none text-xs font-bold uppercase tracking-wider focus:ring-0 py-2 px-4 shadow-sm">
                    <option>Ordenar por: Número OEM</option>
                    <option>Ordenar por: Novedades</option>
                    <option>Ordenar por: Precio Mayor-Menor</option>
                </select>
            </div>
        </div>

        <!-- Barra de Búsqueda -->
        <div class="mb-8 relative group">
            <input class="w-full bg-surface-container-lowest border-none shadow-xl shadow-black/5 py-6 px-8 text-lg font-bold placeholder:text-outline-variant focus:ring-b-2 focus:ring-primary rounded-sm transition-all font-['Manrope']" placeholder="Ingrese Número OEM, Código VIN o ID de Serie para coincidencia exacta..." type="text"/>
            <div class="absolute right-6 top-1/2 -translate-y-1/2 flex items-center gap-3">
                <span class="text-[10px] font-black bg-surface-container px-2 py-1 uppercase text-on-surface-variant">VIN IDENTIFICADO</span>
                <button class="bg-primary hover:bg-primary-dim text-on-primary p-3 rounded-sm transition-colors">
                    <span class="material-symbols-outlined">search</span>
                </button>
            </div>
        </div>

        <!-- Cuadrícula de Productos -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4 gap-6">
            <!-- Tarjeta de Producto 1 -->
            <div class="group bg-surface-container-lowest overflow-hidden flex flex-col transition-all hover:translate-y-[-4px] shadow-sm">
                <div class="relative aspect-square bg-surface-container-low overflow-hidden">
                    <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuB2Qnemtu6iDA-wJBIR9hv13Dw_CNPCJSO2yKzHy4JVEZcS5a3s3vcGeWLDXxd0-_q6fHesMZ59ETfePXBqtU2C_F80W1v5ttIBs9rvszSCGNjzwoadeuTb10bnUFQYwREDAaD2t-zU1zH2xulnExi5WKKv_XANf6elvXvpzk6VrPa-Z-hs3F1onRWUDFAri-EDqegiuct5iT7ivsfN5xaVRPxO2bCZ0RR2C9tsCvu-vMOTaOXlazJ1bHrWAR1-pPYHCy0BN7N7Xg" alt="Pistón de motor" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute top-4 left-4 flex flex-col gap-2">
                        <span class="bg-[#A2D033] text-stone-950 text-[10px] font-black px-2 py-1 uppercase">Grado OEM</span>
                    </div>
                </div>
                <div class="p-6 flex flex-col flex-1">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-[10px] font-bold text-primary tracking-widest uppercase">SKU: CM-992-PX</span>
                        <span class="text-[10px] font-bold text-on-tertiary-container bg-tertiary-container px-2 py-0.5 uppercase">ACERO FORJADO</span>
                    </div>
                    <h4 class="text-lg font-black tracking-tight text-on-surface mb-1 group-hover:text-primary transition-colors font-['Manrope']">Ensamblaje de Pistón - Serie 6BT</h4>
                    <p class="text-xs text-on-surface-variant mb-4 font-medium uppercase">OEM NO: 3907163 / 3802332</p>
                    <div class="mt-auto pt-4 flex flex-col gap-4">
                        <div class="flex items-baseline gap-2">
                            <span class="text-2xl font-black text-on-surface font-['Manrope']">$142.50</span>
                            <span class="text-[10px] font-bold text-outline uppercase">/ UNIDAD</span>
                        </div>
                        <div class="flex items-center gap-2 mb-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span class="text-[10px] font-bold uppercase text-emerald-600">En Stock - Listo para Envío</span>
                        </div>
                        <button class="w-full bg-surface-container text-on-surface-variant hover:bg-primary hover:text-on-primary font-bold py-3 text-xs uppercase tracking-widest transition-all flex items-center justify-center gap-2 group/btn">
                            <span class="material-symbols-outlined text-lg">shopping_cart</span>
                            Agregar al Carrito
                        </button>
                    </div>
                </div>
            </div>
            <!-- Tarjeta de Producto 2 -->
            <div class="group bg-surface-container-lowest overflow-hidden flex flex-col transition-all hover:translate-y-[-4px] shadow-sm">
                <div class="relative aspect-square bg-surface-container-low overflow-hidden">
                    <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuDlhfgAL0s9o2M6kw0JQ2x6nCMSHAwr_JjbRLRK9SgPMmo6HwXTePNGHZ5YEMabRZk9pyAhxo84UFYuv2aYrGNrGN73-sTAIdVnXyAmm2EXDBtp_0nnXiydZfLYcQZFUiBOsQTTNlXjr98QC_BP-QXNum0O14q5_SFy5nas-yFL95mr45UqVSAJTUctNBuhrZV3UGC5Wj5qbb3Sv5GFzrNXKyoTZZex65b84qLhJY4d_OhxdRyzWYZ4mfEyztIxvqAms0EH9cVbDg" alt="Turbocargador" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute top-4 left-4 flex flex-col gap-2">
                        <span class="bg-inverse-surface text-surface text-[10px] font-black px-2 py-1 uppercase">Stock Limitado</span>
                    </div>
                </div>
                <div class="p-6 flex flex-col flex-1">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-[10px] font-bold text-primary tracking-widest uppercase">SKU: TRB-HX40-C</span>
                        <span class="text-[10px] font-bold text-on-tertiary-container bg-tertiary-container px-2 py-0.5 uppercase">SISTEMAS TURBO</span>
                    </div>
                    <h4 class="text-lg font-black tracking-tight text-on-surface mb-1 group-hover:text-primary transition-colors font-['Manrope']">Turbocargador Holset HX40W</h4>
                    <p class="text-xs text-on-surface-variant mb-4 font-medium uppercase">OEM NO: 4038475 / 3592512</p>
                    <div class="mt-auto pt-4 flex flex-col gap-4">
                        <div class="flex items-baseline gap-2">
                            <span class="text-2xl font-black text-on-surface font-['Manrope']">$895.00</span>
                            <span class="text-[10px] font-bold text-outline uppercase">/ UNIDAD</span>
                        </div>
                        <div class="flex items-center gap-2 mb-2">
                            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                            <span class="text-[10px] font-bold uppercase text-amber-600">3 Unidades Restantes</span>
                        </div>
                        <button class="w-full bg-surface-container text-on-surface-variant hover:bg-primary hover:text-on-primary font-bold py-3 text-xs uppercase tracking-widest transition-all flex items-center justify-center gap-2 group/btn">
                            <span class="material-symbols-outlined text-lg">shopping_cart</span>
                            Agregar al Carrito
                        </button>
                    </div>
                </div>
            </div>
            <!-- Mas productos se pueden agregar aqui -->
        </div>

        <!-- Paginación -->
        <div class="mt-12 flex flex-col md:flex-row items-center justify-between border-t border-surface-container py-8 gap-6">
            <p class="text-xs font-bold text-on-surface-variant uppercase tracking-widest">Mostrando 1-12 de 1,248 componentes</p>
            <div class="flex items-center gap-1">
                <button class="w-10 h-10 flex items-center justify-center bg-surface-container-low hover:bg-surface-container-high transition-colors">
                    <span class="material-symbols-outlined text-lg">chevron_left</span>
                </button>
                <button class="w-10 h-10 flex items-center justify-center bg-primary text-on-primary font-bold text-xs">01</button>
                <button class="w-10 h-10 flex items-center justify-center bg-surface-container-low hover:bg-surface-container-high text-on-surface-variant font-bold text-xs transition-colors">02</button>
                <button class="w-10 h-10 flex items-center justify-center bg-surface-container-low hover:bg-surface-container-high text-on-surface-variant font-bold text-xs transition-colors">03</button>
                <button class="w-10 h-10 flex items-center justify-center bg-transparent text-on-surface-variant font-bold text-xs">...</button>
                <button class="w-10 h-10 flex items-center justify-center bg-surface-container-low hover:bg-surface-container-high transition-colors">
                    <span class="material-symbols-outlined text-lg">chevron_right</span>
                </button>
            </div>
        </div>
    </section>
</main>
@endsection
