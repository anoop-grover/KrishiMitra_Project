<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWeatherRequest;
use App\Models\WeatherAdvisory;
use App\Models\WeatherLog;
use App\Services\WeatherRiskService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WeatherController extends Controller
{
    public function index(): View
    {
        return view('weather.index', ['advisories' => WeatherAdvisory::latest('forecast_date')->paginate(8)]);
    }

    public function create(): View { return view('weather.create'); }

    public function store(StoreWeatherRequest $request, WeatherRiskService $risk): RedirectResponse
    {
        $data = $request->validated();
        $data['warning_level'] = $data['warning_level'] ?? $risk->warningLevel($data['rainfall_mm'], $data['temperature_c'], $data['humidity']);
        $data['message'] = $data['message'] ?? $risk->advisoryMessage($data['warning_level']);
        WeatherAdvisory::create($data);
        WeatherLog::create([
            'district' => $data['district'],
            'logged_at' => now(),
            'rainfall_mm' => $data['rainfall_mm'],
            'temperature_c' => $data['temperature_c'],
            'humidity' => $data['humidity'],
            'wind_speed' => $data['wind_speed'],
            'condition' => $data['warning_level'],
        ]);

        return redirect()->route('weather.index')->with('success', 'Weather advisory saved.');
    }

    public function show(WeatherAdvisory $weather): View { return view('weather.show', compact('weather')); }
    public function edit(WeatherAdvisory $weather): View { return view('weather.edit', compact('weather')); }

    public function update(StoreWeatherRequest $request, WeatherAdvisory $weather): RedirectResponse
    {
        $weather->update($request->validated());
        return redirect()->route('weather.index')->with('success', 'Weather advisory updated.');
    }

    public function destroy(WeatherAdvisory $weather): RedirectResponse
    {
        $weather->delete();
        return back()->with('success', 'Weather advisory deleted.');
    }

    public function logs(): View
    {
        return view('weather.logs', ['logs' => WeatherLog::latest('logged_at')->paginate(10)]);
    }
}
