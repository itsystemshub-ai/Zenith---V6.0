<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'unique_id',
        'name',
        'slug',
        'sku',
        'price',
        'cost',
        'stock',
        'description',
        'image',
        'category_id',
        'attributes',
        'active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'cost' => 'decimal:2',
        'stock' => 'decimal:2',
        'active' => 'boolean',
        'attributes' => 'array',
    ];

    /**
     * Boot del modelo
     */
    protected static function boot()
    {
        parent::boot();

        // Generar unique_id al crear producto
        static::creating(function ($product) {
            if (empty($product->unique_id)) {
                $product->unique_id = static::generateUniqueId();
            }
        });
    }

    /**
     * Generar ID único de 16 dígitos
     */
    public static function generateUniqueId(): string
    {
        // Formato: AAAA + 6 hex + 6 dígitos = 16 caracteres
        // Ejemplo: 2026A3F5B2123456
        return sprintf(
            '%04d%s%06d',
            date('Y'), // Año (4 dígitos)
            strtoupper(bin2hex(random_bytes(3))), // 6 caracteres hex aleatorios
            random_int(100000, 999999) // 6 dígitos aleatorios
          );
    }

    public function warehouses(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Warehouse::class)
            ->withPivot('stock')
            ->withTimestamps();
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    /**
     * Obtener categoría del producto
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Obtener ítems de orden de este producto
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Obtener todas las órdenes que contienen este producto
     */
    public function orders(): \Illuminate\Database\Eloquent\Relations\HasManyThrough
    {
        return $this->hasManyThrough(Order::class, OrderItem::class);
    }

    /**
     * Verificar si el producto tiene stock disponible
     */
    public function hasStock(float $quantity = 1.0): bool
    {
        return (float) $this->stock >= $quantity;
    }

    /**
     * Get price in VES (Bolívares)
     */
    public function getPriceVesAttribute(): float
    {
        $rate = ExchangeRate::latestRate();
        return (float) $this->price * (float) $rate;
    }

    /**
     * Get cost in VES (Bolívares)
     */
    public function getCostVesAttribute(): float
    {
        $rate = ExchangeRate::latestRate();
        return (float) $this->cost * (float) $rate;
    }

    /**
     * Formatted prices for UI
     */
    public function getFormattedPriceUsdAttribute(): string
    {
        return '$' . number_format((float) $this->price, 2);
    }

    public function getFormattedPriceVesAttribute(): string
    {
        return 'Bs. ' . number_format($this->price_ves, 2);
    }

    /**
     * Descontar stock del producto
     */
    public function decreaseStock(float $quantity): bool
    {
        if (!$this->hasStock($quantity)) {
            return false;
        }

        $this->stock = (float) $this->stock - $quantity;

        // Desactivar si no hay stock
        if ((float) $this->stock <= 0) {
            $this->active = false;
        }

        return $this->save();
    }

    /**
     * Aumentar stock del producto
     */
    public function increaseStock(float $quantity): bool
    {
        $this->stock = (float) $this->stock + $quantity;

        // Activar si tenía stock 0 y ahora tiene
        if ((float) $this->stock > 0 && !$this->active) {
            $this->active = true;
        }

        return $this->save();
    }
}
