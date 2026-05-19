<?php

namespace App\Validation;

class ProfileValidation
{
    public static function rules(): array
    {
        return ['farmer_name' => ['required', 'string', 'max:80'], 'phone' => ['required', 'digits_between:10,15']];
    }
}
