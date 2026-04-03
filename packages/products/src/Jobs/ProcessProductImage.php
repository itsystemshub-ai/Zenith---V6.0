<?php

namespace RYTDV\Products\Jobs;

use RYTDV\Products\Models\Product;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProcessProductImage implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Product $product,
        public string $imagePath
    )
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info("Procesando imagen para producto: {$this->product->name}");
        
        // Simular procesamiento de imagen
        // En producción, aquí se redimensionaría, optimizaría, etc.
        
        if (Storage::disk('public')->exists($this->imagePath)) {
            // Mover imagen a ubicación final
            $newPath = 'products/' . $this->product->slug . '/' . basename($this->imagePath);
            
            // Storage::disk('public')->move($this->imagePath, $newPath);
            
            // Actualizar producto con la nueva ruta de imagen
            // $this->product->update(['image' => $newPath]);
            
            Log::info("Imagen procesada exitosamente: {$newPath}");
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(?Throwable $exception): void
    {
        Log::error("Error procesando imagen: " . $exception->getMessage());
    }
}
