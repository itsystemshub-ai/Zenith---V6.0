<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Warehouse;

class WarehouseSeeder extends Seeder
{
    public function run(): void
    {
        $warehouses = [
            [
                'name' => 'Almacén Principal (Valencia)',
                'code' => 'AP-VAL',
                'address' => 'Zona Industrial Carabobo, Valencia, Edo. Carabobo',
                'active' => true,
            ],
            [
                'name' => 'Sucursal Caracas',
                'code' => 'AC-CCS',
                'address' => 'Av. Francisco de Miranda, Chacao, Caracas',
                'active' => true,
            ],
            [
                'name' => 'Almacén de Tránsito',
                'code' => 'AT-LOG',
                'address' => 'Logística Externa',
                'active' => true,
            ],
        ];

        foreach ($warehouses as $warehouse) {
            Warehouse::create($warehouse);
        }

        $this->command->info('Almacenes (Valencia, Caracas, Tránsito) creados exitosamente.');
    }
}
