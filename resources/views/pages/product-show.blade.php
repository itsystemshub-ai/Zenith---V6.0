@extends('layouts.public')

@section('title', $product->name . ' - Mayor de Repuestos LA CIMA, C.A.')

@section('content')
<div class="zn-fade-up">
    <main class="pt-4 pb-12 px-4 md:px-12 max-w-[1600px] mx-auto">
        <!-- Breadcrumbs -->
        <nav class="flex items-center gap-2 mb-10 text-on-surface-variant uppercase tracking-widest text-[10px] font-bold">
            <a class="hover:text-[--zn-primary] transition-colors" href="{{ route('home') }}">Inicio</a>
            <span class="material-symbols-outlined text-[12px]">chevron_right</span>
            <a class="hover:text-[--zn-primary] transition-colors" href="{{ route('products.index') }}">Catálogo Maestro</a>
            <span class="material-symbols-outlined text-[12px]">chevron_right</span>
            @if ($product->category)
                <a class="hover:text-[--zn-primary] transition-colors" href="{{ route('categories.show', $product->category->slug) }}">{{ $product->category->name }}</a>
                <span class="material-symbols-outlined text-[12px]">chevron_right</span>
            @endif
            <span class="text-on-surface">{{ $product->name }}</span>
        </nav>

        <!-- Product Hero Section -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 mb-20">
            <!-- Image Gallery (Technical Focus) -->
            <div class="lg:col-span-7 grid grid-cols-4 gap-4 h-[600px]">
                <div class="col-span-4 row-span-4 bg-[#f0f0f3] rounded-sm overflow-hidden relative group border border-[#e2e2e5] flex items-center justify-center p-12">
                    @if ($product->image)
                        <img class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-700" 
                             src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                    @else
                        <div class="text-center opacity-20">
                            <span class="material-symbols-outlined" style="font-size: 160px;">package_2</span>
                        </div>
                    @endif
                    <div class="absolute top-6 left-6 flex flex-col gap-2">
                        <span style="background: var(--zn-primary); color: #000; font-size: 10px; font-weight: 900; text-transform: uppercase; padding: 6px 12px; border-radius: 1px; letter-spacing: 1px;">CALIDAD PREMIUM QSP</span>
                    </div>
                </div>
            </div>

            <!-- Product Specs & CTA -->
            <div class="lg:col-span-5 flex flex-col justify-start py-2">
                <div class="mb-10">
                    <span class="inline-block px-3 py-1 bg-[#e2e2e5] text-[#5a5c5e] font-bold text-[10px] tracking-widest uppercase rounded-sm mb-6 border border-[#dbdde0]">
                        {{ $product->category?->name ?? 'REPUESTO INDUSTRIAL' }}
                    </span>
                    <h1 style="font-size: 56px; font-weight: 900; color: #000; text-transform: uppercase; letter-spacing: -3px; line-height: 0.9; margin-bottom: 24px;">
                        {{ $product->name }}
                    </h1>
                    <p style="font-size: 15px; color: #5a5c5e; font-weight: 500; line-height: 1.6; max-width: 480px; margin-bottom: 40px;">
                        {{ $product->description ?? 'Componente de alta precisión diseñado para aplicaciones de alto rendimiento. Fabricado bajo estándares OEM para garantizar máxima durabilidad y compatibilidad técnica.' }}
                    </p>
                    
                    <div class="grid grid-cols-2 gap-y-8 gap-x-12 mb-12 border-t border-[#f0f0f3] pt-8">
                        <div>
                            <p style="font-size: 10px; font-weight: 900; color: #acadaf; text-transform: uppercase; tracking: 1px; margin-bottom: 4px;">Identificación SKU</p>
                            <p style="font-size: 16px; font-weight: 900; color: #000; font-family: 'Courier New', monospace;">{{ $product->sku ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p style="font-size: 10px; font-weight: 900; color: #acadaf; text-transform: uppercase; tracking: 1px; margin-bottom: 4px;">Fabricante</p>
                            <p style="font-size: 16px; font-weight: 900; color: #000;">{{ $product->attributes['fabricante'] ?? 'LA CIMA QSP' }}</p>
                        </div>
                        <div>
                            <p style="font-size: 10px; font-weight: 900; color: #acadaf; text-transform: uppercase; tracking: 1px; margin-bottom: 4px;">Garantía</p>
                            <p style="font-size: 16px; font-weight: 900; color: #000;">12 Meses / Defecto Fab.</p>
                        </div>
                        <div>
                            <p style="font-size: 10px; font-weight: 900; color: #acadaf; text-transform: uppercase; tracking: 1px; margin-bottom: 4px;">Condición</p>
                            <p style="font-size: 16px; font-weight: 900; color: var(--zn-primary);">NUEVO CERTIFICADO</p>
                        </div>
                    </div>
                </div>

                <div class="bg-[#f0f0f3] p-10 rounded-sm border-l-8 border-[--zn-primary] shadow-sm">
                    <div class="flex items-end justify-between mb-8">
                        <div>
                            <p style="font-size: 11px; font-weight: 900; color: #5a5c5e; text-transform: uppercase; tracking: 1px; margin-bottom: 6px;">Precio de Mayorista (USD)</p>
                            <div class="flex items-center gap-3">
                                <span style="font-size: 48px; font-weight: 900; color: #000; line-height: 1;">
                                    @if ($product->price)
                                        ${{ number_format($product->price, 2) }}
                                    @else
                                        Consultar
                                    @endif
                                </span>
                            </div>
                        </div>
                        <div class="text-right">
                            @if ($product->stock > 0)
                                <span class="flex items-center gap-2 text-[#22c55e] font-black text-[12px] uppercase tracking-tighter mb-2">
                                    <span class="material-symbols-outlined" style="font-size: 18px;">check_circle</span>
                                    STOCK DISPONIBLE
                                </span>
                                <p style="font-size: 10px; color: #acadaf; font-weight: 900; text-transform: uppercase;">DESPACHO INMEDIATO</p>
                            @else
                                <span class="flex items-center gap-2 text-[#dc2626] font-black text-[12px] uppercase tracking-tighter mb-2">
                                    <span class="material-symbols-outlined" style="font-size: 18px;">error</span>
                                    CONSULTAR PEDIDO
                                </span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="flex flex-col gap-4">
                        @if ($product->stock > 0)
                            <form action="{{ route('cart.add', $product) }}" method="POST" class="flex gap-4">
                                @csrf
                                <div class="w-32 bg-white rounded-sm flex items-center justify-between px-4 border border-[#e2e2e5]">
                                    <button type="button" onclick="this.parentNode.querySelector('input').stepDown()" class="hover:text-[--zn-primary]"><span class="material-symbols-outlined">remove</span></button>
                                    <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-10 border-none text-center font-bold focus:ring-0 bg-transparent">
                                    <button type="button" onclick="this.parentNode.querySelector('input').stepUp()" class="hover:text-[--zn-primary]"><span class="material-symbols-outlined">add</span></button>
                                </div>
                                <button type="submit" class="flex-1 bg-[#0c0e10] text-white font-black py-5 rounded-sm uppercase tracking-[3px] text-xs hover:bg-[--zn-primary] hover:text-[#000] transition-all flex items-center justify-center gap-4">
                                    <span class="material-symbols-outlined">shopping_cart</span>
                                    Añadir al Carrito
                                </button>
                            </form>
                        @endif
                        <a href="https://wa.me/584244582766?text=Hola, me interesa el producto {{ $product->name }} (SKU: {{ $product->sku ?? 'N/A' }})"
                           target="_blank" class="w-full bg-[#25d366] text-white font-black py-5 rounded-sm uppercase tracking-[3px] text-xs hover:bg-white hover:text-[#25d366] border-2 border-transparent hover:border-[#25d366] transition-all flex items-center justify-center gap-4">
                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.438 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.438-9.89 9.886-.001 2.15.633 3.557 1.623 5.056l-1.02 3.732 3.867-.733zm9.509-5.399c-.19-.096-1.125-.555-1.299-.613-.174-.059-.3-.088-.426.095-.126.183-.487.613-.597.74-.11.127-.22.143-.41.047-.19-.096-.801-.295-1.526-.94-.564-.503-.945-1.125-1.055-1.317-.11-.19-.012-.293.083-.388.086-.085.19-.222.285-.333.095-.11.127-.188.19-.313.063-.127.031-.238-.016-.333-.047-.095-.426-1.028-.583-1.41-.154-.376-.324-.316-.426-.321-.11-.005-.236-.006-.363-.006s-.331.048-.505.238c-.174.19-.663.648-.663 1.58s.678 1.831.773 1.958c.095.127 1.332 2.035 3.228 2.854.452.195.803.311 1.077.399.453.144.866.124 1.192.075.364-.055 1.125-.459 1.283-.902.158-.444.158-.825.11-.902-.047-.077-.174-.124-.364-.22z"/></svg>
                            Consultar vía WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Technical Specification Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 mb-20">
            <div class="lg:col-span-2">
                <h2 style="font-size: 28px; font-weight: 900; text-transform: uppercase; color: #000; letter-spacing: -1px; margin-bottom: 32px; display: flex; align-items: center; gap: 16px;">
                    <span style="width: 40px; height: 3px; background: var(--zn-primary);"></span>
                    Ficha Técnica Industrial
                </h2>
                <div class="bg-white rounded-sm overflow-hidden border border-[#e2e2e5] shadow-sm">
                    <table class="w-full text-left">
                        <tbody>
                            @if ($product->attributes && is_array($product->attributes))
                                @foreach ($product->attributes as $key => $value)
                                    <tr class="{{ $loop->even ? 'bg-[#f6f6f9]' : '' }} border-b border-[#e2e2e5]/50">
                                        <td class="py-5 px-8 font-black text-[#000] text-[11px] uppercase tracking-wider w-1/3">{{ str_replace('_', ' ', $key) }}</td>
                                        <td class="py-5 px-8 text-[#5a5c5e] font-bold text-sm">{{ is_array($value) ? implode(', ', $value) : $value }}</td>
                                    </tr>
                                @endforeach
                            @endif
                            <tr class="bg-zinc-950 text-white">
                                <td class="py-5 px-8 font-black text-[11px] uppercase tracking-wider">CERTIFICACIÓN</td>
                                <td class="py-5 px-8 font-bold text-sm">CALIDAD QSP ISO 9001:2015</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Logistics and Compatibility -->
            <div>
                <h2 style="font-size: 28px; font-weight: 900; text-transform: uppercase; color: #000; letter-spacing: -1px; margin-bottom: 32px; display: flex; align-items: center; gap: 16px;">
                    <span style="width: 40px; height: 3px; background: var(--zn-primary);"></span>
                    Logística LA CIMA
                </h2>
                <div class="space-y-4">
                    <div class="bg-white p-6 rounded-sm border border-[#e2e2e5] shadow-sm flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <span class="material-symbols-outlined text-[--zn-primary]" style="font-size: 32px;">warehouse</span>
                            <div>
                                <p style="font-size: 12px; font-weight: 900; color: #000; text-transform: uppercase;">ALMACÉN CENTRAL</p>
                                <p style="font-size: 10px; font-weight: 700; color: #acadaf; text-transform: uppercase;">Estado Carabobo, VE</p>
                            </div>
                        </div>
                        <span style="font-weight: 900; color: #000;">{{ $product->stock }} UNIDADES</span>
                    </div>
                </div>
                <div class="mt-8 bg-zinc-950 text-white p-8 rounded-sm">
                    <div class="flex items-start gap-4 mb-4">
                        <span class="material-symbols-outlined text-[--zn-primary]">info</span>
                        <div>
                            <p style="font-size: 14px; font-weight: 900; text-transform: uppercase; margin-bottom: 8px;">Descuento por Volumen</p>
                            <p style="font-size: 12px; color: #acadaf; font-weight: 400; line-height: 1.6;">Consulte precios especiales para compras superiores a 24 unidades. Ideal para rectificadoras y flotas de transporte.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related products -->
        @if ($relatedProducts->count() > 0)
            <div style="margin-top:100px;">
                <h2 style="font-size: 36px; font-weight: 900; text-transform: uppercase; color: #000; letter-spacing: -2px; margin-bottom: 48px; text-align: center;">
                    COMPONENTES <span style="color: var(--zn-primary);">COMPLEMENTARIOS</span>
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($relatedProducts as $related)
                        <div class="group bg-white overflow-hidden flex flex-col transition-all hover:translate-y-[-4px] shadow-sm border border-[#e2e2e5] zn-card-industrial">
                            <a href="{{ route('products.show', $related->slug) }}">
                                <div class="relative aspect-square bg-[#f0f0f3] overflow-hidden flex items-center justify-center p-8">
                                    @if ($related->image)
                                        <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->name }}"
                                            style="width:100%; height:100%; object-fit:contain; transition:transform 0.4s;"
                                            class="group-hover:scale-110">
                                    @else
                                        <span class="material-symbols-outlined" style="font-size:48px; color:#dbdde0;">package_2</span>
                                    @endif
                                </div>
                                <div class="p-6">
                                    <h3 style="font-size: 14px; font-weight: 900; color: #000; text-transform: uppercase; margin-bottom: 8px; height: 34px; overflow: hidden;">{{ $related->name }}</h3>
                                    <div class="flex justify-between items-center mt-4">
                                        <p style="font-size: 18px; font-weight: 900; color: #000;">${{ number_format($related->price, 2) }}</p>
                                        <span class="material-symbols-outlined" style="color: var(--zn-primary);">arrow_forward</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </main>
</div>

<style>
    .zn-card-industrial {
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.3s ease;
    }
    .zn-card-industrial:hover {
        box-shadow: 0 20px 40px rgba(0,0,0,0.08);
    }
</style>
@endsection
