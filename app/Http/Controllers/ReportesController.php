<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportesController extends Controller
{
    public function dashboard(Request $request)
    {
        // Ventas del mes actual
        $totalVentasMes = Order::whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])->sum('total');
        $totalVentasMesAnterior = Order::whereBetween('created_at', [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()])->sum('total');
        $crecimientoVentasMes = $totalVentasMesAnterior > 0 ? (($totalVentasMes - $totalVentasMesAnterior) / $totalVentasMesAnterior) * 100 : 0;

        // Ventas del año actual
        $totalVentasAnio = Order::whereBetween('created_at', [now()->startOfYear(), now()->endOfYear()])->sum('total');
        $totalVentasAnioAnterior = Order::whereBetween('created_at', [now()->subYear()->startOfYear(), now()->subYear()->endOfYear()])->sum('total');
        $crecimientoVentasAnio = $totalVentasAnioAnterior > 0 ? (($totalVentasAnio - $totalVentasAnioAnterior) / $totalVentasAnioAnterior) * 100 : 0;

        // Órdenes
        $ordenesPendientes = Order::where('status', 'pending')->count();
        $ordenesCompletadas = Order::where('status', 'delivered')->count();
        $ordenesCanceladas = Order::where('status', 'cancelled')->count();

        // Ticket promedio
        $ticketPromedio = Order::whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])->avg('total') ?? 0;

        // Productos más vendidos (último mes)
        $productosMasVendidos = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereBetween('orders.created_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->select('products.name', DB::raw('SUM(order_items.quantity) as total_quantity'), DB::raw('SUM(order_items.subtotal) as total_revenue'))
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_quantity', 'desc')
            ->take(5)
            ->get();

        // Valor total del inventario
        $valorInventario = Product::sum(DB::raw('stock * cost'));
        $valorInventarioVenta = Product::sum(DB::raw('stock * price'));

        // Top categorías por cantidad de productos
        $categoriasTop = Category::withCount('products')
            ->where('products_count', '>', 0)
            ->orderBy('products_count', 'desc')
            ->take(10)
            ->get();

        // Productos con stock bajo
        $productosStockBajo = Product::with('category')
            ->where('active', true)
            ->where('stock', '>', 0)
            ->where('stock', '<=', 10)
            ->orderBy('stock', 'asc')
            ->take(10)
            ->get();

        // Productos sin stock
        $productosSinStock = Product::with('category')
            ->where('active', true)
            ->where('stock', '<=', 0)
            ->orderBy('name')
            ->take(10)
            ->get();

        $kpis = [
            'ventas' => [
                'totalMes' => $totalVentasMes,
                'totalAnio' => $totalVentasAnio,
                'crecimientoMes' => round($crecimientoVentasMes, 2),
                'crecimientoAnio' => round($crecimientoVentasAnio, 2),
                'ticketPromedio' => round($ticketPromedio, 2),
                'ordenesPendientes' => $ordenesPendientes,
                'ordenesCompletadas' => $ordenesCompletadas,
                'ordenesCanceladas' => $ordenesCanceladas,
                'productosMasVendidos' => $productosMasVendidos,
            ],
            'inventario' => [
                'productosTotales' => Product::count(),
                'productosActivos' => Product::where('active', true)->count(),
                'categoriasTotales' => Category::count(),
                'productosSinStock' => Product::where('stock', '<=', 0)->count(),
                'productosStockBajo' => Product::where('stock', '<=', 5)->where('stock', '>', 0)->count(),
                'valorInventario' => round($valorInventario, 2),
                'valorInventarioVenta' => round($valorInventarioVenta, 2),
                'categoriasTop' => $categoriasTop,
                'productosStockBajo' => $productosStockBajo,
                'productosSinStock' => $productosSinStock,
            ],
            'usuarios' => [
                'totalUsuarios' => User::count(),
                'usuariosVerificados' => User::whereNotNull('email_verified_at')->count(),
                'usuariosActivos' => User::where('active', true)->count(),
                'usuariosAdmin' => User::whereHas('roles', function ($q) {
                    $q->where('name', 'admin');
                })->count(),
            ],
        ];

        return view('reportes.dashboard', compact('kpis'));
    }

    /**
     * Reporte detallado de categorías con productos
     */
    public function categorias(Request $request)
    {
        // Obtener todas las categorías con paginación de 100 items
        $categorias = Category::withCount('products')
            ->with([
                'products' => function ($query) {
                    $query->select('id', 'name', 'slug', 'sku', 'price', 'cost', 'stock', 'active', 'category_id', 'created_at')
                        ->orderBy('name')
                        ->take(100);
                }
            ])
            ->orderBy('products_count', 'desc')
            ->paginate(100);

        // Estadísticas generales
        $stats = [
            'total_categorias' => Category::count(),
            'categorias_con_productos' => Category::whereHas('products')->count(),
            'categorias_sin_productos' => Category::whereDoesntHave('products')->count(),
            'total_productos' => Product::count(),
            'productos_activos' => Product::where('active', true)->count(),
            'valor_total_inventario' => round(Product::sum(DB::raw('stock * cost')), 2),
        ];

        // Top categorías por valor de inventario
        $categoriasPorValor = DB::table('categories')
            ->leftJoin('products', 'categories.id', '=', 'products.category_id')
            ->select(
                'categories.id',
                'categories.name',
                'categories.slug',
                DB::raw('COUNT(products.id) as total_products'),
                DB::raw('COALESCE(SUM(products.stock), 0) as total_stock'),
                DB::raw('COALESCE(SUM(products.stock * products.cost), 0) as inventory_value')
            )
            ->groupBy('categories.id', 'categories.name', 'categories.slug')
            ->having('total_products', '>', 0)
            ->orderBy('inventory_value', 'desc')
            ->take(15)
            ->get();

        return view('reportes.categorias', compact('categorias', 'stats', 'categoriasPorValor'));
    }

    /**
     * Reporte detallado de inventario por categoría
     */
    public function inventarioPorCategoria(Request $request)
    {
        $categoriaId = $request->input('categoria_id');

        // Obtener categoría seleccionada o todas con paginación de 100 items
        if ($categoriaId) {
            $categoria = Category::withCount('products')->findOrFail($categoriaId);
            $productos = Product::where('category_id', $categoriaId)
                ->orderBy('name')
                ->paginate(100);
            $allProductos = Product::where('category_id', $categoriaId)->get();
        } else {
            $categoria = null;
            $productos = Product::with('category')
                ->orderBy('category_id')
                ->orderBy('name')
                ->paginate(100);
            $allProductos = Product::with('category')->get();
        }

        // Estadísticas (siempre del conjunto completo, no solo la página actual)
        $stats = [
            'total_productos' => $allProductos->count(),
            'productos_activos' => $allProductos->where('active', true)->count(),
            'productos_sin_stock' => $allProductos->where('stock', '<=', 0)->count(),
            'productos_stock_bajo' => $allProductos->where('stock', '>', 0)->where('stock', '<=', 10)->count(),
            'valor_inventario_costo' => round($allProductos->sum(fn($p) => $p->stock * $p->cost), 2),
            'valor_inventario_venta' => round($allProductos->sum(fn($p) => $p->stock * $p->price), 2),
            'margen_promedio' => $allProductos->avg(fn($p) => $p->price > 0 ? (($p->price - $p->cost) / $p->price) * 100 : 0),
        ];

        $categorias = Category::withCount('products')
            ->where('products_count', '>', 0)
            ->orderBy('name')
            ->get();

        return view('reportes.inventario-categoria', compact('categoria', 'productos', 'stats', 'categorias'));
    }
}
