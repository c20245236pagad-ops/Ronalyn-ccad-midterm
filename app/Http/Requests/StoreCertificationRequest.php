<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCertificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'enrollment_id' => [
                'required',
                'integer',
                'exists:enrollments,id',
                'unique:certifications,enrollment_id',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'enrollment_id.required' => 'Please select an enrollment.',
            'enrollment_id.exists' => 'The selected enrollment does not exist.',
            'enrollment_id.unique' => 'This enrollment already has a certification record.',
        ];
    }
}
