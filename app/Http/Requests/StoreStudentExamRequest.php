<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentExamRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'examable_id' => 'required|integer',
            'examable_type' => 'required|string|in:App\Models\LessonExam,App\Models\SubjectExam,App\Models\InformationBankExam',
            'started_at' => 'required|date_format:Y-m-d H:i:s',
            'completed_at' => 'required|date_format:Y-m-d H:i:s|after_or_equal:started_at',
            'duration_seconds' => 'required|integer|min:1',
            'answers' => 'required|array|min:1',
            'answers.*.question_id' => 'required|integer',
            'answers.*.type' => 'required|string|in:mcq,true_false,fill_blank,essay,match',
            'answers.*.answer_id' => 'nullable',
            'answers.*.student_answer' => 'nullable',
            'answers.*.user_matches' => 'nullable|array',
        ];
    }
}
