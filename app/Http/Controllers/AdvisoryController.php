<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAdvisoryRequest;
use App\Models\Advisory;
use App\Models\Crop;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdvisoryController extends Controller
{
    public function index(): View { return view('advisory.index', ['advisories' => Advisory::with('crop')->latest()->paginate(8)]); }
    public function create(): View { return view('advisory.create', ['crops' => Crop::orderBy('name')->get()]); }

    public function store(StoreAdvisoryRequest $request): RedirectResponse
    {
        Advisory::create($request->validated() + ['user_id' => auth()->id()]);
        return redirect()->route('advisory.index')->with('success', 'Advisory published.');
    }

    public function show(Advisory $advisory): View { return view('advisory.show', compact('advisory')); }
    public function edit(Advisory $advisory): View { return view('advisory.edit', ['advisory' => $advisory, 'crops' => Crop::orderBy('name')->get()]); }

    public function update(StoreAdvisoryRequest $request, Advisory $advisory): RedirectResponse
    {
        $advisory->update($request->validated());
        return redirect()->route('advisory.show', $advisory)->with('success', 'Advisory updated.');
    }

    public function destroy(Advisory $advisory): RedirectResponse
    {
        $advisory->delete();
        return redirect()->route('advisory.index')->with('success', 'Advisory deleted.');
    }
}
