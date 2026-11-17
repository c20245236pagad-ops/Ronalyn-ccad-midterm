<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCertificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'enrollment_id' => [
                'sometimes',
                'integer',
                'exists:enrollments,id',
                'unique:certifications,enrollment_id,'.($this->route('certification') ?? $this->id ?? 'NULL'),
            ],

            'cert_number' => [
                'sometimes',
                'string',
                'max:50',
            ],

            'issue_date' => [
                'sometimes',
                'date',
            ],

            'cert_status' => [
                'sometimes',
                'string',
                'in:Certified,Needs Retake',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'enrollment_id.exists' => 'The selected enrollment does not exist.',
            'enrollment_id.unique' => 'This enrollment already has a certification record.',
            'issue_date.date' => 'Issue date must be a valid date.',
            'cert_status.in' => 'Certification status is invalid.',
        ];
    }
}