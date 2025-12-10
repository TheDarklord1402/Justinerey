<?php
require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Caretaker;

$cts = Caretaker::orderBy('id','asc')->get();
if ($cts->isEmpty()) {
    echo "No caretakers found.\n";
    exit(0);
}
foreach ($cts as $c) {
    echo "id={$c->id} | name={$c->name} | mountain_name={$c->mountain_name} | email={$c->email} | is_approved={$c->is_approved}\n";
}
