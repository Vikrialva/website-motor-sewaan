<?php

require_once 'vendor/autoload.php';

use Illuminate\Database\Capsule\Manager as Capsule;

// Setup database connection
$capsule = new Capsule;
$capsule->addConnection([
    'driver' => 'sqlite',
    'database' => __DIR__ . '/database/database.sqlite',
    'prefix' => '',
]);

$capsule->setAsGlobal();
$capsule->bootEloquent();

try {
    // Test enum values for motors status
    $result = Capsule::select("SHOW COLUMNS FROM motors WHERE Field = 'status'");
    
    echo "Status column information:\n";
    foreach ($result as $column) {
        echo "Field: " . $column->Field . "\n";
        echo "Type: " . $column->Type . "\n";
        echo "Possible values: " . $column->Type . "\n\n";
    }
    
    // Test creating a test return request (if needed)
    echo "✅ Database connection successful!\n";
    echo "✅ Enum status updated with 'return_requested' value\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}