<?php
require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

// Ensure there's at least one guide
$guide = App\Models\Guide::first();
if (!$guide) {
    echo "No guide found — creating a test guide...\n";
    $caretaker = App\Models\Caretaker::first();
    if (!$caretaker) {
        // create a dummy caretaker to associate
        $caretaker = App\Models\Caretaker::create([
            'name' => 'Test Caretaker',
            'email' => 'caretaker@example.test',
            'password' => Hash::make('caretakerpass'),
            'mountain_name' => 'Test Mountain',
            'latitude' => '0',
            'longitude' => '0',
            'certificate_path' => '',
            'mountain_image_path' => '',
            'access_code' => 'ABC123',
            'price' => 0,
            'is_approved' => 1,
        ]);
    }

    $guide = App\Models\Guide::create([
        'caretaker_id' => $caretaker->id,
        'name' => 'Test Guide',
        'phone' => '09171234567',
        'email' => 'guide@example.test',
        'password' => Hash::make('guidepass'),
        'status' => 'active',
    ]);
    echo "Created guide id={$guide->id}, email={$guide->email}\n";
} else {
    echo "Found existing guide id={$guide->id}, email={$guide->email}\n";
}

// Log in as guide via guard
Auth::guard('guide')->login($guide);

// Prepare request data to update
$data = [
    'name' => 'Updated Guide Name',
    'email' => $guide->email, // keep same email to avoid unique conflict
    'phone' => '09998887777',
    'password' => 'newguidepass',
    'password_confirmation' => 'newguidepass',
    'caretaker_id' => $guide->caretaker_id,
];

$request = Request::create('/guide/profile', 'PATCH', $data);

// Call controller
$controller = new App\Http\Controllers\GuideController();
$response = $controller->updateProfile($request);

// Reload guide
$guide->refresh();

echo "After update: name={$guide->name}, phone={$guide->phone}, email={$guide->email}\n";
$check = Hash::check('newguidepass', $guide->password) ? 'YES' : 'NO';
echo "Password updated and verifies: {$check}\n";

echo "Controller response type: " . get_class($response) . "\n";

// Clean up: logout
Auth::guard('guide')->logout();

echo "Done.\n";
