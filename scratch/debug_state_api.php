<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\State;

$request = new Illuminate\Http\Request([
    'year' => 2024,
    'sector' => 1 // Assuming sector 1 exists
]);

$data = State::query()
    ->withCount(['startups' => function ($query) use ($request) {
        if ($request->filled('year')) {
            $query->where('founded_year', $request->year);
        }
        if ($request->filled('sector')) {
            $query->where('sector_id', $request->sector);
        }
    }])
    ->orderByDesc('startups_count')
    ->orderBy('name')
    ->get();

echo "States Count: " . $data->count() . "\n";
echo "Top State: " . $data->first()->name . " (" . $data->first()->startups_count . ")\n";
echo "Sample State with 0: " . $data->where('startups_count', 0)->first()->name . "\n";
