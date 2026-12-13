<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'department_id' => ['required', 'exists:departments,id'],
            'student_id' => ['required', 'string', 'max:20', Rule::unique('students')->ignore($this->route('student'))],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', Rule::unique('students')->ignore($this->route('student'))],
            'phone' => ['nullable', 'string', 'max:20'],
            'admission_date' => ['required', 'date', 'before_or_equal:today'],
        ];
    }
}
