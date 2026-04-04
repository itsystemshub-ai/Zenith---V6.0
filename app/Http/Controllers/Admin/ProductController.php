<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Bus;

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
        ini_set('memory_limit', '2048M');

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
            $importId = Str::uuid()->toString();

            Log::info('Importación iniciada: ' . $file->getClientOriginalName() . ' (' . $extension . ') - Import ID: ' . $importId);

            if (!$filePath) {
                if ($request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
                    return response()->json(['error' => 'Error al leer el archivo', 'success' => 0]);
                }
                return back()->with('error', 'Error al leer el archivo');
            }

            // Leer todas las filas del archivo
            $allRows = [];

            if (in_array($extension, ['xlsx', 'xls'])) {
                Log::info('Leyendo archivo Excel con PHPSpreadsheet...');
                $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($filePath);
                $worksheet = $spreadsheet->getActiveSheet();

                $rowIterator = $worksheet->getRowIterator();
                $isFirstRow = true;

                foreach ($rowIterator as $row) {
                    if ($isFirstRow) {
                        $isFirstRow = false;
                        continue; // Saltar header
                    }

                    $rowData = [];
                    $cellIterator = $row->getCellIterator();
                    $cellIterator->setIterateOnlyExistingCells(false);
                    foreach ($cellIterator as $cell) {
                        $rowData[] = $cell->getValue();
                    }
                    $allRows[] = $rowData;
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
                        continue; // Saltar header
                    }
                    $allRows[] = $row;
                    $lineNumber++;
                }
                fclose($handle);
            }

            $totalRows = count($allRows);
            Log::info("Total de filas a procesar: {$totalRows}");

            // Dividir en batches de 50 filas
            $batchSize = 50;
            $batches = array_chunk($allRows, $batchSize);
            $totalBatches = count($batches);

            // Inicializar progreso en cache
            cache()->put("import_progress_{$importId}", [
                'total' => $totalRows,
                'processed' => 0,
                'success' => 0,
                'errors' => 0,
                'batches_total' => $totalBatches,
                'batches_completed' => 0,
                'status' => 'processing',
                'error_details' => [],
            ], 3600);

            // Dispatch de batches al queue
            $batch = Bus::batch([])->name("Importación de productos - {$importId}")->dispatch();

            foreach ($batches as $index => $batchRows) {
                $batch->add(new \App\Jobs\ImportProductBatch($batchRows, $importId));
            }

            // Store import ID para polling
            cache()->put("import_id_{$importId}", [
                'batch_id' => $batch->id,
                'total_rows' => $totalRows,
                'started_at' => now(),
            ], 3600);

            Log::info("Importación encolada con {$totalBatches} batches");

            if ($request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
                return response()->json([
                    'success' => 1,
                    'import_id' => $importId,
                    'total_rows' => $totalRows,
                    'total_batches' => $totalBatches,
                    'message' => "✅ Importación iniciada. Procesando {$totalRows} productos en {$totalBatches} lotes.",
                ]);
            }

            return redirect()->route('admin.products.index')
                ->with('success', "✅ Importación iniciada. Procesando {$totalRows} productos.");

        } catch (\Exception $e) {
            Log::error('Error general en importación: ' . $e->getMessage());

            if ($request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
                return response()->json(['error' => 'Error al importar: ' . $e->getMessage(), 'success' => 0]);
            }
            return back()->with('error', 'Error al importar: ' . $e->getMessage());
        }
    }

    /**
     * Obtener progreso de importación
     */
    public function importProgress(Request $request)
    {
        $importId = $request->input('import_id');

        if (!$importId) {
            return response()->json(['error' => 'Import ID requerido'], 400);
        }

        $progress = cache()->get("import_progress_{$importId}");

        if (!$progress) {
            return response()->json(['error' => 'Progreso no encontrado'], 404);
        }

        return response()->json($progress);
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
