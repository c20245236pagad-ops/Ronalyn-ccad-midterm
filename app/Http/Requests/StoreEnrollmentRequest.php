<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEnrollmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'trainee_id' => [
                'required',
                'integer',
                'exists:trainees,id',
            ],
            'trade_course_id' => [
                'required',
                'integer',
                'exists:trade_courses,id',
                Rule::unique('enrollments', 'trade_course_id')
                    ->where('trainee_id', $this->input('trainee_id')),
            ],
            'assessment_score' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'trainee_id.required' => 'Please select a trainee.',
            'trainee_id.exists' => 'The selected trainee does not exist.',
            'trade_course_id.required' => 'Please select a trade course.',
            'trade_course_id.exists' => 'The selected trade course does not exist.',
            'trade_course_id.unique' => 'This trainee is already enrolled in this course.',
            'assessment_score.required' => 'Please enter the assessment score.',
            'assessment_score.min' => 'The assessment score cannot be below 0.',
            'assessment_score.max' => 'The assessment score cannot exceed 100.',
        ];
    }
}
