<?php

namespace App\Validation;

class AlertValidation
{
    public static function rules(): array
    {
        return ['title' => ['required', 'string', 'max:120'], 'type' => ['required', 'in:Weather,Pest,Crop,System']];
    }
}
