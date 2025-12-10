<?php
require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\GuideApplication;
use Illuminate\Support\Facades\DB;

echo "Normalizing guide_applications.status to lowercase...\n";

$rows = GuideApplication::all();
$updated = 0;
foreach ($rows as $r) {
    $norm = strtolower(trim($r->status ?? ''));
    if ($norm !== ($r->status ?? '')) {
        $r->status = $norm;
        $r->save();
        $updated++;
    }
}

echo "Updated statuses for $updated application(s).\n";

// Remove test/sample applications created by earlier test script
$deleted = GuideApplication::where('email', 'like', '%@example.test')->orWhere('full_name', 'Sample Guide Applicant')->delete();

echo "Deleted $deleted test application(s).\n";

echo "Done.\n";
