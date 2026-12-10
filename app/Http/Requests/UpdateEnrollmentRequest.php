<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEnrollmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'assessment_score' => ['required', 'numeric', 'min:0', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'assessment_score.required' => 'Please enter the assessment score.',
            'assessment_score.min' => 'The assessment score cannot be below 0.',
            'assessment_score.max' => 'The assessment score cannot exceed 100.',
        ];
    }
}
