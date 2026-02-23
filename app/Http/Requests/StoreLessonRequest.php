<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLessonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'course_id' => ['required', 'exists:courses,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'duration' => ['required', 'integer', 'min:15', 'max:300'],
        ];
    }

    public function messages(): array
    {
        return [
            'course_id.required' => 'Please select a course.',
            'course_id.exists' => 'Selected course does not exist.',
            'title.required' => 'Please enter the lesson title.',
            'date.required' => 'Please select a date.',
            'date.after_or_equal' => 'Lesson date must be today or in the future.',
            'start_time.required' => 'Please enter the start time.',
            'start_time.date_format' => 'Start time must be in HH:MM format.',
            'duration.required' => 'Please enter the duration.',
            'duration.min' => 'Duration must be at least 15 minutes.',
            'duration.max' => 'Duration cannot exceed 300 minutes (5 hours).',
        ];
    }
}
