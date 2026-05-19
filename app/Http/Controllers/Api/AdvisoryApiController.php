<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Crop;
use App\Models\PestAlert;
use App\Models\WeatherAdvisory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdvisoryApiController extends Controller
{
    public function crops(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => Crop::orderBy('name')->get(),
        ])->header('X-Project', 'Crop-Advisory');
    }

    public function weather(string $district): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'district' => $district,
            'data' => WeatherAdvisory::where('district', $district)->orderByDesc('forecast_date')->get(),
        ]);
    }

    public function recommend(Request $request): JsonResponse
    {
        $data = $request->validate([
            'soil_type' => ['required', 'in:Clay,Loamy,Sandy,Black,Alluvial'],
            'season' => ['required', 'in:Kharif,Rabi,Zaid'],
            'rainfall_mm' => ['required', 'integer', 'min:0', 'max:3000'],
            'temperature_c' => ['required', 'numeric', 'min:0', 'max:55'],
        ]);

        $crops = Crop::where('soil_type', $data['soil_type'])
            ->where('season', $data['season'])
            ->get()
            ->map(function (Crop $crop) use ($data) {
                $score = 20;
                $score += $data['rainfall_mm'] >= $crop->min_rainfall && $data['rainfall_mm'] <= $crop->max_rainfall ? 45 : 10;
                $score += $data['temperature_c'] >= $crop->min_temperature && $data['temperature_c'] <= $crop->max_temperature ? 35 : 10;

                return ['crop' => $crop, 'score' => $score, 'pest_alerts' => PestAlert::where('crop_name', $crop->name)->get()];
            })
            ->sortByDesc('score')
            ->values();

        return response()->json([
            'status' => 'success',
            'count' => $crops->count(),
            'data' => $crops,
        ]);
    }
}
