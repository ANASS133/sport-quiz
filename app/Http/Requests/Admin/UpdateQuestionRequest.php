<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    public function rules(): array
    {
        return [
            'question_text' => ['required', 'string', 'max:1000'],
            'difficulty'    => ['required', 'in:easy,medium,hard'],
            'answers'       => ['required', 'array', 'size:4'],
            'answers.*'     => ['required', 'string', 'max:500'],
            'correct'       => ['required', 'integer', 'between:0,3'],
        ];
    }
}
