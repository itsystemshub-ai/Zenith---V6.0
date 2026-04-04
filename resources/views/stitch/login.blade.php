@extends('layouts.public')

@section('title', 'Acceso Seguro')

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
        --surface-container-high: #e1e2e6;
        --on-surface: #2d2f31;
        --on-surface-variant: #5a5c5e;
        --outline-variant: #acadaf;
    }
    .bg-surface-container-low { background-color: var(--surface-container-low); }
    .bg-surface-container-high { background-color: var(--surface-container-high); }
    .bg-surface-container-lowest { background-color: var(--surface-container-lowest); }
    .text-primary { color: var(--primary); }
    .bg-primary { background-color: var(--primary); }
    .bg-primary-container { background-color: var(--primary-container); }
    .text-on-primary-container { color: var(--on-primary-container); }
    .text-on-surface { color: var(--on-surface); }
    .text-on-surface-variant { color: var(--on-surface-variant); }
</style>
@endpush

@section('content')
<div class="relative min-h-screen flex items-center justify-center overflow-hidden font-['Inter']">
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-zinc-950/70 z-10"></div>
        <img class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBc6_OZ_OC-JC12ANFxKa4zlqDGT1VmtU5GUQjrmH88MkSjndtoYZAdYom9yFE40HUxRZD603XbBlsdo1dNvf2GMRZB98jnbSBUS29zz0web6MCzJU2p5HRLl4PbU8QIyXWGxRtCpg0aTOizPte1yqp_BlXfg9n6VR6T-OAj5NE2n33KGcRhtLOvEFCSGwPBhQ7bQ0j4m8ZMSvIN_NW813rhFkG7rAKikbxTs1E6iqfqjZaaGmqZ5Y3od6CGC1dtZz1rLl176-NyA" alt="Taller Industrial">
    </div>
    
    <main class="relative z-20 w-full max-w-5xl px-6 grid grid-cols-1 md:grid-cols-12 gap-0 shadow-2xl shadow-black/50 overflow-hidden bg-white/90 backdrop-blur-md rounded-xl">
        <div class="md:col-span-7 p-10 md:p-16 flex flex-col justify-between">
            <div>
                <div class="mb-12">
                    <span class="text-2xl font-black italic tracking-tighter text-primary font-['Manrope'] uppercase">LA CIMA</span>
                </div>
                <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight text-on-surface mb-2 font-['Manrope'] uppercase">
                    Acceso Seguro
                </h1>
                <p class="text-on-surface-variant text-lg mb-10">
                    Gestión técnica de repuestos y logística industrial.
                </p>
                <form class="space-y-6 max-w-md">
                    <div>
                        <label class="block text-sm font-bold uppercase tracking-wider text-on-surface-variant mb-2">Correo Electrónico</label>
                        <input class="w-full px-4 py-3 bg-stone-100 border-none rounded-lg focus:ring-2 focus:ring-primary text-on-surface transition-all" type="email" placeholder="usuario@lacima.com" required/>
                    </div>
                    <div>
                        <label class="block text-sm font-bold uppercase tracking-wider text-on-surface-variant mb-2">Contraseña</label>
                        <input class="w-full px-4 py-3 bg-stone-100 border-none rounded-lg focus:ring-2 focus:ring-primary text-on-surface transition-all" type="password" placeholder="••••••••" required/>
                    </div>
                    <div class="flex items-center justify-between">
                        <label class="flex items-center space-x-2 cursor-pointer group">
                            <input class="w-5 h-5 rounded border-none bg-stone-200 text-primary focus:ring-primary transition-all" type="checkbox"/>
                            <span class="text-sm font-medium text-on-surface-variant group-hover:text-on-surface">Recordarme</span>
                        </label>
                        <a class="text-sm font-bold text-primary hover:text-primary-dim transition-colors uppercase tracking-tight" href="#">¿Olvidó su contraseña?</a>
                    </div>
                    <button class="w-full py-4 bg-primary text-white font-bold uppercase tracking-widest text-sm rounded-lg hover:bg-primary-dim active:scale-[0.98] transition-all duration-200 shadow-lg shadow-primary/20" type="submit">
                        Ingresar
                    </button>
                </form>
            </div>
            <div class="mt-16 pt-8 border-t border-stone-200">
                <p class="text-xs font-bold text-stone-400 uppercase tracking-widest leading-loose">
                    SISTEMA DE GESTIÓN DE INVENTARIOS V4.2 <br/>
                    © 2024 MAYOR DE REPUESTO LA CIMA S.A.
                </p>
            </div>
        </div>
        
        <div class="md:col-span-5 bg-surface-container-lowest p-10 md:p-16 flex flex-col justify-center">
            <div class="space-y-8">
                <div>
                    <h2 class="text-2xl font-extrabold text-on-surface mb-4 font-['Manrope'] uppercase">Nuevo Cliente</h2>
                    <p class="text-on-surface-variant text-sm leading-relaxed mb-6">
                        Acceda a nuestro catálogo exclusivo de repuestos industriales y optimice su cadena de suministro hoy mismo.
                    </p>
                    <a class="inline-flex items-center space-x-2 text-primary font-bold uppercase tracking-tight text-sm hover:underline" href="#">
                        <span>Crear Cuenta Personal</span>
                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                </div>
                <div class="p-6 bg-primary-container/30 rounded-xl border border-primary-container">
                    <div class="flex items-start space-x-4">
                        <div class="bg-primary-container p-2 rounded-lg">
                            <span class="material-symbols-outlined text-on-primary-container">business</span>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-on-primary-container mb-2 font-['Manrope'] uppercase">Registro B2B</h3>
                            <p class="text-on-primary-container/80 text-sm mb-4">
                                ¿Es usted un distribuidor mayorista? Solicite acceso a precios corporativos y órdenes masivas.
                            </p>
                            <button class="px-4 py-2 bg-on-primary-container text-white font-bold text-xs uppercase tracking-widest rounded hover:bg-black transition-colors">
                                Registro Corporativo
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection
