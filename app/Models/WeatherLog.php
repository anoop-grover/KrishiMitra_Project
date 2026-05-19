<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeatherLog extends Model
{
    protected $fillable = [
        'district',
        'logged_at',
        'rainfall_mm',
        'temperature_c',
        'humidity',
        'wind_speed',
        'condition',
        'source',
    ];

    protected function casts(): array
    {
        return [
            'logged_at' => 'datetime',
        ];
    }
}
