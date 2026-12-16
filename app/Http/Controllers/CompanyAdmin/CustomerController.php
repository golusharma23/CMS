<?php

namespace App\Http\Controllers\CompanyAdmin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class CustomerController extends Controller
{
    private function currentCompanyId($user): ?int
    {
        if ($user && !empty($user->company_id)) {
            return (int) $user->company_id;
        }
        if (Schema::hasTable('companies')) {
            $firstId = Company::query()->orderBy('id')->value('id');
            return $firstId ? (int) $firstId : null;
        }
        return null;
    }

    private function syncCustomerServices(int $userId, array $serviceIds, ?int $companyId): void
    {
        if (!Schema::hasTable('customer_services')) {
            return;
        }

        $validIds = Service::whereIn('id', $serviceIds)
            ->when($companyId && Schema::hasColumn('services', 'company_id'), fn ($q) => $q->where('company_id', $companyId))
            ->pluck('id')
            ->all();

        DB::table('customer_services')->where('user_id', $userId)->delete();
        $now = now();
        $rows = array_map(fn ($sid) => [
            'user_id' => $userId,
            'service_id' => $sid,
            'created_at' => $now,
            'updated_at' => $now,
        ], $validIds);

        if (!empty($rows)) {
            DB::table('customer_services')->insert($rows);
        }
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $companyId = $this->currentCompanyId($user);

        $svcQuery = Service::query();
        if ($companyId && Schema::hasColumn('services', 'company_id')) {
            $svcQuery->where('company_id', $companyId);
        }
        $services = $svcQuery->orderBy('name')->get();

        $custQuery = User::query();
        if (Schema::hasColumn('users', 'role')) {
            $custQuery->where('role', 'user');
        }
        if ($companyId && Schema::hasColumn('users', 'company_id')) {
            $custQuery->where('company_id', $companyId);
        } elseif ($user && $user->role !== 'super_admin') {
            $custQuery->whereRaw('1 = 0');
        }
        $customers = $custQuery->latest()->get();

        $customerServicesMap = [];
        if (Schema::hasTable('customer_services') && $customers->isNotEmpty()) {
            $pivots = DB::table('customer_services')
                ->whereIn('user_id', $customers->pluck('id'))
                ->get();
            $serviceNames = $services->pluck('name', 'id')->all();
            foreach ($pivots as $p) {
                $customerServicesMap[$p->user_id][] = [
                    'id' => (int) $p->service_id,
                    'name' => $serviceNames[$p->service_id] ?? ('Service #' . $p->service_id),
                ];
            }
        }

        return view('company-admin.customers.index', compact('customers', 'services', 'customerServicesMap'));
    }

    public function store(Request $request)
    {
        $admin = $request->user();
        $companyId = $this->currentCompanyId($admin);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:6'],
            'services' => ['nullable', 'array'],
            'services.*' => ['integer', 'exists:services,id'],
        ]);

        $customer = new User();
        $customer->name = trim($validated['name']);
        $customer->email = trim($validated['email']);
        $customer->password = Hash::make($validated['password']);

        if (Schema::hasColumn('users', 'role')) {
            $customer->role = 'user';
        }
        if ($companyId && Schema::hasColumn('users', 'company_id')) {
            $customer->company_id = $companyId;
        }
        if (!empty($validated['phone'])) {
            if (Schema::hasColumn('users', 'phone')) {
                $customer->phone = trim($validated['phone']);
            }
            if (Schema::hasColumn('users', 'mobile')) {
                $customer->mobile = trim($validated['phone']);
            }
        }
        $customer->save();

        $this->syncCustomerServices($customer->id, $validated['services'] ?? [], $companyId);

        return redirect()
            ->route('company-admin.customers.index')
            ->with('success', 'Customer / User added with company services.');
    }

    public function update(Request $request, User $user)
    {
        $admin = $request->user();
        $companyId = $this->currentCompanyId($admin);

        if ($admin && $admin->role !== 'super_admin' && Schema::hasColumn('users', 'company_id') && (int) $user->company_id !== (int) $companyId) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', 'string', 'min:6'],
            'services' => ['nullable', 'array'],
            'services.*' => ['integer', 'exists:services,id'],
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
        $user->save();

        $this->syncCustomerServices($user->id, $validated['services'] ?? [], $user->company_id ?? $companyId);

        return redirect()
            ->route('company-admin.customers.index')
            ->with('success', 'Customer details & services updated.');
    }

    public function destroy(Request $request, User $user)
    {
        $admin = $request->user();
        $companyId = $this->currentCompanyId($admin);

        if ($admin && $admin->role !== 'super_admin' && Schema::hasColumn('users', 'company_id') && (int) $user->company_id !== (int) $companyId) {
            abort(403);
        }

        if (Schema::hasTable('customer_services')) {
            DB::table('customer_services')->where('user_id', $user->id)->delete();
        }
        $user->delete();

        return redirect()
            ->route('company-admin.customers.index')
            ->with('success', 'Customer removed.');
    }
}