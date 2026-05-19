<?php

namespace App\Services;

use App\Models\AdvisoryRequest;
use App\Models\Crop;
use App\Models\PestReport;
use App\Models\WeatherAdvisory;

class AnalyticsService
{
    public function dashboard(): array
    {
        return [
            'crops' => Crop::count(),
            'advisories' => AdvisoryRequest::count(),
            'weather_warnings' => WeatherAdvisory::count(),
            'pest_reports' => PestReport::count(),
            'top_soils' => Crop::selectRaw('soil_type, count(*) as total')->groupBy('soil_type')->orderByDesc('total')->get(),
            'top_seasons' => Crop::selectRaw('season, count(*) as total')->groupBy('season')->orderByDesc('total')->get(),
        ];
    }

    public function cropCalendar()
    {
        return Crop::orderBy('sowing_month')->get(['name', 'season', 'sowing_month', 'harvest_month', 'water_need']);
    }
}
