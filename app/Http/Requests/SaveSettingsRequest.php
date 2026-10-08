<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-school') ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'], 'tagline' => ['required', 'string', 'max:160'],
            'welcome' => ['required', 'string', 'max:2000'], 'about' => ['required', 'string', 'max:6000'],
            'school_life' => ['required', 'string', 'max:6000'],
            'email' => ['nullable', 'email:rfc', 'max:254'], 'phone' => ['nullable', 'string', 'regex:/^\+?[0-9 ()-]{9,25}$/'],
            'address' => ['nullable', 'string', 'max:400'], 'privacy_contact' => ['nullable', 'email:rfc', 'max:254'],
            'boarding' => ['required', Rule::in(['unconfirmed', 'day', 'boarding', 'both'])],
            'admissions_note' => ['required', 'string', 'max:4000'], 'fees_note' => ['required', 'string', 'max:4000'],
            'enabled_grades' => ['required', 'array', 'min:1'], 'enabled_grades.*' => ['required', 'distinct', Rule::in(config('school.grades'))],
        ];
    }
}
