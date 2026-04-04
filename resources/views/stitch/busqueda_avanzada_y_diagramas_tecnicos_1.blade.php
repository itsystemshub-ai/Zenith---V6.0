@extends('layouts.public')

@section('title', 'Búsqueda Avanzada y Diagramas Técnicos')

@section('content')
<div class="pt-24 min-h-screen flex flex-col bg-background font-body text-on-surface">
    <!-- Search Context Bar -->
    <section class="px-8 py-6 bg-surface-container-low flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="text-primary font-bold font-label text-xs uppercase tracking-widest">Búsqueda Activa</span>
                <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
            </div>
            <h1 class="text-3xl font-black font-headline tracking-tighter uppercase text-on-surface">VIN: <span class="text-primary">WBA3A5C5XFK29384</span></h1>
            <p class="text-on-surface-variant font-label text-sm">2021 BMW M3 Competition • S58 3.0L Twin-Turbo L6 • Conjunto de Suspensión Trasera</p>
        </div>
        <div class="flex gap-2">
            <button class="px-4 py-2 bg-surface-container-highest text-on-surface font-bold rounded-lg hover:bg-surface-container-high transition-all flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">download</span> Exportar PDF
            </button>
            <button class="px-6 py-2 bg-primary text-on-primary font-bold rounded-lg hover:bg-primary-dim transition-all flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">share</span> Compartir Conjunto
            </button>
        </div>
    </section>

    <!-- Main Workspace -->
    <div class="flex flex-1 overflow-hidden">
        <!-- Left Sidebar: Filters -->
        <aside class="w-72 bg-surface p-6 border-r border-outline-variant/15 hidden xl:block overflow-y-auto">
            <h3 class="font-headline font-extrabold text-sm uppercase tracking-tighter mb-6">Filtros Técnicos</h3>
            <div class="space-y-8">
                <!-- Filter Group -->
                <div>
                    <label class="block font-label font-bold text-xs text-on-surface-variant uppercase mb-3">Posición de Montaje</label>
                    <div class="space-y-2">
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <input checked="" class="rounded border-outline-variant text-primary focus:ring-primary-container" type="checkbox"/>
                            <span class="text-sm text-on-surface group-hover:text-primary transition-colors">Eje Trasero Izquierdo</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <input checked="" class="rounded border-outline-variant text-primary focus:ring-primary-container" type="checkbox"/>
                            <span class="text-sm text-on-surface group-hover:text-primary transition-colors">Eje Trasero Derecho</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <input class="rounded border-outline-variant text-primary focus:ring-primary-container" type="checkbox"/>
                            <span class="text-sm text-on-surface group-hover:text-primary transition-colors">Eje Delantero</span>
                        </label>
                    </div>
                </div>
                <div>
                    <label class="block font-label font-bold text-xs text-on-surface-variant uppercase mb-3">Composición de Material</label>
                    <div class="space-y-2">
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <input class="rounded border-outline-variant text-primary focus:ring-primary-container" type="checkbox"/>
                            <span class="text-sm text-on-surface group-hover:text-primary transition-colors">Aluminio (AlMgSi)</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <input class="rounded border-outline-variant text-primary focus:ring-primary-container" type="checkbox"/>
                            <span class="text-sm text-on-surface group-hover:text-primary transition-colors">Acero Forjado</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <input class="rounded border-outline-variant text-primary focus:ring-primary-container" type="checkbox"/>
                            <span class="text-sm text-on-surface group-hover:text-primary transition-colors">Compuesto de Carbono</span>
                        </label>
                    </div>
                </div>
                <div>
                    <label class="block font-label font-bold text-xs text-on-surface-variant uppercase mb-3">Rango de Diámetro (mm)</label>
                    <input class="w-full h-1.5 bg-surface-container-high rounded-full appearance-none cursor-pointer accent-primary" type="range"/>
                    <div class="flex justify-between mt-2 text-[10px] font-mono text-on-surface-variant">
                        <span>12mm</span>
                        <span>48mm</span>
                    </div>
                </div>
                <div>
                    <label class="block font-label font-bold text-xs text-on-surface-variant uppercase mb-3">Grado OEM</label>
                    <div class="grid grid-cols-2 gap-2">
                        <button class="px-2 py-2 bg-primary-container text-on-primary-fixed text-[10px] font-bold uppercase rounded border border-primary/20">OEM Original</button>
                        <button class="px-2 py-2 bg-surface-container text-on-surface-variant text-[10px] font-bold uppercase rounded hover:bg-surface-container-high">Aftermarket</button>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Center Content: Technical Diagram -->
        <div class="flex-1 bg-white relative flex flex-col">
            <!-- Toolbar -->
            <div class="absolute top-4 left-1/2 -translate-x-1/2 z-10 bg-surface-container-lowest/80 backdrop-blur-md px-6 py-2 rounded-full border border-outline-variant/10 shadow-lg flex items-center gap-4">
                <button class="p-2 hover:bg-surface-container rounded-full transition-colors"><span class="material-symbols-outlined">zoom_in</span></button>
                <button class="p-2 hover:bg-surface-container rounded-full transition-colors"><span class="material-symbols-outlined">zoom_out</span></button>
                <div class="h-4 w-px bg-outline-variant/30"></div>
                <button class="p-2 hover:bg-surface-container rounded-full transition-colors"><span class="material-symbols-outlined">3d_rotation</span></button>
                <button class="p-2 hover:bg-surface-container rounded-full transition-colors"><span class="material-symbols-outlined">fullscreen</span></button>
            </div>
            <!-- Diagram Area -->
            <div class="flex-1 flex items-center justify-center p-12 overflow-hidden relative">
                <img alt="Exploded View Diagram" class="max-w-full max-h-full object-contain opacity-20 mix-blend-multiply" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD7Z1Rhx5y1iQ8kIhBVrFNj05yJJLhyG_htrVic4HQ4d9SyJDisjyb9v8zWjk3gIoUvKRI7WrEC57_HUaUj0boSP7jZqA1DmiAMGYr_a66mKGxhm6Uq21Dz7bwwqjChUVgAzpQJ1VGqAPTPxyw9Op1GAl16zcWm1ZCt-PT_J6Bse01mNn-1mirV5UG2s4ZSHcPxTtdX4JuprEq965s2Xk9s4att7BcHrmmplfeIp0isWo1bzRYGVYxsIUp-rJiRl0s1h9t5xGJINg"/>
                <!-- Interactive Hotspots -->
                <div class="absolute top-[35%] left-[45%] group cursor-pointer">
                    <div class="w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center font-black text-sm shadow-xl ring-4 ring-primary-container transition-transform group-hover:scale-110">01</div>
                    <div class="absolute top-10 left-1/2 -translate-x-1/2 bg-inverse-surface text-white px-3 py-1 rounded text-xs whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity">Brazo de Control Trasero</div>
                </div>
                <div class="absolute top-[55%] left-[58%] group cursor-pointer">
                    <div class="w-8 h-8 rounded-full bg-on-surface text-surface flex items-center justify-center font-black text-sm shadow-xl transition-transform group-hover:scale-110 group-hover:bg-primary">02</div>
                </div>
                <div class="absolute top-[42%] left-[28%] group cursor-pointer">
                    <div class="w-8 h-8 rounded-full bg-on-surface text-surface flex items-center justify-center font-black text-sm shadow-xl transition-transform group-hover:scale-110 group-hover:bg-primary">03</div>
                </div>
                <div class="absolute bottom-8 right-8 text-right">
                    <p class="text-[10px] font-mono uppercase text-on-surface-variant tracking-widest">ID de Ilustración: TS-R29-883-M</p>
                    <p class="text-[10px] font-mono uppercase text-on-surface-variant tracking-widest">Escala: 1:12.5 Unidad: MM</p>
                </div>
            </div>
        </div>

        <!-- Right Sidebar: Part List -->
        <aside class="w-96 bg-surface-container-low border-l border-outline-variant/15 flex flex-col">
            <div class="p-6 border-b border-outline-variant/15">
                <h3 class="font-headline font-extrabold text-sm uppercase tracking-tighter flex items-center justify-between">
                    Lista de Piezas del Conjunto
                    <span class="text-[10px] bg-surface-container-highest px-2 py-0.5 rounded">12 Artículos</span>
                </h3>
            </div>
            <div class="flex-1 overflow-y-auto no-scrollbar">
                <!-- Part Entry Active -->
                <div class="p-6 bg-surface-container-lowest border-l-4 border-primary transition-all shadow-sm">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-[10px] font-mono font-bold bg-primary-container text-on-primary-fixed px-2 py-0.5 rounded">#01</span>
                        <span class="text-[10px] font-bold text-on-surface-variant font-mono">33326792553</span>
                    </div>
                    <h4 class="font-headline font-bold text-base text-on-surface leading-tight mb-2">Brazo de Control Superior Izquierdo (OEM)</h4>
                    <div class="grid grid-cols-2 gap-y-1 mb-4">
                        <span class="text-[10px] uppercase text-on-surface-variant">Peso</span>
                        <span class="text-[10px] font-bold text-right text-on-surface">1.24 kg</span>
                        <span class="text-[10px] uppercase text-on-surface-variant">Posición</span>
                        <span class="text-[10px] font-bold text-right text-on-surface">Eje Trasero</span>
                    </div>
                    <div class="flex items-center justify-between mt-4">
                        <span class="text-lg font-black font-headline text-on-surface">$248.50</span>
                        <button class="bg-primary text-on-primary p-2 rounded-lg hover:bg-primary-dim transition-all">
                            <span class="material-symbols-outlined text-sm">add_shopping_cart</span>
                        </button>
                    </div>
                </div>
                <!-- Part Entry -->
                <div class="p-6 border-b border-outline-variant/10 hover:bg-surface-container transition-colors cursor-pointer">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-[10px] font-mono font-bold bg-surface-container-highest text-on-surface-variant px-2 py-0.5 rounded">#02</span>
                        <span class="text-[10px] font-bold text-on-surface-variant font-mono">33326792554</span>
                    </div>
                    <h4 class="font-headline font-bold text-base text-on-surface leading-tight mb-2">Brazo de Control Superior Derecho (OEM)</h4>
                    <div class="flex items-center justify-between mt-4">
                        <span class="text-lg font-black font-headline text-on-surface">$248.50</span>
                        <button class="bg-secondary text-on-secondary p-2 rounded-lg hover:bg-on-surface-variant transition-all">
                            <span class="material-symbols-outlined text-sm">add_shopping_cart</span>
                        </button>
                    </div>
                </div>
            </div>
            <!-- Summary Footer -->
            <div class="p-6 bg-zinc-950 text-white">
                <div class="flex justify-between items-center mb-4">
                    <span class="text-xs font-headline uppercase font-bold text-zinc-500">Subtotal Selección</span>
                    <span class="text-xl font-black text-[#A2D033]">$593.99</span>
                </div>
                <button class="w-full py-4 bg-[#A2D033] text-zinc-950 font-black font-headline uppercase tracking-tighter text-sm rounded-lg hover:scale-[1.02] active:scale-95 transition-all">
                    Continuar al Pago
                </button>
            </div>
        </aside>
    </div>
</div>
@endsection

@push('styles')
<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    .bg-surface-container-low { background-color: #f0f0f3; }
    .bg-surface-container-lowest { background-color: #ffffff; }
    .bg-surface-container-highest { background-color: #dbdde0; }
    .bg-primary-container { background-color: #cbfc5c; }
</style>
@endpush
