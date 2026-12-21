<?php

use App\Http\Controllers\CompanyProfileController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SuperAdmin\CompanyAdminController;
use App\Http\Controllers\SuperAdmin\CompanyController;
use App\Http\Controllers\SuperAdmin\DashboardController as SuperAdminDashboardController;
use App\Http\Controllers\SuperAdmin\ProfileController as SuperAdminProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'))->name('home');
Route::get('/signup', fn () => redirect()->route('register'))->name('signup');

Route::middleware(['auth', 'valid_session'])->group(function () {
    Route::get('/session/status', fn () => response()->json(['authenticated' => true]))->name('session.status');

    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Company Settings / Company Profile (strictly scoped to Company ADMIN)
    Route::get('/company/profile', [CompanyProfileController::class, 'edit'])->name('company.profile.edit');
    Route::put('/company/profile', [CompanyProfileController::class, 'update'])->name('company.profile.update');

    // Company Admin User Management (strictly scoped to Company ADMIN)
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::patch('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
    Route::patch('/users/{user}/activate', [UserController::class, 'activate'])->name('users.activate');
    Route::patch('/users/{user}/deactivate', [UserController::class, 'deactivate'])->name('users.deactivate');
    Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    // Platform Super Admin
    Route::middleware('super_admin')->prefix('super-admin')->name('super-admin.')->group(function () {
        Route::get('/', fn () => redirect()->route('super-admin.dashboard'));
        Route::get('/dashboard', [SuperAdminDashboardController::class, 'index'])->name('dashboard');

        // 1. Companies / Tenants Management (View, Activate/Deactivate, Delete)
        Route::get('/companies', [CompanyController::class, 'index'])->name('companies.index');
        Route::get('/companies/{company}', [CompanyController::class, 'show'])->name('companies.show');
        Route::patch('/companies/{company}/activate', [CompanyController::class, 'activate'])->name('companies.activate');
        Route::patch('/companies/{company}/deactivate', [CompanyController::class, 'deactivate'])->name('companies.deactivate');
        Route::delete('/companies/{company}', [CompanyController::class, 'destroy'])->name('companies.destroy');

        // 2. Company Admins Management
        Route::get('/company-admins', [CompanyAdminController::class, 'index'])->name('company-admins.index');
        Route::get('/company-admins/create', [CompanyAdminController::class, 'create'])->name('company-admins.create');
        Route::post('/company-admins', [CompanyAdminController::class, 'store'])->name('company-admins.store');
        Route::get('/company-admins/{user}/edit', [CompanyAdminController::class, 'edit'])->name('company-admins.edit');
        Route::put('/company-admins/{user}', [CompanyAdminController::class, 'update'])->name('company-admins.update');
        Route::patch('/company-admins/{user}/reset-password', [CompanyAdminController::class, 'resetPassword'])->name('company-admins.reset-password');
        Route::patch('/company-admins/{user}/activate', [CompanyAdminController::class, 'activate'])->name('company-admins.activate');
        Route::patch('/company-admins/{user}/deactivate', [CompanyAdminController::class, 'deactivate'])->name('company-admins.deactivate');
        Route::delete('/company-admins/{user}', [CompanyAdminController::class, 'destroy'])->name('company-admins.destroy');

        // Super Admin Own Profile
        Route::get('/profile', [SuperAdminProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [SuperAdminProfileController::class, 'update'])->name('profile.update');
    });
});

require __DIR__.'/auth.php';
