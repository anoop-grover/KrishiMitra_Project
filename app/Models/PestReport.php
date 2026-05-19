<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PestReport extends Model
{
    protected $fillable = [
        'crop_id',
        'farmer_name',
        'district',
        'pest_name',
        'symptoms',
        'severity',
        'photo_path',
        'recommendation',
        'status',
    ];

    public function crop()
    {
        return $this->belongsTo(Crop::class);
    }
}
