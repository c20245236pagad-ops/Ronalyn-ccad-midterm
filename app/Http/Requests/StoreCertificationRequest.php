<?php

namespace App\Http\Requests;

use App\Models\Enrollment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreCertificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'enrollment_id' => ['required', 'integer', 'exists:enrollments,id'],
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
            'enrollment_id.required' => 'Please select an enrollment.',
        ];
    }
}
