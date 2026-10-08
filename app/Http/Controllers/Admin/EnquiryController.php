<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdmissionEnquiry;
use App\Models\SchoolSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EnquiryController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate(['status' => ['nullable', Rule::in(AdmissionEnquiry::STATUSES)], 'grade' => ['nullable', Rule::in(config('school.grades'))]]);
        $query = AdmissionEnquiry::query();
        foreach (['status', 'grade'] as $field) {
            if (! empty($filters[$field])) {
                $query->where($field, $filters[$field]);
            }
        }

        return view('admin.enquiries.index', ['school' => SchoolSetting::current(), 'enquiries' => $query->latest('id')->paginate(20)->withQueryString()]);
    }

    public function show(AdmissionEnquiry $enquiry): View
    {
        return view('admin.enquiries.show', ['school' => SchoolSetting::current(), 'enquiry' => $enquiry]);
    }

    public function update(Request $request, AdmissionEnquiry $enquiry): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(AdmissionEnquiry::STATUSES)], 'staff_notes' => ['nullable', 'string', 'max:6000']]);
        $enquiry->update($data);

        return back()->with('status', 'Enquiry updated.');
    }

    public function destroy(Request $request, AdmissionEnquiry $enquiry): RedirectResponse
    {
        $request->validate(['confirm' => ['accepted']]);
        $enquiry->delete();

        return to_route('admin.enquiries.index')->with('status', 'Enquiry and its personal details permanently deleted.');
    }
}
