<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCropRequest;
use App\Models\Crop;
use App\Services\AnalyticsService;
use App\Services\CropRecommendationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CropController extends Controller
{
    public function index(): View
    {
        return view('crops.index', ['crops' => Crop::latest()->paginate(8)]);
    }

    public function create(): View { return view('crops.create'); }

    public function store(StoreCropRequest $request): RedirectResponse
    {
        $data = $request->validated();
        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('crop-images', 'public');
        }
        Crop::create($data);

        return redirect()->route('crops.index')->with('success', 'Crop created successfully.');
    }

    public function show(Crop $crop): View
    {
        return view('crops.show', compact('crop'));
    }

    public function edit(Crop $crop): View
    {
        return view('crops.edit', compact('crop'));
    }

    public function update(StoreCropRequest $request, Crop $crop): RedirectResponse
    {
        $data = $request->validated();
        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('crop-images', 'public');
        }
        $crop->update($data);

        return redirect()->route('crops.show', $crop)->with('success', 'Crop updated successfully.');
    }

    public function destroy(Crop $crop): RedirectResponse
    {
        $crop->delete();

        return redirect()->route('crops.index')->with('success', 'Crop deleted successfully.');
    }

    public function recommendations(Request $request, CropRecommendationService $service): View
    {
        $data = $request->validate([
            'soil_type' => ['nullable', 'in:Clay,Loamy,Sandy,Black,Alluvial'],
            'season' => ['nullable', 'in:Kharif,Rabi,Zaid'],
            'rainfall_mm' => ['nullable', 'integer', 'min:0'],
            'temperature_c' => ['nullable', 'numeric', 'min:0', 'max:55'],
        ]);

        return view('crops.recommendations', [
            'recommendations' => $request->has('soil_type') ? $service->recommend($data) : collect(),
        ]);
    }

    public function analytics(AnalyticsService $analytics): View
    {
        return view('crops.analytics', ['stats' => $analytics->dashboard()]);
    }

    public function calendar(AnalyticsService $analytics): View
    {
        return view('crops.calendar', ['calendar' => $analytics->cropCalendar()]);
    }
}
