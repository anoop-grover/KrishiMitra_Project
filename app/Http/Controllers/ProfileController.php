<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use App\Models\FarmerProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(): View
    {
        return view('profile.show', ['profile' => auth()->user()?->farmerProfile]);
    }

    public function edit(): View
    {
        return view('profile.edit', ['profile' => auth()->user()?->farmerProfile]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('soil_report')) {
            $data['soil_report_path'] = $request->file('soil_report')->store('soil-reports', 'public');
        }

        FarmerProfile::updateOrCreate(['user_id' => auth()->id()], $data + ['user_id' => auth()->id()]);

        return redirect()->route('profile.show')->with('success', 'Profile updated.');
    }
}
