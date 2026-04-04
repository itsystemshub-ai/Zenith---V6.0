<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('warehouse_product', function (Blueprint $blueprint) {
            $blueprint->id();
            $blueprint->unsignedBigInteger('warehouse_id');
            $blueprint->unsignedBigInteger('product_id');
            $blueprint->decimal('stock', 12, 2)->default(0);
            $blueprint->timestamps();

            $blueprint->foreign('warehouse_id')->references('id')->on('warehouses')->onDelete('cascade');
            $blueprint->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            $blueprint->unique(['warehouse_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('warehouse_product');
    }
};
