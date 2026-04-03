@extends('layouts.public')

@section('title', 'Nosotros - LA CIMA')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-qsp-black-800 mb-4">Sobre LA CIMA</h1>
        <p class="text-gray-600 text-lg">MAYOR DE REPUESTO LA CIMA, C.A</p>
        <p class="text-qsp-green-600 font-semibold">RIF: {{ config('app.rif') }}</p>
    </div>

    <div class="bg-white rounded-xl shadow-md p-8 mb-8">
        <!-- Información Principal -->
        <div class="prose prose-blue max-w-none">
            <p class="text-gray-600 text-lg mb-6 leading-relaxed">
                Somos una empresa venezolana dedicada a la comercialización de repuestos automotrices, 
                especializados en sistemas de refrigeración, sellado y componentes para vehículos. 
                Con años de experiencia en el mercado, nos hemos posicionado como un proveedor confiable 
                de productos de calidad para el sector automotriz.
            </p>

            <!-- Misión y Visión -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 my-8">
                <div class="bg-qsp-green-50 p-6 rounded-xl">
                    <h2 class="text-xl font-bold text-qsp-black-800 mb-3 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-qsp-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        Nuestra Misión
                    </h2>
                    <p class="text-gray-700">
                        Proveer a nuestros clientes de repuestos automotrices de la más alta calidad, 
                        ofreciendo un servicio personalizado, atención rápida y precios competitivos, 
                        contribuyendo al óptimo funcionamiento de sus vehículos.
                    </p>
                </div>
                <div class="bg-qsp-green-50 p-6 rounded-xl">
                    <h2 class="text-xl font-bold text-qsp-black-800 mb-3 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-qsp-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                        Nuestra Visión
                    </h2>
                    <p class="text-gray-700">
                        Ser reconocidos como la empresa líder en la distribución de repuestos automotrices 
                        en Venezuela, destacándonos por la calidad de nuestros productos, la excelencia 
                        en el servicio al cliente y la innovación constante.
                    </p>
                </div>
            </div>

            <!-- Valores -->
            <h2 class="text-2xl font-bold text-qsp-black-800 mt-8 mb-4">Nuestros Valores</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                <div class="text-center p-4 border border-qsp-green-200 rounded-lg">
                    <div class="w-12 h-12 bg-qsp-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <span class="text-2xl">🤝</span>
                    </div>
                    <h3 class="font-bold text-qsp-black-800">Compromiso</h3>
                </div>
                <div class="text-center p-4 border border-qsp-green-200 rounded-lg">
                    <div class="w-12 h-12 bg-qsp-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <span class="text-2xl">✅</span>
                    </div>
                    <h3 class="font-bold text-qsp-black-800">Calidad</h3>
                </div>
                <div class="text-center p-4 border border-qsp-green-200 rounded-lg">
                    <div class="w-12 h-12 bg-qsp-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <span class="text-2xl">⚡</span>
                    </div>
                    <h3 class="font-bold text-qsp-black-800">Rapidez</h3>
                </div>
                <div class="text-center p-4 border border-qsp-green-200 rounded-lg">
                    <div class="w-12 h-12 bg-qsp-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <span class="text-2xl">💯</span>
                    </div>
                    <h3 class="font-bold text-qsp-black-800">Confianza</h3>
                </div>
            </div>

            <!-- Información de Contacto -->
            <h2 class="text-2xl font-bold text-qsp-black-800 mt-8 mb-4">Información de Contacto</h2>
            <div class="bg-gray-50 rounded-xl p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-qsp-black-800 mb-3">📍 Dirección</h3>
                        <p class="text-gray-700">{{ config('app.address') }}</p>
                    </div>
                    <div>
                        <h3 class="font-bold text-qsp-black-800 mb-3">📞 Teléfonos</h3>
                        <p class="text-gray-700">Telf: {{ config('app.phone') }}</p>
                        <p class="text-gray-700">Celular: {{ config('app.cell') }}</p>
                    </div>
                    <div>
                        <h3 class="font-bold text-qsp-black-800 mb-3">✉️ Email</h3>
                        <p class="text-gray-700">{{ config('app.email') }}</p>
                        <p class="text-qsp-green-600 font-medium">Pedidos: {{ config('app.email_pedidos') }}</p>
                    </div>
                    <div>
                        <h3 class="font-bold text-qsp-black-800 mb-3">🕐 Horario</h3>
                        <p class="text-gray-700">Lunes a Viernes</p>
                        <p class="text-gray-700">8:00 AM - 5:00 PM</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
