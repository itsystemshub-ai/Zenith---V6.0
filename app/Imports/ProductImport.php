<?php

namespace App\Imports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Illuminate\Support\Str;

class ProductImport implements ToModel, WithHeadingRow, WithBatchInserts, WithChunkReading
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Product([
            'name'        => $row['nombre'],
            'slug'        => Str::slug($row['nombre']),
            'sku'         => $row['sku'] ?? Str::random(10),
            'price'       => (float) ($row['precio'] ?? 0),
            'cost'        => (float) ($row['costo'] ?? 0),
            'stock'       => (float) ($row['stock'] ?? 0),
            'description' => $row['descripcion'] ?? null,
            'active'      => true,
        ]);
    }

    public function batchSize(): int
    {
        return 1000;
    }

    public function chunkSize(): int
    {
        return 1000;
    }
}
