<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAdvisoryRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'crop_id' => ['nullable', 'exists:crops,id'],
            'title' => ['required', 'string', 'max:120'],
            'category' => ['required', 'in:Crop,Weather,Pest,Irrigation,Market'],
            'priority' => ['required', 'in:Low,Moderate,High,Severe'],
            'message' => ['required', 'string', 'min:20'],
            'action_steps' => ['required', 'string', 'min:20'],
            'valid_until' => ['nullable', 'date'],
            'status' => ['required', 'in:Active,Closed'],
        ];
    }
}
