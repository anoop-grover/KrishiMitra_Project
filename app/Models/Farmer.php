<?php

namespace App\Models;

class Farmer extends User
{
    protected $table = 'users';

    public function profile()
    {
        return $this->hasOne(FarmerProfile::class, 'user_id');
    }

    public function advisories()
    {
        return $this->hasMany(Advisory::class, 'user_id');
    }
}
