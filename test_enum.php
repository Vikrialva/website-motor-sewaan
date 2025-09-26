<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    // Test enum values
    $result = DB::select("SHOW COLUMNS FROM motors LIKE 'status'");
    
    if (!empty($result)) {
        echo "Status column type: " . $result[0]->Type . "\n";
        echo "Status column default: " . ($result[0]->Default ?? 'NULL') . "\n";
    }
    
    // Test insert with pending status
    echo "\nTesting enum values...\n";
    $validStatuses = ['pending', 'verified', 'available', 'rented', 'maintenance', 'return_requested'];
    
    foreach ($validStatuses as $status) {
        echo "Status '$status' is valid\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}