<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detalle de Categoría') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h1 class="text-2xl font-bold text-gray-800 mb-2">{{ $category->name }}</h1>
                    <p class="text-sm text-gray-500 mb-4">Slug: {{ $category->slug }}</p>

                    @if($category->parent)
                        <p class="text-sm text-gray-600 mb-4">Categoría padre: {{ $category->parent->name }}</p>
                    @endif

                    @if($category->children->count() > 0)
                        <div class="mb-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">Subcategorías</h3>
                            <div class="flex flex-wrap gap-2">
                                @foreach($category->children as $child)
                                    <span class="bg-blue-50 text-blue-700 px-3 py-1 rounded-full text-sm">{{ $child->name }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Productos ({{ $category->products->count() }})</h3>
                        @if($category->products->count() > 0)
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Precio</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach($category->products as $product)
                                        <tr>
                                            <td class="px-4 py-2 text-sm text-gray-900">{{ $product->name }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-500">${{ number_format($product->price ?? 0, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <p class="text-gray-500">No hay productos en esta categoría</p>
                        @endif
                    </div>

                    <div class="flex gap-3">
                        <a href="{{ route('admin.categories.edit', $category) }}" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                            Editar
                        </a>
                        <a href="{{ route('admin.categories.index') }}" class="border border-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-50">
                            Volver
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
