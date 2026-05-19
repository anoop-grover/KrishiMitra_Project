<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAlertRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'type' => ['required', 'in:Weather,Pest,Crop,System'],
            'severity' => ['required', 'in:Low,Moderate,High,Severe'],
            'message' => ['required', 'string', 'min:15'],
        ];
    }
}
