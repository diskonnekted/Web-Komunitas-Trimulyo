<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CommunityController as AdminCommunityController;
use App\Http\Controllers\Admin\ActivityController as AdminActivityController;
use App\Http\Controllers\Admin\MemberController as AdminMemberController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\StatisticsController as AdminStatisticsController;
use App\Http\Controllers\ActivityRegistrationController;
use Illuminate\Support\Facades\Artisan;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::resource('communities', CommunityController::class)->only(['index', 'show']);
Route::resource('activities', ActivityController::class)->only(['index', 'show']);
Route::post('activities/{activity}/register', [ActivityRegistrationController::class, 'store'])->name('activities.register')->middleware('auth');
Route::get('/location', [App\Http\Controllers\LocationController::class, 'index'])->name('location.index');
Route::resource('news', NewsController::class)->only(['index', 'show']);
Route::get('/courses/{course:slug}', [App\Http\Controllers\CourseController::class, 'show'])->name('courses.show');
Route::get('/courses/{course:slug}/learn/{lesson:slug}', [App\Http\Controllers\CourseController::class, 'learn'])->name('courses.learn');
Route::get('/courses/{course:slug}/lms', [App\Http\Controllers\CourseController::class, 'lms'])->name('courses.lms');
Route::get('/courses/{course:slug}/lms/{lesson:slug}', [App\Http\Controllers\CourseController::class, 'lmsLearn'])->name('courses.lms.learn');

Route::middleware(['auth'])->prefix('admin/courses')->name('admin.courses.')->group(function () {
    Route::get('/{course:slug}/manage', [App\Http\Controllers\Admin\CourseAdminController::class, 'index'])->name('manage');
    Route::post('/{course:slug}/manage/sections', [App\Http\Controllers\Admin\CourseAdminController::class, 'storeSection'])->name('sections.store');
    Route::put('/{course:slug}/manage/sections/{section}', [App\Http\Controllers\Admin\CourseAdminController::class, 'updateSection'])->name('sections.update');
    Route::delete('/{course:slug}/manage/sections/{section}', [App\Http\Controllers\Admin\CourseAdminController::class, 'destroySection'])->name('sections.destroy');
    Route::post('/{course:slug}/manage/sections/reorder', [App\Http\Controllers\Admin\CourseAdminController::class, 'reorderSections'])->name('sections.reorder');

    Route::post('/{course:slug}/manage/lessons', [App\Http\Controllers\Admin\CourseAdminController::class, 'storeLesson'])->name('lessons.store');
    Route::put('/{course:slug}/manage/lessons/{lesson}', [App\Http\Controllers\Admin\CourseAdminController::class, 'updateLesson'])->name('lessons.update');
    Route::delete('/{course:slug}/manage/lessons/{lesson}', [App\Http\Controllers\Admin\CourseAdminController::class, 'destroyLesson'])->name('lessons.destroy');
    Route::post('/{course:slug}/manage/lessons/reorder', [App\Http\Controllers\Admin\CourseAdminController::class, 'reorderLessons'])->name('lessons.reorder');
});
Route::get('/galleries', [App\Http\Controllers\GalleryController::class, 'index'])->name('galleries.index');

// Breeze Default Dashboard (User Dashboard - optional, or redirect to admin)
Route::get('/dashboard', function () {
    if (auth()->user()->isSuperAdmin() || auth()->user()->isCommunityAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Admin Routes
Route::middleware(['auth', 'verified', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/statistics', [AdminStatisticsController::class, 'index'])->name('statistics.index');
    Route::post('/statistics/clear-demo', [AdminStatisticsController::class, 'clearDemo'])->name('statistics.clear_demo');
    
    // Community Management
    Route::resource('communities', AdminCommunityController::class);
    Route::delete('communities-bulk-destroy', [AdminCommunityController::class, 'bulkDestroy'])->name('communities.bulk_destroy');
    Route::delete('communities/{community}/galleries/{gallery}', [AdminCommunityController::class, 'destroyGallery'])->name('communities.galleries.destroy');
    Route::delete('communities/{community}/image', [AdminCommunityController::class, 'destroyImage'])->name('communities.image.destroy');
    Route::delete('communities/{community}/awards/{award}', [AdminCommunityController::class, 'destroyAward'])->name('communities.awards.destroy');
    
    // Activity Management
    Route::resource('activities', AdminActivityController::class);
    Route::post('activities/{activity}/registrations', [AdminActivityController::class, 'storeRegistration'])->name('activities.registrations.store');
    
    // Member Management
    Route::resource('members', AdminMemberController::class);

    // Course Management
    Route::resource('courses', App\Http\Controllers\Admin\CourseController::class);
    
    // News Management (Super Admin only - but middleware handled in controller)
    Route::resource('news', AdminNewsController::class);

    // Settings
    Route::get('/settings', [App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings', [App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('settings.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
