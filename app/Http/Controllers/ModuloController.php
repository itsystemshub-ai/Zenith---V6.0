<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Order;
use App\Models\Category;
use App\Models\User;

class ModuloController extends Controller
{
    public function comercial()
    {
        return view('modulos.comercial');
    }

    public function inventario()
    {
        $stockTotal = Product::sum('stock');
        $productosActivos = Product::where('active', true)->count();
        $stockBajo = Product::where('stock', '<=', 10)->count();
        $sinStock = Product::where('stock', 0)->count();
        $totalCategorias = Category::count();

        return view('modulos.inventario', compact(
            'stockTotal',
            'productosActivos',
            'stockBajo',
            'sinStock',
            'totalCategorias'
        ));
    }

    public function inventarioReportes()
    {
        $productos = Product::with('category')->latest()->get();
        $categorias = Category::withCount('products')->get();
        $valorInventario = Product::sum(DB::raw('stock * price'));
        $productosBajoStock = Product::where('stock', '<=', 10)->with('category')->get();

        return view('modulos.inventario.reportes', compact(
            'productos',
            'categorias',
            'valorInventario',
            'productosBajoStock'
        ));
    }

    // Movimientos de Inventario
    public function movimientos()
    {
        $movimientos = DB::table('inventory_movements')
            ->join('products', 'inventory_movements.product_id', '=', 'products.id')
            ->select(
                'inventory_movements.*',
                'products.name as product_name',
                'products.sku as product_sku'
            )
            ->orderBy('inventory_movements.created_at', 'desc')
            ->limit(100)
            ->get();

        $totalEntradas = DB::table('inventory_movements')->where('type', 'entrada')->sum('quantity');
        $totalSalidas = DB::table('inventory_movements')->where('type', 'salida')->sum('quantity');
        $totalAjustes = DB::table('inventory_movements')->where('type', 'ajuste')->count();

        return view('modulos.inventario.movimientos', compact(
            'movimientos',
            'totalEntradas',
            'totalSalidas',
            'totalAjustes'
        ));
    }

    // Kardex de Producto
    public function kardex($productId = null)
    {
        $productos = Product::with('category')->orderBy('name')->get();
        $kardex = [];

        if ($productId) {
            $producto = Product::with('category')->findOrFail($productId);
            $kardex = DB::table('inventory_movements')
                ->where('product_id', $productId)
                ->orderBy('created_at', 'asc')
                ->get()
                ->map(function ($mov) {
                    return [
                        'fecha' => $mov->created_at,
                        'tipo' => $mov->type,
                        'cantidad' => $mov->quantity,
                        'referencia' => $mov->reference,
                        'saldo_anterior' => $mov->previous_balance,
                        'saldo_actual' => $mov->current_balance,
                    ];
                });
        }

        return view('modulos.inventario.kardex', compact('productos', 'kardex', 'producto', 'productId'));
    }

    // Valoración de Inventario
    public function valoracion()
    {
        $categorias = Category::with([
            'products' => function ($query) {
                $query->select('id', 'name', 'sku', 'price', 'cost', 'stock', 'category_id');
            }
        ])->get();

        $valorTotal = 0;
        $valorPorCategoria = [];

        foreach ($categorias as $categoria) {
            $valor = $categoria->products->sum(function ($p) {
                return $p->stock * ($p->cost ?? $p->price ?? 0);
            });
            $valorPorCategoria[$categoria->id] = [
                'nombre' => $categoria->name,
                'valor' => $valor,
                'productos' => $categoria->products->count(),
            ];
            $valorTotal += $valor;
        }

        $productosBajoCosto = Product::whereColumn('price', '<', 'cost')->count();

        return view('modulos.inventario.valoracion', compact(
            'categorias',
            'valorTotal',
            'valorPorCategoria',
            'productosBajoCosto'
        ));
    }

    // Ajustes de Inventario
    public function ajustes()
    {
        $ajustes = DB::table('inventory_adjustments')
            ->join('products', 'inventory_adjustments.product_id', '=', 'products.id')
            ->select(
                'inventory_adjustments.*',
                'products.name as product_name',
                'products.sku as product_sku'
            )
            ->orderBy('inventory_adjustments.created_at', 'desc')
            ->limit(50)
            ->get();

        $ajustesPendientes = DB::table('inventory_adjustments')->where('status', 'pending')->count();
        $ajustesAprobados = DB::table('inventory_adjustments')->where('status', 'approved')->count();
        $ajustesRechazados = DB::table('inventory_adjustments')->where('status', 'rejected')->count();

        return view('modulos.inventario.ajustes', compact(
            'ajustes',
            'ajustesPendientes',
            'ajustesAprobados',
            'ajustesRechazados'
        ));
    }

    public function configuracion()
    {
        return view('modulos.configuracion');
    }

    public function biAvanzado()
    {
        $ventasTotales = Order::where('status', 'completed')->sum('total');
        $productosVendidos = DB::table('order_items')->sum('quantity') ?? 0;
        $clientesActivos = User::whereHas('orders')->count();
        $totalOrdenes = Order::where('status', 'completed')->count();
        $ticketPromedio = $totalOrdenes > 0 ? $ventasTotales / $totalOrdenes : 0;

        return view('modulos.bi-avanzado', compact(
            'ventasTotales',
            'productosVendidos',
            'clientesActivos',
            'totalOrdenes',
            'ticketPromedio'
        ));
    }

    // Sub-módulos comerciales
    public function crm()
    {
        return view('modulos.comercial.crm');
    }

    public function ventas()
    {
        $totalVentas = Order::count();
        $ventasPendientes = Order::where('status', 'pending')->count();
        $ventasCompletadas = Order::where('status', 'completed')->count();
        $montoPendiente = Order::where('status', 'pending')->sum('total');

        return view('modulos.comercial.ventas', compact(
            'totalVentas',
            'ventasPendientes',
            'ventasCompletadas',
            'montoPendiente'
        ));
    }

    public function ventasReportes()
    {
        $ventasPorDia = Order::selectRaw('DATE(created_at) as fecha, COUNT(*) as total, SUM(total) as monto')
            ->where('status', 'completed')
            ->groupBy('fecha')
            ->orderBy('fecha', 'desc')
            ->limit(30)
            ->get();

        $productosMasVendidos = Product::withCount([
            'orderItems as sold' => function ($query) {
                $query->select(DB::raw('SUM(quantity)'));
            }
        ])->orderByDesc('sold')->limit(10)->get();

        $ventasPorCategoria = Category::withCount([
            'products as ventas' => function ($query) {
                $query->join('order_items', 'products.id', '=', 'order_items.product_id')
                    ->join('orders', 'order_items.order_id', '=', 'orders.id')
                    ->where('orders.status', 'completed');
            }
        ])->orderByDesc('ventas')->get();

        $totalVentas = Order::where('status', 'completed')->sum('total');
        $totalOrdenes = Order::where('status', 'completed')->count();

        return view('modulos.comercial.reportes', compact(
            'ventasPorDia',
            'productosMasVendidos',
            'ventasPorCategoria',
            'totalVentas',
            'totalOrdenes'
        ));
    }

    public function pos()
    {
        return view('modulos.comercial.pos');
    }

    public function marketing()
    {
        return view('modulos.comercial.marketing');
    }

    // Sub-módulos de configuración
    public function usuarios()
    {
        return view('modulos.configuracion.usuarios');
    }

    public function seguridad()
    {
        return view('modulos.configuracion.seguridad');
    }

    public function tablas()
    {
        return view('modulos.configuracion.tablas');
    }

    public function logistica()
    {
        return view('modulos.inventario.logistica');
    }

    public function cotizador()
    {
        return view('modulos.comercial.cotizador');
    }

    public function soporte()
    {
        return view('modulos.configuracion.soporte');
    }
}
