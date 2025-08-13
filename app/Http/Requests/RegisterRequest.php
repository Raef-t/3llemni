<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $type = $this->input('type');

        $rules = [
            'surname' => 'required|string|min:2|max:255',
            'name' => 'required|string|max:255',
            'type' => 'required|in:email,phone,gmail',
            'platform_type' => 'nullable|string|max:50',
            'referral_code' => 'nullable|string|max:50',
            'birth_date' => 'required|date|before_or_equal:today',

            'fcm_id' => 'nullable|string|max:255',
            'registration' => 'nullable|string|in:true,false',
        ];

        // تخصيص القواعد حسب نوع التسجيل
        if ($type === 'email') {
            $rules['email'] = 'required|email|unique:users,email';
            $rules['password'] = 'required|string|min:6';
        } elseif ($type === 'phone') {
            $rules['phone'] = 'required|string|unique:users,phone';

            $rules['password'] = 'required|string|min:6';
            $rules['country_code'] = 'required|string|max:10';
        } elseif ($type === 'gmail') {
            $rules['email'] = 'required|email|unique:users,email';
            // كلمة المرور ممكن تكون اختيارية إذا تسجيل OAuth
        }

        return $rules;
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'name' => trim($this->name),
            'email' => trim($this->email),
            'phone' => trim($this->phone),
            'password' => trim($this->password),
            'country_code' => trim($this->country_code),
            'referral_code' => trim($this->referral_code),
            'platform_type' => trim($this->platform_type),
        ]);
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'البريد الإلكتروني مستخدم مسبقًا.',
            'phone.unique' => 'رقم الهاتف مستخدم مسبقًا.',
            'password.min' => 'كلمة المرور يجب أن تكون 6 أحرف على الأقل.',
            'type.in' => 'طريقة التسجيل غير صحيحة.',
        ];
    }
}
