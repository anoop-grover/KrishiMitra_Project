<?php

namespace App\Validation;

class PestValidation
{
    public static function rules(): array
    {
        return ['pest_name' => ['required', 'string', 'max:80'], 'severity' => ['required', 'in:Low,Moderate,High,Severe']];
    }
}
