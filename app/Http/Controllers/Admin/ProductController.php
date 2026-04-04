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
     * Eliminar TODOS los productos (limpiar tabla completa)
     */
    public function truncate()
    {
        $deletedCount = Product::count();

        // Eliminar imágenes del storage antes de borrar la tabla
        $images = Product::pluck('image')->filter()->toArray();
        foreach ($images as $image) {
            Storage::disk('public')->delete($image);
        }

        // Eliminar todos los registros en una sola consulta (instantáneo)
        \Illuminate\Support\Facades\DB::table('products')->truncate();

        return redirect()->route('admin.products.index')
            ->with('success', "✅ Se eliminaron {$deletedCount} productos. La tabla de productos ha sido limpiada completamente.");
    }

    /**
     * Importar productos desde Excel/CSV - TODAS las columnas sin omitir nada
     *
     * Estructura del archivo (13 columnas A-M) - TODAS se importan:
     * A: N°            → $row[0]  → nro_fila
     * B: FOTO          → $row[1]  → foto
     * C: Código        → $row[2]  → codigo
     * D: Categoría     → $row[3]  → categoria
     * E: Fabricante    → $row[4]  → fabricante
     * F: Marca         → $row[5]  → marca
     * G: Material      → $row[6]  → material
     * H: espesor       → $row[7]  → espesor
     * I: Descripción   → $row[8]  → descripcion
     * J: Medidas       → $row[9]  → medidas
     * K: Precio        → $row[10] → precio
     * L: Stock         → $row[11] → stock
     * M: Incorporación → $row[12] → incorporacion
     */
    public function import(Request $request)
    {
        set_time_limit(600);
        ini_set('memory_limit', '1024M');

        if (!$request->hasFile('excel_file') || !$request->file('excel_file')->isValid()) {
            if ($request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
                return response()->json(['error' => 'No se recibió un archivo válido', 'success' => 0]);
            }
            return back()->with('error', 'No se recibió un archivo válido');
        }

        if ($request->input('dry_run') === 'true') {
            return $this->analyzeImportFile($request);
        }

        try {
            $file = $request->file('excel_file');
            $extension = strtolower($file->getClientOriginalExtension());
            $filePath = $file->getRealPath();

            Log::info('Importación iniciada: ' . $file->getClientOriginalName() . ' (' . $extension . ')');

            if (!$filePath) {
                if ($request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
                    return response()->json(['error' => 'Error al leer el archivo', 'success' => 0]);
                }
                return back()->with('error', 'Error al leer el archivo');
            }

            $successCount = 0;
            $errorCount = 0;
            $errors = [];
            $importedCategories = [];

            // Leer archivo según extensión
            if (in_array($extension, ['xlsx', 'xls'])) {
                Log::info('Leyendo archivo Excel con PHPSpreadsheet...');
                $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($filePath);
                $worksheet = $spreadsheet->getActiveSheet();

                $rowIterator = $worksheet->getRowIterator();
                foreach ($rowIterator as $row) {
                    // Saltar header (primera fila)
                    if ($row->getRowIndex() == 1)
                        continue;

                    $rowData = [];
                    $cellIterator = $row->getCellIterator();
                    $cellIterator->setIterateOnlyExistingCells(false);
                    foreach ($cellIterator as $cell) {
                        $rowData[] = $cell->getValue();
                    }

                    // IMPORTAR TODAS LAS COLUMNAS SIN OMITIR NADA
                    $nroFila = trim($rowData[0] ?? '');
                    $foto = trim($rowData[1] ?? '');
                    $codigo = trim($rowData[2] ?? '');
                    $categoria = trim($rowData[3] ?? '');
                    $fabricante = trim($rowData[4] ?? '');
                    $marca = trim($rowData[5] ?? '');
                    $material = trim($rowData[6] ?? '');
                    $espesor = trim($rowData[7] ?? '');
                    $descripcion = trim($rowData[8] ?? '');
                    $medidas = trim($rowData[9] ?? '');
                    $precioRaw = $rowData[10] ?? '';
                    $stockRaw = $rowData[11] ?? '';
                    $incorporacionRaw = $rowData[12] ?? '';

                    // Parsear precio
                    $precio = 0;
                    if (!empty($precioRaw)) {
                        $precioStr = str_replace('$', '', str_replace(',', '', trim($precioRaw)));
                        $precio = (float) $precioStr;
                    }

                    // Parsear stock
                    $stock = !empty($stockRaw) ? (int) $stockRaw : 0;

                    // Parsear fecha de incorporación
                    $incorporacion = null;
                    if (!empty($incorporacionRaw)) {
                        try {
                            $incorporacion = \Carbon\Carbon::parse($incorporacionRaw)->format('Y-m-d');
                        } catch (\Exception $e) {
                            $incorporacion = null;
                        }
                    }

                    try {
                        // Buscar o crear categoría
                        $category = null;
                        if (!empty($categoria)) {
                            $category = Category::where('name', 'LIKE', $categoria)->first();
                            if (!$category) {
                                $category = Category::create([
                                    'name' => $categoria,
                                    'slug' => Str::slug($categoria),
                                    'description' => 'Categoría importada desde Excel',
                                ]);
                                $importedCategories[] = $categoria;
                            }
                        }

                        // Crear producto en tabla productos_excel con TODOS los datos
                        \App\Models\ProductoExcel::create([
                            'nro_fila' => $nroFila ?: null,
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
                        ]);

                        // También crear en tabla products para compatibilidad
                        $name = !empty($descripcion) ? $descripcion : 'Producto ' . ($codigo ?: $nroFila);
                        $uniqueId = \App\Models\Product::generateUniqueId();

                        \App\Models\Product::create([
                            'unique_id' => $uniqueId,
                            'name' => $name,
                            'slug' => Str::slug($name) . '-' . $uniqueId,
                            'sku' => $codigo,
                            'category_id' => $category?->id,
                            'description' => $descripcion,
                            'price' => $precio,
                            'cost' => 0,
                            'stock' => $stock,
                            'active' => true,
                            'attributes' => [
                                'fabricante' => $fabricante ?: 'N/A',
                                'marca' => $marca ?: 'N/A',
                                'material' => $material ?: 'N/A',
                                'espesor' => $espesor ?: 'N/A',
                                'medidas' => $medidas ?: 'N/A',
                            ],
                        ]);

                        $successCount++;
                    } catch (\Exception $e) {
                        $errorCount++;
                        if ($errorCount <= 5) {
                            $errors[] = "Fila {$row->getRowIndex()}: " . $e->getMessage();
                        }
                        Log::error("Error al importar fila {$row->getRowIndex()}: " . $e->getMessage());
                    }
                }

                $spreadsheet->disconnectWorksheets();
                unset($spreadsheet);
            } else {
                Log::info('Leyendo archivo CSV...');
                $handle = fopen($filePath, 'r');
                $lineNumber = 0;

                while (($row = fgetcsv($handle)) !== false) {
                    if ($lineNumber === 0) {
                        $lineNumber++;
                        continue;
                    }

                    // IMPORTAR TODAS LAS COLUMNAS SIN OMITIR NADA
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

                    $precio = 0;
                    if (!empty($precioRaw)) {
                        $precioStr = str_replace('$', '', str_replace(',', '', trim($precioRaw)));
                        $precio = (float) $precioStr;
                    }
                    $stock = !empty($stockRaw) ? (int) $stockRaw : 0;

                    $incorporacion = null;
                    if (!empty($incorporacionRaw)) {
                        try {
                            $incorporacion = \Carbon\Carbon::parse($incorporacionRaw)->format('Y-m-d');
                        } catch (\Exception $e) {
                            $incorporacion = null;
                        }
                    }

                    try {
                        $category = null;
                        if (!empty($categoria)) {
                            $category = Category::where('name', 'LIKE', $categoria)->first();
                            if (!$category) {
                                $category = Category::create([
                                    'name' => $categoria,
                                    'slug' => Str::slug($categoria),
                                    'description' => 'Categoría importada desde Excel',
                                ]);
                                $importedCategories[] = $categoria;
                            }
                        }

                        \App\Models\ProductoExcel::create([
                            'nro_fila' => $nroFila ?: null,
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
                        ]);

                        $name = !empty($descripcion) ? $descripcion : 'Producto ' . ($codigo ?: $nroFila);
                        $uniqueId = \App\Models\Product::generateUniqueId();

                        \App\Models\Product::create([
                            'unique_id' => $uniqueId,
                            'name' => $name,
                            'slug' => Str::slug($name) . '-' . $uniqueId,
                            'sku' => $codigo,
                            'category_id' => $category?->id,
                            'description' => $descripcion,
                            'price' => $precio,
                            'cost' => 0,
                            'stock' => $stock,
                            'active' => true,
                            'attributes' => [
                                'fabricante' => $fabricante ?: 'N/A',
                                'marca' => $marca ?: 'N/A',
                                'material' => $material ?: 'N/A',
                                'espesor' => $espesor ?: 'N/A',
                                'medidas' => $medidas ?: 'N/A',
                            ],
                        ]);

                        $successCount++;
                    } catch (\Exception $e) {
                        $errorCount++;
                        if ($errorCount <= 5) {
                            $errors[] = "Fila {$lineNumber}: " . $e->getMessage();
                        }
                        Log::error("Error al importar fila {$lineNumber}: " . $e->getMessage());
                    }

                    $lineNumber++;
                }
                fclose($handle);
            }

            Log::info('Importación completada: ' . $successCount . ' éxitos, ' . $errorCount . ' errores');

            if ($request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
                return response()->json([
                    'success' => $successCount,
                    'errors' => $errorCount,
                    'categories_created' => count($importedCategories),
                    'message' => $successCount > 0
                        ? "✅ Importación completada. {$successCount} productos importados con TODAS las columnas."
                        : "⚠️ No se pudo importar ningún producto.",
                    'sample_errors' => array_slice($errors, 0, 3),
                ]);
            }

            $message = "✅ Importación completada. {$successCount} productos importados.";
            if ($errorCount > 0)
                $message .= " ⚠️ {$errorCount} errores.";
            if (count($importedCategories) > 0)
                $message .= " 📁 " . count($importedCategories) . " categorías creadas.";

            return redirect()->route('admin.products.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            Log::error('Error general en importación: ' . $e->getMessage());

            if ($request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
                return response()->json(['error' => 'Error al importar: ' . $e->getMessage(), 'success' => 0]);
            }
            return back()->with('error', 'Error al importar: ' . $e->getMessage());
        }
    }

    /**
     * Analizar archivo de importación y retornar cantidad de items (dry run)
     */
    protected function analyzeImportFile(Request $request)
    {
        try {
            $file = $request->file('excel_file');
            $extension = strtolower($file->getClientOriginalExtension());
            $filePath = $file->getRealPath();

            if (!$filePath) {
                return response()->json(['error' => 'Error al leer el archivo']);
            }

            $totalItems = 0;

            if (in_array($extension, ['xlsx', 'xls'])) {
                $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($filePath);
                $worksheet = $spreadsheet->getActiveSheet();

                $rowIterator = $worksheet->getRowIterator();
                foreach ($rowIterator as $row) {
                    if ($row->getRowIndex() == 1)
                        continue;

                    $cellIterator = $row->getCellIterator();
                    $cellIterator->setIterateOnlyExistingCells(false);
                    $hasData = false;
                    foreach ($cellIterator as $cell) {
                        if (!empty(trim($cell->getValue() ?? ''))) {
                            $hasData = true;
                            break;
                        }
                    }
                    if ($hasData)
                        $totalItems++;
                }

                $spreadsheet->disconnectWorksheets();
                unset($spreadsheet);
            } else {
                $handle = fopen($filePath, 'r');
                $lineNumber = 0;

                while (($row = fgetcsv($handle)) !== false) {
                    if ($lineNumber === 0) {
                        $lineNumber++;
                        continue;
                    }
                    $allEmpty = true;
                    foreach ($row as $cell) {
                        if (!empty(trim($cell ?? ''))) {
                            $allEmpty = false;
                            break;
                        }
                    }
                    if (!$allEmpty)
                        $totalItems++;
                    $lineNumber++;
                }
                fclose($handle);
            }

            return response()->json([
                'total_items' => $totalItems,
                'offset' => 2,
                'message' => "Se encontraron {$totalItems} productos para importar."
            ]);

        } catch (\Exception $e) {
            Log::error('Error al analizar archivo: ' . $e->getMessage());
            return response()->json(['error' => 'Error al analizar el archivo: ' . $e->getMessage()]);
        }
    }
}
