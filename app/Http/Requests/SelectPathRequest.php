<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SelectPathRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'study_path_id' => ['required', 'exists:study_paths,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'study_path_id.required' => 'يرجى اختيار المسار الدراسي',
            'study_path_id.exists' => 'المسار الدراسي المحدد غير موجود',
        ];
    }
}
