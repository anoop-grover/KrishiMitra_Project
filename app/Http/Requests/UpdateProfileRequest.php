<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'farmer_name' => ['required', 'string', 'max:80'],
            'village' => ['required', 'string', 'max:80'],
            'district' => ['required', 'string', 'max:80'],
            'state' => ['required', 'string', 'max:80'],
            'phone' => ['required', 'digits_between:10,15'],
            'land_area' => ['required', 'numeric', 'min:0.1'],
            'soil_type' => ['required', 'in:Clay,Loamy,Sandy,Black,Alluvial'],
            'irrigation_source' => ['required', 'in:Rainfed,Canal,Borewell,Drip,Sprinkler'],
            'preferred_season' => ['required', 'in:Kharif,Rabi,Zaid'],
            'soil_report' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ];
    }
}
