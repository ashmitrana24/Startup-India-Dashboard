<?php

namespace App\Http\Controllers;

use App\Models\Startup;
use App\Models\Sector;
use App\Models\State;
use App\Models\Funding;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function stateWise()
    {
        $sectors = Sector::orderBy('name')->get();
        return view('analytics.state-wise', compact('sectors'));
    }

    public function sectorWise()
    {
        return view('analytics.sector-wise');
    }

    public function funding()
    {
        return view('analytics.funding');
    }

    public function trends()
    {
        return view('analytics.trends');
    }

    public function comparison()
    {
        $states = State::orderBy('name')->get();
        $sectors = Sector::orderBy('name')->get();
        return view('analytics.comparison', compact('states', 'sectors'));
    }

    public function insights()
    {
        // Fastest growing sector
        $fastestSector = Sector::withCount(['startups' => function ($q) {
            $q->where('founded_year', '>=', date('Y') - 2);
        }])->orderByDesc('startups_count')->first();

        // Top performing state
        $topState = State::withCount('startups')
            ->orderByDesc('startups_count')
            ->first();

        // Year with highest funding
        $peakYear = Startup::selectRaw('founded_year, SUM(funding_amount) as total')
            ->groupBy('founded_year')
            ->orderByDesc('total')
            ->first();

        // Average funding
        $avgFunding = Startup::avg('funding_amount');

        // Sector with highest avg funding
        $richestSector = Sector::select('sectors.id', 'sectors.name')
            ->join('startups', 'sectors.id', '=', 'startups.sector_id')
            ->selectRaw('AVG(startups.funding_amount) as avg_funding')
            ->groupBy('sectors.id', 'sectors.name')
            ->orderByDesc('avg_funding')
            ->first();

        // State with highest total funding
        $richestState = State::select('states.id', 'states.name')
            ->join('startups', 'states.id', '=', 'startups.state_id')
            ->selectRaw('SUM(startups.funding_amount) as total_funding')
            ->groupBy('states.id', 'states.name')
            ->orderByDesc('total_funding')
            ->first();

        // Active vs inactive ratio
        $activeCount = Startup::active()->count();
        $totalCount = Startup::count();
        $activeRatio = $totalCount > 0 ? round(($activeCount / $totalCount) * 100, 1) : 0;

        return view('analytics.insights', compact(
            'fastestSector',
            'topState',
            'peakYear',
            'avgFunding',
            'richestSector',
            'richestState',
            'activeRatio'
        ));
    }
}
