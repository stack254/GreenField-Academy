<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaveSettingsRequest;
use App\Models\SchoolSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings', ['school' => SchoolSetting::current()]);
    }

    public function update(SaveSettingsRequest $request): RedirectResponse
    {
        SchoolSetting::updateOrCreate(['key' => 'website'], ['value' => $request->validated()]);

        return back()->with('status', 'School details saved.');
    }
}
