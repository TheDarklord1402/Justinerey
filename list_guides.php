<?php
require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Guide;

$guides = Guide::orderBy('created_at', 'desc')->get();

if ($guides->isEmpty()) {
    echo "No guides found.\n";
    exit(0);
}

foreach ($guides as $g) {
    echo "id={$g->id} | name={$g->name} | email={$g->email} | phone={$g->phone} | caretaker_id={$g->caretaker_id} | status={$g->status} | created_at={$g->created_at}\n";
}
