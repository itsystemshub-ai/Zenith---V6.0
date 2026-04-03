<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Mostrar mis órdenes (requiere auth)
     */
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);
        
        return view('orders.index', compact('orders'));
    }

    /**
     * Mostrar detalle de orden
     */
    public function show(Order $order)
    {
        // Verificar que la orden pertenezca al usuario
        if ($order->user_id && $order->user_id !== auth()->id()) {
            abort(403);
        }
        
        $order->load('items');
        
        return view('orders.show', compact('order'));
    }

    /**
     * Mostrar todas las órdenes (admin)
     */
    public function adminIndex()
    {
        $orders = Order::with('user')
            ->latest()
            ->paginate(20);
        
        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Actualizar estado de orden (admin)
     */
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);
        
        $order->update($validated);
        
        if ($validated['status'] === 'delivered') {
            $order->update(['delivered_at' => now()]);
        } elseif ($validated['status'] === 'shipped') {
            $order->update(['shipped_at' => now()]);
        } elseif ($validated['status'] === 'cancelled') {
            $order->update(['cancelled_at' => now()]);
        }
        
        return redirect()->back()
            ->with('success', 'Estado de orden actualizado');
    }
}
