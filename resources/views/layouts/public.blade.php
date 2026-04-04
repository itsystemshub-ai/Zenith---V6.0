<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'LA CIMA - Mayor de Repuestos') }} - @yield('title', 'Inicio')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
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
    </style>

    @stack('styles')
</head>

<body class="font-sans antialiased bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-md border-b-4 border-qsp-green-400 sticky top-0 z-50">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
            <div class="flex justify-between items-center">
                <!-- Logo LA CIMA -->
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center space-x-3">
                        <img src="{{ asset('assets/images/logo-qsp.png') }}" alt="Mayor de Repuestos La Cima"
                            class="h-12 w-auto">
                        <div class="hidden md:block">
                            <p class="text-sm font-bold text-qsp-black-800">Mayor de Repuestos</p>
                            <p class="text-xs text-qsp-black-500">La Cima</p>
                        </div>
                    </a>
                </div>

                <!-- Navigation -->
                <div class="hidden md:flex items-center space-x-6">
                    <a href="{{ route('home') }}"
                        class="text-qsp-black-700 hover:text-qsp-green-600 font-medium transition">Inicio</a>
                    <a href="{{ route('products.index') }}"
                        class="text-qsp-black-700 hover:text-qsp-green-600 font-medium transition">Productos</a>
                    <a href="{{ route('categories.index') }}"
                        class="text-qsp-black-700 hover:text-qsp-green-600 font-medium transition">Categorías</a>
                    <a href="{{ route('about') }}"
                        class="text-qsp-black-700 hover:text-qsp-green-600 font-medium transition">Nosotros</a>
                    <a href="{{ route('contact') }}"
                        class="text-qsp-black-700 hover:text-qsp-green-600 font-medium transition">Contacto</a>
                </div>

                <!-- Icons & Auth -->
                <div class="flex items-center space-x-4">
                    <!-- Instagram Icon -->
                    <a href="https://www.instagram.com/mayorderepuestoslacima" target="_blank"
                        class="text-qsp-black-700 hover:text-pink-600 transition" title="Síguenos en Instagram">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069z" />
                        </svg>
                    </a>

                    <!-- Carrito Icon -->
                    <a href="{{ route('cart.index') }}"
                        class="relative text-qsp-black-700 hover:text-qsp-green-600 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                        @if (session('cart_count') ?? 0 > 0)
                            <span
                                class="absolute -top-2 -right-2 bg-qsp-green-400 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center">
                                {{ session('cart_count', 0) }}
                            </span>
                        @endif
                    </a>

                    @auth
                        <!-- User Dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" @click.away="open = false"
                                class="flex items-center space-x-2 text-qsp-black-700 hover:text-qsp-green-600 transition">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                <span class="hidden md:inline text-sm font-medium">{{ auth()->user()->name }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    :class="open ? 'rotate-180' : ''">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            <div x-show="open" x-cloak x-transition
                                class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-50">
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
                    @else
                        <a href="{{ route('login') }}"
                            class="text-qsp-black-700 hover:text-qsp-green-600 font-medium transition">Ingresar</a>
                        <a href="{{ route('register') }}"
                            class="bg-qsp-green-400 text-white px-5 py-2 rounded-md hover:bg-qsp-green-600 transition font-semibold shadow-md">
                            Registrarse
                        </a>
                    @endauth
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="py-8 min-h-screen">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer
        class="bg-gradient-to-br from-qsp-black-900 via-qsp-black-800 to-qsp-black-900 text-white py-12 mt-16 border-t-4 border-qsp-green-400">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Logo & Info Fiscal -->
                <div class="md:col-span-2">
                    <img src="{{ asset('assets/images/logo-qsp.png') }}" alt="LA CIMA"
                        class="h-16 w-auto bg-white p-2 rounded mb-4">
                    <p class="text-gray-300 mb-4 leading-relaxed">
                        <span class="font-bold text-qsp-green-400">MAYOR DE REPUESTO LA CIMA, C.A</span><br>
                        RIF: {{ config('app.rif', 'J-40308741-5') }}<br>
                        Especialistas en repuestos automotrices. Calidad y servicio garantizado.
                    </p>
                    <div class="flex space-x-4">
                        <!-- Instagram -->
                        <a href="https://www.instagram.com/mayorderepuestoslacima" target="_blank"
                            class="w-10 h-10 bg-gradient-to-br from-purple-500 via-pink-500 to-orange-500 rounded-full flex items-center justify-center hover:scale-110 transition transform shadow-lg">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069z" />
                            </svg>
                        </a>
                        <!-- Facebook -->
                        <a href="#"
                            class="w-10 h-10 bg-qsp-green-600 rounded-full flex items-center justify-center hover:bg-qsp-green-400 transition transform hover:scale-110">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Enlaces Rápidos -->
                <div>
                    <h3 class="text-lg font-bold mb-4 text-qsp-green-400">Enlaces Rápidos</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}"
                                class="text-gray-300 hover:text-qsp-green-400 transition">Inicio</a></li>
                        <li><a href="{{ route('products.index') }}"
                                class="text-gray-300 hover:text-qsp-green-400 transition">Productos</a></li>
                        <li><a href="{{ route('categories.index') }}"
                                class="text-gray-300 hover:text-qsp-green-400 transition">Categorías</a></li>
                        <li><a href="{{ route('about') }}"
                                class="text-gray-300 hover:text-qsp-green-400 transition">Nosotros</a></li>
                        <li><a href="{{ route('contact') }}"
                                class="text-gray-300 hover:text-qsp-green-400 transition">Contacto</a></li>
                    </ul>
                </div>

                <!-- Contacto -->
                <div>
                    <h3 class="text-lg font-bold mb-4 text-qsp-green-400">Información de Contacto</h3>
                    <ul class="space-y-3 text-gray-300 text-sm">
                        <li class="flex items-start">
                            <svg class="w-5 h-5 text-qsp-green-400 mr-2 mt-0.5" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                </path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span>{{ config('app.address', 'VALENCIA, EDO. CARABOBO') }}</span>
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-qsp-green-400 mr-2" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                </path>
                            </svg>
                            <span>Telf: {{ config('app.phone', '+58424-4582766') }}</span>
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-qsp-green-400 mr-2" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 18c.93 0 1.86-.18 2.75-.53M12 18c-.93 0-1.86-.18-2.75-.53M12 18v-3.38c0-.57.23-1.12.64-1.52l3.71-3.71M12 18v-3.38c0-.57-.23-1.12-.64-1.52L7.65 7.88a2.17 2.17 0 01-1.52-.64A2.17 2.17 0 015.5 5.71c0-.57.23-1.12.64-1.52l3.71-3.71a2.17 2.17 0 011.52-.64c.57 0 1.12.23 1.52.64l3.71 3.71c.41.4.64.95.64 1.52s-.23 1.12-.64 1.52l-3.71 3.71c-.41.4-.95.64-1.52.64z">
                                </path>
                            </svg>
                            <div>
                                <span class="block">{{ config('app.email', 'lacima.repuestos@gmail.com') }}</span>
                                <span class="block text-xs text-qsp-green-400">Pedidos:
                                    {{ config('app.email_pedidos', 'pedidoslacima@gmail.com') }}</span>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Copyright -->
            <div class="border-t border-gray-700 mt-8 pt-6 text-center text-gray-400">
                <p>&copy; {{ date('Y') }} <span class="text-qsp-green-400 font-semibold">Mayor de Repuestos LA
                        CIMA</span>. RIF: {{ config('app.rif') }}. Todos los derechos reservados.</p>
                <p class="text-xs mt-2">Valencia, Estado Carabobo, Venezuela</p>
            </div>
        </div>
    </footer>

    @stack('scripts')

    <script>
        // Cerrar dropdowns al hacer click fuera
        document.addEventListener('click', function(event) {
            const dropdowns = document.querySelectorAll('[x-show]');
            dropdowns.forEach(dropdown => {
                const parent = dropdown.closest('.relative');
                if (parent && !parent.contains(event.target)) {
                    dropdown.style.display = 'none';
                    const button = parent.querySelector('button');
                    if (button) button.setAttribute('aria-expanded', 'false');
                }
            });
        });
    </script>
</body>

</html>
