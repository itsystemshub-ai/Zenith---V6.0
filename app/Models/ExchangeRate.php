<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExchangeRate extends Model
{
    protected $fillable = [
        'currency_from',
        'currency_to',
        'rate',
        'effective_at',
        'source',
    ];

    protected $casts = [
        'rate' => 'decimal:4',
        'effective_at' => 'datetime',
    ];

    /**
     * Get the latest official rate.
     */
    public static function latestRate(): float
    {
        return self::orderBy('effective_at', 'desc')->value('rate') ?? 1.0;
    }
}
