<?php

namespace RYTDV\Products\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'sku',
        'price',
        'description',
        'image',
        'category_id',
        'user_id',
        'attributes',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'attributes' => 'array',
    ];
    
    /**
     * Obtener categoría del producto
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
    
    /**
     * Obtener usuario propietario (si aplica)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * Obtener productos relacionados de la misma categoría
     */
    public function relatedProducts(int $limit = 4): HasMany
    {
        return $this->category()->first()?->products()
            ->where('id', '!=', $this->id)
            ->limit($limit) ?? new HasMany($this->newQuery(), $this, 'category_id', 'id');
    }
    
    /**
     * Scope para buscar productos por término
     */
    public function scopeSearch($query, ?string $search)
    {
        if ($search) {
            return $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%")
                  ->orWhere('sku', 'LIKE', "%{$search}%");
            });
        }
        return $query;
    }
    
    /**
     * Scope para filtrar por categoría
     */
    public function scopeByCategory($query, ?string $categorySlug)
    {
        if ($categorySlug) {
            return $query->whereHas('category', function ($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }
        return $query;
    }
    
    /**
     * Scope para filtrar por rango de precios
     */
    public function scopePriceRange($query, ?float $minPrice, ?float $maxPrice)
    {
        if ($minPrice !== null) {
            $query->where('price', '>=', $minPrice);
        }
        if ($maxPrice !== null) {
            $query->where('price', '<=', $maxPrice);
        }
        return $query;
    }
    
    /**
     * Obtener URL de la imagen del producto
     */
    public function getImageUrlAttribute(): ?string
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return asset('assets/images/placeholder-product.png');
    }
}
