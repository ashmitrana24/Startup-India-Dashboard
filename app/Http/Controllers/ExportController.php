<?php

namespace App\Http\Controllers;

use App\Models\Startup;
use App\Models\Sector;
use App\Models\State;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    public function exportCSV(Request $request)
    {
        $startups = Startup::with(['sector', 'state'])->get();

        $filename = 'startups_export_' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($startups) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Name', 'Sector', 'State', 'Funding Amount (₹)', 'Founded Year', 'Status']);

            foreach ($startups as $startup) {
                fputcsv($handle, [
                    $startup->name,
                    $startup->sector->name,
                    $startup->state->name,
                    $startup->funding_amount,
                    $startup->founded_year,
                    $startup->status,
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPDF()
    {
        $totalStartups = Startup::count();
        $activeStartups = Startup::active()->count();
        $totalFunding = Startup::sum('funding_amount');
        $topStartups = Startup::with(['sector', 'state'])
            ->orderByDesc('funding_amount')
            ->take(20)
            ->get();

        $topSectors = Sector::withCount('startups')
            ->orderByDesc('startups_count')
            ->take(10)
            ->get();

        $topStates = State::withCount('startups')
            ->orderByDesc('startups_count')
            ->take(10)
            ->get();

        $pdf = Pdf::loadView('exports.pdf', compact(
            'totalStartups', 'activeStartups', 'totalFunding',
            'topStartups', 'topSectors', 'topStates'
        ));

        return $pdf->download('startup_india_report_' . date('Y-m-d') . '.pdf');
    }
}
