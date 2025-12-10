<?php
require 'vendor/autoload.php';

// Bootstrap Laravel
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Check admin password
$admin = \App\Models\Admin::where('email', 'admin@gohike.com')->first();

if($admin) {
    echo "Admin found: {$admin->email}\n";
    echo "Password hash: {$admin->password}\n";
    
    $isValid = \Illuminate\Support\Facades\Hash::check('admin123', $admin->password);
    echo "Password 'admin123' is valid: " . ($isValid ? 'YES' : 'NO') . "\n";
} else {
    echo "Admin not found\n";
}
