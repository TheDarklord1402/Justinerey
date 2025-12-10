<?php
require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\GuideApplication;
use App\Models\Caretaker;
use Illuminate\Support\Facades\Hash;

$apps = GuideApplication::orderBy('created_at', 'desc')->take(25)->get();

if ($apps->isEmpty()) {
    echo "No guide applications found. Creating a test application...\n";

    $caretaker = Caretaker::first();
    if (!$caretaker) {
        echo "No caretaker found, creating a dummy caretaker...\n";
        $caretaker = Caretaker::create([
            'name' => 'Test Caretaker',
            'email' => 'tc@example.test',
            'password' => Hash::make('secret'),
            'mountain_name' => 'Test Mountain',
            'latitude' => '0',
            'longitude' => '0',
            'certificate_path' => '',
            'mountain_image_path' => '',
            'access_code' => 'CODE123',
            'price' => 0,
            'is_approved' => 1,
        ]);
    }

    $app = GuideApplication::create([
        'full_name' => 'Sample Guide Applicant',
        'email' => 'applicant@example.test',
        'phone' => '09170000000',
        'experience' => 'Test experience',
        'caretaker_id' => $caretaker->id,
        'resume_path' => null,
        'status' => 'pending'
    ]);

    echo "Created test application id={$app->id} for caretaker_id={$app->caretaker_id}\n";
} else {
    echo "Found " . $apps->count() . " application(s):\n\n";
    foreach ($apps as $a) {
        echo "id={$a->id} full_name={$a->full_name} email={$a->email} phone={$a->phone} caretaker_id={$a->caretaker_id} status={$a->status} created_at={$a->created_at}\n";
    }
}

echo "Done.\n";
