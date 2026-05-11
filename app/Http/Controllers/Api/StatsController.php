<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Startup;
use App\Models\Sector;
use App\Models\State;
use App\Models\Funding;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatsController extends Controller
{
    public function overview()
    {
        $totalStartups = Startup::count();
        $activeStartups = Startup::active()->count();
        $totalFunding = Startup::sum('funding_amount');

        $currentYear = (int) date('Y');
        $lastYear = $currentYear - 1;
        $currentYearCount = Startup::where('founded_year', $currentYear)->count();
        $lastYearCount = Startup::where('founded_year', $lastYear)->count();
        $growthPercentage = $lastYearCount > 0
            ? round((($currentYearCount - $lastYearCount) / $lastYearCount) * 100, 1)
            : ($currentYearCount > 0 ? 100 : 0);

        return response()->json([
            'total_startups' => $totalStartups,
            'active_startups' => $activeStartups,
            'total_funding' => $totalFunding,
            'growth_percentage' => $growthPercentage,
        ]);
    }

    public function stateWise(Request $request)
    {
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

        return response()->json($data);
    }

    public function sectorWise(Request $request)
    {
        $query = Sector::select('sectors.id', 'sectors.name')
            ->join('startups', 'sectors.id', '=', 'startups.sector_id');

        if ($request->filled('year')) {
            $query->where('startups.founded_year', $request->year);
        }

        $data = $query->selectRaw('COUNT(startups.id) as count, SUM(startups.funding_amount) as total_funding')
            ->groupBy('sectors.id', 'sectors.name')
            ->orderByDesc('count')
            ->get();

        return response()->json($data);
    }

    public function fundingTimeline()
    {
        $data = Startup::selectRaw('founded_year as year, SUM(funding_amount) as total, COUNT(*) as count, AVG(funding_amount) as average')
            ->groupBy('founded_year')
            ->orderBy('founded_year')
            ->get();

        return response()->json($data);
    }

    public function topFunded(Request $request)
    {
        $limit = $request->get('limit', 20);

        $data = Startup::with(['sector', 'state'])
            ->orderByDesc('funding_amount')
            ->take($limit)
            ->get()
            ->map(fn($s) => [
                'id' => $s->id,
                'name' => $s->name,
                'sector' => $s->sector->name,
                'state' => $s->state->name,
                'funding_amount' => $s->funding_amount,
                'founded_year' => $s->founded_year,
                'status' => $s->status,
            ]);

        return response()->json($data);
    }

    public function timeTrends()
    {
        $yearWise = Startup::selectRaw('founded_year as year, COUNT(*) as count')
            ->groupBy('founded_year')
            ->orderBy('founded_year')
            ->get();

        $monthWise = Funding::selectRaw("strftime('%Y-%m', date) as month, SUM(amount) as total, COUNT(*) as count")
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return response()->json([
            'year_wise' => $yearWise,
            'month_wise' => $monthWise,
        ]);
    }

    public function comparison(Request $request)
    {
        $type = $request->get('type', 'state');
        $ids = $request->get('ids', []);

        if (empty($ids) || count($ids) < 2) {
            return response()->json(['error' => 'At least 2 items required'], 400);
        }

        if ($type === 'state') {
            $data = State::whereIn('states.id', $ids)
                ->select('states.id', 'states.name')
                ->withCount('startups')
                ->withSum('startups', 'funding_amount')
                ->get()
                ->map(function ($state) {
                    $yearData = Startup::where('state_id', $state->id)
                        ->selectRaw('founded_year as year, COUNT(*) as count')
                        ->groupBy('founded_year')
                        ->orderBy('founded_year')
                        ->get();

                    return [
                        'id' => $state->id,
                        'name' => $state->name,
                        'total_startups' => $state->startups_count,
                        'total_funding' => $state->startups_sum_funding_amount ?? 0,
                        'year_data' => $yearData,
                    ];
                });
        } else {
            $data = Sector::whereIn('sectors.id', $ids)
                ->select('sectors.id', 'sectors.name')
                ->withCount('startups')
                ->withSum('startups', 'funding_amount')
                ->get()
                ->map(function ($sector) {
                    $yearData = Startup::where('sector_id', $sector->id)
                        ->selectRaw('founded_year as year, COUNT(*) as count')
                        ->groupBy('founded_year')
                        ->orderBy('founded_year')
                        ->get();

                    return [
                        'id' => $sector->id,
                        'name' => $sector->name,
                        'total_startups' => $sector->startups_count,
                        'total_funding' => $sector->startups_sum_funding_amount ?? 0,
                        'year_data' => $yearData,
                    ];
                });
        }

        return response()->json($data);
    }

    public function insights()
    {
        $fastestSector = Sector::withCount(['startups' => function ($q) {
            $q->where('founded_year', '>=', date('Y') - 2);
        }])->orderByDesc('startups_count')->first();

        $topState = State::withCount('startups')->orderByDesc('startups_count')->first();

        $peakYear = Startup::selectRaw('founded_year, SUM(funding_amount) as total')
            ->groupBy('founded_year')
            ->orderByDesc('total')
            ->first();

        $avgFunding = round(Startup::avg('funding_amount'), 2);

        return response()->json([
            'fastest_sector' => $fastestSector ? ['name' => $fastestSector->name, 'count' => $fastestSector->startups_count] : null,
            'top_state' => $topState ? ['name' => $topState->name, 'count' => $topState->startups_count] : null,
            'peak_year' => $peakYear ? ['year' => $peakYear->founded_year, 'total' => $peakYear->total] : null,
            'avg_funding' => $avgFunding,
        ]);
    }

    public function search(Request $request)
    {
        $query = Startup::with(['sector', 'state']);

        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->q . '%');
        }
        if ($request->filled('state')) {
            $query->where('state_id', $request->state);
        }
        if ($request->filled('sector')) {
            $query->where('sector_id', $request->sector);
        }
        if ($request->filled('year')) {
            $query->where('founded_year', $request->year);
        }
        if ($request->filled('funding_min')) {
            $query->where('funding_amount', '>=', $request->funding_min);
        }
        if ($request->filled('funding_max')) {
            $query->where('funding_amount', '<=', $request->funding_max);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $startups = $query->orderByDesc('funding_amount')->paginate(20);

        return response()->json($startups);
    }
}
