@extends('layouts.public')

@section('title', 'Inicio - Mayor de Repuestos LA CIMA, C.A. - Especialistas en Motores')

@section('content')
<main style="margin-top: -40px;"> {{-- Offset for the layout padding --}}
    <!-- Hero Section: Precision Search -->
    <section style="position: relative; min-height: 700px; display: flex; align-items: center; justify-content: center; padding: 100px 0; overflow: hidden; background: #000;">
        <div style="position: absolute; inset: 0; z-index: 0;">
            <img src="https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&q=80&w=2070" 
                 alt="Industrial Warehouse" 
                 style="width: 100%; height: 100%; object-fit: cover; opacity: 0.4;">
            <div style="position: absolute; inset: 0; background: linear-gradient(to bottom, rgba(0,0,0,0.8), rgba(0,0,0,0.4), rgba(0,0,0,0.9));"></div>
        </div>

        <div class="zn-container" style="position: relative; z-index: 10; width: 100%;">
            <div style="max-width: 1000px; margin: 0 auto;">
                <div style="text-align: center; margin-bottom: 48px;" class="zn-fade-up">
                    <span style="display: inline-block; padding: 6px 16px; background: var(--zn-primary); color: #000; font-size: 10px; font-weight: 900; text-transform: uppercase; tracking: 3px; border-radius: 2px; margin-bottom: 24px;">LÍDER EN REPUESTOS DE MOTOR</span>
                    <h1 style="font-size: clamp(40px, 8vw, 84px); font-weight: 900; color: #fff; line-height: 0.9; text-transform: uppercase; letter-spacing: -3px; margin-bottom: 24px;">
                        MAYOR DE REPUESTOS <br> <span style="color: var(--zn-primary);">LA CIMA, C.A.</span>
                    </h1>
                    <p style="color: #a1a1a1; font-size: 18px; max-width: 600px; margin: 0 auto; font-weight: 400; line-height: 1.6;">
                        Localice piezas críticas con precisión absoluta. Distribución nacional de componentes para motores diesel e industriales.
                    </p>
                </div>

                <!-- Central Search Console -->
                <div class="zn-fade-up" style="background: #fff; padding: 4px; border-radius: 8px; box-shadow: 0 30px 60px rgba(0,0,0,0.5); animation-delay: 0.2s;">
                    <form action="{{ route('products.index') }}" method="GET">
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1px; background: #e2e2e5; border-radius: 6px; overflow: hidden;">
                            <div style="background: #fff; padding: 16px 24px;">
                                <label style="display: block; font-size: 10px; font-weight: 800; color: #888; text-transform: uppercase; tracking: 1px; margin-bottom: 8px;">Año / Modelo</label>
                                <select name="year" style="width: 100%; border: none; font-size: 14px; font-weight: 700; background: transparent; padding: 0; cursor: pointer;">
                                    <option value="">Cualquier Año</option>
                                    @for ($y = date('Y'); $y >= 1990; $y--)
                                        <option value="{{ $y }}">{{ $y }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div style="background: #fff; padding: 16px 24px;">
                                <label style="display: block; font-size: 10px; font-weight: 800; color: #888; text-transform: uppercase; tracking: 1px; margin-bottom: 8px;">Fabricante</label>
                                <select name="search" style="width: 100%; border: none; font-size: 14px; font-weight: 700; background: transparent; padding: 0; cursor: pointer;">
                                    <option value="">Selección Técnica</option>
                                    <option value="Cummins">CUMMINS</option>
                                    <option value="Caterpillar">CATERPILLAR</option>
                                    <option value="Detroit">DETROIT DIESEL</option>
                                    <option value="Ford">FORD / F-150</option>
                                    <option value="Toyota">TOYOTA</option>
                                </select>
                            </div>
                            <div style="background: #fff; padding: 16px 24px;">
                                <label style="display: block; font-size: 10px; font-weight: 800; color: #888; text-transform: uppercase; tracking: 1px; margin-bottom: 8px;">Búsqueda Directa</label>
                                <input type="text" name="search" placeholder="OEM, VIN o Nombre..." 
                                       style="width: 100%; border: none; font-size: 14px; font-weight: 700; background: transparent; padding: 0; outline: none;">
                            </div>
                            <button type="submit" style="background: var(--zn-primary); border: none; cursor: pointer; padding: 16px; display: flex; align-items: center; justify-content: center; gap: 12px; transition: background 0.3s;" onmouseover="this.style.background='var(--zn-primary-dim)'" onmouseout="this.style.background='var(--zn-primary)'">
                                <span class="material-symbols-outlined" style="color: #000; font-weight: 900;">search</span>
                                <span style="font-size: 12px; font-weight: 900; color: #000; text-transform: uppercase; tracking: 1px;">Buscar</span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- B2B Prominent Entry -->
                <div style="margin-top: 48px; display: flex; justify-content: center;" class="zn-fade-up">
                    <div style="background: rgba(255,255,255,0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1); padding: 16px 32px; border-radius: 12px; display: flex; align-items: center; gap: 24px; flex-wrap: wrap; justify-content: center;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="background: rgba(162, 208, 51, 0.2); width: 44px; height: 44px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                <span class="material-symbols-outlined" style="color: var(--zn-primary);">corporate_fare</span>
                            </div>
                            <div>
                                <p style="color: #fff; font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px;">¿Eres Taller o Flota?</p>
                                <p style="color: #888; font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px;">Acceso a precios mayoristas y stock ERP</p>
                            </div>
                        </div>
                        <a href="{{ route('login') }}" class="zn-btn-primary" style="padding: 10px 24px;">ENTRAR AL PORTAL ERP</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Bento Grid -->
    <section style="padding: 120px 0; background: #fff;">
        <div class="zn-container">
            <div style="display: flex; flex-direction: column; align-items: center; text-align: center; margin-bottom: 64px;">
                <span style="color: var(--zn-primary); font-weight: 900; font-size: 10px; text-transform: uppercase; tracking: 4px;">EXPLORA NUESTRO STOCK</span>
                <h2 style="font-size: 42px; font-weight: 900; color: #000; text-transform: uppercase; letter-spacing: -1px; margin-top: 8px;">Categorías Principales</h2>
                <div style="height: 4px; width: 80px; background: var(--zn-primary); margin-top: 24px;"></div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(12, 1fr); gap: 24px; min-height: 600px;">
                @if($categories->count() >= 4)
                    {{-- Big Featured Category --}}
                    <div style="grid-column: span 8; grid-row: span 2; position: relative; border-radius: 20px; overflow: hidden; background: #000;" class="zn-card">
                        <img src="https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?auto=format&fit=crop&q=80&w=1000" style="position: absolute; width:100%; height:100%; object-fit:cover; opacity: 0.6;">
                        <div style="position: absolute; inset: 0; background: linear-gradient(to top, #000, transparent); display: flex; flex-direction: column; justify-content: flex-end; padding: 48px;">
                            <span style="color: var(--zn-primary); font-weight: 900; font-size: 10px; text-transform: uppercase; tracking: 3px;">INDUSTRIAL FORGE</span>
                            <h3 style="color: #fff; font-size: 48px; font-weight: 900; text-transform: uppercase; margin-top: 8px;">{{ $categories[0]->name }}</h3>
                            <a href="{{ route('categories.show', $categories[0]->slug) }}" class="zn-btn-primary" style="width: fit-content; margin-top: 24px;">Ver Todo</a>
                        </div>
                    </div>
                    {{-- Small square categories --}}
                    <div style="grid-column: span 4; grid-row: span 1; background: #f6f6f9; border-radius: 20px; padding: 40px; display: flex; flex-direction: column; justify-content: space-between;" class="zn-card">
                         <span class="material-symbols-outlined" style="font-size: 48px; color: var(--zn-primary);">settings_input_component</span>
                         <div>
                             <h3 style="font-size: 24px; font-weight: 900; text-transform: uppercase;">{{ $categories[1]->name }}</h3>
                             <p style="font-size: 12px; color: #888; font-weight: 600; margin-top: 8px;">Componentes certificados OEM</p>
                             <a href="{{ route('categories.show', $categories[1]->slug) }}" style="display: inline-block; margin-top: 16px; font-size: 10px; font-weight: 900; text-transform: uppercase; tracking: 2px; color: var(--zn-primary);">Explorar</a>
                         </div>
                    </div>
                    <div style="grid-column: span 4; grid-row: span 1; background: #1a1a1a; border-radius: 20px; padding: 40px; display: flex; flex-direction: column; justify-content: space-between;" class="zn-card">
                        <span class="material-symbols-outlined" style="font-size: 48px; color: var(--zn-primary);">build</span>
                        <div>
                            <h3 style="font-size: 24px; font-weight: 900; text-transform: uppercase; color: #fff;">{{ $categories[2]->name }}</h3>
                            <p style="font-size: 12px; color: #888; font-weight: 600; margin-top: 8px;">Sistemas de motor pesados</p>
                            <a href="{{ route('categories.show', $categories[2]->slug) }}" style="display: inline-block; margin-top: 16px; font-size: 10px; font-weight: 900; text-transform: uppercase; tracking: 2px; color: var(--zn-primary);">Explorar</a>
                        </div>
                    </div>
                @else
                    {{-- Fallback Grid if not enough categories --}}
                    @foreach($categories as $category)
                        <div style="grid-column: span 3; background: #f6f6f9; border-radius: 12px; padding: 24px;" class="zn-card">
                            <h3 style="font-weight: 900; text-transform: uppercase;">{{ $category->name }}</h3>
                            <a href="{{ route('categories.show', $category->slug) }}" style="color: var(--zn-primary); font-size: 10px; font-weight: 900; text-transform: uppercase;">Ver Más</a>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </section>

    <!-- Quick Stats -->
    <div style="background: #000; padding: 80px 0; border-y: 1px solid rgba(255,255,255,0.1);">
        <div class="zn-container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 40px;">
                <div style="text-align: center;">
                    <span style="display: block; font-size: 48px; font-weight: 900; color: var(--zn-primary); letter-spacing: -2px;">+{{ number_format($stats['total_products']) }}</span>
                    <span style="font-size: 10px; font-weight: 800; color: #888; text-transform: uppercase; tracking: 3px;">SKUs Activos</span>
                </div>
                <div style="text-align: center;">
                    <span style="display: block; font-size: 48px; font-weight: 900; color: #fff; letter-spacing: -2px;">24H</span>
                    <span style="font-size: 10px; font-weight: 800; color: #888; text-transform: uppercase; tracking: 3px;">Despacho Nacional</span>
                </div>
                <div style="text-align: center;">
                    <span style="display: block; font-size: 48px; font-weight: 900; color: var(--zn-primary); letter-spacing: -2px;">100%</span>
                    <span style="font-size: 10px; font-weight: 800; color: #888; text-transform: uppercase; tracking: 3px;">Calidad Certificada</span>
                </div>
                <div style="text-align: center;">
                    <span style="display: block; font-size: 48px; font-weight: 900; color: #fff; letter-spacing: -2px;">+{{ $stats['total_brands'] }}</span>
                    <span style="font-size: 10px; font-weight: 800; color: #888; text-transform: uppercase; tracking: 3px;">Fabricantes OEM</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Featured Products -->
    <section style="padding: 120px 0; background: #f6f6f9;">
        <div class="zn-container">
            <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 64px;">
                <div style="text-align: left;">
                    <span style="color: var(--zn-primary); font-weight: 900; font-size: 10px; text-transform: uppercase; tracking: 4px;">LO ÚLTIMO EN TIENDA</span>
                    <h2 style="font-size: 42px; font-weight: 900; color: #000; text-transform: uppercase; letter-spacing: -1px; margin-top: 8px;">Novedades Repuestos</h2>
                </div>
                <a href="{{ route('products.index') }}" 
                   style="font-size: 12px; font-weight: 900; text-transform: uppercase; letter-spacing: 1px; color: #000; border-bottom: 2px solid var(--zn-primary); padding-bottom: 4px;">
                   Ver Catálogo Completo
                </a>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 24px;">
                @foreach ($products as $product)
                    <div class="zn-card" style="background: #fff; padding: 16px; border-radius: 12px; border: 1px solid #e2e2e5;">
                        <a href="{{ route('products.show', $product->slug) }}" style="text-decoration: none; color: inherit;">
                            <div style="aspect-ratio: 1; background: #f0f0f3; border-radius: 8px; overflow: hidden; margin-bottom: 20px; position: relative;">
                                @if ($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: contain; padding: 12px;">
                                @else
                                    <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: #ccc;">
                                        <span class="material-symbols-outlined" style="font-size: 64px;">package_2</span>
                                    </div>
                                @endif
                                <span style="position: absolute; top: 12px; left: 12px; background: #000; color: var(--zn-primary); font-size: 9px; font-weight: 900; text-transform: uppercase; padding: 4px 8px; border-radius: 2px;">OEM GRADE</span>
                            </div>
                            <div style="padding: 4px;">
                                <span style="display: block; font-size: 10px; font-weight: 800; color: #888; text-transform: uppercase; tracking: 1px; margin-bottom: 4px;">{{ $product->category->name }}</span>
                                <h3 style="font-size: 16px; font-weight: 800; color: #000; line-height: 1.2; height: 40px; overflow: hidden; text-overflow: ellipsis;">{{ $product->name }}</h3>
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 16px; padding-top: 16px; border-top: 1px solid #f0f0f3;">
                                    <div>
                                        <span style="display: block; font-size: 20px; font-weight: 900; color: #000;">${{ number_format($product->price, 2) }}</span>
                                        <span style="font-size: 10px; font-weight: 700; color: var(--zn-primary); text-transform: uppercase;">Stock: +{{ $product->stock }}</span>
                                    </div>
                                    <button class="zn-btn-primary" style="padding: 10px 14px; border-radius: 6px;">
                                        <span class="material-symbols-outlined" style="font-size: 18px;">add_shopping_cart</span>
                                    </button>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- B2B Strategic Banner -->
    <section style="padding: 120px 0; background: #000; overflow: hidden; position: relative;">
        <div style="position: absolute; top: 0; right: 0; width: 50%; height: 100%; background: rgba(162, 208, 51, 0.05); transform: skewX(-12deg) translateX(25%);"></div>
        <div class="zn-container" style="position: relative; z-index: 10;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 80px; align-items: center;">
                <div>
                    <span style="color: var(--zn-primary); font-weight: 900; font-size: 12px; text-transform: uppercase; tracking: 4px; display: block; margin-bottom: 16px;">PORTAL CORPORATIVO</span>
                    <h2 style="font-size: clamp(32px, 5vw, 64px); font-weight: 900; color: #fff; text-transform: uppercase; letter-spacing: -2px; line-height: 1; margin-bottom: 32px;">
                        SOLUCIONES <br> <span style="color: var(--zn-primary);">ERP B2B</span>
                    </h2>
                    <p style="color: #a1a1a1; font-size: 18px; line-height: 1.6; font-weight: 300; margin-bottom: 48px;">
                        Sistema exclusivo para Talleres y Flotas. Gestione sus pedidos directamente desde nuestro inventario centralizado con condiciones preferenciales.
                    </p>
                    <ul style="list-style: none; padding: 0; margin-bottom: 48px;">
                        <li style="display: flex; align-items: center; gap: 16px; color: #fff; font-size: 12px; font-weight: 800; text-transform: uppercase; tracking: 1px; margin-bottom: 24px;">
                            <span class="material-symbols-outlined" style="color: var(--zn-primary);">check_circle</span>
                            Precios Mayoristas Netos
                        </li>
                        <li style="display: flex; align-items: center; gap: 16px; color: #fff; font-size: 12px; font-weight: 800; text-transform: uppercase; tracking: 1px; margin-bottom: 24px;">
                            <span class="material-symbols-outlined" style="color: var(--zn-primary);">check_circle</span>
                            Línea de Crédito Industrial
                        </li>
                        <li style="display: flex; align-items: center; gap: 16px; color: #fff; font-size: 12px; font-weight: 800; text-transform: uppercase; tracking: 1px;">
                            <span class="material-symbols-outlined" style="color: var(--zn-primary);">check_circle</span>
                            Soporte Técnico 24/7
                        </li>
                    </ul>
                    <div style="display: flex; gap: 16px; flex-wrap: wrap;">
                        <a href="{{ route('login') }}" class="zn-btn-primary" style="padding: 16px 40px;">Entrar al ERP</a>
                        <a href="{{ route('contact') }}" class="zn-btn-outline" style="padding: 16px 40px; border-color: rgba(255,255,255,0.2); color: #fff;">Solicitar Registro</a>
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                    <div style="display: flex; flex-direction: column; gap: 24px; padding-top: 48px;">
                        <div style="background: #1a1a1a; padding: 32px; border-radius: 20px; border: 1px solid rgba(255,255,255,0.05); text-align: center;">
                            <span style="display: block; font-size: 42px; font-weight: 900; color: var(--zn-primary);">+15K</span>
                            <span style="font-size: 10px; font-weight: 800; color: #888; text-transform: uppercase; tracking: 2px;">SKUs ERP</span>
                        </div>
                        <div style="background: #1a1a1a; padding: 32px; border-radius: 20px; border: 1px solid rgba(255,255,255,0.05); text-align: center;">
                            <span style="display: block; font-size: 42px; font-weight: 900; color: var(--zn-primary);">24H</span>
                            <span style="font-size: 10px; font-weight: 800; color: #888; text-transform: uppercase; tracking: 2px;">LOGÍSTICA</span>
                        </div>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 24px;">
                        <div style="background: var(--zn-primary); padding: 32px; border-radius: 20px; text-align: center;">
                            <span style="display: block; font-size: 42px; font-weight: 900; color: #000;">100%</span>
                            <span style="font-size: 10px; font-weight: 800; color: #000; text-transform: uppercase; tracking: 2px;">CALIDAD</span>
                        </div>
                        <div style="background: #1a1a1a; padding: 32px; border-radius: 20px; border: 1px solid rgba(255,255,255,0.05); text-align: center;">
                            <span class="material-symbols-outlined" style="display: block; font-size: 42px; color: var(--zn-primary); margin-bottom: 12px;">support_agent</span>
                            <span style="font-size: 10px; font-weight: 800; color: #888; text-transform: uppercase; tracking: 2px;">EQUIPO QSP</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
