<?php

namespace App\Http\Controllers;

use App\Models\WeatherAdvisory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WeatherAdvisoryController extends Controller
{
    public function index(): View
    {
        return view('weather.index', [
            'advisories' => WeatherAdvisory::orderByDesc('forecast_date')->paginate(8),
        ]);
    }

    public function create(): View
    {
        return view('weather.create');
    }

    public function store(Request $request): RedirectResponse
    {
        WeatherAdvisory::create($this->validatedData($request));

        return redirect()->route('weather.index')->with('success', 'Weather advisory added.');
    }

    public function edit(WeatherAdvisory $weather): View
    {
        return view('weather.edit', compact('weather'));
    }

    public function update(Request $request, WeatherAdvisory $weather): RedirectResponse
    {
        $weather->update($this->validatedData($request));

        return redirect()->route('weather.index')->with('success', 'Weather advisory updated.');
    }

    public function destroy(WeatherAdvisory $weather): RedirectResponse
    {
        $weather->delete();

        return back()->with('success', 'Weather advisory deleted.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'district' => ['required', 'string', 'max:80'],
            'forecast_date' => ['required', 'date'],
            'rainfall_mm' => ['required', 'integer', 'min:0', 'max:3000'],
            'temperature_c' => ['required', 'numeric', 'min:0', 'max:55'],
            'humidity' => ['required', 'integer', 'min:0', 'max:100'],
            'wind_speed' => ['required', 'numeric', 'min:0', 'max:250'],
            'warning_level' => ['required', 'in:Low,Moderate,High,Severe'],
            'message' => ['required', 'string', 'min:20', 'max:1000'],
        ]);
    }
}
