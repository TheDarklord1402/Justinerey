<?php
require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\GuideApplication;
use App\Models\Caretaker;
use App\Models\Guide;

echo "=== Simulate Guide Application -> Caretaker Accept Flow ===\n";

// 1) Create test application
$caretaker = Caretaker::find(1);
if (!$caretaker) {
    echo "Caretaker id=1 not found. Aborting.\n";
    exit(1);
}

$applicantEmail = 'sim-applicant+' . time() . '@example.test';
$application = GuideApplication::create([
    'full_name' => 'Sim Applicant',
    'email' => $applicantEmail,
    'phone' => '09170000000',
    'experience' => 'Simulated test application',
    'caretaker_id' => $caretaker->id,
    'resume_path' => null,
    'status' => 'pending'
]);

echo "Created application id={$application->id} email={$application->email} status={$application->status}\n";

// 2) List applications for caretaker 1
$apps = GuideApplication::where('caretaker_id', $caretaker->id)->orderBy('created_at','desc')->get();
echo "\nGuide applications for caretaker {$caretaker->id} ({$caretaker->mountain_name}):\n";
foreach ($apps as $a) {
    echo "id={$a->id} full_name={$a->full_name} email={$a->email} status={$a->status}\n";
}

// 3) Log in as caretaker and accept the application via controller method
// Authenticate as caretaker
Auth::guard('caretaker')->login($caretaker);

$controller = new App\Http\Controllers\CaretakerController();

try {
    // Use updateGuideStatus to set status to 'hired' (this method also creates a Guide)
    $controller->updateGuideStatus($application->id, 'hired');
    echo "\nCalled updateGuideStatus(id={$application->id}, status=hired)\n";
} catch (Exception $e) {
    echo "Error calling updateGuideStatus: " . $e->getMessage() . "\n";
}

// 4) Show application and guides
$application->refresh();
echo "\nApplication after accept: id={$application->id} status={$application->status}\n";

$guides = Guide::where('email', $applicantEmail)->get();
echo "\nGuides created matching email {$applicantEmail}:\n";
if ($guides->isEmpty()) {
    echo "(none)\n";
} else {
    foreach ($guides as $g) {
        echo "id={$g->id} name={$g->name} email={$g->email} caretaker_id={$g->caretaker_id} status={$g->status}\n";
    }
}

// Logout caretaker
Auth::guard('caretaker')->logout();

echo "\nDone.\n";
