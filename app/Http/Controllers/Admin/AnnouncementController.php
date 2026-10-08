<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaveAnnouncementRequest;
use App\Models\Announcement;
use App\Models\SchoolSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        return view('admin.announcements.index', ['school' => SchoolSetting::current(), 'announcements' => Announcement::query()->latest('id')->paginate(20)]);
    }

    public function create(): View
    {
        return view('admin.announcements.form', ['school' => SchoolSetting::current(), 'announcement' => new Announcement]);
    }

    public function store(SaveAnnouncementRequest $request): RedirectResponse
    {
        Announcement::create($request->validated());

        return to_route('admin.announcements.index')->with('status', 'Announcement saved.');
    }

    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.form', ['school' => SchoolSetting::current(), 'announcement' => $announcement]);
    }

    public function update(SaveAnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $announcement->update($request->validated());

        return to_route('admin.announcements.index')->with('status', 'Announcement updated.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        return to_route('admin.announcements.index')->with('status', 'Announcement deleted.');
    }
}
