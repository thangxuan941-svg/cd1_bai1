<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'major' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:students,email'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'tên sinh viên',
            'major' => 'ngành',
            'email' => 'email',
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'Email này đã tồn tại, vui lòng dùng email khác.',
        ];
    }
}
