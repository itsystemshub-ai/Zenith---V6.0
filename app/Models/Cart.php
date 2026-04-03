<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cart extends Model
{
    protected $fillable = [
        'user_id',
        'session_id',
        'subtotal',
        'tax',
        'total',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    /**
     * Obtener usuario propietario del carrito
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Obtener items del carrito
     */
    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * Agregar producto al carrito
     */
    public function addProduct(Product $product, int $quantity = 1): CartItem
    {
        $cartItem = $this->items()->where('product_id', $product->id)->first();
        
        if ($cartItem) {
            $cartItem->quantity += $quantity;
            $cartItem->subtotal = $cartItem->quantity * $cartItem->price;
            $cartItem->save();
        } else {
            $cartItem = $this->items()->create([
                'product_id' => $product->id,
                'quantity' => $quantity,
                'price' => $product->price ?? 0,
                'subtotal' => $quantity * ($product->price ?? 0),
            ]);
        }
        
        $this->updateTotals();
        
        return $cartItem;
    }

    /**
     * Actualizar totales del carrito
     */
    public function updateTotals(): void
    {
        $subtotal = $this->items->sum('subtotal');
        $tax = $subtotal * 0.16; // 16% IVA
        $total = $subtotal + $tax;
        
        $this->update([
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total,
        ]);
    }

    /**
     * Obtener cantidad total de items
     */
    public function getTotalQuantityAttribute(): int
    {
        return $this->items->sum('quantity');
    }
}
