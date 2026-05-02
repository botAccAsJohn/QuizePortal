<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'question_text' => ['required', 'string'],
            'marks' => ['required', 'integer', 'min:1'],
            'order' => ['nullable', 'integer', 'min:1'],
            'options' => ['required', 'array', 'min:2', 'max:6'],
            'options.*.option_text' => ['required', 'string', 'max:255'],
            'options.*.is_correct' => ['required', 'boolean'],
        ];
    }

    public function after(): array
    {
        return [
            function ($validator): void {
                $correctAnswers = collect($this->input('options', []))
                    ->filter(fn (array $option): bool => (bool) ($option['is_correct'] ?? false))
                    ->count();

                if ($correctAnswers !== 1) {
                    $validator->errors()->add('options', 'Exactly one option must be marked as correct.');
                }
            },
        ];
    }
}
