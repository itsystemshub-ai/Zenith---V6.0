<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Warehouse;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StockService
{
    /**
     * Add stock to a warehouse
     */
    public function addStock(Product $product, Warehouse $warehouse, float $quantity, string $concept, $reference = null): bool
    {
        return DB::transaction(function () use ($product, $warehouse, $quantity, $concept, $reference) {
            $pivot = $product->warehouses()->where('warehouse_id', $warehouse->id)->first();
            $previousStock = $pivot ? (float) $pivot->pivot->stock : 0.0;
            $newStock = $previousStock + $quantity;

            // Update or create pivot
            $product->warehouses()->syncWithoutDetaching([
                $warehouse->id => ['stock' => $newStock]
            ]);

            // Track movement
            $this->createMovement($product, $warehouse, 'in', $quantity, $concept, $previousStock, $newStock, $reference);

            // Update total product stock
            $product->stock = (float) $product->stock + $quantity;
            $product->save();

            return true;
        });
    }

    /**
     * Remove stock from a warehouse
     */
    public function removeStock(Product $product, Warehouse $warehouse, float $quantity, string $concept, $reference = null): bool
    {
        return DB::transaction(function () use ($product, $warehouse, $quantity, $concept, $reference) {
            $pivot = $product->warehouses()->where('warehouse_id', $warehouse->id)->first();
            $previousStock = $pivot ? (float) $pivot->pivot->stock : 0.0;

            if ($previousStock < $quantity) {
                throw new \Exception("Stock insuficiente en el almacén {$warehouse->name}");
            }

            $newStock = $previousStock - $quantity;

            // Update pivot
            $product->warehouses()->updateExistingPivot($warehouse->id, ['stock' => $newStock]);

            // Track movement
            $this->createMovement($product, $warehouse, 'out', $quantity, $concept, $previousStock, $newStock, $reference);

            // Update total product stock
            $product->stock = (float) $product->stock - $quantity;
            $product->save();

            return true;
        });
    }

    /**
     * Transfer stock between warehouses
     */
    public function transferStock(Product $product, Warehouse $source, Warehouse $destination, float $quantity, string $concept): bool
    {
        return DB::transaction(function () use ($product, $source, $destination, $quantity, $concept) {
            $this->removeStock($product, $source, $quantity, "Transferencia (Origen): {$concept}");
            $this->addStock($product, $destination, $quantity, "Transferencia (Destino): {$concept}");
            return true;
        });
    }

    /**
     * Create a stock movement record
     */
    private function createMovement(Product $product, Warehouse $warehouse, string $type, float $quantity, string $concept, float $previous, float $current, $reference = null): StockMovement
    {
        $movement = new StockMovement([
            'product_id' => $product->id,
            'warehouse_id' => $warehouse->id,
            'user_id' => Auth::id() ?? 1, // Default to admin for now if no auth
            'type' => $type,
            'quantity' => $quantity,
            'concept' => $concept,
            'previous_stock' => $previous,
            'current_stock' => $current,
        ]);

        if ($reference) {
            $movement->reference()->associate($reference);
        }

        $movement->save();
        return $movement;
    }
}
