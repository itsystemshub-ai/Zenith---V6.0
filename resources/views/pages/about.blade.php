@extends('layouts.public')

@section('title', 'Nosotros')

@section('content')
<div class="zn-container" style="padding-top:20px; padding-bottom:40px;">

    <!-- Hero -->
    <div style="text-align:center; margin-bottom:60px;" class="zn-fade-up">
        <span class="zn-badge zn-badge-green" style="margin-bottom:20px;">
            <span class="material-symbols-outlined" style="font-size:16px">storefront</span>
            Sobre Nosotros
        </span>
        <h1 class="zn-heading-xl" style="margin-bottom:12px;">
            Mayor de Repuestos <span class="zn-text-gradient">LA CIMA</span>
        </h1>
        <p class="zn-text-muted" style="font-size:1.1rem; max-width:600px; margin:0 auto;">
            MAYOR DE REPUESTO LA CIMA, C.A &mdash;
            <span class="zn-text-green" style="font-weight:600;">RIF: {{ config('app.rif', 'J-40308741-5') }}</span>
        </p>
    </div>

    <!-- Descripción -->
    <div class="zn-glass zn-fade-up" style="padding:40px; margin-bottom:48px; animation-delay:0.1s;">
        <p style="font-size:1.1rem; line-height:1.9; color:#424242;">
            Somos una empresa venezolana dedicada a la comercialización de repuestos automotrices,
            especializados en sistemas de refrigeración, sellado y componentes para vehículos.
            Con años de experiencia en el mercado, nos hemos posicionado como un proveedor confiable
            de productos de calidad para el sector automotriz.
        </p>
    </div>

    <!-- Misión y Visión -->
    <div class="zn-grid-2" style="margin-bottom:48px;">
        <div class="zn-card zn-fade-up" style="padding:32px; animation-delay:0.2s;">
            <div style="display:flex; align-items:center; gap:14px; margin-bottom:20px;">
                <div class="zn-icon-circle zn-icon-circle-green">
                    <span class="material-symbols-outlined">bolt</span>
                </div>
                <h2 class="zn-heading-md">Nuestra Misión</h2>
            </div>
            <p style="color:#525252; line-height:1.8;">
                Proveer a nuestros clientes de repuestos automotrices de la más alta calidad,
                ofreciendo un servicio personalizado, atención rápida y precios competitivos,
                contribuyendo al óptimo funcionamiento de sus vehículos.
            </p>
        </div>

        <div class="zn-card zn-fade-up" style="padding:32px; animation-delay:0.3s;">
            <div style="display:flex; align-items:center; gap:14px; margin-bottom:20px;">
                <div class="zn-icon-circle zn-icon-circle-green">
                    <span class="material-symbols-outlined">visibility</span>
                </div>
                <h2 class="zn-heading-md">Nuestra Visión</h2>
            </div>
            <p style="color:#525252; line-height:1.8;">
                Ser reconocidos como la empresa líder en la distribución de repuestos automotrices
                en Venezuela, destacándonos por la calidad de nuestros productos, la excelencia
                en el servicio al cliente y la innovación constante.
            </p>
        </div>
    </div>

    <!-- Valores -->
    <div style="margin-bottom:48px;">
        <h2 class="zn-heading-lg" style="text-align:center; margin-bottom:32px;">Nuestros Valores</h2>
        <div class="zn-grid-4">
            @php
                $values = [
                    ['icon' => 'handshake', 'title' => 'Compromiso', 'delay' => '0.15s'],
                    ['icon' => 'verified', 'title' => 'Calidad', 'delay' => '0.25s'],
                    ['icon' => 'bolt', 'title' => 'Rapidez', 'delay' => '0.35s'],
                    ['icon' => 'shield', 'title' => 'Confianza', 'delay' => '0.45s'],
                ];
            @endphp
            @foreach ($values as $v)
                <div class="zn-card zn-fade-up" style="padding:28px; text-align:center; animation-delay:{{ $v['delay'] }};">
                    <div class="zn-icon-circle zn-icon-circle-green" style="width:56px; height:56px; margin:0 auto 16px;">
                        <span class="material-symbols-outlined">{{ $v['icon'] }}</span>
                    </div>
                    <h3 style="font-weight:700; color:#333;">{{ $v['title'] }}</h3>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Contacto -->
    <div class="zn-glass zn-fade-up" style="padding:40px; animation-delay:0.2s;">
        <h2 class="zn-heading-lg" style="margin-bottom:28px;">Información de Contacto</h2>
        <div class="zn-grid-4" style="gap:28px;">
            @php
                $contacts = [
                    ['icon' => 'location_on', 'label' => 'Dirección', 'value' => config('app.address', 'VALENCIA, EDO. CARABOBO')],
                    ['icon' => 'call', 'label' => 'Teléfonos', 'value' => config('app.phone', '+58424-4582766')],
                    ['icon' => 'mail', 'label' => 'Email', 'value' => config('app.email', 'lacima.repuestos@gmail.com')],
                    ['icon' => 'schedule', 'label' => 'Horario', 'value' => 'Lun - Vie: 8AM - 5PM'],
                ];
            @endphp
            @foreach ($contacts as $c)
                <div style="display:flex; align-items:flex-start; gap:12px;">
                    <div class="zn-icon-circle zn-icon-circle-green" style="width:40px; height:40px;">
                        <span class="material-symbols-outlined" style="font-size:18px;">{{ $c['icon'] }}</span>
                    </div>
                    <div>
                        <h4 style="font-weight:700; font-size:14px; color:#333; margin-bottom:4px;">{{ $c['label'] }}</h4>
                        <p style="color:#666; font-size:14px;">{{ $c['value'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
