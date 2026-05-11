<?php

namespace App\Http\Controllers;

use App\Models\Startup;
use App\Models\Sector;
use App\Models\State;
use App\Models\Funding;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStartups = Startup::count();
        $activeStartups = Startup::active()->count();
        $totalFunding = Startup::sum('funding_amount');

        // Year-wise growth
        $currentYear = date('Y');
        $lastYear = $currentYear - 1;
        $currentYearCount = Startup::where('founded_year', $currentYear)->count();
        $lastYearCount = Startup::where('founded_year', $lastYear)->count();
        $growthPercentage = $lastYearCount > 0
            ? round((($currentYearCount - $lastYearCount) / $lastYearCount) * 100, 1)
            : 0;

        $recentStartups = Startup::with(['sector', 'state'])
            ->latest()
            ->take(10)
            ->get();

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

        $topStates = State::withCount('startups')
            ->orderByDesc('startups_count')
            ->take(5)
            ->get();

        $inactiveStartups = $totalStartups - $activeStartups;

        return view('dashboard', compact(
            'totalStartups',
            'activeStartups',
            'inactiveStartups',
            'totalFunding',
            'growthPercentage',
            'recentStartups',
            'topSectors',
            'topStates'
        ));
    }
}
