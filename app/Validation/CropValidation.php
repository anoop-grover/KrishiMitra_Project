<?php

namespace App\Validation;

class CropValidation
{
    public static function rules(): array
    {
        return ['name' => ['required', 'string', 'max:80'], 'season' => ['required', 'in:Kharif,Rabi,Zaid']];
    }
}
