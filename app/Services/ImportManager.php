<?php

namespace App\Services;

use App\Imports\ProductImport;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Log;

class ImportManager
{
    /**
     * Import products from Excel.
     * Uses chunks and transactions for high volume.
     */
    public function importProducts(string $filePath): bool
    {
        try {
            DB::beginTransaction();
            
            Excel::import(new ProductImport, $filePath);
            
            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error importing products: ' . $e->getMessage());
            return false;
        }
    }
}
