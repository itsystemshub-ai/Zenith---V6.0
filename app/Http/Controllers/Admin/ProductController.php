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
     * Importar productos desde Excel/CSV
     *
     * El archivo de importación debe coincidir con la estructura de tu archivo Excel:
     *
     * Columnas del archivo (13 columnas):
     * 0.  N° (índice/fila)        → ignorado
     * 1.  FOTO                    → ignorado
     * 2.  Código (SKU)            → $row[2]
     * 3.  Categoría               → $row[3]
     * 4.  Fabricante              → $row[4]
     * 5.  Marca                   → $row[5]
     * 6.  Material                → $row[6]
     * 7.  Espesor                 → $row[7]
     * 8.  Descripción             → $row[8]
     * 9.  Medidas                 → $row[9]
     * 10. Precio                  → $row[10]
     * 11. Stock                   → $row[11]
     *
     * El NOMBRE se genera automáticamente desde la Descripción o Código
     */
    public function import(Request $request)
    {
        // Incrementar límites para archivos grandes
        set_time_limit(600); // 10 minutos máximo
        ini_set('memory_limit', '1024M');

        // Validate file
        if (!$request->hasFile('excel_file') || !$request->file('excel_file')->isValid()) {
            if ($request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
                return response()->json([
                    'error' => 'No se recibió un archivo válido',
                    'success' => 0,
                    'errors' => 0
                ]);
            }
            return back()->with('error', 'No se recibió un archivo válido');
        }

        // Modo dry_run: solo contar items sin procesar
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

            // Detectar offset leyendo solo el header
            $firstRow = null;
            $totalRowCount = 0;
            $hasOffset = false;
            $offset = 0;

            // Leer archivo según extensión
            if (in_array($extension, ['xlsx', 'xls'])) {
                Log::info('Leyendo archivo Excel con PHPSpreadsheet...');
                $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($filePath);
                $worksheet = $spreadsheet->getActiveSheet();
                $highestRow = $worksheet->getHighestRow();

                $rowIterator = $worksheet->getRowIterator();
                foreach ($rowIterator as $row) {
                    $rowData = [];
                    $cellIterator = $row->getCellIterator();
                    $cellIterator->setIterateOnlyExistingCells(false);
                    foreach ($cellIterator as $cell) {
                        $rowData[] = $cell->getValue();
                    }

                    if ($row->getRowIndex() == 1) {
                        $firstRow = $rowData;
                        // Detectar offset
                        foreach ($firstRow as $header) {
                            if (in_array(strtoupper(trim($header ?? '')), ['N°', 'N', '#', 'NO', 'FOTO'])) {
                                $hasOffset = true;
                                break;
                            }
                        }
                        $offset = $hasOffset ? 2 : 0;
                    } else {
                        // Procesar fila directamente sin guardarla en array
                        $this->processImportRow($rowData, $row->getRowIndex(), $hasOffset, $successCount, $errorCount, $errors, $importedCategories);
                    }
                    $totalRowCount++;
                }

                $spreadsheet->disconnectWorksheets();
                unset($spreadsheet);
                Log::info("Excel procesado: {$totalRowCount} filas");
            } else {
                Log::info('Leyendo archivo CSV...');
                $handle = fopen($filePath, 'r');
                $lineNumber = 0;

                while (($row = fgetcsv($handle)) !== false) {
                    if ($lineNumber === 0) {
                        $firstRow = $row;
                        foreach ($firstRow as $header) {
                            if (in_array(strtoupper(trim($header ?? '')), ['N°', 'N', '#', 'NO', 'FOTO'])) {
                                $hasOffset = true;
                                break;
                            }
                        }
                        $offset = $hasOffset ? 2 : 0;
                    } else {
                        $this->processImportRow($row, $lineNumber + 1, $hasOffset, $successCount, $errorCount, $errors, $importedCategories);
                    }
                    $lineNumber++;
                    $totalRowCount++;
                }
                fclose($handle);
                Log::info("CSV procesado: {$totalRowCount} filas");
            }

            if ($totalRowCount <= 1) {
                if ($request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
                    return response()->json(['error' => 'El archivo está vacío o solo tiene encabezados', 'success' => 0]);
                }
                return back()->with('error', 'El archivo está vacío o solo tiene encabezados');
            }

            // Log header info
            if ($firstRow) {
                Log::info('Header del archivo: ' . json_encode(array_slice($firstRow, 0, min(13, count($firstRow)))));
            }
            Log::info("Offset detectado: {$offset} (hasOffset: " . ($hasOffset ? 'si' : 'no') . ")");
            Log::info('Procesando ' . ($totalRowCount - 1) . ' filas de datos...');

            Log::info('Importación completada: ' . $successCount . ' éxitos, ' . $errorCount . ' errores');

            // Respuesta JSON para AJAX
            if ($request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
                return response()->json([
                    'success' => $successCount,
                    'errors' => $errorCount,
                    'categories_created' => count($importedCategories),
                    'message' => $successCount > 0
                        ? "✅ Importación completada. {$successCount} productos importados."
                        : "⚠️ No se pudo importar ningún producto. Revisa el formato del archivo.",
                    'sample_errors' => array_slice($errors, 0, 3),
                ]);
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

            if ($request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
                return response()->json(['error' => 'Error al importar: ' . $e->getMessage(), 'success' => 0]);
            }
            return back()->with('error', 'Error al importar: ' . $e->getMessage());
        }
    }

    /**
     * Procesar una fila de importación individualmente (streaming)
     */
    protected function processImportRow($row, $rowIndex, $hasOffset, &$successCount, &$errorCount, &$errors, &$importedCategories)
    {
        $offset = $hasOffset ? 2 : 0;

        // Validar si TODA la fila está vacía
        $allEmpty = true;
        foreach ($row as $cell) {
            if (!empty(trim($cell ?? ''))) {
                $allEmpty = false;
                break;
            }
        }

        if ($allEmpty) {
            return;
        }

        // Mapear columnas con offset
        $codigo = trim($row[$offset] ?? '');
        $categoria = trim($row[$offset + 1] ?? '');
        $fabricante = trim($row[$offset + 2] ?? '');
        $marca = trim($row[$offset + 3] ?? '');
        $material = trim($row[$offset + 4] ?? '');
        $espesor = trim($row[$offset + 5] ?? '');
        $descripcion = trim($row[$offset + 6] ?? '');
        $medidas = trim($row[$offset + 7] ?? '');
        $precioRaw = $row[$offset + 8] ?? '';
        $stockRaw = $row[$offset + 9] ?? '';

        // Validar CÓDIGO requerido
        if (empty($codigo)) {
            $errorCount++;
            if ($errorCount <= 5) {
                Log::warning("Fila {$rowIndex}: Código vacío");
            }
            return;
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

            // Generar nombre automáticamente desde descripción o código
            $name = !empty($descripcion) ? $descripcion : 'Producto ' . $codigo;
            $uniqueId = Product::generateUniqueId();

            // Parsear precio y stock
            $precio = 0;
            if (!empty($precioRaw)) {
                $precioStr = str_replace('$', '', str_replace(',', '', trim($precioRaw)));
                $precio = (float) $precioStr;
            }
            $stock = !empty($stockRaw) ? (int) $stockRaw : 0;

            // Crear producto
            Product::create([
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
                $errors[] = "Fila {$rowIndex}: " . $e->getMessage();
            }
            Log::error("Error al importar fila {$rowIndex}: " . $e->getMessage());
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
            $hasOffset = false;

            // Leer archivo según extensión
            if (in_array($extension, ['xlsx', 'xls'])) {
                $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($filePath);
                $worksheet = $spreadsheet->getActiveSheet();

                $rowIterator = $worksheet->getRowIterator();
                foreach ($rowIterator as $row) {
                    if ($row->getRowIndex() == 1) {
                        // Detectar offset en header
                        $cellIterator = $row->getCellIterator();
                        $cellIterator->setIterateOnlyExistingCells(false);
                        foreach ($cellIterator as $cell) {
                            if (in_array(strtoupper(trim($cell->getValue() ?? '')), ['N°', 'N', '#', 'NO', 'FOTO'])) {
                                $hasOffset = true;
                                break;
                            }
                        }
                    } else {
                        // Contar filas no vacías
                        $cellIterator = $row->getCellIterator();
                        $cellIterator->setIterateOnlyExistingCells(false);
                        $hasData = false;
                        foreach ($cellIterator as $cell) {
                            if (!empty(trim($cell->getValue() ?? ''))) {
                                $hasData = true;
                                break;
                            }
                        }
                        if ($hasData) {
                            $totalItems++;
                        }
                    }
                }

                $spreadsheet->disconnectWorksheets();
                unset($spreadsheet);
            } else {
                $handle = fopen($filePath, 'r');
                $lineNumber = 0;

                while (($row = fgetcsv($handle)) !== false) {
                    if ($lineNumber === 0) {
                        foreach ($row as $header) {
                            if (in_array(strtoupper(trim($header ?? '')), ['N°', 'N', '#', 'NO', 'FOTO'])) {
                                $hasOffset = true;
                                break;
                            }
                        }
                    } else {
                        $allEmpty = true;
                        foreach ($row as $cell) {
                            if (!empty(trim($cell ?? ''))) {
                                $allEmpty = false;
                                break;
                            }
                        }
                        if (!$allEmpty) {
                            $totalItems++;
                        }
                    }
                    $lineNumber++;
                }
                fclose($handle);
            }

            return response()->json([
                'total_items' => $totalItems,
                'offset_detected' => $hasOffset ? 2 : 0,
                'message' => "Se encontraron {$totalItems} productos para importar."
            ]);

        } catch (\Exception $e) {
            Log::error('Error al analizar archivo: ' . $e->getMessage());
            return response()->json(['error' => 'Error al analizar el archivo: ' . $e->getMessage()]);
        }
    }
}
