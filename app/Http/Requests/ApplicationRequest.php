<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cover_letter' => ['nullable', 'string', 'max:2000'],
            'resume' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'use_profile_cv' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'resume.mimes' => 'CV harus berformat PDF, DOC, atau DOCX.',
            'resume.max' => 'Ukuran CV maksimal 5MB.',
            'cover_letter.max' => 'Cover letter maksimal 2000 karakter.',
        ];
    }
}
