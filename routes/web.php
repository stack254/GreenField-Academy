<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/academics/{level}', [PageController::class, 'level'])->name('academics.level');
Route::get('/news', [PageController::class, 'news'])->name('news');
Route::get('/news/{announcement}', [PageController::class, 'announcement'])->name('news.show');
Route::get('/admissions/thank-you', [PageController::class, 'thanks'])->name('admissions.thanks');
Route::post('/admissions/enquiries', [EnquiryController::class, 'store'])->middleware('throttle:enquiries')->name('enquiries.store');
Route::middleware('guest')->group(function (): void {
    Route::get('/admin/login', [Admin\AuthController::class, 'create'])->name('admin.login');
    Route::post('/admin/login', [Admin\AuthController::class, 'store'])->middleware('throttle:staff-login')->name('admin.login.store');
});
Route::post('/admin/logout', [Admin\AuthController::class, 'destroy'])->middleware('auth')->name('admin.logout');
Route::prefix('admin')->name('admin.')->middleware(['auth', 'auth.session', 'can:manage-school'])->group(function (): void {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');
    Route::resource('enquiries', Admin\EnquiryController::class)->only(['index', 'show', 'update', 'destroy']);
    Route::resource('announcements', Admin\AnnouncementController::class)->except('show');
    Route::get('/settings', [Admin\SettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [Admin\SettingController::class, 'update'])->name('settings.update');
});
Route::get('/{page}', [PageController::class, 'page'])->whereIn('page', ['about', 'academics', 'school-life', 'admissions', 'contact', 'privacy'])->name('page');
