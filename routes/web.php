<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\User;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\RoomController as AdminRoomController;
use App\Http\Controllers\Admin\TenantController as AdminTenantController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;

// User Controllers
use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\User\UserAnnouncementController;
use App\Http\Controllers\User\UserPaymentController;
use App\Http\Controllers\User\UserRoomController;
use App\Http\Controllers\User\UserProfileController;

// Auth Controllers
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    // Login
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);

    // Register
    Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [RegisterController::class, 'register']);

    // Password reset placeholder
    Route::get('password/reset', function () {
        return "Password reset not implemented yet";
    })->name('password.request');

    // AJAX: Check if email belongs to admin
    Route::get('/check-admin', [LoginController::class, 'checkAdmin']);
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    Route::resource('/rooms', AdminRoomController::class);
    Route::resource('/tenants', AdminTenantController::class);
    Route::resource('/payments', AdminPaymentController::class);
    Route::resource('/announcements', AdminAnnouncementController::class);
});

/*
|--------------------------------------------------------------------------
| User Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('user.dashboard');
    Route::get('/announcements', [UserAnnouncementController::class, 'index'])->name('user.announcements');
    Route::get('/payments', [UserPaymentController::class, 'index'])->name('user.payments');
    Route::get('/room-info', [UserRoomController::class, 'index'])->name('user.roominfo');
    Route::get('/profile', [UserProfileController::class, 'index'])->name('user.profile');
});
