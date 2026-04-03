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

        /* Prevent horizontal scroll on body */
        html,
        body {
            overflow-x: hidden;
            max-width: 100vw;
        }

        /* Sidebar Styles */
        #erpSidebar {
            position: fixed;
            left: 0;
            top: 64px;
            height: calc(100vh - 64px);
            width: 260px;
            z-index: 40;
            overflow-y: auto;
            transition: width 0.3s ease;
        }

        #erpSidebar.sidebar-collapsed {
            width: 70px;
        }

        #erpSidebar.sidebar-collapsed .sidebar-text,
        #erpSidebar.sidebar-collapsed .sidebar-text-container,
        #erpSidebar.sidebar-collapsed .sidebar-chevron {
            display: none;
        }

        /* Main Content */
        #mainContent {
            margin-left: 260px;
            transition: margin-left 0.3s ease;
            display: flex;
            flex-direction: column;
            min-height: calc(100vh - 64px);
            overflow-x: hidden;
            overflow-y: visible;
        }

        #mainContent>div {
            flex: 1;
        }

        #erpSidebar.sidebar-collapsed~#mainContent {
            margin-left: 70px;
        }

        /* Sidebar hover when collapsed */
        #erpSidebar.sidebar-collapsed.sidebar-hover {
            width: 260px;
        }

        #erpSidebar.sidebar-collapsed.sidebar-hover .sidebar-text,
        #erpSidebar.sidebar-collapsed.sidebar-hover .sidebar-text-container,
        #erpSidebar.sidebar-collapsed.sidebar-hover .sidebar-chevron {
            display: block;
        }

        /* Submenu styles */
        .sidebar-submenu {
            padding-left: 0;
        }

        .sidebar-group .sidebar-submenu a {
            padding-left: 2.75rem;
        }

        /* Active menu item */
        .sidebar-link.active {
            background-color: rgb(240 253 244);
            color: rgb(22 163 74);
            font-weight: 600;
        }

        /* Submenu items */
        .sidebar-submenu a {
            padding-left: 2.75rem;
        }

        /* Scrollbar styling */
        #erpSidebar::-webkit-scrollbar {
            width: 6px;
        }

        #erpSidebar::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        #erpSidebar::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 3px;
        }

        #erpSidebar::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    </style>

    @stack('styles')
</head>

<body class="font-sans antialiased bg-gray-50">
    <!-- Header Superior -->
    <header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-50 h-16">
        <nav class="max-w-[1920px] mx-auto px-4 sm:px-6 lg:px-8 h-full">
            <div class="flex justify-between items-center h-full">
                <!-- Logo & Toggle -->
                <div class="flex items-center gap-4">
                    <button id="sidebarToggle" class="p-2 rounded-lg hover:bg-gray-100 text-gray-600">
                        <span class="material-symbols-outlined">menu</span>
                    </button>
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                        <img src="{{ asset('assets/images/logo-qsp.png') }}" alt="QSP" class="h-8 w-auto">
                        <div class="hidden lg:block">
                            <p class="text-sm font-bold text-gray-800">ERP Zenith</p>
                            <p class="text-xs text-gray-500">QSP System</p>
                        </div>
                    </a>
                </div>

                <!-- Menú Público -->
                <div class="hidden md:flex items-center space-x-6">
                    <a href="{{ route('home') }}"
                        class="text-gray-700 hover:text-qsp-green-600 font-medium transition">Inicio</a>
                    <a href="{{ route('products.index') }}"
                        class="text-gray-700 hover:text-qsp-green-600 font-medium transition">Productos</a>
                    <a href="{{ route('categories.index') }}"
                        class="text-gray-700 hover:text-qsp-green-600 font-medium transition">Categorías</a>
                    <a href="{{ route('about') }}"
                        class="text-gray-700 hover:text-qsp-green-600 font-medium transition">Nosotros</a>
                    <a href="{{ route('contact') }}"
                        class="text-gray-700 hover:text-qsp-green-600 font-medium transition">Contacto</a>
                </div>

                <!-- Icons -->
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
                        class="relative p-2 rounded-full hover:bg-gray-100 text-gray-700 hover:text-qsp-green-600 transition"
                        title="Notificaciones">
                        <span class="material-symbols-outlined text-xl">notifications</span>
                        @if (auth()->user()->unreadNotifications()->count() > 0)
                            <span
                                class="absolute top-1 right-1 bg-red-500 text-white text-[10px] font-bold rounded-full w-4 h-4 flex items-center justify-center">
                                {{ auth()->user()->unreadNotifications()->count() }}
                            </span>
                        @endif
                    </a>

                    <!-- User -->
                    <div class="flex items-center gap-2 ml-2 pl-2 border-l border-gray-200">
                        <span class="material-symbols-outlined text-gray-600">person</span>
                        <span
                            class="text-sm text-gray-700 font-medium hidden lg:block">{{ auth()->user()->name }}</span>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Contenedor Principal -->
    <div class="flex min-h-screen">
        <!-- Sidebar ERP -->
        <aside id="erpSidebar" class="bg-white shadow-md border-r border-gray-200">
            <div class="h-full overflow-y-auto py-3">
                <!-- Menú de Navegación -->
                <nav class="space-y-1 px-2">
                    <!-- Dashboard -->
                    <a href="{{ route('dashboard') }}"
                        class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition">
                        <span class="material-symbols-outlined text-gray-600 flex-shrink-0">dashboard</span>
                        <span class="sidebar-text font-medium whitespace-nowrap">Dashboard</span>
                    </a>

                    <!-- Inventario (con submenú) -->
                    <div class="sidebar-group">
                        <button
                            class="sidebar-group-toggle w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-gray-600 flex-shrink-0">inventory_2</span>
                                <span class="sidebar-text font-medium whitespace-nowrap">Inventario</span>
                            </div>
                            <span
                                class="material-symbols-outlined text-sm sidebar-text sidebar-chevron flex-shrink-0">expand_more</span>
                        </button>
                        <div class="sidebar-submenu space-y-0.5">
                            <a href="{{ route('admin.products.index') }}"
                                class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded">Productos</a>
                            <a href="{{ route('admin.categories.index') }}"
                                class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded">Categorías</a>
                            <a href="{{ route('modulos.inventario') }}"
                                class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded">Reportes</a>
                        </div>
                    </div>

                    <!-- Ventas (con submenú) -->
                    <div class="sidebar-group">
                        <button
                            class="sidebar-group-toggle w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-gray-600 flex-shrink-0">point_of_sale</span>
                                <span class="sidebar-text font-medium whitespace-nowrap">Ventas</span>
                            </div>
                            <span
                                class="material-symbols-outlined text-sm sidebar-text sidebar-chevron flex-shrink-0">expand_more</span>
                        </button>
                        <div class="sidebar-submenu space-y-0.5 hidden">
                            <a href="{{ route('modulos.comercial.ventas') }}"
                                class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded">Ventas</a>
                            <a href="{{ route('modulos.comercial.pos') }}"
                                class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded">POS</a>
                            <a href="{{ route('modulos.comercial.crm') }}"
                                class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded">CRM</a>
                        </div>
                    </div>

                    <!-- Configuración (con submenú) -->
                    <div class="sidebar-group">
                        <button
                            class="sidebar-group-toggle w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-gray-600 flex-shrink-0">settings</span>
                                <span class="sidebar-text font-medium whitespace-nowrap">Configuración</span>
                            </div>
                            <span
                                class="material-symbols-outlined text-sm sidebar-text sidebar-chevron flex-shrink-0">expand_more</span>
                        </button>
                        <div class="sidebar-submenu space-y-0.5 hidden">
                            <a href="{{ route('modulos.configuracion.usuarios') }}"
                                class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded">Usuarios</a>
                            <a href="{{ route('modulos.configuracion.seguridad') }}"
                                class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded">Seguridad</a>
                            <a href="{{ route('modulos.configuracion.tablas') }}"
                                class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded">Tablas</a>
                        </div>
                    </div>

                    <!-- BI Avanzado -->
                    <a href="{{ route('modulos.bi-avanzado') }}"
                        class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition">
                        <span class="material-symbols-outlined text-gray-600 flex-shrink-0">analytics</span>
                        <span class="sidebar-text font-medium whitespace-nowrap">BI Avanzado</span>
                    </a>
                </nav>

                <!-- Divider -->
                <div class="my-3 border-t border-gray-200 mx-2"></div>

                <!-- User Info -->
                <div class="px-2 pb-2">
                    <div class="flex items-center gap-3 p-2 rounded-lg bg-gray-50 border border-gray-200">
                        <div
                            class="w-8 h-8 bg-qsp-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <span class="material-symbols-outlined text-qsp-green-600 text-sm">person</span>
                        </div>
                        <div class="min-w-0 flex-1 sidebar-text-container">
                            <p class="text-sm font-semibold text-gray-800 truncate sidebar-text">
                                {{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-500 truncate sidebar-text">{{ Auth::user()->email }}</p>
                        </div>
                    </div>
                </div>

                <!-- Logout -->
                <div class="px-2">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition-all text-gray-600 hover:bg-red-50 hover:text-red-600">
                            <span class="material-symbols-outlined flex-shrink-0">logout</span>
                            <span class="sidebar-text whitespace-nowrap">Cerrar Sesión</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Contenido Principal ERP -->
        <main id="mainContent" class="flex-1">
            <div class="p-6">
                @yield('erp-content')
            </div>
        </main>
    </div>

    <!-- Footer ERP -->
    <footer class="bg-white border-t border-gray-200 py-4">
        <div class="max-w-[1920px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-4">
                    <p class="text-sm text-gray-500">
                        &copy; {{ date('Y') }} <span class="text-qsp-green-600 font-semibold">Mayor de Repuestos
                            LA
                            CIMA</span>. RIF: {{ config('app.rif', 'J-40308741-5') }}
                    </p>
                </div>
                <div class="text-sm text-gray-500">
                    ERP Zenith v6.0
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Sidebar Toggle
        const sidebar = document.getElementById('erpSidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebarSubmenus = document.querySelectorAll('.sidebar-submenu');
        const sidebarGroupToggles = document.querySelectorAll('.sidebar-group-toggle');

        // Toggle sidebar colapsado/expandado
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('sidebar-collapsed');
        });

        // Hover para mostrar sidebar cuando está colapsado
        sidebar.addEventListener('mouseenter', () => {
            if (sidebar.classList.contains('sidebar-collapsed')) {
                sidebar.classList.add('sidebar-hover');
            }
        });

        sidebar.addEventListener('mouseleave', () => {
            sidebar.classList.remove('sidebar-hover');
        });

        // Toggle submenús
        sidebarGroupToggles.forEach(toggle => {
            toggle.addEventListener('click', (e) => {
                e.preventDefault();
                const submenu = toggle.nextElementSibling;
                const icon = toggle.querySelector('.sidebar-chevron');

                // Cerrar otros submenús
                sidebarSubmenus.forEach(sm => {
                    if (sm !== submenu && !sm.classList.contains('hidden')) {
                        sm.classList.add('hidden');
                        const otherIcon = sm.previousElementSibling.querySelector(
                            '.sidebar-chevron');
                        if (otherIcon) otherIcon.textContent = 'expand_more';
                    }
                });

                // Toggle actual
                submenu.classList.toggle('hidden');
                if (icon) {
                    icon.textContent = submenu.classList.contains('hidden') ? 'expand_more' : 'expand_less';
                }
            });
        });

        // Highlight active menu
        const currentPath = window.location.pathname;
        document.querySelectorAll('.sidebar-link, .sidebar-submenu a').forEach(link => {
            if (link.getAttribute('href') === currentPath) {
                link.classList.add('active');
            }
        });
    </script>

    @stack('scripts')
</body>

</html>
