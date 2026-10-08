<?php

namespace App\Http\Requests;

use App\Models\SchoolSetting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEnquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return config('school.enquiries_enabled') && (! app()->isProduction() || ! config('school.demo'));
    }

    public function rules(): array
    {
        return [
            'guardian_name' => ['required', 'string', 'max:120'], 'email' => ['required', 'email:rfc', 'max:254'],
            'phone' => ['required', 'string', 'regex:/^\+?[0-9 ()-]{9,25}$/'],
            'grade' => ['required', Rule::in(SchoolSetting::availableGrades())],
            'entry_year' => ['required', 'integer', 'between:'.now()->year.','.(now()->year + 2)],
            'term' => ['required', 'integer', 'between:1,3'], 'message' => ['nullable', 'string', 'max:2000'],
            'consent' => ['accepted'], 'website' => ['nullable', 'prohibited'],
        ];
    }

    public function messages(): array
    {
        return ['grade.in' => 'Please choose a grade currently offered by the school.', 'consent.accepted' => 'Please confirm that we may use these details to respond to your enquiry.', 'phone.regex' => 'Enter a valid phone number, including your country code if outside Kenya.'];
    }
}
