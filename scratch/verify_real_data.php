<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Startup;

$topStartups = Startup::orderByDesc('funding_amount')->take(10)->get();

foreach ($topStartups as $s) {
    echo "{$s->name} | Sector: {$s->sector->name} | Funding: ₹" . ($s->funding_amount / 10000000) . "Cr\n";
}
