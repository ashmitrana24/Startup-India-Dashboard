<?php

namespace App\Http\Controllers;

use App\Models\Startup;
use App\Models\Sector;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalStartups = Startup::count();
        $totalSectors = Sector::count();
        $totalStates = State::count();
        $recentStartups = Startup::with(['sector', 'state'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('totalStartups', 'totalSectors', 'totalStates', 'recentStartups'));
    }

    // --- Startups CRUD ---
    public function startupIndex(Request $request)
    {
        $query = Startup::with(['sector', 'state']);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $startups = $query->latest()->paginate(15);
        return view('admin.startups.index', compact('startups'));
    }

    public function startupCreate()
    {
        $sectors = Sector::orderBy('name')->get();
        $states = State::orderBy('name')->get();
        return view('admin.startups.create', compact('sectors', 'states'));
    }

    public function startupStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sector_id' => 'required|exists:sectors,id',
            'state_id' => 'required|exists:states,id',
            'funding_amount' => 'required|numeric|min:0',
            'founded_year' => 'required|integer|min:2000|max:' . date('Y'),
            'status' => 'required|in:active,inactive',
        ]);

        Startup::create($validated);
        return redirect()->route('admin.startups.index')->with('success', 'Startup created successfully!');
    }

    public function startupEdit(Startup $startup)
    {
        $sectors = Sector::orderBy('name')->get();
        $states = State::orderBy('name')->get();
        return view('admin.startups.edit', compact('startup', 'sectors', 'states'));
    }

    public function startupUpdate(Request $request, Startup $startup)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sector_id' => 'required|exists:sectors,id',
            'state_id' => 'required|exists:states,id',
            'funding_amount' => 'required|numeric|min:0',
            'founded_year' => 'required|integer|min:2000|max:' . date('Y'),
            'status' => 'required|in:active,inactive',
        ]);

        $startup->update($validated);
        return redirect()->route('admin.startups.index')->with('success', 'Startup updated successfully!');
    }

    public function startupDestroy(Startup $startup)
    {
        $startup->delete();
        return redirect()->route('admin.startups.index')->with('success', 'Startup deleted successfully!');
    }

    // --- Sectors CRUD ---
    public function sectorIndex()
    {
        $sectors = Sector::withCount('startups')->orderBy('name')->get();
        return view('admin.sectors.index', compact('sectors'));
    }

    public function sectorStore(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255|unique:sectors']);
        Sector::create(['name' => $request->name]);
        return redirect()->route('admin.sectors.index')->with('success', 'Sector created!');
    }

    public function sectorDestroy(Sector $sector)
    {
        if ($sector->startups()->count() > 0) {
            return back()->with('error', 'Cannot delete sector with existing startups.');
        }
        $sector->delete();
        return redirect()->route('admin.sectors.index')->with('success', 'Sector deleted!');
    }

    // --- States CRUD ---
    public function stateIndex()
    {
        $states = State::withCount('startups')->orderBy('name')->get();
        return view('admin.states.index', compact('states'));
    }

    public function stateStore(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255|unique:states']);
        State::create(['name' => $request->name]);
        return redirect()->route('admin.states.index')->with('success', 'State created!');
    }

    public function stateDestroy(State $state)
    {
        if ($state->startups()->count() > 0) {
            return back()->with('error', 'Cannot delete state with existing startups.');
        }
        $state->delete();
        return redirect()->route('admin.states.index')->with('success', 'State deleted!');
    }

    // --- CSV Upload ---
    public function uploadForm()
    {
        return view('admin.upload');
    }

    public function uploadProcess(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        $file = $request->file('csv_file');
        $handle = fopen($file->getPathname(), 'r');
        $header = fgetcsv($handle);

        // Expected: name, sector, state, funding_amount, founded_year, status
        $requiredColumns = ['name', 'sector', 'state', 'funding_amount', 'founded_year', 'status'];
        $headerLower = array_map('strtolower', array_map('trim', $header));

        foreach ($requiredColumns as $col) {
            if (!in_array($col, $headerLower)) {
                fclose($handle);
                return back()->with('error', "Missing required column: {$col}");
            }
        }

        $imported = 0;
        $errors = [];
        $lineNum = 1;

        while (($row = fgetcsv($handle)) !== false) {
            $lineNum++;
            $data = array_combine($headerLower, array_map('trim', $row));

            try {
                $sector = Sector::firstOrCreate(['name' => $data['sector']]);
                $state = State::firstOrCreate(['name' => $data['state']]);

                Startup::create([
                    'name' => $data['name'],
                    'sector_id' => $sector->id,
                    'state_id' => $state->id,
                    'funding_amount' => (float) $data['funding_amount'],
                    'founded_year' => (int) $data['founded_year'],
                    'status' => in_array($data['status'], ['active', 'inactive']) ? $data['status'] : 'active',
                ]);
                $imported++;
            } catch (\Exception $e) {
                $errors[] = "Line {$lineNum}: " . $e->getMessage();
            }
        }

        fclose($handle);

        $message = "{$imported} startups imported successfully.";
        if (!empty($errors)) {
            $message .= ' ' . count($errors) . ' errors occurred.';
        }

        return back()->with('success', $message)->with('upload_errors', $errors);
    }
}
