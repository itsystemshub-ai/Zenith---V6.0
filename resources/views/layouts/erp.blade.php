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

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Material Symbols -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0"
        rel="stylesheet" />

    <!-- Alpine.js x-cloak -->
    <style>
        [x-cloak] {
            display: none !important;
        }

        html,
        body {
            overflow-x: hidden;
            max-width: 100vw;
        }

        /* Scroll horizontal para tablas anchas */
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
    </style>

    @stack('styles')
</head>

<body class="font-sans antialiased bg-gray-50 flex flex-col min-h-screen">
    <!-- Header Superior -->
    <header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-50 h-16">
        <nav class="max-w-[1920px] mx-auto px-4 sm:px-6 lg:px-8 h-full">
            <div class="flex justify-between items-center h-full">
                <!-- Logo -->
                <div class="flex items-center gap-4">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                        <img src="{{ asset('assets/images/logo-qsp.png') }}" alt="QSP" class="h-8 w-auto">
                        <div>
                            <p class="text-sm font-bold text-gray-800">ERP Zenith</p>
                            <p class="text-xs text-gray-500">QSP System</p>
                        </div>
                    </a>
                </div>

                <!-- Navegación Desktop -->
                <div class="flex items-center space-x-1">
                    <!-- Dashboard -->
                    <a href="{{ route('dashboard') }}"
                        class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-qsp-green-600 hover:bg-gray-50 rounded-lg transition flex items-center gap-2">
                        <span class="material-symbols-outlined text-lg">dashboard</span>
                        Dashboard
                    </a>

                    <!-- Público Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" @click.away="open = false"
                            class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-qsp-green-600 hover:bg-gray-50 rounded-lg transition flex items-center gap-2">
                            <span class="material-symbols-outlined text-lg">public</span>
                            Público
                            <span class="material-symbols-outlined text-sm"
                                :class="open ? 'rotate-180' : ''">expand_more</span>
                        </button>
                        <div x-show="open" x-cloak x-transition
                            class="absolute left-0 mt-1 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-50">
                            <a href="{{ route('home') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-qsp-green-600">
                                <span class="material-symbols-outlined text-sm align-middle mr-2">home</span>Inicio
                            </a>
                            <a href="{{ route('products.index') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-qsp-green-600">
                                <span
                                    class="material-symbols-outlined text-sm align-middle mr-2">storefront</span>Productos
                            </a>
                            <a href="{{ route('categories.index') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-qsp-green-600">
                                <span
                                    class="material-symbols-outlined text-sm align-middle mr-2">category</span>Categorías
                            </a>
                            <a href="{{ route('about') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-qsp-green-600">
                                <span class="material-symbols-outlined text-sm align-middle mr-2">info</span>Nosotros
                            </a>
                            <a href="{{ route('contact') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-qsp-green-600">
                                <span class="material-symbols-outlined text-sm align-middle mr-2">mail</span>Contacto
                            </a>
                        </div>
                    </div>

                    <!-- Inventario Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" @click.away="open = false"
                            class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-qsp-green-600 hover:bg-gray-50 rounded-lg transition flex items-center gap-2">
                            <span class="material-symbols-outlined text-lg">inventory_2</span>
                            Inventario
                            <span class="material-symbols-outlined text-sm"
                                :class="open ? 'rotate-180' : ''">expand_more</span>
                        </button>
                        <div x-show="open" x-cloak x-transition
                            class="absolute left-0 mt-1 w-52 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-50">
                            <a href="{{ route('admin.products.index') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-qsp-green-600">
                                <span
                                    class="material-symbols-outlined text-sm align-middle mr-2">package</span>Productos
                            </a>
                            <a href="{{ route('admin.categories.index') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-qsp-green-600">
                                <span
                                    class="material-symbols-outlined text-sm align-middle mr-2">category</span>Categorías
                            </a>
                            <div class="border-t border-gray-100 my-1"></div>
                            <a href="{{ route('modulos.inventario.reportes') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-qsp-green-600">
                                <span
                                    class="material-symbols-outlined text-sm align-middle mr-2">assessment</span>Reportes
                            </a>
                            <a href="{{ route('modulos.inventario.movimientos') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-qsp-green-600">
                                <span
                                    class="material-symbols-outlined text-sm align-middle mr-2">swap_horiz</span>Movimientos
                            </a>
                            <a href="{{ route('modulos.inventario.kardex') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-qsp-green-600">
                                <span class="material-symbols-outlined text-sm align-middle mr-2">history</span>Kardex
                            </a>
                            <a href="{{ route('modulos.inventario.valoracion') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-qsp-green-600">
                                <span
                                    class="material-symbols-outlined text-sm align-middle mr-2">attach_money</span>Valoración
                            </a>
                            <a href="{{ route('modulos.inventario.ajustes') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-qsp-green-600">
                                <span
                                    class="material-symbols-outlined text-sm align-middle mr-2">edit_note</span>Ajustes
                            </a>
                            <a href="{{ route('modulos.bi-avanzado') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-qsp-green-600">
                                <span class="material-symbols-outlined text-sm align-middle mr-2">analytics</span>BI
                                Avanzado
                            </a>
                        </div>
                    </div>

                    <!-- Ventas Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" @click.away="open = false"
                            class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-qsp-green-600 hover:bg-gray-50 rounded-lg transition flex items-center gap-2">
                            <span class="material-symbols-outlined text-lg">point_of_sale</span>
                            Ventas
                            <span class="material-symbols-outlined text-sm"
                                :class="open ? 'rotate-180' : ''">expand_more</span>
                        </button>
                        <div x-show="open" x-cloak x-transition
                            class="absolute left-0 mt-1 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-50">
                            <a href="{{ route('modulos.comercial.ventas') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-qsp-green-600">
                                <span
                                    class="material-symbols-outlined text-sm align-middle mr-2">shopping_cart</span>Ventas
                            </a>
                            <a href="{{ route('modulos.comercial.pos') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-qsp-green-600">
                                <span class="material-symbols-outlined text-sm align-middle mr-2">storefront</span>POS
                            </a>
                            <a href="{{ route('modulos.comercial.crm') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-qsp-green-600">
                                <span class="material-symbols-outlined text-sm align-middle mr-2">group</span>CRM
                            </a>
                        </div>
                    </div>

                    <!-- Configuración Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" @click.away="open = false"
                            class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-qsp-green-600 hover:bg-gray-50 rounded-lg transition flex items-center gap-2">
                            <span class="material-symbols-outlined text-lg">settings</span>
                            Configuración
                            <span class="material-symbols-outlined text-sm"
                                :class="open ? 'rotate-180' : ''">expand_more</span>
                        </button>
                        <div x-show="open" x-cloak x-transition
                            class="absolute left-0 mt-1 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-50">
                            <a href="{{ route('modulos.configuracion.usuarios') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-qsp-green-600">
                                <span class="material-symbols-outlined text-sm align-middle mr-2">person</span>Usuarios
                            </a>
                            <a href="{{ route('modulos.configuracion.seguridad') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-qsp-green-600">
                                <span
                                    class="material-symbols-outlined text-sm align-middle mr-2">security</span>Seguridad
                            </a>
                            <a href="{{ route('modulos.configuracion.tablas') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-qsp-green-600">
                                <span
                                    class="material-symbols-outlined text-sm align-middle mr-2">table_chart</span>Tablas
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Icons & User -->
                <div class="flex items-center gap-2">
                    <!-- Carrito -->
                    <a href="{{ route('cart.index') }}"
                        class="relative p-2 rounded-full hover:bg-gray-100 text-gray-700 hover:text-qsp-green-600 transition">
                        <span class="material-symbols-outlined text-xl">shopping_cart</span>
                        @if (session('cart_count') ?? 0 > 0)
                            <span
                                class="absolute top-1 right-1 bg-qsp-green-400 text-white text-[10px] font-bold rounded-full w-4 h-4 flex items-center justify-center">
                                {{ session('cart_count', 0) }}
                            </span>
                        @endif
                    </a>

                    <!-- Notificaciones -->
                    <a href="{{ route('notifications.index') }}"
                        class="relative p-2 rounded-full hover:bg-gray-100 text-gray-700 hover:text-qsp-green-600 transition">
                        <span class="material-symbols-outlined text-xl">notifications</span>
                        @if (auth()->user()->unreadNotifications()->count() > 0)
                            <span
                                class="absolute top-1 right-1 bg-red-500 text-white text-[10px] font-bold rounded-full w-4 h-4 flex items-center justify-center">
                                {{ auth()->user()->unreadNotifications()->count() }}
                            </span>
                        @endif
                    </a>

                    <!-- Botón Instalar (Estilo WhatsApp Web - Visible) -->
                    <button onclick="installPWA()" id="pwa-install-btn"
                        class="flex items-center gap-1.5 px-4 py-2 bg-qsp-green-400 hover:bg-qsp-green-600 text-white rounded-full transition text-sm font-medium shadow-md hover:shadow-lg"
                        style="display:none;">
                        <span class="material-symbols-outlined text-base">download</span>
                        <span class="hidden md:inline">Instalar</span>
                    </button>

                    <!-- User Dropdown -->
                    <div class="relative ml-1" x-data="{ open: false }">
                        <button @click="open = !open" @click.away="open = false"
                            class="flex items-center gap-2 px-3 py-2 text-sm font-medium text-gray-700 hover:text-qsp-green-600 hover:bg-gray-50 rounded-lg transition">
                            <span class="material-symbols-outlined text-xl">person</span>
                            <span class="hidden lg:block max-w-[120px] truncate">{{ auth()->user()->name }}</span>
                            <span class="material-symbols-outlined text-sm"
                                :class="open ? 'rotate-180' : ''">expand_more</span>
                        </button>
                        <div x-show="open" x-cloak x-transition
                            class="absolute right-0 mt-1 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-50">
                            <a href="{{ route('dashboard') }}"
                                class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition">
                                <span class="material-symbols-outlined text-lg">dashboard</span>
                                Dashboard
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition text-left">
                                    <span class="material-symbols-outlined text-lg">logout</span>
                                    Cerrar Sesión
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Contenido Principal ERP -->
    <main class="flex-1">
        <div class="p-6">
            @yield('erp-content')
        </div>
    </main>

    <!-- Footer ERP -->
    <footer
        class="bg-gradient-to-br from-qsp-black-900 via-qsp-black-800 to-qsp-black-900 text-white py-8 border-t-4 border-qsp-green-400">
        <div class="max-w-[1920px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Logo & Info -->
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <img src="{{ asset('assets/images/logo-qsp.png') }}" alt="QSP"
                            class="h-10 w-auto bg-white p-1 rounded">
                        <div>
                            <p class="text-sm font-bold text-qsp-green-400">ERP Zenith</p>
                            <p class="text-xs text-gray-400">QSP System</p>
                        </div>
                    </div>
                    <p class="text-xs text-gray-400">
                        &copy; {{ date('Y') }} Mayor de Repuestos LA CIMA
                    </p>
                </div>

                <!-- Enlaces Rápidos -->
                <div>
                    <h4 class="text-sm font-bold text-qsp-green-400 mb-2">Enlaces Rápidos</h4>
                    <div class="flex flex-wrap gap-3 text-xs">
                        <a href="{{ route('home') }}"
                            class="text-gray-300 hover:text-qsp-green-400 transition">Inicio</a>
                        <a href="{{ route('products.index') }}"
                            class="text-gray-300 hover:text-qsp-green-400 transition">Productos</a>
                        <a href="{{ route('categories.index') }}"
                            class="text-gray-300 hover:text-qsp-green-400 transition">Categorías</a>
                        <a href="{{ route('about') }}"
                            class="text-gray-300 hover:text-qsp-green-400 transition">Nosotros</a>
                        <a href="{{ route('contact') }}"
                            class="text-gray-300 hover:text-qsp-green-400 transition">Contacto</a>
                    </div>
                </div>

                <!-- Info -->
                <div class="text-right">
                    <p class="text-xs text-gray-400">RIF: {{ config('app.rif', 'J-40308741-5') }}</p>
                    <p class="text-xs text-gray-400">Valencia, Estado Carabobo, Venezuela</p>
                    <p class="text-xs text-qsp-green-400 mt-1">ERP Zenith v6.0</p>
                </div>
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
<<<<<<< Updated upstream
                    );
=======
                        );
>>>>>>> Stashed changes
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
