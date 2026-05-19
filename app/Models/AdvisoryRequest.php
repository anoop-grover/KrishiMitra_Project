<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdvisoryRequest extends Model
{
    protected $fillable = [
        'farmer_name',
        'district',
        'soil_type',
        'season',
        'rainfall_mm',
        'temperature_c',
        'land_area',
        'recommendation',
    ];

    protected function casts(): array
    {
        return [
            'recommendation' => 'array',
        ];
    }
}
