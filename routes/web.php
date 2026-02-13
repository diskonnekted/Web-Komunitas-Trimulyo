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

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::resource('communities', CommunityController::class)->only(['index', 'show']);
Route::resource('activities', ActivityController::class)->only(['index', 'show']);
Route::resource('news', NewsController::class)->only(['index', 'show']);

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
    
    // Community Management
    Route::resource('communities', AdminCommunityController::class);
    
    // Activity Management
    Route::resource('activities', AdminActivityController::class);
    
    // Member Management
    Route::resource('members', AdminMemberController::class);
    
    // News Management (Super Admin only - but middleware handled in controller)
    Route::resource('news', AdminNewsController::class);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
