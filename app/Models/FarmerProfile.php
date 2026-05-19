<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmerProfile extends Model
{
    protected $fillable = [
        'farmer_name',
        'village',
        'district',
        'state',
        'phone',
        'land_area',
        'soil_type',
        'irrigation_source',
        'preferred_season',
        'soil_report_path',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
