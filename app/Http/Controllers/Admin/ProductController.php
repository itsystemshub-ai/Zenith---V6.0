<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with('category')->latest()->paginate(15);
        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|max:100',
            'price' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|image|max:2048',
            'attributes' => 'nullable|array',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Producto creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $product->load('category');
        return view('admin.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:products,slug,' . $product->id,
            'sku' => 'nullable|string|max:100',
            'price' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|image|max:2048',
            'attributes' => 'nullable|array',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Producto actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Producto eliminado exitosamente.');
    }

    /**
     * Eliminar múltiples productos
     */
    public function bulkDestroy(Request $request)
    {
        $ids = $request->input('ids', []);

        if (empty($ids)) {
            return redirect()->back()->with('error', 'No se seleccionaron productos');
        }

        $deletedCount = 0;

        foreach ($ids as $id) {
            $product = Product::find($id);
            if ($product) {
                if ($product->image) {
                    Storage::disk('public')->delete($product->image);
                }
                $product->delete();
                $deletedCount++;
            }
        }

        return redirect()->route('admin.products.index')
            ->with('success', "{$deletedCount} producto(s) eliminados exitosamente.");
    }

    /**
     * Importar productos desde Excel/CSV
     * 
     * El archivo de importación debe coincidir EXACTAMENTE con las columnas de la tabla visual (10 columnas):
     * 
     * Columnas del archivo de importación:
     * 1. Código (SKU)          → $row[0]
     * 2. Categoría              → $row[1]
     * 3. Fabricante             → $row[2]
     * 4. Marca                  → $row[3]
     * 5. Material               → $row[4]
     * 6. Espesor                → $row[5]
     * 7. Descripción            → $row[6]
     * 8. Medidas                → $row[7]
     * 9. Precio                 → $row[8]
     * 10. Stock                → $row[9]
     * 
     * El NOMBRE se genera automáticamente desde la Descripción o Código
     */
    public function import(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls,csv,txt|max:102400',
        ]);

        try {
            $file = $request->file('excel_file');
            $extension = strtolower($file->getClientOriginalExtension());
            $filePath = $file->getRealPath();

            Log::info('Importación iniciada: ' . $file->getClientOriginalName() . ' (' . $extension . ')');

            if (!$filePath) {
                return back()->with('error', 'Error al leer el archivo');
            }

            $successCount = 0;
            $errorCount = 0;
            $errors = [];
            $importedCategories = [];
            $rows = [];

            // Leer archivo según extensión
            if (in_array($extension, ['xlsx', 'xls'])) {
                Log::info('Leyendo archivo Excel con PHPSpreadsheet...');
                $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($filePath);
                $worksheet = $spreadsheet->getActiveSheet();

                foreach ($worksheet->getRowIterator() as $row) {
                    $rowData = [];
                    $cellIterator = $row->getCellIterator();
                    $cellIterator->setIterateOnlyExistingCells(false);

                    foreach ($cellIterator as $cell) {
                        $rowData[] = $cell->getValue();
                    }
                    $rows[] = $rowData;
                }
                Log::info('Excel leído: ' . count($rows) . ' filas');
            } else {
                Log::info('Leyendo archivo CSV...');
                $handle = fopen($filePath, 'r');
                $lineNumber = 0;

                while (($row = fgetcsv($handle)) !== false) {
                    $rows[] = $row;
                    $lineNumber++;
                }
                fclose($handle);
                Log::info('CSV leído: ' . count($rows) . ' filas');
            }

            if (count($rows) <= 1) {
                return back()->with('error', 'El archivo está vacío o solo tiene encabezados');
            }

            // Procesar filas
            foreach ($rows as $index => $row) {
                // Saltar header (primera fila)
                if ($index === 0) {
                    continue;
                }

                // Validar si TODA la fila está vacía (no solo una celda)
                $allEmpty = true;
                foreach ($row as $cell) {
                    if (!empty(trim($cell ?? ''))) {
                        $allEmpty = false;
                        break;
                    }
                }

                // Si toda la fila está vacía, omitirla sin contar como error
                if ($allEmpty) {
                    continue;
                }

                // Validar CÓDIGO requerido (columna 1, índice 0)
                if (empty($row[0])) {
                    $errorCount++;
                    $errors[] = "Fila " . ($index + 1) . ": Código requerido";
                    continue;
                }

                try {
                    // Buscar o crear categoría
                    $category = null;
                    $categoryName = trim($row[1] ?? '');

                    if (!empty($categoryName)) {
                        $category = Category::where('name', 'LIKE', $categoryName)->first();

                        if (!$category) {
                            $category = Category::create([
                                'name' => $categoryName,
                                'slug' => Str::slug($categoryName),
                                'description' => 'Categoría importada desde Excel',
                            ]);
                            $importedCategories[] = $categoryName;
                        }
                    }

                    // Generar nombre automáticamente desde descripción o código
                    $description = trim($row[6] ?? '');
                    $sku = trim($row[0] ?? '');
                    $name = !empty($description) ? $description : 'Producto ' . $sku;

                    // Crear producto
                    $product = Product::create([
                        'unique_id' => Product::generateUniqueId(),
                        'name' => $name,
                        'sku' => $sku,
                        'category_id' => $category?->id,
                        'description' => $description,
                        'price' => !empty($row[8]) ? (float) str_replace(',', '', $row[8]) : 0,
                        'cost' => 0,
                        'stock' => !empty($row[9]) ? (int) $row[9] : 0,
                        'active' => true,
                        'attributes' => [
                            'fabricante' => trim($row[2] ?? 'N/A'),
                            'marca' => trim($row[3] ?? 'N/A'),
                            'material' => trim($row[4] ?? 'N/A'),
                            'espesor' => trim($row[5] ?? 'N/A'),
                            'medidas' => trim($row[7] ?? 'N/A'),
                        ],
                    ]);

                    $successCount++;
                    Log::info('Producto creado: ' . $product->name . ' (ID: ' . $product->id . ')');
                } catch (\Exception $e) {
                    $errorCount++;
                    $errors[] = "Fila " . ($index + 1) . ": " . $e->getMessage();
                    Log::error('Error al importar fila ' . $index . ': ' . $e->getMessage());
                }
            }

            Log::info('Importación completada: ' . $successCount . ' éxitos, ' . $errorCount . ' errores');

            // Crear notificación
            $notificationData = [
                'type' => 'import_completed',
                'title' => 'Importación Completada',
                'message' => "Se importaron {$successCount} productos exitosamente.",
                'data' => [
                    'success' => $successCount,
                    'errors' => $errorCount,
                    'categories_created' => count($importedCategories),
                ],
            ];

            if (class_exists('\Spatie\Permission\PermissionServiceProvider')) {
                \App\Models\User::role('admin')->each(function ($user) use ($notificationData) {
                    $user->notifications()->create($notificationData);
                });
            }

            $message = "✅ Importación completada. {$successCount} productos importados exitosamente.";
            if ($errorCount > 0) {
                $message .= " ⚠️ {$errorCount} errores.";
            }
            if (count($importedCategories) > 0) {
                $message .= " 📁 " . count($importedCategories) . " categorías creadas.";
            }

            return redirect()->route('admin.products.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            Log::error('Error general en importación: ' . $e->getMessage());
            return back()->with('error', 'Error al importar: ' . $e->getMessage());
        }
    }
}
