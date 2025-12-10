<?php
require 'vendor/autoload.php';

// Bootstrap Laravel
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Check admin
$admin = \App\Models\Admin::all();
echo "Admins in database: " . count($admin) . "\n";
foreach($admin as $a) {
    echo "- ID: {$a->id}, Email: {$a->email}, Name: {$a->name}\n";
}
