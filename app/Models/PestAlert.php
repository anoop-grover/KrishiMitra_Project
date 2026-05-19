<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PestAlert extends Model
{
    protected $fillable = [
        'crop_name',
        'pest_name',
        'risk_level',
        'symptoms',
        'prevention',
        'organic_treatment',
    ];
}
