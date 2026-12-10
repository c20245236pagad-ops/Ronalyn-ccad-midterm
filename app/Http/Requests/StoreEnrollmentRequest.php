<?php

namespace App\Http\Requests;

use App\Models\Trainee;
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
                'nullable',
                'integer',
                'exists:trainees,id',
            ],
            'trainee_name' => [
                'required_without:trainee_id',
                'nullable',
                'string',
                'max:150',
            ],
            'trainee_email' => [
                'required_with:trainee_name',
                'nullable',
                'email',
                'max:150',
            ],
            'trade_course_id' => [
                'required',
                'integer',
                'exists:trade_courses,id',
                Rule::unique('enrollments', 'trade_course_id')
                    ->where('trainee_id', $this->input('trainee_id')),
            ],
            'assessment_score' => [
                'nullable',
                'numeric',
                'min:0',
                'max:100',
            ],
        ];
    }

    protected function prepareForValidation(): void
    {
        $email = strtolower(trim((string) $this->input('trainee_email')));

        if ($email === '') {
            return;
        }

        $this->merge(['trainee_email' => $email]);

        $traineeId = Trainee::query()
            ->where('trainee_email', $email)
            ->value('id');

        if ($traineeId) {
            $this->merge(['trainee_id' => $traineeId]);
        }
    }

    public function messages(): array
    {
        return [
            'trainee_name.required_without' => 'Please enter a trainee name.',
            'trainee_email.required_with' => 'Please enter the trainee email address.',
            'trainee_id.exists' => 'The selected trainee does not exist.',
            'trade_course_id.required' => 'Please select a trade course.',
            'trade_course_id.exists' => 'The selected trade course does not exist.',
            'trade_course_id.unique' => 'This trainee is already enrolled in this course.',
            'assessment_score.min' => 'The assessment score cannot be below 0.',
            'assessment_score.max' => 'The assessment score cannot exceed 100.',
        ];
    }
}
