<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'department_id' => ['required', 'exists:departments,id'],
            'teacher_id' => ['nullable', 'exists:teachers,id'],
            'code' => ['required', 'string', 'max:20', Rule::unique('courses')->ignore($this->route('course'))],
            'title' => ['required', 'string', 'max:150'],
            'credit' => ['required', 'integer', 'between:1,6'],
        ];
    }
}
