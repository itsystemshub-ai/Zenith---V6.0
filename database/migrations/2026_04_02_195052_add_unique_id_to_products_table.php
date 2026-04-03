<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Agregar columna unique_id de 16 caracteres (nullable inicialmente)
            $table->string('unique_id', 16)->unique()->nullable()->after('id');

            // Agregar índice para búsquedas más rápidas
            $table->index('unique_id');
        });

        // Generar unique_id para productos existentes
        $products = \App\Models\Product::all();
        foreach ($products as $product) {
            $product->unique_id = $this->generateUniqueId();
            $product->save();
        }

        // Hacer la columna NOT NULL después de poblar
        Schema::table('products', function (Blueprint $table) {
            $table->string('unique_id', 16)->nullable(false)->change();
        });
    }

    /**
     * Generar ID único de 16 dígitos
     */
    private function generateUniqueId(): string
    {
        return sprintf(
            '%04d%s%06d',
            date('Y'), // Año (4 dígitos)
            strtoupper(bin2hex(random_bytes(3))), // 6 caracteres hex aleatorios
            random_int(100000, 999999) // 6 dígitos aleatorios
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['unique_id']);
            $table->dropColumn('unique_id');
        });
    }
};
