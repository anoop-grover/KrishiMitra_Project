<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCropRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80'],
            'season' => ['required', 'in:Kharif,Rabi,Zaid'],
            'soil_type' => ['required', 'in:Clay,Loamy,Sandy,Black,Alluvial'],
            'min_rainfall' => ['required', 'integer', 'min:0'],
            'max_rainfall' => ['required', 'integer', 'gte:min_rainfall'],
            'min_temperature' => ['required', 'numeric', 'min:0', 'max:55'],
            'max_temperature' => ['required', 'numeric', 'gte:min_temperature', 'max:55'],
            'water_need' => ['required', 'in:Low,Medium,High'],
            'expected_yield' => ['nullable', 'numeric', 'min:0'],
            'sowing_month' => ['nullable', 'string', 'max:20'],
            'harvest_month' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string', 'max:1500'],
            'sustainability_tip' => ['required', 'string', 'min:15'],
            'precautions' => ['required', 'string', 'min:15'],
            'image' => ['nullable', 'image', 'max:2048'],
        ];
    }
}
