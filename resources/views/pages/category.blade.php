@extends('layouts.public')

@section('title', $category->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Breadcrumb -->
    <nav class="flex mb-8" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-2">
            <li><a href="{{ route('home') }}" class="text-gray-600 hover:text-blue-600">Inicio</a></li>
            <li class="text-gray-400">/</li>
            <li><a href="{{ route('categories.index') }}" class="text-gray-600 hover:text-blue-600">Categorías</a></li>
            <li class="text-gray-400">/</li>
            <li class="text-gray-800 font-semibold">{{ $category->name }}</li>
        </ol>
    </nav>

    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $category->name }}</h1>
        <p class="text-gray-600">{{ $products->total() }} productos encontrados</p>
    </div>

    <!-- Subcategorías -->
    @if($category->children->count() > 0)
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Subcategorías</h2>
            <div class="flex flex-wrap gap-3">
                @foreach($category->children as $child)
                    <a href="{{ route('categories.show', $child->slug) }}" class="bg-blue-50 text-blue-700 px-4 py-2 rounded-full hover:bg-blue-100 transition">
                        {{ $child->name }}
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Productos Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($products as $product)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                <a href="{{ route('products.show', $product->slug) }}">
                    <div class="h-48 bg-gray-200 flex items-center justify-center overflow-hidden">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover hover:scale-110 transition">
                        @else
                            <span class="text-gray-400">Sin imagen</span>
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-800 mb-2 truncate">{{ $product->name }}</h3>
                        <p class="text-sm text-gray-500 mb-2">{{ $product->category?->name ?? 'Sin categoría' }}</p>
                        @if($product->price)
                            <p class="text-lg font-bold text-blue-600">${{ number_format($product->price, 2) }}</p>
                        @else
                            <p class="text-sm text-gray-500">Consultar precio</p>
                        @endif
                    </div>
                </a>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <p class="text-gray-500 text-lg">No hay productos en esta categoría</p>
            </div>
        @endforelse
    </div>

    <!-- Paginación -->
    <div class="mt-8">
        {{ $products->links() }}
    </div>
</div>
@endsection
