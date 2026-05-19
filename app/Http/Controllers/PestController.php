<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePestReportRequest;
use App\Models\Crop;
use App\Models\PestAlert;
use App\Models\PestReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PestController extends Controller
{
    public function index(): View
    {
        return view('pests.index', ['alerts' => PestAlert::latest()->paginate(8), 'reports' => PestReport::latest()->take(5)->get()]);
    }

    public function identify(): View
    {
        return view('pests.identify', ['crops' => Crop::orderBy('name')->get()]);
    }

    public function storeReport(StorePestReportRequest $request): RedirectResponse
    {
        $data = $request->validated();
        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('pest-photos', 'public');
        }
        $data['recommendation'] = 'Inspect affected plants, isolate severe patches, and apply neem-based treatment first.';
        PestReport::create($data);

        return redirect()->route('pests.reports')->with('success', 'Pest report submitted.');
    }

    public function reports(): View
    {
        return view('pests.reports', ['reports' => PestReport::latest()->paginate(8)]);
    }

    public function showReport(PestReport $pestReport): View
    {
        return view('pests.show-report', compact('pestReport'));
    }
}
