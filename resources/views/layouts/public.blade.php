<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'LA CIMA - Mayor de Repuestos') }} - @yield('title', 'Inicio')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet" />

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Zenith Premium Design System (Inline Fallback) -->
    <style>
        /* ===== RESET & BASE ===== */
        [x-cloak] { display: none !important; }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        
        body {
            font-family: 'League Spartan', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #f8fcf4 0%, #f0f9e8 30%, #f5f7f3 100%);
            color: #1a1a1a;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
        }

        a { color: inherit; text-decoration: none; transition: color 0.2s; }
        img { max-width: 100%; height: auto; display: inline-block; vertical-align: middle; }
        
        /* Global Logo Fix */
        .zn-logo-img { height: 44px !important; width: auto !important; object-fit: contain; }

        /* ===== HEADER ===== */
        .zn-header {
            position: sticky; top: 0; z-index: 50;
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border-bottom: 2px solid rgba(164,214,94,0.25);
            box-shadow: 0 4px 30px rgba(0,0,0,0.04);
        }
        .zn-header-inner {
            max-width: 1280px; margin: 0 auto;
            padding: 12px 24px;
            display: flex; justify-content: space-between; align-items: center;
        }
        .zn-logo { display: flex; align-items: center; gap: 12px; }
        .zn-logo img { height: 48px; width: auto; }
        .zn-logo-text h2 { font-size: 14px; font-weight: 700; color: #333; line-height: 1.2; }
        .zn-logo-text p { font-size: 12px; color: #8a8a8a; }

        .zn-nav { display: flex; align-items: center; gap: 32px; }
        .zn-nav a {
            font-size: 15px; font-weight: 500; color: #525252;
            transition: color 0.2s;
            position: relative;
        }
        .zn-nav a:hover { color: #77a33d; }
        .zn-nav a::after {
            content: ''; position: absolute; bottom: -4px; left: 0; width: 0;
            height: 2px; background: linear-gradient(90deg, #a4d65e, #77a33d);
            transition: width 0.3s;
        }
        .zn-nav a:hover::after { width: 100%; }

        .zn-auth { display: flex; align-items: center; gap: 16px; }
        .zn-auth a { font-size: 14px; font-weight: 500; color: #525252; }
        .zn-auth a:hover { color: #77a33d; }

        .zn-btn-primary {
            display: inline-flex; align-items: center; gap: 8px;
            background: linear-gradient(135deg, #a4d65e 0%, #77a33d 100%);
            color: white; padding: 10px 24px; border-radius: 10px;
            font-weight: 600; font-size: 14px; border: none; cursor: pointer;
            transition: all 0.3s; box-shadow: 0 4px 15px rgba(164,214,94,0.3);
            font-family: inherit;
        }
        .zn-btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(164,214,94,0.45);
        }

        .zn-btn-outline {
            display: inline-flex; align-items: center; gap: 8px;
            background: transparent; color: #77a33d;
            padding: 10px 24px; border-radius: 10px;
            font-weight: 600; font-size: 14px; cursor: pointer;
            border: 2px solid rgba(164,214,94,0.4);
            transition: all 0.3s; font-family: inherit;
        }
        .zn-btn-outline:hover {
            background: rgba(164,214,94,0.08);
            border-color: #77a33d;
        }

        /* ===== CARDS ===== */
        .zn-card {
            background: #fff;
            border-radius: 16px;
            border: 1px solid rgba(0,0,0,0.06);
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.06), 0 2px 4px -2px rgba(0,0,0,0.04);
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
        }
        .zn-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px -8px rgba(164,214,94,0.2), 0 8px 16px -4px rgba(0,0,0,0.06);
        }

        .zn-glass {
            background: rgba(255,255,255,0.75);
            backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);
            border-radius: 20px;
            border: 1px solid rgba(164,214,94,0.15);
            box-shadow: 0 8px 32px rgba(0,0,0,0.06);
        }

        /* ===== GRID ===== */
        .zn-container { max-width: 1280px; margin: 0 auto; padding: 0 24px; }
        .zn-grid-2 { display: grid; grid-template-columns: 1fr; gap: 24px; }
        .zn-grid-3 { display: grid; grid-template-columns: 1fr; gap: 24px; }
        .zn-grid-4 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px; }

        @media (min-width: 768px) {
            .zn-grid-2 { grid-template-columns: repeat(2, 1fr); }
            .zn-grid-3 { grid-template-columns: repeat(3, 1fr); }
            .zn-grid-4 { grid-template-columns: repeat(4, 1fr); }
        }

        /* ===== BADGE ===== */
        .zn-badge {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 6px 16px; border-radius: 9999px;
            font-size: 13px; font-weight: 600;
        }
        .zn-badge-green { background: #f0f9e8; color: #5f8231; }
        .zn-badge-gradient {
            background: linear-gradient(135deg, #a4d65e, #77a33d);
            color: white;
        }

        /* ===== ICON CIRCLE ===== */
        .zn-icon-circle {
            width: 48px; height: 48px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; transition: all 0.3s;
        }
        .zn-icon-circle-green { background: #f0f9e8; color: #77a33d; }
        .zn-icon-circle-green .material-symbols-outlined { color: #77a33d; }

        /* ===== TYPOGRAPHY ===== */
        .zn-heading-xl { font-size: 2.5rem; font-weight: 800; color: #1a1a1a; line-height: 1.1; }
        .zn-heading-lg { font-size: 1.75rem; font-weight: 700; color: #1a1a1a; }
        .zn-heading-md { font-size: 1.25rem; font-weight: 700; color: #1a1a1a; }
        .zn-text-muted { color: #666; }
        .zn-text-green { color: #77a33d; }
        .zn-text-gradient {
            background: linear-gradient(135deg, #a4d65e, #77a33d);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* ===== MATERIAL ICONS ===== */
        .material-symbols-outlined {
            font-variation-settings: "FILL" 0, "wght" 400, "GRAD" 0, "opsz" 24;
            font-size: 24px; line-height: 1;
            display: inline-flex; align-items: center; justify-content: center;
            vertical-align: middle;
        }

        /* ===== FOOTER ===== */
        .zn-footer {
            background: linear-gradient(135deg, #0d0d0d 0%, #1a1a1a 100%);
            color: #e0e0e0; padding: 80px 0 0;
            margin-top: 80px; position: relative; overflow: hidden;
        }
        .zn-footer::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, transparent, #a4d65e, #77a33d, transparent);
        }
        .zn-footer h3 { color: #a4d65e; font-size: 16px; font-weight: 700; margin-bottom: 16px; }
        .zn-footer a { color: #b0b0b0; transition: color 0.2s; }
        .zn-footer a:hover { color: #a4d65e; }
        .zn-footer-logo { height: 56px; width: auto; background: #fff; padding: 8px; border-radius: 10px; }
        .zn-footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.08);
            margin-top: 48px; padding: 24px 0; text-align: center;
            color: #666; font-size: 14px;
        }

        /* ===== CART ICON ===== */
        .zn-cart { position: relative; color: #525252; transition: color 0.2s; }
        .zn-cart:hover { color: #77a33d; }
        .zn-cart-count {
            position: absolute; top: -8px; right: -8px;
            background: linear-gradient(135deg, #a4d65e, #77a33d);
            color: white; font-size: 11px; font-weight: 700;
            width: 20px; height: 20px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
        }

        /* ===== DROPDOWN ===== */
        .zn-dropdown {
            position: absolute; right: 0; top: calc(100% + 8px);
            background: white; border-radius: 12px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.12); border: 1px solid #f0f0f0;
            padding: 8px; min-width: 200px; z-index: 50;
        }
        .zn-dropdown a, .zn-dropdown button {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 14px; border-radius: 8px; font-size: 14px;
            width: 100%; border: none; background: none; cursor: pointer;
            font-family: inherit; transition: background 0.15s;
        }
        .zn-dropdown a:hover, .zn-dropdown button:hover { background: #f8fcf4; }

        /* ===== ANIMATIONS ===== */
        @keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .zn-fade-up { animation: fadeUp 0.6s ease-out both; }

        /* ===== SCROLLBAR ===== */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f5f7f3; }
        ::-webkit-scrollbar-thumb { background: #a4d65e; border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: #77a33d; }

        /* ===== RESPONSIVE NAV ===== */
        @media (max-width: 767px) {
            .zn-nav, .zn-logo-text { display: none !important; }
        }
    </style>

    @stack('styles')
</head>

<body>
    <!-- Header -->
    <header class="zn-header">
        <div class="zn-header-inner">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="zn-logo">
                <img src="{{ asset('assets/images/logo-qsp.png') }}" alt="Mayor de Repuestos La Cima">
                <div class="zn-logo-text">
                    <h2>Mayor de Repuestos</h2>
                    <p>La Cima</p>
                </div>
            </a>

            <!-- Navigation -->
            <nav class="zn-nav">
                <a href="{{ route('home') }}">Inicio</a>
                <a href="{{ route('products.index') }}">Productos</a>
                <a href="{{ route('categories.index') }}">Categorías</a>
                <a href="{{ route('about') }}">Nosotros</a>
                <a href="{{ route('contact') }}">Contacto</a>
            </nav>

            <!-- Auth & Cart -->
            <div class="zn-auth">
                <a href="{{ route('cart.index') }}" class="zn-cart">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    @if ((session('cart_count') ?? 0) > 0)
                        <span class="zn-cart-count">{{ session('cart_count', 0) }}</span>
                    @endif
                </a>

                @auth
                    <div style="position:relative" x-data="{ open: false }">
                        <button @click="open = !open" @click.away="open = false"
                            style="display:flex; align-items:center; gap:8px; background:none; border:none; cursor:pointer; font-family:inherit; color:#525252;">
                            <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <span style="font-size:14px; font-weight:500;">{{ auth()->user()->name }}</span>
                        </button>
                        <div x-show="open" x-cloak x-transition class="zn-dropdown">
                            <a href="{{ route('dashboard') }}">
                                <span class="material-symbols-outlined" style="font-size:18px">dashboard</span>
                                Dashboard
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" style="color:#dc2626;">
                                    <span class="material-symbols-outlined" style="font-size:18px">logout</span>
                                    Cerrar Sesión
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" style="font-weight:500;">Ingresar</a>
                    <a href="{{ route('register') }}" class="zn-btn-primary">Registrarse</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main style="min-height: 70vh; padding: 40px 0;">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="zn-footer">
        <div class="zn-container">
            <div class="zn-grid-4" style="gap:40px">
                <!-- Logo & Info -->
                <div style="grid-column: span 2;">
                    <img src="{{ asset('assets/images/logo-qsp.png') }}" alt="LA CIMA" style="height: 56px; width: auto; background: #fff; padding: 8px; border-radius: 10px; margin-bottom: 16px;">
                    <p style="margin-bottom:16px; line-height:1.8; color:#b0b0b0;">
                        <span style="font-weight:700; color:#a4d65e;">MAYOR DE REPUESTO LA CIMA, C.A</span><br>
                        RIF: {{ config('app.rif', 'J-40308741-5') }}<br>
                        Especialistas en repuestos automotrices.
                    </p>
                    <div style="display:flex; gap:12px;">
                        <a href="https://www.instagram.com/mayorderepuestoslacima" target="_blank"
                            style="width:40px; height:40px; background:linear-gradient(135deg,#833ab4,#fd1d1d,#fcb045); border-radius:50%; display:flex; align-items:center; justify-content:center; transition:transform 0.3s;"
                            onmouseover="this.style.transform='scale(1.15)'" onmouseout="this.style.transform='scale(1)'">
                            <svg width="18" height="18" fill="white" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069z"/></svg>
                        </a>
                        <a href="#"
                            style="width:40px; height:40px; background:#77a33d; border-radius:50%; display:flex; align-items:center; justify-content:center; transition:transform 0.3s;"
                            onmouseover="this.style.transform='scale(1.15)'" onmouseout="this.style.transform='scale(1)'">
                            <svg width="18" height="18" fill="white" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Links -->
                <div>
                    <h3>Enlaces Rápidos</h3>
                    <ul style="list-style:none; display:flex; flex-direction:column; gap:10px;">
                        <li><a href="{{ route('home') }}">Inicio</a></li>
                        <li><a href="{{ route('products.index') }}">Productos</a></li>
                        <li><a href="{{ route('categories.index') }}">Categorías</a></li>
                        <li><a href="{{ route('about') }}">Nosotros</a></li>
                        <li><a href="{{ route('contact') }}">Contacto</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h3>Contacto</h3>
                    <ul style="list-style:none; display:flex; flex-direction:column; gap:12px; font-size:14px; color:#b0b0b0;">
                        <li>📍 {{ config('app.address', 'VALENCIA, EDO. CARABOBO') }}</li>
                        <li>📞 {{ config('app.phone', '+58424-4582766') }}</li>
                        <li>✉️ {{ config('app.email', 'lacima.repuestos@gmail.com') }}</li>
                        <li>🕐 Lun - Vie: 8:00 AM - 5:00 PM</li>
                    </ul>
                </div>
            </div>

            <div class="zn-footer-bottom">
                &copy; {{ date('Y') }} <span style="color:#a4d65e; font-weight:600;">Mayor de Repuestos LA CIMA</span>. Todos los derechos reservados.
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
