@extends('layouts.public')

@section('title', 'Inicio - Zenith Premium - Expertos en Repuestos de Motor')

@section('content')
    <!-- Hero Section -->
    <div style="position: relative; overflow: hidden; padding: 100px 0; background: linear-gradient(135deg, #1a1a1a 0%, #333 100%);">
        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: url('{{ asset('assets/images/hero-pattern.png') }}'); opacity: 0.1; pointer-events: none;"></div>
        <div class="zn-container" style="position: relative; z-index: 10; text-align: center;">
            <div class="zn-fade-up">
                <span style="display: inline-block; padding: 8px 16px; background: rgba(164,214,94,0.1); border: 1px solid rgba(164,214,94,0.3); border-radius: 50px; color: #a4d65e; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 24px;">Líderes en Repuestos de Motor</span>
                <h1 class="zn-heading-lg" style="font-size: 48px; line-height: 1.1; color: white; max-width: 900px; margin: 0 auto 24px;">Expertos en <span class="zn-text-green">Repuestos Premium</span> para Todo Tipo de Vehículos</h1>
                <p style="color: #ccc; font-size: 18px; max-width: 700px; margin: 0 auto 40px; font-weight: 500;">
                    La más amplia variedad de repuestos para autos, camiones, tractores y maquinaria pesada. 
                    Calidad garantizada **QSP System** para el mercado venezolano.
                </p>
                <div style="display: flex; justify-content: center; gap: 16px; flex-wrap: wrap;">
                    <a href="{{ route('products.index') }}" class="zn-btn-primary" style="padding: 18px 40px; font-size: 16px;">
                        <span class="material-symbols-outlined">storefront</span>
                        Explorar Catálogo
                    </a>
                    <a href="{{ route('contact') }}" class="zn-btn-outline" style="padding: 18px 40px; font-size: 16px;">
                        <span class="material-symbols-outlined">mail</span>
                        Contáctenos
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div style="background: white; border-bottom: 1px solid #efefef;">
        <div class="zn-container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 40px; padding: 60px 0;">
                <div style="text-align: center;">
                    <div style="font-size: 40px; font-weight: 800; color: #1a1a1a; margin-bottom: 8px;">{{ number_format($stats['total_products']) }}+</div>
                    <div style="color: #888; font-size: 14px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px;">Productos</div>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 40px; font-weight: 800; color: #77a33d; margin-bottom: 8px;">{{ number_format($stats['total_categories']) }}</div>
                    <div style="color: #888; font-size: 14px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px;">Categorías</div>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 40px; font-weight: 800; color: #1a1a1a; margin-bottom: 8px;">{{ number_format($stats['total_brands']) }}+</div>
                    <div style="color: #888; font-size: 14px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px;">Marcas QSP</div>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 40px; font-weight: 800; color: #77a33d; margin-bottom: 8px;">100%</div>
                    <div style="color: #888; font-size: 14px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px;">Garantía</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Categorías Destacadas -->
    <section style="padding: 100px 0; background: #f8fcf4;">
        <div class="zn-container">
            <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 60px;">
                <div>
                    <h2 class="zn-heading-lg" style="text-align: left; margin-bottom: 8px;">Busca por <span class="zn-text-green">Categoría</span></h2>
                    <p style="color: #666; font-size: 16px;">Encuentra el componente exacto para tu motor</p>
                </div>
                <a href="{{ route('categories.index') }}" class="zn-text-green" style="font-weight: 700; text-decoration: none; display: flex; align-items: center; gap: 8px;">
                    Ver todas <span class="material-symbols-outlined">arrow_forward</span>
                </a>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 24px;">
                @foreach ($categories as $category)
                    <a href="{{ route('categories.show', $category->slug) }}" class="zn-card" style="padding: 32px; text-align: center; text-decoration: none; display: block;">
                        <div class="zn-icon-circle zn-icon-circle-green" style="width: 64px; height: 64px; margin: 0 auto 20px;">
                            <span class="material-symbols-outlined" style="font-size: 28px;">settings_suggest</span>
                        </div>
                        <h3 style="font-size: 16px; font-weight: 700; color: #1a1a1a; margin-bottom: 4px;">{{ $category->name }}</h3>
                        <p style="font-size: 13px; color: #888;">{{ $category->products_count }} productos</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Productos Destacados -->
    <section style="padding: 100px 0;">
        <div class="zn-container">
            <div style="text-align: center; margin-bottom: 60px;">
                <h2 class="zn-heading-lg">Novedades <span class="zn-text-green">Zenith</span></h2>
                <div style="width: 60px; height: 4px; background: #a4d65e; margin: 20px auto; border-radius: 10px;"></div>
                <p style="color: #666;">Selección diaria de componentes en stock</p>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 32px;">
                @foreach ($products as $product)
                    <div class="zn-card" style="padding: 0; overflow: hidden; position: relative;">
                        <a href="{{ route('products.show', $product->slug) }}" style="text-decoration: none; color: inherit;">
                            <div style="aspect-ratio: 4/3; background: #f5f5f5; position: relative; overflow: hidden;">
                                @if ($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: #ccc;">
                                        <span class="material-symbols-outlined" style="font-size: 64px;">inventory_2</span>
                                    </div>
                                @endif
                                <div style="position: absolute; top: 12px; left: 12px; background: rgba(119,163,61,0.9); color: white; padding: 4px 12px; border-radius: 50px; font-size: 10px; font-weight: 800; text-transform: uppercase;">STOCK OK</div>
                            </div>
                            <div style="padding: 24px;">
                                <div style="font-size: 11px; font-weight: 700; color: #a4d65e; text-transform: uppercase; margin-bottom: 8px;">{{ $product->category->name }}</div>
                                <h3 style="font-size: 18px; font-weight: 700; color: #1a1a1a; margin-bottom: 12px; line-height: 1.2;">{{ $product->name }}</h3>
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 20px; padding-top: 16px; border-top: 1px solid #f0f0f0;">
                                    <span style="font-size: 20px; font-weight: 800; color: #1a1a1a;">${{ number_format($product->price, 2) }}</span>
                                    <div class="zn-btn-primary" style="padding: 8px 16px; border-radius: 8px; font-size: 12px;">
                                        Detalles
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
            
            <div style="text-align: center; margin-top: 60px;">
                <a href="{{ route('products.index') }}" class="zn-btn-primary" style="padding: 16px 32px;">
                    Ver todo el catálogo <span class="material-symbols-outlined">expand_circle_right</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Marcas Section -->
    <section style="padding: 100px 0; background: #1a1a1a; color: white;">
        <div class="zn-container">
            <div style="text-align: center; margin-bottom: 60px;">
                <h2 class="zn-heading-lg" style="color: white;">Soporte para <span class="zn-text-green">Grandes Marcas</span></h2>
                <p style="color: #888;">Piezas de motor para los principales fabricantes mundiales</p>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 40px; opacity: 0.6;">
                @php
                    $marcas = ['Cummins', 'Caterpillar', 'Perkins', 'Toyota', 'Ford', 'Chevrolet', 'Isuzu', 'John Deere'];
                @endphp
                @foreach ($marcas as $marca)
                    <div style="text-align: center; font-weight: 800; font-size: 14px; text-transform: uppercase; letter-spacing: 2px;">{{ $marca }}</div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section style="padding: 100px 0; background: linear-gradient(135deg, #a4d65e 0%, #77a33d 100%);">
        <div class="zn-container">
             <div class="zn-glass" style="padding: 60px; text-align: center; border: 1px solid rgba(255,255,255,0.4); background: rgba(255,255,255,0.15);">
                <h2 class="zn-heading-lg" style="color: white; margin-bottom: 20px;">¿Necesitas ayuda con un repuesto?</h2>
                <p style="color: white; font-size: 18px; margin-bottom: 40px; font-weight: 500;">
                    Nuestro equipo técnico QSP te brinda asesoría experta para encontrar la pieza exacta.
                </p>
                <div style="display: flex; justify-content: center; gap: 16px;">
                    <a href="{{ route('contact') }}" class="zn-btn-primary" style="background: white; color: #77a33d !important; padding: 18px 40px;">
                        <span class="material-symbols-outlined">message</span>
                        Asesoría Directa
                    </a>
                    <a href="https://wa.me/584244582766" class="zn-btn-primary" style="background: #25d366; border: none; padding: 18px 40px;">
                        <span class="material-symbols-outlined">chat</span>
                        WhatsApp QSP
                    </a>
                </div>
             </div>
        </div>
    </section>
@endsection
