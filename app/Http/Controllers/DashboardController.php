<?php

namespace App\Http\Controllers;

use App\Models\AdvisoryRequest;
use App\Models\Crop;
use App\Models\FarmerProfile;
use App\Models\PestAlert;
use App\Models\Advisory;
use App\Models\Alert;
use App\Models\PestReport;
use App\Models\WeatherAdvisory;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'cropCount' => Crop::count(),
            'farmerCount' => FarmerProfile::count(),
            'weatherCount' => WeatherAdvisory::count(),
            'pestCount' => PestAlert::count(),
            'advisoryCount' => Advisory::count(),
            'alertCount' => Alert::where('is_read', false)->count(),
            'pestReportCount' => PestReport::count(),
            'latestAdvisories' => WeatherAdvisory::latest('forecast_date')->take(3)->get(),
            'recentRequests' => AdvisoryRequest::latest()->take(5)->get(),
        ]);
    }
}
