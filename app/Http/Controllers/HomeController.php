<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Página principal
     */
    public function index()
    {
        // Productos destacados (con stock y activos)
        $products = Product::with('category')
            ->where('active', true)
            ->where('stock', '>', 0)
            ->latest()
            ->take(8)
            ->get();

        // Categorías principales con conteo de productos
        $categories = Category::withCount('products')
            ->where('products_count', '>', 0)
            ->orderBy('products_count', 'desc')
            ->take(8)
            ->get();

        // Estadísticas para la página principal
        $stats = [
            'total_products' => Product::where('active', true)->where('stock', '>', 0)->count(),
            'total_categories' => Category::count(),
            'total_brands' => 15, // Marcas principales
        ];

        return view('home', compact('products', 'categories', 'stats'));
    }

    /**
     * Listado de productos
     */
    public function products(Request $request)
    {
        // Mostrar SOLO productos activos y con stock
        $query = Product::where('active', true)
            ->where('stock', '>', 0)
            ->with('category');

        // Filtros
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'LIKE', "%{$request->search}%")
                    ->orWhere('description', 'LIKE', "%{$request->search}%")
                    ->orWhere('sku', 'LIKE', "%{$request->search}%");
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $products = $query->latest()->paginate(100)->withQueryString();
        $categories = Category::withCount('products')->get();

        // Obtener valores únicos para los filtros inteligentes (Dropdowns)
        // Esto permite que los selects se llenen dinámicamente con los datos existentes
        $fabricantes = Product::where('active', true)
            ->get()
            ->pluck('attributes.fabricante')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $marcas = Product::where('active', true)
            ->get()
            ->pluck('attributes.marca')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        return view('pages.products', compact('products', 'categories', 'fabricantes', 'marcas'));
    }

    /**
     * Detalle de producto
     */
    public function showProduct(string $slug)
    {
        // Mostrar SOLO productos activos
        $product = Product::where('slug', $slug)
            ->where('active', true)
            ->with('category')
            ->firstOrFail();

        // Verificar stock
        if ($product->stock <= 0) {
            return redirect()->route('products.index')
                ->with('error', 'Producto agotado temporalmente');
        }

        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('active', true)
            ->where('stock', '>', 0)
            ->take(4)
            ->get();

        return view('pages.product-show', compact('product', 'relatedProducts'));
    }

    /**
     * Listado de categorías
     */
    public function categories()
    {
        $categories = Category::whereNull('parent_id')
            ->with(['children', 'products'])
            ->get();

        return view('pages.categories', compact('categories'));
    }

    /**
     * Productos por categoría
     */
    public function showCategory(string $slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $products = Product::where('category_id', $category->id)
            ->orWhereHas('category', function ($q) use ($category) {
                $q->where('parent_id', $category->id);
            })
            ->with('category')
            ->paginate(12);

        return view('pages.category', compact('category', 'products'));
    }
}
