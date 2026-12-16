<?php

namespace App\Http\Controllers\CompanyAdmin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ServiceController extends Controller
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

    public function index(Request $request)
    {
        $user = $request->user();
        $companyId = $this->resolveCompanyId($request, $user);
        $companies = Schema::hasTable('companies') ? Company::orderBy('name')->get() : collect();

        $query = Service::query();
        if (Schema::hasColumn('services', 'company_id')) {
            if ($companyId) {
                $query->where('company_id', $companyId);
            } elseif ($user && $user->role !== 'super_admin') {
                $query->whereRaw('1 = 0');
            }
        }

        $services = $query->latest()->get();

        return view('company-admin.services.index', compact('services', 'companies', 'companyId'));
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['nullable', 'in:active,inactive'],
            'company_id' => ['nullable', 'integer'],
        ]);

        $companyId = $this->resolveCompanyId($request, $user);

        $service = new Service();
        if (Schema::hasColumn('services', 'name')) {
            $service->name = trim($validated['name']);
        } elseif (Schema::hasColumn('services', 'title')) {
            $service->title = trim($validated['name']);
        }

        if (Schema::hasColumn('services', 'category')) {
            $service->category = !empty($validated['category']) ? trim($validated['category']) : 'Custom';
        }
        if (Schema::hasColumn('services', 'description')) {
            $service->description = $validated['description'] ?? null;
        }
        if (Schema::hasColumn('services', 'status')) {
            $service->status = $validated['status'] ?? 'active';
        }
        if (Schema::hasColumn('services', 'company_id') && $companyId) {
            $service->company_id = $companyId;
        }

        $service->save();

        return redirect()
            ->route('company-admin.services.index')
            ->with('success', 'Service added.');
    }

    public function update(Request $request, Service $service)
    {
        $user = $request->user();
        $companyId = $this->resolveCompanyId($request, $user);

        if (
            $user
            && $user->role !== 'super_admin'
            && Schema::hasColumn('services', 'company_id')
            && !empty($service->company_id)
            && $companyId
            && (int) $service->company_id !== (int) $companyId
        ) {
            abort(403);
        }

        if (Schema::hasColumn('services', 'status')) {
            $service->status = ($service->status === 'active') ? 'inactive' : 'active';
            $service->save();
        }

        return redirect()
            ->route('company-admin.services.index')
            ->with('success', 'Service status updated.');
    }

    public function destroy(Request $request, Service $service)
    {
        $user = $request->user();
        $companyId = $this->resolveCompanyId($request, $user);

        if (
            $user
            && $user->role !== 'super_admin'
            && Schema::hasColumn('services', 'company_id')
            && !empty($service->company_id)
            && $companyId
            && (int) $service->company_id !== (int) $companyId
        ) {
            abort(403);
        }

        $service->delete();

        return redirect()
            ->route('company-admin.services.index')
            ->with('success', 'Service deleted.');
    }
}