<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Crear tabla completa con TODAS las columnas del Excel
        Schema::create('productos_excel', function (Blueprint $table) {
            $table->id();
            $table->integer('nro_fila')->nullable()->comment('Columna A: Número de fila del Excel');
            $table->string('foto')->nullable()->comment('Columna B: Foto del producto');
            $table->string('codigo')->nullable()->comment('Columna C: Código/SKU');
            $table->string('categoria')->nullable()->comment('Columna D: Categoría');
            $table->string('fabricante')->nullable()->comment('Columna E: Fabricante');
            $table->string('marca')->nullable()->comment('Columna F: Marca');
            $table->string('material')->nullable()->comment('Columna G: Material');
            $table->string('espesor')->nullable()->comment('Columna H: Espesor');
            $table->text('descripcion')->nullable()->comment('Columna I: Descripción');
            $table->string('medidas')->nullable()->comment('Columna J: Medidas');
            $table->decimal('precio', 12, 2)->nullable()->comment('Columna K: Precio');
            $table->integer('stock')->default(0)->comment('Columna L: Stock');
            $table->date('incorporacion')->nullable()->comment('Columna M: Fecha de incorporación');
            $table->timestamps();

            $table->index('codigo');
            $table->index('categoria');
            $table->index('marca');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productos_excel');
    }
};
