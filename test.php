<?php
// Test file to check if PHP and Laravel are working
echo "PHP Version: " . PHP_VERSION . "\n";
echo "Current Directory: " . __DIR__ . "\n";

// Check if Laravel is loaded
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    echo "Composer autoload found\n";
    require_once __DIR__ . '/../vendor/autoload.php';
    echo "Composer autoload loaded\n";
} else {
    echo "Composer autoload not found\n";
}

// Check database connection
try {
    $dbPath = __DIR__ . '/../database/database.sqlite';
    if (file_exists($dbPath)) {
        echo "Database file exists\n";
        $pdo = new PDO('sqlite:' . $dbPath);
        echo "Database connection successful\n";
    } else {
        echo "Database file not found\n";
    }
} catch (Exception $e) {
    echo "Database connection failed: " . $e->getMessage() . "\n";
}

echo "Test completed\n";
?>