<?php

namespace RYTDV\Products\Database\Seeders;

use Illuminate\Database\Seeder;
use RYTDV\Products\Models\Product;
use RYTDV\Products\Models\Category;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $productos = [
            ['name' => 'Radiador Toyota Corolla 2014-2019 MT', 'category' => 'Radiadores Toyota', 'price' => 185.00, 'sku' => 'RAD-TOY-001'],
            ['name' => 'Radiador Nissan Sentra B17', 'category' => 'Radiadores Nissan', 'price' => 175.00, 'sku' => 'RAD-NIS-001'],
            ['name' => 'Radiador Chevrolet Aveo 2012-2018', 'category' => 'Radiadores Chevrolet', 'price' => 165.00, 'sku' => 'RAD-CHE-001'],
            ['name' => 'Radiador Ford Fiesta Kinetic', 'category' => 'Radiadores Ford', 'price' => 180.00, 'sku' => 'RAD-FOR-001'],
            ['name' => 'Tanque de Expansión Toyota Corolla', 'category' => 'Tanques de Expansión', 'price' => 45.00, 'sku' => 'TAN-EXP-001'],
            ['name' => 'Tapa de Radiador Universal 13 PSI', 'category' => 'Tapas de Radiador', 'price' => 12.00, 'sku' => 'TAP-RAD-001'],
            ['name' => 'Termostato Toyota 82°C', 'category' => 'Termostatos', 'price' => 25.00, 'sku' => 'TER-TOY-001'],
            ['name' => 'Bomba de Agua Toyota Corolla', 'category' => 'Bombas de Agua', 'price' => 85.00, 'sku' => 'BOM-TOY-001'],
            ['name' => 'Electroventilador Toyota Yaris', 'category' => 'Electroventiladores', 'price' => 120.00, 'sku' => 'ELE-TOY-001'],
            ['name' => 'Sensor de Temperatura Toyota', 'category' => 'Sensores de Temperatura', 'price' => 18.00, 'sku' => 'SEN-TEM-001'],
        ];

        foreach ($productos as $producto) {
            $category = Category::where('name', $producto['category'])->first();
            
            if (!$category) {
                $this->command->warn("Categoría no encontrada: {$producto['category']}");
                continue;
            }
            
            Product::create([
                'name' => $producto['name'],
                'slug' => Str::slug($producto['name']),
                'sku' => $producto['sku'],
                'price' => $producto['price'],
                'category_id' => $category->id,
            ]);
        }
    }
}
