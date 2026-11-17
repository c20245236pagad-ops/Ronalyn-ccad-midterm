<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTradeCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'instructor_id' => [
                'sometimes',
                'integer',
                'exists:instructors,id',
            ],

            'course_name' => [
                'sometimes',
                'string',
                'min:3',
                'max:150',
            ],

            'training_hours' => [
                'sometimes',
                'integer',
                'min:1',
                'max:1000',
            ],

            'passing_grade' => [
                'sometimes',
                'numeric',
                'min:0',
                'max:100',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'instructor_id.exists' => 'The selected instructor does not exist.',
            'course_name.min' => 'Course name must contain at least 3 characters.',
            'training_hours.min' => 'Training hours must be at least 1.',
            'passing_grade.max' => 'Passing grade cannot exceed 100.',
        ];
    }
}