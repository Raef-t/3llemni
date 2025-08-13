<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StartExamRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'subject_id' => 'required|exists:subjects,id',
            'limit' => 'sometimes|integer|min:1|max:100',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
