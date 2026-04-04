@extends('layouts.public')

@section('title', 'Detalle de Turbocargador OEM - Forge-X GT35R')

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
        --error: #b02500;
    }
    .bg-surface-container-low { background-color: var(--surface-container-low); }
    .bg-surface-container-lowest { background-color: var(--surface-container-lowest); }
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
<main class="pt-24 pb-12 px-4 md:px-12 max-w-[1600px] mx-auto font-['Inter']">
    <!-- Breadcrumbs -->
    <nav class="flex items-center gap-2 mb-8 text-on-surface-variant text-[10px] font-bold uppercase tracking-widest">
        <a class="hover:text-primary" href="#">Catálogo</a>
        <span class="material-symbols-outlined text-[12px]">chevron_right</span>
        <a class="hover:text-primary" href="#">Sistemas de Motor</a>
        <span class="material-symbols-outlined text-[12px]">chevron_right</span>
        <a class="hover:text-primary" href="#">Turbocargadores</a>
        <span class="material-symbols-outlined text-[12px]">chevron_right</span>
        <span class="text-on-surface font-bold">Serie Forge-X GT35R</span>
    </nav>

    <!-- Sección Principal del Producto -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-16">
        <!-- Galería de Imágenes (Estilo Bento) -->
        <div class="lg:col-span-7 grid grid-cols-4 gap-4 h-[600px]">
            <div class="col-span-4 row-span-3 bg-surface-container-high rounded-xl overflow-hidden relative group">
                <img class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAYFRqP4ysiCBJMGq8RuTsHkQZhxcO1iIIxR2aO-6VLOEzky95m4XeHXKlH67ennq_ANlPFeZ_3NmlDIa6cj-x3jxViTyM0b5F4-jzsCfRf5snT1SbS2Xg50RjLqROGDHsxJGY1yitnG_flmGFbuYoqe4gIBVpBLVIw_R531ZXE4CIvGywGa9x4TcFx62n2zpYLHi8_aja0weyHkQ4u0qHgiq28YTJ5SqaYJpiH77npwSjq3ORJJ4rr-44q0phqqZWeY2_9ZQWSug" alt="Turbocargador">
                <div class="absolute inset-0 bg-black/10 group-hover:bg-transparent transition-all duration-300"></div>
            </div>
            <div class="col-span-1 bg-surface-container rounded-xl overflow-hidden cursor-pointer hover:ring-2 hover:ring-primary transition-all">
                <img class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBjRrfrlgHUMYLJ0RB570-FfwpYVwmiUfdnDT70_Y29SzzFAtpqXagoO9HQL2LxUzM6qGv0-UwpGo9Ip3jWYzj0MXIP3itFNGSse5tYOLNmAjHymmIqwpDfcH4XoKc4Yuk0MpOcB_i0yXnorDEwmA74Pe2e7_t_uqzoL5ENTaoxiGWq9LpSB5XogiQ_QD0LcZZfd3sCnN5go7xBLvGqX5xf2ZDJ452rOIDP6lJvG0DXmqxk2APXqvqY_efu3wKPEIi06b3waODFow" alt="Detalle 1">
            </div>
            <div class="col-span-1 bg-surface-container rounded-xl overflow-hidden cursor-pointer hover:ring-2 hover:ring-primary transition-all">
                <img class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBVkmZgXPIDtInI9T8Ii7418EbUfpR61sbwFfIdtX9AI9IU5sXYL8BVugplelS27zVrl4bbdfnaGC7uPIbRwfap8rD6wB4-PYyTBuUk6vbDT8yKx1tPFIxHxBSeg_eqG9T-KEBxtvs6evu1WJFZOUiIsfg4cG1vAZ21Fq4JUWcCyL4BYITFHTNYnP7jpP4EhNwEptJe_B8-goZBG90unuAdzreefWVxU2z3Hs4Ik1T18MNrNXNG5KTdtZgFNa2Z1zoEzXz7wDaipg" alt="Detalle 2">
            </div>
            <div class="col-span-1 bg-surface-container rounded-xl overflow-hidden cursor-pointer hover:ring-2 hover:ring-primary transition-all">
                <img class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCxzJvItRID-od76CGnohhpvxEjFpifDzm9zl32qJeM_H0Rfq2t3q6jQJuM4OlqjPZm1fuU2Cv-knNiyMUbuNmWe9I-NHCxvUxWmdSF2pcwhb1ivUWnFFy5OL4gAtqkN4mc19CsnY5yg6W9L7m4kThXqSfgNkNlryS0ok6Z7vz5hdmVMnJVfq8IZAyPIwvXzoDQ0RtWMZ8HZaFHVWTUQYUodFcweY6XiIhrv8GiHffn-QEJmKCdICeJDCkFExUb6fw0vttuQQuZTg" alt="Detalle 3">
            </div>
            <div class="col-span-1 bg-zinc-900 rounded-xl flex items-center justify-center text-white font-bold text-xl cursor-pointer hover:bg-zinc-800 transition-colors">+12</div>
        </div>

        <!-- Especificaciones y CTA -->
        <div class="lg:col-span-5 flex flex-col justify-between py-2">
            <div>
                <span class="inline-block px-3 py-1 bg-primary-container text-on-primary-container font-bold text-[11px] tracking-widest uppercase rounded-sm mb-4">Grado Industrial OEM</span>
                <h1 class="text-5xl font-black text-on-surface leading-none mb-2 tracking-tighter uppercase font-['Manrope']">Turbo Forge-X GT35R</h1>
                <p class="text-on-surface-variant mb-8 max-w-md">Turbocargador de alto flujo diseñado con precisión para motores diesel y gasolina de alto rendimiento. Optimizado para la disipación de calor y resistencia extrema.</p>
                <div class="grid grid-cols-2 gap-y-6 gap-x-12 mb-10">
                    <div>
                        <p class="text-[10px] font-bold text-on-surface-variant uppercase tracking-tighter mb-1">Identificación SKU</p>
                        <p class="font-bold text-on-surface">LC-TRBO-GT35R-V2</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-on-surface-variant uppercase tracking-tighter mb-1">Equivalente OEM</p>
                        <p class="font-bold text-on-surface">06K145722H / 53049880001</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-on-surface-variant uppercase tracking-tighter mb-1">Fabricante</p>
                        <p class="font-bold text-on-surface">La Cima Automotive</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-on-surface-variant uppercase tracking-tighter mb-1">Garantía</p>
                        <p class="font-bold text-on-surface">24 Meses / Km Ilimitado</p>
                    </div>
                </div>
            </div>
            <div class="bg-surface-container-low p-8 rounded-xl border-l-4 border-primary shadow-sm">
                <div class="flex items-end justify-between mb-6">
                    <div>
                        <p class="text-[10px] font-bold text-on-surface-variant uppercase mb-1">Precio Mayorista B2B</p>
                        <div class="flex items-center gap-2">
                            <span class="text-4xl font-black text-on-surface">$1,459.99</span>
                            <span class="text-on-surface-variant line-through text-sm">$1,850.00</span>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="flex items-center gap-1 text-primary font-bold text-xs mb-1">
                            <span class="material-symbols-outlined text-sm">check_circle</span>
                            Stock Disponible
                        </span>
                        <p class="text-[10px] text-on-surface-variant uppercase">Envío en 24 horas</p>
                    </div>
                </div>
                <div class="flex gap-4">
                    <div class="w-24 bg-surface-container-high rounded-md flex items-center justify-between px-3">
                        <button class="text-on-surface hover:text-primary"><span class="material-symbols-outlined">remove</span></button>
                        <span class="font-bold">1</span>
                        <button class="text-on-surface hover:text-primary"><span class="material-symbols-outlined">add</span></button>
                    </div>
                    <button class="flex-1 bg-primary text-on-primary font-bold py-4 rounded-md uppercase tracking-widest text-sm hover:bg-primary-dim transition-all flex items-center justify-center gap-3">
                        <span class="material-symbols-outlined">shopping_cart</span>
                        Agregar al Pedido
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Rejilla de Especificaciones Técnicas -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
        <div class="md:col-span-2">
            <h2 class="text-2xl font-black uppercase tracking-tighter mb-6 flex items-center gap-3 font-['Manrope']">
                <span class="w-10 h-[2px] bg-primary"></span>
                Especificaciones Técnicas
            </h2>
            <div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm border border-surface-container">
                <table class="w-full text-left">
                    <tbody>
                        <tr class="bg-surface-container-low border-b border-transparent">
                            <td class="py-4 px-6 font-bold text-on-surface text-xs uppercase tracking-tight w-1/3">Tipo de Rodamiento</td>
                            <td class="py-4 px-6 text-on-surface-variant italic">Rodamiento de Bolas Cerámico Dual</td>
                        </tr>
                        <tr class="border-b border-transparent">
                            <td class="py-4 px-6 font-bold text-on-surface text-xs uppercase tracking-tight">Inductor del Compresor</td>
                            <td class="py-4 px-6 text-on-surface-variant">61.4mm</td>
                        </tr>
                        <tr class="bg-surface-container-low border-b border-transparent">
                            <td class="py-4 px-6 font-bold text-on-surface text-xs uppercase tracking-tight">Exductor del Compresor</td>
                            <td class="py-4 px-6 text-on-surface-variant">82.0mm</td>
                        </tr>
                        <tr class="border-b border-transparent">
                            <td class="py-4 px-6 font-bold text-on-surface text-xs uppercase tracking-tight">Carcasa de Turbina</td>
                            <td class="py-4 px-6 text-on-surface-variant italic">Brida A/R 0.82 T3</td>
                        </tr>
                        <tr class="bg-surface-container-low border-b border-transparent">
                            <td class="py-4 px-6 font-bold text-on-surface text-xs uppercase tracking-tight">Grado de Material</td>
                            <td class="py-4 px-6 text-on-surface-variant">Aleación Inconel de Alto Níquel</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Logística y Stock -->
        <div>
            <h2 class="text-2xl font-black uppercase tracking-tighter mb-6 flex items-center gap-3 font-['Manrope']">
                <span class="w-10 h-[2px] bg-primary"></span>
                Logística y Stock
            </h2>
            <div class="space-y-4">
                <div class="bg-surface-container-lowest p-5 rounded-xl flex items-center justify-between border border-surface-container shadow-sm">
                    <div class="flex items-center gap-4">
                        <span class="material-symbols-outlined text-primary">warehouse</span>
                        <div>
                            <p class="font-bold text-on-surface uppercase text-xs tracking-tight">Sede Central - Hamburgo</p>
                            <p class="text-[10px] text-stone-400 uppercase">Nodo Intercontinental</p>
                        </div>
                    </div>
                    <span class="text-on-surface font-black">42 Unid.</span>
                </div>
                <div class="bg-surface-container-lowest p-5 rounded-xl flex items-center justify-between border border-surface-container shadow-sm">
                    <div class="flex items-center gap-4">
                        <span class="material-symbols-outlined text-primary">warehouse</span>
                        <div>
                            <p class="font-bold text-on-surface uppercase text-xs tracking-tight">Centro Regional - Ciudad de México</p>
                            <p class="text-[10px] text-stone-400 uppercase">Despacho Inmediato</p>
                        </div>
                    </div>
                    <span class="text-on-surface font-black">18 Unid.</span>
                </div>
            </div>
            <div class="mt-6 bg-zinc-900 text-zinc-100 p-6 rounded-xl flex items-start gap-4 shadow-xl">
                <span class="material-symbols-outlined text-primary">info</span>
                <div>
                    <p class="font-bold text-sm uppercase mb-1">Descuento por Volumen</p>
                    <p class="text-xs text-zinc-400">Pida más de 10 unidades para desbloquear el Nivel 3 de precios industriales (-15%).</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección de Compatibilidad -->
    <section class="mb-16">
        <h2 class="text-4xl font-black uppercase tracking-tighter leading-none mb-8 font-['Manrope']">Matriz de Compatibilidad de Vehículos</h2>
        <div class="overflow-x-auto rounded-xl border border-surface-container shadow-sm">
            <table class="w-full min-w-[800px] text-left">
                <thead class="bg-stone-900 text-white">
                    <tr>
                        <th class="py-5 px-8 font-bold uppercase text-xs tracking-widest">Marca</th>
                        <th class="py-5 px-8 font-bold uppercase text-xs tracking-widest">Modelo / Familia</th>
                        <th class="py-5 px-8 font-bold uppercase text-xs tracking-widest">Rango de Año</th>
                        <th class="py-5 px-8 font-bold uppercase text-xs tracking-widest">Variante de Motor</th>
                        <th class="py-5 px-8 font-bold uppercase text-xs tracking-widest">Nota de Ajuste</th>
                    </tr>
                </thead>
                <tbody class="bg-surface-container-lowest">
                    <tr class="border-b border-surface-container hover:bg-lime-50 transition-colors">
                        <td class="py-5 px-8 font-bold text-on-surface">Mercedes-Benz</td>
                        <td class="py-5 px-8 text-on-surface-variant">Actros MP4 / Arocs</td>
                        <td class="py-5 px-8 text-on-surface-variant">2012 - 2021</td>
                        <td class="py-5 px-8 text-on-surface-variant font-mono">OM 471 LA</td>
                        <td class="py-5 px-8 text-primary font-bold text-[10px] uppercase">Reemplazo Exacto</td>
                    </tr>
                    <tr class="border-b border-surface-container hover:bg-lime-50 transition-colors">
                        <td class="py-5 px-8 font-bold text-on-surface">Volvo Trucks</td>
                        <td class="py-5 px-8 text-on-surface-variant">Serie FH16 / FM</td>
                        <td class="py-5 px-8 text-on-surface-variant">2014 - 2023</td>
                        <td class="py-5 px-8 text-on-surface-variant font-mono">D13C / D16K</td>
                        <td class="py-5 px-8 text-on-surface-variant text-[10px] uppercase font-bold">Kit de Empacaduras Incluido</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</main>
@endsection
