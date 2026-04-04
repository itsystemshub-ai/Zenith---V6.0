@extends('layouts.public')

@section('title', 'Búsqueda Avanzada y Catálogo | Zenith V6.0')

@push('styles')
<style>
    :root {
        --primary: #4a6400;
        --primary-dim: #405700;
        --on-primary: #deff95;
        --primary-container: #cbfc5c;
        --on-primary-container: #465f00;
        --surface: #fdfdfd;
        --surface-container-lowest: #ffffff;
        --surface-container-low: #f8f9fa;
        --surface-container: #f1f3f5;
        --surface-container-high: #e9ecef;
        --on-surface: #2d2f31;
        --on-surface-variant: #5a5c5e;
    }
    .bg-surface-container-low { background-color: var(--surface-container-low); }
    .bg-surface-container { background-color: var(--surface-container); }
    .bg-surface-container-high { background-color: var(--surface-container-high); }
    .bg-primary { background-color: var(--primary); }
    .text-primary { color: var(--primary); }
    .text-on-primary { color: var(--on-primary); }
    .bg-primary-container { background-color: var(--primary-container); }
    .text-on-primary-container { color: var(--on-primary-container); }
    .text-on-surface { color: var(--on-surface); }
    .text-on-surface-variant { color: var(--on-surface-variant); }
</style>
@endpush

@section('content')
<div class="min-h-screen bg-surface-container-low font-['League_Spartan'] py-12">
    <div class="max-w-[1600px] mx-auto px-4 md:px-8 space-y-8">
        
        <!-- Motor de Búsqueda Principal -->
        <section class="bg-surface-container-lowest rounded-2xl shadow-sm border border-surface-container p-6 md:p-10 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-primary-container rounded-bl-full opacity-20 pointer-events-none"></div>
            
            <div class="relative z-10 max-w-4xl">
                <span class="text-primary font-bold text-xs uppercase tracking-widest block mb-3">Catálogo Inteligente</span>
                <h1 class="text-4xl md:text-5xl font-black text-on-surface tracking-tight mb-8">Búsqueda Avanzada de Componentes</h1>
                
                <div class="bg-surface-container-low p-2 rounded-xl flex flex-col md:flex-row gap-2 border border-surface-container-high">
                    <div class="flex-1 flex items-center bg-white rounded-lg px-4 border border-transparent focus-within:border-primary transition-colors">
                        <span class="material-symbols-outlined text-stone-400">search</span>
                        <input type="text" placeholder="Ej. Número de Parte OEM, Código VIN o Descripción..." 
                               class="w-full bg-transparent border-none focus:ring-0 py-4 font-medium text-lg text-on-surface placeholder-stone-400">
                    </div>
                    
                    <div class="flex gap-2">
                        <button class="bg-white text-on-surface-variant px-4 py-4 rounded-lg font-bold uppercase tracking-widest text-xs border border-surface-container-high hover:bg-stone-50 flex items-center gap-2">
                            <span class="material-symbols-outlined text-sm">qr_code_scanner</span>
                        </button>
                        <button class="bg-primary text-on-primary px-8 py-4 rounded-lg font-black uppercase tracking-widest text-sm hover:bg-primary-dim transition-colors shadow-md">
                            Localizar
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Filtros Dinámicos (Dropdowns) -->
        <section class="flex flex-wrap gap-4 items-center bg-surface-container-lowest p-4 rounded-xl border border-surface-container shadow-sm">
            <span class="text-xs font-bold uppercase text-on-surface-variant mr-2 flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">filter_alt</span> Filtros de Vehículo:
            </span>
            <select class="bg-surface-container-low border border-surface-container-high text-on-surface rounded-lg px-4 py-2 font-medium focus:border-primary appearance-none pr-8 relative">
                <option>Tipo de Vehículo</option>
                <option>Automóvil</option>
                <option>Camión Pesado</option>
                <option>Tractor Agrícola</option>
            </select>
            <select class="bg-surface-container-low border border-surface-container-high text-on-surface rounded-lg px-4 py-2 font-medium focus:border-primary appearance-none pr-8">
                <option>Marca de Motor</option>
                <option>Caterpillar</option>
                <option>Cummins</option>
                <option>Toyota</option>
            </select>
            <button class="ml-auto text-primary font-bold text-xs uppercase tracking-widest hover:underline">Reiniciar Filtros</button>
        </section>

        <!-- Layout Pricipal: Sidebar de Categorías + Resultados -->
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar -->
            <aside class="w-full lg:w-72 flex-shrink-0 space-y-6">
                <!-- Árbol de Sistemas (Acordeón) -->
                <div class="bg-surface-container-lowest border border-surface-container rounded-xl p-5 shadow-sm">
                    <h3 class="font-black text-lg text-on-surface mb-4 pb-2 border-b border-surface-container">Sistemas del Vehículo</h3>
                    <ul class="space-y-2 font-medium text-sm text-on-surface-variant">
                        <li class="cursor-pointer group">
                            <div class="flex justify-between items-center py-2 hover:text-primary transition-colors">
                                <span class="flex items-center gap-2"><span class="material-symbols-outlined text-[18px]">settings</span> Sistema de Motor</span>
                                <span class="material-symbols-outlined text-[18px] group-hover:rotate-180 transition-transform">keyboard_arrow_down</span>
                            </div>
                            <!-- Submenu -->
                            <ul class="pl-7 pb-2 space-y-2 text-stone-500 border-l border-surface-container-high ml-[9px] mt-1 hidden group-hover:block">
                                <li class="hover:text-primary cursor-pointer text-primary font-bold">• Inyección de Combustible</li>
                                <li class="hover:text-primary cursor-pointer">• Árbol de Levas y Válvulas</li>
                                <li class="hover:text-primary cursor-pointer">• Juntas y Empaquetaduras</li>
                            </ul>
                        </li>
                        <li class="flex justify-between items-center py-2 cursor-pointer hover:text-primary transition-colors">
                            <span class="flex items-center gap-2"><span class="material-symbols-outlined text-[18px]">speed</span> Transmisión</span>
                            <span class="material-symbols-outlined text-[18px]">chevron_right</span>
                        </li>
                    </ul>
                </div>
            </aside>

            <!-- Resultados de Búsqueda -->
            <main class="flex-grow space-y-6">
                <!-- Header Resultados -->
                <div class="flex justify-between items-center">
                    <h2 class="text-xl font-bold text-on-surface">Mostrando 124 resultados para: <span class="text-primary font-black">"Inyectores CAT"</span></h2>
                    <div class="flex gap-2">
                        <button class="bg-surface-container-lowest border border-surface-container rounded px-3 py-1.5 flex items-center text-primary shadow-sm"><span class="material-symbols-outlined">grid_view</span></button>
                        <button class="bg-surface-container-low border border-surface-container rounded px-3 py-1.5 flex items-center text-stone-400 hover:text-on-surface transition-colors"><span class="material-symbols-outlined">view_list</span></button>
                    </div>
                </div>

                <!-- Grilla de Tarjetas -->
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    <!-- Tarjeta de Producto -->
                    <div class="bg-surface-container-lowest border border-surface-container rounded-xl overflow-hidden shadow-sm group hover:border-primary transition-colors flex flex-col h-full">
                        <div class="aspect-[4/3] bg-stone-100 relative p-6 flex flex-col justify-center items-center">
                            <span class="absolute top-3 left-3 bg-stone-900 text-white text-[10px] font-black px-2 py-1 rounded-sm uppercase tracking-widest z-10">OEM Quality</span>
                            <!-- Diagrama Técnico Overlay / Icono -->
                            <span class="material-symbols-outlined text-7xl text-stone-300 group-hover:text-primary transition-colors drop-shadow-md">Precision_manufacturing</span>
                        </div>
                        <div class="p-5 flex flex-col flex-grow">
                            <div class="text-[10px] font-bold text-stone-500 uppercase tracking-widest mb-1 flex justify-between">
                                <span>Caterpillar</span>
                                <span class="text-lime-600">Stock: 42</span>
                            </div>
                            <h3 class="font-bold text-on-surface text-lg leading-tight mb-2 group-hover:text-primary transition-colors">Inyector de Combustible HEUI - Serie 3126</h3>
                            <p class="text-xs font-mono text-stone-500 bg-surface-container-low inline-block px-1.5 py-0.5 rounded border border-surface-container-high mb-auto w-fit">SKU: CAT-INJ-3126B</p>
                            
                            <div class="mt-4 pt-4 border-t border-surface-container flex justify-between items-center">
                                <div>
                                    <span class="block text-[10px] text-stone-400 uppercase tracking-widest font-bold">Precio B2B</span>
                                    <span class="text-xl font-black text-on-surface">$285.00</span>
                                </div>
                                <button class="w-10 h-10 rounded-full bg-primary-container text-on-primary-container flex justify-center items-center hover:bg-primary hover:text-white transition-colors">
                                    <span class="material-symbols-outlined text-lg">add_shopping_cart</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>
@endsection
