<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Startup;
use App\Models\State;

$gujarat = State::where('name', 'Gujarat')->first();
if ($gujarat) {
    $count = Startup::where('state_id', $gujarat->id)->count();
    echo "Gujarat Startups Count: {$count}\n";
    $startups = Startup::where('state_id', $gujarat->id)->get();
    foreach ($startups as $s) {
        echo "- {$s->name}\n";
    }
} else {
    echo "Gujarat not found!\n";
}
