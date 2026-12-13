<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DepartmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100', Rule::unique('departments')->ignore($this->route('department'))],
            'code' => ['required', 'alpha_num', 'max:10', Rule::unique('departments')->ignore($this->route('department'))],
        ];
    }
}
