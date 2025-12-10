<?php
require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\GuideApplication;

$apps = GuideApplication::orderBy('created_at', 'desc')->get();

if ($apps->isEmpty()) {
    echo "No guide applications found.\n";
    exit(0);
}

foreach ($apps as $a) {
    echo "id={$a->id} | full_name={$a->full_name} | email={$a->email} | phone={$a->phone} | caretaker_id={$a->caretaker_id} | status={$a->status} | created_at={$a->created_at}\n";
}
