@extends('layouts.public')

@section('title', 'Contacto - LA CIMA')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-qsp-black-800 mb-4">Contáctenos</h1>
        <p class="text-gray-600 text-lg">Estamos para servirle. ¡Comuníquese con LA CIMA!</p>
    </div>

    @if(session('success'))
        <div class="bg-qsp-green-50 border border-qsp-green-400 text-qsp-green-800 px-4 py-3 rounded mb-8">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Información de Contacto -->
        <div class="bg-white rounded-xl shadow-md p-8">
            <h2 class="text-2xl font-bold text-qsp-black-800 mb-6 flex items-center">
                <svg class="w-8 h-8 mr-3 text-qsp-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                Información Fiscal
            </h2>
            
            <div class="space-y-6">
                <div class="bg-qsp-green-50 p-4 rounded-lg">
                    <h3 class="font-bold text-qsp-black-800 text-lg mb-2">MAYOR DE REPUESTO LA CIMA, C.A</h3>
                    <p class="text-gray-700"><span class="font-semibold">RIF:</span> {{ config('app.rif') }}</p>
                </div>

                <div class="flex items-start">
                    <svg class="w-6 h-6 text-qsp-green-600 mr-3 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <div>
                        <h4 class="font-semibold text-qsp-black-800 mb-1">Dirección:</h4>
                        <p class="text-gray-700">{{ config('app.address') }}</p>
                    </div>
                </div>

                <div class="flex items-center">
                    <svg class="w-6 h-6 text-qsp-green-600 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                    </svg>
                    <div>
                        <h4 class="font-semibold text-qsp-black-800 mb-1">Teléfonos:</h4>
                        <p class="text-gray-700">Telf: {{ config('app.phone') }}</p>
                        <p class="text-gray-700">Celular: {{ config('app.cell') }}</p>
                    </div>
                </div>

                <div class="flex items-start">
                    <svg class="w-6 h-6 text-qsp-green-600 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <div>
                        <h4 class="font-semibold text-qsp-black-800 mb-1">Email:</h4>
                        <p class="text-gray-700">{{ config('app.email') }}</p>
                        <p class="text-qsp-green-600 font-medium text-sm mt-1">✉️ Pedidos: {{ config('app.email_pedidos') }}</p>
                    </div>
                </div>

                <div class="flex items-start">
                    <svg class="w-6 h-6 text-qsp-green-600 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <h4 class="font-semibold text-qsp-black-800 mb-1">Horario de Atención:</h4>
                        <p class="text-gray-700">Lunes a Viernes</p>
                        <p class="text-gray-700">8:00 AM - 5:00 PM</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Formulario de contacto -->
        <div class="bg-white rounded-xl shadow-md p-8">
            <h2 class="text-2xl font-bold text-qsp-black-800 mb-6 flex items-center">
                <svg class="w-8 h-8 mr-3 text-qsp-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
                Envíenos un Mensaje
            </h2>
            
            <form action="{{ route('contact.submit') }}" method="POST">
                @csrf
                
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-qsp-black-700 mb-2">Nombre Completo *</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-qsp-green-500 focus:border-qsp-green-500 @error('name') border-accent-500 @enderror">
                    @error('name')
                        <p class="text-accent-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-qsp-black-700 mb-2">Correo Electrónico *</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-qsp-green-500 focus:border-qsp-green-500 @error('email') border-accent-500 @enderror">
                    @error('email')
                        <p class="text-accent-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="phone" class="block text-sm font-medium text-qsp-black-700 mb-2">Teléfono</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-qsp-green-500 focus:border-qsp-green-500 @error('phone') border-accent-500 @enderror">
                    @error('phone')
                        <p class="text-accent-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="subject" class="block text-sm font-medium text-qsp-black-700 mb-2">Asunto *</label>
                    <input type="text" name="subject" id="subject" value="{{ old('subject') }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-qsp-green-500 focus:border-qsp-green-500 @error('subject') border-accent-500 @enderror">
                    @error('subject')
                        <p class="text-accent-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="message" class="block text-sm font-medium text-qsp-black-700 mb-2">Mensaje *</label>
                    <textarea name="message" id="message" rows="5" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-qsp-green-500 focus:border-qsp-green-500 @error('message') border-accent-500 @enderror">{{ old('message') }}</textarea>
                    @error('message')
                        <p class="text-accent-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full bg-qsp-green-400 text-white px-6 py-3 rounded-md font-semibold hover:bg-qsp-green-600 transition shadow-md">
                    Enviar Mensaje
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
