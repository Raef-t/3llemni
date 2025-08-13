<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'phone' => 'required|string',
            'password' => 'required|string',
        ];
    }

        public function messages(): array
    {
        return [
            'phone.required' => 'يرجى إدخال رقم الهاتف.',
            'phone.string' => 'رقم الهاتف يجب أن يكون نصاً.',
            'password.required' => 'يرجى إدخال كلمة المرور.',
            'password.string' => 'كلمة المرور يجب أن تكون نصاً.',
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'phone' => trim($this->phone),
            'password' => trim($this->password),
        ]);
    }
}
