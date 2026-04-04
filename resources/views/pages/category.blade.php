@extends('layouts.public')

@section('title', $category->name)

@section('content')
<div class="zn-container" style="padding-top:20px; padding-bottom:40px;">
    <!-- Breadcrumb -->
    <nav style="display:flex; gap:12px; align-items:center; margin-bottom:40px; font-size:14px;" class="zn-fade-up">
        <a href="{{ route('home') }}" class="zn-text-muted hover:zn-text-green">Inicio</a>
        <span class="zn-text-muted">/</span>
        <a href="{{ route('categories.index') }}" class="zn-text-muted hover:zn-text-green">Categorías</a>
        <span class="zn-text-muted">/</span>
        <span class="zn-text-green" style="font-weight:700;">{{ $category->name }}</span>
    </nav>

    <!-- Header -->
    <div style="margin-bottom:48px;" class="zn-fade-up">
        <h1 class="zn-heading-lg" style="margin-bottom:8px;">{{ $category->name }}</h1>
        <p class="zn-text-muted">{{ $products->total() }} productos encontrados</p>
    </div>

    <!-- Subcategorías -->
    @if($category->children->count() > 0)
        <div class="zn-glass zn-fade-up" style="padding:24px; margin-bottom:48px; display:flex; flex-direction:column; gap:16px;">
            <h2 class="zn-heading-md" style="font-size:1rem; text-transform:uppercase; letter-spacing:1px; color:#8a8a8a;">Subcategorías</h2>
            <div style="display:flex; flex-wrap:wrap; gap:12px;">
                @foreach($category->children as $child)
                    <a href="{{ route('categories.show', $child->slug) }}" class="zn-btn-outline" style="padding:8px 20px; font-size:13px; border-radius:99px;">
                        {{ $child->name }}
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Productos Grid -->
    <div class="zn-grid-4">
        @forelse($products as $product)
            <div class="zn-card zn-fade-up" style="animation-delay: {{ $loop->index * 0.05 }}s;">
                <a href="{{ route('products.show', $product->slug) }}">
                    <div style="height:200px; background:#f5f7f3; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" 
                                style="width:100%; height:100%; object-cover; transition:transform 0.4s;"
                                onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                        @else
                            <span class="material-symbols-outlined" style="font-size:48px; color:#d1d5db;">package_2</span>
                        @endif
                    </div>
                    <div style="padding:20px;">
                        <h3 style="font-weight:700; color:#1a1a1a; font-size:15px; margin-bottom:4px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                            {{ $product->name }}
                        </h3>
                        <p style="font-size:12px; color:#8a8a8a; margin-bottom:12px;">{{ $product->category?->name ?? 'Sin categoría' }}</p>
                        
                        <div style="display:flex; justify-content:space-between; align-items:center;">
                            @if($product->price)
                                <p class="zn-text-green" style="font-weight:800; font-size:18px;">${{ number_format($product->price, 2) }}</p>
                            @else
                                <p style="font-size:12px; color:#8a8a8a; font-style:italic;">Consultar precio</p>
                            @endif
                            <span class="material-symbols-outlined zn-text-green" style="font-size:20px;">add_shopping_cart</span>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div style="grid-column: span 4; text-align:center; padding:100px 0;">
                <span class="material-symbols-outlined" style="font-size:64px; color:#d1d5db; margin-bottom:20px;">inventory_2</span>
                <p class="zn-text-muted" style="font-size:1.1rem;">No hay productos en esta categoría aún.</p>
            </div>
        @endforelse
    </div>

    <!-- Paginación -->
    @if($products->hasPages())
        <div style="margin-top:60px; display:flex; justify-content:center;">
            {{ $products->links() }}
        </div>
    @endif
</div>
@endsection
