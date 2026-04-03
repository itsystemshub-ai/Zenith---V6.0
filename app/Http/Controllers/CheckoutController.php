<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    /**
     * Mostrar página de checkout
     */
    public function index()
    {
        $cart = $this->getCart();

        if (!$cart || $cart->items->count() === 0) {
            return redirect()->route('cart.index')
                ->with('error', 'Tu carrito está vacío');
        }

        $cart->load('items.product');

        return view('cart.checkout', compact('cart'));
    }

    /**
     * Procesar orden
     */
    public function process(Request $request)
    {
        $cart = $this->getCart();

        if (!$cart || $cart->items->count() === 0) {
            return redirect()->route('cart.index')
                ->with('error', 'Tu carrito está vacío');
        }

        // VALIDAR STOCK DE TODOS LOS PRODUCTOS ANTES DE CREAR ORDEN
        foreach ($cart->items as $item) {
            if (!$item->product->hasStock($item->quantity)) {
                return redirect()->back()
                    ->with('error', 'Stock insuficiente para: ' . $item->product->name . '. Disponible: ' . $item->product->stock);
            }
        }

        $validated = $request->validate([
            'shipping_address' => 'required|string|max:500',
            'shipping_city' => 'required|string|max:100',
            'shipping_state' => 'required|string|max:100',
            'shipping_zip' => 'required|string|max:20',
            'shipping_country' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'notes' => 'nullable|string|max:1000',
            'payment_method' => 'required|in:transferencia,pago_movil,efectivo',
        ]);

        DB::beginTransaction();

        try {
            // Crear orden
            $order = Order::create([
                'user_id' => auth()->id() ?? null,
                'status' => 'pending',
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'pending',
                'shipping_address' => $validated['shipping_address'],
                'shipping_city' => $validated['shipping_city'],
                'shipping_state' => $validated['shipping_state'],
                'shipping_zip' => $validated['shipping_zip'],
                'shipping_country' => $validated['shipping_country'],
                'phone' => $validated['phone'],
                'notes' => $validated['notes'] ?? null,
                'subtotal' => $cart->subtotal,
                'tax' => $cart->tax,
                'shipping_cost' => 0,
                'discount' => 0,
                'total' => $cart->total,
            ]);

            // Crear items de la orden
            foreach ($cart->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'product_sku' => $item->product->sku,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'subtotal' => $item->subtotal,
                ]);
            }

            // Nota: El stock se descuenta automáticamente cuando la orden
            // cambia a estado 'completed' o 'delivered' vía el modelo Order

            // Vaciar carrito
            $cart->items()->delete();
            $cart->update([
                'subtotal' => 0,
                'tax' => 0,
                'total' => 0,
            ]);

            // Actualizar contador en sesión
            session(['cart_count' => 0]);

            DB::commit();

            // TODO: Enviar notificación por email
            // Mail::to($order->user)->send(new OrderCreated($order));

            return redirect()->route('orders.show', $order)
                ->with('success', '¡Orden creada exitosamente! Número de orden: ' . $order->order_number);

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->route('checkout.index')
                ->with('error', 'Error al crear la orden: ' . $e->getMessage());
        }
    }

    /**
     * Obtener carrito actual
     */
    private function getCart()
    {
        if (auth()->check()) {
            return Cart::where('user_id', auth()->id())->latest()->first();
        }

        return Cart::where('session_id', session()->getId())->latest()->first();
    }
}
