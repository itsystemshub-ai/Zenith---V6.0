@extends('layouts.public')

@section('title', $product->name)

@section('content')
<div class="zn-container" style="padding-top:20px; padding-bottom:60px;">
    <!-- Breadcrumb -->
    <nav style="display:flex; gap:12px; align-items:center; margin-bottom:40px; font-size:14px;" class="zn-fade-up">
        <a href="{{ route('home') }}" class="zn-text-muted hover:zn-text-green">Inicio</a>
        <span class="zn-text-muted">/</span>
        <a href="{{ route('products.index') }}" class="zn-text-muted hover:zn-text-green">Productos</a>
        <span class="zn-text-muted">/</span>
        @if ($product->category)
            <a href="{{ route('categories.show', $product->category->slug) }}" class="zn-text-muted hover:zn-text-green">{{ $product->category->name }}</a>
            <span class="zn-text-muted">/</span>
        @endif
        <span class="zn-text-green" style="font-weight:700;">{{ $product->name }}</span>
    </nav>

    <div class="zn-glass zn-fade-up" style="padding:48px; display:grid; grid-template-columns: 1fr 1fr; gap:48px; position:relative; overflow:hidden;">
        <!-- Left: Image Gallery -->
        <div>
            <div class="zn-card" style="height:480px; background:#f8fcf4; display:flex; align-items:center; justify-content:center; overflow:hidden; border:1px solid rgba(164,214,94,0.15);">
                @if ($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                        style="width:100%; height:100%; object-fit:contain; padding:20px; transition:transform 0.5s;"
                        onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                @else
                    <div style="text-align:center;">
                        <span class="material-symbols-outlined" style="font-size:120px; color:#e5e7eb;">package_2</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Right: info -->
        <div style="display:flex; flex-direction:column;">
            <div style="margin-bottom:24px;">
                <span class="zn-badge zn-badge-green" style="margin-bottom:12px; text-transform:uppercase; letter-spacing:1px; font-weight:800;">
                    {{ $product->category?->name ?? 'Repuesto Automotriz' }}
                </span>
                <h1 class="zn-heading-xl" style="margin-bottom:8px;">{{ $product->name }}</h1>
                @if ($product->sku)
                    <div style="display:flex; align-items:center; gap:8px;">
                        <span class="material-symbols-outlined" style="font-size:16px; color:#a4d65e;">barcode_scanner</span>
                        <p style="font-family:'Courier New', monospace; font-weight:700; color:#525252; font-size:14px;">SKU: {{ $product->sku }}</p>
                    </div>
                @endif
            </div>

            <!-- Price & Stock -->
            <div class="zn-card" style="padding:24px; background:rgba(240,249,232,0.5); border:1px solid rgba(164,214,94,0.2); margin-bottom:32px;">
                <div style="display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:12px;">
                    <div>
                        <p style="font-size:12px; font-weight:700; color:#8a8a8a; text-transform:uppercase; margin-bottom:4px;">Precio Especial</p>
                        <h2 class="zn-text-green" style="font-weight:900; font-size:42px; line-height:1;">
                            @if ($product->price)
                                ${{ number_format($product->price, 2) }}
                            @else
                                <span style="font-size:24px;">Consultar</span>
                            @endif
                        </h2>
                    </div>
                    <div style="text-align:right;">
                        @if ($product->stock > 0)
                            <div style="display:flex; align-items:center; gap:6px; color:#22c55e;">
                                <span class="material-symbols-outlined" style="font-size:18px;">task_alt</span>
                                <span style="font-weight:700; font-size:14px;">En Stock ({{ $product->stock }})</span>
                            </div>
                        @else
                            <div style="display:flex; align-items:center; gap:6px; color:#dc2626;">
                                <span class="material-symbols-outlined" style="font-size:18px;">cancel</span>
                                <span style="font-weight:700; font-size:14px;">Agotado</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div style="margin-bottom:32px;">
                <h3 class="zn-heading-md" style="font-size:1.1rem; margin-bottom:12px;">Descripción del Producto</h3>
                <p style="color:#525252; line-height:1.8; font-size:15px;">{{ $product->description ?? 'No hay descripción disponible para este producto en este momento.' }}</p>
            </div>

            <!-- Attributes -->
            @if ($product->attributes && is_array($product->attributes))
                <div style="margin-bottom:32px;">
                    <h3 class="zn-heading-md" style="font-size:1.1rem; margin-bottom:16px;">Especificaciones Técnicas</h3>
                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px;">
                        @foreach ($product->attributes as $key => $value)
                            <div style="display:flex; justify-content:space-between; padding:12px 16px; background:rgba(0,0,0,0.03); border-radius:10px;">
                                <span style="font-size:13px; font-weight:700; color:#8a8a8a; text-transform:capitalize;">{{ str_replace('_', ' ', $key) }}:</span>
                                <span style="font-size:13px; font-weight:700; color:#1a1a1a;">{{ is_array($value) ? implode(', ', $value) : $value }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Actions -->
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px; margin-top:auto;">
                @if ($product->stock > 0)
                    <form action="{{ route('cart.add', $product) }}" method="POST" style="display:flex; gap:12px; grid-column: span 2;">
                        @csrf
                        <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                            style="width:80px; padding:16px; border:2px solid rgba(164,214,94,0.3); border-radius:12px; font-family:inherit; font-weight:700; text-align:center;">
                        <button type="submit" class="zn-btn-primary" style="flex-grow:1; font-size:16px; justify-content:center; gap:12px;">
                            <span class="material-symbols-outlined">shopping_cart_checkout</span>
                            Añadir al Carrito
                        </button>
                    </form>
                    <a href="https://wa.me/584244582766?text=Hola, me interesa el producto {{ $product->name }} (SKU: {{ $product->sku ?? 'N/A' }})"
                        target="_blank" class="zn-btn-outline" style="grid-column: span 2; justify-content:center; gap:12px; border-color:#25d366; color:#25d366;">
                        <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.438 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.438-9.89 9.886-.001 2.15.633 3.557 1.623 5.056l-1.02 3.732 3.867-.733zm9.509-5.399c-.19-.096-1.125-.555-1.299-.613-.174-.059-.3-.088-.426.095-.126.183-.487.613-.597.74-.11.127-.22.143-.41.047-.19-.096-.801-.295-1.526-.94-.564-.503-.945-1.125-1.055-1.317-.11-.19-.012-.293.083-.388.086-.085.19-.222.285-.333.095-.11.127-.188.19-.313.063-.127.031-.238-.016-.333-.047-.095-.426-1.028-.583-1.41-.154-.376-.324-.316-.426-.321-.11-.005-.236-.006-.363-.006s-.331.048-.505.238c-.174.19-.663.648-.663 1.58s.678 1.831.773 1.958c.095.127 1.332 2.035 3.228 2.854.452.195.803.311 1.077.399.453.144.866.124 1.192.075.364-.055 1.125-.459 1.283-.902.158-.444.158-.825.11-.902-.047-.077-.174-.124-.364-.22z"/></svg>
                        Consultar por WhatsApp
                    </a>
                @else
                    <button disabled style="grid-column: span 2; padding:16px; background:#f3f4f6; color:#9ca3af; border:none; border-radius:12px; font-weight:700; cursor:not-allowed;">
                        Producto Agotado momentáneamente
                    </button>
                    <a href="{{ route('contact') }}" class="zn-btn-outline" style="grid-column: span 2; justify-content:center;">
                        Notificarme disponibilidad
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Related products -->
    @if ($relatedProducts->count() > 0)
        <div style="margin-top:80px;" class="zn-fade-up">
            <h2 class="zn-heading-lg" style="margin-bottom:32px; display:flex; align-items:center; gap:16px;">
                <span class="material-symbols-outlined zn-text-green" style="font-size:32px;">auto_awesome</span>
                Productos que te podrian interesar
            </h2>
            <div class="zn-grid-4">
                @foreach ($relatedProducts as $related)
                    <div class="zn-card">
                        <a href="{{ route('products.show', $related->slug) }}">
                            <div style="height:180px; background:#f5f7f3; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                                @if ($related->image)
                                    <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->name }}"
                                        style="width:100%; height:100%; object-fit:contain; padding:10px; transition:transform 0.4s;"
                                        onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                                @else
                                    <span class="material-symbols-outlined" style="font-size:40px; color:#d1d5db;">package_2</span>
                                @endif
                            </div>
                            <div style="padding:20px;">
                                <h3 style="font-weight:700; color:#1a1a1a; font-size:14px; margin-bottom:8px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ $related->name }}</h3>
                                <div style="display:flex; justify-content:space-between; align-items:center;">
                                    <p class="zn-text-green" style="font-weight:800; font-size:16px;">${{ number_format($related->price, 2) }}</p>
                                    <span class="material-symbols-outlined" style="font-size:18px; color:#a4d65e;">chevron_right</span>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
