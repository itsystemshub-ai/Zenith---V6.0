<?php

namespace RYTDV\Products\Database\Seeders;

use Illuminate\Database\Seeder;
use RYTDV\Products\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categorias = [
            ['name' => 'Radiadores', 'children' => ['Radiadores Toyota', 'Radiadores Nissan', 'Radiadores Chevrolet', 'Radiadores Ford', 'Radiadores Mazda']],
            ['name' => 'Tanques', 'children' => ['Tanques de Expansión', 'Tanques de Reserva']],
            ['name' => 'Tapas', 'children' => ['Tapas de Radiador', 'Tapas de Aceite']],
            ['name' => 'Termostatos', 'children' => []],
            ['name' => 'Bombas de Agua', 'children' => []],
            ['name' => 'Mangueras', 'children' => ['Mangueras Superiores', 'Mangueras Inferiores']],
            ['name' => 'Electroventiladores', 'children' => []],
            ['name' => 'Sensores', 'children' => ['Sensores de Temperatura', 'Switches de Electroventilador']],
            ['name' => 'Refrigerantes', 'children' => []],
            ['name' => 'Filtros', 'children' => ['Filtros de Aceite', 'Filtros de Aire', 'Filtros de Combustible']],
            ['name' => 'Correas', 'children' => []],
            ['name' => 'Accesorios', 'children' => []],
        ];

        foreach ($categorias as $categoria) {
            $parent = Category::create([
                'name' => $categoria['name'],
                'slug' => Str::slug($categoria['name']),
            ]);

            foreach ($categoria['children'] as $child) {
                Category::create([
                    'name' => $child,
                    'slug' => Str::slug($child),
                    'parent_id' => $parent->id,
                ]);
            }
        }
    }
}
