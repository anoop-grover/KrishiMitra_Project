<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Crop extends Model
{
    protected $fillable = [
        'name',
        'season',
        'soil_type',
        'min_rainfall',
        'max_rainfall',
        'min_temperature',
        'max_temperature',
        'water_need',
        'description',
        'expected_yield',
        'sowing_month',
        'harvest_month',
        'image_path',
        'sustainability_tip',
        'precautions',
    ];

    protected function casts(): array
    {
        return [
            'min_temperature' => 'decimal:1',
            'max_temperature' => 'decimal:1',
            'expected_yield' => 'decimal:2',
        ];
    }

    public function advisories()
    {
        return $this->hasMany(Advisory::class);
    }

    public function pestReports()
    {
        return $this->hasMany(PestReport::class);
    }
}
