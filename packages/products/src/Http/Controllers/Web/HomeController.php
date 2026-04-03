<?php

namespace RYTDV\Products\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use RYTDV\Products\Models\Product;
use RYTDV\Products\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Página principal
     */
    public function index()
    {
        $products = Product::with('category')->latest()->take(8)->get();
        $categories = Category::whereNull('parent_id')->withCount('products')->get();
        
        return view('home', compact('products', 'categories'));
    }
    
    /**
     * Listado de productos
     */
    public function products(Request $request)
    {
        $query = Product::with('category');
        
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
        
        $products = $query->latest()->paginate(12)->withQueryString();
        $categories = Category::all();
        
        return view('products.index', compact('products', 'categories'));
    }
    
    /**
     * Detalle de producto
     */
    public function show(string $slug)
    {
        $product = Product::with('category')->where('slug', $slug)->firstOrFail();
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();
        
        return view('products.show', compact('product', 'relatedProducts'));
    }
    
    /**
     * Listado de categorías
     */
    public function categories()
    {
        $categories = Category::whereNull('parent_id')
            ->with(['children', 'products'])
            ->get();
        
        return view('products.categories', compact('categories'));
    }
    
    /**
     * Productos por categoría
     */
    public function category(string $slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $products = Product::where('category_id', $category->id)
            ->orWhereHas('category', function ($q) use ($category) {
                $q->where('parent_id', $category->id);
            })
            ->with('category')
            ->paginate(12);
        
        return view('products.category', compact('category', 'products'));
    }
}
