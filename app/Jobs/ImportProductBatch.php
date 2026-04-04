<?php

namespace App\Jobs;

use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductoExcel;

class ImportProductBatch implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 300;
    public $tries = 1;

    protected array $rows;
    protected string $importId;

    public function __construct(array $rows, string $importId)
    {
        $this->rows = $rows;
        $this->importId = $importId;
    }

    public function handle(): void
    {
        $successCount = 0;
        $errorCount = 0;
        $errors = [];

        DB::beginTransaction();
        try {
            // Cachear categorías existentes para evitar queries repetidas
            $categoriesCache = Category::all()->keyBy('name');

            // Preparar datos para batch insert
            $productoExcelData = [];
            $productData = [];

            foreach ($this->rows as $index => $row) {
                try {
                    $rowData = $this->parseRow($row, $index);
                    if (!$rowData)
                        continue;

                    // Buscar o crear categoría
                    $category = $this->findOrCreateCategory($rowData['categoria'], $categoriesCache);

                    // Preparar datos para ProductoExcel
                    $productoExcelData[] = [
                        'nro_fila' => $rowData['nroFila'],
                        'foto' => $rowData['foto'],
                        'codigo' => $rowData['codigo'],
                        'categoria' => $rowData['categoria'],
                        'fabricante' => $rowData['fabricante'],
                        'marca' => $rowData['marca'],
                        'material' => $rowData['material'],
                        'espesor' => $rowData['espesor'],
                        'descripcion' => $rowData['descripcion'],
                        'medidas' => $rowData['medidas'],
                        'precio' => $rowData['precio'],
                        'stock' => $rowData['stock'],
                        'incorporacion' => $rowData['incorporacion'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];

                    // Preparar datos para Product
                    $name = !empty($rowData['descripcion']) ? $rowData['descripcion'] : 'Producto ' . ($rowData['codigo'] ?: $rowData['nroFila']);
                    $uniqueId = Product::generateUniqueId();

                    $productData[] = [
                        'unique_id' => $uniqueId,
                        'name' => $name,
                        'slug' => Str::slug($name) . '-' . $uniqueId,
                        'sku' => $rowData['codigo'],
                        'category_id' => $category?->id,
                        'description' => $rowData['descripcion'],
                        'price' => $rowData['precio'],
                        'cost' => 0,
                        'stock' => $rowData['stock'],
                        'active' => true,
                        'attributes' => json_encode([
                            'fabricante' => $rowData['fabricante'] ?: 'N/A',
                            'marca' => $rowData['marca'] ?: 'N/A',
                            'material' => $rowData['material'] ?: 'N/A',
                            'espesor' => $rowData['espesor'] ?: 'N/A',
                            'medidas' => $rowData['medidas'] ?: 'N/A',
                        ]),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];

                    $successCount++;
                } catch (\Exception $e) {
                    $errorCount++;
                    $errors[] = "Fila {$index}: " . $e->getMessage();
                    Log::error("Error en batch import {$this->importId}, fila {$index}: " . $e->getMessage());
                }
            }

            // Batch insert en lugar de crear uno por uno
            if (!empty($productoExcelData)) {
                ProductoExcel::insert($productoExcelData);
            }

            if (!empty($productData)) {
                Product::insert($productData);
            }

            DB::commit();

            // Actualizar progreso en cache
            cache()->put("import_progress_{$this->importId}", [
                'success' => $successCount,
                'errors' => $errorCount,
                'error_details' => array_slice($errors, 0, 10),
            ], 3600);

            Log::info("Batch import {$this->importId} completado: {$successCount} éxitos, {$errorCount} errores");
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Batch import {$this->importId} falló: " . $e->getMessage());
            throw $e;
        }
    }

    protected function parseRow(array $row, int $index): ?array
    {
        $nroFila = trim($row[0] ?? '');
        $foto = trim($row[1] ?? '');
        $codigo = trim($row[2] ?? '');
        $categoria = trim($row[3] ?? '');
        $fabricante = trim($row[4] ?? '');
        $marca = trim($row[5] ?? '');
        $material = trim($row[6] ?? '');
        $espesor = trim($row[7] ?? '');
        $descripcion = trim($row[8] ?? '');
        $medidas = trim($row[9] ?? '');
        $precioRaw = $row[10] ?? '';
        $stockRaw = $row[11] ?? '';
        $incorporacionRaw = $row[12] ?? '';

        // Parsear precio
        $precio = 0;
        if (!empty($precioRaw)) {
            $precioStr = str_replace('$', '', str_replace(',', '', trim($precioRaw)));
            $precio = is_numeric($precioStr) ? (float) $precioStr : 0;
        }

        // Parsear stock
        $stock = !empty($stockRaw) && is_numeric($stockRaw) ? (int) $stockRaw : 0;

        // Parsear fecha
        $incorporacion = null;
        if (!empty($incorporacionRaw)) {
            try {
                $incorporacion = \Carbon\Carbon::parse($incorporacionRaw)->format('Y-m-d');
            } catch (\Exception $e) {
                $incorporacion = null;
            }
        }

        return [
            'nroFila' => $nroFila ?: null,
            'foto' => $foto ?: null,
            'codigo' => $codigo ?: null,
            'categoria' => $categoria ?: null,
            'fabricante' => $fabricante ?: null,
            'marca' => $marca ?: null,
            'material' => $material ?: null,
            'espesor' => $espesor ?: null,
            'descripcion' => $descripcion ?: null,
            'medidas' => $medidas ?: null,
            'precio' => $precio,
            'stock' => $stock,
            'incorporacion' => $incorporacion,
        ];
    }

    protected function findOrCreateCategory(string $categoria, &$categoriesCache): ?Category
    {
        if (empty($categoria))
            return null;

        // Buscar en cache
        if ($categoriesCache->has($categoria)) {
            return $categoriesCache->get($categoria);
        }

        // Buscar en BD
        $category = Category::where('name', 'LIKE', $categoria)->first();
        if (!$category) {
            $category = Category::create([
                'name' => $categoria,
                'slug' => Str::slug($categoria),
                'description' => 'Categoría importada desde Excel',
            ]);
        }

        // Actualizar cache
        $categoriesCache->put($categoria, $category);

        return $category;
    }
}
