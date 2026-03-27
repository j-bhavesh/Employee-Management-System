<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateQualificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'institute' => ['required', 'string', 'max:255'],
            'passing_year' => ['required', 'integer', 'digits:4', 'between:1950,'.date('Y')],
        ];
    }
}
