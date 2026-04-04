@extends('layouts.public')

@section('title', 'Categorías de Repuestos')

@section('content')
<div class="zn-container" style="padding-top:20px; padding-bottom:40px;">

    <!-- Header -->
    <div style="text-align:center; margin-bottom:60px;" class="zn-fade-up">
        <span class="zn-badge zn-badge-green" style="margin-bottom:20px;">
            <span class="material-symbols-outlined" style="font-size:16px">category</span>
            Catálogo por Familias
        </span>
        <h1 class="zn-heading-xl" style="margin-bottom:12px;">
            Nuestras <span class="zn-text-gradient">Categorías</span>
        </h1>
        <p class="zn-text-muted" style="font-size:1.1rem; max-width:600px; margin:0 auto;">
            Explora nuestra amplia gama de repuestos organizados para tu comodidad.
        </p>
    </div>

    <!-- Grid -->
    <div class="zn-grid-3">
        @foreach ($categories as $category)
            <div class="zn-card zn-fade-up" style="animation-delay: {{ $loop->index * 0.05 }}s;">
                <div style="padding:32px;">
                    <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                        <div class="zn-icon-circle zn-icon-circle-green" style="width:56px; height:56px;">
                            <span class="material-symbols-outlined" style="font-size:28px;">settings_suggest</span>
                        </div>
                        <h3 class="zn-heading-md">{{ $category->name }}</h3>
                    </div>

                    @if ($category->children->count() > 0)
                        <ul style="list-style:none; display:flex; flex-direction:column; gap:8px; margin-bottom:24px;">
                            @foreach ($category->children as $child)
                                <li>
                                    <a href="{{ route('categories.show', $child->slug) }}"
                                        style="font-size:14px; color:#525252; display:flex; align-items:center; gap:8px; transition:color 0.2s;"
                                        onmouseover="this.style.color='#77a33d'" onmouseout="this.style.color='#525252'">
                                        <span style="width:6px; height:6px; background:#a4d65e; border-radius:50%;"></span>
                                        {{ $child->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    <div style="display:flex; justify-content:space-between; align-items:center; padding-top:20px; border-top:1px solid rgba(164,214,94,0.15);">
                        <span style="font-size:13px; font-weight:600; color:#8a8a8a;">
                            {{ $category->products_count }} productos
                        </span>
                        <a href="{{ route('categories.show', $category->slug) }}" class="zn-text-green" style="font-weight:700; font-size:14px; display:flex; align-items:center; gap:4px;">
                            Explorar
                            <span class="material-symbols-outlined" style="font-size:16px;">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
