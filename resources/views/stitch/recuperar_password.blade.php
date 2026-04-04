@extends('layouts.public')

@section('title', 'Recuperar Contraseña')

@push('styles')
<style>
    :root {
        --primary: #4a6400;
        --primary-dim: #405700;
        --on-primary: #deff95;
        --primary-fixed: #cbfc5c;
        --surface-container-lowest: #ffffff;
        --surface-container-high: #e1e2e6;
        --on-surface: #2d2f31;
        --on-surface-variant: #5a5c5e;
        --outline-variant: #acadaf;
        --inverse-surface: #0c0e10;
    }
    .bg-inverse-surface { background-color: var(--inverse-surface); }
    .bg-surface-container-high { background-color: var(--surface-container-high); }
    .bg-surface-container-lowest { background-color: var(--surface-container-lowest); }
    .text-primary-fixed { color: var(--primary-fixed); }
    .bg-primary { background-color: var(--primary); }
    .text-on-primary { color: var(--on-primary); }
    .text-on-surface { color: var(--on-surface); }
    .text-on-surface-variant { color: var(--on-surface-variant); }
</style>
@endpush

@section('content')
<div class="min-h-screen flex items-center justify-center p-6 bg-stone-50 font-['Inter'] relative overflow-hidden">
    <div class="absolute top-0 left-0 w-full h-full opacity-5 pointer-events-none">
        <img class="w-full h-full object-cover grayscale mix-blend-multiply" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDhkEvRZYdIdc4QYo45PuubJEm5QVs10WF62zbIa7DT6oq4vFjMVV71fb6R-5Q-I9AYK9oP6YTe602yhijBCDn1w2REQWYjtlASPHn82lZQRKkWOGVZUF4DRhJh4ejLtrDXGeoqTfEQNflCvLrEWJ6wSmAvF_NJ6GTXSiyulHAcW4azzjG5JABOAm7IulQFth20Xai5efmquomuFwtcGQIirig773NdgUzdhVm_q-jAqrri9TBGOx-_za4g8WbCTmUoCUQRf8Wk7A" alt="Diagrama Técnico">
    </div>
    
    <main class="w-full max-w-lg z-10">
        <div class="bg-surface-container-lowest shadow-2xl rounded-xl overflow-hidden border-t-4 border-primary">
            <header class="bg-inverse-surface px-8 py-10 text-center relative overflow-hidden">
                <div class="relative z-10">
                    <h1 class="text-3xl font-black italic tracking-tighter text-primary-fixed mb-2 font-['Manrope'] uppercase">LA CIMA</h1>
                    <p class="text-[10px] uppercase tracking-[0.2em] text-stone-400 font-bold">División Mayorista de Repuestos</p>
                </div>
                <div class="absolute inset-0 bg-gradient-to-br from-primary/20 to-transparent pointer-events-none"></div>
            </header>
            
            <div class="p-8 md:p-12">
                <div class="mb-10 text-center">
                    <h2 class="text-2xl font-extrabold tracking-tight text-on-surface mb-3 font-['Manrope'] uppercase">Recuperar Contraseña</h2>
                    <p class="text-on-surface-variant leading-relaxed text-sm max-w-xs mx-auto">
                        Ingrese la dirección de correo electrónico vinculada a su cuenta profesional para recibir las instrucciones de restablecimiento.
                    </p>
                </div>
                
                <form class="space-y-6">
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold uppercase tracking-widest text-on-surface-variant flex items-center gap-2">
                            <span class="material-symbols-outlined text-[14px]">alternate_email</span>
                            Correo Corporativo
                        </label>
                        <div class="relative group">
                            <input class="w-full bg-stone-100 border-none rounded-lg px-4 py-4 text-on-surface text-sm focus:ring-2 focus:ring-primary transition-all" type="email" placeholder="usuario@lacima.com" required/>
                        </div>
                    </div>
                    
                    <div class="pt-4">
                        <button class="w-full bg-primary text-white font-bold py-4 rounded-lg flex items-center justify-center gap-3 active:scale-[0.98] transition-transform shadow-lg shadow-primary/20 uppercase tracking-widest text-xs" type="submit">
                            Enviar Enlace de Acceso
                            <span class="material-symbols-outlined">arrow_forward</span>
                        </button>
                    </div>
                </form>
                
                <div class="mt-12 flex flex-col items-center gap-6">
                    <div class="w-12 h-px bg-stone-200"></div>
                    <a class="flex items-center gap-2 text-primary text-xs font-bold uppercase tracking-widest hover:text-primary-dim transition-colors" href="{{ route('login') }}">
                        <span class="material-symbols-outlined text-sm">keyboard_backspace</span>
                        Volver al Inicio de Sesión
                    </a>
                </div>
            </div>
            
            <footer class="bg-stone-50 px-8 py-4 border-t border-stone-100">
                <div class="flex justify-between items-center text-[10px] font-bold text-stone-400 uppercase tracking-tighter">
                    <div class="flex items-center gap-1">
                        <span class="material-symbols-outlined text-[12px]" style="font-variation-settings: 'FILL' 1;">verified_user</span>
                        Sistema Seguro v4.2
                    </div>
                    <div>ID: SEC-LC-992</div>
                </div>
            </footer>
        </div>
    </main>
</div>
@endsection
