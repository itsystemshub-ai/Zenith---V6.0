@extends('layouts.erp')

@section('title', 'Centro de Soporte Técnico | Zenith V6.0')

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
    }
    .bg-surface-container-lowest { background-color: var(--surface-container-lowest); }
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

@section('erp-content')
<div class="max-w-[1400px] mx-auto font-['League_Spartan'] space-y-8">
    
    <!-- Encabezado -->
    <header class="bg-surface-container-lowest rounded-xl p-8 border border-surface-container shadow-sm flex flex-col md:flex-row items-start justify-between gap-6">
        <div>
            <span class="text-primary font-bold text-xs uppercase tracking-widest block mb-2">Asistencia Continua</span>
            <h1 class="text-4xl md:text-5xl font-extrabold text-on-surface tracking-tighter">Centro de Soporte Técnico</h1>
            <p class="text-on-surface-variant max-w-2xl mt-4">Solucione problemas de integración, consulte manuales de maquinaria pesada o conecte con un ingeniero de piso de venta para asesoría especializada.</p>
        </div>
        <div class="flex gap-4">
            <button class="bg-surface-container-high text-on-surface font-bold px-6 py-3 rounded-lg flex items-center gap-2 hover:bg-stone-300 transition-colors">
                <span class="material-symbols-outlined">call</span>
                Línea Directa (B2B)
            </button>
            <button class="bg-primary text-on-primary font-bold px-6 py-3 rounded-lg flex items-center gap-2 hover:bg-primary-dim transition-colors shadow-lg">
                <span class="material-symbols-outlined text-on-primary">add_comment</span>
                Nuevo Ticket
            </button>
        </div>
    </header>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Columna Izquierda: Búsqueda y Artículos -->
        <div class="lg:col-span-8 space-y-8">
            <!-- Buscador IA -->
            <div class="bg-primary-container p-1 rounded-2xl shadow-sm relative overflow-hidden">
                <div class="absolute inset-0 opacity-10 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-black via-transparent to-transparent"></div>
                <div class="bg-surface-container-lowest rounded-xl p-8 relative z-10">
                    <h2 class="text-2xl font-black text-on-surface tracking-tight mb-6 flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-3xl">smart_toy</span>
                        Asistente de Búsqueda con IA
                    </h2>
                    <div class="relative flex items-center group">
                        <span class="material-symbols-outlined absolute left-4 text-stone-400 text-2xl group-focus-within:text-primary transition-colors">search</span>
                        <input type="text" placeholder="Ej: 'Falla en inyección Caterpillar C15' o 'Código de error ERR-402'..." 
                               class="w-full bg-surface-container-low border-2 border-transparent text-on-surface font-medium text-lg rounded-xl pl-14 pr-32 py-5 focus:outline-none focus:border-primary focus:bg-white transition-all placeholder-stone-400 shadow-inner">
                        <button class="absolute right-2 bg-primary text-on-primary px-6 py-3 rounded-lg font-bold uppercase tracking-widest text-sm hover:bg-primary-dim transition-colors">
                            Consultar
                        </button>
                    </div>
                </div>
            </div>

            <!-- Artículos Sugeridos -->
            <div class="bg-surface-container-lowest rounded-xl p-8 border border-surface-container shadow-sm">
                <div class="flex justify-between items-end mb-6 border-b border-surface-container pb-4">
                    <h3 class="text-xl font-black text-on-surface tracking-tight">Manuales y Soluciones Populares</h3>
                    <a href="#" class="text-primary font-bold uppercase text-xs tracking-widest hover:underline">Ir a Base de Conocimiento -></a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="group border border-surface-container rounded-lg p-5 flex items-start gap-4 hover:border-primary hover:bg-surface-container-low transition-all cursor-pointer">
                        <div class="bg-primary-container p-3 rounded-lg">
                            <span class="material-symbols-outlined text-primary">book</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-on-surface group-hover:text-primary transition-colors mb-1">Guía de Calibración Bomba de Agua</h4>
                            <p class="text-xs text-on-surface-variant line-clamp-2">Procedimiento estándar para calibración de bombas industriales en serie 8000.</p>
                        </div>
                    </div>
                    <div class="group border border-surface-container rounded-lg p-5 flex items-start gap-4 hover:border-primary hover:bg-surface-container-low transition-all cursor-pointer">
                        <div class="bg-stone-200 p-3 rounded-lg text-on-surface-variant">
                            <span class="material-symbols-outlined">description</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-on-surface group-hover:text-primary transition-colors mb-1">Catálogo de Compatibilidad 2024</h4>
                            <p class="text-xs text-on-surface-variant line-clamp-2">Referencias cruzadas actualizadas para componentes eléctricos B2B.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Columna Derecha: Sistema de Tickets y Estado -->
        <div class="lg:col-span-4 space-y-8">
            <!-- Estado de Tickets Activos -->
            <div class="bg-stone-900 rounded-xl p-1 shadow-xl">
                <div class="bg-stone-900 border border-stone-800 rounded-lg p-6">
                    <h3 class="text-white font-black text-lg mb-6 tracking-tight flex-items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-xl">confirmation_number</span>
                        Mis Tickets Activos
                    </h3>
                    <div class="space-y-4">
                        <div class="bg-stone-800/50 border border-stone-700/50 rounded-lg p-4 hover:bg-stone-800 transition-colors cursor-pointer border-l-4 border-l-primary">
                            <div class="flex justify-between items-start mb-2">
                                <span class="bg-primary-container text-on-primary-container text-[10px] font-black uppercase px-2 py-0.5 rounded-sm">En Revisión</span>
                                <span class="text-stone-400 text-xs font-mono">#TK-8029A</span>
                            </div>
                            <h4 class="text-white font-bold text-sm mb-2">Garantía Filtro DPF Defectuoso</h4>
                            <p class="text-stone-400 text-xs">Actualizado hace 2 horas por Ing. Ramírez</p>
                        </div>

                        <div class="bg-stone-800/50 border border-stone-700/50 rounded-lg p-4 hover:bg-stone-800 transition-colors cursor-pointer border-l-4 border-l-stone-500">
                            <div class="flex justify-between items-start mb-2">
                                <span class="bg-stone-600 text-white text-[10px] font-black uppercase px-2 py-0.5 rounded-sm">Pendiente Cliente</span>
                                <span class="text-stone-400 text-xs font-mono">#TK-7911B</span>
                            </div>
                            <h4 class="text-white font-bold text-sm mb-2">Duda sobre facturación de lote #992</h4>
                            <p class="text-stone-400 text-xs">Requiere fotografía del comprobante de retención.</p>
                        </div>
                    </div>
                    <button class="w-full mt-6 border border-stone-600 text-stone-300 font-bold py-3 rounded-lg text-xs uppercase tracking-widest hover:bg-stone-800 hover:text-white transition-all">
                        Ver Historial Completo
                    </button>
                </div>
            </div>
            
            <!-- Widget de Contacto Directo -->
            <div class="bg-surface-container-lowest rounded-xl p-6 border border-surface-container shadow-sm flex items-center gap-4 group cursor-pointer hover:border-primary transition-colors">
                <div class="w-16 h-16 rounded-full bg-stone-200 overflow-hidden flex-shrink-0 relative">
                    <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=200&auto=format&fit=crop" alt="Asesor" class="w-full h-full object-cover">
                    <span class="absolute bottom-0 right-0 w-4 h-4 bg-lime-500 border-2 border-white rounded-full"></span>
                </div>
                <div>
                    <p class="text-xs text-stone-500 font-bold uppercase tracking-widest mb-1">Tu Asesor Asignado</p>
                    <h4 class="text-lg font-black text-on-surface">Ing. Carla Mendoza</h4>
                    <p class="text-sm text-primary font-medium">Disponible en chat (Responde < 5m)</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
