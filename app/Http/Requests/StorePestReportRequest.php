<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePestReportRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'crop_id' => ['nullable', 'exists:crops,id'],
            'farmer_name' => ['required', 'string', 'max:80'],
            'district' => ['required', 'string', 'max:80'],
            'pest_name' => ['required', 'string', 'max:80'],
            'symptoms' => ['required', 'string', 'min:15'],
            'severity' => ['required', 'in:Low,Moderate,High,Severe'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ];
    }
}
