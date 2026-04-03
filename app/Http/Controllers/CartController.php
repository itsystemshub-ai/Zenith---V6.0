<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    /**
     * Mostrar carrito
     */
    public function index()
    {
        $cart = $this->getOrCreateCart();
        $cart->load('items.product');

        return view('cart.index', compact('cart'));
    }

    /**
     * Agregar producto al carrito
     */
    public function add(Request $request, Product $product)
    {
        $quantity = $request->input('quantity', 1);

        // VALIDAR STOCK ANTES DE AGREGAR
        if (!$product->hasStock($quantity)) {
            return redirect()->back()
                ->with('error', 'Stock insuficiente. Disponible: ' . $product->stock);
        }

        $cart = $this->getOrCreateCart();

        // Verificar stock acumulado en carrito
        $existingItem = $cart->items()->where('product_id', $product->id)->first();
        $totalInCart = $existingItem ? $existingItem->quantity + $quantity : $quantity;

        if (!$product->hasStock($totalInCart)) {
            return redirect()->back()
                ->with('error', 'Cantidad no disponible. Stock máximo: ' . $product->stock);
        }

        $cart->addProduct($product, $quantity);

        // Actualizar contador en sesión
        session(['cart_count' => $cart->total_quantity]);

        return redirect()->route('cart.index')
            ->with('success', 'Producto agregado al carrito');
    }

    /**
     * Actualizar cantidad de producto
     */
    public function update(Request $request, $itemId)
    {
        $cartItem = \App\Models\CartItem::findOrFail($itemId);
        $quantity = $request->input('quantity', 1);

        if ($quantity <= 0) {
            $cartItem->delete();
        } else {
            $cartItem->quantity = $quantity;
            $cartItem->subtotal = $quantity * $cartItem->price;
            $cartItem->save();

            $cartItem->cart->updateTotals();
        }

        return redirect()->route('cart.index')
            ->with('success', 'Carrito actualizado');
    }

    /**
     * Eliminar producto del carrito
     */
    public function remove($itemId)
    {
        $cartItem = \App\Models\CartItem::findOrFail($itemId);
        $cartItem->delete();

        $cartItem->cart->updateTotals();

        return redirect()->route('cart.index')
            ->with('success', 'Producto eliminado del carrito');
    }

    /**
     * Vaciar carrito
     */
    public function clear()
    {
        $cart = $this->getOrCreateCart();
        $cart->items()->delete();
        $cart->update([
            'subtotal' => 0,
            'tax' => 0,
            'total' => 0,
        ]);

        return redirect()->route('cart.index')
            ->with('success', 'Carrito vaciado');
    }

    /**
     * Obtener o crear carrito para usuario/session actual
     */
    private function getOrCreateCart(): Cart
    {
        if (auth()->check()) {
            return Cart::firstOrCreate(['user_id' => auth()->id()]);
        }

        $sessionId = Session::getId();
        return Cart::firstOrCreate(['session_id' => $sessionId]);
    }
}
