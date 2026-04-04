@extends('layouts.public')

@section('title', 'Mayor de Repuesto La Cima - Potencia y Precisión')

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
        --on-surface: #2d2f31;
        --on-surface-variant: #5a5c5e;
    }
    .bg-primary { background-color: var(--primary); }
    .bg-primary-container { background-color: var(--primary-container); }
    .text-primary { color: var(--primary); }
    .text-on-primary { color: var(--on-primary); }
    .text-on-primary-container { color: var(--on-primary-container); }
    .text-primary-container { color: var(--primary-container); }
</style>
@endpush

@section('content')
<main class="font-['Inter']">
    <!-- Sección Hero: Búsqueda de Precisión -->
    <section class="relative min-h-[800px] flex items-center justify-center py-20 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDs3Y7CL32i44Xn4shAtPpvk84XltJEiTJMuPlnBC17eJ-hj0QxChCl3Mw4I9HaJ-smmd4Qh9IEaHZDWU0qalgCeYzVP7bs-XpTH0VmqyPaTgeyzK50mSobQTpufhM77pTKAz7NvqIzaGhsHZyztZMkM3vQSMMSubCuh3hDRnpTBnZlJDVQ20RfnInSL0BZDsdLiYRbFXnqSNSpEuSySoXpas4o0m9MrpOONLRd6VeAnoImFPFwo0vS--4MNIW7yFAh20S0KTZzRQ" alt="Almacén Industrial">
            <div class="absolute inset-0 bg-stone-950/75"></div>
        </div>
        
        <div class="container mx-auto px-6 relative z-10 text-center">
            <div class="max-w-5xl mx-auto">
                <span class="inline-block px-3 py-1 bg-primary text-on-primary text-[10px] font-black uppercase tracking-[0.2em] mb-4">Potencia & Precisión</span>
                <h1 class="text-5xl md:text-7xl font-black text-white leading-tight tracking-tighter mb-6 uppercase font-['Manrope']">
                    MAYOR DE REPUESTO <span class="text-primary-container">LA CIMA</span>
                </h1>
                <p class="text-stone-300 text-lg max-w-2xl mx-auto font-light leading-relaxed mb-12">
                    Distribución mayorista de componentes industriales y automotrices de alto rendimiento. Localiza piezas críticas con precisión absoluta.
                </p>
                
                <!-- Consola de Búsqueda -->
                <div class="bg-white p-1 rounded-xl shadow-2xl max-w-4xl mx-auto overflow-hidden">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-px bg-stone-200">
                        <div class="bg-white p-4">
                            <label class="block text-[10px] font-bold text-stone-500 uppercase mb-2 tracking-widest text-left">Año</label>
                            <select class="w-full border-none bg-transparent font-medium p-0 focus:ring-0">
                                <option>2024</option>
                                <option>2023</option>
                                <option>2022</option>
                            </select>
                        </div>
                        <div class="bg-white p-4">
                            <label class="block text-[10px] font-bold text-stone-500 uppercase mb-2 tracking-widest text-left">Marca</label>
                            <select class="w-full border-none bg-transparent font-medium p-0 focus:ring-0">
                                <option>Toyota</option>
                                <option>Caterpillar</option>
                                <option>Ford</option>
                            </select>
                        </div>
                        <div class="bg-white p-4">
                            <label class="block text-[10px] font-bold text-stone-500 uppercase mb-2 tracking-widest text-left">Modelo</label>
                            <select class="w-full border-none bg-transparent font-medium p-0 focus:ring-0">
                                <option>Hilux</option>
                                <option>Corolla</option>
                                <option>F-150</option>
                            </select>
                        </div>
                        <div class="bg-primary-container p-4 flex items-center justify-center cursor-pointer hover:bg-primary transition-colors group">
                            <span class="material-symbols-outlined text-on-primary-container group-hover:text-white mr-2">search</span>
                            <span class="font-bold uppercase tracking-widest text-on-primary-container group-hover:text-white">Buscar</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Cuadrícula Bento de Categorías -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-6">
            <div class="flex justify-between items-end mb-12">
                <div>
                    <h2 class="text-3xl font-black uppercase tracking-tighter text-on-surface font-['Manrope']">Categorías Destacadas</h2>
                    <div class="h-1 w-24 bg-primary mt-2"></div>
                </div>
                <a class="text-xs font-black uppercase tracking-widest text-primary hover:underline" href="#">Ver Catálogo Completo</a>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 h-[700px]">
                <!-- Motor -->
                <div class="md:col-span-8 group relative overflow-hidden rounded-xl bg-stone-100">
                    <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAiuQeey5lmq6st-vJo1TRQIs8oQtq_4Cg3QyJcj3j5bJguRJRMBb8ZSC_EXi5lrwaP7iFhysnzJ-1xPxNGrK4UF7AT2OeN8ElIvXkr9-fKhD32L0ADYy9Ey15LiRkDN8mJeDuWdAW5rDzkxw-EYW2ydO_BYYgkeF9JIGC8kwEVf-n5FRVlF_rtG7bTZ9VsR_-6AslLZLeyVYNZWjszYl7HOoO_0ZWqNEcN2WLJnxoqR8dzy5OKZhKk8pdLOhI6kvQ7oAHsQ2gQeQ" alt="Motor">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-8">
                        <span class="text-primary-container text-xs font-black uppercase tracking-[0.3em]">Potencia Máxima</span>
                        <h3 class="text-4xl font-black text-white uppercase tracking-tighter mt-2 font-['Manrope']">Sistemas de Motor</h3>
                        <p class="text-stone-300 mt-4 max-w-sm font-light">Pistones, árboles de levas y kits completos de reparación para servicio pesado.</p>
                    </div>
                </div>
                
                <!-- Frenos -->
                <div class="md:col-span-4 group relative overflow-hidden rounded-xl bg-stone-900">
                    <img class="w-full h-full object-cover opacity-60 transition-transform duration-700 group-hover:scale-105" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCNjAH9S_Dx8VtU7mF1yl1gIoO1HHxRUQR20jPWmEZ_fWPK0Lf-aqaHg5SbId7ALpHlPm1IBVe6hQPm83-NLF_KRSd1NILUJYVRLn7UO6bSjWbJHrwIEjbFqo-DEe4gv3JFYAtDUXn6VNxmvX1mo4hAlQY5e3qx9t69T02-YM-fgbgyu5g29n1SbpBH5IfDiboMUFBwLW5HUBLf0gL-uFhYCkYCmLrNxaXuJfXidw71gc1TWNKpa50EjrPRsAU9-GWS_sIc880L1A" alt="Frenos">
                    <div class="absolute inset-0 flex flex-col justify-end p-8">
                        <h3 class="text-2xl font-black text-white uppercase tracking-tighter font-['Manrope']">Frenado y Seguridad</h3>
                        <button class="mt-4 w-fit bg-white/10 backdrop-blur-md text-white text-[10px] font-bold uppercase tracking-widest px-4 py-2 border border-white/20 hover:bg-white hover:text-black transition-all">Explorar</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Banner B2B -->
    <section class="py-20 bg-stone-950 overflow-hidden relative">
        <div class="container mx-auto px-6 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-4xl md:text-5xl font-black text-white uppercase tracking-tighter leading-none mb-6 font-['Manrope']">
                        SOLUCIONES <br/> <span class="text-primary">MAYORISTAS B2B</span>
                    </h2>
                    <p class="text-stone-400 mb-8 text-lg font-light leading-relaxed">
                        Diseñado específicamente para Talleres, Flotas y Revendedores. Acceda a precios exclusivos por volumen, gestión de inventario en tiempo real y despacho prioritario a nivel nacional.
                    </p>
                    <ul class="space-y-4 mb-10">
                        <li class="flex items-center text-white font-bold text-sm uppercase tracking-widest">
                            <span class="material-symbols-outlined text-primary mr-3">check_circle</span>
                            Facturación Fiscal Personalizada
                        </li>
                        <li class="flex items-center text-white font-bold text-sm uppercase tracking-widest">
                            <span class="material-symbols-outlined text-primary mr-3">check_circle</span>
                            Soporte Técnico Especializado
                        </li>
                    </ul>
                    <button class="bg-primary text-white px-8 py-4 font-black uppercase tracking-[0.2em] rounded-sm hover:scale-105 transition-transform">
                        Solicitar Registro B2B
                    </button>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-4 pt-12">
                        <div class="aspect-square bg-stone-900 rounded-lg p-6 flex flex-col justify-center items-center text-center border border-stone-800">
                            <span class="text-4xl font-black text-primary mb-2">+15k</span>
                            <span class="text-[10px] text-stone-500 font-bold uppercase tracking-widest">SKUs Disponibles</span>
                        </div>
                        <div class="aspect-square bg-stone-900 rounded-lg p-6 flex flex-col justify-center items-center text-center border border-stone-800">
                            <span class="text-4xl font-black text-primary mb-2">24h</span>
                            <span class="text-[10px] text-stone-500 font-bold uppercase tracking-widest">Tiempo Despacho</span>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div class="aspect-square bg-stone-800 rounded-lg p-6 flex flex-col justify-center items-center text-center border border-stone-700">
                            <span class="text-4xl font-black text-primary mb-2">100%</span>
                            <span class="text-[10px] text-stone-500 font-bold uppercase tracking-widest">Garantía OEM</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
