<?php
require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Guide;
use App\Models\GuideApplication;

echo "Cleaning up test guide rows...\n";

$apps = GuideApplication::where('email', 'like', '%@example.test')
    ->orWhere('email', 'like', 'sim-applicant%')
    ->orWhere('full_name', 'Sample Guide Applicant')
    ->get();

$deletedApps = 0;
foreach ($apps as $a) {
    echo "Deleting GuideApplication id={$a->id} email={$a->email} full_name={$a->full_name}\n";
    $a->delete();
    $deletedApps++;
}

$guides = Guide::where('email', 'like', '%@example.test')
    ->orWhere('email', 'like', 'sim-applicant%')
    ->get();

$deletedGuides = 0;
foreach ($guides as $g) {
    echo "Deleting Guide id={$g->id} email={$g->email} name={$g->name}\n";
    $g->delete();
    $deletedGuides++;
}

echo "Deleted $deletedApps guide_application(s) and $deletedGuides guide(s).\n";

// Show remaining guides
$remaining = Guide::orderBy('created_at','desc')->get();
if ($remaining->isEmpty()) {
    echo "No guides remain.\n";
} else {
    echo "Remaining guides:\n";
    foreach ($remaining as $r) {
        echo "id={$r->id} name={$r->name} email={$r->email} caretaker_id={$r->caretaker_id} status={$r->status}\n";
    }
}
