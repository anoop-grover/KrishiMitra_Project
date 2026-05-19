<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeatherAdvisory extends Model
{
    protected $fillable = [
        'district',
        'forecast_date',
        'rainfall_mm',
        'temperature_c',
        'humidity',
        'wind_speed',
        'warning_level',
        'message',
    ];
}
