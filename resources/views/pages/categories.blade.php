@extends('layouts.public')

@section('title', 'Categorías de Repuestos')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h1 class="text-3xl font-bold text-gray-800 mb-4">Nuestras Categorías</h1>
            <p class="text-gray-600">Explora nuestros productos por categoría</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach ($categories as $category)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                <span class="text-2xl">🔧</span>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-800">{{ $category->name }}</h3>
                        </div>

                        @if ($category->children->count() > 0)
                            <ul class="space-y-2 mb-4">
                                @foreach ($category->children as $child)
                                    <li>
                                        <a href="{{ route('categories.show', $child->slug) }}"
                                            class="text-gray-600 hover:text-blue-600 transition flex items-center">
                                            <span class="w-2 h-2 bg-blue-500 rounded-full mr-2"></span>
                                            {{ $child->name }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                            <span class="text-sm text-gray-500">{{ $category->products_count }} productos</span>
                            <a href="{{ route('categories.show', $category->slug) }}"
                                class="text-blue-600 hover:text-blue-800 font-semibold transition">
                                Ver productos →
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
