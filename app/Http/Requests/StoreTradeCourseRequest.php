<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTradeCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'instructor_id' => [
                'required',
                'integer',
                'exists:instructors,id',
            ],

            'course_name' => [
                'required',
                'string',
                'min:3',
                'max:150',
            ],

            'training_hours' => [
                'required',
                'integer',
                'min:1',
                'max:1000',
            ],

            'passing_grade' => [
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
            'instructor_id.required' => 'Please select an instructor.',
            'instructor_id.exists' => 'The selected instructor does not exist.',
            'course_name.required' => 'Course name is required.',
            'course_name.min' => 'Course name must contain at least 3 characters.',
            'training_hours.required' => 'Training hours are required.',
            'training_hours.min' => 'Training hours must be at least 1.',
            'passing_grade.required' => 'Passing grade is required.',
            'passing_grade.max' => 'Passing grade cannot exceed 100.',
        ];
    }
}
