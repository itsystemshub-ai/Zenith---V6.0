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

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- x-cloak -->
    <style>
        [x-cloak] {
            display: none !important;
        }

        html,
        body {
            overflow-x: hidden;
            max-width: 100vw;
        }

        .nav-link-active {
            color: #16a34a;
            background-color: #f0fdf4;
        }
    </style>

    @stack('styles')
</head>

<body class="font-sans antialiased bg-gray-50 flex flex-col min-h-screen">
    <!-- Header Superior -->
    <header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-50 h-16">
        <nav class="max-w-[1920px] mx-auto px-4 sm:px-6 lg:px-8 h-full">
            <div class="flex justify-between items-center h-full">
                <!-- Logo & Menu Toggle -->
                <div class="flex items-center gap-4">
                    <button @click="mobileMenuOpen = !mobileMenuOpen"
                        class="lg:hidden p-2 rounded-lg hover:bg-gray-100 text-gray-600">
                        <span class="material-symbols-outlined">menu</span>
                    </button>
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
                            <a href="{{ route('modulos.inventario') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-qsp-green-600">
                                <span
                                    class="material-symbols-outlined text-sm align-middle mr-2">dashboard</span>Dashboard
                            </a>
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

                    <!-- BI Avanzado -->
                    <a href="{{ route('modulos.bi-avanzado') }}"
                        class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-qsp-green-600 hover:bg-gray-50 rounded-lg transition flex items-center gap-2">
                        <span class="material-symbols-outlined text-lg">analytics</span>
                        BI Avanzado
                    </a>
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

                    <!-- User Dropdown -->
                    <div class="relative ml-2 pl-2 border-l border-gray-200" x-data="{ open: false }">
                        <button @click="open = !open" @click.away="open = false"
                            class="flex items-center gap-2 px-3 py-2 text-sm font-medium text-gray-700 hover:text-qsp-green-600 hover:bg-gray-50 rounded-lg transition">
                            <span class="material-symbols-outlined text-xl">person</span>
                            <span class="hidden lg:block max-w-[120px] truncate">{{ auth()->user()->name }}</span>
                            <span class="material-symbols-outlined text-sm"
                                :class="open ? 'rotate-180' : ''">expand_more</span>
                        </button>
                        <div x-show="open" x-cloak x-transition
                            class="absolute right-0 mt-1 w-56 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-50">
                            <div class="px-4 py-3 border-b border-gray-200">
                                <p class="text-sm font-semibold text-gray-800">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                            </div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="w-full flex items-center gap-2 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition">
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
    <footer class="bg-white border-t border-gray-200 py-4">
        <div class="max-w-[1920px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center">
                <p class="text-sm text-gray-500">
                    &copy; {{ date('Y') }} <span class="text-qsp-green-600 font-semibold">Mayor de Repuestos LA
                        CIMA</span>. RIF: {{ config('app.rif', 'J-40308741-5') }}
                </p>
                <p class="text-sm text-gray-500">ERP Zenith v6.0</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>

</html>
