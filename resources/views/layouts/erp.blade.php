<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'ERP Zenith') - {{ config('app.name', 'LA CIMA') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0"
        rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])





    <!-- Alpine.js x-cloak -->
    <style>
        [x-cloak] {
            display: none !important;
        }

        html,
        body {
            overflow-x: hidden;
            max-width: 100vw;
            font-family: 'League Spartan', sans-serif;
            background-color: #f8fcf4;
        }

        /* Zenith Premium Design System (zn-*) */
        .zn-glass {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(164, 214, 94, 0.3);
        }

        .zn-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid rgba(0, 0, 0, 0.05);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .zn-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(164, 214, 94, 0.15);
            border-color: rgba(164, 214, 94, 0.4);
        }

        .zn-btn-primary {
            background: linear-gradient(135deg, #a4d65e 0%, #77a33d 100%);
            color: white !important;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            border: none;
            box-shadow: 0 4px 12px rgba(164, 214, 94, 0.3);
        }

        .zn-btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(164, 214, 94, 0.4);
            filter: brightness(1.05);
        }

        .zn-icon-circle {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }

        .zn-text-green { color: #77a33d; }
        .zn-bg-green-soft { background: rgba(164, 214, 94, 0.1); color: #77a33d; }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #a4d65e; }

        /* Sidebar & Header Refining */
        .glass-panel {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(164, 214, 94, 0.2);
        }
    </style>

    @stack('styles')
</head>

<body class="font-sans antialiased bg-qsp-green-50/30 flex flex-col min-h-screen text-qsp-black-900 selection:bg-qsp-green-200">

    <!-- Header Superior Premium -->
    <header class="zn-glass" style="position: sticky; top: 0; z-index: 100; height: 72px; border-bottom: 1px solid rgba(164,214,94,0.3); background: rgba(255,255,255,0.95); backdrop-filter: blur(20px);">
        <div style="max-width: 1440px; margin: 0 auto; padding: 0 24px; height: 100%; display: flex; justify-content: space-between; align-items: center;">
            <!-- Left Side: Logo -->
            <div style="display: flex; align-items: center; gap: 40px;">
                <a href="{{ route('dashboard') }}" style="display: flex; align-items: center; gap: 12px; text-decoration: none;">
                    <img src="{{ asset('assets/images/logo-qsp.png') }}" alt="QSP" style="height: 44px; width: auto; object-fit: contain;">
                    <div style="display: flex; flex-direction: column;">
                        <span style="font-size: 16px; font-weight: 800; color: #1a1a1a; line-height: 1.1;">ERP Zenith</span>
                        <span style="font-size: 11px; font-weight: 700; color: #77a33d; text-transform: uppercase;">QSP PREMIUM</span>
                    </div>
                </a>

                <!-- Main Nav -->
                <nav style="display: flex; align-items: center; gap: 8px;">
                    <a href="{{ route('dashboard') }}" class="zn-bg-green-soft" style="padding: 10px 16px; border-radius: 10px; font-weight: 700; font-size: 14px; text-decoration: none; display: flex; align-items: center; gap: 8px;">
                        <span class="material-symbols-outlined" style="font-size: 20px;">dashboard</span>
                        <span class="hidden md:inline">Dashboard</span>
                    </a>
                    
                    <a href="{{ route('home') }}" style="padding: 10px 16px; border-radius: 10px; font-weight: 600; font-size: 13px; text-decoration: none; color: #555; display: flex; align-items: center; gap: 8px;">
                        <span class="material-symbols-outlined" style="font-size: 20px;">public</span>
                        <span class="hidden md:inline">Tienda</span>
                    </a>

                    <div style="position: relative;" x-data="{ open: false }">
                        <button @click="open = !open" @click.away="open = false" style="padding: 10px 16px; border-radius: 10px; font-weight: 600; font-size: 14px; color: #555; border: none; background: transparent; cursor: pointer; display: flex; align-items: center; gap: 8px;">
                            <span class="material-symbols-outlined" style="font-size: 20px;">inventory_2</span>
                            <span class="hidden md:inline">Inventario</span>
                            <span class="material-symbols-outlined" style="font-size: 16px;">expand_more</span>
                        </button>
                        <div x-show="open" x-cloak class="zn-card zn-glass" style="position: absolute; top: 110%; left: 0; width: 220px; z-index: 200; padding: 12px;">
                            <a href="{{ route('admin.products.index') }}" style="display: flex; align-items: center; gap: 10px; padding: 10px; border-radius: 8px; color: #333; text-decoration: none; font-size: 14px; font-weight: 600;">
                                <span class="material-symbols-outlined" style="font-size: 18px;">package_2</span> Perfil de Productos
                            </a>
                            <a href="{{ route('admin.categories.index') }}" style="display: flex; align-items: center; gap: 10px; padding: 10px; border-radius: 8px; color: #333; text-decoration: none; font-size: 14px; font-weight: 600;">
                                <span class="material-symbols-outlined" style="font-size: 18px;">category</span> Categorías
                            </a>
                        </div>
                    </div>

                    <a href="{{ route('modulos.comercial.ventas') }}" style="padding: 10px 16px; border-radius: 10px; font-weight: 600; font-size: 14px; text-decoration: none; color: #555; display: flex; align-items: center; gap: 8px;">
                        <span class="material-symbols-outlined" style="font-size: 20px;">receipt_long</span>
                        <span class="hidden lg:inline">Ventas</span>
                    </a>
                </nav>
            </div>

            <!-- Right Side: Utils & Profile -->
            <div style="display: flex; align-items: center; gap: 16px;">
                <div style="display: flex; align-items: center; background: #f0f0f0; padding: 4px; border-radius: 12px;">
                     <button style="padding: 8px; background: white; border: none; border-radius: 8px; display: flex; align-items: center; gap: 6px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                        <span class="material-symbols-outlined" style="font-size: 20px; color: #77a33d;">person</span>
                        <span style="font-size: 13px; font-weight: 700; color: #333;">{{ auth()->user()->name }}</span>
                     </button>
                     <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" style="padding: 8px 12px; background: transparent; border: none; color: #dc2626; cursor: pointer; display: flex; align-items: center;">
                            <span class="material-symbols-outlined" style="font-size: 20px;">logout</span>
                        </button>
                     </form>
                </div>
            </div>
        </div>
    </header>

    <!-- Contenido Principal ERP -->
    <main class="flex-1">
        <div class="p-6">
            @yield('erp-content')
        </div>
    </main>

    <!-- Footer ERP Premium -->
    <footer class="zn-footer" style="padding: 60px 0 30px; margin-top: 60px; background: #1a1a1a; color: #fff; border-t: 1px solid rgba(164,214,94,0.3);">
        <div style="max-width: 1440px; margin: 0 auto; padding: 0 24px;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 40px; margin-bottom: 40px;">
                <!-- Logo & Info -->
                <div>
                    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 24px;">
                        <img src="{{ asset('assets/images/logo-qsp.png') }}" alt="QSP" style="height: 40px; width: auto; background: white; padding: 6px; border-radius: 8px;">
                        <div>
                            <p style="font-size: 14px; font-weight: 800; color: #a4d65e; margin: 0;">ERP Zenith</p>
                            <p style="font-size: 10px; color: #888; margin: 0; text-transform: uppercase;">QSP System Premium</p>
                        </div>
                    </div>
                    <p style="font-size: 13px; color: #aaa; line-height: 1.6;">
                        Sistema de Gestión Empresarial Optimizado para repuestos automotrices. 
                        Control total de inventario y ventas en una sola plataforma.
                    </p>
                </div>

                <!-- Enlaces Rápidos -->
                <div>
                    <h4 style="font-size: 14px; font-weight: 700; color: #a4d65e; margin-bottom: 20px; text-transform: uppercase; letter-spacing: 1px;">Navegación</h4>
                    <div style="display: flex; flex-wrap: wrap; gap: 12px;">
                        <a href="{{ route('home') }}" style="color: #ccc; font-size: 13px; text-decoration: none; font-weight: 500;">Inicio</a>
                        <a href="{{ route('products.index') }}" style="color: #ccc; font-size: 13px; text-decoration: none; font-weight: 500;">Productos</a>
                        <a href="{{ route('categories.index') }}" style="color: #ccc; font-size: 13px; text-decoration: none; font-weight: 500;">Categorías</a>
                    </div>
                </div>

                <!-- Info Legal -->
                <div style="text-align: right;">
                    <p style="font-size: 12px; color: #888; margin-bottom: 4px;">RIF: {{ config('app.rif', 'J-40308741-5') }}</p>
                    <p style="font-size: 12px; color: #888; margin-bottom: 4px;">Mayor de Repuestos LA CIMA, C.A.</p>
                    <p style="font-size: 12px; color: #a4d65e; font-weight: 700;">Versión 6.0 Stable</p>
                </div>
            </div>
            
            <div style="padding-top: 24px; border-top: 1px solid rgba(255,255,255,0.05); text-align: center;">
                <p style="font-size: 11px; color: #555;">&copy; {{ date('Y') }} Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    @stack('scripts')

    <!-- PWA Install Script -->
    <script>
        let deferredPrompt;

        // Listen for install prompt - prevent native banner, show our button
        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();
            deferredPrompt = e;
            // Show our custom install button
            const btn = document.getElementById('pwa-install-btn');
            if (btn) btn.style.display = 'flex';
            return false;
        });

        // Prevent native app installed event
        window.addEventListener('appinstalled', (e) => {
            e.preventDefault();
            e.stopPropagation();
            deferredPrompt = null;
            const btn = document.getElementById('pwa-install-btn');
            if (btn) btn.style.display = 'none';
            return false;
        });

        // Install PWA via our button
        function installPWA() {
            if (deferredPrompt) {
                deferredPrompt.prompt();
                deferredPrompt.userChoice.then((choiceResult) => {
                    if (choiceResult.outcome === 'accepted') {
                        console.log('User accepted the install prompt');
                    }
                    deferredPrompt = null;
                    const btn = document.getElementById('pwa-install-btn');
                    if (btn) btn.style.display = 'none';
                });
            } else {
                // Browser doesn't support PWA install
                const isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent);
                if (isIOS) {
                    alert(
                        'Para instalar en iOS:\n1. Toca el botón compartir (↑)\n2. Selecciona "Añadir a la pantalla de inicio"'
                        );
                } else {
                    alert('La instalación está disponible solo en navegadores compatibles (Chrome/Edge en desktop)');
                }
            }
        }

        // Register service worker for PWA
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js', {
                    scope: '/'
                }).catch(() => {});
            });
        }
    </script>
</body>

</html>
