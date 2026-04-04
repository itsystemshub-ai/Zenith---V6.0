<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductoExcel extends Model
{
    protected $table = 'productos_excel';

    protected $fillable = [
        'nro_fila',
        'foto',
        'codigo',
        'categoria',
        'fabricante',
        'marca',
        'material',
        'espesor',
        'descripcion',
        'medidas',
        'precio',
        'stock',
        'incorporacion',
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'stock' => 'integer',
        'incorporacion' => 'date',
    ];
}
