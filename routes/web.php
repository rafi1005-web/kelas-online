<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RegistrantController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

// Landing page (pengunjung)
Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/kelas/{course:slug}', [LandingController::class, 'show'])->name('courses.show');
Route::post('/kelas/{course:slug}/daftar', [RegistrationController::class, 'store'])->name('courses.register');

// Login admin
Route::get('/admin/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/admin/login', [LoginController::class, 'login'])->name('login.store');

// Dashboard admin (hanya setelah login)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('courses', CourseController::class)->except('show');

    Route::get('registrations', [RegistrantController::class, 'index'])->name('registrations.index');
    Route::get('registrations/export', [RegistrantController::class, 'export'])->name('registrations.export');
    Route::patch('registrations/{registration}', [RegistrantController::class, 'update'])->name('registrations.update');
});