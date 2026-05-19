<?php

namespace App\Validation;

class WeatherValidation
{
    public static function rules(): array
    {
        return ['district' => ['required', 'string', 'max:80'], 'rainfall_mm' => ['required', 'integer', 'min:0']];
    }
}
