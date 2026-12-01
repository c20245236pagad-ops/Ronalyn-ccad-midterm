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
            'enrollment_id' => 'required|exists:enrollments,id',
            'cert_number' => 'required|string|max:255|unique:certifications,cert_number',
            'issue_date' => 'required|date',
            'cert_status' => 'required|string|max:50',
        ];
    }

    public function messages(): array
    {
        return [
            'enrollment_id.required' => 'Please select an enrollment.',
            'cert_number.required' => 'Certificate number is required.',
            'cert_number.unique' => 'Certificate number already exists.',
            'issue_date.required' => 'Issue date is required.',
        ];
    }
}