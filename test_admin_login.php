<?php
require 'vendor/autoload.php';

// Bootstrap Laravel
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Test admin login
$email = 'admin@gohike.com';
$password = 'admin123';

$creds = ['email' => $email, 'password' => $password];

echo "Testing login with credentials:\n";
echo "Email: {$email}\n";
echo "Password: {$password}\n\n";

// Try to authenticate
$result = \Illuminate\Support\Facades\Auth::guard('admin')->attempt($creds);
echo "Login attempt result: " . ($result ? 'SUCCESS' : 'FAILED') . "\n";

if(!$result) {
    // Debug: Check if user exists
    $admin = \App\Models\Admin::where('email', $email)->first();
    if($admin) {
        echo "Admin exists: YES\n";
        echo "Password check: " . (\Illuminate\Support\Facades\Hash::check($password, $admin->password) ? 'PASS' : 'FAIL') . "\n";
    } else {
        echo "Admin exists: NO\n";
    }
}
