<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'order_number',
        'status',
        'payment_method',
        'payment_status',
        'shipping_address',
        'shipping_city',
        'shipping_state',
        'shipping_zip',
        'shipping_country',
        'phone',
        'notes',
        'subtotal',
        'tax',
        'shipping_cost',
        'discount',
        'total',
        'paid_at',
        'shipped_at',
        'delivered_at',
        'cancelled_at',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
        'paid_at' => 'datetime',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            if (empty($order->order_number)) {
                $order->order_number = 'ORD-' . strtoupper(Str::random(8));
            }
        });

        // Cuando se actualiza el estado de la orden
        static::updated(function ($order) {
            if ($order->isDirty('status')) {
                // Si pasa a completada, descontar inventario
                if ($order->status === 'completed' || $order->status === 'delivered') {
                    $order->decreaseInventory();
                }

                // Si se cancela, devolver inventario
                if ($order->status === 'cancelled') {
                    $order->restoreInventory();
                }
            }
        });
    }

    /**
     * Obtener usuario
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Obtener items de la orden
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Alias para orderItems (compatibilidad)
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Descontar inventario cuando se completa una orden
     */
    public function decreaseInventory(): void
    {
        foreach ($this->items as $item) {
            $product = $item->product;
            if ($product) {
                $product->decreaseStock($item->quantity);
            }
        }
    }

    /**
     * Restaurar inventario cuando se cancela una orden
     */
    public function restoreInventory(): void
    {
        foreach ($this->items as $item) {
            $product = $item->product;
            if ($product) {
                $product->increaseStock($item->quantity);
            }
        }
    }

    /**
     * Scope para órdenes por estado
     */
    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Verificar si está pendiente
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Verificar si está completada
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed' || $this->status === 'delivered';
    }

    /**
     * Verificar si está cancelada
     */
    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }
}
