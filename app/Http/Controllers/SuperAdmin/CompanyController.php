<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CompanyController extends Controller
{
    private const NAME_REGEX = '/^[\pL\s.\'-]+$/u';
    private const MOBILE_REGEX = '/^[0-9+\-\s]{10,15}$/';
    private const CODE_REGEX = '/^[A-Za-z0-9_-]+$/';

    public function index()
    {
        $companies = Company::withCount([
            'services',
            'users as technicians_count' => fn ($query) => $query->where('role', 'staff'),
        ])->latest()->get();

        return view('super-admin.companies.index', compact('companies'));
    }

    public function show(Company $company)
    {
        $companyAdmin = User::where('company_id', $company->id)
            ->where('role', 'company_admin')
            ->first();

        return view('super-admin.companies.show', compact('company', 'companyAdmin'));
    }

    public function create()
    {
        return view('super-admin.companies.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name'   => ['required', 'string', 'min:2', 'max:150', 'regex:' . self::NAME_REGEX],
            'company_code'   => ['required', 'string', 'min:2', 'max:100', 'regex:' . self::CODE_REGEX, 'unique:companies,company_code'],
            'vendor_code'    => ['nullable', 'string', 'min:2', 'max:100', 'regex:' . self::CODE_REGEX, 'unique:companies,vendor_code'],
            'company_email'  => ['nullable', 'email:rfc,dns', 'max:191'],
            'company_phone'  => ['nullable', 'string', 'regex:' . self::MOBILE_REGEX],
            'status'         => ['nullable', 'in:active,inactive,suspended'],
            'max_services'   => ['nullable', 'integer', 'min:0'],
            'max_technicians'=> ['nullable', 'integer', 'min:0'],
            'unlimited_users'=> ['nullable', 'boolean'],
            'max_users'      => ['nullable', 'integer', 'min:1'],
            'admin_name'     => ['required', 'string', 'min:2', 'max:150', 'regex:' . self::NAME_REGEX],
            'admin_email'    => ['required', 'email:rfc,dns', 'max:191', 'unique:users,email'],
            'admin_password' => ['required', 'string', 'min:6'],
        ], [
            'company_name.required'  => 'Company name is required.',
            'company_name.regex'     => 'Company name must contain letters only.',
            'company_code.required'  => 'Company code is required.',
            'company_code.regex'     => 'Company code may only contain letters, numbers, hyphens, and underscores.',
            'company_code.unique'    => 'This company code is already in use.',
            'vendor_code.regex'      => 'Invalid Vendor ID format.',
            'vendor_code.unique'     => 'This Vendor ID is already registered.',
            'company_email.email'    => 'Invalid contact email address.',
            'company_phone.regex'    => 'Invalid mobile number.',
            'admin_name.required'    => 'Admin name is required.',
            'admin_name.regex'       => 'Admin name must contain letters only.',
            'admin_email.required'   => 'Admin email is required.',
            'admin_email.email'      => 'Invalid admin email address.',
            'admin_email.unique'     => 'This email address is already registered.',
            'admin_password.required'=> 'Admin password is required.',
            'admin_password.min'     => 'Password must be at least 6 characters.',
        ]);

        DB::transaction(function () use ($validated) {
            $company = Company::create([
                'name'            => trim($validated['company_name']),
                'company_code'    => trim($validated['company_code']),
                'vendor_code'     => isset($validated['vendor_code']) ? trim($validated['vendor_code']) : null,
                'contact_email'   => isset($validated['company_email']) ? trim($validated['company_email']) : null,
                'contact_phone'   => isset($validated['company_phone']) ? trim($validated['company_phone']) : null,
                'max_services'    => $validated['max_services'] ?? 0,
                'max_technicians' => $validated['max_technicians'] ?? 0,
                'unlimited_users' => $validated['unlimited_users'] ?? true,
                'max_users'       => $validated['max_users'] ?? null,
                'status'          => $validated['status'] ?? 'active',
            ]);

            User::create([
                'company_id' => $company->id,
                'name'       => trim($validated['admin_name']),
                'email'      => trim($validated['admin_email']),
                'password'   => Hash::make($validated['admin_password']),
                'role'       => 'company_admin',
                'mobile'     => isset($validated['company_phone']) ? trim($validated['company_phone']) : null,
                'vendor_id'  => isset($validated['vendor_code']) ? trim($validated['vendor_code']) : null,
                'status'     => 'active',
            ]);
        });

        return redirect()
            ->route('super-admin.companies.index')
            ->with('success', 'Company and company admin created.');
    }

    public function updateStatus(Request $request, Company $company)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:active,inactive,suspended'],
        ]);

        $company->update([
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Company status updated.');
    }

    public function users()
    {
        $users = User::with('company')->latest()->get();

        return view('super-admin.users.index', compact('users'));
    }

    public function updateQuota(Request $request, Company $company)
    {
        $currentServices = $company->services()->count();
        $currentTechnicians = $company->users()->where('role', 'staff')->count();

        $validated = $request->validate([
            'max_services'    => ['required', 'integer', 'min:' . $currentServices],
            'max_technicians' => ['required', 'integer', 'min:' . $currentTechnicians],
            'unlimited_users' => ['nullable', 'boolean'],
            'max_users'       => ['nullable', 'integer', 'min:1'],
            'status'          => ['required', 'in:active,inactive,suspended'],
        ]);

        $company->update([
            'max_services'    => $validated['max_services'],
            'max_technicians' => $validated['max_technicians'],
            'unlimited_users' => $validated['unlimited_users'] ?? true,
            'max_users'       => $validated['max_users'] ?? null,
            'status'          => $validated['status'],
        ]);

        return back()->with('success', 'Company quota and status updated.');
    }
}
