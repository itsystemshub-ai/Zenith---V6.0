<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SyncManager
{
    private $localDbPath;
    private $supabaseUrl;
    private $supabaseKey;
    private $conflictStrategy;

    public function __construct()
    {
        $this->localDbPath = config('sync.local_db_path');
        $this->supabaseUrl = config('sync.supabase.url');
        $this->supabaseKey = config('sync.supabase.service_key');
        $this->conflictStrategy = config('sync.conflict_strategy', 'timestamp_wins');
    }

    /**
     * Verify if local database directory and file exist
     * Creates them if they don't
     */
    public function ensureLocalDatabase(): array
    {
        $dir = dirname($this->localDbPath);
        $result = ['success' => true, 'created_dir' => false, 'created_db' => false, 'message' => ''];

        // Check/create directory
        if (!is_dir($dir)) {
            if (!mkdir($dir, 0755, true)) {
                return [
                    'success' => false,
                    'message' => 'No se pudo crear el directorio: ' . $dir,
                ];
            }
            $result['created_dir'] = true;
        }

        // Check/create SQLite file
        if (!file_exists($this->localDbPath)) {
            if (!touch($this->localDbPath)) {
                return [
                    'success' => false,
                    'message' => 'No se pudo crear la base de datos local.',
                ];
            }
            $result['created_db'] = true;
            $result['message'] = 'Base de datos local creada en: ' . $this->localDbPath;
        }

        return $result;
    }

    /**
     * Check internet connectivity
     */
    public function isOnline(): bool
    {
        $host = config('sync.ping_host', '8.8.8.8');
        $timeout = config('sync.ping_timeout', 5);

        // Try multiple connectivity checks
        $checks = [
            ['type' => 'dns', 'target' => $host],
            ['type' => 'http', 'target' => 'https://www.google.com/generate_204'],
            ['type' => 'http', 'target' => $this->supabaseUrl . '/rest/v1/'],
        ];

        foreach ($checks as $check) {
            if ($this->performCheck($check, $timeout)) {
                return true;
            }
        }

        return false;
    }

    private function performCheck(array $check, int $timeout): bool
    {
        switch ($check['type']) {
            case 'dns':
                return @gethostbyname($check['target']) !== $check['target'];

            case 'http':
                $context = stream_context_create([
                    'http' => [
                        'timeout' => $timeout,
                        'ignore_errors' => true,
                    ],
                ]);
                $result = @file_get_contents($check['target'], false, $context);
                return $result !== false;

            default:
                return false;
        }
    }

    /**
     * Get sync status for a table
     */
    public function getSyncStatus(string $table): array
    {
        try {
            $local = DB::connection('sqlite_local')->table($table)->count();
            $pending = DB::connection('sqlite_local')->table($table)->where('sync_status', 'pending')->count();
            $synced = DB::connection('sqlite_local')->table($table)->where('sync_status', 'synced')->count();

            return [
                'table' => $table,
                'local_records' => $local,
                'pending_sync' => $pending,
                'synced' => $synced,
                'last_sync' => $this->getLastSyncTime($table),
            ];
        } catch (\Exception $e) {
            return [
                'table' => $table,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Execute bidirectional sync for a table
     */
    public function syncTable(string $table): array
    {
        if (!$this->isOnline()) {
            return [
                'success' => false,
                'message' => 'Sin conexión a internet. Los datos se sincronizarán automáticamente al reconectar.',
                'status' => 'offline',
            ];
        }

        try {
            $results = [
                'uploaded' => 0,
                'downloaded' => 0,
                'conflicts' => 0,
                'errors' => [],
            ];

            // Step 1: Upload local pending changes to Supabase
            $results['uploaded'] = $this->uploadPendingChanges($table);

            // Step 2: Download new/updated records from Supabase
            $results['downloaded'] = $this->downloadServerChanges($table);

            // Step 3: Resolve conflicts
            $results['conflicts'] = $this->resolveConflicts($table);

            return [
                'success' => true,
                'message' => "Sincronización completada: {$results['uploaded']} subidos, {$results['downloaded']} descargados, {$results['conflicts']} conflictos",
                'data' => $results,
            ];

        } catch (\Exception $e) {
            Log::error("Sync error for {$table}: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error en sincronización: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Upload pending local changes to Supabase
     */
    private function uploadPendingChanges(string $table): int
    {
        $pending = DB::connection('sqlite_local')
            ->table($table)
            ->where('sync_status', 'pending')
            ->get();

        $uploaded = 0;

        foreach ($pending as $record) {
            try {
                $payload = (array) $record;
                unset($payload['id']); // Supabase generates UUID

                $response = $this->supabaseRequest('POST', "/rest/v1/{$table}", $payload);

                if ($response['success']) {
                    DB::connection('sqlite_local')
                        ->table($table)
                        ->where('id', $record->id)
                        ->update([
                            'sync_status' => 'synced',
                            'last_synced_at' => now(),
                        ]);
                    $uploaded++;
                }
            } catch (\Exception $e) {
                Log::error("Upload failed for {$table}: " . $e->getMessage());
            }
        }

        return $uploaded;
    }

    /**
     * Download new/updated records from Supabase
     */
    private function downloadServerChanges(string $table): int
    {
        $lastSync = $this->getLastSyncTime($table);

        $response = $this->supabaseRequest('GET', "/rest/v1/{$table}?updated_at=gte.{$lastSync}");

        if (!$response['success'] || empty($response['data'])) {
            return 0;
        }

        $downloaded = 0;

        foreach ($response['data'] as $serverRecord) {
            $exists = DB::connection('sqlite_local')
                ->table($table)
                ->where('uuid', $serverRecord['id'])
                ->first();

            if (!$exists) {
                // New record from server
                DB::connection('sqlite_local')->table($table)->insert([
                    'uuid' => $serverRecord['id'],
                    ...$this->prepareServerRecord($serverRecord),
                    'sync_status' => 'synced',
                    'last_synced_at' => now(),
                ]);
                $downloaded++;
            }
        }

        return $downloaded;
    }

    /**
     * Resolve conflicts between local and server records
     */
    private function resolveConflicts(string $table): int
    {
        $conflicts = DB::connection('sqlite_local')
            ->table($table)
            ->where('sync_status', 'conflict')
            ->get();

        $resolved = 0;

        foreach ($conflicts as $conflict) {
            switch ($this->conflictStrategy) {
                case 'local_wins':
                    // Keep local version, upload to server
                    $this->uploadSingleRecord($table, $conflict);
                    break;

                case 'server_wins':
                    // Overwrite local with server version
                    $this->downloadSingleRecord($table, $conflict->uuid);
                    break;

                case 'timestamp_wins':
                default:
                    // Compare updated_at timestamps
                    $serverRecord = $this->getServerRecord($table, $conflict->uuid);
                    if ($serverRecord && strtotime($serverRecord['updated_at']) > strtotime($conflict->updated_at)) {
                        $this->downloadSingleRecord($table, $conflict->uuid);
                    } else {
                        $this->uploadSingleRecord($table, $conflict);
                    }
                    break;
            }

            $resolved++;
        }

        return $resolved;
    }

    /**
     * Sync all configured tables
     */
    public function syncAll(): array
    {
        $tables = config('sync.sync_tables', []);
        $results = [];

        foreach ($tables as $table) {
            $results[$table] = $this->syncTable($table);
        }

        return $results;
    }

    /**
     * Get last sync time for a table
     */
    private function getLastSyncTime(string $table): string
    {
        try {
            $last = DB::connection('sqlite_local')
                ->table($table)
                ->where('sync_status', 'synced')
                ->orderByDesc('last_synced_at')
                ->value('last_synced_at');

            return $last ?: '1970-01-01T00:00:00Z';
        } catch (\Exception $e) {
            return '1970-01-01T00:00:00Z';
        }
    }

    /**
     * Make HTTP request to Supabase
     */
    private function supabaseRequest(string $method, string $endpoint, array $payload = []): array
    {
        $url = rtrim($this->supabaseUrl, '/') . $endpoint;

        $context = stream_context_create([
            'http' => [
                'method' => $method,
                'header' => [
                    'Content-Type: application/json',
                    'Authorization: Bearer ' . $this->supabaseKey,
                    'apikey: ' . $this->supabaseKey,
                ],
                'content' => $method !== 'GET' ? json_encode($payload) : null,
                'timeout' => 30,
            ],
        ]);

        $response = @file_get_contents($url, false, $context);

        if ($response === false) {
            return ['success' => false, 'error' => 'Connection failed'];
        }

        return ['success' => true, 'data' => json_decode($response, true)];
    }

    /**
     * Prepare server record for local insertion
     */
    private function prepareServerRecord(array $record): array
    {
        $local = [];
        $exclude = ['id', 'created_at', 'updated_at'];

        foreach ($record as $key => $value) {
            if (!in_array($key, $exclude)) {
                $local[$key] = $value;
            }
        }

        return $local;
    }

    /**
     * Upload single record to Supabase
     */
    private function uploadSingleRecord(string $table, object $record): bool
    {
        $payload = (array) $record;
        unset($payload['id']);

        $response = $this->supabaseRequest('POST', "/rest/v1/{$table}", $payload);

        if ($response['success']) {
            DB::connection('sqlite_local')
                ->table($table)
                ->where('id', $record->id)
                ->update([
                    'sync_status' => 'synced',
                    'last_synced_at' => now(),
                ]);
            return true;
        }

        return false;
    }

    /**
     * Download single record from Supabase
     */
    private function downloadSingleRecord(string $table, string $uuid): bool
    {
        $response = $this->supabaseRequest('GET', "/rest/v1/{$table}?id=eq.{$uuid}");

        if ($response['success'] && !empty($response['data'])) {
            DB::connection('sqlite_local')
                ->table($table)
                ->where('uuid', $uuid)
                ->update([
                    ...$this->prepareServerRecord($response['data'][0]),
                    'sync_status' => 'synced',
                    'last_synced_at' => now(),
                ]);
            return true;
        }

        return false;
    }

    /**
     * Get server record by UUID
     */
    private function getServerRecord(string $table, string $uuid): ?array
    {
        $response = $this->supabaseRequest('GET', "/rest/v1/{$table}?id=eq.{$uuid}");

        if ($response['success'] && !empty($response['data'])) {
            return $response['data'][0];
        }

        return null;
    }

    /**
     * Generate UUID for new records
     */
    public static function generateUUID(): string
    {
        return (string) Str::uuid();
    }

    /**
     * Get database health report
     */
    public function getHealthReport(): array
    {
        return [
            'local_db' => [
                'path' => $this->localDbPath,
                'exists' => file_exists($this->localDbPath),
                'size' => file_exists($this->localDbPath) ? round(filesize($this->localDbPath) / 1024, 2) . ' KB' : 'N/A',
            ],
            'connectivity' => [
                'online' => $this->isOnline(),
                'supabase_url' => $this->supabaseUrl ?: 'No configurado',
            ],
            'sync_status' => [
                'strategy' => $this->conflictStrategy,
                'interval' => config('sync.sync_interval') . 's',
            ],
        ];
    }
}
