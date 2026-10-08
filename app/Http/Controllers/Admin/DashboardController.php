<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdmissionEnquiry;
use App\Models\Announcement;
use App\Models\SchoolSetting;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', ['school' => SchoolSetting::current(), 'counts' => AdmissionEnquiry::query()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status'), 'published' => Announcement::published()->count(), 'recent' => AdmissionEnquiry::query()->latest('id')->limit(5)->get()]);
    }
}
