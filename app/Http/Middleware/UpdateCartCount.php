<?php

namespace App\Http\Middleware;

use App\Models\Cart;
use Closure;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class UpdateCartCount
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Schema::hasTable('carts') || ! Schema::hasTable('cart_items')) {
            session(['cart_count' => 0]);
            return $next($request);
        }

        try {
            if (auth()->check()) {
                $cart = Cart::where('user_id', auth()->id())->first();
                $cartCount = $cart ? $cart->items()->sum('quantity') : 0;
            } else {
                $cart = Cart::where('session_id', Session::getId())->first();
                $cartCount = $cart ? $cart->items()->sum('quantity') : 0;
            }

            session(['cart_count' => $cartCount ?? 0]);
        } catch (\Exception $e) {
            // En caso de error, establecer contador en 0
            session(['cart_count' => 0]);
        }

        return $next($request);
    }
}
