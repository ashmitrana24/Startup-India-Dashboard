<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Sector;

$currentYear = (int) date('Y');
$lastYear = $currentYear - 1;

$topSectors = Sector::withSum('startups', 'funding_amount')
    ->get()
    ->map(function ($sector) use ($currentYear, $lastYear) {
        $currentCount = $sector->startups()->where('founded_year', $currentYear)->count();
        $lastCount = $sector->startups()->where('founded_year', $lastYear)->count();
        
        $sector->growth_rate = $lastCount > 0 
            ? round((($currentCount - $lastCount) / $lastCount) * 100, 1) 
            : ($currentCount > 0 ? 100 : 0);
        
        return $sector;
    })
    ->sortByDesc('startups_sum_funding_amount')
    ->take(10)
    ->values();

foreach ($topSectors as $i => $s) {
    echo ($i+1) . ". " . $s->name . " | Funding: " . $s->startups_sum_funding_amount . " | Growth: " . $s->growth_rate . "%\n";
}
