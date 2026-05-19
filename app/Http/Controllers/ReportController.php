<?php

namespace App\Http\Controllers;

use App\Services\AnalyticsService;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(AnalyticsService $analytics): View
    {
        return view('reports.index', ['stats' => $analytics->dashboard()]);
    }

    public function crops(AnalyticsService $analytics): View
    {
        return view('reports.crops', ['stats' => $analytics->dashboard()]);
    }

    public function weather(): View
    {
        return view('reports.weather');
    }
}
