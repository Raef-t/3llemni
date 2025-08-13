<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ChangePasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'current_password' => trim($this->current_password),
            'new_password' => trim($this->new_password),
        ]);
    }

    public function messages()
    {
        return [
            'current_password.required' => 'يرجى إدخال كلمة المرور الحالية.',
            'new_password.required' => 'يرجى إدخال كلمة المرور الجديدة.',
            'new_password.min' => 'يجب أن تتكون كلمة المرور الجديدة من 6 أحرف على الأقل.',
            'new_password.confirmed' => 'كلمة المرور الجديدة وتأكيدها غير متطابقين.',
        ];
    }
}
