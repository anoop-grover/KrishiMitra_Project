<?php

namespace App\Validation;

class AdvisoryValidation
{
    public static function rules(): array
    {
        return ['title' => ['required', 'string', 'max:120'], 'message' => ['required', 'string', 'min:20']];
    }
}
