<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveAnnouncementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-school') ?? false;
    }

    public function rules(): array
    {
        return ['title' => ['required', 'string', 'max:160'], 'body' => ['required', 'string', 'max:10000'], 'published_at' => ['nullable', 'date']];
    }
}
