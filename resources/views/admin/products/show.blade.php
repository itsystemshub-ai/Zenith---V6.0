<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detalle del Producto') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Imagen -->
                        <div>
                            <div class="bg-gray-200 rounded-lg overflow-hidden h-64 flex items-center justify-center">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-gray-400 text-6xl">📷</span>
                                @endif
                            </div>
                        </div>

                        <!-- Info -->
                        <div>
                            <span class="text-sm text-blue-600 font-semibold">{{ $product->category?->name ?? 'Sin categoría' }}</span>
                            <h1 class="text-2xl font-bold text-gray-800 mt-2 mb-4">{{ $product->name }}</h1>

                            @if($product->sku)
                                <p class="text-sm text-gray-500 mb-2">SKU: {{ $product->sku }}</p>
                            @endif

                            <p class="text-2xl font-bold text-blue-600 mb-4">
                                @if($product->price)
                                    ${{ number_format($product->price, 2) }}
                                @else
                                    Sin precio
                                @endif
                            </p>

                            <p class="text-gray-600 mb-6">{{ $product->description ?? 'Sin descripción' }}</p>

                            <div class="flex gap-3">
                                <a href="{{ route('admin.products.edit', $product) }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                                    Editar
                                </a>
                                <a href="{{ route('admin.products.index') }}" class="border border-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-50">
                                    Volver
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
