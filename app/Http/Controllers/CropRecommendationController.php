<?php

namespace App\Http\Controllers;

use App\Models\AdvisoryRequest;
use App\Models\Crop;
use App\Models\PestAlert;
use App\Models\WeatherAdvisory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CropRecommendationController extends Controller
{
    public function index(): View
    {
        return view('recommendations.index', [
            'crops' => Crop::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'farmer_name' => ['required', 'string', 'max:80'],
            'district' => ['required', 'string', 'max:80'],
            'soil_type' => ['required', 'in:Clay,Loamy,Sandy,Black,Alluvial'],
            'season' => ['required', 'in:Kharif,Rabi,Zaid'],
            'rainfall_mm' => ['required', 'integer', 'min:0', 'max:3000'],
            'temperature_c' => ['required', 'numeric', 'min:0', 'max:55'],
            'land_area' => ['required', 'numeric', 'min:0.1', 'max:9999'],
        ]);

        $matches = Crop::where('soil_type', $data['soil_type'])
            ->where('season', $data['season'])
            ->get()
            ->map(fn (Crop $crop) => $this->scoreCrop($crop, $data))
            ->sortByDesc('score')
            ->values();

        if ($matches->isEmpty()) {
            $matches = Crop::all()
                ->map(fn (Crop $crop) => $this->scoreCrop($crop, $data))
                ->sortByDesc('score')
                ->take(3)
                ->values();
        }

        $topCrop = $matches->first();
        $pests = $topCrop ? PestAlert::where('crop_name', $topCrop['name'])->get() : collect();
        $weather = WeatherAdvisory::where('district', $data['district'])->latest('forecast_date')->first();

        $requestLog = AdvisoryRequest::create([
            ...$data,
            'recommendation' => [
                'top_crop' => $topCrop,
                'alternatives' => $matches->take(3)->all(),
                'weather_warning' => $weather?->message,
            ],
        ]);

        session(['last_advisory_id' => $requestLog->id]);

        return redirect()->route('recommendations.show', $requestLog)->with('success', 'Precision advisory generated.');
    }

    public function show(AdvisoryRequest $advisoryRequest): View
    {
        $recommendation = $advisoryRequest->recommendation;
        $cropName = $recommendation['top_crop']['name'] ?? null;

        return view('recommendations.show', [
            'request' => $advisoryRequest,
            'recommendation' => $recommendation,
            'weather' => WeatherAdvisory::where('district', $advisoryRequest->district)->latest('forecast_date')->first(),
            'pests' => $cropName ? PestAlert::where('crop_name', $cropName)->get() : collect(),
        ]);
    }

    private function scoreCrop(Crop $crop, array $data): array
    {
        $rainScore = $data['rainfall_mm'] >= $crop->min_rainfall && $data['rainfall_mm'] <= $crop->max_rainfall ? 40 : 15;
        $tempScore = $data['temperature_c'] >= $crop->min_temperature && $data['temperature_c'] <= $crop->max_temperature ? 35 : 12;
        $soilScore = $crop->soil_type === $data['soil_type'] ? 15 : 5;
        $seasonScore = $crop->season === $data['season'] ? 10 : 3;

        return [
            'id' => $crop->id,
            'name' => $crop->name,
            'score' => $rainScore + $tempScore + $soilScore + $seasonScore,
            'water_need' => $crop->water_need,
            'sustainability_tip' => $crop->sustainability_tip,
            'precautions' => $crop->precautions,
        ];
    }
}
