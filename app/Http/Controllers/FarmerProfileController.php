<?php

namespace App\Http\Controllers;

use App\Models\FarmerProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FarmerProfileController extends Controller
{
    public function index(): View
    {
        return view('farmers.index', [
            'farmers' => FarmerProfile::latest()->paginate(8),
        ]);
    }

    public function create(): View
    {
        return view('farmers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('soil_report')) {
            $data['soil_report_path'] = $request->file('soil_report')->store('soil-reports', 'public');
        }

        FarmerProfile::create($data);

        return redirect()->route('farmers.index')->with('success', 'Farmer profile created successfully.');
    }

    public function edit(FarmerProfile $farmer): View
    {
        return view('farmers.edit', compact('farmer'));
    }

    public function update(Request $request, FarmerProfile $farmer): RedirectResponse
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('soil_report')) {
            $data['soil_report_path'] = $request->file('soil_report')->store('soil-reports', 'public');
        }

        $farmer->update($data);

        return redirect()->route('farmers.index')->with('success', 'Farmer profile updated successfully.');
    }

    public function destroy(FarmerProfile $farmer): RedirectResponse
    {
        $farmer->delete();

        return back()->with('success', 'Farmer profile deleted.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'farmer_name' => ['required', 'string', 'max:80'],
            'village' => ['required', 'string', 'max:80'],
            'district' => ['required', 'string', 'max:80'],
            'state' => ['required', 'string', 'max:80'],
            'phone' => ['required', 'digits_between:10,15'],
            'land_area' => ['required', 'numeric', 'min:0.1', 'max:9999'],
            'soil_type' => ['required', 'in:Clay,Loamy,Sandy,Black,Alluvial'],
            'irrigation_source' => ['required', 'in:Rainfed,Canal,Borewell,Drip,Sprinkler'],
            'preferred_season' => ['required', 'in:Kharif,Rabi,Zaid'],
            'soil_report' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ], [
            'phone.digits_between' => 'Enter a valid mobile number.',
            'soil_report.max' => 'Soil report must be below 2 MB.',
        ]);
    }
}
