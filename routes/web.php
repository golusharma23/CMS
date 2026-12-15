<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyAdmin\ComplaintController as CompanyAdminComplaintController;
use App\Http\Controllers\CompanyAdmin\ServiceController as CompanyAdminServiceController;
use App\Http\Controllers\CompanyAdmin\TechnicianController as CompanyAdminTechnicianController;
use App\Http\Controllers\Staff\ComplaintController as StaffComplaintController;
use App\Http\Controllers\SuperAdmin\CompanyController;
use App\Http\Controllers\User\ComplaintController as UserComplaintController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Auth routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Super Admin routes
Route::middleware(['auth', 'role:super_admin'])
    ->prefix('super-admin')
    ->name('super-admin.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('theme.index');
        })->name('dashboard');

        Route::get('/companies', [CompanyController::class, 'index'])->name('companies.index');
        Route::get('/companies/create', [CompanyController::class, 'create'])->name('companies.create');
        Route::post('/companies', [CompanyController::class, 'store'])->name('companies.store');
        Route::patch('/companies/{company}/status', [CompanyController::class, 'updateStatus'])->name('companies.status');
        Route::get('/companies/{company}', [CompanyController::class, 'show'])->name('companies.show');

        // On-demand user view (tabhi load hoga jab Super Admin is page par click karega)
        Route::get('/users', [CompanyController::class, 'users'])->name('users.index');
    });

// Company Admin routes (Super Admin bhi access kar sakta hai)
Route::middleware(['auth', 'role:super_admin,company_admin'])
    ->prefix('company-admin')
    ->name('company-admin.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('theme.index');
        })->name('dashboard');

        Route::get('/services', [CompanyAdminServiceController::class, 'index'])->name('services.index');
        Route::get('/technicians', [CompanyAdminTechnicianController::class, 'index'])->name('technicians.index');
        Route::get('/complaints', [CompanyAdminComplaintController::class, 'index'])->name('complaints.index');
    });

// Staff (Technician) routes
Route::middleware(['auth', 'role:staff'])
    ->prefix('staff')
    ->name('staff.')
    ->group(function () {
        Route::get('/dashboard', [StaffComplaintController::class, 'index'])->name('dashboard');
        Route::patch('/complaints/{complaint}/status', [StaffComplaintController::class, 'updateStatus'])->name('complaints.status');
    });

// End User routes
Route::middleware(['auth', 'role:user'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {
        Route::get('/dashboard', [UserComplaintController::class, 'index'])->name('dashboard');
        Route::post('/complaints', [UserComplaintController::class, 'store'])->name('complaints.store');
    });
