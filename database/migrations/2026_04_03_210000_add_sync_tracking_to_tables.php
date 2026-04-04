<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        $tables = ['productos_excel', 'products', 'categories', 'orders', 'order_items', 'users'];

        foreach ($tables as $tableName) {
            try {
                Schema::table($tableName, function (Blueprint $table) {
                    if (!Schema::hasColumn($table->getTable(), 'uuid')) {
                        $table->uuid('uuid')->nullable()->after('id');
                        $table->index('uuid');
                    }
                    if (!Schema::hasColumn($table->getTable(), 'sync_status')) {
                        $table->string('sync_status', 20)->default('synced')->after('updated_at');
                        $table->index('sync_status');
                    }
                    if (!Schema::hasColumn($table->getTable(), 'last_synced_at')) {
                        $table->timestamp('last_synced_at')->nullable()->after('sync_status');
                    }
                    if (!Schema::hasColumn($table->getTable(), 'is_dirty')) {
                        $table->boolean('is_dirty')->default(false)->after('sync_status');
                    }
                    if (!Schema::hasColumn($table->getTable(), 'is_deleted')) {
                        $table->boolean('is_deleted')->default(false)->after('is_dirty');
                    }
                });
            } catch (\Exception $e) {
                // Table may not exist, skip
            }
        }

        Schema::dropIfExists('sync_logs');
        Schema::create('sync_logs', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid');
            $table->string('table_name');
            $table->string('action');
            $table->text('message')->nullable();
            $table->json('data')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::dropIfExists('sync_config');
        Schema::create('sync_config', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        DB::table('sync_config')->insert([
            ['key' => 'last_full_sync', 'value' => null, 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'sync_enabled', 'value' => '1', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'conflict_strategy', 'value' => 'timestamp_wins', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('sync_logs');
        Schema::dropIfExists('sync_config');
    }
};
