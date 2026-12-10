<?php

namespace App\Http\Requests;

use App\Models\Enrollment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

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
                'required',
                'integer',
                'exists:enrollments,id',
                Rule::unique('certifications', 'enrollment_id')
                    ->ignore($this->route('certification')),
            ],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $enrollmentId = $this->input('enrollment_id');

            if (is_numeric($enrollmentId) && Enrollment::query()
                ->whereKey($enrollmentId)
                ->whereNull('assessment_score')
                ->exists()) {
                $validator->errors()->add('enrollment_id', 'Record an assessment score before processing certification.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'enrollment_id.exists' => 'The selected enrollment does not exist.',
            'enrollment_id.unique' => 'This enrollment already has a certification record.',
        ];
    }
}
