<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEnquiryRequest;
use App\Models\AdmissionEnquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class EnquiryController extends Controller
{
    public function store(StoreEnquiryRequest $request): RedirectResponse
    {
        $enquiry = AdmissionEnquiry::create([
            ...$request->safe()->only(['guardian_name', 'email', 'phone', 'grade', 'entry_year', 'term', 'message']),
            'reference' => (string) Str::uuid(), 'status' => 'new', 'consented_at' => now(), 'privacy_version' => '2026-10-07',
        ]);

        return to_route('admissions.thanks')->with('reference', $enquiry->reference);
    }
}
