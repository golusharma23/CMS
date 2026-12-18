<?php

namespace App\Http\Controllers\CompanyAdmin;


use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TechnicianController extends Controller
{
    private function resolveCompanyId(Request $request, $user): ?int
    {
        if ($request->filled('company_id')) {
            return (int) $request->input('company_id');
        }

        if ($user && !empty($user->company_id)) {
            return (int) $user->company_id;
        }

        if (Schema::hasTable('companies')) {
            $existingId = Company::query()->orderBy('id')->value('id');
            if ($existingId) {
                return (int) $existingId;
            }

            $baseName = ($user && !empty($user->name)) ? ($user->name . ' Company') : 'Default Company';
            $payload = [];
            if (Schema::hasColumn('companies', 'name')) {
                $payload['name'] = $baseName;
            }
            if (Schema::hasColumn('companies', 'company_code')) {
                $payload['company_code'] = 'CMP-' . strtoupper(Str::random(6));
            } elseif (Schema::hasColumn('companies', 'code')) {
                $payload['code'] = 'CMP-' . strtoupper(Str::random(6));
            }
            if (Schema::hasColumn('companies', 'slug')) {
                $payload['slug'] = Str::slug($baseName) . '-' . strtolower(Str::random(4));
            }
            if (Schema::hasColumn('companies', 'email')) {
                $payload['email'] = ($user && !empty($user->email)) ? $user->email : 'admin@example.com';
            }
            if (Schema::hasColumn('companies', 'status')) {
                $payload['status'] = 'active';
            }

            $created = Company::create($payload);
            return $created ? (int) $created->id : null;
        }

        return null;
    }

    private function generateCompanyEmployeeId(?int $companyId): string
    {
        $prefix = 'EMP';
        if ($companyId && Schema::hasTable('companies')) {
            $company = Company::find($companyId);
            if ($company) {
                $rawCode = $company->company_code ?? $company->code ?? null;
                if (!empty($rawCode)) {
                    $cleanCode = preg_replace('/[^A-Za-z0-9]/', '', strtoupper($rawCode));
                    if ($cleanCode !== '') {
                        $prefix = substr($cleanCode, 0, 8) . '-EMP';
                    }
                }
            }
        }

        $query = User::query()->whereNotNull('employee_id')->where('employee_id', '!=', '');
        if ($companyId && Schema::hasColumn('users', 'company_id')) {
            $query->where('company_id', $companyId);
        }

        $existingCodes = $query->pluck('employee_id')->all();
        $maxNum = 0;
        foreach ($existingCodes as $code) {
            if (preg_match('/(\d+)$/', (string) $code, $m)) {
                $num = (int) $m[1];
                if ($num > $maxNum) {
                    $maxNum = $num;
                }
            }
        }

        do {
            $maxNum++;
            $candidate = $prefix . '-' . str_pad((string) $maxNum, 3, '0', STR_PAD_LEFT);
            $existsQuery = User::where('employee_id', $candidate);
            if ($companyId && Schema::hasColumn('users', 'company_id')) {
                $existsQuery->where('company_id', $companyId);
            }
        } while ($existsQuery->exists());

        return $candidate;
    }

    private function syncEmployeeServices(int $userId, array $serviceIds, ?int $companyId): void
    {
        if (!Schema::hasTable('employee_services')) {
            return;
        }

        $validIds = Service::whereIn('id', $serviceIds)
            ->when($companyId && Schema::hasColumn('services', 'company_id'), fn ($q) => $q->where('company_id', $companyId))
            ->pluck('id')
            ->all();

        DB::table('employee_services')->where('user_id', $userId)->delete();
        $now = now();
        $rows = array_map(fn ($sid) => [
            'user_id' => $userId,
            'service_id' => $sid,
            'created_at' => $now,
            'updated_at' => $now,
        ], $validIds);

        if (!empty($rows)) {
            DB::table('employee_services')->insert($rows);
        }
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $companyId = $this->resolveCompanyId($request, $user);

        $svcQuery = Service::query();
        if ($companyId && Schema::hasColumn('services', 'company_id')) {
            $svcQuery->where('company_id', $companyId);
        }
        $services = $svcQuery->orderBy('name')->get();

        $empQuery = User::query();
        if (Schema::hasColumn('users', 'role')) {
            $empQuery->whereIn('role', ['staff', 'technician']);
        }
        if ($companyId && Schema::hasColumn('users', 'company_id')) {
            $empQuery->where('company_id', $companyId);
        } elseif ($user && $user->role !== 'super_admin') {
            $empQuery->whereRaw('1 = 0');
        }
        $employees = $empQuery->latest()->get();

        $employeeServicesMap = [];
        if (Schema::hasTable('employee_services') && $employees->isNotEmpty()) {
            $pivots = DB::table('employee_services')
                ->whereIn('user_id', $employees->pluck('id'))
                ->get();
            $serviceNames = $services->pluck('name', 'id')->all();
            foreach ($pivots as $p) {
                $employeeServicesMap[$p->user_id][] = [
                    'id' => (int) $p->service_id,
                    'name' => $serviceNames[$p->service_id] ?? ('Service #' . $p->service_id),
                ];
            }
        }

        return view('company-admin.technicians.index', compact('employees', 'services', 'employeeServicesMap'));
    }

    public function store(Request $request)
    {
        $admin = $request->user();
        $companyId = $this->resolveCompanyId($request, $admin);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:80', 'regex:/^[A-Za-z\\s.]+$/'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'services' => ['required', 'array', 'min:1'],
            'services.*' => ['integer', 'exists:services,id'],
            'phone' => ['nullable', 'digits:10'],
            'employee_id' => ['required', 'string', 'max:60', Rule::unique('users', 'employee_id')->where(fn ($q) => $q->where('company_id', $companyId))],
            'status' => ['nullable', 'in:active,inactive'],
            'designation' => ['nullable', 'string', 'max:120'],
            'department' => ['nullable', 'string', 'max:120'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        

        if (Schema::hasColumn('users', 'employee_id')) {
            $empId = trim((string) ($validated['employee_id'] ?? ''));
            if ($empId === '') { return back()->withInput()->withErrors(['employee_id' => 'Employee ID is required.']); }
            $dupQuery = User::where('employee_id', $empId);
            if ($companyId && Schema::hasColumn('users', 'company_id')) {
                $dupQuery->where('company_id', $companyId);
            }
            if ($dupQuery->exists()) {
                return back()->withInput()->withErrors(['employee_id' => 'This Employee ID already exists in this company.']);
            }
        } else {
            $empId = null;
        }

        $employee = new User();
        $employee->name = trim($validated['name']);
        $employee->email = trim($validated['email']);
        $employee->password = Hash::make($validated['password']);

        if (Schema::hasColumn('users', 'role')) {
            $employee->role = 'staff';
        }
        if ($companyId && Schema::hasColumn('users', 'company_id')) {
            $employee->company_id = $companyId;
        }
        if ($empId !== null && Schema::hasColumn('users', 'employee_id')) {
            $employee->employee_id = $empId;
        }
        if (!empty($validated['phone'])) {
            if (Schema::hasColumn('users', 'phone')) {
                $employee->phone = trim($validated['phone']);
            }
            if (Schema::hasColumn('users', 'mobile')) {
                $employee->mobile = trim($validated['phone']);
            }
        }
        foreach (['status', 'designation', 'department', 'bio'] as $col) {
            if (Schema::hasColumn('users', $col) && array_key_exists($col, $validated)) {
                $employee->{$col} = $validated[$col];
            }
        }
        if ($request->hasFile('avatar') && Schema::hasColumn('users', 'avatar')) {
            $employee->avatar = $request->file('avatar')->store('employee-avatars', 'public');
        }

        $employee->save();
        $this->syncEmployeeServices($employee->id, $validated['services'] ?? [], $companyId);

        return redirect()
            ->route('company-admin.technicians.index')
            ->with('success', 'Employee added (' . ($empId ?? 'ID assigned') . ').');
    }

    public function updateServices(Request $request, User $user)
    {
        $admin = $request->user();
        $companyId = $this->resolveCompanyId($request, $admin);

        if ($admin && $admin->role !== 'super_admin' && Schema::hasColumn('users', 'company_id') && $companyId && (int) $user->company_id !== (int) $companyId) {
            abort(403);
        }

        $validated = $request->validate([
            'services' => ['required', 'array', 'min:1'],
            'services.*' => ['integer', 'exists:services,id'],
            'employee_id' => ['required', 'string', 'max:60', Rule::unique('users', 'employee_id')->where(fn ($q) => $q->where('company_id', $companyId))],
        ]);
        

        if (Schema::hasColumn('users', 'employee_id') && array_key_exists('employee_id', $validated)) {
            $newEmpId = trim((string) $validated['employee_id']);
            if ($newEmpId !== '') {
                $dupQuery = User::where('employee_id', $newEmpId)->where('id', '!=', $user->id);
                if ($companyId && Schema::hasColumn('users', 'company_id')) {
                    $dupQuery->where('company_id', $companyId);
                }
                if ($dupQuery->exists()) {
                    return back()->withErrors(['employee_id' => 'This Employee ID already exists in this company.']);
                }
                $user->employee_id = $newEmpId;
                $user->save();
            }
        }

        $this->syncEmployeeServices($user->id, $validated['services'], $user->company_id ?? $companyId);

        return redirect()
            ->route('company-admin.technicians.index')
            ->with('success', 'Employee services updated.');
    }

    public function destroy(Request $request, User $user)
    {
        $admin = $request->user();
        $companyId = $this->resolveCompanyId($request, $admin);

        if ($admin && $admin->role !== 'super_admin' && Schema::hasColumn('users', 'company_id') && $companyId && (int) $user->company_id !== (int) $companyId) {
            abort(403);
        }

        if (Schema::hasTable('employee_services')) {
            DB::table('employee_services')->where('user_id', $user->id)->delete();
        }
        if (!empty($user->avatar) && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }
        $user->delete();

        return redirect()
            ->route('company-admin.technicians.index')
            ->with('success', 'Employee removed.');
    }
}