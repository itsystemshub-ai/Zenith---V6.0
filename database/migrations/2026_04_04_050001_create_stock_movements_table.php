<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $blueprint) {
            $blueprint->id();
            $blueprint->unsignedBigInteger('product_id');
            $blueprint->unsignedBigInteger('warehouse_id');
            $blueprint->unsignedBigInteger('user_id');
            $blueprint->enum('type', ['in', 'out', 'adjustment', 'transfer']);
            $blueprint->decimal('quantity', 12, 2);
            $blueprint->string('concept');
            $blueprint->nullableMorphs('reference'); // For OrderItems, etc.
            $blueprint->decimal('previous_stock', 12, 2)->default(0);
            $blueprint->decimal('current_stock', 12, 2)->default(0);
            $blueprint->timestamps();

            $blueprint->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            $blueprint->foreign('warehouse_id')->references('id')->on('warehouses')->onDelete('cascade');
            $blueprint->foreign('user_id')->references('id')->on('users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
