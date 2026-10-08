<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\SchoolSetting;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('home', ['school' => SchoolSetting::current(), 'announcements' => Announcement::published()->orderByDesc('published_at')->orderByDesc('id')->limit(3)->get()]);
    }

    public function page(string $page): View
    {
        abort_unless(in_array($page, ['about', 'academics', 'school-life', 'admissions', 'contact', 'privacy'], true), 404);

        return view('pages.'.$page, ['school' => SchoolSetting::current()]);
    }

    public function level(string $level): View
    {
        $data = config('school.levels.'.$level);
        abort_unless(is_array($data), 404);
        $school = SchoolSetting::current();
        abort_unless(count(array_intersect($data['grades'], $school['enabled_grades'])) > 0, 404);

        return view('pages.level', ['school' => $school, 'level' => $data]);
    }

    public function news(): View
    {
        return view('pages.news', ['school' => SchoolSetting::current(), 'announcements' => Announcement::published()->orderByDesc('published_at')->orderByDesc('id')->paginate(9)]);
    }

    public function announcement(Announcement $announcement): View
    {
        abort_unless($announcement->published_at && $announcement->published_at->lte(now()), 404);

        return view('pages.announcement', ['school' => SchoolSetting::current(), 'announcement' => $announcement]);
    }

    public function thanks(): View
    {
        return view('pages.thanks', ['school' => SchoolSetting::current()]);
    }
}
