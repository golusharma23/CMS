<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyAdmin\ComplaintController as CompanyAdminComplaintController;
use App\Http\Controllers\CompanyAdmin\CustomerController as CompanyAdminCustomerController;
use App\Http\Controllers\CompanyAdmin\ProfileController as CompanyAdminProfileController;
use App\Http\Controllers\CompanyAdmin\ServiceController as CompanyAdminServiceController;
use App\Http\Controllers\CompanyAdmin\TechnicianController as CompanyAdminTechnicianController;
use App\Http\Controllers\Staff\ComplaintController as StaffComplaintController;
use App\Http\Controllers\SuperAdmin\CompanyController as SuperAdminCompanyController;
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
        Route::get('/dashboard', [SuperAdminCompanyController::class, 'index'])->name('dashboard');
        Route::get('/companies', function () { $companies = \Illuminate\Support\Facades\Schema::hasTable('companies') ? \App\Models\Company::orderByDesc('id')->get() : collect(); return view('super-admin.companies.index', compact('companies')); })->name('companies.index');
        Route::get('/companies/create', [SuperAdminCompanyController::class, 'create'])->name('companies.create');
        Route::patch('/companies/{company}/status', function (\Illuminate\Http\Request $request, $companyId) {
            $validated = $request->validate([
                'status' => ['required', 'in:active,inactive,suspended'],
            ]);
            $company = \App\Models\Company::findOrFail($companyId);
            $company->update(['status' => $validated['status']]);
            return back()->with('success', 'Company status updated successfully.');
        })->name('companies.status');
        Route::get('/companies/{company}', [SuperAdminCompanyController::class, 'show'])->name('companies.show');
        Route::post('/companies', [SuperAdminCompanyController::class, 'store'])->name('companies.store');
        Route::patch('/companies/{company}', [SuperAdminCompanyController::class, 'update'])->name('companies.update');
        Route::delete('/companies/{company}', [SuperAdminCompanyController::class, 'destroy'])->name('companies.destroy');
        Route::patch('/companies/{company}/members/{user}', [SuperAdminCompanyController::class, 'updateMember'])->name('companies.members.update');
        Route::get('/users', [SuperAdminCompanyController::class, 'users'])->name('users.index');
        Route::get('/profile', [SuperAdminCompanyController::class, 'profile'])->name('profile.edit');
        Route::patch('/profile', [SuperAdminCompanyController::class, 'updateProfile'])->name('profile.update');
        Route::post('/platform-logo', [SuperAdminCompanyController::class, 'uploadPlatformLogo'])->name('platform-logo.update');
    });

// Company Admin routes (Super Admin bhi access kar sakta hai)
Route::middleware(['auth', 'role:super_admin,company_admin'])
    ->prefix('company-admin')
    ->name('company-admin.')
    ->group(function () {
        Route::get('/dashboard', function () { $company = null; if (auth()->check() && \Illuminate\Support\Facades\Schema::hasTable('companies')) { $cid = auth()->user()->company_id ?? null; if ($cid) { $company = \App\Models\Company::find($cid); } elseif (method_exists(auth()->user(), 'company')) { $company = auth()->user()->company; } } return view('company-admin.dashboard', compact('company')); })->name('dashboard');

        // Company Profile & Logo
        Route::get('/profile', [CompanyAdminProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [CompanyAdminProfileController::class, 'update'])->name('profile.update');

        // Services
        Route::get('/services', [CompanyAdminServiceController::class, 'index'])->name('services.index');
        Route::post('/services', [CompanyAdminServiceController::class, 'store'])->name('services.store');
        Route::patch('/services/{service}', [CompanyAdminServiceController::class, 'update'])->name('services.update');
        Route::delete('/services/{service}', [CompanyAdminServiceController::class, 'destroy'])->name('services.destroy');

        // Employees / Staff
        Route::get('/employees', [CompanyAdminTechnicianController::class, 'index'])->name('employees.index');
        Route::post('/employees', [CompanyAdminTechnicianController::class, 'store'])->name('employees.store');
        Route::patch('/employees/{user}', [CompanyAdminTechnicianController::class, 'updateServices'])->name('employees.update');
        Route::delete('/employees/{user}', [CompanyAdminTechnicianController::class, 'destroy'])->name('employees.destroy');
        Route::redirect('/technicians', '/company-admin/employees')->name('technicians.index');

        // Customers / Users
        Route::get('/customers', [CompanyAdminCustomerController::class, 'index'])->name('customers.index');
        Route::post('/customers', [CompanyAdminCustomerController::class, 'store'])->name('customers.store');
        Route::patch('/customers/{user}', [CompanyAdminCustomerController::class, 'update'])->name('customers.update');
        Route::delete('/customers/{user}', [CompanyAdminCustomerController::class, 'destroy'])->name('customers.destroy');

        // Complaints
        Route::get('/complaints', [CompanyAdminComplaintController::class, 'index'])->name('complaints.index');
        Route::patch('/complaints/{complaint}/assign', [CompanyAdminComplaintController::class, 'assign'])->name('complaints.assign');
        Route::patch('/complaints/{complaint}/status', [CompanyAdminComplaintController::class, 'updateStatus'])->name('complaints.status');
    });

// Staff (Employee) routes
Route::middleware(['auth', 'role:staff'])
    ->prefix('staff')
    ->name('staff.')
    ->group(function () {
        Route::get('/dashboard', [StaffComplaintController::class, 'index'])->name('dashboard');
        Route::patch('/complaints/{complaint}/status', [StaffComplaintController::class, 'updateStatus'])->name('complaints.status');
        Route::post('/complaints/{complaint}/escalate', [StaffComplaintController::class, 'escalate'])->name('complaints.escalate');
    });

// End User routes
Route::middleware(['auth', 'role:user'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {
        Route::get('/dashboard', [UserComplaintController::class, 'index'])->name('dashboard');
        Route::post('/complaints', [UserComplaintController::class, 'store'])->name('complaints.store');
        Route::patch('/complaints/{complaint}', [UserComplaintController::class, 'update'])->name('complaints.update');
        Route::post('/complaints/{complaint}/follow-up', [UserComplaintController::class, 'followUp'])->name('complaints.followUp');
    });
