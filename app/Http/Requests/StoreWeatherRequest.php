<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreWeatherRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'district' => ['required', 'string', 'max:80'],
            'forecast_date' => ['required', 'date'],
            'rainfall_mm' => ['required', 'integer', 'min:0', 'max:3000'],
            'temperature_c' => ['required', 'numeric', 'min:0', 'max:55'],
            'humidity' => ['required', 'integer', 'min:0', 'max:100'],
            'wind_speed' => ['required', 'numeric', 'min:0', 'max:250'],
            'warning_level' => ['nullable', 'in:Low,Moderate,High,Severe'],
            'message' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
