<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Complaint;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CompanyController extends Controller
{
    private function getPlatformLogoPath(): ?string
    {
        foreach (['png', 'jpg', 'jpeg', 'webp', 'svg'] as $ext) {
            if (Storage::disk('public')->exists("platform/cms-logo.$ext")) {
                return "platform/cms-logo.$ext";
            }
        }
        return null;
    }

    private function buildCounts($companies): array
    {
        return [
            'companies' => $companies->count(),
            'services' => Schema::hasTable('services') ? Service::count() : 0,
            'employees' => (Schema::hasTable('users') && Schema::hasColumn('users', 'role'))
                ? User::whereIn('role', ['staff', 'technician'])->count() : 0,
            'customers' => (Schema::hasTable('users') && Schema::hasColumn('users', 'role'))
                ? User::where('role', 'user')->count() : 0,
            'complaints' => Schema::hasTable('complaints') ? Complaint::count() : 0,
        ];
    }

    private function buildCompanyDetails(?Company $company): array
    {
        if (!$company) {
            return [
                'admins' => collect(),
                'services' => collect(),
                'employees' => collect(),
                'customers' => collect(),
                'complaints' => collect(),
            ];
        }

        $cid = (int) $company->id;

        $admins = (Schema::hasTable('users') && Schema::hasColumn('users', 'company_id'))
            ? User::where('company_id', $cid)->where('role', 'company_admin')->get()
            : collect();

        $services = (Schema::hasTable('services') && Schema::hasColumn('services', 'company_id'))
            ? Service::where('company_id', $cid)->latest()->get()
            : collect();

        $employees = (Schema::hasTable('users') && Schema::hasColumn('users', 'company_id'))
            ? User::where('company_id', $cid)->whereIn('role', ['staff', 'technician'])->latest()->get()
            : collect();

        $customers = (Schema::hasTable('users') && Schema::hasColumn('users', 'company_id'))
            ? User::where('company_id', $cid)->where('role', 'user')->latest()->get()
            : collect();

        $complaints = (Schema::hasTable('complaints') && Schema::hasColumn('complaints', 'company_id'))
            ? Complaint::where('company_id', $cid)->latest()->get()
            : collect();

        return compact('admins', 'services', 'employees', 'customers', 'complaints');
    }

    private function buildPerCompanyStats($companies): array
    {
        $map = [];
        foreach ($companies as $comp) {
            $cid = (int) $comp->id;
            $map[$cid] = [
                'services' => (Schema::hasTable('services') && Schema::hasColumn('services', 'company_id'))
                    ? Service::where('company_id', $cid)->count() : 0,
                'employees' => (Schema::hasTable('users') && Schema::hasColumn('users', 'company_id'))
                    ? User::where('company_id', $cid)->whereIn('role', ['staff', 'technician'])->count() : 0,
                'customers' => (Schema::hasTable('users') && Schema::hasColumn('users', 'company_id'))
                    ? User::where('company_id', $cid)->where('role', 'user')->count() : 0,
                'complaints' => (Schema::hasTable('complaints') && Schema::hasColumn('complaints', 'company_id'))
                    ? Complaint::where('company_id', $cid)->count() : 0,
            ];
        }
        return $map;
    }

    public function index(Request $request)
    {
        $companies = Schema::hasTable('companies') ? Company::latest()->get() : collect();
        $platformLogo = $this->getPlatformLogoPath();
        $counts = $this->buildCounts($companies);
        $perCompanyStats = $this->buildPerCompanyStats($companies);

        $selectedCompany = null;
        if ($request->filled('company_id')) {
            $selectedCompany = Company::find((int) $request->input('company_id'));
        } elseif ($companies->isNotEmpty()) {
            $selectedCompany = $companies->first();
        }

        $details = $this->buildCompanyDetails($selectedCompany);
        $openCreate = false;

        return view('super-admin.dashboard', compact(
            'companies',
            'platformLogo',
            'counts',
            'perCompanyStats',
            'selectedCompany',
            'details',
            'openCreate'
        ));
    }

    public function create()
    {
        $companies = Schema::hasTable('companies') ? Company::latest()->get() : collect();
        $platformLogo = $this->getPlatformLogoPath();

        return view('super-admin.companies.create', compact('companies', 'platformLogo'));
    }
    public function show(\Illuminate\Http\Request $request, $company)
    {
        $companyModel = $company instanceof \App\Models\Company
            ? $company
            : \App\Models\Company::findOrFail($company);

        $companyId = (int) $companyModel->id;

        $services = \Illuminate\Support\Facades\Schema::hasTable('services')
            ? \App\Models\Service::where('company_id', $companyId)->latest()->get()
            : collect();

        $employees = \Illuminate\Support\Facades\Schema::hasTable('users')
            ? \App\Models\User::where('company_id', $companyId)->whereIn('role', ['staff', 'employee', 'technician'])->orderByDesc('id')->get()
            : collect();

        $customers = \Illuminate\Support\Facades\Schema::hasTable('users')
            ? \App\Models\User::where('company_id', $companyId)->whereIn('role', ['user', 'customer'])->orderByDesc('id')->get()
            : collect();

        $complaints = \Illuminate\Support\Facades\Schema::hasTable('complaints')
            ? \App\Models\Complaint::where('company_id', $companyId)->latest()->get()
            : collect();

        return view('super-admin.companies.show', [
            'company' => $companyModel,
            'services' => $services,
            'employees' => $employees,
            'customers' => $customers,
            'complaints' => $complaints,
        ]);
    }

    public function users(\Illuminate\Http\Request $request)
    {
        $companies = Schema::hasTable('companies') ? Company::pluck('name', 'id')->all() : [];
        $platformLogo = $this->getPlatformLogoPath();

        if (!Schema::hasTable('users')) {
            $users = collect();
            return view('super-admin.users.index', compact('users', 'companies', 'platformLogo'));
        }

        $query = User::query()->latest();
        $roleParam = strtolower(trim((string) $request->query('role', '')));

        if ($roleParam !== '') {
            $rolesToMatch = match ($roleParam) {
                'employee', 'employees', 'staff' => ['staff', 'employee', 'employees'],
                'customer', 'customers', 'user' => ['user', 'customer', 'customers'],
                'company_admin', 'company-admin', 'admin' => ['company_admin', 'company-admin', 'admin'],
                'super_admin', 'super-admin' => ['super_admin', 'super-admin'],
                default => [$roleParam],
            };
            $query->whereIn(\Illuminate\Support\Facades\DB::raw('LOWER(role)'), $rolesToMatch);
        }

        $users = $query->get();

        return view('super-admin.users.index', compact('users', 'companies', 'platformLogo'));
    }

    public function profile(Request $request)
    {
        $admin = $request->user();
        $platformLogo = $this->getPlatformLogoPath();
        return view('super-admin.profile', compact('admin', 'platformLogo'));
    }

    public function updateProfile(Request $request)
    {
        $admin = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $admin->id],
            'phone' => ['nullable', 'string', 'max:40'],
            'password' => ['nullable', 'string', 'min:6'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'cms_logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
        ]);

        $admin->name = trim($validated['name']);
        $admin->email = trim($validated['email']);
        if (!empty($validated['password'])) {
            $admin->password = Hash::make($validated['password']);
        }
        if (array_key_exists('phone', $validated)) {
            if (Schema::hasColumn('users', 'phone')) {
                $admin->phone = $validated['phone'];
            }
            if (Schema::hasColumn('users', 'mobile')) {
                $admin->mobile = $validated['phone'];
            }
        }
        if ($request->hasFile('avatar') && Schema::hasColumn('users', 'avatar')) {
            $admin->avatar = $request->file('avatar')->store('admin-avatars', 'public');
        }
        $admin->save();

        if ($request->hasFile('cms_logo')) {
            foreach (['png', 'jpg', 'jpeg', 'webp', 'svg'] as $ext) {
                Storage::disk('public')->delete("platform/cms-logo.$ext");
            }
            $ext = strtolower($request->file('cms_logo')->getClientOriginalExtension() ?: 'png');
            $request->file('cms_logo')->storeAs('platform', "cms-logo.$ext", 'public');
        }

        return back()->with('success', 'Super Admin profile & settings updated.');
    }

    public function uploadPlatformLogo(Request $request)
    {
        $request->validate([
            'cms_logo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
        ]);

        foreach (['png', 'jpg', 'jpeg', 'webp', 'svg'] as $ext) {
            Storage::disk('public')->delete("platform/cms-logo.$ext");
        }

        $ext = strtolower($request->file('cms_logo')->getClientOriginalExtension() ?: 'png');
        $request->file('cms_logo')->storeAs('platform', "cms-logo.$ext", 'public');

        return back()->with('success', 'CMS logo updated.');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name' => ['required_without:name', 'nullable', 'string', 'max:255'],
            'name' => ['required_without:company_name', 'nullable', 'string', 'max:255'],
            'company_code' => ['nullable', 'string', 'max:50'],
            'company_email' => ['nullable', 'email', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'company_phone' => ['nullable', 'string', 'max:40'],
            'phone' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:1000'],
            'status' => ['nullable', 'in:active,inactive,suspended'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'admin_name' => ['nullable', 'string', 'max:255'],
            'admin_email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'admin_password' => ['nullable', 'string', 'min:6'],
        ]);

        $companyName = trim((string) ($validated['company_name'] ?? $validated['name'] ?? ''));
        $companyEmail = $validated['company_email'] ?? $validated['email'] ?? null;
        $companyPhone = $validated['company_phone'] ?? $validated['phone'] ?? null;

        $company = \Illuminate\Support\Facades\DB::transaction(function () use ($request, $validated, $companyName, $companyEmail, $companyPhone) {
            $company = new Company();
            $company->name = $companyName;

            if (Schema::hasColumn('companies', 'company_code')) {
                $code = trim((string) ($validated['company_code'] ?? ''));
                $company->company_code = $code !== '' ? strtoupper($code) : ('CMP-' . strtoupper(Str::random(6)));
            } elseif (Schema::hasColumn('companies', 'code')) {
                $code = trim((string) ($validated['company_code'] ?? ''));
                $company->code = $code !== '' ? strtoupper($code) : ('CMP-' . strtoupper(Str::random(6)));
            }

            if (Schema::hasColumn('companies', 'email')) {
                $company->email = $companyEmail;
            }
            if (Schema::hasColumn('companies', 'phone')) {
                $company->phone = $companyPhone;
            }
            if (Schema::hasColumn('companies', 'address') && array_key_exists('address', $validated)) {
                $company->address = $validated['address'];
            }
            if (Schema::hasColumn('companies', 'status')) {
                $company->status = $validated['status'] ?? 'active';
            }
            if ($request->hasFile('logo') && Schema::hasColumn('companies', 'logo')) {
                $company->logo = $request->file('logo')->store('company-logos', 'public');
            }
            $company->save();

            if (!empty($validated['admin_email'])) {
                $admin = new User();
                $admin->name = !empty($validated['admin_name']) ? trim($validated['admin_name']) : ($company->name . ' Admin');
                $admin->email = trim($validated['admin_email']);
                $admin->password = Hash::make(!empty($validated['admin_password']) ? $validated['admin_password'] : 'Password@123');
                if (Schema::hasColumn('users', 'role')) {
                    $admin->role = 'company_admin';
                }
                if (Schema::hasColumn('users', 'status')) {
                    $admin->status = 'active';
                }
                if (Schema::hasColumn('users', 'company_id')) {
                    $admin->company_id = $company->id;
                }
                $admin->save();
            }

            return $company;
        });

        return redirect()->route('super-admin.companies.show', $company->id)->with('success', 'Company created successfully.');
    }
    public function update(Request $request, Company $company)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'company_code' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'status' => ['nullable', 'in:active,inactive,suspended'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'admin_id' => ['nullable', 'integer'],
            'admin_name' => ['nullable', 'string', 'max:255'],
            'admin_email' => ['nullable', 'email', 'max:255'],
            'admin_password' => ['nullable', 'string', 'min:6'],
        ]);

        $company->name = trim($validated['name']);
        if (Schema::hasColumn('companies', 'company_code') && !empty($validated['company_code'])) {
            $company->company_code = strtoupper(trim($validated['company_code']));
        }
        foreach (['email', 'phone', 'address', 'notes', 'status'] as $col) {
            if (Schema::hasColumn('companies', $col) && array_key_exists($col, $validated)) {
                $company->{$col} = $validated[$col];
            }
        }
        if ($request->hasFile('logo') && Schema::hasColumn('companies', 'logo')) {
            if (!empty($company->logo) && Storage::disk('public')->exists($company->logo)) {
                Storage::disk('public')->delete($company->logo);
            }
            $company->logo = $request->file('logo')->store('company-logos', 'public');
        }
        $company->save();

        if (!empty($validated['admin_id']) || !empty($validated['admin_email'])) {
            $admin = !empty($validated['admin_id'])
                ? User::find((int) $validated['admin_id'])
                : User::where('company_id', $company->id)->where('role', 'company_admin')->first();

            if ($admin) {
                if (!empty($validated['admin_name'])) {
                    $admin->name = trim($validated['admin_name']);
                }
                if (!empty($validated['admin_email'])) {
                    $admin->email = trim($validated['admin_email']);
                }
                if (!empty($validated['admin_password'])) {
                    $admin->password = Hash::make($validated['admin_password']);
                }
                $admin->save();
            } elseif (!empty($validated['admin_email'])) {
                $newAdmin = new User();
                $newAdmin->name = !empty($validated['admin_name']) ? trim($validated['admin_name']) : ($company->name . ' Admin');
                $newAdmin->email = trim($validated['admin_email']);
                $newAdmin->password = Hash::make(!empty($validated['admin_password']) ? $validated['admin_password'] : 'Password@123');
                if (Schema::hasColumn('users', 'role')) {
                    $newAdmin->role = 'company_admin';
                }
                if (Schema::hasColumn('users', 'company_id')) {
                    $newAdmin->company_id = $company->id;
                }
                $newAdmin->save();
            }
        }

        return back()->with('success', 'Company & Admin details updated.');
    }

    public function updateMember(Request $request, Company $company, User $user)
    {
        if (Schema::hasColumn('users', 'company_id') && (int) $user->company_id !== (int) $company->id) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:40'],
            'employee_id' => ['nullable', 'string', 'max:60'],
            'designation' => ['nullable', 'string', 'max:120'],
            'department' => ['nullable', 'string', 'max:120'],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $user->name = trim($validated['name']);
        $user->email = trim($validated['email']);
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }
        if (array_key_exists('phone', $validated)) {
            if (Schema::hasColumn('users', 'phone')) {
                $user->phone = $validated['phone'];
            }
            if (Schema::hasColumn('users', 'mobile')) {
                $user->mobile = $validated['phone'];
            }
        }
        foreach (['employee_id', 'designation', 'department'] as $col) {
            if (Schema::hasColumn('users', $col) && array_key_exists($col, $validated)) {
                $user->{$col} = $validated[$col];
            }
        }
        $user->save();

        return back()->with('success', 'Member details updated.');
    }

    public function destroy(Company $company)
    {
        $cid = (int) $company->id;

        if (!empty($company->logo) && Storage::disk('public')->exists($company->logo)) {
            Storage::disk('public')->delete($company->logo);
        }

        if (Schema::hasTable('users') && Schema::hasColumn('users', 'company_id')) {
            $userIds = User::where('company_id', $cid)->pluck('id');
            if ($userIds->isNotEmpty()) {
                if (Schema::hasTable('employee_services')) {
                    DB::table('employee_services')->whereIn('user_id', $userIds)->delete();
                }
                if (Schema::hasTable('customer_services')) {
                    DB::table('customer_services')->whereIn('user_id', $userIds)->delete();
                }
                User::whereIn('id', $userIds)->delete();
            }
        }

        if (Schema::hasTable('services') && Schema::hasColumn('services', 'company_id')) {
            Service::where('company_id', $cid)->delete();
        }
        if (Schema::hasTable('complaints') && Schema::hasColumn('complaints', 'company_id')) {
            Complaint::where('company_id', $cid)->delete();
        }

        $company->delete();

        return redirect()->route('super-admin.companies.index')->with('success', 'Company & related data deleted.');
    }

    public function updateUser(Request $request, User $user)
    {
        $targetCompanyId = $request->filled('company_id')
            ? (int) $request->input('company_id')
            : (int) ($user->company_id ?? 0);

        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'email'       => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone'       => ['nullable', 'string', 'max:40'],
            'role'        => ['nullable', 'string', 'max:40'],
            'status'      => ['nullable', 'string', 'max:40'],
            'company_id'  => ['nullable', 'integer', 'exists:companies,id'],
            'employee_id' => [
                'nullable',
                'string',
                'max:60',
                Rule::unique('users', 'employee_id')
                    ->where(fn ($q) => $q->where('company_id', $targetCompanyId))
                    ->ignore($user->id),
            ],
            'designation' => ['nullable', 'string', 'max:120'],
            'department'  => ['nullable', 'string', 'max:120'],
            'bio'         => ['nullable', 'string', 'max:1000'],
            'password'    => ['nullable', 'string', 'min:6'],
        ]);

        $user->name  = trim($validated['name']);
        $user->email = trim($validated['email']);

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }
        if (array_key_exists('phone', $validated)) {
            if (Schema::hasColumn('users', 'phone')) {
                $user->phone = $validated['phone'];
            }
            if (Schema::hasColumn('users', 'mobile')) {
                $user->mobile = $validated['phone'];
            }
        }
        if ($request->filled('company_id') && Schema::hasColumn('users', 'company_id')) {
            $user->company_id = $targetCompanyId;
        }
        foreach (['role', 'status', 'employee_id', 'designation', 'department', 'bio'] as $col) {
            if (array_key_exists($col, $validated) && Schema::hasColumn('users', $col)) {
                $user->{$col} = $validated[$col];
            }
        }

        $user->save();

        return back()->with('success', 'User profile updated.');
    }

    public function destroyUser(Request $request, User $user)
    {
        if ((int) $user->id === (int) $request->user()->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return back()->with('success', 'User deleted.');
    }

    public function updateService(Request $request, int $serviceId)
    {
        if (!Schema::hasTable('services')) {
            return back()->with('error', 'Services table not found.');
        }

        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'company_id'  => ['nullable', 'integer', 'exists:companies,id'],
            'description' => ['nullable', 'string', 'max:1000'],
            'status'      => ['nullable', 'string', 'max:40'],
        ]);

        $payload = ['name' => trim($validated['name'])];
        foreach (['company_id', 'description', 'status'] as $col) {
            if (array_key_exists($col, $validated) && Schema::hasColumn('services', $col)) {
                $payload[$col] = $validated[$col];
            }
        }
        if (Schema::hasColumn('services', 'updated_at')) {
            $payload['updated_at'] = now();
        }

        \Illuminate\Support\Facades\DB::table('services')
            ->where('id', $serviceId)
            ->update($payload);

        return back()->with('success', 'Service updated.');
    }

    public function storeService(Request $request)
    {
        if (!Schema::hasTable('services')) {
            return back()->with('error', 'Services table not found.');
        }

        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'company_id'  => ['nullable', 'integer', 'exists:companies,id'],
            'description' => ['nullable', 'string', 'max:1000'],
            'status'      => ['nullable', 'string', 'max:40'],
        ]);

        $payload = ['name' => trim($validated['name'])];
        foreach (['company_id', 'description', 'status'] as $col) {
            if (array_key_exists($col, $validated) && Schema::hasColumn('services', $col)) {
                $payload[$col] = $validated[$col];
            }
        }
        $now = now();
        if (Schema::hasColumn('services', 'created_at')) {
            $payload['created_at'] = $now;
        }
        if (Schema::hasColumn('services', 'updated_at')) {
            $payload['updated_at'] = $now;
        }

        \Illuminate\Support\Facades\DB::table('services')->insert($payload);

        return back()->with('success', 'Service created.');
    }

    public function destroyService(int $serviceId)
    {
        if (!Schema::hasTable('services')) {
            return back()->with('error', 'Services table not found.');
        }

        \Illuminate\Support\Facades\DB::table('services')->where('id', $serviceId)->delete();

        return back()->with('success', 'Service deleted.');
    }
}
