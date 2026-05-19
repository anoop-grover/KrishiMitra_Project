<?php

namespace App\Http\Controllers;

use App\Models\PestAlert;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PestAlertController extends Controller
{
    public function index(): View
    {
        return view('pests.index', [
            'alerts' => PestAlert::latest()->paginate(8),
        ]);
    }

    public function create(): View
    {
        return view('pests.create');
    }

    public function store(Request $request): RedirectResponse
    {
        PestAlert::create($this->validatedData($request));

        return redirect()->route('pests.index')->with('success', 'Pest alert added.');
    }

    public function edit(PestAlert $pest): View
    {
        return view('pests.edit', compact('pest'));
    }

    public function update(Request $request, PestAlert $pest): RedirectResponse
    {
        $pest->update($this->validatedData($request));

        return redirect()->route('pests.index')->with('success', 'Pest alert updated.');
    }

    public function destroy(PestAlert $pest): RedirectResponse
    {
        $pest->delete();

        return back()->with('success', 'Pest alert deleted.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'crop_name' => ['required', 'string', 'max:80'],
            'pest_name' => ['required', 'string', 'max:80'],
            'risk_level' => ['required', 'in:Low,Moderate,High,Severe'],
            'symptoms' => ['required', 'string', 'min:20'],
            'prevention' => ['required', 'string', 'min:20'],
            'organic_treatment' => ['required', 'string', 'min:20'],
        ]);
    }
}
