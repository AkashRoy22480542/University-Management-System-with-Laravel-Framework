<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TeacherRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'department_id' => ['required', 'exists:departments,id'],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', Rule::unique('teachers')->ignore($this->route('teacher'))],
            'designation' => ['required', 'string', 'max:100'],
        ];
    }
}
